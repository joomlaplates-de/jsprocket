<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "progress", shared by the themes "bars" and "rings".
 * Entry: title = label, fields value (0–100), value text (shown instead of "80 %"), colour; text = optional.
 * Bars/rings fill and the numbers count up once visible (media/js/counter.js); without JavaScript they are full.
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var string                                             $id
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 * @var bool                                               $rings   set by the theme file
 */

if ($items === []) {
    return;
}

$columns  = (int) $params->get('progress_columns', 0);
$columns  = $columns >= 1 && $columns <= 6 ? $columns : ($rings ? min(4, \count($items)) : 1);
$size     = H::option($params->get('progress_size'), ['s', 'm', 'l'], 'm');
$showVal  = (bool) $params->get('progress_value', 1);
$duration = max(0, min(5000, (int) $params->get('progress_duration', 1600)));
$classes  = ['jps-progress', $rings ? 'jps-progress-rings' : 'jps-progress-bars', 'jps-size-' . $size];
?>
<div class="<?php echo implode(' ', $classes); ?>" style="--jps-columns: <?php echo $columns; ?>; --jps-progress-duration: <?php echo $duration; ?>ms"
     data-jps-counter data-duration="<?php echo $duration; ?>">
    <?php foreach ($items as $i => $item) :
        $value   = max(0, min(100, (int) $item->get('value', 0)));
        $text    = trim((string) $item->get('value_text', ''));
        $color   = (string) $item->get('color', '');
        $color   = preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i', $color) ? $color : '';
        $labelId = $id . '-progress-' . $i;
        $style   = '--jps-value: ' . $value . ($color !== '' ? '; --jps-progress-color: ' . $color : '');
        $number  = $text !== ''
            ? '<span class="jps-progress-number">' . H::e($text) . '</span>'
            : '<span class="jps-progress-number"><span data-jps-count="' . $value . '" data-decimals="0">' . $value . '</span>' . H::e(Text::_('COM_JSPROCKET_PERCENT_SIGN')) . '</span>';
        ?>
        <div class="jps-progress-item jps-item" style="<?php echo $style; ?>">
            <?php if ($rings) : ?>
                <div class="jps-progress-ring" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo $value; ?>"
                    <?php echo $text !== '' ? ' aria-valuetext="' . H::e($text) . '"' : ''; ?> aria-labelledby="<?php echo $labelId; ?>">
                    <svg viewBox="0 0 120 120" aria-hidden="true" focusable="false">
                        <circle class="jps-progress-track" cx="60" cy="60" r="52" pathLength="100"></circle>
                        <circle class="jps-progress-fill" cx="60" cy="60" r="52" pathLength="100"></circle>
                    </svg>
                    <?php echo $showVal ? $number : ''; ?>
                </div>
                <p class="jps-progress-label" id="<?php echo $labelId; ?>"><?php echo H::e($item->title); ?></p>
            <?php else : ?>
                <div class="jps-progress-head">
                    <span class="jps-progress-label" id="<?php echo $labelId; ?>"><?php echo H::e($item->title); ?></span>
                    <?php echo $showVal ? $number : ''; ?>
                </div>
                <div class="jps-progress-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo $value; ?>"
                    <?php echo $text !== '' ? ' aria-valuetext="' . H::e($text) . '"' : ''; ?> aria-labelledby="<?php echo $labelId; ?>">
                    <span class="jps-progress-fill"></span>
                </div>
            <?php endif; ?>
            <?php if ($item->subtitle !== '') : ?>
                <p class="jps-subtitle"><?php echo H::e($item->subtitle); ?></p>
            <?php endif; ?>
            <?php if ($item->text !== '') : ?>
                <div class="jps-progress-text"><?php echo $item->text; ?></div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
