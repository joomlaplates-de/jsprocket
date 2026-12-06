<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Provider;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/**
 * One content source as the registry knows it: name, label, what kind of content it delivers, its options form
 * and the provider itself (created only when a widget really uses it).
 *
 * Kinds – a layout lists the kinds (or provider names) it accepts in <providers> of its layout.xml:
 *   content  entries with title, text, image, link (own entries, Joomla articles, contacts, feeds …)
 *   images   pictures only (image folder; own entries deliver pictures too)
 *
 * Options form: an XML file with the fields inside
 *   <form><fields name="params"><fieldset name="provider_<name>" label="…" description="…">…</fieldset></fields></form>
 * The fieldset is shown in the widget tab "Content" when this source is selected.
 */
final class ProviderDefinition
{
    public const KIND_CONTENT = 'content';

    public const KIND_IMAGES = 'images';

    /** @var \Closure(): ProviderInterface|null */
    private ?\Closure $factory;

    private ?ProviderInterface $instance;

    /**
     * @param string                                $name     a-z, 0-9 and _ – stored in the widget, never change it
     * @param string                                $label    language key or text
     * @param string[]                              $kinds    see class description
     * @param ProviderInterface|\Closure(): ProviderInterface $provider instance or factory (lazy)
     * @param string                                $form     absolute path of the options form, '' = no options
     * @param string                                $extension extension that registered it, e.g. plg_jsprocket_contacts
     */
    public function __construct(
        public readonly string $name,
        public readonly string $label,
        public readonly array $kinds,
        ProviderInterface|\Closure $provider,
        public readonly string $form = '',
        public readonly string $extension = 'com_jsprocket',
    ) {
        if (!preg_match('/^[a-z][a-z0-9_]{0,49}$/', $name)) {
            throw new \InvalidArgumentException('Invalid content source name "' . $name . '"');
        }

        $this->instance = $provider instanceof ProviderInterface ? $provider : null;
        $this->factory  = $provider instanceof \Closure ? $provider : null;
    }

    public function getProvider(): ProviderInterface
    {
        if ($this->instance === null) {
            $provider = ($this->factory)();

            if (!$provider instanceof ProviderInterface) {
                throw new \UnexpectedValueException('Content source "' . $this->name . '" did not return a ProviderInterface');
            }

            $this->instance = $provider;
        }

        return $this->instance;
    }

    public function getTitle(): string
    {
        return Text::_($this->label);
    }

    /**
     * Name of the fieldset that holds the options of this source.
     */
    public function getFieldset(): string
    {
        return 'provider_' . $this->name;
    }

    public function hasKind(string $kind): bool
    {
        return \in_array($kind, $this->kinds, true);
    }
}
