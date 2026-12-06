<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\Table;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseInterface;
use Joomla\Event\DispatcherInterface;

/**
 * Own entry (provider "custom"). Layout-specific values live in `extra` (JSON).
 */
class ItemTable extends Table
{
    /** @var string[] */
    protected $_jsonEncode = ['extra'];

    public function __construct(DatabaseInterface $db, ?DispatcherInterface $dispatcher = null)
    {
        $this->typeAlias = 'com_jsprocket.item';

        parent::__construct('#__jsprocket_items', 'id', $db, $dispatcher);

        $this->setColumnAlias('published', 'state');
    }

    public function check(): bool
    {
        $this->title    = trim((string) $this->title);
        $this->text     = (string) $this->text;
        $this->extra    = empty($this->extra) ? '{}' : $this->extra;

        foreach (['date_start', 'date_end', 'publish_up', 'publish_down'] as $column) {
            if (empty($this->$column)) {
                $this->$column = null;
            }
        }

        return true;
    }

    public function store($updateNulls = true): bool
    {
        $now  = Factory::getDate()->toSql();
        $user = Factory::getApplication()->getIdentity();

        if (empty($this->id)) {
            $this->created    = $this->created ?: $now;
            $this->created_by = $this->created_by ?: (int) $user?->id;
        }

        $this->modified    = $now;
        $this->modified_by = (int) $user?->id;

        return parent::store($updateNulls);
    }
}
