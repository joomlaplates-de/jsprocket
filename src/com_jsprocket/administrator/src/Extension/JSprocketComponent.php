<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Extension\MVCComponent;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use JoomlaPlates\Component\JSprocket\Site\Layout\LayoutRegistry;
use JoomlaPlates\Component\JSprocket\Site\Provider\ProviderRegistry;
use JoomlaPlates\Component\JSprocket\Site\Service\WidgetRenderer;

/**
 * Component class. Gives module and plugin access to the shared services:
 *
 *   $component = Factory::getApplication()->bootComponent('com_jsprocket');
 *   echo $component->getWidgetRenderer()->render($widgetId);
 */
final class JSprocketComponent extends MVCComponent
{
    private ?WidgetRenderer $renderer = null;

    private ?LayoutRegistry $layoutRegistry = null;

    private ?ProviderRegistry $providerRegistry = null;

    public function getLayoutRegistry(): LayoutRegistry
    {
        return $this->layoutRegistry ??= new LayoutRegistry(Factory::getContainer()->get(DatabaseInterface::class));
    }

    /**
     * Content sources: own entries, Joomla articles, image folder + sources of plugins (group "jsprocket").
     */
    public function getProviderRegistry(): ProviderRegistry
    {
        return $this->providerRegistry ??= new ProviderRegistry(Factory::getContainer()->get(DatabaseInterface::class));
    }

    public function getWidgetRenderer(): WidgetRenderer
    {
        if ($this->renderer === null) {
            $db = Factory::getContainer()->get(DatabaseInterface::class);

            $this->renderer = new WidgetRenderer(
                $db,
                $this->getLayoutRegistry(),
                $this->getProviderRegistry()
            );
        }

        return $this->renderer;
    }
}
