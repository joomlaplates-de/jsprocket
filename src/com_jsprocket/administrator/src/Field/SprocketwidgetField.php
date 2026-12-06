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
use Joomla\Database\DatabaseInterface;

/**
 * Widget selector (module settings, menu item type).
 */
class SprocketwidgetField extends ListField
{
    protected $type = 'Sprocketwidget';

    protected function getOptions(): array
    {
        $db    = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->createQuery()
            ->select($db->quoteName(['id', 'title', 'layout', 'state']))
            ->from($db->quoteName('#__jsprocket_widgets'))
            ->where($db->quoteName('state') . ' >= 0')
            ->order($db->quoteName('title') . ' ASC');

        $options = [];

        foreach ($db->setQuery($query)->loadObjectList() as $row) {
            $text = $row->title . ' (' . $row->layout . ', ID ' . (int) $row->id . ')';

            if ((int) $row->state === 0) {
                $text .= ' – ' . \Joomla\CMS\Language\Text::_('JUNPUBLISHED');
            }

            $options[] = HTMLHelper::_('select.option', (int) $row->id, $text);
        }

        return array_merge(parent::getOptions(), $options);
    }
}
