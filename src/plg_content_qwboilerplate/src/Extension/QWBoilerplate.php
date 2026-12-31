<?php

/**
 * @package     plg_content_qwboilerplate
 * @copyright   (C) 2026 Your Name
 * @license     GNU General Public License version 2 or later
 */

namespace QuantumWarp\Plugin\Content\QWBoilerplate\Extension;

use QuantumWarp\Plugin\Content\QWBoilerplate\Helper\FeedbackHelper;
use Joomla\CMS\Event\Content\AfterDisplayEvent;
use Joomla\CMS\Event\Content\AfterTitleEvent;
use Joomla\CMS\Event\Content\BeforeDisplayEvent;
use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\CMS\Event\Model\AfterDeleteEvent;
use Joomla\CMS\Event\Model\BeforeSaveEvent;
use Joomla\CMS\Event\Model\PrepareFormEvent;
use Joomla\CMS\Event\Plugin\AjaxEvent;
use Joomla\CMS\Form\Form;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Log\Log;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;
use Joomla\Database\DatabaseAwareInterface;
use Joomla\Database\DatabaseAwareTrait;
use Joomla\Event\SubscriberInterface;
use Joomla\Registry\Registry;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * THE PLUGIN.
 *
 * A plugin does nothing until Joomla dispatches an event it subscribed to.
 * getSubscribedEvents() is that subscription list. Each handler receives one
 * event object: read from it with getters, and return HTML with addResult().
 */
final class QWBoilerplate extends CMSPlugin implements SubscriberInterface, DatabaseAwareInterface
{
    use DatabaseAwareTrait;

    /** Where the article features appear. Lists use other context names. */
    private const ARTICLE_CONTEXT = 'com_content.article';

    /** Longest subtitle accepted from the article editor. */
    private const MAX_SUBTITLE = 200;

    /**
     * Event name => method name.
     */
    public static function getSubscribedEvents(): array
    {
        return [
            // Front end display
            'onContentPrepare'       => 'replaceShortcodes',
            'onContentAfterTitle'    => 'showSubtitle',
            'onContentBeforeDisplay' => 'showReadingTime',
            'onContentAfterDisplay'  => 'showFeedback',
            // Editing and data
            'onContentPrepareForm'   => 'addArticleFields',
            'onContentBeforeSave'    => 'cleanArticleFields',
            'onContentAfterDelete'   => 'deleteArticleData',
            // AJAX: "onAjax" + plugin name
            'onAjaxQWBoilerplate'      => 'handleAjax',
        ];
    }

    /* ------------------------------------------------------------------
     * 1. Display events
     * ---------------------------------------------------------------- */

    /**
     * onContentPrepare: change the content text before it is shown.
     * Here {qwboilerplate} or {qwboilerplate title="..."} becomes a widget.
     */
    public function replaceShortcodes(ContentPrepareEvent $event): void
    {
        $item = $event->getItem();

        // This event fires very often. Leave as early and cheaply as possible.
        if (!\is_object($item) || !isset($item->text) || !str_contains($item->text, '{qwboilerplate')) {
            return;
        }

        $pattern = '/\{qwboilerplate(?:\s+title="([^"]*)")?\s*\}/i';

        // Keep tags out of the search index, and off the page when disabled.
        if ($event->getContext() === 'com_finder.indexer' || !$this->params->get('shortcode', 1)) {
            $item->text = preg_replace($pattern, '', $item->text);

            return;
        }

        if (!$this->isSiteHtml()) {
            return;
        }

        $this->loadLanguage();
        $this->loadAssets();

        $item->text = preg_replace_callback(
            $pattern,
            fn (array $match): string => $this->render('shortcode', [
                'title'   => html_entity_decode($match[1] ?? '', ENT_QUOTES, 'UTF-8'),
                'ajaxUrl' => $this->ajaxUrl(),
            ]),
            $item->text
        );
    }

