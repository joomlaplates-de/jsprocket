<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Layout;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;

/**
 * Finds all layouts. Search order (later wins):
 *
 *   1. components/com_jsprocket/layouts/<name>/
 *   2. templates/<parent template>/html/com_jsprocket/layouts/<name>/
 *   3. templates/<site template>/html/com_jsprocket/layouts/<name>/
 *
 * A template folder with the same name replaces the whole layout; a new name adds a layout.
 */
final class LayoutRegistry
{
    public const DEFAULT_LAYOUT = 'features';

    /** @var array<string, LayoutDefinition>|null */
    private ?array $layouts = null;

    public function __construct(private readonly DatabaseInterface $db)
    {
    }

    /**
     * @return array<string, LayoutDefinition>
     */
    public function all(): array
    {
        if ($this->layouts === null) {
            $this->layouts = [];

            foreach ($this->getSearchPaths() as $basePath) {
                foreach (glob($basePath . '/*/layout.xml') ?: [] as $file) {
                    $name = basename(\dirname($file));

                    if (!preg_match('/^[a-z0-9_]+$/', $name)) {
                        continue;
                    }

                    $xml = simplexml_load_file($file);

                    if ($xml !== false) {
                        $this->layouts[$name] = new LayoutDefinition($name, \dirname($file), $xml);
                    }
                }
            }

            ksort($this->layouts);
        }

        return $this->layouts;
    }

    public function get(string $name): ?LayoutDefinition
    {
        return $this->all()[$name] ?? null;
    }

    public function getDefault(): ?LayoutDefinition
    {
        $layouts = $this->all();

        return $layouts[self::DEFAULT_LAYOUT] ?? (reset($layouts) ?: null);
    }

    /**
     * Template folders that may hold overrides of theme files: html/layouts/com_jsprocket/<layout>/
     *
     * @return string[] most specific first
     */
    public function getOverridePaths(string $layout): array
    {
        $paths = [];

        foreach (array_reverse($this->getTemplates()) as $template) {
            $paths[] = JPATH_SITE . '/templates/' . $template . '/html/layouts/com_jsprocket/' . $layout;
        }

        return $paths;
    }

    /**
     * @return string[]
     */
    private function getSearchPaths(): array
    {
        $paths = [JPATH_SITE . '/components/com_jsprocket/layouts'];

        foreach ($this->getTemplates() as $template) {
            $paths[] = JPATH_SITE . '/templates/' . $template . '/html/com_jsprocket/layouts';
        }

        return array_filter($paths, 'is_dir');
    }

    /**
     * Active site template and its parent (child templates), parent first.
     *
     * @return string[]
     */
    private function getTemplates(): array
    {
        static $templates = null;

        if ($templates !== null) {
            return $templates;
        }

        $app = Factory::getApplication();

        if ($app->isClient('site')) {
            $template = $app->getTemplate(true);
            $name     = (string) $template->template;
            $parent   = (string) ($template->parent ?? '');
        } else {
            $query = $this->db->createQuery()
                ->select($this->db->quoteName(['template', 'parent']))
                ->from($this->db->quoteName('#__template_styles'))
                ->where($this->db->quoteName('client_id') . ' = 0')
                ->where($this->db->quoteName('home') . ' = ' . $this->db->quote('1'));

            $row    = $this->db->setQuery($query, 0, 1)->loadObject();
            $name   = (string) ($row->template ?? '');
            $parent = (string) ($row->parent ?? '');
        }

        $templates = array_values(array_filter([$parent, $name], static fn (string $t): bool => $t !== '' && preg_match('/^[\w\-]+$/', $t) === 1));

        return $templates;
    }
}
