<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Quotes: one testimonial (partial, used by all quotes themes). Expects $item and $showRating.
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

$rating = max(0, min(5, (int) $item->get('rating', 0)));
?>
<figure class="jps-quote">
    <?php if ($showRating && $rating > 0) : ?>
        <p class="jps-quote-rating" role="img" aria-label="<?php echo H::e(Text::sprintf('COM_JSPROCKET_RATING_N_OF_5', $rating)); ?>">
            <?php echo str_repeat('<span class="is-on" aria-hidden="true">★</span>', $rating) . str_repeat('<span aria-hidden="true">★</span>', 5 - $rating); ?>
        </p>
    <?php endif; ?>
    <blockquote class="jps-quote-text">
        <?php echo $item->text; ?>
    </blockquote>
    <figcaption class="jps-quote-author">
        <?php if ($item->image !== '') : ?>
            <?php echo H::image($item, 'jps-quote-avatar'); ?>
        <?php endif; ?>
        <span class="jps-quote-who">
            <?php if ($item->link !== '') : ?>
                <a class="jps-quote-name" <?php echo H::linkAttributes($item); ?>><?php echo H::e($item->title); ?></a>
            <?php else : ?>
                <span class="jps-quote-name"><?php echo H::e($item->title); ?></span>
            <?php endif; ?>
            <?php if ($item->subtitle !== '') : ?>
                <span class="jps-quote-role"><?php echo H::e($item->subtitle); ?></span>
            <?php endif; ?>
        </span>
    </figcaption>
</figure>
