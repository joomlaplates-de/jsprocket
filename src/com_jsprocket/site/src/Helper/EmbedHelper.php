<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

/**
 * Privacy-friendly embeds for the layouts "video" and "map".
 *
 * Player and map addresses are built here: only the video ID or the coordinates come from the entry,
 * host and parameters are fixed, so no other page can be embedded. Nothing is loaded from the provider
 * before the visitor clicks (two-click placeholder, media/js/embed.js).
 */
final class EmbedHelper
{
    public const PROVIDERS = ['youtube' => 'YouTube', 'vimeo' => 'Vimeo', 'gmaps' => 'Google Maps', 'osm' => 'OpenStreetMap'];

    /**
     * Kind of a video address: youtube, vimeo, file (own file on this site) or '' (not usable).
     */
    public static function videoSource(string $url): string
    {
        $url = trim($url);

        if ($url === '') {
            return '';
        }

        if (self::youtubeId($url) !== '') {
            return 'youtube';
        }

        if (self::vimeoId($url)[0] !== '') {
            return 'vimeo';
        }

        return self::videoFile($url) !== '' ? 'file' : '';
    }

    /**
     * Own video file (mp4, webm, ogg, mov) as URL; only files of this site.
     */
    public static function videoFile(string $url): string
    {
        $url = trim(explode('#', $url)[0]);

        if (!preg_match('~\.(mp4|m4v|webm|ogv|ogg|mov)(\?.*)?$~i', $url)) {
            return '';
        }

        if (preg_match('~^https?://~i', $url)) {
            return str_starts_with($url, Uri::root()) ? $url : '';
        }

        if (str_contains($url, '..') || str_starts_with($url, '//')) {
            return '';
        }

        return Uri::root(true) . '/' . ltrim($url, '/');
    }

    /** 11-character YouTube ID from watch, youtu.be, embed, shorts and live links. */
    public static function youtubeId(string $url): string
    {
        $url = trim($url);

        if (preg_match('~^[A-Za-z0-9_-]{11}$~', $url)) {
            return $url;
        }

        $parts = parse_url($url) ?: [];
        $host  = strtolower((string) preg_replace('/^(www\.|m\.)/', '', (string) ($parts['host'] ?? '')));
        $path  = (string) ($parts['path'] ?? '');

        if ($host === 'youtu.be' && preg_match('~^/([A-Za-z0-9_-]{11})~', $path, $m)) {
            return $m[1];
        }

        if (!\in_array($host, ['youtube.com', 'youtube-nocookie.com', 'music.youtube.com'], true)) {
            return '';
        }

        parse_str((string) ($parts['query'] ?? ''), $query);

        if (\is_string($query['v'] ?? null) && preg_match('~^[A-Za-z0-9_-]{11}$~', $query['v'])) {
            return $query['v'];
        }

        return preg_match('~^/(?:embed|shorts|live|v)/([A-Za-z0-9_-]{11})~', $path, $m) ? $m[1] : '';
    }

    /**
     * @return array{0: string, 1: string}  Vimeo ID and the optional hash of a private link
     */
    public static function vimeoId(string $url): array
    {
        $url = trim($url);

        if (preg_match('~^[0-9]{6,12}$~', $url)) {
            return [$url, ''];
        }

        $parts = parse_url($url) ?: [];
        $host  = strtolower((string) preg_replace('/^www\./', '', (string) ($parts['host'] ?? '')));

        if (!\in_array($host, ['vimeo.com', 'player.vimeo.com'], true)
            || !preg_match('~/([0-9]{6,12})(?:/([0-9a-f]{6,20}))?/?$~', (string) ($parts['path'] ?? ''), $m)) {
            return ['', ''];
        }

        parse_str((string) ($parts['query'] ?? ''), $query);
        $hash = $m[2] ?? '';

        if ($hash === '' && \is_string($query['h'] ?? null) && preg_match('~^[0-9a-f]{6,20}$~', $query['h'])) {
            $hash = $query['h'];
        }

        return [$m[1], $hash];
    }

    /**
     * Player address: YouTube without cookies (youtube-nocookie.com), Vimeo with Do Not Track.
     */
    public static function videoEmbed(string $url, bool $mute, bool $loop, bool $controls): string
    {
        $id = self::youtubeId($url);

        if ($id !== '') {
            $query = ['autoplay' => 1, 'rel' => 0, 'playsinline' => 1, 'mute' => (int) $mute, 'controls' => (int) $controls];

            if ($loop) {
                $query += ['loop' => 1, 'playlist' => $id];
            }

            return 'https://www.youtube-nocookie.com/embed/' . $id . '?' . http_build_query($query);
        }

        [$id, $hash] = self::vimeoId($url);

        if ($id === '') {
            return '';
        }

        $query = ['autoplay' => 1, 'dnt' => 1, 'muted' => (int) $mute, 'loop' => (int) $loop, 'controls' => (int) $controls]
            + ($hash !== '' ? ['h' => $hash] : []);

        return 'https://player.vimeo.com/video/' . $id . '?' . http_build_query($query);
    }

    /**
     * @return array{0: float, 1: float}|null  latitude, longitude from "50.11, 8.68"
     */
    public static function coords(string $value): ?array
    {
        if (!preg_match('~^\s*(-?[0-9]{1,2}(?:\.[0-9]+)?)\s*[,;]\s*(-?[0-9]{1,3}(?:\.[0-9]+)?)\s*$~', $value, $m)) {
            return null;
        }

        [$lat, $lng] = [(float) $m[1], (float) $m[2]];

        return abs($lat) <= 90 && abs($lng) <= 180 ? [$lat, $lng] : null;
    }

