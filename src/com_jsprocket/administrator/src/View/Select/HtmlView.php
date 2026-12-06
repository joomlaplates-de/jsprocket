<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\View\Select;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Toolbar\ToolbarHelper;
use JoomlaPlates\Component\JSprocket\Administrator\Extension\JSprocketComponent;

/**
 * "New widget": choose the layout first (like "Select a Module Type"), then the edit form opens.
 */
class HtmlView extends BaseHtmlView
{
    /** @var array<int, array{value: string, title: string, description: string, image: string, badge: int, href: string}> */
    protected array $cards = [];

    public function display($tpl = null): void
    {
        $app = Factory::getApplication();

        if (!ContentHelper::getActions('com_jsprocket')->get('core.create')) {
            $app->enqueueMessage(Text::_('JLIB_APPLICATION_ERROR_CREATE_RECORD_NOT_PERMITTED'), 'error');
            $app->redirect(Route::_('index.php?option=com_jsprocket&view=widgets', false));

            return;
        }

        /** @var JSprocketComponent $component */
        $component = $app->bootComponent('com_jsprocket');

        foreach ($component->getLayoutRegistry()->all() as $layout) {
            $this->cards[] = [
                'value'       => $layout->name,
                'title'       => $layout->getTitle(),
                'description' => $layout->getDescription(),
                'image'       => $layout->getPreview(),
                'badge'       => \count($layout->getThemes()),
                'href'        => Route::_('index.php?option=com_jsprocket&task=widget.add&jps_layout=' . rawurlencode($layout->name), false),
            ];
        }

        $this->addToolbar();

        parent::display($tpl);
    }

    protected function addToolbar(): void
    {
        $app = Factory::getApplication();
        $app->getInput()->set('hidemainmenu', true);

        ToolbarHelper::title(Text::_('COM_JSPROCKET_SELECT_LAYOUT_TITLE'), 'layer-group');

        $this->getDocument()->getToolbar()
            ->linkButton('cancel', 'JTOOLBAR_CANCEL')
            ->url(Route::_('index.php?option=com_jsprocket&view=widgets', false))
            ->icon('icon-times')
            ->buttonClass('btn btn-danger');
    }
}
