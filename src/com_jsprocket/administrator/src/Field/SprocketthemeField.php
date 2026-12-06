<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use JoomlaPlates\Component\JSprocket\Site\Layout\LayoutDefinition;

/**
 * Themes of the layout currently selected in the form, as picture cards.
 */
class SprocketthemeField extends SprocketlayoutField
{
    protected $type = 'Sprockettheme';

    protected function getOptions(): array
    {
        $options = [];

        foreach ($this->getLayout()?->getThemes() ?? [] as $value => $title) {
            $options[] = HTMLHelper::_('select.option', $value, $title);
        }

        return $options;
    }

    protected function getInput(): string
    {
        $layout = $this->getLayout();

        if ($layout === null || (string) $this->element['picker'] === 'false') {
            return \Joomla\CMS\Form\Field\ListField::getInput();
        }

        $cards = [];

        foreach ($layout->getThemes() as $value => $title) {
            $cards[] = [
                'value'       => (string) $value,
                'title'       => $title,
                'description' => '',
                'image'       => $layout->getPreview((string) $value),
            ];
        }

        return $this->renderPicker($cards, $layout->resolveTheme((string) $this->value));
    }

    private function getLayout(): ?LayoutDefinition
    {
        $registry = $this->getRegistry();

        return $registry->get((string) $this->form->getValue('layout')) ?? $registry->getDefault();
    }
}
