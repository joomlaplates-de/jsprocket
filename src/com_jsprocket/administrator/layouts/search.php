<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Search box that filters the cards of a picker as you type (admin-widgets.js).
 *
 * @var array $displayData { target: string (id of the picker), id: string }
 */

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

$e = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$d = $displayData;
?>
<div class="jps-search">
    <label class="visually-hidden" for="<?php echo $e($d['id']); ?>"><?php echo Text::_('COM_JSPROCKET_SEARCH_LAYOUTS'); ?></label>
    <div class="input-group">
        <span class="input-group-text"><span class="icon-search" aria-hidden="true"></span></span>
        <input type="search" class="form-control" id="<?php echo $e($d['id']); ?>" autocomplete="off"
               placeholder="<?php echo $e(Text::_('COM_JSPROCKET_SEARCH_LAYOUTS')); ?>"
               data-jps-search="<?php echo $e($d['target']); ?>">
    </div>
    <p class="jps-search-empty" hidden><?php echo Text::_('COM_JSPROCKET_SEARCH_NO_RESULTS'); ?></p>
    <p class="visually-hidden" aria-live="polite" data-jps-search-status
       data-text="<?php echo $e(Text::_('COM_JSPROCKET_SEARCH_N_RESULTS')); ?>"></p>
</div>
