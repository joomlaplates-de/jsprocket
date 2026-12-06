<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "map", theme "default": map with an overlapping address card.
 * Each entry is a location (title = name, fields address, coordinates, phone, e-mail; text = extra text,
 * image = picture shown behind the placeholder). Several entries get buttons to switch the location.
 * The map is loaded only after a click (EmbedHelper + media/js/embed.js).
 * Override: templates/<template>/html/layouts/com_jsprocket/map/default.php
 */

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\EmbedHelper as Embed;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var array                                              $displayData
 * @var string                                             $id
 * @var object                                             $widget
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 */
extract($displayData);

if ($items === []) {
    return;
}

$provider  = H::option($params->get('map_provider'), ['gmaps', 'osm'], 'gmaps');
$satellite = $params->get('map_type') === 'satellite';
$zoom      = max(1, min(20, (int) $params->get('map_zoom', 15)));
$height    = max(250, min(900, (int) $params->get('map_height', 450)));
$card      = H::option($params->get('map_card'), ['left', 'right', 'none'], 'left');
$frame     = H::option($params->get('map_frame'), ['soft', 'plain'], 'soft');
$route     = trim((string) $params->get('map_route', '')) ?: Text::_('COM_JSPROCKET_MAP_ROUTE_DEFAULT');

$locations = [];

foreach ($items as $i => $item) {
    $address = trim((string) $item->get('address', ''));
    $coords  = trim((string) $item->get('coords', ''));
    $src     = Embed::mapEmbed($provider, $address, $coords, $zoom, $satellite);

    if ($src === '') {
        continue;
    }

    $locations[] = [
        'index'   => \count($locations),
        'item'    => $item,
        'address' => $address,
        'src'     => $src,
        'route'   => Embed::route($provider, $address, $coords, $zoom),
        'title'   => $item->title !== '' ? $item->title : Text::_('COM_JSPROCKET_MAP'),
    ];
}

if ($locations === []) {
    echo '<p class="jps-embed-missing">' . Text::_('COM_JSPROCKET_MAP_MISSING') . '</p>';

    return;
}

$first   = $locations[0];
$classes = ['jps-map', 'jps-map-card-' . $card, 'jps-map-frame-' . $frame, $params->get('map_gray', 0) ? 'jps-map-gray' : ''];
?>
<div class="<?php echo implode(' ', array_filter($classes)); ?>" data-jps-map>
    <?php if (\count($locations) > 1) : ?>
        <div class="jps-map-locations" role="group" aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_MAP_LOCATIONS')); ?>">
            <?php foreach ($locations as $location) : ?>
                <button type="button" class="jps-map-location" data-jps-location="<?php echo $location['index']; ?>"
                        data-src="<?php echo H::e($location['src']); ?>" data-title="<?php echo H::e($location['title']); ?>"
                        aria-pressed="<?php echo $location['index'] === 0 ? 'true' : 'false'; ?>">
                    <?php echo H::e($location['title']); ?>
                </button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php echo Embed::placeholder([
        'provider' => $provider,
        'src'      => $first['src'],
        'kind'     => 'map',
        'title'    => $first['title'],
        'poster'   => $first['item']->image,
        'style'    => '--jps-map-height: ' . $height . 'px',
    ]); ?>

    <?php if ($card !== 'none') : ?>
        <?php foreach ($locations as $location) :
            $item  = $location['item'];
            $phone = trim((string) $item->get('phone', ''));
            $tel   = (string) preg_replace('/[^0-9+]/', '', $phone);
            $email = trim((string) $item->get('email', ''));
            ?>
            <div class="jps-map-card" data-jps-location-card="<?php echo $location['index']; ?>"<?php echo $location['index'] > 0 ? ' hidden' : ''; ?>>
                <?php if ($item->title !== '') : ?>
                    <h3 class="jps-map-card-title"><?php echo H::e($item->title); ?></h3>
                <?php endif; ?>
                <?php if ($item->subtitle !== '') : ?>
                    <p class="jps-subtitle"><?php echo H::e($item->subtitle); ?></p>
                <?php endif; ?>
                <?php if ($location['address'] !== '') : ?>
                    <address><?php echo nl2br(H::e($location['address']), false); ?></address>
                <?php endif; ?>
                <?php if ($item->text !== '') : ?>
                    <div class="jps-map-card-text"><?php echo $item->text; ?></div>
                <?php endif; ?>
                <?php if ($tel !== '' || $email !== '') : ?>
                    <ul class="jps-map-card-contact">
                        <?php if ($tel !== '') : ?>
                            <li><?php echo Text::_('COM_JSPROCKET_PHONE_SHORT'); ?> <a href="tel:<?php echo H::e($tel); ?>"><?php echo H::e($phone); ?></a></li>
                        <?php endif; ?>
                        <?php if ($email !== '') : ?>
                            <li><?php echo HTMLHelper::_('email.cloak', $email); ?></li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
                <?php if ($location['route'] !== '') : ?>
                    <a class="btn btn-primary btn-sm" href="<?php echo H::e($location['route']); ?>" target="_blank" rel="noopener noreferrer"><?php echo H::e($route); ?></a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php elseif ($first['route'] !== '') : ?>
        <?php foreach ($locations as $location) : ?>
            <p class="jps-map-route" data-jps-location-card="<?php echo $location['index']; ?>"<?php echo $location['index'] > 0 ? ' hidden' : ''; ?>>
                <a class="btn btn-primary btn-sm" href="<?php echo H::e($location['route']); ?>" target="_blank" rel="noopener noreferrer"><?php echo H::e($route); ?></a>
            </p>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
