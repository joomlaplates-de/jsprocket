<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Service;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Document\HtmlDocument;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Layout\FileLayout;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\Registry\Registry;
use JoomlaPlates\Component\JSprocket\Site\Dto\Item;
use JoomlaPlates\Component\JSprocket\Site\Layout\LayoutDefinition;
use JoomlaPlates\Component\JSprocket\Site\Layout\LayoutRegistry;
use JoomlaPlates\Component\JSprocket\Site\Provider\ProviderDefinition;
use JoomlaPlates\Component\JSprocket\Site\Provider\ProviderRegistry;

/**
 * Renders a widget. Used by the module, the content plugin (shortcode) and the component view.
 *
 *   widget row → provider → items → general processing → layout handler → assets → theme file
 */
final class WidgetRenderer
{
    /** Widgets that are being rendered right now (protection against {jsprocket} recursion). */
    private array $rendering = [];

    private int $counter = 0;

    private bool $languageLoaded = false;

    public function __construct(
        private readonly DatabaseInterface $db,
        private readonly LayoutRegistry $layouts,
        private readonly ProviderRegistry $providers
    ) {
    }

    /**
     * @param array<string, mixed> $options  'context' (module|shortcode|component), 'class' (extra CSS class)
     */
    public function render(int $widgetId, array $options = []): string
    {
        if ($widgetId <= 0 || isset($this->rendering[$widgetId])) {
            return '';
        }

        $widget = $this->loadWidget($widgetId);

        if ($widget === null) {
            return '';
        }

        $layout   = $this->layouts->get((string) $widget->layout);
        // A source whose plugin is disabled or uninstalled: the widget keeps its settings and shows nothing
        $provider = $this->providers->get((string) $widget->provider);

        if ($layout === null || $provider === null) {
            return '';
        }

        $this->rendering[$widgetId] = true;

        try {
            $this->loadLanguage();

            $params = new Registry($widget->params);
            $items  = $this->process($this->loadItems($provider, $widget, $params), $params);

            $handler = $layout->getHandler();
            $items   = $handler->prepare($items, $params, $widget);
            $theme   = $layout->resolveTheme((string) $widget->theme);

            if ($theme === '') {
                return '';
            }

            $this->loadAssets($layout, $this->isModern($params));

            $domId = 'jps-' . $widgetId . '-' . (++$this->counter);
            $data  = array_merge(
                [
                    'id'      => $domId,
                    'widget'  => $widget,
                    'items'   => $items,
                    'params'  => $params,
                    'layout'  => $layout->name,
                    // Folder of the layout – theme files load shared partials from here (also from template overrides)
                    'layoutPath' => $layout->path,
                    'theme'   => $theme,
                    'context' => (string) ($options['context'] ?? ''),
                ],
                $handler->getDisplayData($items, $params, $widget)
            );

            $file = new FileLayout($theme, null, ['component' => 'none', 'client' => 0]);
            $file->setIncludePaths(array_merge($this->layouts->getOverridePaths($layout->name), [$layout->path . '/tmpl']));

            $html = $file->render($data);

            if (trim($html) === '') {
                return '';
            }

            $modern = $this->isModern($params);
            [$styleClasses, $styleVars] = $modern ? $this->styleOptions($params) : [[], ''];

            $classes = array_filter([
                'jsprocket',
                'jps-layout-' . $layout->name,
                'jps-theme-' . $theme,
                $params->get('show_title', 1) ? '' : 'jps-no-titles',
                $modern ? 'jps-modern' : '',
                ...$styleClasses,
                trim((string) $params->get('css_class', '')),
                trim((string) ($options['class'] ?? '')),
            ]);

            $reveal = $this->revealAttributes($params);

            return '<div id="' . $domId . '" class="' . htmlspecialchars(implode(' ', $classes), ENT_QUOTES, 'UTF-8') . '"'
                . ($styleVars !== '' ? ' style="' . htmlspecialchars($styleVars, ENT_QUOTES, 'UTF-8') . '"' : '')
                . $reveal
                . '>'
                . $html
                . '</div>';
        } finally {
            unset($this->rendering[$widgetId]);
        }
    }

