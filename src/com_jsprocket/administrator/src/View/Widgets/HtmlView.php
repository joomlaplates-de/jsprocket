<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\View\Widgets;

\defined('_JEXEC') or die;

use Joomla\CMS\Form\Form;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\GenericDataException;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Pagination\Pagination;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\Registry\Registry;
use JoomlaPlates\Component\JSprocket\Administrator\Model\WidgetsModel;

class HtmlView extends BaseHtmlView
{
    /** @var object[] */
    protected array $items = [];

    protected ?Pagination $pagination = null;

    protected ?Registry $state = null;

    public ?Form $filterForm = null;

    /** @var array<string, mixed> */
    public array $activeFilters = [];

    public function display($tpl = null): void
    {
        /** @var WidgetsModel $model */
        $model = $this->getModel();

        $this->items         = $model->getItems() ?: [];
        $this->pagination    = $model->getPagination();
        $this->state         = $model->getState();
        $this->filterForm    = $model->getFilterForm();
        $this->activeFilters = $model->getActiveFilters();

        if (\count($errors = $model->getErrors())) {
            throw new GenericDataException(implode("\n", $errors), 500);
        }

        $this->addToolbar();

        parent::display($tpl);
    }

    protected function addToolbar(): void
    {
        $canDo   = ContentHelper::getActions('com_jsprocket');
        $toolbar = $this->getDocument()->getToolbar();

        ToolbarHelper::title(Text::_('COM_JSPROCKET_MANAGER_WIDGETS'), 'layer-group');

        if ($canDo->get('core.create')) {
            // Choose the layout first (view=select), then the edit form opens with it
            $toolbar->linkButton('new', 'JTOOLBAR_NEW')
                ->url(Route::_('index.php?option=com_jsprocket&view=select', false))
                ->icon('icon-plus')
                ->buttonClass('btn btn-success');
        }

        $isTrashed = (string) $this->state->get('filter.published') === '-2';

        if ($canDo->get('core.edit.state')) {
            $dropdown = $toolbar->dropdownButton('status-group')
                ->text('JTOOLBAR_CHANGE_STATUS')
                ->toggleSplit(false)
                ->icon('icon-ellipsis-h')
                ->buttonClass('btn btn-action')
                ->listCheck(true);

            $childBar = $dropdown->getChildToolbar();
            $childBar->publish('widgets.publish')->listCheck(true);
            $childBar->unpublish('widgets.unpublish')->listCheck(true);
            $childBar->checkin('widgets.checkin')->listCheck(true);

            if (!$isTrashed) {
                $childBar->trash('widgets.trash')->listCheck(true);
            }
        }

        if ($isTrashed && $canDo->get('core.delete')) {
            $toolbar->delete('widgets.delete')
                ->text('JTOOLBAR_EMPTY_TRASH')
                ->message('JGLOBAL_CONFIRM_DELETE')
                ->listCheck(true);
        }

        if ($canDo->get('core.admin') || $canDo->get('core.options')) {
            $toolbar->preferences('com_jsprocket');
        }
    }
}
