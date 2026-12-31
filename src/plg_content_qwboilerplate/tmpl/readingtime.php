<?php

/**
 * @package     plg_content_qwboilerplate
 *
 * @var  array  $data  minutes
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

?>
<p class="plg-qwboilerplate-readingtime small text-muted">
    <?php echo Text::plural('PLG_CONTENT_QWBOILERPLATE_MINUTES', (int) $data['minutes']); ?>
</p>
