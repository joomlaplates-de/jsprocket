<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\FileLayout;

/** @var \JoomlaPlates\Component\JSprocket\Administrator\View\Select\HtmlView $this */

$this->getDocument()->getWebAssetManager()->useScript('com_jsprocket.admin-widgets');

$base = JPATH_ADMINISTRATOR . '/components/com_jsprocket/layouts';
?>
<div class="main-card p-4 jps-select">
    <div class="jps-select-head">
        <p class="jps-select-intro"><?php echo Text::_('COM_JSPROCKET_SELECT_LAYOUT_INTRO'); ?></p>
        <?php echo (new FileLayout('search', $base))->render(['id' => 'jps-select-search', 'target' => 'jps-select-cards']); ?>
    </div>
    <?php echo (new FileLayout('picker', $base))->render([
        'id'    => 'jps-select-cards',
        'cards' => $this->cards,
        'size'  => 'lg',
        'label' => Text::_('COM_JSPROCKET_SELECT_LAYOUT_TITLE'),
    ]); ?>
</div>
