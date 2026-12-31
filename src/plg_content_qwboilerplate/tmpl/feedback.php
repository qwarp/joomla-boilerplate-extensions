<?php

/**
 * @package     plg_content_qwboilerplate
 *
 * Override in templates/NAME/html/plg_content_qwboilerplate/feedback.php
 * Keep the data-pb-* attributes: the JavaScript relies on them.
 *
 * @var  array  $data  articleId, ajaxUrl, canVote, showCounts
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

$url = htmlspecialchars($data['ajaxUrl'], ENT_QUOTES, 'UTF-8');
?>
<div class="plg-qwboilerplate plg-qwboilerplate-feedback" data-pb-feedback
     data-pb-url="<?php echo $url; ?>"
     data-pb-article="<?php echo (int) $data['articleId']; ?>">
    <?php if ($data['canVote']) : ?>
        <span class="plg-qwboilerplate__question"><?php echo Text::_('PLG_CONTENT_QWBOILERPLATE_QUESTION'); ?></span>
        <button type="button" class="btn btn-outline-success btn-sm" data-pb-vote="yes"><?php echo Text::_('JYES'); ?></button>
        <button type="button" class="btn btn-outline-danger btn-sm" data-pb-vote="no"><?php echo Text::_('JNO'); ?></button>
    <?php else : ?>
        <span><?php echo Text::_('PLG_CONTENT_QWBOILERPLATE_LOGIN_TO_VOTE'); ?></span>
    <?php endif; ?>

    <?php if ($data['showCounts']) : ?>
        <div class="small text-muted" data-pb-counts></div>
    <?php endif; ?>

    <div data-pb-status role="status" aria-live="polite"></div>
</div>
