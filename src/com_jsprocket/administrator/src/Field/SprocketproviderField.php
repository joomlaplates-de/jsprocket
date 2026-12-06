<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Field\ListField;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Administrator\Extension\JSprocketComponent;

/**
 * Content sources from the registry (component + plugins of the group "jsprocket").
 *
 * Attribute widget_layout="<name>": only the sources this layout accepts (set by WidgetModel::preprocessForm).
 * Not "layout" – Joomla uses that attribute for the render template of a field.
 * A stored source that is no longer installed stays selectable as "… (not available)", so saving the widget
 * does not silently switch it to another source.
 */
class SprocketproviderField extends ListField
{
    protected $type = 'Sprocketprovider';

    protected function getOptions(): array
    {
        /** @var JSprocketComponent $component */
        $component   = Factory::getApplication()->bootComponent('com_jsprocket');
        $registry    = $component->getProviderRegistry();
        $layoutName  = (string) $this->element['widget_layout'];
        $definitions = $layoutName !== ''
            ? $registry->forLayout($component->getLayoutRegistry()->get($layoutName))
            : $registry->all();
        $options     = [];

        foreach ($definitions as $definition) {
            $options[] = HTMLHelper::_('select.option', $definition->name, $definition->getTitle());
        }

        $value = (string) $this->value;

        if ($value !== '' && !isset($definitions[$value]) && $registry->get($value) === null) {
            $options[] = HTMLHelper::_('select.option', $value, Text::sprintf('COM_JSPROCKET_PROVIDER_MISSING', $value));
        }

        return array_merge(parent::getOptions(), $options);
    }
}
