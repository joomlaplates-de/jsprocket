<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "strips", theme "cards": Bootstrap cards side by side.
 * Override: templates/<template>/html/layouts/com_jsprocket/strips/cards.php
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
    <?php foreach ($items as $i => $item) :
        $linkText = H::linkText($item);
        ?>
        <li class="jps-strip">
            <div class="card h-100 jps-card">
                <?php if ($item->image !== '') : ?>
                    <div class="jps-media"><?php echo H::image($item, 'card-img-top'); ?></div>
                <?php endif; ?>
                <div class="card-body">
                    <h3 class="card-title h5"><?php echo H::e($item->title); ?></h3>
                    <?php if ($item->subtitle !== '') : ?>
                        <p class="card-subtitle jps-subtitle mb-2"><?php echo H::e($item->subtitle); ?></p>
                    <?php endif; ?>
                    <?php if ($showText && $item->text !== '') : ?>
                        <div class="card-text jps-text"><?php echo $item->text; ?></div>
                    <?php endif; ?>
                </div>
                <?php if ($linkText !== '') : ?>
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <a class="btn btn-outline-primary btn-sm" <?php echo H::linkAttributes($item); ?>><?php echo H::e($linkText); ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </li>
    <?php endforeach; ?>
<?php require $layoutPath . '/tmpl/_close.php';
