<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;

/** @var \JoomlaPlates\Component\JSprocket\Administrator\View\Widgets\HtmlView $this */

$wa = $this->getDocument()->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('com_jsprocket');
$wa->useScript('table.columns')
    ->useScript('multiselect')
    ->useScript('com_jsprocket.admin-widgets')
    ->useStyle('com_jsprocket.admin');

/** @var \JoomlaPlates\Component\JSprocket\Administrator\Extension\JSprocketComponent $component */
$component = \Joomla\CMS\Factory::getApplication()->bootComponent('com_jsprocket');
$registry  = $component->getLayoutRegistry();

Text::script('COM_JSPROCKET_SHORTCODE_COPIED');

$user      = $this->getCurrentUser();
$listOrder = $this->escape((string) $this->state->get('list.ordering'));
$sources   = Factory::getApplication()->bootComponent('com_jsprocket')->getProviderRegistry();
$listDirn  = $this->escape((string) $this->state->get('list.direction'));
?>
<form action="<?php echo Route::_('index.php?option=com_jsprocket&view=widgets'); ?>" method="post" name="adminForm" id="adminForm">
    <div class="row">
        <div class="col-md-12">
            <div id="j-main-container" class="j-main-container">
                <?php echo LayoutHelper::render('joomla.searchtools.default', ['view' => $this]); ?>

                <?php if (empty($this->items)) : ?>
                    <div class="alert alert-info">
                        <span class="icon-info-circle" aria-hidden="true"></span><span class="visually-hidden"><?php echo Text::_('INFO'); ?></span>
                        <?php echo Text::_('JGLOBAL_NO_MATCHING_RESULTS'); ?>
                    </div>
                <?php else : ?>
                    <table class="table" id="widgetList">
                        <caption class="visually-hidden">
                            <?php echo Text::_('COM_JSPROCKET_WIDGETS_TABLE_CAPTION'); ?>,
                            <span id="orderedBy"><?php echo Text::_('JGLOBAL_SORTED_BY'); ?> </span>,
                            <span id="filteredBy"><?php echo Text::_('JGLOBAL_FILTERED_BY'); ?></span>
                        </caption>
                        <thead>
                            <tr>
                                <td class="w-1 text-center">
                                    <?php echo HTMLHelper::_('grid.checkall'); ?>
                                </td>
                                <th scope="col" class="w-1 text-center">
                                    <?php echo HTMLHelper::_('searchtools.sort', 'JSTATUS', 'a.state', $listDirn, $listOrder); ?>
                                </th>
                                <th scope="col">
                                    <?php echo HTMLHelper::_('searchtools.sort', 'JGLOBAL_TITLE', 'a.title', $listDirn, $listOrder); ?>
                                </th>
                                <th scope="col" class="w-10 d-none d-md-table-cell">
                                    <?php echo HTMLHelper::_('searchtools.sort', 'COM_JSPROCKET_HEADING_LAYOUT', 'a.layout', $listDirn, $listOrder); ?>
                                </th>
                                <th scope="col" class="w-20">
                                    <?php echo Text::_('COM_JSPROCKET_HEADING_SHORTCODE'); ?>
                                </th>
                                <th scope="col" class="w-15 d-none d-md-table-cell">
                                    <?php echo HTMLHelper::_('searchtools.sort', 'COM_JSPROCKET_HEADING_MODULE', 'm.position', $listDirn, $listOrder); ?>
                                </th>
                                <th scope="col" class="w-10 d-none d-md-table-cell">
                                    <?php echo HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_ACCESS', 'a.access', $listDirn, $listOrder); ?>
                                </th>
                                <th scope="col" class="w-10 d-none d-md-table-cell">
                                    <?php echo Text::_('JGRID_HEADING_LANGUAGE'); ?>
                                </th>
                                <th scope="col" class="w-5 d-none d-md-table-cell">
                                    <?php echo HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($this->items as $i => $item) :
                            $canEdit    = $user->authorise('core.edit', 'com_jsprocket');
                            $canCheckin = $user->authorise('core.manage', 'com_checkin') || (int) $item->checked_out === (int) $user->id || !$item->checked_out;
                            $canChange  = $user->authorise('core.edit.state', 'com_jsprocket') && $canCheckin;
                            $shortcode  = '{jsprocket id="' . (int) $item->id . '"}';
                            ?>
                            <tr class="row<?php echo $i % 2; ?>">
                                <td class="text-center">
                                    <?php echo HTMLHelper::_('grid.id', $i, $item->id, false, 'cid', 'cb', $item->title); ?>
                                </td>
                                <td class="text-center">
                                    <?php echo HTMLHelper::_('jgrid.published', $item->state, $i, 'widgets.', $canChange); ?>
                                </td>
                                <th scope="row">
                                    <?php if ($item->checked_out) : ?>
                                        <?php echo HTMLHelper::_('jgrid.checkedout', $i, $item->editor, $item->checked_out_time, 'widgets.', $canCheckin); ?>
                                    <?php endif; ?>
                                    <?php if ($canEdit) : ?>
                                        <a href="<?php echo Route::_('index.php?option=com_jsprocket&task=widget.edit&id=' . (int) $item->id); ?>">
                                            <?php echo $this->escape($item->title); ?>
                                        </a>
                                    <?php else : ?>
                                        <?php echo $this->escape($item->title); ?>
                                    <?php endif; ?>
                                    <div class="small">
                                        <?php $source = $sources->get((string) $item->provider); ?>
                                        <?php if ($source !== null) : ?>
                                            <?php echo $this->escape($source->getTitle()); ?>
                                        <?php else : ?>
                                            <span class="text-danger"><?php echo Text::sprintf('COM_JSPROCKET_PROVIDER_MISSING', $this->escape($item->provider)); ?></span>
                                        <?php endif; ?>
                                        <?php if ($item->note !== '') : ?>
                                            · <?php echo $this->escape($item->note); ?>
                                        <?php endif; ?>
                                    </div>
                                </th>
                                <td class="d-none d-md-table-cell">
                                    <?php $definition = $registry->get((string) $item->layout); ?>
                                    <?php if ($definition !== null) : ?>
                                        <?php $preview = $definition->getPreview((string) $item->theme); ?>
                                        <?php if ($preview !== '') : ?>
                                            <img class="jps-list-thumb" src="<?php echo $this->escape($preview); ?>" alt="" width="96" height="60" loading="lazy">
                                        <?php endif; ?>
                                        <?php echo $this->escape($definition->getTitle()); ?>
                                        <?php $themes = $definition->getThemes(); ?>
                                        <div class="small text-muted"><?php echo $this->escape($themes[$definition->resolveTheme((string) $item->theme)] ?? (string) $item->theme); ?></div>
                                    <?php else : ?>
                                        <?php echo $this->escape($item->layout); ?>
                                        <div class="small text-muted"><?php echo $this->escape($item->theme); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <code class="text-nowrap"><?php echo $this->escape($shortcode); ?></code>
                                        <button type="button" class="btn btn-sm btn-outline-secondary jps-copy"
                                                data-shortcode="<?php echo $this->escape($shortcode); ?>"
                                                title="<?php echo Text::_('COM_JSPROCKET_COPY_SHORTCODE'); ?>">
                                            <span class="icon-copy" aria-hidden="true"></span>
                                            <span class="visually-hidden"><?php echo Text::_('COM_JSPROCKET_COPY_SHORTCODE'); ?></span>
                                        </button>
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <?php if ($item->module_published === null) : ?>
                                        <span class="badge bg-secondary"><?php echo Text::_('COM_JSPROCKET_NO_MODULE'); ?></span>
                                    <?php else : ?>
                                        <?php if ($item->module_position) : ?>
                                            <span class="badge bg-info"><?php echo $this->escape($item->module_position); ?></span>
                                        <?php else : ?>
                                            <span class="badge bg-warning text-dark"><?php echo Text::_('JNONE'); ?></span>
                                        <?php endif; ?>
                                        <?php if ((int) $item->module_published === 1) : ?>
                                            <span class="icon-check text-success" aria-hidden="true"></span>
                                            <span class="visually-hidden"><?php echo Text::_('JPUBLISHED'); ?></span>
                                        <?php else : ?>
                                            <span class="icon-times text-danger" aria-hidden="true"></span>
                                            <span class="visually-hidden"><?php echo Text::_('JUNPUBLISHED'); ?></span>
                                        <?php endif; ?>
                                        <div class="small">
                                            <a href="<?php echo Route::_('index.php?option=com_modules&task=module.edit&id=' . (int) $item->module_id); ?>">
                                                <?php echo Text::sprintf('COM_JSPROCKET_MODULE_ID', (int) $item->module_id); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="small d-none d-md-table-cell">
                                    <?php echo $this->escape((string) $item->access_level); ?>
                                </td>
                                <td class="small d-none d-md-table-cell">
                                    <?php echo LayoutHelper::render('joomla.content.language', $item); ?>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <?php echo (int) $item->id; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>

                    <?php echo $this->pagination->getListFooter(); ?>
                <?php endif; ?>

                <input type="hidden" name="task" value="">
                <input type="hidden" name="boxchecked" value="0">
                <?php echo HTMLHelper::_('form.token'); ?>
            </div>
        </div>
    </div>
</form>
