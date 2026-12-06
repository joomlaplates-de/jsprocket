<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "mosaic", theme "default" (cards).
 * Override: templates/<template>/html/layouts/com_jsprocket/mosaic/default.php
 *
 * The toolbar (filter, sorting) and the "load more" button live in mosaic/_toolbar.php / _more.php
 * so both themes share them.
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

$showTags = (bool) $params->get('mosaic_show_tags', 1);

require $layoutPath . '/tmpl/_open.php';
?>
    <?php foreach ($items as $i => $item) :
        $linkText = H::linkText($item);
        $size     = H::option($item->get('mosaic_size', ''), ['', 'wide', 'tall', 'big'], '');
        ?>
        <article class="jps-mosaic-item jps-item<?php echo $size !== '' ? ' jps-size-' . $size : ''; ?>"
                 data-tags="<?php echo H::e($item->tagKeys()); ?>"
                 data-title="<?php echo H::e(mb_strtolower($item->title)); ?>"
                 data-date="<?php echo H::timestamp($item); ?>"
                 data-order="<?php echo $i; ?>"
                 style="--jps-index: <?php echo $i % 12; ?>">
            <div class="card h-100 jps-card">
                <?php if ($item->image !== '') : ?>
                    <div class="jps-media">
                        <?php echo H::image($item, 'card-img-top'); ?>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <?php if ($item->title !== '') : ?>
                        <h3 class="card-title h5">
                            <?php if ($item->link !== '') : ?>
                                <a class="stretched-link" <?php echo H::linkAttributes($item); ?>><?php echo H::e($item->title); ?></a>
                            <?php else : ?>
                                <?php echo H::e($item->title); ?>
                            <?php endif; ?>
                        </h3>
                    <?php endif; ?>
                    <?php if ($item->subtitle !== '') : ?>
                        <p class="card-subtitle jps-subtitle mb-2"><?php echo H::e($item->subtitle); ?></p>
                    <?php endif; ?>
                    <?php if ($item->text !== '') : ?>
                        <div class="card-text jps-text"><?php echo $item->text; ?></div>
                    <?php endif; ?>
                </div>
                <?php if (($showTags && $item->tags !== []) || $linkText !== '') : ?>
                    <div class="card-footer jps-card-footer">
                        <?php if ($showTags) : ?>
                            <?php foreach ($item->tags as $tag) : ?>
                                <span class="badge text-bg-light jps-tag"><?php echo H::e($tag['title']); ?></span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <?php if ($linkText !== '') : ?>
                            <span class="jps-more-link" aria-hidden="true"><?php echo H::e($linkText); ?> →</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
<?php require $layoutPath . '/tmpl/_close.php';
