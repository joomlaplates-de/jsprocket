<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "headlines": news ticker (slide, fade or continuous marquee).
 * Override: templates/<template>/html/layouts/com_jsprocket/headlines/default.php
 */

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var array                                              $displayData
 * @var string                                             $id
 * @var object                                             $widget
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 */
extract($displayData);

if ($items === []) {
    return;
}

$label    = trim((string) $params->get('headlines_label', ''));
$mode     = H::option($params->get('headlines_mode'), ['slide', 'fade', 'marquee'], 'slide');
$interval = max(2, (int) $params->get('headlines_interval', 5)) * 1000;
// Marquee speed in pixels per second
$speed    = ['slow' => 40, 'normal' => 70, 'fast' => 110][H::option($params->get('headlines_speed'), ['slow', 'normal', 'fast'], 'normal')];
$arrows   = $mode !== 'marquee' && count($items) > 1 && $params->get('headlines_arrows', 1);
$showDate = (bool) $params->get('headlines_show_date', 0);
$moving   = count($items) > 1 || $mode === 'marquee';

$headline = static function ($item, bool $active = false) use ($showDate): string {
    $html = '<li class="jps-headline' . ($active ? ' is-active' : '') . '">';

    if ($showDate && $item->dateStart) {
        $html .= '<time class="jps-headline-date" datetime="' . H::e(HTMLHelper::_('date', $item->dateStart, 'c')) . '">'
            . H::e(HTMLHelper::_('date', $item->dateStart, Text::_('DATE_FORMAT_LC4'))) . '</time> ';
    }

    $title = H::e($item->title);
    $html .= $item->link !== '' ? '<a ' . H::linkAttributes($item) . '>' . $title . '</a>' : '<span>' . $title . '</span>';

    return $html . '</li>';
};
?>
<div class="jps-headlines jps-headlines-<?php echo $mode; ?>" data-jps-headlines
     data-mode="<?php echo $mode; ?>" data-interval="<?php echo $interval; ?>"
     data-speed="<?php echo $speed; ?>"
     role="region" aria-label="<?php echo H::e($label !== '' ? $label : $widget->title); ?>">

    <?php if ($label !== '') : ?>
        <span class="jps-headlines-label"><?php echo H::e($label); ?></span>
    <?php endif; ?>

    <div class="jps-headlines-viewport">
        <?php if ($mode === 'marquee') : ?>
            <div class="jps-marquee">
                <ul class="jps-headlines-list"><?php foreach ($items as $item) { echo $headline($item); } ?></ul>
                <ul class="jps-headlines-list" aria-hidden="true" inert><?php foreach ($items as $item) { echo $headline($item); } ?></ul>
            </div>
        <?php else : ?>
            <ul class="jps-headlines-list">
                <?php foreach ($items as $i => $item) { echo $headline($item, $i === 0); } ?>
            </ul>
        <?php endif; ?>
    </div>

    <?php if ($arrows || $moving) : ?>
        <div class="jps-headlines-controls">
            <?php if ($arrows) : ?>
                <button type="button" class="jps-headlines-btn" data-prev aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_PREVIOUS')); ?>"><span aria-hidden="true">‹</span></button>
                <button type="button" class="jps-headlines-btn" data-next aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_NEXT')); ?>"><span aria-hidden="true">›</span></button>
            <?php endif; ?>
            <?php if ($moving) : ?>
                <button type="button" class="jps-headlines-btn" data-jps-toggle aria-pressed="false"
                        data-label-pause="<?php echo H::e(Text::_('COM_JSPROCKET_PAUSE_AUTOPLAY')); ?>"
                        data-label-play="<?php echo H::e(Text::_('COM_JSPROCKET_PLAY_AUTOPLAY')); ?>"
                        aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_PAUSE_AUTOPLAY')); ?>">
                    <span class="jps-icon-pause" aria-hidden="true"></span>
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
