<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\FormController;

/**
 * Edit controller. FormController already provides add/edit/save/save2new/save2copy/cancel/reload.
 */
class WidgetController extends FormController
{
    /**
     * Joomla would derive "com_jsprocket" from the namespace – set the real name.
     *
     * @var string
     */
    protected $option = 'com_jsprocket';

    /**
     * "New" comes from the layout chooser (view=select) with the chosen layout. It is remembered, so
     * "Save & New" starts with the same layout again.
     */
    public function add(): bool
    {
        $layout = $this->input->getCmd('jps_layout', '');

        if ($layout !== '') {
            $this->app->setUserState($this->option . '.add.layout', $layout);
        }

        return parent::add();
    }
}
