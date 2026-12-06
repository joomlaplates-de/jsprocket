<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "dotnav", shared by the themes "dots" and "lines".
 * Entry: title = tooltip and accessible name, link = anchor of a section on the page (#about) or any URL.
 * With "Highlight current section" media/js/sidenav.js marks the dot of the section that is in view
 * (aria-current="true"); links to other pages are never marked.
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var string                                             $id
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 * @var string                                             $theme
 */

$items = array_values(array_filter($items, static fn ($item) => $item->link !== ''));

if ($items === []) {
    return;
}

$isHex    = static fn (string $v): bool => (bool) preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i', $v);
$side     = H::option($params->get('sn_position'), ['left', 'right'], 'right');
$size     = H::option($params->get('sn_size'), ['s', 'm', 'l'], 'm');
$hide     = H::option($params->get('sn_hide'), ['none', 'phone', 'tablet'], 'phone');
$tooltips = (bool) $params->get('sn_tooltips', 1);
$spy      = (bool) $params->get('dn_spy', 1);
$top      = max(5, min(95, (int) $params->get('sn_top', 50)));
$color    = trim((string) $params->get('sn_color', ''));
$active   = trim((string) $params->get('sn_color_hover', ''));
$vars     = ['--jps-sn-top: ' . $top . '%'];

if ($isHex($color)) {
    $vars[] = '--jps-sn-dot: ' . $color;
}

if ($isHex($active)) {
    $vars[] = '--jps-sn-active: ' . $active;
}

$classes   = ['jps-sn', 'jps-sn-dotnav', 'jps-sn-' . $theme, 'jps-sn-' . $side, 'jps-sn-size-' . $size, 'jps-sn-hide-' . $hide];
$classes[] = $tooltips ? 'jps-sn-tips' : 'jps-sn-no-tips';
?>
<nav id="<?php echo H::e($id); ?>-nav" class="<?php echo implode(' ', $classes); ?>" style="<?php echo H::e(implode('; ', $vars)); ?>"
     aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_SN_ARIA_SECTIONS')); ?>" data-jps-sidenav<?php echo $spy ? ' data-jps-spy' : ''; ?>>
    <ul class="jps-sn-list">
        <?php foreach ($items as $item) :
            $label = $item->title !== '' ? $item->title : H::linkText($item);
            ?>
            <li class="jps-sn-entry">
                <a class="jps-sn-link" <?php echo H::linkAttributes($item); ?>>
                    <span class="jps-sn-dot" aria-hidden="true"></span>
                    <span class="jps-sn-label"><?php echo H::e($label); ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
