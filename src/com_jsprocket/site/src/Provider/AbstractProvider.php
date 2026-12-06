<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Provider;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Filter\OutputFilter;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/**
 * Shared helpers: Joomla tags with access check, tag merging, image resolving.
 */
abstract class AbstractProvider implements ProviderInterface
{
    public function __construct(protected readonly DatabaseInterface $db)
    {
    }

    /**
     * @param  int[] $ids
     * @return array<int, string> id => title (published, accessible)
     */
    protected function loadTagTitles(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));

        if ($ids === []) {
            return [];
        }

        $levels = Factory::getApplication()->getIdentity()->getAuthorisedViewLevels();
        $query  = $this->db->createQuery()
            ->select($this->db->quoteName(['id', 'title']))
            ->from($this->db->quoteName('#__tags'))
            ->whereIn($this->db->quoteName('id'), $ids)
            ->where($this->db->quoteName('published') . ' = 1')
            ->whereIn($this->db->quoteName('access'), $levels);

        return array_map('strval', $this->db->setQuery($query)->loadAssocList('id', 'title'));
    }

    /**
     * Merges Joomla tag titles and own keywords. Equal titles collapse into one entry.
     *
     * @param  string[] $titles
     * @return array<int, array{key: string, title: string}>
     */
    protected function buildTags(array $titles): array
    {
        $tags = [];

        foreach ($titles as $title) {
            $title = trim($title);
            $key   = OutputFilter::stringURLSafe($title);

            if ($title !== '' && $key !== '' && !isset($tags[$key])) {
                $tags[$key] = ['key' => $key, 'title' => $title];
            }
        }

        return array_values($tags);
    }

    /**
     * @return array{0: string, 1: int, 2: int} url, width, height
     */
    protected function resolveImage(string $value): array
    {
        if ($value === '') {
            return ['', 0, 0];
        }

        $image  = \Joomla\CMS\HTML\HTMLHelper::_('cleanImageURL', $value);
        $width  = (int) ($image->attributes['width'] ?? 0);
        $height = (int) ($image->attributes['height'] ?? 0);

        // Local pictures without stored size: read it from the file header (avoids layout shift)
        if (($width === 0 || $height === 0) && !preg_match('#^(https?:)?//#i', (string) $image->url)) {
            $path = JPATH_ROOT . '/' . ltrim(rawurldecode((string) strtok((string) $image->url, '?#')), '/');
            $real = realpath($path);

            if ($real !== false && str_starts_with($real, (string) realpath(JPATH_ROOT)) && is_file($real)) {
                $size = @getimagesize($real);

                if ($size !== false) {
                    [$width, $height] = [(int) $size[0], (int) $size[1]];
                }
            }
        }

        return [(string) $image->url, $width, $height];
    }

    protected function now(): string
    {
        return Factory::getDate()->toSql();
    }

    protected function bindNow(\Joomla\Database\QueryInterface $query, string $alias = ''): void
    {
        $prefix = $alias !== '' ? $alias . '.' : '';
        $now    = $this->now();

        $query->where('(' . $this->db->quoteName($prefix . 'publish_up') . ' IS NULL OR ' . $this->db->quoteName($prefix . 'publish_up') . ' <= :nowUp)')
            ->where('(' . $this->db->quoteName($prefix . 'publish_down') . ' IS NULL OR ' . $this->db->quoteName($prefix . 'publish_down') . ' >= :nowDown)')
            ->bind(':nowUp', $now, ParameterType::STRING)
            ->bind(':nowDown', $now, ParameterType::STRING);
    }
}
