<?php

/**
 * @package     plg_content_qwboilerplate
 *
 * The widget that replaces {qwboilerplate}. Only <span> and <button> are used so
 * the markup stays valid when an editor wraps the tag in a <p>.
 *
 * @var  array  $data  title, ajaxUrl
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

$title = $data['title'] !== '' ? $data['title'] : Text::_('PLG_CONTENT_QWBOILERPLATE_SERVER_TIME');
?>
<span class="plg-qwboilerplate plg-qwboilerplate-box" data-pb-box
      data-pb-url="<?php echo htmlspecialchars($data['ajaxUrl'], ENT_QUOTES, 'UTF-8'); ?>">
    <strong><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></strong>
    <button type="button" class="btn btn-primary btn-sm" data-pb-time>
        <?php echo Text::_('PLG_CONTENT_QWBOILERPLATE_GET_TIME'); ?>
    </button>
    <span data-pb-status role="status" aria-live="polite"></span>
</span>
