<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "floating", shared by the themes "slide" and "expand".
 * Entry: title = button text, field "icon" (Font Awesome), field "color" (button colour), link with target.
 * Only the icon is visible; on hover/focus the button slides out and shows its text. On touch screens the first
 * tap opens the button and the second follows the link (media/js/sidenav.js).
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

$isHex = static fn (string $v): bool => (bool) preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i', $v);
$side  = H::option($params->get('sn_position'), ['left', 'right'], 'right');
$size  = H::option($params->get('sn_size'), ['s', 'm', 'l'], 'm');
$hide  = H::option($params->get('sn_hide'), ['none', 'phone', 'tablet'], 'none');
$top   = max(5, min(95, (int) $params->get('sn_top', 50)));
$width = max(140, min(480, (int) $params->get('fb_width', 240)));
$color = trim((string) $params->get('sn_color', ''));
$text  = trim((string) $params->get('sn_text_color', '#ffffff'));
$vars  = ['--jps-sn-top: ' . $top . '%', '--jps-fb-width: ' . $width . 'px'];

if ($isHex($color)) {
    $vars[] = '--jps-sn-bg: ' . $color;
}

if ($isHex($text)) {
    $vars[] = '--jps-sn-color: ' . $text;
}

$classes = ['jps-sn', 'jps-sn-floating', 'jps-sn-' . $theme, 'jps-sn-' . $side, 'jps-sn-size-' . $size, 'jps-sn-hide-' . $hide];
?>
<nav id="<?php echo H::e($id); ?>-nav" class="<?php echo implode(' ', $classes); ?>" style="<?php echo H::e(implode('; ', $vars)); ?>"
     aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_SN_ARIA_LINKS')); ?>" data-jps-sidenav data-jps-floating>
    <ul class="jps-sn-list">
        <?php foreach ($items as $item) :
            $label = $item->title !== '' ? $item->title : H::linkText($item);
            $icon  = H::icon($item, 'jps-sn-icon') ?: '<span class="jps-sn-icon fa-solid fa-link" aria-hidden="true"></span>';
            $own   = trim((string) $item->get('color', ''));
            ?>
            <li class="jps-sn-entry">
                <a class="jps-sn-link" <?php echo H::linkAttributes($item); ?><?php echo $isHex($own) ? ' style="--jps-sn-bg: ' . H::e($own) . '"' : ''; ?>>
                    <?php echo $icon; ?>
                    <span class="jps-sn-label"><?php echo H::e($label); ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
