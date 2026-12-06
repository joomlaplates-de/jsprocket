<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "events", shared by the themes "list", "cards" and "calendar".
 * Entry: start/end date (date + time; 00:00 = all day), title, text, image, link, fields place and event type.
 * Joomla articles use the "start publishing" date. Past dates are hidden in the visitor's browser too
 * (cached pages), media/js/events.js builds the month calendar and the optional view switch.
 */

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var string                                             $id
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 * @var array                                              $dates   from layout.php
 * @var string                                             $today
 * @var string                                             $view    start view, set by the theme file
 */

$switch   = (bool) $params->get('events_switch', 0);
$hidePast = $params->get('events_past', 'hide') !== 'show';
$images   = (bool) $params->get('events_images', 1);
$columns  = max(2, min(4, (int) $params->get('events_columns', 3)));
$calendar = $view === 'calendar' || $switch;
$classes  = ['jps-events', 'jps-events-' . $view, $hidePast ? 'jps-events-hidepast' : ''];
$views    = ['list' => 'LIST', 'cards' => 'CARDS', 'calendar' => 'MONTH', 'day' => 'DAY'];
?>
<div class="<?php echo implode(' ', array_filter($classes)); ?>" style="--jps-columns: <?php echo $columns; ?>"
     data-jps-events="<?php echo H::e($view); ?>"<?php echo $switch ? ' data-jps-events-switch' : ''; ?>
     data-today="<?php echo H::e($today); ?>">

    <?php if ($switch) : ?>
        <div class="jps-ev-views" role="group" aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_EVENTS_VIEW')); ?>" data-jps-views hidden>
            <?php foreach ($views as $name => $label) : ?>
                <button type="button" class="jps-ev-btn" data-jps-view="<?php echo $name; ?>" aria-pressed="false">
                    <?php echo Text::_('COM_JSPROCKET_EVENTS_VIEW_' . $label); ?>
                </button>
            <?php endforeach; ?>
        </div>
        <div class="jps-day" hidden>
            <div class="jps-cal-head">
                <button type="button" class="jps-ev-btn jps-ev-arrow" data-jps-day="prev" aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_PREVIOUS')); ?>"><span aria-hidden="true">‹</span></button>
                <strong class="jps-day-label" aria-live="polite"></strong>
                <button type="button" class="jps-ev-btn jps-ev-arrow" data-jps-day="next" aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_NEXT')); ?>"><span aria-hidden="true">›</span></button>
                <button type="button" class="jps-ev-btn" data-jps-day="today"><?php echo Text::_('COM_JSPROCKET_EVENTS_TODAY'); ?></button>
            </div>
            <p class="jps-day-empty" hidden><?php echo Text::_('COM_JSPROCKET_EVENTS_DAY_EMPTY'); ?></p>
        </div>
    <?php endif; ?>

    <?php if ($calendar) : ?>
        <div class="jps-cal" hidden>
            <div class="jps-cal-head">
                <button type="button" class="jps-ev-btn jps-ev-arrow" data-jps-cal="prev" aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_PREVIOUS')); ?>"><span aria-hidden="true">‹</span></button>
                <strong class="jps-cal-month" aria-live="polite"></strong>
                <button type="button" class="jps-ev-btn jps-ev-arrow" data-jps-cal="next" aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_NEXT')); ?>"><span aria-hidden="true">›</span></button>
            </div>
            <div class="jps-cal-grid"></div>
        </div>
    <?php endif; ?>

    <div class="jps-ev-items">
        <?php foreach ($items as $i => $item) :
            $date     = $dates[$i] ?? ['day' => '', 'time' => '', 'endDay' => '', 'endTime' => '', 'utc' => ''];
            $past     = $date['day'] !== '' && ($date['endDay'] ?: $date['day']) < $today;
            $linkText = H::linkText($item);
            $place    = trim((string) $item->get('place', ''));
            $label    = trim((string) $item->get('label', ''));
            $multiDay = $date['endDay'] !== '' && $date['endDay'] !== $date['day'];
            $time     = $date['time'];

            if ($time !== '' && $date['endTime'] !== '' && !$multiDay) {
                $time .= ' – ' . $date['endTime'];
            }
            ?>
            <article class="jps-ev jps-item<?php echo $past ? ' is-past' : ''; ?>"
                     data-date="<?php echo H::e($date['day']); ?>" data-end="<?php echo H::e($date['endDay']); ?>" data-time="<?php echo H::e($date['time']); ?>">
                <?php if ($images && $item->image !== '') : ?>
                    <div class="jps-ev-media"><?php echo H::image($item, 'jps-ev-img'); ?></div>
                <?php endif; ?>

                <?php if ($date['day'] !== '') : ?>
                    <time class="jps-ev-date" datetime="<?php echo H::e($date['day'] . ($date['time'] !== '' ? 'T' . $date['time'] : '')); ?>">
                        <span class="jps-ev-month"><?php echo H::e(rtrim(HTMLHelper::_('date', $date['utc'], 'M'), '.')); ?></span>
                        <span class="jps-ev-day"><?php echo HTMLHelper::_('date', $date['utc'], 'j'); ?></span>
                        <span class="jps-ev-weekday"><?php echo H::e(HTMLHelper::_('date', $date['utc'], 'D')); ?></span>
                    </time>
                <?php endif; ?>

                <div class="jps-ev-body">
                    <?php if ($label !== '') : ?>
                        <p class="jps-ev-label"><?php echo H::e($label); ?></p>
                    <?php endif; ?>
                    <h3 class="jps-ev-title"><?php echo H::e($item->title); ?></h3>
                    <?php if ($item->subtitle !== '') : ?>
                        <p class="jps-subtitle"><?php echo H::e($item->subtitle); ?></p>
                    <?php endif; ?>
                    <?php if ($item->text !== '') : ?>
                        <div class="jps-ev-text"><?php echo $item->text; ?></div>
                    <?php endif; ?>
                    <?php if ($time !== '' || $multiDay || $place !== '') : ?>
                        <ul class="jps-ev-meta">
                            <?php if ($multiDay) : ?>
                                <li><span class="jps-ev-meta-icon jps-ev-icon-date" aria-hidden="true"></span>
                                    <?php echo H::e(HTMLHelper::_('date', $date['utc'], Text::_('DATE_FORMAT_LC4')) . ' – ' . HTMLHelper::_('date', (string) $item->dateEnd, Text::_('DATE_FORMAT_LC4'))); ?></li>
                            <?php endif; ?>
                            <?php if ($time !== '') : ?>
                                <li><span class="jps-ev-meta-icon jps-ev-icon-time" aria-hidden="true"></span>
                                    <span class="visually-hidden"><?php echo Text::_('COM_JSPROCKET_EVENTS_TIME'); ?>:</span> <?php echo H::e($time); ?></li>
                            <?php endif; ?>
                            <?php if ($place !== '') : ?>
                                <li><span class="jps-ev-meta-icon jps-ev-icon-place" aria-hidden="true"></span>
                                    <span class="visually-hidden"><?php echo Text::_('COM_JSPROCKET_EVENTS_PLACE'); ?>:</span> <?php echo H::e($place); ?></li>
                            <?php endif; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <?php if ($linkText !== '') : ?>
                    <div class="jps-ev-action">
                        <a class="btn btn-primary" <?php echo H::linkAttributes($item); ?>><?php echo H::e($linkText); ?></a>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="jps-ev-empty"><?php echo Text::_('COM_JSPROCKET_EVENTS_EMPTY'); ?></p>
</div>
