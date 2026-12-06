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
use Joomla\CMS\Layout\FileLayout;
use JoomlaPlates\Component\JSprocket\Administrator\Extension\JSprocketComponent;
use JoomlaPlates\Component\JSprocket\Site\Layout\LayoutRegistry;

/**
 * All available layouts (component + active site template).
 *
 * Rendered compact: the chosen layout as a small card with a "Change" button, which opens a dialog
 * with all layouts as picture cards and a search. Add picker="false" to the field XML to get a plain
 * select list instead.
 */
class SprocketlayoutField extends ListField
{
    protected $type = 'Sprocketlayout';

    protected function getOptions(): array
    {
        $options = [];

        foreach ($this->getRegistry()->all() as $layout) {
            $options[] = HTMLHelper::_('select.option', $layout->name, $layout->getTitle());
        }

        return array_merge(parent::getOptions(), $options);
    }

    protected function getInput(): string
    {
        if ((string) $this->element['picker'] === 'false') {
            return parent::getInput();
        }

        $cards = [];

        foreach ($this->getRegistry()->all() as $layout) {
            $cards[] = [
                'value'       => $layout->name,
                'title'       => $layout->getTitle(),
                'description' => $layout->getDescription(),
                'image'       => $layout->getPreview(),
                'badge'       => \count($layout->getThemes()),
            ];
        }

        $selected = (string) $this->value;
        $values   = array_column($cards, 'value');
        $selected = \in_array($selected, $values, true) ? $selected : (string) ($values[0] ?? '');
        $current  = $cards[(int) array_search($selected, $values, true)] ?? null;

        $layout = new FileLayout('layoutfield', JPATH_ADMINISTRATOR . '/components/com_jsprocket/layouts');

        return $layout->render([
            'id'      => $this->id,
            'current' => $current,
            'label'   => strip_tags((string) $this->getTitle()),
            'picker'  => $this->renderPicker($cards, $selected),
        ]);
    }

    /**
     * @param array<int, array{value: string, title: string, description: string, image: string, badge?: int}> $cards
     */
    protected function renderPicker(array $cards, string $selected): string
    {
        $layout = new FileLayout('picker', JPATH_ADMINISTRATOR . '/components/com_jsprocket/layouts');

        return $layout->render([
            'id'       => $this->id,
            'name'     => $this->name,
            'cards'    => $cards,
            'selected' => $selected !== '' ? $selected : (string) ($cards[0]['value'] ?? ''),
            'onchange' => (string) $this->element['onchange'],
            'size'     => (string) ($this->element['picker_size'] ?? 'md'),
            'required' => $this->required,
            'label'    => strip_tags((string) $this->getTitle()),
        ]);
    }

    protected function getRegistry(): LayoutRegistry
    {
        /** @var JSprocketComponent $component */
        $component = Factory::getApplication()->bootComponent('com_jsprocket');

        return $component->getLayoutRegistry();
    }
}