    /**
     * Map address. OpenStreetMap needs coordinates, Google Maps also takes the postal address.
     */
    public static function mapEmbed(string $provider, string $address, string $coords, int $zoom, bool $satellite): string
    {
        $zoom  = max(1, min(20, $zoom));
        $point = self::coords($coords);

        if ($provider === 'osm') {
            if (!$point) {
                return '';
            }

            [$lat, $lng] = $point;
            // Rough bounding box for the zoom level; the marker stays in the centre.
            $span = 360 / (2 ** $zoom);
            $bbox = [$lng - $span, $lat - $span / 2, $lng + $span, $lat + $span / 2];

            return 'https://www.openstreetmap.org/export/embed.html?' . http_build_query([
                'bbox'   => implode(',', array_map(static fn (float $n): float => round($n, 6), $bbox)),
                'layer'  => 'mapnik',
                'marker' => round($lat, 6) . ',' . round($lng, 6),
            ]);
        }

        $query = $point ? round($point[0], 6) . ',' . round($point[1], 6) : self::oneLine($address);

        if ($query === '') {
            return '';
        }

        return 'https://maps.google.com/maps?' . http_build_query(['q' => $query, 't' => $satellite ? 'k' : 'm', 'z' => $zoom, 'output' => 'embed']);
    }

    /**
     * Link that opens the place / route planner at the provider (a plain link: nothing is sent before the click).
     */
    public static function route(string $provider, string $address, string $coords, int $zoom): string
    {
        $point = self::coords($coords);

        if ($provider === 'osm') {
            if (!$point) {
                return '';
            }

            [$lat, $lng] = [round($point[0], 6), round($point[1], 6)];

            return 'https://www.openstreetmap.org/?' . http_build_query(['mlat' => $lat, 'mlon' => $lng]) . '#map=' . max(1, min(19, $zoom)) . '/' . $lat . '/' . $lng;
        }

        $target = $point ? round($point[0], 6) . ',' . round($point[1], 6) : self::oneLine($address);

        return $target === '' ? '' : 'https://www.google.com/maps/dir/?' . http_build_query(['api' => 1, 'destination' => $target]);
    }

    /**
     * Two-click placeholder: a button that loads the player/map only after a click, the notice text,
     * an optional link to the privacy policy and "always load" (remembered in the visitor's browser).
     *
     * @param array{provider: string, src: string, kind: string, title: string, poster?: string, style?: string, remember?: bool, attributes?: string} $options
     */
    public static function placeholder(array $options): string
    {
        $provider = $options['provider'];
        $name     = self::PROVIDERS[$provider] ?? '';
        $video    = $options['kind'] === 'video';
        $config   = ComponentHelper::getParams('com_jsprocket');
        $text     = trim((string) $config->get('embed_consent_text', ''));
        $text     = $text !== '' ? $text : Text::_($video ? 'COM_JSPROCKET_CONSENT_TEXT_VIDEO' : 'COM_JSPROCKET_CONSENT_TEXT_MAP');
        $privacy  = self::privacyUrl();
        $remember = $options['remember'] ?? (bool) $config->get('embed_remember', 1);
        $poster   = (string) ($options['poster'] ?? '');
        $e        = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

        $html = '<div class="jps-consent jps-consent-' . ($video ? 'video' : 'map') . '"'
            . ' data-jps-consent="' . $e($provider) . '" data-src="' . $e($options['src']) . '"'
            . ' data-title="' . $e($options['title']) . '"'
            . ' data-revoke="' . $e(Text::sprintf('COM_JSPROCKET_CONSENT_REVOKE', $name)) . '"'
            . ($options['attributes'] ?? '')
            . (($options['style'] ?? '') !== '' ? ' style="' . $e($options['style']) . '"' : '') . '>';

        if ($poster !== '') {
            $html .= '<img class="jps-consent-poster" src="' . $e($poster) . '" alt="" loading="lazy" decoding="async">';
        }

        $html .= '<div class="jps-consent-box">'
            . '<button type="button" class="jps-consent-load" data-jps-consent-load>'
            . '<span class="jps-consent-icon jps-consent-icon-' . ($video ? 'play' : 'map') . '" aria-hidden="true"></span>'
            . '<span>' . Text::_($video ? 'COM_JSPROCKET_CONSENT_PLAY' : 'COM_JSPROCKET_CONSENT_MAP') . '</span>'
            . '</button>'
            . '<p class="jps-consent-text"><strong>' . $e($name) . '</strong> · ' . nl2br($e($text), false);

        if ($privacy !== '') {
            $html .= ' <a href="' . $e($privacy) . '">' . Text::_('COM_JSPROCKET_CONSENT_PRIVACY') . '</a>';
        }

        $html .= '</p>';

        if ($remember) {
            $html .= '<label class="jps-consent-remember"><input type="checkbox" data-jps-consent-remember> '
                . $e(Text::sprintf('COM_JSPROCKET_CONSENT_REMEMBER', $name)) . '</label>';
        }

        return $html . '</div></div>';
    }

    /**
     * Privacy policy: menu item (component option) or own address.
     */
    public static function privacyUrl(): string
    {
        $config = ComponentHelper::getParams('com_jsprocket');
        $itemId = (int) $config->get('embed_privacy_menu', 0);

        if ($itemId > 0) {
            return Route::_('index.php?Itemid=' . $itemId);
        }

        return trim((string) $config->get('embed_privacy_url', ''));
    }

    private static function oneLine(string $value): string
    {
        return trim((string) preg_replace('/\s+/', ' ', strip_tags(str_ireplace(['<br>', '<br/>', '<br />', '</p>'], ' ', $value))));
    }
}
