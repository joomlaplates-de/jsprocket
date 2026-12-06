<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "iconnav", shared by the themes "buttons" and "bar".
 * Entry: title = tooltip and accessible name, field "icon" (Font Awesome), link (URL or #anchor) with target.
 * The bar is fixed at the window edge; media/js/sidenav.js moves it to <body>, so no parent element
 * (transform, container query) can trap it. Without JavaScript it is still fixed in most templates.
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Document\HtmlDocument;
use Joomla\CMS\Factory;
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

$document = Factory::getApplication()->getDocument();

if ($document instanceof HtmlDocument) {
    $document->getWebAssetManager()->useStyle('fontawesome');
}

$side     = H::option($params->get('sn_position'), ['left', 'right'], 'left');
$size     = H::option($params->get('sn_size'), ['s', 'm', 'l'], 'm');
$shape    = H::option($params->get('sn_shape'), ['rounded', 'square', 'circle'], 'rounded');
$hide     = H::option($params->get('sn_hide'), ['none', 'phone', 'tablet'], 'none');
$tooltips = (bool) $params->get('sn_tooltips', 1);
$top      = max(5, min(95, (int) $params->get('sn_top', 50)));
$hex      = static fn (string $key): string => preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i', trim((string) $params->get($key, ''))) ? trim((string) $params->get($key)) : '';
$vars     = ['--jps-sn-top: ' . $top . '%'];

foreach (['sn_bg' => 'bg', 'sn_color' => 'color', 'sn_bg_hover' => 'bg-hover', 'sn_color_hover' => 'color-hover'] as $key => $var) {
    if ($hex($key) !== '') {
        $vars[] = '--jps-sn-' . $var . ': ' . $hex($key);
    }
}

$classes = ['jps-sn', 'jps-sn-iconnav', 'jps-sn-' . $theme, 'jps-sn-' . $side, 'jps-sn-size-' . $size, 'jps-sn-shape-' . $shape, 'jps-sn-hide-' . $hide];
$classes[] = $tooltips ? 'jps-sn-tips' : 'jps-sn-no-tips';
?>
<nav id="<?php echo H::e($id); ?>-nav" class="<?php echo implode(' ', $classes); ?>" style="<?php echo H::e(implode('; ', $vars)); ?>"
     aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_SN_ARIA_LINKS')); ?>" data-jps-sidenav>
    <ul class="jps-sn-list">
        <?php foreach ($items as $item) :
            $label = $item->title !== '' ? $item->title : H::linkText($item);
            $icon  = H::icon($item, 'jps-sn-icon') ?: '<span class="jps-sn-icon fa-solid fa-link" aria-hidden="true"></span>';
            ?>
            <li class="jps-sn-entry">
                <a class="jps-sn-link" <?php echo H::linkAttributes($item); ?>>
                    <?php echo $icon; ?>
                    <span class="jps-sn-label"><?php echo H::e($label); ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
