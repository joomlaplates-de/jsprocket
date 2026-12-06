<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\ParameterType;
use Joomla\Database\QueryInterface;
use JoomlaPlates\Component\JSprocket\Administrator\Service\ModuleSync;

/**
 * Widget list with the linked module (position + state) for the overview.
 */
class WidgetsModel extends ListModel
{
    /**
     * Joomla would derive "com_jsprocket" from the namespace – set the real name.
     *
     * @var string
     */
    protected $option = 'com_jsprocket';

    public function __construct($config = [], ?MVCFactoryInterface $factory = null)
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = [
                'id', 'a.id',
                'title', 'a.title',
                'layout', 'a.layout',
                'provider', 'a.provider',
                'state', 'a.state', 'published',
                'access', 'a.access', 'access_level',
                'language', 'a.language',
                'ordering', 'a.ordering',
                'module_position', 'm.position',
            ];
        }

        parent::__construct($config, $factory);
    }

    protected function populateState($ordering = 'a.id', $direction = 'desc'): void
    {
        parent::populateState($ordering, $direction);
    }

    protected function getStoreId($id = ''): string
    {
        $id .= ':' . $this->getState('filter.search');
        $id .= ':' . $this->getState('filter.published');
        $id .= ':' . $this->getState('filter.layout');
        $id .= ':' . $this->getState('filter.provider');
        $id .= ':' . $this->getState('filter.access');
        $id .= ':' . $this->getState('filter.language');

        return parent::getStoreId($id);
    }

    protected function getListQuery(): QueryInterface
    {
        $db    = $this->getDatabase();
        $query = $db->createQuery();

        $query->select('a.*')
            ->select($db->quoteName('ag.title', 'access_level'))
            ->select($db->quoteName('uc.name', 'editor'))
            ->select($db->quoteName(['l.title', 'l.image'], ['language_title', 'language_image']))
            ->select($db->quoteName(['m.position', 'm.published'], ['module_position', 'module_published']))
            ->from($db->quoteName('#__jsprocket_widgets', 'a'))
            ->join('LEFT', $db->quoteName('#__viewlevels', 'ag'), $db->quoteName('ag.id') . ' = ' . $db->quoteName('a.access'))
            ->join('LEFT', $db->quoteName('#__users', 'uc'), $db->quoteName('uc.id') . ' = ' . $db->quoteName('a.checked_out'))
            ->join('LEFT', $db->quoteName('#__languages', 'l'), $db->quoteName('l.lang_code') . ' = ' . $db->quoteName('a.language'))
            ->join(
                'LEFT',
                $db->quoteName('#__modules', 'm'),
                $db->quoteName('m.id') . ' = ' . $db->quoteName('a.module_id')
                . ' AND ' . $db->quoteName('m.module') . ' = ' . $db->quote(ModuleSync::MODULE)
            );

        $published = (string) $this->getState('filter.published');

        if (is_numeric($published)) {
            $state = (int) $published;
            $query->where($db->quoteName('a.state') . ' = :state')
                ->bind(':state', $state, ParameterType::INTEGER);
        } elseif ($published === '') {
            $query->whereIn($db->quoteName('a.state'), [0, 1]);
        }

        foreach (['layout', 'provider', 'language'] as $filter) {
            $value = (string) $this->getState('filter.' . $filter);

            if ($value !== '') {
                $query->where($db->quoteName('a.' . $filter) . ' = :' . $filter)
                    ->bind(':' . $filter, $value);
            }
        }

        $access = (int) $this->getState('filter.access');

        if ($access > 0) {
            $query->where($db->quoteName('a.access') . ' = :access')
                ->bind(':access', $access, ParameterType::INTEGER);
        }

        $search = trim((string) $this->getState('filter.search'));

        if ($search !== '') {
            if (stripos($search, 'id:') === 0) {
                $id = (int) substr($search, 3);
                $query->where($db->quoteName('a.id') . ' = :id')
                    ->bind(':id', $id, ParameterType::INTEGER);
            } else {
                $like = '%' . str_replace(' ', '%', $search) . '%';
                $query->where('(' . $db->quoteName('a.title') . ' LIKE :search1 OR ' . $db->quoteName('a.note') . ' LIKE :search2)')
                    ->bind([':search1', ':search2'], $like);
            }
        }

        $ordering  = (string) $this->state->get('list.ordering', 'a.id');
        $direction = strtoupper((string) $this->state->get('list.direction', 'DESC')) === 'ASC' ? 'ASC' : 'DESC';

        $query->order($db->escape($ordering) . ' ' . $direction);

        return $query;
    }
}
