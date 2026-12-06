<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "features", theme "overlap": large image with an overlapping text card, as a slideshow
 * (Bootstrap 5 Carousel, fading). Text position left/centre = card on the left, right = card on the right.
 * Override: templates/<template>/html/layouts/com_jsprocket/features/overlap.php
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var array                                              $displayData
 * @var string                                             $id
 * @var object                                             $widget
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 */
extract($displayData);

if ($items === []) {
    return;
}

$count    = count($items);
$carousel = $id . '-carousel';
$autoplay = $count > 1 && (bool) $params->get('features_autoplay', 1);
$interval = max(2, (int) $params->get('features_interval', 6)) * 1000;
$side     = $params->get('features_caption') === 'end' ? 'right' : 'left';
$heading  = H::option($params->get('features_heading'), ['h2', 'h3', 'h4', 'div'], 'h2');
$classes  = ['carousel', 'slide', 'carousel-fade', 'jps-overlap', 'jps-overlap-' . $side];
$classes[] = $params->get('features_kenburns', 1) ? 'jps-kenburns' : '';
$classes[] = 'jps-speed-' . H::option($params->get('features_speed'), ['slow', 'normal', 'fast'], 'normal');
?>
<div id="<?php echo $carousel; ?>" class="<?php echo implode(' ', array_filter($classes)); ?>"
     data-bs-ride="<?php echo $autoplay ? 'carousel' : 'false'; ?>"
     data-bs-interval="<?php echo $autoplay ? $interval : 'false'; ?>"
     data-bs-pause="<?php echo $params->get('features_pause_hover', 1) ? 'hover' : 'false'; ?>"
     data-bs-touch="true"
     data-jps-carousel
     aria-roledescription="carousel"
     aria-label="<?php echo H::e($widget->title); ?>">

    <div class="carousel-inner">
        <?php foreach ($items as $i => $item) :
            $linkText = H::linkText($item);
            ?>
            <div class="carousel-item<?php echo $i === 0 ? ' active' : ''; ?>" role="group" aria-roledescription="slide"
                 aria-label="<?php echo H::e(Text::sprintf('COM_JSPROCKET_SLIDE_N_OF', $i + 1, $count)); ?>">
                <div class="jps-overlap-slide">
                    <div class="jps-overlap-media">
                        <?php if ($item->image !== '') : ?>
                            <?php echo H::image($item, 'jps-overlap-img', $i > 0, $i === 0 ? ['fetchpriority' => 'high'] : []); ?>
                        <?php else : ?>
                            <div class="jps-overlap-img jps-placeholder" aria-hidden="true"></div>
                        <?php endif; ?>
                    </div>
                    <div class="jps-overlap-card">
                        <?php if ($item->subtitle !== '') : ?>
                            <p class="jps-kicker"><?php echo H::e($item->subtitle); ?></p>
                        <?php endif; ?>
                        <?php if ($item->title !== '') : ?>
                            <<?php echo $heading; ?> class="jps-overlap-title"><?php echo H::e($item->title); ?></<?php echo $heading; ?>>
                        <?php endif; ?>
                        <?php if ($item->text !== '') : ?>
                            <div class="jps-overlap-text"><?php echo $item->text; ?></div>
                        <?php endif; ?>
                        <?php if ($linkText !== '') : ?>
                            <p class="jps-overlap-link">
                                <a class="btn btn-primary" <?php echo H::linkAttributes($item); ?>><?php echo H::e($linkText); ?></a>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($count > 1 && ($params->get('features_arrows', 1) || $params->get('features_indicators', 1) || $autoplay)) : ?>
        <div class="jps-overlap-nav">
            <?php if ($params->get('features_arrows', 1)) : ?>
                <button class="jps-overlap-arrow" type="button" data-bs-target="#<?php echo $carousel; ?>" data-bs-slide="prev">
                    <span class="jps-overlap-glyph jps-overlap-prev" aria-hidden="true"></span>
                    <span class="visually-hidden"><?php echo Text::_('COM_JSPROCKET_PREVIOUS'); ?></span>
                </button>
            <?php endif; ?>
            <?php if ($params->get('features_indicators', 1)) : ?>
                <div class="carousel-indicators jps-overlap-dots">
                    <?php foreach ($items as $i => $item) : ?>
                        <button type="button" data-bs-target="#<?php echo $carousel; ?>" data-bs-slide-to="<?php echo $i; ?>"
                            <?php echo $i === 0 ? ' class="active" aria-current="true"' : ''; ?>
                                aria-label="<?php echo H::e(Text::sprintf('COM_JSPROCKET_GOTO_SLIDE', $i + 1)); ?>"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?php if ($params->get('features_arrows', 1)) : ?>
                <button class="jps-overlap-arrow" type="button" data-bs-target="#<?php echo $carousel; ?>" data-bs-slide="next">
                    <span class="jps-overlap-glyph jps-overlap-next" aria-hidden="true"></span>
                    <span class="visually-hidden"><?php echo Text::_('COM_JSPROCKET_NEXT'); ?></span>
                </button>
            <?php endif; ?>
            <?php if ($autoplay) : ?>
                <button type="button" class="jps-play-toggle" data-jps-toggle aria-pressed="false"
                        data-label-pause="<?php echo H::e(Text::_('COM_JSPROCKET_PAUSE')); ?>"
                        data-label-play="<?php echo H::e(Text::_('COM_JSPROCKET_PLAY')); ?>"
                        aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_PAUSE')); ?>">
                    <span class="jps-icon-pause" aria-hidden="true"></span>
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
