<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "mosaic": collects the filter tags for the theme files.
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Filter\OutputFilter;
use Joomla\Registry\Registry;
use JoomlaPlates\Component\JSprocket\Site\Layout\DefaultLayout;

return new class () extends DefaultLayout {
    /**
     * $filterTags: tags of all entries in order of appearance, optionally limited by "only show tags".
     */
    public function getDisplayData(array $items, Registry $params, object $widget): array
    {
        $only = [];

        foreach (explode(',', (string) $params->get('mosaic_only_tags', '')) as $title) {
            $key = OutputFilter::stringURLSafe(trim($title));

            if ($key !== '') {
                $only[$key] = true;
            }
        }

        $tags = [];

        foreach ($items as $item) {
            if ($only !== []) {
                $item->tags = array_values(array_filter($item->tags, static fn (array $tag): bool => isset($only[$tag['key']])));
            }

            foreach ($item->tags as $tag) {
                $tags[$tag['key']] ??= $tag['title'];
            }
        }

        return ['filterTags' => $tags];
    }
};
