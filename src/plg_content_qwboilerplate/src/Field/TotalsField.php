<?php

/**
 * @package     plg_content_qwboilerplate
 * @copyright   (C) 2026 Your Name
 * @license     GNU General Public License version 2 or later
 */

namespace QuantumWarp\Plugin\Content\QWBoilerplate\Field;

use QuantumWarp\Plugin\Content\QWBoilerplate\Helper\FeedbackHelper;
use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * CUSTOM FORM FIELD: read only vote totals on the plugin settings screen.
 * Used in the manifest as type="totals".
 */
class TotalsField extends FormField
{
    protected $type = 'Totals';

    /** Return the HTML shown in place of an input. */
    protected function getInput()
    {
        try {
            $counts = (new FeedbackHelper($this->getDatabase()))->getCounts();
        } catch (\RuntimeException) {
            return '';
        }

        return '<div class="form-control-plaintext">'
            . Text::sprintf('PLG_CONTENT_QWBOILERPLATE_TOTALS', $counts['yes'], $counts['no'])
            . '</div>';
    }
}
