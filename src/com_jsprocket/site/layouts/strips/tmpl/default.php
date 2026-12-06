<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "strips", theme "default": image strips with the text on the image.
 * Override: templates/<template>/html/layouts/com_jsprocket/strips/default.php
 */

\defined('_JEXEC') or die;

use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var array                                              $displayData
 * @var string                                             $id
 * @var string                                             $layoutPath
 * @var object                                             $widget
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 */
extract($displayData);

if ($items === []) {
    return;
}

require $layoutPath . '/tmpl/_open.php';
?>
    <?php foreach ($items as $i => $item) : ?>
        <li class="jps-strip jps-strip-overlay">
            <?php if ($item->image !== '') : ?>
                <?php echo H::image($item, 'jps-strip-img'); ?>
            <?php else : ?>
                <div class="jps-strip-img jps-placeholder" aria-hidden="true"></div>
            <?php endif; ?>
            <div class="jps-strip-caption">
                <?php if ($item->subtitle !== '') : ?>
                    <span class="jps-kicker"><?php echo H::e($item->subtitle); ?></span>
                <?php endif; ?>
                <h3 class="jps-strip-title">
                    <?php if ($item->link !== '') : ?>
                        <a class="stretched-link" <?php echo H::linkAttributes($item); ?>><?php echo H::e($item->title); ?></a>
                    <?php else : ?>
                        <?php echo H::e($item->title); ?>
                    <?php endif; ?>
                </h3>
                <?php if ($showText && $item->text !== '') : ?>
                    <div class="jps-strip-text"><?php echo $item->text; ?></div>
                <?php endif; ?>
            </div>
        </li>
    <?php endforeach; ?>
<?php require $layoutPath . '/tmpl/_close.php';
