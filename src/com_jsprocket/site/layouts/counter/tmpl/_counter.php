<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "counter", shared by the themes "default" and "cards".
 * Entry: title = label, fields number (e.g. 1250 or 4.8), prefix, suffix, icon; text = optional small text.
 * The number is in the HTML (search engines, no JavaScript); media/js/counter.js counts it up once visible.
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var string                                             $id
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 * @var string                                             $theme
 */

if ($items === []) {
    return;
}

$thousands = Text::_('THOUSANDS_SEPARATOR');
$thousands = $thousands === 'THOUSANDS_SEPARATOR' ? ',' : $thousands;
$decimal   = Text::_('DECIMALS_SEPARATOR');
$decimal   = $decimal === 'DECIMALS_SEPARATOR' ? '.' : $decimal;
$columns   = (int) $params->get('counter_columns', 0);
$columns   = $columns >= 2 && $columns <= 6 ? $columns : min(4, max(1, \count($items)));
$duration  = max(0, min(5000, (int) $params->get('counter_duration', 1600)));
$icons     = (bool) $params->get('counter_icons', 1);
$align     = H::option($params->get('counter_align'), ['center', 'start'], 'center');
?>
<div class="jps-counter jps-counter-<?php echo H::e($theme); ?> jps-align-<?php echo $align; ?>" style="--jps-columns: <?php echo $columns; ?>"
     data-jps-counter data-duration="<?php echo $duration; ?>">
    <?php foreach ($items as $item) :
        // "1.250", "1,250" and "1250" all mean 1250; "4.8" / "4,8" keep one decimal.
        $raw      = preg_replace('/\s+/u', '', (string) $item->get('number', ''));
        $decimals = preg_match('/[.,](\d{1,2})$/', $raw, $m) ? \strlen($m[1]) : 0;
        $value    = $decimals > 0
            ? (float) str_replace(',', '.', (string) preg_replace('/[.,](?=.*[.,])/', '', $raw))
            : (float) preg_replace('/\D/', '', $raw);
        $display  = number_format($value, $decimals, $decimal, $thousands);
        $prefix   = (string) $item->get('prefix', '');
        $suffix   = (string) $item->get('suffix', '');
        $icon     = $icons ? H::icon($item, 'jps-counter-glyph') : '';
        ?>
        <div class="jps-counter-item jps-item">
            <?php if ($icon !== '') : ?><span class="jps-counter-icon"><?php echo $icon; ?></span><?php endif; ?>
            <p class="jps-counter-number">
                <?php if (trim($prefix) !== '') : ?><span class="jps-counter-affix"><?php echo H::e($prefix); ?></span><?php endif; ?><span
                    data-jps-count="<?php echo $value; ?>" data-decimals="<?php echo $decimals; ?>"
                    data-thousands="<?php echo H::e($thousands); ?>" data-decimal="<?php echo H::e($decimal); ?>"><?php echo $display; ?></span><?php if (trim($suffix) !== '') : ?><span class="jps-counter-affix"><?php echo H::e($suffix); ?></span><?php endif; ?>
            </p>
            <?php if ($item->title !== '') : ?>
                <p class="jps-counter-label"><?php echo H::e($item->title); ?></p>
            <?php endif; ?>
            <?php if ($item->subtitle !== '') : ?>
                <p class="jps-subtitle"><?php echo H::e($item->subtitle); ?></p>
            <?php endif; ?>
            <?php if ($item->text !== '') : ?>
                <div class="jps-counter-text"><?php echo $item->text; ?></div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
