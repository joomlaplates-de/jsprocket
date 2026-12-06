<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Compact layout field: the chosen layout as a small card and a "Change" button that opens a dialog
 * with all layouts (picture cards + search). The radios in the dialog are the real form field –
 * choosing one reloads the form with the new layout (onchange of the field).
 *
 * @var array $displayData {
 *     id: string, label: string, picker: string,
 *     current: ?array{value: string, title: string, description: string, image: string, badge?: int}
 * }
 */

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\FileLayout;

$wa = Factory::getApplication()->getDocument()->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('com_jsprocket');
$wa->useStyle('com_jsprocket.admin')->useScript('com_jsprocket.admin-widgets');

$e       = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$d       = $displayData;
$current = $d['current'];
$dialog  = $d['id'] . '-dialog';
?>
<div class="jps-layoutfield">
    <?php if ($current !== null) : ?>
        <div class="jps-layoutfield-current">
            <span class="jps-layoutfield-image">
                <?php if ($current['image'] !== '') : ?>
                    <img src="<?php echo $e($current['image']); ?>" alt="" width="160" height="100">
                <?php endif; ?>
            </span>
            <span class="jps-layoutfield-body">
                <span class="jps-picker-title">
                    <?php echo $e($current['title']); ?>
                    <?php if (!empty($current['badge']) && $current['badge'] > 1) : ?>
                        <span class="badge bg-secondary-subtle text-secondary-emphasis"><?php echo Text::plural('COM_JSPROCKET_N_THEMES', (int) $current['badge']); ?></span>
                    <?php endif; ?>
                </span>
                <?php if ($current['description'] !== '') : ?>
                    <span class="jps-picker-desc"><?php echo $e($current['description']); ?></span>
                <?php endif; ?>
            </span>
        </div>
    <?php endif; ?>
    <button type="button" class="btn btn-secondary jps-layoutfield-change" data-jps-dialog-open="<?php echo $e($dialog); ?>">
        <span class="icon-th-large" aria-hidden="true"></span>
        <?php echo Text::_('COM_JSPROCKET_CHANGE_LAYOUT'); ?>
    </button>

    <dialog class="jps-dialog" id="<?php echo $e($dialog); ?>" aria-labelledby="<?php echo $e($dialog); ?>-title">
        <div class="jps-dialog-head">
            <h2 class="jps-dialog-title" id="<?php echo $e($dialog); ?>-title"><?php echo Text::_('COM_JSPROCKET_CHOOSE_LAYOUT'); ?></h2>
            <?php echo (new FileLayout('search', __DIR__))->render(['id' => $d['id'] . '-search', 'target' => $d['id']]); ?>
            <button type="button" class="btn-close" data-jps-dialog-close aria-label="<?php echo $e(Text::_('JCLOSE')); ?>"></button>
        </div>
        <div class="jps-dialog-body">
            <p class="text-muted small mb-3"><?php echo Text::_('COM_JSPROCKET_CHANGE_LAYOUT_HINT'); ?></p>
            <?php echo $d['picker']; ?>
        </div>
    </dialog>
</div>