    /**
     * onContentAfterTitle: add HTML directly under the article title.
     */
    public function showSubtitle(AfterTitleEvent $event): void
    {
        if (!$this->appliesTo($event->getContext(), $event->getItem())) {
            return;
        }

        $subtitle = trim((string) $this->attribs($event->getItem())->get('plgqwboilerplate_subtitle', ''));

        if ($subtitle !== '') {
            $event->addResult(
                '<p class="plg-qwboilerplate-subtitle lead">' . htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8') . '</p>'
            );
        }
    }

    /**
     * onContentBeforeDisplay: add HTML above the article text.
     */
    public function showReadingTime(BeforeDisplayEvent $event): void
    {
        $item = $event->getItem();

        if (!$this->params->get('show_readingtime', 1) || !$this->appliesTo($event->getContext(), $item)) {
            return;
        }

        $text  = strip_tags(($item->introtext ?? '') . ' ' . ($item->fulltext ?? ''));
        // Counts runs of non-space characters. Not suited to CJK languages.
        $words = preg_match_all('/\S+/u', html_entity_decode($text, ENT_QUOTES, 'UTF-8'));
        $wpm   = max(50, (int) $this->params->get('words_per_minute', 220));

        $this->loadLanguage();
        $event->addResult($this->render('readingtime', ['minutes' => max(1, (int) ceil($words / $wpm))]));
    }

    /**
     * onContentAfterDisplay: add HTML below the article text.
     */
    public function showFeedback(AfterDisplayEvent $event): void
    {
        $item = $event->getItem();

        if (!$this->params->get('show_feedback', 1) || !$this->appliesTo($event->getContext(), $item)) {
            return;
        }

        $this->loadLanguage();
        $this->loadAssets();

        // Counts are loaded by AJAX, so a cached page never shows old numbers.
        $event->addResult($this->render('feedback', [
            'articleId'  => (int) $item->id,
            'ajaxUrl'    => $this->ajaxUrl(),
            'canVote'    => $this->canVote(),
            'showCounts' => (bool) $this->params->get('show_counts', 1),
        ]));
    }

    /* ------------------------------------------------------------------
     * 2. Editing and data events
     * ---------------------------------------------------------------- */

    /**
     * onContentPrepareForm: add our tab to the article editor (administrator).
     * The values are saved by Joomla in the article's "attribs" column.
     */
    public function addArticleFields(PrepareFormEvent $event): void
    {
        $form = $event->getForm();

        if (!$this->getApplication()->isClient('administrator') || $form->getName() !== self::ARTICLE_CONTEXT) {
            return;
        }

        $this->loadLanguage();
        Form::addFormPath(\dirname(__DIR__, 2) . '/forms');
        $form->loadFile('article', false);
    }

    /**
     * onContentBeforeSave: clean our values before they reach the database.
     * To stop a save instead, call $event->addResult(false) after setting an
     * error on the table object.
     */
    public function cleanArticleFields(BeforeSaveEvent $event): void
    {
        // com_content.form is the front end article editor.
        if (!\in_array($event->getContext(), [self::ARTICLE_CONTEXT, 'com_content.form'], true)) {
            return;
        }

        $table   = $event->getItem();
        $attribs = new Registry($table->attribs ?? '{}');

        if (!$attribs->exists('plgqwboilerplate_subtitle')) {
            return;
        }

        $subtitle = trim(strip_tags((string) $attribs->get('plgqwboilerplate_subtitle')));

        $attribs->set('plgqwboilerplate_subtitle', mb_substr($subtitle, 0, self::MAX_SUBTITLE));
        $table->attribs = $attribs->toString();
    }

    /**
     * onContentAfterDelete: remove our rows when an article is deleted for good.
     */
    public function deleteArticleData(AfterDeleteEvent $event): void
    {
        if ($event->getContext() !== self::ARTICLE_CONTEXT) {
            return;
        }

        $this->feedback()->deleteForArticle((int) $event->getItem()->id);
    }

    /* ------------------------------------------------------------------
     * 3. AJAX
     *
     * ...&option=com_ajax&plugin=qwboilerplate&group=content&format=json
     *
     * SECURITY: anyone on the internet can call this. com_ajax performs no
     * permission or token checks, so everything is verified here.
     *
     * The JavaScript receives the value in data[0], because "data" is the
     * list of results from every plugin that answered the event.
     * ---------------------------------------------------------------- */

