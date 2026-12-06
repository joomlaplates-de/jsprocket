<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "lists", theme "accordion" (Bootstrap 5 Accordion).
 * Override: templates/<template>/html/layouts/com_jsprocket/lists/accordion.php
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/**
 * @var array                                              $displayData
 * @var string                                             $id
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 */
extract($displayData);

if ($items === []) {
    return;
}

$e          = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$firstOpen  = (bool) $params->get('lists_first_open', 1);
$alwaysOpen = (bool) $params->get('lists_always_open', 0);
$imagePos   = in_array($params->get('lists_image_position'), ['top', 'left', 'right'], true) ? $params->get('lists_image_position') : 'left';
$heading    = in_array($params->get('lists_heading'), ['h2', 'h3', 'h4', 'h5', 'h6'], true) ? $params->get('lists_heading') : 'h3';
$accordion  = $id . '-accordion';
?>
<div class="accordion jps-accordion" id="<?php echo $accordion; ?>">
    <?php foreach ($items as $i => $item) :
        $open     = $firstOpen && $i === 0;
        $headId   = $id . '-head-' . $i;
        $bodyId   = $id . '-body-' . $i;
        $linkText = $item->linkText !== '' ? $item->linkText : ($item->source === 'articles' ? Text::_('COM_JSPROCKET_READ_MORE') : '');
        ?>
        <div class="accordion-item jps-item" style="--jps-index: <?php echo (int) $i; ?>">
            <<?php echo $heading; ?> class="accordion-header" id="<?php echo $headId; ?>">
                <button class="accordion-button<?php echo $open ? '' : ' collapsed'; ?>" type="button"
                        data-bs-toggle="collapse" data-bs-target="#<?php echo $bodyId; ?>"
                        aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="<?php echo $bodyId; ?>">
                    <span class="jps-accordion-title">
                        <?php echo $e($item->title); ?>
                        <?php if ($item->subtitle !== '') : ?>
                            <small class="jps-subtitle"><?php echo $e($item->subtitle); ?></small>
                        <?php endif; ?>
                    </span>
                </button>
            </<?php echo $heading; ?>>
            <div id="<?php echo $bodyId; ?>" class="accordion-collapse collapse<?php echo $open ? ' show' : ''; ?>"
                 aria-labelledby="<?php echo $headId; ?>"<?php echo $alwaysOpen ? '' : ' data-bs-parent="#' . $accordion . '"'; ?>>
                <div class="accordion-body jps-body<?php echo $item->image !== '' ? ' jps-has-image jps-image-' . $imagePos : ''; ?>">
                    <?php if ($item->image !== '') : ?>
                        <figure class="jps-image">
                            <img src="<?php echo $e($item->image); ?>" alt="<?php echo $e($item->imageAlt); ?>" loading="lazy" decoding="async"
                                <?php echo $item->imageWidth ? ' width="' . $item->imageWidth . '" height="' . $item->imageHeight . '"' : ''; ?>>
                        </figure>
                    <?php endif; ?>
                    <div class="jps-content">
                        <?php if ($item->text !== '') : ?>
                            <div class="jps-text"><?php echo $item->text; ?></div>
                        <?php endif; ?>
                        <?php if ($item->link !== '' && $linkText !== '') : ?>
                            <p class="jps-readmore">
                                <a class="btn btn-primary btn-sm" href="<?php echo $e($item->link); ?>"
                                    <?php echo $item->linkTarget === '_blank' ? ' target="_blank" rel="noopener"' : ''; ?>>
                                    <?php echo $e($linkText); ?>
                                </a>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
