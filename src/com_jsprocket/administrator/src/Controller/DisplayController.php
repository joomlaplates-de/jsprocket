<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;

class DisplayController extends BaseController
{
    /**
     * Joomla would derive "com_jsprocket" from the namespace – set the real name.
     *
     * @var string
     */
    protected $option = 'com_jsprocket';

    /** @var string */
    protected $default_view = 'widgets';

    public function display($cachable = false, $urlparams = []): static
    {
        $view   = $this->input->get('view', $this->default_view);
        $layout = $this->input->get('layout', 'default');
        $id     = $this->input->getInt('id');

        // Direct access to the edit form is only allowed through the controller (checkout).
        if ($view === 'widget' && $layout === 'edit' && !$this->checkEditId('com_jsprocket.edit.widget', $id)) {
            if (!\count($this->app->getMessageQueue())) {
                $this->setMessage(Text::sprintf('JLIB_APPLICATION_ERROR_UNHELD_ID', $id), 'error');
            }

            $this->setRedirect(Route::_('index.php?option=com_jsprocket&view=widgets', false));

            return $this;
        }

        return parent::display($cachable, $urlparams);
    }
}
