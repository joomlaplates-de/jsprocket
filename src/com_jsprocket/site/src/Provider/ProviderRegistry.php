<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Provider;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Database\DatabaseInterface;
use Joomla\Event\Event;
use JoomlaPlates\Component\JSprocket\Site\Layout\LayoutDefinition;

/**
 * All content sources: the ones of the component (own entries, image folder) plus those that plugins add
 * (JSprocket Pro: Joomla articles, contacts, tagged content, feeds).
 *
 * A plugin of the group "jsprocket" adds sources in the event onJSprocketProviders:
 *
 *   public static function getSubscribedEvents(): array
 *   {
 *       return ['onJSprocketProviders' => 'registerProviders'];
 *   }
 *
 *   public function registerProviders(Event $event): void
 *   {
 *       $event->getArgument('registry')->add(new ProviderDefinition(
 *           'contacts', 'PLG_JSPROCKET_CONTACTS_SOURCE', [ProviderDefinition::KIND_CONTENT],
 *           fn () => new ContactsProvider($this->getDatabase()),
 *           JPATH_PLUGINS . '/jsprocket/contacts/forms/source.xml',
 *           'plg_jsprocket_contacts'
 *       ));
 *   }
 *
 * Widgets keep the name of their source. If a source disappears (plugin disabled or uninstalled), the widget
 * keeps all its settings, shows nothing on the site and a notice in the backend.
 */
final class ProviderRegistry
{
    public const EVENT = 'onJSprocketProviders';

    public const PLUGIN_GROUP = 'jsprocket';

    /** @var array<string, ProviderDefinition> */
    private array $definitions = [];

    private bool $loaded = false;

    public function __construct(private readonly DatabaseInterface $db)
    {
    }

    /**
     * Adds a source. A plugin may replace a source of the component by using the same name.
     */
    public function add(ProviderDefinition $definition): void
    {
        $this->definitions[$definition->name] = $definition;
    }

    public function get(string $name): ?ProviderDefinition
    {
        $this->load();

        return $this->definitions[$name] ?? null;
    }

    /**
     * @return array<string, ProviderDefinition>
     */
    public function all(): array
    {
        $this->load();

        return $this->definitions;
    }

    /**
     * Sources a layout accepts, in registration order (own entries first).
     *
     * @return array<string, ProviderDefinition>
     */
    public function forLayout(?LayoutDefinition $layout): array
    {
        if ($layout === null) {
            return array_intersect_key($this->all(), ['custom' => true]);
        }

        return array_filter($this->all(), static fn (ProviderDefinition $definition): bool => $layout->acceptsProvider($definition));
    }

    private function load(): void
    {
        if ($this->loaded) {
            return;
        }

        $this->loaded = true;
        $db           = $this->db;
        $forms        = JPATH_ADMINISTRATOR . '/components/com_jsprocket/forms/providers/';

        $this->add(new ProviderDefinition(
            'custom',
            'COM_JSPROCKET_PROVIDER_CUSTOM',
            [ProviderDefinition::KIND_CONTENT, ProviderDefinition::KIND_IMAGES],
            static fn (): ProviderInterface => new CustomProvider($db)
        ));
        $this->add(new ProviderDefinition(
            'folder',
            'COM_JSPROCKET_PROVIDER_FOLDER',
            [ProviderDefinition::KIND_IMAGES],
            static fn (): ProviderInterface => new FolderProvider($db),
            $forms . 'folder.xml'
        ));

        // Sources of plugins (group "jsprocket"). A broken plugin must not break the page.
        try {
            PluginHelper::importPlugin(self::PLUGIN_GROUP);
            Factory::getApplication()->getDispatcher()->dispatch(self::EVENT, new Event(self::EVENT, ['registry' => $this]));
        } catch (\Throwable $e) {
            if (\defined('JDEBUG') && JDEBUG) {
                Factory::getApplication()->enqueueMessage('JSprocket: ' . $e->getMessage(), 'warning');
            }
        }

        // Own entries always exist
        if (!isset($this->definitions['custom'])) {
            $this->add(new ProviderDefinition('custom', 'COM_JSPROCKET_PROVIDER_CUSTOM', [ProviderDefinition::KIND_CONTENT, ProviderDefinition::KIND_IMAGES],
                static fn (): ProviderInterface => new CustomProvider($db)));
        }
    }
}
