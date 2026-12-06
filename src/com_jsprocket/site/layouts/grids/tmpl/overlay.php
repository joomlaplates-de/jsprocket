<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "grids", theme "overlay": image tiles, title and text appear on hover/focus.
 * Override: templates/<template>/html/layouts/com_jsprocket/grids/overlay.php
 */

\defined('_JEXEC') or die;

use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var array                                              $displayData
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 */
extract($displayData);

if ($items === []) {
    return;
}

$columns  = max(2, min(6, (int) $params->get('grids_columns', 3)));
$ratio    = H::option($params->get('grids_ratio'), ['1/1', '4/3', '3/2', '16/9', '3/4'], '4/3');
$hover    = H::option($params->get('grids_hover'), ['zoom', 'lift', 'tilt', 'grayscale', 'none'], 'zoom');
$showText = (bool) $params->get('grids_show_text', 1);
?>
<ul class="jps-grids jps-grids-overlay jps-cols-<?php echo $columns; ?> jps-hover-<?php echo $hover; ?>" style="--jps-ratio: <?php echo $ratio; ?>">
    <?php foreach ($items as $i => $item) :
        $linkText = H::linkText($item);
        ?>
        <li class="jps-grid-item jps-item" style="--jps-index: <?php echo $i % 12; ?>">
            <figure class="jps-grid-figure">
                <div class="jps-grid-media">
                    <?php if ($item->image !== '') : ?>
                        <?php echo H::image($item); ?>
                    <?php else : ?>
                        <div class="jps-placeholder" aria-hidden="true"></div>
                    <?php endif; ?>
                </div>
                <figcaption class="jps-grid-caption">
                    <h3 class="jps-grid-title">
                        <?php if ($item->link !== '') : ?>
                            <a class="stretched-link" <?php echo H::linkAttributes($item); ?>><?php echo H::e($item->title); ?></a>
                        <?php else : ?>
                            <?php echo H::e($item->title); ?>
                        <?php endif; ?>
                    </h3>
                    <?php if ($item->subtitle !== '') : ?>
                        <p class="jps-subtitle"><?php echo H::e($item->subtitle); ?></p>
                    <?php endif; ?>
                    <?php if ($showText && $item->text !== '') : ?>
                        <div class="jps-text"><?php echo $item->text; ?></div>
                    <?php endif; ?>
                    <?php if ($linkText !== '') : ?>
                        <span class="jps-more-link" aria-hidden="true"><?php echo H::e($linkText); ?> →</span>
                    <?php endif; ?>
                </figcaption>
            </figure>
        </li>
    <?php endforeach; ?>
</ul>
