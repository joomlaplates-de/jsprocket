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

class DefaultLayout implements LayoutInterface
{
    public function prepare(array $items, Registry $params, object $widget): array
    {
        return $items;
    }

    public function getDisplayData(array $items, Registry $params, object $widget): array
    {
        return [];
    }
}