    public function handleAjax(AjaxEvent $event): void
    {
        $app = $event->getApplication();

        if (!$app->isClient('site')) {
            return;
        }

        $this->loadLanguage();

        try {
            $input = $app->getInput();

            // "task" is our own URL variable. getCmd() strips unsafe characters.
            $result = match ($input->getCmd('task')) {
                'time'  => $this->ajaxTime(),
                'stats' => $this->ajaxStats($input->getInt('article')),
                'vote'  => $this->ajaxVote(),
                default => throw new \RuntimeException(Text::_('PLG_CONTENT_QWBOILERPLATE_ERROR_NOT_AVAILABLE'), 404),
            };

            $event->addResult($result);
        } catch (\Throwable $e) {
            $code = (int) $e->getCode();

            // Only our own 4xx messages are safe to show to visitors.
            if (!($e instanceof \RuntimeException) || $code < 400 || $code > 499) {
                Log::add($e->getMessage(), Log::ERROR, 'jerror');
                $code = 500;
                $e    = new \RuntimeException(Text::_('PLG_CONTENT_QWBOILERPLATE_ERROR_GENERIC'), $code);
            }

            $app->setHeader('status', (string) $code, true);

            // com_ajax turns a thrown error into {"success": false, ...}
            throw $e;
        }
    }

    /** GET example with no database access. */
    private function ajaxTime(): array
    {
        if (!$this->params->get('shortcode', 1)) {
            throw new \RuntimeException(Text::_('PLG_CONTENT_QWBOILERPLATE_ERROR_NOT_AVAILABLE'), 404);
        }

        return ['time' => HTMLHelper::_('date', 'now', Text::_('DATE_FORMAT_LC2'))];
    }

    /** GET example that reads the database. */
    private function ajaxStats(int $articleId): array
    {
        $this->requireFeedbackArticle($articleId);

        if (!$this->params->get('show_counts', 1)) {
            throw new \RuntimeException(Text::_('PLG_CONTENT_QWBOILERPLATE_ERROR_NOT_AVAILABLE'), 404);
        }

        return $this->feedback()->getCounts($articleId);
    }

    /** POST example that writes to the database. */
    private function ajaxVote(): array
    {
        $app   = $this->getApplication();
        $input = $app->getInput();

        if ($input->getMethod() !== 'POST') {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 405);
        }

        // CSRF check. isNew() first: checkToken() would redirect instead.
        if ($app->getSession()->isNew() || !Session::checkToken('post')) {
            throw new \RuntimeException(Text::_('JINVALID_TOKEN_NOTICE'), 403);
        }

        if (!$this->canVote()) {
            throw new \RuntimeException(Text::_('PLG_CONTENT_QWBOILERPLATE_LOGIN_TO_VOTE'), 403);
        }

        // Read from the POST body and accept only the two known values.
        $articleId = $input->post->getInt('article');
        $choice    = $input->post->getCmd('vote');

        if (!\in_array($choice, ['yes', 'no'], true)) {
            throw new \RuntimeException(Text::_('PLG_CONTENT_QWBOILERPLATE_ERROR_GENERIC'), 400);
        }

        $this->requireFeedbackArticle($articleId);

        $this->feedback()->saveVote($articleId, $this->visitorHash(), $choice === 'yes');

