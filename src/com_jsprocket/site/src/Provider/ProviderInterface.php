<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Provider;

\defined('_JEXEC') or die;

use Joomla\Registry\Registry;
use JoomlaPlates\Component\JSprocket\Site\Dto\Item;

interface ProviderInterface
{
    /**
     * @param  object   $widget  Row of #__jsprocket_widgets
     * @return Item[]
     */
    public function getItems(object $widget, Registry $params): array;
}
