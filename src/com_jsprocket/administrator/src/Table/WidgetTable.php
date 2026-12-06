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
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseInterface;
use Joomla\Event\DispatcherInterface;

/**
 * @property int    $id
 * @property string $title
 * @property string $layout
 * @property string $theme
 * @property string $provider
 * @property string $params
 * @property int    $module_id
 * @property int    $state
 */
class WidgetTable extends Table
{
    /** @var string[] */
    protected $_jsonEncode = ['params'];

    public function __construct(DatabaseInterface $db, ?DispatcherInterface $dispatcher = null)
    {
        $this->typeAlias = 'com_jsprocket.widget';

        parent::__construct('#__jsprocket_widgets', 'id', $db, $dispatcher);

        $this->setColumnAlias('published', 'state');
    }

    public function check(): bool
    {
        try {
            parent::check();
        } catch (\Exception $e) {
            $this->setError($e->getMessage());

            return false;
        }

        $this->title = trim((string) $this->title);

        if ($this->title === '') {
            $this->setError(Text::_('COM_JSPROCKET_ERROR_TITLE_REQUIRED'));

            return false;
        }

        if (!preg_match('/^[a-z0-9_]+$/', (string) $this->layout)) {
            $this->setError(Text::_('COM_JSPROCKET_ERROR_INVALID_LAYOUT'));

            return false;
        }

        if (empty($this->params)) {
            $this->params = '{}';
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
