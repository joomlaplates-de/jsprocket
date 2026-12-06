<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Content\Site\Helper\RouteHelper;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\Registry\Registry;

/**
 * Article content for the portfolio modal:
 *
 *   index.php?option=com_jsprocket&task=article.show&id=<article id>
 *
 * Returns JSON {title, category, date, image, imageAlt, html, url}. Only articles a visitor could also
 * open as a normal page are delivered (published, in time, view access, published category, language).
 */
class ArticleController extends BaseController
{
    protected $option = 'com_jsprocket';

    public function show(): void
    {
        $app = Factory::getApplication();
        $id  = $this->input->getInt('id');

        $article = $id > 0 ? $this->loadArticle($id) : null;

        if ($article === null) {
            $this->send(['error' => Text::_('JERROR_PAGE_NOT_FOUND')], 404);

            return;
        }

        $item         = clone $article;
        $item->text   = $article->introtext . ($article->fulltext !== '' ? $article->fulltext : '');
        $itemParams   = new Registry($article->attribs);
        $item->params = $itemParams;

        // Content plugins as on the article page (shortcodes, email cloaking, …)
        PluginHelper::importPlugin('content');
        $app->getDispatcher()->dispatch('onContentPrepare', new ContentPrepareEvent('onContentPrepare', [
            'context' => 'com_content.article',
            'subject' => $item,
            'params'  => $itemParams,
            'page'    => 0,
        ]));

        $images = new Registry($article->images);
        $image  = (string) ($images->get('image_fulltext') ?: $images->get('image_intro', ''));
        $alt    = (string) ($images->get($images->get('image_fulltext') ? 'image_fulltext_alt' : 'image_intro_alt') ?: $article->title);
        $clean  = $image !== '' ? HTMLHelper::_('cleanImageURL', $image) : null;
        $url    = RouteHelper::getArticleRoute($article->id . ':' . $article->alias, (int) $article->catid, $article->language);

        $this->send([
            'id'       => (int) $article->id,
            'title'    => (string) $article->title,
            'category' => (string) $article->category_title,
            'date'     => HTMLHelper::_('date', $article->publish_up ?: $article->created, Text::_('DATE_FORMAT_LC3')),
            'image'    => $clean ? $this->absolute((string) $clean->url) : '',
            'imageAlt' => $alt,
            'html'     => $this->absoluteUrls((string) $item->text),
            'url'      => Route::_($url),
        ]);
    }

    private function absolute(string $url): string
    {
        if ($url === '' || preg_match('#^([a-z]+:)?//#i', $url) || str_starts_with($url, '/')) {
            return $url;
        }

        return rtrim(Uri::root(true), '/') . '/' . $url;
    }

    /**
     * Relative src/href/srcset ("images/…") become root-relative – on the article page Joomla's SEF plugin
     * does this after rendering, which does not run for this JSON response.
     */
    private function absoluteUrls(string $html): string
    {
        $base = rtrim(Uri::root(true), '/') . '/';

        $html = (string) preg_replace_callback(
            '#\s(src|href|poster)\s*=\s*(["\'])(?!/|\#|[a-z][a-z0-9+.\-]*:)([^"\']*)\2#i',
            static fn (array $m): string => ' ' . $m[1] . '=' . $m[2] . $base . $m[3] . $m[2],
            $html
        );

        return (string) preg_replace_callback(
            '#\ssrcset\s*=\s*(["\'])([^"\']*)\1#i',
            static fn (array $m): string => ' srcset=' . $m[1] . preg_replace('#(^|,\s*)(?!/|[a-z][a-z0-9+.\-]*:)(\S)#i', '$1' . $base . '$2', $m[2]) . $m[1],
            $html
        );
    }

    private function loadArticle(int $id): ?object
    {
        $app    = Factory::getApplication();
        $db     = Factory::getContainer()->get(DatabaseInterface::class);
        $levels = $app->getIdentity()->getAuthorisedViewLevels();
        $now    = Factory::getDate()->toSql();

        $query = $db->createQuery()
            ->select($db->quoteName([
                'a.id', 'a.title', 'a.alias', 'a.introtext', 'a.fulltext', 'a.catid', 'a.language',
                'a.images', 'a.attribs', 'a.publish_up', 'a.created',
            ]))
            ->select($db->quoteName('c.title', 'category_title'))
            ->from($db->quoteName('#__content', 'a'))
            ->join('INNER', $db->quoteName('#__categories', 'c'), $db->quoteName('c.id') . ' = ' . $db->quoteName('a.catid'))
            ->where($db->quoteName('a.id') . ' = :id')
            ->where($db->quoteName('a.state') . ' = 1')
            ->where($db->quoteName('c.published') . ' = 1')
            ->whereIn($db->quoteName('a.access'), $levels)
            ->whereIn($db->quoteName('c.access'), $levels)
            ->where('(' . $db->quoteName('a.publish_up') . ' IS NULL OR ' . $db->quoteName('a.publish_up') . ' <= :up)')
            ->where('(' . $db->quoteName('a.publish_down') . ' IS NULL OR ' . $db->quoteName('a.publish_down') . ' >= :down)')
            ->bind(':id', $id, ParameterType::INTEGER)
            ->bind(':up', $now)
            ->bind(':down', $now);

        if ($app->getLanguageFilter()) {
            $query->whereIn($db->quoteName('a.language'), [$app->getLanguage()->getTag(), '*'], ParameterType::STRING);
        }

        return $db->setQuery($query)->loadObject() ?: null;
    }

    private function send(array $data, int $status = 200): void
    {
        $app = Factory::getApplication();

        $app->setHeader('status', (string) $status, true);
        $app->setHeader('Content-Type', 'application/json; charset=utf-8', true);
        $app->setHeader('X-Robots-Tag', 'noindex', true);
        $app->sendHeaders();

        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $app->close();
    }
}