    /**
     * Published widget the current user may see, in the current language.
     */
    private function loadWidget(int $widgetId): ?object
    {
        $app   = Factory::getApplication();
        $query = $this->db->createQuery()
            ->select('*')
            ->from($this->db->quoteName('#__jsprocket_widgets'))
            ->where($this->db->quoteName('id') . ' = :id')
            ->where($this->db->quoteName('state') . ' = 1')
            ->whereIn($this->db->quoteName('access'), $app->getIdentity()->getAuthorisedViewLevels())
            ->bind(':id', $widgetId, ParameterType::INTEGER);

        if ($app->isClient('site') && $app->getLanguageFilter()) {
            $query->whereIn($this->db->quoteName('language'), [$app->getLanguage()->getTag(), '*'], ParameterType::STRING);
        }

        return $this->db->setQuery($query)->loadObject() ?: null;
    }

    /**
     * Options that apply to every layout: content plugins, strip HTML, text length.
     *
     * @param  Item[] $items
     * @return Item[]
     */
    private function process(array $items, Registry $params): array
    {
        $limit   = (int) $params->get('display_limit', 0);
        $length  = (int) $params->get('text_length', 0);
        $strip   = (bool) $params->get('strip_html', 0);
        $prepare = (bool) $params->get('prepare_content', 1);

        if ($limit > 0) {
            $items = \array_slice($items, 0, $limit);
        }

        foreach ($items as $item) {
            if ($prepare && $item->text !== '') {
                $item->text = HTMLHelper::_('content.prepare', $item->text, '', 'com_jsprocket.widget');
            }

            if ($strip) {
                // Block ends and <br> become spaces, so "<p>One.</p><p>Two.</p>" does not turn into "One.Two."
                $text       = (string) preg_replace('#<br\s*/?>|</(p|div|li|h[1-6]|blockquote|tr|td|th|dd|dt|figcaption)>#i', '$0 ', $item->text);
                $item->text = trim((string) preg_replace('/\s+/u', ' ', strip_tags($text)));
            }

            if ($length > 0 && $item->text !== '') {
                $item->text = HTMLHelper::_('string.truncate', $item->text, $length, true, !$strip);
            }

            if (!$params->get('show_image', 1)) {
                $item->image = '';
            }

            if (!$params->get('show_link', 1)) {
                $item->linkText = '';
            }
        }

        return $items;
    }

    /**
     * Design "modern" (more whitespace, soft surfaces, pill buttons) or plain template/Bootstrap look.
     * Widget option wins, otherwise the component option (default: modern).
     */
    private function isModern(Registry $params): bool
    {
        $design = (string) $params->get('design', '');

        if ($design === '') {
            $design = (string) ComponentHelper::getParams('com_jsprocket')->get('design', 'modern');
        }

        return $design !== 'template';
    }

    /**
     * Style options of the design "modern" (corner radius, accent colour, buttons, arrows, shadows).
     * Widget value wins, otherwise the component option. Only values that differ from the stylesheet
     * defaults are written, as wrapper classes and CSS variables.
     *
     * @return array{0: string[], 1: string}  classes, inline CSS variables
     */
    private function styleOptions(Registry $params): array
    {
        $global = ComponentHelper::getParams('com_jsprocket');
        $get    = static function (string $name, array $allowed, string $default) use ($params, $global): string {
            $value = (string) $params->get($name, '');

            if ($value === '') {
                $value = (string) $global->get($name, $default);
            }

            return \in_array($value, $allowed, true) ? $value : $default;
        };

        $classes = [];
        $vars    = [];

        $radius = (int) $get('style_radius', ['0', '6', '12', '18', '24', '32'], '18');

        if ($radius !== 18) {
            $vars[] = '--jps-radius: ' . $radius . 'px';
            $vars[] = '--jps-radius-sm: ' . (int) round($radius * .66) . 'px';
        }

        $accent = trim((string) $params->get('style_accent', '')) ?: trim((string) $global->get('style_accent', ''));

        if (preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i', $accent)) {
            $vars[]    = '--jps-accent: ' . $accent;
            $vars[]    = '--bs-primary: ' . $accent;
            $classes[] = 'jps-accent-custom';
        }

        $choices = [
            'style_buttons'      => [['tinted', 'filled', 'outline', 'text'], 'tinted', 'jps-btn-'],
            'style_button_shape' => [['pill', 'rounded', 'square'], 'pill', 'jps-shape-'],
            'style_controls'     => [['soft', 'light', 'dark', 'accent', 'outline'], 'soft', 'jps-ctrl-'],
            'style_arrows'       => [['chevron', 'arrow', 'caret'], 'chevron', 'jps-arrows-'],
            'style_shadow'       => [['soft', 'strong', 'none'], 'soft', 'jps-shadow-'],
        ];

        foreach ($choices as $name => [$allowed, $default, $prefix]) {
            $value = $get($name, $allowed, $default);

            if ($value !== $default) {
                $classes[] = $prefix . $value;
            }
        }

        return [$classes, implode('; ', $vars)];
    }

