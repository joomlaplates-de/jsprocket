<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Module\JSprocket\Site\Dispatcher;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use JoomlaPlates\Component\JSprocket\Administrator\Extension\JSprocketComponent;

/**
 * Renders the linked widget through the shared WidgetRenderer of com_jsprocket.
 * Outputs nothing when the component is missing/disabled or the widget is not visible.
 */
class Dispatcher extends AbstractModuleDispatcher
{
    protected function getLayoutData(): array|false
    {
        $data     = parent::getLayoutData();
        $widgetId = (int) $data['params']->get('widget_id', 0);

        if ($widgetId <= 0 || !ComponentHelper::isEnabled('com_jsprocket')) {
            return false;
        }

        $component = $this->getApplication()->bootComponent('com_jsprocket');

        if (!$component instanceof JSprocketComponent) {
            return false;
        }

        $html = $component->getWidgetRenderer()->render($widgetId, [
            'context' => 'module',
            'class'   => trim((string) $data['params']->get('moduleclass_sfx', '')),
        ]);

        if ($html === '') {
            return false;
        }

        $data['html'] = $html;

        return $data;
    }
}
