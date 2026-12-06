<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "quotes", theme "carousel": testimonials in a Bootstrap 5 Carousel (1–3 per slide).
 * Override: templates/<template>/html/layouts/com_jsprocket/quotes/carousel.php
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var array                                              $displayData
 * @var string                                             $id
 * @var string                                             $layoutPath
 * @var object                                             $widget
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 */
extract($displayData);

if ($items === []) {
    return;
}

$perView    = max(1, min(3, (int) $params->get('quotes_per_view', 1)));
$slides     = array_chunk($items, $perView);
$count      = count($slides);
$carousel   = $id . '-carousel';
$autoplay   = $count > 1 && (bool) $params->get('quotes_autoplay', 1);
$interval   = max(2, (int) $params->get('quotes_interval', 7)) * 1000;
$showRating = (bool) $params->get('quotes_show_rating', 1);
?>
<div id="<?php echo $carousel; ?>" class="carousel slide jps-quotes jps-quotes-carousel jps-per-<?php echo $perView; ?>"
     data-bs-ride="<?php echo $autoplay ? 'carousel' : 'false'; ?>"
     data-bs-interval="<?php echo $autoplay ? $interval : 'false'; ?>"
     data-bs-pause="hover" data-bs-touch="true" data-jps-carousel
     aria-roledescription="carousel" aria-label="<?php echo H::e($widget->title); ?>">

    <div class="carousel-inner">
        <?php foreach ($slides as $s => $slide) : ?>
            <div class="carousel-item<?php echo $s === 0 ? ' active' : ''; ?>" role="group" aria-roledescription="slide"
                 aria-label="<?php echo H::e(Text::sprintf('COM_JSPROCKET_SLIDE_N_OF', $s + 1, $count)); ?>">
                <div class="jps-quotes-row">
                    <?php foreach ($slide as $item) : ?>
                        <?php require $layoutPath . '/tmpl/_quote.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($count > 1) : ?>
        <div class="jps-quotes-nav">
            <?php if ($params->get('quotes_arrows', 1)) : ?>
                <button class="jps-quotes-btn" type="button" data-bs-target="#<?php echo $carousel; ?>" data-bs-slide="prev">
                    <span aria-hidden="true">‹</span><span class="visually-hidden"><?php echo Text::_('COM_JSPROCKET_PREVIOUS'); ?></span>
                </button>
            <?php endif; ?>
            <?php if ($params->get('quotes_indicators', 1)) : ?>
                <div class="carousel-indicators jps-quotes-dots">
                    <?php foreach ($slides as $s => $slide) : ?>
                        <button type="button" data-bs-target="#<?php echo $carousel; ?>" data-bs-slide-to="<?php echo $s; ?>"
                            <?php echo $s === 0 ? ' class="active" aria-current="true"' : ''; ?>
                                aria-label="<?php echo H::e(Text::sprintf('COM_JSPROCKET_GOTO_SLIDE', $s + 1)); ?>"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?php if ($params->get('quotes_arrows', 1)) : ?>
                <button class="jps-quotes-btn" type="button" data-bs-target="#<?php echo $carousel; ?>" data-bs-slide="next">
                    <span aria-hidden="true">›</span><span class="visually-hidden"><?php echo Text::_('COM_JSPROCKET_NEXT'); ?></span>
                </button>
            <?php endif; ?>
            <?php if ($autoplay) : ?>
                <button type="button" class="jps-play-toggle jps-play-inline" data-jps-toggle aria-pressed="false"
                        data-label-pause="<?php echo H::e(Text::_('COM_JSPROCKET_PAUSE_AUTOPLAY')); ?>"
                        data-label-play="<?php echo H::e(Text::_('COM_JSPROCKET_PLAY_AUTOPLAY')); ?>"
                        aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_PAUSE_AUTOPLAY')); ?>">
                    <span class="jps-icon-pause" aria-hidden="true"></span>
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
