<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Dto\Item;

/**
 * Small helpers for theme files (and template overrides).
 *
 *   use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;
 *   echo H::image($item, 'card-img-top');
 */
final class ItemHelper
{
    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Link text of the entry; entries of other sources than own entries fall back to "Read more".
     */
    public static function linkText(Item $item): string
    {
        if ($item->link === '') {
            return '';
        }

        if ($item->linkText !== '') {
            return $item->linkText;
        }

        // Own entries without a link text get no button (on purpose); all other sources (articles, contacts,
        // feeds …) have no field for it and get "Read more"
        return $item->source !== 'custom' ? Text::_('COM_JSPROCKET_READ_MORE') : '';
    }

    /**
     * href + target/rel attributes.
     */
    public static function linkAttributes(Item $item): string
    {
        $attributes = 'href="' . self::e($item->link) . '"';

        if ($item->linkTarget === '_blank') {
            $attributes .= ' target="_blank" rel="noopener"';
        }

        return $attributes;
    }

    /**
     * <img> with width/height (no layout shift), lazy loading and async decoding.
     *
     * @param array<string, string> $attributes  extra attributes, e.g. ['fetchpriority' => 'high']
     */
    public static function image(Item $item, string $class = '', bool $lazy = true, array $attributes = []): string
    {
        if ($item->image === '') {
            return '';
        }

        $html = '<img src="' . self::e($item->image) . '" alt="' . self::e($item->imageAlt) . '"';

        if ($class !== '') {
            $html .= ' class="' . self::e($class) . '"';
        }

        if ($item->imageWidth > 0 && $item->imageHeight > 0) {
            $html .= ' width="' . $item->imageWidth . '" height="' . $item->imageHeight . '"';
        }

        $html .= $lazy ? ' loading="lazy"' : '';
        $html .= ' decoding="async"';

        foreach ($attributes as $name => $value) {
            $html .= ' ' . self::e($name) . '="' . self::e($value) . '"';
        }

        return $html . '>';
    }

    /**
     * Optional icon (extra field "icon", e.g. "fa-solid fa-star" from Joomla's Font Awesome).
     */
    public static function icon(Item $item, string $class = 'jps-icon'): string
    {
        $icon = trim((string) $item->get('icon', ''));

        if ($icon === '' || !preg_match('/^[a-z0-9 _-]+$/i', $icon)) {
            return '';
        }

        // Joomla ships Font Awesome; most templates load it already, otherwise this does.
        $document = \Joomla\CMS\Factory::getApplication()->getDocument();

        if ($document instanceof \Joomla\CMS\Document\HtmlDocument && str_contains($icon, 'fa-')) {
            $document->getWebAssetManager()->useStyle('fontawesome');
        }

        return '<span class="' . self::e($class . ' ' . $icon) . '" aria-hidden="true"></span>';
    }

    /**
     * Custom fields of the entry as a description list – for template overrides, e.g.
     *   echo H::fields($item, ['price', 'size']);
     * Values are the HTML Joomla renders for the field; empty fields are left out.
     *
     * @param string[] $names  only these fields, in this order (empty = all)
     */
    public static function fields(Item $item, array $names = [], string $class = 'jps-fields'): string
    {
        $fields = $names === [] ? $item->fields : array_intersect_key(array_replace(array_flip($names), $item->fields), $item->fields);

        if ($fields === []) {
            return '';
        }

        $html = '<dl class="' . self::e($class) . '">';

        foreach ($fields as $name => $field) {
            $html .= '<dt class="jps-field-' . self::e((string) $name) . '">' . self::e($field['label']) . '</dt>'
                . '<dd class="jps-field-' . self::e((string) $name) . '">' . $field['value'] . '</dd>';
        }

        return $html . '</dl>';
    }

    /**
     * Unix timestamp of the entry date (0 = none) – used for sorting on the client.
     */
    public static function timestamp(Item $item): int
    {
        return $item->dateStart ? (int) strtotime($item->dateStart . ' UTC') : 0;
    }

    /**
     * Allowed value or default.
     *
     * @param string[] $allowed
     */
    public static function option(mixed $value, array $allowed, string $default): string
    {
        $value = (string) $value;

        return \in_array($value, $allowed, true) ? $value : $default;
    }
}