        return [
            'message' => Text::_('PLG_CONTENT_QWBOILERPLATE_THANKS'),
            'counts'  => $this->params->get('show_counts', 1) ? $this->feedback()->getCounts($articleId) : null,
        ];
    }

    /* ------------------------------------------------------------------
     * 4. Support methods
     * ---------------------------------------------------------------- */

    /**
     * Refuse AJAX for articles the visitor cannot read, or without feedback.
     * The article id comes from the browser, so it must never be trusted.
     */
    private function requireFeedbackArticle(int $articleId): void
    {
        $app  = $this->getApplication();
        $item = null;

        if ($articleId > 0 && $this->params->get('show_feedback', 1)) {
            $model = $app->bootComponent('com_content')->getMVCFactory()
                ->createModel('Articles', 'Site', ['ignore_request' => true]);

            // The model applies publish state and dates, category and access.
            $model->setState('params', $app->getParams());
            $model->setState('filter.article_id', $articleId);
            $model->setState('filter.published', 1);
            $model->setState('filter.access', true);
            $model->setState('filter.language', $app->getLanguageFilter());
            $model->setState('list.limit', 1);

            $item = $model->getItems()[0] ?? null;
        }

        if (!$item || !$this->isEnabledFor($item)) {
            throw new \RuntimeException(Text::_('PLG_CONTENT_QWBOILERPLATE_ERROR_NOT_AVAILABLE'), 404);
        }
    }

    /** True on front end HTML pages (not feeds, the API, CLI or admin). */
    private function isSiteHtml(): bool
    {
        $app = $this->getApplication();

        return $app->isClient('site') && $app->getDocument()->getType() === 'html';
    }

    /** Should the article features show for this item? */
    private function appliesTo(string $context, mixed $item): bool
    {
        return $context === self::ARTICLE_CONTEXT
            && $this->isSiteHtml()
            && !empty($item->id)
            && $this->isEnabledFor($item);
    }

    /** Category setting and the per article switch. */
    private function isEnabledFor(object $item): bool
    {
        $categories = array_filter((array) $this->params->get('catid', []));

        if ($categories && !\in_array((int) ($item->catid ?? 0), array_map('intval', $categories), true)) {
            return false;
        }

        return (int) $this->attribs($item)->get('plgqwboilerplate_disable', 0) !== 1;
    }

    /** The article's own saved options (JSON) as a Registry. */
    private function attribs(object $item): Registry
    {
        return new Registry($item->attribs ?? '{}');
    }

    private function canVote(): bool
    {
        return $this->params->get('who_can_vote', 'everyone') === 'everyone'
            || !$this->getApplication()->getIdentity()->guest;
    }

    /**
     * A one way identifier to stop repeat voting without storing IP addresses.
     * It is keyed with the site secret. It is pseudonymous, not anonymous, and
     * guests who share an IP address also share one vote.
     */
    private function visitorHash(): string
    {
        $app    = $this->getApplication();
        $userId = (int) $app->getIdentity()->id;
        $source = $userId ? 'user:' . $userId : 'ip:' . $app->getInput()->server->getString('REMOTE_ADDR', '');

        return hash_hmac('sha256', $source, (string) $app->get('secret'));
    }

    private function feedback(): FeedbackHelper
    {
        return new FeedbackHelper($this->getDatabase());
    }

    /**
     * The com_ajax address for this plugin. JavaScript adds "task".
     * Route::_() keeps language prefixes; false gives a plain "&".
     */
    private function ajaxUrl(): string
    {
        return Route::_('index.php?option=com_ajax&plugin=qwboilerplate&group=content&format=json', false);
    }

    /** Register and use assets, and give JavaScript what it needs. */
    private function loadAssets(): void
    {
        $wa = $this->getApplication()->getDocument()->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('plg_content_qwboilerplate');
        $wa->useStyle('plg_content_qwboilerplate.site')
            ->useScript('plg_content_qwboilerplate.site');

        // Lets Joomla.request() send the CSRF token with POST requests.
        HTMLHelper::_('form.csrf');

        Text::script('PLG_CONTENT_QWBOILERPLATE_LOADING');
        Text::script('PLG_CONTENT_QWBOILERPLATE_ERROR_GENERIC');
        Text::script('PLG_CONTENT_QWBOILERPLATE_COUNTS');
    }

    /**
     * Render a file from tmpl/. Templates can override it in
     * templates/NAME/html/plg_content_qwboilerplate/
     *
     * @param   string  $layout  File name without ".php".
     * @param   array   $data    Becomes $data inside the layout.
     */
    private function render(string $layout, array $data): string
    {
        ob_start();
        require PluginHelper::getLayoutPath('content', 'qwboilerplate', $layout);

        return ob_get_clean();
    }
}
