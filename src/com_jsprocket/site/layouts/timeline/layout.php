<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "timeline": optional sorting by date, date text per entry.
 * The date text is the field "date_label" of the entry (free text such as "2008" or "Spring 2015"); without it the
 * start date (own entries) or the publishing date (articles) is formatted as year, month or full date.
 */

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\Registry\Registry;
use JoomlaPlates\Component\JSprocket\Site\Dto\Item;
use JoomlaPlates\Component\JSprocket\Site\Layout\DefaultLayout;

return new class () extends DefaultLayout {
    public function prepare(array $items, Registry $params, object $widget): array
    {
        $order = (string) $params->get('timeline_order', '');

        if ($order !== 'asc' && $order !== 'desc') {
            return $items;
        }

        // Entries without a date stay at the end, ties keep the entered order (stable sort).
        $key = fn (Item $item): string => $this->valid($item->dateStart) ? (string) $item->dateStart : '';
        $sign = $order === 'desc' ? -1 : 1;

        usort($items, static function (Item $a, Item $b) use ($key, $sign): int {
            $ka = $key($a);
            $kb = $key($b);

            if ($ka === '' || $kb === '') {
                return ($ka === '') <=> ($kb === '');
            }

            return $sign * strcmp($ka, $kb);
        });

        return $items;
    }

    /**
     * $dates[index] = ['text' => shown text, 'iso' => Y-m-d for <time> or ''].
     */
    public function getDisplayData(array $items, Registry $params, object $widget): array
    {
        $format = match ((string) $params->get('timeline_date_format', 'year')) {
            'month' => 'F Y',
            'day'   => Text::_('DATE_FORMAT_LC3'),
            'none'  => '',
            default => 'Y',
        };
        $dates = [];

        foreach ($items as $i => $item) {
            $label = trim((string) $item->get('date_label', ''));
            $valid = $this->valid($item->dateStart);
            $iso   = $valid ? HTMLHelper::_('date', $item->dateStart, 'Y-m-d') : '';

            if ($label === '' && $valid && $format !== '') {
                $label = HTMLHelper::_('date', $item->dateStart, $format);
            }

            $dates[$i] = ['text' => $label, 'iso' => $iso];
        }

        return ['dates' => $dates];
    }

    private function valid(?string $date): bool
    {
        return $date !== null && $date !== '' && !str_starts_with($date, '0000');
    }
};
