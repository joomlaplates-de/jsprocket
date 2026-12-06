<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Module as ModuleTable;
use Joomla\CMS\Version;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            InstallerScriptInterface::class,
            new class (
                $container->get(AdministratorApplication::class),
                $container->get(DatabaseInterface::class)
            ) implements InstallerScriptInterface {
                private const MIN_PHP    = '8.2.0';
                private const MIN_JOOMLA = '5.0.0';

                public function __construct(
                    private readonly AdministratorApplication $app,
                    private readonly DatabaseInterface $db
                ) {
                }

                public function install(InstallerAdapter $parent): bool
                {
                    return true;
                }

                public function update(InstallerAdapter $parent): bool
                {
                    return true;
                }

                public function uninstall(InstallerAdapter $parent): bool
                {
                    return true;
                }

                public function preflight(string $type, InstallerAdapter $parent): bool
                {
                    if ($type === 'uninstall') {
                        return true;
                    }

                    if (version_compare(PHP_VERSION, self::MIN_PHP, '<')) {
                        $this->app->enqueueMessage(
                            Text::sprintf('PKG_JSPROCKET_ERROR_PHP_VERSION', self::MIN_PHP, PHP_VERSION),
                            'error'
                        );

                        return false;
                    }

                    if (version_compare(JVERSION, self::MIN_JOOMLA, '<')) {
                        $this->app->enqueueMessage(
                            Text::sprintf('PKG_JSPROCKET_ERROR_JOOMLA_VERSION', self::MIN_JOOMLA, (new Version())->getShortVersion()),
                            'error'
                        );

                        return false;
                    }

                    return true;
                }

                public function postflight(string $type, InstallerAdapter $parent): bool
                {
                    // Joomla installiert Plugins deaktiviert – das Shortcode-Plugin soll sofort laufen.
                    if ($type === 'install' || $type === 'discover_install') {
                        $this->enablePlugin('content', 'jsprocket');
                    }

                    $this->removeEmptyModuleInstances();
                    $this->removeObsoleteFiles();

                    return true;
                }

                /**
                 * Joomla creates an empty instance when a site module is installed. JSprocket modules are
                 * created by the component, so instances without a widget are removed.
                 */
                private function removeEmptyModuleInstances(): void
                {
                    $query = $this->db->createQuery()
                        ->select($this->db->quoteName('id'))
                        ->from($this->db->quoteName('#__modules'))
                        ->where($this->db->quoteName('module') . ' = ' . $this->db->quote('mod_jsprocket'))
                        ->where($this->db->quoteName('params') . ' NOT LIKE ' . $this->db->quote('%"widget_id"%'));

                    foreach ($this->db->setQuery($query)->loadColumn() as $id) {
                        $table = new ModuleTable($this->db);

                        if ($table->load((int) $id)) {
                            $table->delete((int) $id);
                        }

                        $delete = $this->db->createQuery()
                            ->delete($this->db->quoteName('#__modules_menu'))
                            ->where($this->db->quoteName('moduleid') . ' = ' . (int) $id);

                        $this->db->setQuery($delete)->execute();
                    }
                }

                /**
                 * Files of older versions. Joomla does not delete them on an update when their folder still exists.
                 * 0.15.0: the source "Joomla articles" moved to the plugin plg_jsprocket_articles (JSprocket Pro).
                 */
                private function removeObsoleteFiles(): void
                {
                    $files = [
                        JPATH_SITE . '/components/com_jsprocket/src/Provider/ArticlesProvider.php',
                        JPATH_ADMINISTRATOR . '/components/com_jsprocket/forms/providers/articles.xml',
                    ];

                    foreach ($files as $file) {
                        if (is_file($file)) {
                            @unlink($file);
                        }
                    }
                }

                private function enablePlugin(string $group, string $element): void
                {
                    $query = $this->db->createQuery()
                        ->update($this->db->quoteName('#__extensions'))
                        ->set($this->db->quoteName('enabled') . ' = 1')
                        ->where($this->db->quoteName('type') . ' = ' . $this->db->quote('plugin'))
                        ->where($this->db->quoteName('folder') . ' = :folder')
                        ->where($this->db->quoteName('element') . ' = :element')
                        ->bind(':folder', $group, ParameterType::STRING)
                        ->bind(':element', $element, ParameterType::STRING);

                    $this->db->setQuery($query)->execute();
                }
            }
        );
    }
};
