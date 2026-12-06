<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\View\Widget;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use JoomlaPlates\Component\JSprocket\Administrator\Extension\JSprocketComponent;

/**
 * Shows one widget as page content (menu item type "Single Widget").
 */
class HtmlView extends BaseHtmlView
{
    protected string $html = '';

    public function display($tpl = null): void
    {
        $app = Factory::getApplication();
        $id  = $app->getInput()->getInt('id');

        /** @var JSprocketComponent $component */
        $component  = $app->bootComponent('com_jsprocket');
        $this->html = $component->getWidgetRenderer()->render($id, ['context' => 'component']);

        if ($this->html === '') {
            throw new \Exception(Text::_('JERROR_PAGE_NOT_FOUND'), 404);
        }

        $menu = $app->getMenu()->getActive();

        if ($menu && $menu->getParams()->get('page_title')) {
            $this->getDocument()->setTitle($menu->getParams()->get('page_title'));
        }

        parent::display($tpl);
    }
}
