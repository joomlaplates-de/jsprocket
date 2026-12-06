<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Plugin\Content\JSprocket\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;
use JoomlaPlates\Component\JSprocket\Administrator\Extension\JSprocketComponent;

/**
 * Replaces {jsprocket id="X"} in articles, custom modules and other prepared content.
 * The old shortcode {jp_sprocket id="X"} (before the rename to JSprocket) keeps working.
 *
 * Accepted spellings: id="5", id='5', id=5, id=&quot;5&quot; (editor-encoded).
 * A shortcode that stands alone in a paragraph replaces the whole <p>…</p>, so the widget's <div>
 * does not end up inside a <p>.
 */
final class JSprocket extends CMSPlugin implements SubscriberInterface
{
    private const PATTERN = '#(<p\b[^>]*>\s*)?\{(?:jsprocket|jp_sprocket)\s+id\s*=\s*(?:&quot;|["\'])?\s*(\d+)\s*(?:&quot;|["\'])?\s*\}(\s*</p>)?#i';

    /** Contexts that must never contain rendered widgets (search index, feeds …). */
    private const STRIP_CONTEXTS = ['com_finder.indexer'];

    public static function getSubscribedEvents(): array
    {
        return ['onContentPrepare' => 'onContentPrepare'];
    }

    public function onContentPrepare(ContentPrepareEvent $event): void
    {
        $item = $event->getItem();

        if (!isset($item->text) || !\is_string($item->text) || (stripos($item->text, '{jsprocket') === false && stripos($item->text, '{jp_sprocket') === false)) {
            return;
        }

        $app   = $this->getApplication();
        $strip = \in_array($event->getContext(), self::STRIP_CONTEXTS, true);

        // Shortcodes only become widgets on the site; in the backend (e.g. previews) they are left alone.
        // The search indexer runs in the backend too – there the shortcode is removed.
        if (!$strip && !$app->isClient('site')) {
            return;
        }

        // Feeds, JSON, raw output … get no widget markup.
        $strip    = $strip || $app->getDocument()?->getType() !== 'html';
        $renderer = null;

        if (!$strip && ComponentHelper::isEnabled('com_jsprocket')) {
            $component = $app->bootComponent('com_jsprocket');
            $renderer  = $component instanceof JSprocketComponent ? $component->getWidgetRenderer() : null;
        }

        $item->text = (string) preg_replace_callback(
            self::PATTERN,
            static function (array $match) use ($renderer): string {
                $html = $renderer?->render((int) $match[2], ['context' => 'shortcode']) ?? '';

                $openP  = $match[1] ?? '';
                $closeP = $match[3] ?? '';

                // Shortcode alone in a paragraph → replace the paragraph.
                if ($openP !== '' && $closeP !== '') {
                    return $html;
                }

                return $openP . $html . $closeP;
            },
            $item->text
        );
    }
}
