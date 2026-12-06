<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\Service;

\defined('_JEXEC') or die;

use Joomla\CMS\Table\Module as ModuleTable;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\Registry\Registry;

/**
 * Keeps the mod_jsprocket instance that belongs to a widget in sync.
 *
 * #__modules is the single source of truth for position, published state, access,
 * show title and menu assignment. The component form only reads/writes these values.
 *
 * Menu assignment modes (same as com_modules):
 *    0  = all pages        → one row menuid 0
 *   '-' = no pages         → no rows
 *    1  = only selected    → rows with +menuid
 *   -1  = all except       → rows with -menuid
 */
final class ModuleSync
{
    public const MODULE = 'mod_jsprocket';

    public function __construct(private readonly DatabaseInterface $db)
    {
    }

    public function isModuleInstalled(): bool
    {
        $query = $this->db->createQuery()
            ->select('COUNT(*)')
            ->from($this->db->quoteName('#__extensions'))
            ->where($this->db->quoteName('type') . ' = ' . $this->db->quote('module'))
            ->where($this->db->quoteName('element') . ' = ' . $this->db->quote(self::MODULE))
            ->where($this->db->quoteName('client_id') . ' = 0');

        return (int) $this->db->setQuery($query)->loadResult() > 0;
    }

    /**
     * Module values for the widget form (prefixed with "module_").
     *
     * @return array<string, mixed>
     */
    public function load(int $moduleId): array
    {
        $defaults = [
            'module_position'   => '',
            'module_published'  => 1,
            'module_access'     => 1,
            'module_showtitle'  => 0,
            'module_assignment' => 0,
            'module_assigned'   => [],
        ];

        if ($moduleId <= 0) {
            return $defaults;
        }

        $table = new ModuleTable($this->db);

        if (!$table->load($moduleId) || $table->module !== self::MODULE) {
            return $defaults;
        }

        $query = $this->db->createQuery()
            ->select($this->db->quoteName('menuid'))
            ->from($this->db->quoteName('#__modules_menu'))
            ->where($this->db->quoteName('moduleid') . ' = :id')
            ->bind(':id', $moduleId, ParameterType::INTEGER);

        $menuIds = array_map('intval', $this->db->setQuery($query)->loadColumn());

        if ($menuIds === []) {
            $assignment = '-';
        } elseif ($menuIds[0] > 0) {
            $assignment = 1;
        } elseif ($menuIds[0] < 0) {
            $assignment = -1;
        } else {
            $assignment = 0;
        }

        return [
            'module_position'   => (string) $table->position,
            'module_published'  => (int) $table->published,
            'module_access'     => (int) $table->access,
            'module_showtitle'  => (int) $table->showtitle,
            'module_assignment' => $assignment,
            'module_assigned'   => array_values(array_filter(array_map('abs', $menuIds))),
        ];
    }

    /**
     * Creates or updates the module and returns its id.
     *
     * @param  object               $widget  Stored widget row (id, title, note, language, state)
     * @param  array<string, mixed> $data    Form values prefixed with "module_"
     */
    public function save(object $widget, array $data): int
    {
        $table    = new ModuleTable($this->db);
        $moduleId = (int) ($widget->module_id ?? 0);
        $isNew    = !($moduleId > 0 && $table->load($moduleId) && $table->module === self::MODULE);

        if ($isNew) {
            $table->reset();
            $table->id        = 0;
            $table->module    = self::MODULE;
            $table->client_id = 0;
            $table->ordering  = 0;
            $table->content   = '';
        }

        // Keep params that were changed in the module manager (module class, cache, style …).
        $params = new Registry($isNew ? '{}' : $table->params);
        $params->set('widget_id', (int) $widget->id);

        $published = (int) ($data['module_published'] ?? 1);

        // A trashed widget also trashes its module.
        if ((int) $widget->state === -2) {
            $published = -2;
        }

        $table->title     = (string) $widget->title;
        $table->note      = (string) ($widget->note ?? '');
        $table->language  = (string) ($widget->language ?? '*');
        $table->position  = trim((string) ($data['module_position'] ?? ''));
        $table->published = $published;
        $table->access    = (int) ($data['module_access'] ?? 1);
        $table->showtitle = (int) ($data['module_showtitle'] ?? 0);
        $table->params    = $params->toString();

        if (!$table->check() || !$table->store()) {
            throw new \RuntimeException($table->getError() ?: 'Could not save module');
        }

        $moduleId = (int) $table->id;

        $this->saveAssignment($moduleId, $data['module_assignment'] ?? 0, (array) ($data['module_assigned'] ?? []));

        return $moduleId;
    }

    public function setState(int $moduleId, int $state): void
    {
        if ($moduleId <= 0) {
            return;
        }

        $query = $this->db->createQuery()
            ->update($this->db->quoteName('#__modules'))
            ->set($this->db->quoteName('published') . ' = :state')
            ->where($this->db->quoteName('id') . ' = :id')
            ->where($this->db->quoteName('module') . ' = ' . $this->db->quote(self::MODULE))
            ->bind(':state', $state, ParameterType::INTEGER)
            ->bind(':id', $moduleId, ParameterType::INTEGER);

        $this->db->setQuery($query)->execute();
    }

    public function delete(int $moduleId): void
    {
        if ($moduleId <= 0) {
            return;
        }

        $table = new ModuleTable($this->db);

        if ($table->load($moduleId) && $table->module === self::MODULE) {
            $table->delete($moduleId);
        }

        $query = $this->db->createQuery()
            ->delete($this->db->quoteName('#__modules_menu'))
            ->where($this->db->quoteName('moduleid') . ' = :id')
            ->bind(':id', $moduleId, ParameterType::INTEGER);

        $this->db->setQuery($query)->execute();
    }

    /**
     * @param int|string $assignment
     * @param int[]      $menuIds
     */
    private function saveAssignment(int $moduleId, int|string $assignment, array $menuIds): void
    {
        $query = $this->db->createQuery()
            ->delete($this->db->quoteName('#__modules_menu'))
            ->where($this->db->quoteName('moduleid') . ' = :id')
            ->bind(':id', $moduleId, ParameterType::INTEGER);

        $this->db->setQuery($query)->execute();

        if (!is_numeric($assignment)) {
            // '-' → no pages
            return;
        }

        $assignment = (int) $assignment;
        $menuIds    = array_values(array_unique(array_filter(array_map('intval', $menuIds))));

        if ($assignment !== 0 && $menuIds === []) {
            // "only/except selected" without a selection behaves like "all pages"
            $assignment = 0;
        }

        $rows = $assignment === 0 ? [0] : array_map(static fn (int $id): int => $assignment * $id, $menuIds);

        $insert = $this->db->createQuery()
            ->insert($this->db->quoteName('#__modules_menu'))
            ->columns($this->db->quoteName(['moduleid', 'menuid']));

        foreach ($rows as $menuId) {
            $insert->values($moduleId . ', ' . $menuId);
        }

        $this->db->setQuery($insert)->execute();
    }
}
