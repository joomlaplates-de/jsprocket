<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Gallery markup shared by the themes "grid" and "masonry" ($masonry is set by the theme file).
 * Files starting with "_" are partials and do not appear as themes.
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

$columns  = max(2, min(6, (int) $params->get('gallery_columns', 4)));
$ratio    = H::option($params->get('gallery_ratio'), ['1/1', '4/3', '3/2', '16/9', '3/4', '2/3'], '1/1');
$gap      = H::option($params->get('gallery_gap'), ['none', 'small', 'medium', 'large'], 'medium');
$hover    = H::option($params->get('gallery_hover'), ['zoom', 'grayscale', 'dim', 'none'], 'zoom');
$captions = H::option($params->get('gallery_captions'), ['none', 'hover', 'always'], 'hover');
$lightbox = (bool) $params->get('gallery_lightbox', 1);
$lbCaption = $lightbox && $params->get('gallery_lightbox_caption', 1);
$perView  = max(0, (int) $params->get('gallery_per_view', 0));
$step     = max(0, (int) $params->get('gallery_step', 0)) ?: $perView;
$total    = count($items);

// Folder galleries have no texts – only the pictures
if (($widget->provider ?? '') === 'folder') {
    $captions  = 'none';
    $lbCaption = false;
}

[$rw, $rh] = array_map('intval', explode('/', $ratio));

if ($lightbox) {
    Text::script('COM_JSPROCKET_CLOSE');
    Text::script('COM_JSPROCKET_PREVIOUS');
    Text::script('COM_JSPROCKET_NEXT');
    Text::script('COM_JSPROCKET_LIGHTBOX_LABEL');
}

$classes = [
    'jps-gallery',
    $masonry ? 'jps-gallery-masonry' : 'jps-gallery-grid',
    'jps-cols-' . $columns,
    'jps-gap-' . $gap,
    'jps-hover-' . $hover,
    'jps-captions-' . $captions,
];
?>
<div class="<?php echo implode(' ', $classes); ?>"
     id="<?php echo $id; ?>-gallery"
     data-jps-gallery
     <?php echo $lightbox ? 'data-jps-lightbox' : ''; ?>
     data-per-view="<?php echo $perView; ?>"
     data-step="<?php echo $step; ?>"
     data-text-status="<?php echo H::e(Text::_('COM_JSPROCKET_SHOWING_N_OF_M')); ?>"
     style="--jps-r: <?php echo round($rw / max(1, $rh), 4); ?>; --jps-ratio: <?php echo $ratio; ?>">

    <ul class="jps-gallery-list" role="list">
        <?php foreach ($items as $i => $item) :
            if ($item->image === '') {
                continue;
            }

            $size    = $masonry ? '' : H::option($item->get('gallery_size', ''), ['', 'wide', 'tall', 'big'], '');
            $hidden  = $perView > 0 && $i >= $perView;
            $caption = $captions !== 'none' && ($item->title !== '' || $item->subtitle !== '');
            $plain   = trim(preg_replace('/\s+/u', ' ', strip_tags($item->text)));
            ?>
            <li class="jps-gallery-item<?php echo $size !== '' ? ' jps-size-' . $size : ''; ?>"
                style="--jps-index: <?php echo $i % 12; ?>"<?php echo $hidden ? ' hidden' : ''; ?>>
                <figure class="jps-gallery-figure">
                    <?php if ($lightbox) : ?>
                        <a class="jps-gallery-link" href="<?php echo H::e($item->image); ?>" data-jps-lightbox-item aria-haspopup="dialog"
                           <?php if ($lbCaption) : ?>data-caption="<?php echo H::e($item->title); ?>" data-description="<?php echo H::e($plain); ?>"<?php endif; ?>
                           data-alt="<?php echo H::e($item->imageAlt); ?>">
                            <?php echo H::image($item, 'jps-gallery-img'); ?>
                        </a>
                    <?php elseif ($item->link !== '') : ?>
                        <a class="jps-gallery-link" <?php echo H::linkAttributes($item); ?>>
                            <?php echo H::image($item, 'jps-gallery-img'); ?>
                        </a>
                    <?php else : ?>
                        <?php echo H::image($item, 'jps-gallery-img'); ?>
                    <?php endif; ?>

                    <?php if ($caption) : ?>
                        <figcaption class="jps-gallery-caption" aria-hidden="<?php echo $lightbox ? 'true' : 'false'; ?>">
                            <?php if ($item->title !== '') : ?>
                                <span class="jps-gallery-title"><?php echo H::e($item->title); ?></span>
                            <?php endif; ?>
                            <?php if ($item->subtitle !== '') : ?>
                                <span class="jps-subtitle"><?php echo H::e($item->subtitle); ?></span>
                            <?php endif; ?>
                        </figcaption>
                    <?php endif; ?>
                </figure>
            </li>
        <?php endforeach; ?>
    </ul>

    <p class="visually-hidden" data-status aria-live="polite"></p>

    <?php if ($perView > 0 && $total > $perView) : ?>
        <div class="jps-gallery-more">
            <button type="button" class="btn btn-outline-primary" data-more aria-controls="<?php echo $id; ?>-gallery">
                <?php echo Text::_('COM_JSPROCKET_LOAD_MORE'); ?>
            </button>
            <span class="jps-gallery-count" data-count><?php echo Text::sprintf('COM_JSPROCKET_SHOWING_N_OF_M', $perView, $total); ?></span>
        </div>
    <?php endif; ?>
</div>
