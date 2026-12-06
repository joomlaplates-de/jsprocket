<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Layout;

\defined('_JEXEC') or die;

use Joomla\Registry\Registry;
use JoomlaPlates\Component\JSprocket\Site\Dto\Item;

/**
 * Optional PHP part of a layout (layouts/<name>/layout.php returns an instance).
 * Layouts without layout.php use DefaultLayout.
 */
interface LayoutInterface
{
    /**
     * Last chance to change the entries before the theme file renders them.
     *
     * @param  Item[] $items
     * @return Item[]
     */
    public function prepare(array $items, Registry $params, object $widget): array;

    /**
     * Additional data for the theme file (merged into $displayData).
     *
     * @param  Item[] $items
     * @return array<string, mixed>
     */
    public function getDisplayData(array $items, Registry $params, object $widget): array;
}
