<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "sliders": image accordion. Side by side on wide widgets, stacked on narrow ones.
 * Override: templates/<template>/html/layouts/com_jsprocket/sliders/default.php
 */

\defined('_JEXEC') or die;

use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var array                                              $displayData
 * @var string                                             $id
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 */
extract($displayData);

if ($items === []) {
    return;
}

$height   = max(200, min(900, (int) $params->get('sliders_height', 420)));
$trigger  = H::option($params->get('sliders_trigger'), ['hover', 'click'], 'hover');
$overlay  = (bool) $params->get('sliders_overlay', 1);
$showText = (bool) $params->get('sliders_show_text', 1);
?>
<div class="jps-sliders<?php echo $overlay ? ' jps-overlay' : ''; ?>" data-jps-sliders data-trigger="<?php echo $trigger; ?>"
     style="--jps-height: <?php echo $height; ?>px; --jps-panels: <?php echo count($items); ?>">
    <?php foreach ($items as $i => $item) :
        $panelId  = $id . '-panel-' . $i;
        $linkText = H::linkText($item);
        ?>
        <div class="jps-slider-panel<?php echo $i === 0 ? ' is-active' : ''; ?>">
            <?php if ($item->image !== '') : ?>
                <?php echo H::image($item, 'jps-slider-img'); ?>
            <?php else : ?>
                <div class="jps-slider-img jps-placeholder" aria-hidden="true"></div>
            <?php endif; ?>

            <h3 class="jps-slider-heading">
                <button type="button" class="jps-slider-toggle" aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>" aria-controls="<?php echo $panelId; ?>">
                    <span class="jps-slider-title"><?php echo H::e($item->title); ?></span>
                </button>
            </h3>

            <div class="jps-slider-content" id="<?php echo $panelId; ?>">
                <?php if ($item->subtitle !== '') : ?>
                    <p class="jps-kicker"><?php echo H::e($item->subtitle); ?></p>
                <?php endif; ?>
                <p class="jps-slider-content-title" aria-hidden="true"><?php echo H::e($item->title); ?></p>
                <?php if ($showText && $item->text !== '') : ?>
                    <div class="jps-slider-text"><?php echo $item->text; ?></div>
                <?php endif; ?>
                <?php if ($linkText !== '') : ?>
                    <a class="btn btn-light btn-sm" <?php echo H::linkAttributes($item); ?>><?php echo H::e($linkText); ?></a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
