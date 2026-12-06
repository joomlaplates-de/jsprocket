<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "events": chronological order (entries without a date last), dates in the site/user time zone.
 */

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Registry\Registry;
use JoomlaPlates\Component\JSprocket\Site\Dto\Item;
use JoomlaPlates\Component\JSprocket\Site\Layout\DefaultLayout;

return new class () extends DefaultLayout {
    public function prepare(array $items, Registry $params, object $widget): array
    {
        $key = static fn (Item $item): string => $item->dateStart ?: '9999-12-31 23:59:59';
        usort($items, static fn (Item $a, Item $b): int => strcmp($key($a), $key($b)));

        return $items;
    }

    /**
     * $dates[index] = [day (Y-m-d), time (H:i or ''), end day, end time] in local time.
     */
    public function getDisplayData(array $items, Registry $params, object $widget): array
    {
        $dates = [];

        foreach ($items as $i => $item) {
            $start = $this->local($item->dateStart);
            $end   = $this->local($item->dateEnd);

            $dates[$i] = [
                'day'     => $start[0],
                'time'    => $start[1],
                'endDay'  => $end[0],
                'endTime' => $end[1],
                'utc'     => $item->dateStart ?: '',
            ];
        }

        return ['dates' => $dates, 'today' => HTMLHelper::_('date', 'now', 'Y-m-d')];
    }

    /**
     * @return array{0: string, 1: string}  day and time; midnight counts as "all day" (no time)
     */
    private function local(?string $utc): array
    {
        if (!$utc || str_starts_with($utc, '0000')) {
            return ['', ''];
        }

        $day  = HTMLHelper::_('date', $utc, 'Y-m-d');
        $time = HTMLHelper::_('date', $utc, 'H:i');

        return [$day, $time === '00:00' ? '' : $time];
    }
};
