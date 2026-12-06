<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Mosaic: wrapper, filter buttons and sorting (shared by all mosaic themes).
 * Files starting with "_" are partials and do not appear as themes.
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

$columns  = max(2, min(6, (int) $params->get('mosaic_columns', 3)));
$style    = H::option($params->get('mosaic_style'), ['grid', 'masonry'], 'grid');
$ratio    = H::option($params->get('mosaic_ratio'), ['auto', '1/1', '4/3', '3/2', '16/9', '3/4'], '4/3');
$perView  = max(0, (int) $params->get('mosaic_per_view', 0));
$filter   = $params->get('mosaic_filter', 1) && count($filterTags) > 1;
$sorting  = (bool) $params->get('mosaic_sorting', 0);
$gallery  = !empty($galleryTheme);

// The gallery needs fixed rows for tile sizes; masonry ignores them.
if ($gallery) {
    $style = 'grid';
}
?>
<div class="jps-mosaic jps-style-<?php echo $style; ?> jps-cols-<?php echo $columns; ?><?php echo $gallery ? ' jps-mosaic-gallery' : ''; ?>"
     id="<?php echo $id; ?>-mosaic"
     data-jps-mosaic
     data-per-view="<?php echo $perView; ?>"
     data-text-count="<?php echo H::e(Text::_('COM_JSPROCKET_N_ENTRIES')); ?>"
     <?php echo $ratio !== 'auto' ? 'style="--jps-ratio: ' . $ratio . '"' : ''; ?>>

    <?php if ($filter || $sorting) : ?>
        <div class="jps-mosaic-toolbar">
            <?php if ($filter) : ?>
                <div class="jps-mosaic-filters" role="group" aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_FILTER_LABEL')); ?>">
                    <button type="button" class="btn btn-sm jps-filter active" data-filter="*" aria-pressed="true"><?php echo Text::_('COM_JSPROCKET_FILTER_ALL'); ?></button>
                    <?php foreach ($filterTags as $key => $title) : ?>
                        <button type="button" class="btn btn-sm jps-filter" data-filter="<?php echo H::e($key); ?>" aria-pressed="false"><?php echo H::e($title); ?></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?php if ($sorting) : ?>
                <label class="jps-mosaic-sort">
                    <span class="visually-hidden"><?php echo Text::_('COM_JSPROCKET_SORT_LABEL'); ?></span>
                    <select class="form-select form-select-sm" data-sort>
                        <option value="default"><?php echo Text::_('COM_JSPROCKET_SORT_DEFAULT'); ?></option>
                        <option value="title"><?php echo Text::_('COM_JSPROCKET_SORT_TITLE'); ?></option>
                        <option value="date"><?php echo Text::_('COM_JSPROCKET_SORT_DATE'); ?></option>
                    </select>
                </label>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="jps-mosaic-grid">