    /**
     * Animation speed and scroll effect (reveal.js): data attributes on the wrapper.
     * Widget value wins, otherwise the component option.
     */
    private function revealAttributes(Registry $params): string
    {
        $global = ComponentHelper::getParams('com_jsprocket');
        $get    = static function (string $name, array $allowed, string $default) use ($params, $global): string {
            $value = (string) $params->get($name, '');

            if ($value === '') {
                $value = (string) $global->get($name, $default);
            }

            return \in_array($value, $allowed, true) ? $value : $default;
        };

        $effect = $get('reveal', ['none', 'up', 'fade', 'zoom', 'left', 'right'], 'up');

        // Animation speed of the layout itself (tabs, sliders, hover effects …), see core.css.
        $speed = ' data-jps-speed="' . $get('anim_speed', ['slow', 'normal', 'fast'], 'normal') . '"';

        if ($effect === 'none') {
            return $speed;
        }

        $document = Factory::getApplication()->getDocument();

        if ($document instanceof HtmlDocument) {
            $wa = $document->getWebAssetManager();
            $wa->useStyle('com_jsprocket.reveal')->useScript('com_jsprocket.reveal');

            // Runs in the head before the page paints, so widgets do not flash up and vanish again.
            // Safety net: if reveal.js never runs, everything becomes visible after 3 seconds.
            if (!$wa->assetExists('script', 'com_jsprocket.reveal-init')) {
                $wa->addInlineScript(
                    "document.documentElement.classList.add('jps-reveal-js');"
                    . "setTimeout(function(){if(!window.JSprocketReveal){document.documentElement.classList.remove('jps-reveal-js');}},3000);",
                    ['name' => 'com_jsprocket.reveal-init']
                );
            }
        }

        return $speed
            . ' data-jps-reveal="' . $effect . '"'
            . ' data-jps-reveal-speed="' . $get('reveal_speed', ['fast', 'normal', 'slow'], 'normal') . '"'
            . ($get('reveal_stagger', ['1', '0'], '1') === '1' ? ' data-jps-reveal-stagger' : '');
    }

    private function loadAssets(LayoutDefinition $layout, bool $modern = false): void
    {
        $document = Factory::getApplication()->getDocument();

        if (!$document instanceof HtmlDocument) {
            return;
        }

        $wa = $document->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('com_jsprocket');
        $wa->useStyle('com_jsprocket.core');

        $assets = $layout->getAssets();

        foreach ($assets['styles'] as $name) {
            $wa->useStyle($name);
        }

        foreach ($assets['scripts'] as $name) {
            $wa->useScript($name);
        }

        // Last, so it comes after the layout styles
        if ($modern) {
            $wa->useStyle('com_jsprocket.modern');
        }
    }

    private function loadLanguage(): void
    {
        if ($this->languageLoaded) {
            return;
        }

        $language = Factory::getApplication()->getLanguage();
        $language->load('com_jsprocket', JPATH_SITE)
            || $language->load('com_jsprocket', JPATH_SITE . '/components/com_jsprocket');

        $this->languageLoaded = true;
    }

    /**
     * Entries of the widget. An error in a source (e.g. a plugin of another vendor, a feed that cannot be
     * reached) only hides this widget, never the whole page.
     *
     * @return Item[]
     */
    private function loadItems(ProviderDefinition $provider, object $widget, Registry $params): array
    {
        try {
            return $provider->getProvider()->getItems($widget, $params);
        } catch (\Throwable $e) {
            if (\defined('JDEBUG') && JDEBUG) {
                Factory::getApplication()->enqueueMessage('JSprocket widget ' . (int) $widget->id . ': ' . $e->getMessage(), 'warning');
            }

            return [];
        }
    }

}
