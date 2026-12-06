<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "portfolio", theme "grid": masonry or even grid, title overlay, optional filter and
 * "load more"; a click opens the entry in a modal (or the page).
 * Uses the gallery grid (gallery.css / gallery.js) and the modal (modal.js).
 * Override: templates/<template>/html/layouts/com_jsprocket/portfolio/grid.php
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var array                                              $displayData
 * @var string                                             $id
 * @var object                                             $widget
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 * @var string                                             $layoutPath
 */
extract($displayData);

if ($items === []) {
    return;
}

require $layoutPath . '/tmpl/_common.php';

$masonry = H::option($params->get('portfolio_style'), ['masonry', 'grid'], 'masonry') === 'masonry';
$columns = max(2, min(6, (int) $params->get('portfolio_columns', 3)));
$ratio   = H::option($params->get('portfolio_ratio'), ['1/1', '4/3', '3/2', '16/9', '3/4'], '4/3');
$gap     = H::option($params->get('portfolio_gap'), ['none', 'small', 'medium', 'large'], 'medium');
$overlay = H::option($params->get('portfolio_overlay'), ['fade', 'bottom', 'below', 'none'], 'fade');
$hover   = H::option($params->get('portfolio_hover'), ['zoom', 'grayscale', 'none'], 'zoom');
$perView = max(0, (int) $params->get('portfolio_per_view', 0));
$step    = max(0, (int) $params->get('portfolio_step', 0)) ?: $perView;

[$rw, $rh] = array_map('intval', explode('/', $ratio));

$classes = [
    'jps-gallery',
    'jps-portfolio',
    $masonry ? 'jps-gallery-masonry' : 'jps-gallery-grid',
    'jps-cols-' . $columns,
    'jps-gap-' . $gap,
    'jps-hover-' . $hover,
    'jps-overlay-' . $overlay,
];
?>
<div class="<?php echo implode(' ', $classes); ?>"
     id="<?php echo $id; ?>-portfolio"
     data-jps-gallery
     <?php echo $modal ? 'data-jps-modal data-modal-style="' . $modalStyle . '"' : ''; ?>
     data-per-view="<?php echo $perView; ?>"
     data-step="<?php echo $step; ?>"
     data-text-status="<?php echo H::e(Text::_('COM_JSPROCKET_SHOWING_N_OF_M_ENTRIES')); ?>"
     style="--jps-r: <?php echo round($rw / max(1, $rh), 4); ?>">

    <?php if (count($filters) > 1) : ?>
        <div class="jps-portfolio-filters" role="group" aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_FILTER_LABEL')); ?>">
            <button type="button" class="btn btn-sm jps-filter active" data-filter="*" aria-pressed="true"><?php echo Text::_('COM_JSPROCKET_FILTER_ALL'); ?></button>
            <?php foreach ($filters as $key => $title) : ?>
                <button type="button" class="btn btn-sm jps-filter" data-filter="<?php echo H::e($key); ?>" aria-pressed="false"><?php echo H::e($title); ?></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <ul class="jps-gallery-list" role="list">
        <?php foreach ($items as $i => $item) :
            $hidden = $perView > 0 && $i >= $perView;
            ?>
            <li class="jps-gallery-item jps-portfolio-item" data-jps-modal-entry
                data-tags="<?php echo H::e(implode(' ', array_keys($filterKeys($item)))); ?>"
                style="--jps-index: <?php echo $i % 12; ?>"<?php echo $hidden ? ' hidden' : ''; ?>>
                <a class="jps-gallery-link jps-portfolio-link" <?php echo $entryLink($item, $i); ?>>
                    <figure class="jps-gallery-figure">
                        <?php if ($item->image !== '') : ?>
                            <?php echo H::image($item, 'jps-gallery-img'); ?>
                        <?php else : ?>
                            <span class="jps-portfolio-noimage" aria-hidden="true"></span>
                        <?php endif; ?>
                        <?php if ($overlay === 'fade' || $overlay === 'bottom') : ?>
                            <figcaption class="jps-portfolio-overlay">
                                <?php if ($item->subtitle !== '') : ?>
                                    <span class="jps-portfolio-meta"><?php echo H::e($item->subtitle); ?></span>
                                <?php endif; ?>
                                <span class="jps-portfolio-title"><?php echo H::e($item->title); ?></span>
                            </figcaption>
                        <?php endif; ?>
                    </figure>
                    <?php if ($overlay === 'below') : ?>
                        <span class="jps-portfolio-below" data-masonry-extra>
                            <span class="jps-portfolio-title"><?php echo H::e($item->title); ?></span>
                            <?php if ($item->subtitle !== '') : ?>
                                <span class="jps-portfolio-meta"><?php echo H::e($item->subtitle); ?></span>
                            <?php endif; ?>
                        </span>
                    <?php elseif ($overlay === 'none') : ?>
                        <span class="visually-hidden"><?php echo H::e($item->title); ?></span>
                    <?php endif; ?>
                </a>
                <?php echo $entryTemplate($item); ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <p class="visually-hidden" data-status aria-live="polite"></p>

    <?php if ($perView > 0 && count($items) > $perView) : ?>
        <div class="jps-gallery-more">
            <button type="button" class="btn btn-outline-primary" data-more aria-controls="<?php echo $id; ?>-portfolio">
                <?php echo Text::_('COM_JSPROCKET_LOAD_MORE'); ?>
            </button>
            <span class="jps-gallery-count" data-count><?php echo Text::sprintf('COM_JSPROCKET_SHOWING_N_OF_M_ENTRIES', $perView, count($items)); ?></span>
        </div>
    <?php endif; ?>
</div>
