<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Provider;

\defined('_JEXEC') or die;

use Joomla\CMS\Router\Route;
use Joomla\Database\ParameterType;
use Joomla\Registry\Registry;
use JoomlaPlates\Component\JSprocket\Site\Dto\Item;

/**
 * Own entries from #__jsprocket_items.
 */
final class CustomProvider extends AbstractProvider
{
    public function getItems(object $widget, Registry $params): array
    {
        $widgetId = (int) $widget->id;
        $query    = $this->db->createQuery()
            ->select('*')
            ->from($this->db->quoteName('#__jsprocket_items'))
            ->where($this->db->quoteName('widget_id') . ' = :widget')
            ->where($this->db->quoteName('state') . ' = 1')
            ->order($this->db->quoteName('ordering') . ' ASC')
            ->bind(':widget', $widgetId, ParameterType::INTEGER);

        $this->bindNow($query);

        $limit = (int) $params->get('display_limit', 0);

        if ($limit > 0) {
            $query->setLimit($limit);
        }

        $rows = $this->db->setQuery($query)->loadObjectList();

        $tagIds = [];

        foreach ($rows as $row) {
            $row->tag_list = array_filter(array_map('intval', explode(',', (string) $row->tag_ids)));
            $tagIds        = array_merge($tagIds, $row->tag_list);
        }

        $tagTitles = $this->loadTagTitles($tagIds);
        $items     = [];

        foreach ($rows as $row) {
            [$url, $width, $height] = $this->resolveImage((string) $row->image);

            $titles = array_map(static fn (int $id): string => $tagTitles[$id] ?? '', $row->tag_list);
            $titles = array_merge($titles, explode(',', (string) $row->tags));

            $items[] = new Item(
                id: 'c' . (int) $row->id,
                title: (string) $row->title,
                subtitle: (string) $row->subtitle,
                text: (string) $row->text,
                image: $url,
                imageAlt: (string) $row->image_alt,
                imageWidth: $width,
                imageHeight: $height,
                link: $this->routeLink((string) $row->link_url),
                linkText: (string) $row->link_text,
                linkTarget: (string) $row->link_target,
                tags: $this->buildTags($titles),
                dateStart: $row->date_start ?: null,
                dateEnd: $row->date_end ?: null,
                extra: (new Registry($row->extra ?: '{}'))->toArray(),
                source: 'custom',
            );
        }

        return $items;
    }

    /**
     * Internal links ("index.php?option=…", e.g. from the menu item picker) become SEF URLs.
     */
    private function routeLink(string $link): string
    {
        $link = trim($link);

        if (str_starts_with($link, 'index.php?')) {
            return Route::_($link);
        }

        return $link;
    }
}
