<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "video", shared by the themes "default" (large, one below the other) and "grid".
 * Entry: field "video" = YouTube/Vimeo link or own file (e.g. images/videos/film.mp4), image = preview picture.
 * External videos load only after a click (two-click placeholder, EmbedHelper + media/js/embed.js).
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\EmbedHelper as Embed;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var string                                             $id
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 * @var bool                                               $grid   set by the theme file
 */

if ($items === []) {
    return;
}

$ratios   = ['16x9' => '16 / 9', '4x3' => '4 / 3', '21x9' => '21 / 9', '1x1' => '1 / 1', '9x16' => '9 / 16'];
$ratioKey = H::option($params->get('video_ratio'), array_keys($ratios), '16x9');
$controls = (bool) $params->get('video_controls', 1);
$mute     = (bool) $params->get('video_mute', 0);
$loop     = (bool) $params->get('video_loop', 0);
$autoplay = (bool) $params->get('video_autoplay', 0);
$frame    = H::option($params->get('video_frame'), ['soft', 'plain'], 'soft');
$caption  = H::option($params->get('video_caption'), ['below', 'above', 'none'], 'below');
$columns  = max(2, min(4, (int) $params->get('video_columns', 3)));
$heading  = 'h3';
$style    = '--jps-ratio: ' . $ratios[$ratioKey];

$classes = ['jps-videos', $grid ? 'jps-videos-grid' : 'jps-videos-default', 'jps-video-frame-' . $frame];
?>
<div class="<?php echo implode(' ', $classes); ?>"<?php echo $grid ? ' style="--jps-columns: ' . $columns . '"' : ''; ?>>
    <?php foreach ($items as $item) :
        $url    = trim((string) $item->get('video', ''));
        $source = Embed::videoSource($url);
        $title  = $item->title !== '' ? $item->title : Text::_('COM_JSPROCKET_VIDEO');
        ob_start();
        ?>
        <?php if ($caption !== 'none' && ($item->title !== '' || $item->text !== '')) : ?>
            <div class="jps-video-caption">
                <?php if ($item->title !== '') : ?>
                    <<?php echo $heading; ?> class="jps-video-title"><?php echo H::e($item->title); ?></<?php echo $heading; ?>>
                <?php endif; ?>
                <?php if ($item->subtitle !== '') : ?>
                    <p class="jps-subtitle"><?php echo H::e($item->subtitle); ?></p>
                <?php endif; ?>
                <?php if ($item->text !== '') : ?>
                    <div class="jps-video-text"><?php echo $item->text; ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php $captionHtml = (string) ob_get_clean(); ?>

        <div class="jps-video jps-item<?php echo $ratioKey === '9x16' ? ' is-portrait' : ''; ?>">
            <?php echo $caption === 'above' ? $captionHtml : ''; ?>

            <?php if ($source === 'file') : ?>
                <video class="jps-video-file" style="<?php echo $style; ?>" src="<?php echo H::e(Embed::videoFile($url)); ?>"
                    <?php echo $item->image !== '' ? ' poster="' . H::e($item->image) . '"' : ''; ?>
                       preload="metadata" playsinline
                    <?php echo $controls ? ' controls' : ''; ?>
                    <?php echo $loop ? ' loop' : ''; ?>
                    <?php echo $mute || $autoplay ? ' muted' : ''; ?>
                    <?php echo $autoplay ? ' autoplay' : ''; ?>
                       aria-label="<?php echo H::e($title); ?>"></video>
            <?php elseif ($source !== '') : ?>
                <?php echo Embed::placeholder([
                    'provider' => $source,
                    'src'      => Embed::videoEmbed($url, $mute, $loop, $controls),
                    'kind'     => 'video',
                    'title'    => $title,
                    'poster'   => $item->image,
                    'style'    => $style,
                ]); ?>
            <?php else : ?>
                <p class="jps-embed-missing"><?php echo Text::_('COM_JSPROCKET_VIDEO_MISSING'); ?></p>
            <?php endif; ?>

            <?php echo $caption === 'below' ? $captionHtml : ''; ?>
        </div>
    <?php endforeach; ?>
</div>
