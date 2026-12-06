<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "mosaic", theme "gallery": image tiles, title appears on hover/focus.
 * Override: templates/<template>/html/layouts/com_jsprocket/mosaic/gallery.php
 */

\defined('_JEXEC') or die;

use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var array                                              $displayData
 * @var string                                             $id
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 * @var array<string, string>                              $filterTags
 */
extract($displayData);

if ($items === []) {
    return;
}

$galleryTheme = true;

require $layoutPath . '/tmpl/_open.php';
?>
    <?php foreach ($items as $i => $item) :
        $size = H::option($item->get('mosaic_size', ''), ['', 'wide', 'tall', 'big'], '');
        ?>
        <figure class="jps-mosaic-item jps-item jps-tile<?php echo $size !== '' ? ' jps-size-' . $size : ''; ?>"
                data-tags="<?php echo H::e($item->tagKeys()); ?>"
                data-title="<?php echo H::e(mb_strtolower($item->title)); ?>"
                data-date="<?php echo H::timestamp($item); ?>"
                data-order="<?php echo $i; ?>"
                style="--jps-index: <?php echo $i % 12; ?>">
            <?php if ($item->image !== '') : ?>
                <?php echo H::image($item); ?>
            <?php else : ?>
                <div class="jps-tile-placeholder" aria-hidden="true"></div>
            <?php endif; ?>
            <figcaption class="jps-tile-caption">
                <?php if ($item->link !== '') : ?>
                    <a class="jps-tile-title stretched-link" <?php echo H::linkAttributes($item); ?>><?php echo H::e($item->title); ?></a>
                <?php else : ?>
                    <span class="jps-tile-title"><?php echo H::e($item->title); ?></span>
                <?php endif; ?>
                <?php if ($item->subtitle !== '') : ?>
                    <span class="jps-subtitle"><?php echo H::e($item->subtitle); ?></span>
                <?php endif; ?>
            </figcaption>
        </figure>
    <?php endforeach; ?>
<?php require $layoutPath . '/tmpl/_close.php';
