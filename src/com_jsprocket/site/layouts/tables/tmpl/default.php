<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "tables", theme "default": pricing cards.
 * Entry fields: price, price_suffix, features (one per line, "-" at the start = not included), badge, highlight.
 * Override: templates/<template>/html/layouts/com_jsprocket/tables/default.php
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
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

$columns   = max(2, min(5, (int) $params->get('tables_columns', 3)));
$align     = H::option($params->get('tables_align'), ['center', 'start'], 'center');
$showImage = (bool) $params->get('tables_show_image', 0);
?>
<div class="jps-tables jps-cols-<?php echo $columns; ?> jps-align-<?php echo $align; ?>">
    <?php foreach ($items as $i => $item) :
        $highlight = (bool) $item->get('highlight', 0);
        $badge     = trim((string) $item->get('badge', ''));
        $price     = trim((string) $item->get('price', ''));
        $suffix    = trim((string) $item->get('price_suffix', ''));
        $features  = array_filter(array_map('trim', preg_split('/\R/', (string) $item->get('features', '')) ?: []), 'strlen');
        $linkText  = H::linkText($item);
        $titleId   = $displayData['id'] . '-plan-' . $i;
        ?>
        <section class="jps-plan jps-item<?php echo $highlight ? ' is-highlight' : ''; ?>" aria-labelledby="<?php echo $titleId; ?>" style="--jps-index: <?php echo $i; ?>">
            <?php if ($badge !== '') : ?>
                <span class="jps-plan-badge"><?php echo H::e($badge); ?></span>
            <?php endif; ?>

            <?php if ($showImage && $item->image !== '') : ?>
                <div class="jps-plan-image"><?php echo H::image($item); ?></div>
            <?php endif; ?>

            <header class="jps-plan-header">
                <h3 class="jps-plan-title" id="<?php echo $titleId; ?>"><?php echo H::e($item->title); ?></h3>
                <?php if ($item->subtitle !== '') : ?>
                    <p class="jps-subtitle"><?php echo H::e($item->subtitle); ?></p>
                <?php endif; ?>
            </header>

            <?php if ($price !== '') : ?>
                <p class="jps-plan-price">
                    <span class="jps-plan-amount"><?php echo H::e($price); ?></span>
                    <?php if ($suffix !== '') : ?>
                        <span class="jps-plan-suffix"><?php echo H::e($suffix); ?></span>
                    <?php endif; ?>
                </p>
            <?php endif; ?>

            <?php if ($item->text !== '') : ?>
                <div class="jps-plan-text"><?php echo $item->text; ?></div>
            <?php endif; ?>

            <?php if ($features !== []) : ?>
                <ul class="jps-plan-features">
                    <?php foreach ($features as $feature) :
                        $excluded = str_starts_with($feature, '-');
                        $feature  = ltrim($feature, '-+ ');
                        ?>
                        <li class="<?php echo $excluded ? 'is-excluded' : 'is-included'; ?>">
                            <span class="visually-hidden"><?php echo Text::_($excluded ? 'COM_JSPROCKET_NOT_INCLUDED' : 'COM_JSPROCKET_INCLUDED'); ?>:</span>
                            <?php echo H::e($feature); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if ($linkText !== '') : ?>
                <p class="jps-plan-action">
                    <a class="btn <?php echo $highlight ? 'btn-primary' : 'btn-outline-primary'; ?> w-100" <?php echo H::linkAttributes($item); ?>><?php echo H::e($linkText); ?></a>
                </p>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</div>
