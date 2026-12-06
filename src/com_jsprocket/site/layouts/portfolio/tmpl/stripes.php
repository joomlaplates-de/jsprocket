<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "portfolio", theme "stripes": horizontal cards (image left, right or alternating) in a
 * scrolling strip with previous/next and dots; a click opens the entry in a modal (or the page).
 * Uses the strips track (strips.css / strips.js) and the modal (modal.js).
 * Override: templates/<template>/html/layouts/com_jsprocket/portfolio/stripes.php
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
 * @var string                                             $layoutPath
 */
extract($displayData);

if ($items === []) {
    return;
}

require $layoutPath . '/tmpl/_common.php';

$columns  = (int) $params->get('stripes_columns', 1) === 2 ? 2 : 1;
$side     = H::option($params->get('stripes_image'), ['left', 'right', 'alternate'], 'left');
$width    = (int) H::option((string) $params->get('stripes_image_width', '50'), ['40', '50', '60'], '50');
$arrows   = (bool) $params->get('stripes_arrows', 1);
$dots     = (bool) $params->get('stripes_dots', 1);
$autoplay = $params->get('stripes_autoplay', 0) && count($items) > $columns ? max(2, (int) $params->get('stripes_interval', 6)) * 1000 : 0;
?>
<div class="jps-portfolio jps-portfolio-stripes jps-stripes-cols-<?php echo $columns; ?>"
     <?php echo $modal ? 'data-jps-modal data-modal-style="' . $modalStyle . '"' : ''; ?>
     style="--jps-stripe-img: <?php echo $width; ?>%">
    <div class="jps-strips" data-jps-strips
         data-autoplay="<?php echo $autoplay; ?>"
         data-label-page="<?php echo H::e(Text::_('COM_JSPROCKET_GOTO_PAGE')); ?>"
         style="--jps-per-view: <?php echo $columns; ?>">
        <div class="jps-strips-viewport" id="<?php echo $id; ?>-viewport" tabindex="0" role="region"
             aria-roledescription="carousel" aria-label="<?php echo H::e($widget->title); ?>">
            <ul class="jps-strips-track">
                <?php foreach ($items as $i => $item) :
                    $imageRight = $side === 'right' || ($side === 'alternate' && $i % 2 === 1);
                    $linkText   = H::linkText($item) ?: Text::_('COM_JSPROCKET_READ_MORE');
                    $mainLink   = $entryLink($item, $i);
                    $aliasLink  = $modal ? 'href="' . H::e($item->link !== '' ? $item->link : '#' . $id . '-entry-' . $i) . '" data-jps-modal-alias' : $mainLink;
                    ?>
                    <li class="jps-strip">
                        <article class="jps-stripe<?php echo $imageRight ? ' jps-stripe-right' : ''; ?><?php echo $item->image === '' ? ' jps-stripe-noimage' : ''; ?>" data-jps-modal-entry>
                            <?php if ($item->image !== '') : ?>
                                <a class="jps-stripe-media" <?php echo $aliasLink; ?> tabindex="-1" aria-hidden="true">
                                    <?php echo H::image($item, 'jps-stripe-img'); ?>
                                </a>
                            <?php endif; ?>
                            <div class="jps-stripe-body">
                                <?php if ($item->subtitle !== '') : ?>
                                    <p class="jps-portfolio-meta"><?php echo H::e($item->subtitle); ?></p>
                                <?php endif; ?>
                                <h3 class="jps-stripe-title"><a <?php echo $mainLink; ?>><?php echo H::e($item->title); ?></a></h3>
                                <?php if ($item->text !== '') : ?>
                                    <div class="jps-text jps-stripe-text"><?php echo $item->text; ?></div>
                                <?php endif; ?>
                                <?php if ($params->get('show_link', 1)) : ?>
                                    <p class="jps-stripe-more">
                                        <a class="btn btn-outline-primary btn-sm" <?php echo $aliasLink; ?>><?php echo H::e($linkText); ?></a>
                                    </p>
                                <?php endif; ?>
                            </div>
                            <?php echo $entryTemplate($item); ?>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php if ($arrows || $dots || $autoplay) : ?>
            <div class="jps-strips-nav">
                <?php if ($arrows) : ?>
                    <button type="button" class="btn btn-outline-secondary btn-sm jps-strips-prev" data-prev aria-controls="<?php echo $id; ?>-viewport">
                        <span aria-hidden="true">‹</span><span class="visually-hidden"><?php echo Text::_('COM_JSPROCKET_PREVIOUS'); ?></span>
                    </button>
                <?php endif; ?>
                <?php if ($dots) : ?>
                    <div class="jps-strips-dots" data-dots></div>
                <?php endif; ?>
                <?php if ($arrows) : ?>
                    <button type="button" class="btn btn-outline-secondary btn-sm jps-strips-next" data-next aria-controls="<?php echo $id; ?>-viewport">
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
</div>
