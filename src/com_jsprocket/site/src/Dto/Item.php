<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Dto;

\defined('_JEXEC') or die;

/**
 * One entry as every layout sees it – no matter which provider delivered it.
 *
 * Sources fill what they have; everything else keeps its empty default, so layouts never need to know the source.
 * New sources (plugins) should use named arguments: new Item(id: 'x1', title: '…', category: [...]).
 */
final class Item
{
    /**
     * @param array<int, array{key: string, title: string}> $tags      Joomla tags + own keywords, key = URL-safe slug
     * @param array<string, mixed>                          $extra     Layout-specific fields (price, icon …)
     * @param array{id: int, title: string, alias: string}|null $category  Category of an article, contact …
     * @param string                                        $author    Display name of the author
     * @param array<string, array{label: string, value: string, raw: mixed, type: string}> $fields
     *                                                                 Custom fields by name: value = rendered HTML
     * @param array<int, array{src: string, alt: string, width: int, height: int}> $images
     *                                                                 All pictures of the entry (main image first)
     */
    public function __construct(
        public string $id,
        public string $title = '',
        public string $subtitle = '',
        public string $text = '',
        public string $image = '',
        public string $imageAlt = '',
        public int $imageWidth = 0,
        public int $imageHeight = 0,
        public string $link = '',
        public string $linkText = '',
        public string $linkTarget = '',
        public array $tags = [],
        public ?string $dateStart = null,
        public ?string $dateEnd = null,
        public array $extra = [],
        public string $source = 'custom',
        public ?array $category = null,
        public string $author = '',
        public array $fields = [],
        public array $images = [],
    ) {
    }

    /**
     * All pictures; entries without a list of pictures give their main image.
     *
     * @return array<int, array{src: string, alt: string, width: int, height: int}>
     */
    public function getImages(): array
    {
        if ($this->images !== []) {
            return $this->images;
        }

        return $this->image === '' ? [] : [[
            'src' => $this->image, 'alt' => $this->imageAlt, 'width' => $this->imageWidth, 'height' => $this->imageHeight,
        ]];
    }

    /**
     * Rendered value of a custom field ('' when the entry has no such field).
     */
    public function field(string $name): string
    {
        return (string) ($this->fields[$name]['value'] ?? '');
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->extra[$key] ?? $default;
    }

    /**
     * Space-separated tag keys, e.g. for data-tags="…" in the mosaic filter.
     */
    public function tagKeys(): string
    {
        return implode(' ', array_column($this->tags, 'key'));
    }
}
