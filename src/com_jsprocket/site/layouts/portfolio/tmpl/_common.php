<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Portfolio: settings and helpers shared by the themes "grid" and "stripes".
 * Files starting with "_" are partials and do not appear as themes.
 *
 * Defines: $modal (bool), $modalStyle, $entryLink(Item, int): string (attributes of the main link),
 *          $entryTemplate(Item): string (<template> with the body for own entries), $filterKeys(Item): string[],
 *          $filters (key => title)
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Filter\OutputFilter;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
use JoomlaPlates\Component\JSprocket\Site\Dto\Item;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

$modal      = H::option($params->get('portfolio_click'), ['modal', 'link'], 'modal') === 'modal';
$modalStyle = H::option($params->get('portfolio_modal_style'), ['split', 'centered', 'full'], 'split');
$filterBy   = H::option($params->get('portfolio_filter'), ['none', 'category', 'tags'], 'none');

if ($modal) {
    foreach (['CLOSE', 'PREVIOUS', 'NEXT', 'OPEN_PAGE', 'LOADING', 'LOAD_ERROR'] as $key) {
        Text::script('COM_JSPROCKET_' . $key);
    }
}

$endpoint = rtrim(Uri::root(true), '/') . '/index.php?option=com_jsprocket&task=article.show&id=';

/**
 * Attributes of the main link of an entry: real URL + data for the modal.
 */
$entryLink = static function (Item $item, int $index) use ($modal, $endpoint, $id): string {
    $articleId = (int) $item->get('article_id', 0);
    $href      = $item->link !== '' ? $item->link : '#' . $id . '-entry-' . $index;

    if (!$modal) {
        return $item->link !== '' ? H::linkAttributes($item) : 'href="' . H::e($href) . '"';
    }

    $attrs = [
        'href'                 => $href,
        'data-jps-modal-item'  => '',
        'aria-haspopup'        => 'dialog',
        'data-title'           => $item->title,
        'data-meta'            => $item->subtitle,
        'data-image'           => $item->image,
        'data-image-alt'       => $item->imageAlt,
    ];

    if ($articleId > 0) {
        $attrs['data-src'] = $endpoint . $articleId;
    }

    $html = '';

    foreach ($attrs as $name => $value) {
        $html .= ' ' . $name . ($value === '' && $name === 'data-jps-modal-item' ? '' : '="' . H::e((string) $value) . '"');
    }

    return trim($html);
};

/**
 * Own entries carry their text along (articles are loaded when the modal opens).
 */
$entryTemplate = static function (Item $item) use ($modal): string {
    if (!$modal || (int) $item->get('article_id', 0) > 0 || $item->text === '') {
        return '';
    }

    return '<template class="jps-modal-tpl">' . $item->text . '</template>';
};

$filterKeys = static function (Item $item) use ($filterBy): array {
    if ($filterBy === 'category') {
        $title = (string) ($item->get('category', '') ?: $item->subtitle);
        $key   = OutputFilter::stringURLSafe($title);

        return $key !== '' ? [$key => $title] : [];
    }

    if ($filterBy === 'tags') {
        return array_column($item->tags, 'title', 'key');
    }

    return [];
};

$filters = [];

foreach ($items as $item) {
    $filters += $filterKeys($item);
}
