<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "quotes", theme "grid": all testimonials in a grid ("per view" = columns).
 * Override: templates/<template>/html/layouts/com_jsprocket/quotes/grid.php
 */

\defined('_JEXEC') or die;

/**
 * @var array                                              $displayData
 * @var string                                             $layoutPath
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 */
extract($displayData);

if ($items === []) {
    return;
}

$perView    = max(1, min(3, (int) $params->get('quotes_per_view', 1)));
$showRating = (bool) $params->get('quotes_show_rating', 1);
?>
<div class="jps-quotes jps-quotes-grid jps-per-<?php echo max(2, $perView); ?>">
    <div class="jps-quotes-row">
        <?php foreach ($items as $i => $item) : ?>
            <div class="jps-item" style="--jps-index: <?php echo $i % 12; ?>">
                <?php require $layoutPath . '/tmpl/_quote.php'; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>
