<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\View\Widget;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\GenericDataException;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\Toolbar;
use Joomla\CMS\Toolbar\ToolbarHelper;
use JoomlaPlates\Component\JSprocket\Administrator\Model\WidgetModel;

class HtmlView extends BaseHtmlView
{
    protected ?Form $form = null;

    protected ?object $item = null;

    protected bool $moduleInstalled = true;

    public function display($tpl = null): void
    {
        /** @var WidgetModel $model */
        $model = $this->getModel();

        // The module position field and its strings come from com_modules.
        $app = Factory::getApplication();
        $app->bootComponent('com_modules');
        $app->getLanguage()->load('com_modules', JPATH_ADMINISTRATOR);

        $this->form            = $model->getForm() ?: null;
        $this->item            = $model->getItem() ?: null;
        $this->moduleInstalled = $model->isModuleInstalled();

        if (\count($errors = $model->getErrors())) {
            throw new GenericDataException(implode("\n", $errors), 500);
        }

        $this->addToolbar();

        parent::display($tpl);
    }

    protected function addToolbar(): void
    {
        Factory::getApplication()->getInput()->set('hidemainmenu', true);

        $user       = $this->getCurrentUser();
        $isNew      = empty($this->item->id);
        $checkedOut = !empty($this->item->checked_out) && (int) $this->item->checked_out !== (int) $user->id;
        $canDo      = ContentHelper::getActions('com_jsprocket');
        $toolbar    = $this->getDocument()->getToolbar();

        ToolbarHelper::title(
            Text::_($isNew ? 'COM_JSPROCKET_WIDGET_NEW' : 'COM_JSPROCKET_WIDGET_EDIT'),
            'layer-group'
        );

        $canSave = $isNew ? $canDo->get('core.create') : (!$checkedOut && $canDo->get('core.edit'));

        if ($canSave) {
            $toolbar->apply('widget.apply');
        }

        $saveGroup = $toolbar->dropdownButton('save-group');
        $saveGroup->configure(
            static function (Toolbar $childBar) use ($canSave, $canDo, $isNew): void {
                if ($canSave) {
                    $childBar->save('widget.save');
                }

                if ($canSave && $canDo->get('core.create')) {
                    $childBar->save2new('widget.save2new');
                }

                if (!$isNew && $canDo->get('core.create')) {
                    $childBar->save2copy('widget.save2copy');
                }
            }
        );

        $toolbar->cancel('widget.cancel', $isNew ? 'JTOOLBAR_CANCEL' : 'JTOOLBAR_CLOSE');
    }
}
