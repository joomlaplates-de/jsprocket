<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

/**
 * List controller: publish, unpublish, trash, delete, checkin.
 */
class WidgetsController extends AdminController
{
    /**
     * Joomla would derive "com_jsprocket" from the namespace – set the real name.
     *
     * @var string
     */
    protected $option = 'com_jsprocket';

    public function getModel($name = 'Widget', $prefix = 'Administrator', $config = ['ignore_request' => true]): BaseDatabaseModel|bool
    {
        return parent::getModel($name, $prefix, $config);
    }
}
