<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Provider;

\defined('_JEXEC') or die;

use Joomla\CMS\Uri\Uri;
use Joomla\Registry\Registry;
use JoomlaPlates\Component\JSprocket\Site\Dto\Item;

/**
 * All images of a folder below /images (optionally including subfolders).
 *
 * Entries have no text: the title (from the file name) is only used as alt text and lightbox caption.
 */
final class FolderProvider extends AbstractProvider
{
    private const EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'];

    /** Safety limit for very large folders */
    private const MAX_FILES = 500;

    public function getItems(object $widget, Registry $params): array
    {
        $folder = $this->resolveFolder((string) $params->get('folder_path', ''));

        if ($folder === null) {
            return [];
        }

        $files = $this->scan($folder, (bool) $params->get('folder_recursive', 0));
        $files = $this->sort($files, (string) $params->get('folder_ordering', 'name'));
        $root  = rtrim(Uri::root(true), '/') . '/';
        $base  = $this->imagesRoot();
        $items = [];

        foreach (\array_slice($files, 0, self::MAX_FILES) as $n => $file) {
            $relative = 'images/' . ltrim(str_replace('\\', '/', substr($file, \strlen($base))), '/');
            $size     = @getimagesize($file) ?: [0, 0];
            $title    = $this->titleFromFile($file);

            $items[] = new Item(
                id: 'f' . $n,
                title: $title,
                subtitle: '',
                text: '',
                image: $root . implode('/', array_map('rawurlencode', explode('/', $relative))),
                imageAlt: $title,
                imageWidth: (int) $size[0],
                imageHeight: (int) $size[1],
                link: '',
                linkText: '',
                linkTarget: '',
                tags: [],
                dateStart: null,
                dateEnd: null,
                extra: [],
                source: 'folder',
            );
        }

        return $items;
    }

    private function imagesRoot(): string
    {
        return (string) realpath(JPATH_ROOT . '/images');
    }

    /**
     * Only folders inside /images are allowed (no "..", no symlinks pointing elsewhere).
     */
    private function resolveFolder(string $value): ?string
    {
        $value = trim(str_replace('\\', '/', $value), '/');
        $value = preg_replace('#^images(/|$)#', '', $value);

        if (str_contains($value, '..')) {
            return null;
        }

        $base = $this->imagesRoot();
        $path = realpath($base . ($value !== '' ? '/' . $value : ''));

        if ($base === '' || $path === false || !is_dir($path) || ($path !== $base && !str_starts_with($path, $base . DIRECTORY_SEPARATOR))) {
            return null;
        }

        return $path;
    }

    /**
     * @return string[] absolute file paths
     */
    private function scan(string $folder, bool $recursive): array
    {
        $files    = [];
        $iterator = $recursive
            ? new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($folder, \FilesystemIterator::SKIP_DOTS))
            : new \FilesystemIterator($folder, \FilesystemIterator::SKIP_DOTS);

        foreach ($iterator as $file) {
            /** @var \SplFileInfo $file */
            if (
                $file->isFile()
                && !str_starts_with($file->getFilename(), '.')
                && \in_array(strtolower($file->getExtension()), self::EXTENSIONS, true)
            ) {
                $files[] = $file->getPathname();
            }

            if (\count($files) >= self::MAX_FILES * 2) {
                break;
            }
        }

        return $files;
    }

    /**
     * @param  string[] $files
     * @return string[]
     */
    private function sort(array $files, string $ordering): array
    {
        switch ($ordering) {
            case 'name_desc':
                usort($files, static fn (string $a, string $b): int => strnatcasecmp(basename($b), basename($a)));
                break;
            case 'date':
                usort($files, static fn (string $a, string $b): int => (int) filemtime($a) <=> (int) filemtime($b));
                break;
            case 'date_desc':
                usort($files, static fn (string $a, string $b): int => (int) filemtime($b) <=> (int) filemtime($a));
                break;
            case 'random':
                shuffle($files);
                break;
            default:
                usort($files, static fn (string $a, string $b): int => strnatcasecmp(basename($a), basename($b)));
        }

        return $files;
    }

    /**
     * "summer-beach_01.jpg" → "Summer beach 01"
     */
    private function titleFromFile(string $file): string
    {
        $name = pathinfo($file, PATHINFO_FILENAME);
        $name = trim((string) preg_replace('/[\s_\-.]+/u', ' ', $name));

        return $name === '' ? '' : mb_strtoupper(mb_substr($name, 0, 1)) . mb_substr($name, 1);
    }
}
