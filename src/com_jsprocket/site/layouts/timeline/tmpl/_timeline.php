<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "timeline", shared by all six themes (classic, axis, line, blocks, pills, circles).
 * Entry: date text (field "date_label", otherwise start/publishing date), title, subtitle, text, image, link, icon.
 * Pure CSS: entries alternate left/right from 40rem widget width, below that (and with "one side") they sit
 * to the right of the line. Scroll animation: component/widget option "Effects" (entries = .jps-item).
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Document\HtmlDocument;
use Joomla\CMS\Factory;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var string                                             $id
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 * @var array                                              $dates   from layout.php
 * @var string                                             $theme   set by the theme file
 */

if ($items === []) {
    return;
}

$align    = H::option($params->get('timeline_align'), ['alternate', 'start'], 'alternate');
$cards    = H::option($params->get('timeline_cards'), ['shadow', 'filled', 'none'], 'shadow');
$size     = H::option($params->get('timeline_date_size'), ['s', 'm', 'l'], 'm');
$heading  = H::option($params->get('timeline_heading'), ['h2', 'h3', 'h4', 'h5', 'div'], 'h3');
$color    = trim((string) $params->get('timeline_color', ''));
$color    = preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i', $color) ? $color : '';
$markers  = \in_array($theme, ['classic', 'line', 'pills', 'circles'], true);
$withIcon = \in_array($theme, ['pills', 'circles'], true) && (bool) $params->get('timeline_icons', 1);
$inCard   = $theme === 'blocks';
$classes  = ['jps-tl', 'jps-tl-' . $theme, 'jps-tl-' . $align, 'jps-tl-cards-' . $cards, 'jps-tl-date-' . $size];

if ($withIcon) {
    $document = Factory::getApplication()->getDocument();

    if ($document instanceof HtmlDocument) {
        $document->getWebAssetManager()->useStyle('fontawesome');
    }
}

$date = static function (array $d): string {
    if ($d['text'] === '') {
        return '';
    }

    return $d['iso'] !== ''
        ? '<time class="jps-tl-date" datetime="' . H::e($d['iso']) . '">' . H::e($d['text']) . '</time>'
        : '<span class="jps-tl-date">' . H::e($d['text']) . '</span>';
};
?>
<ol class="<?php echo implode(' ', $classes); ?>"<?php echo $color !== '' ? ' style="--jps-tl-accent: ' . $color . '"' : ''; ?>>
    <?php foreach ($items as $i => $item) :
        $dateHtml = $date($dates[$i] ?? ['text' => '', 'iso' => '']);
        $linkText = H::linkText($item);
        $icon     = '';

        if ($withIcon) {
            $icon = H::icon($item, 'jps-tl-icon') ?: '<span class="jps-tl-icon fa-solid fa-clock" aria-hidden="true"></span>';
        }
        ?>
        <li class="jps-tl-entry jps-item<?php echo $i % 2 ? ' jps-tl-even' : ''; ?>">
            <?php if (!$inCard) : ?>
                <?php echo $dateHtml; ?>
            <?php endif; ?>
            <?php if ($markers) : ?>
                <span class="jps-tl-marker<?php echo $icon !== '' ? ' has-icon' : ''; ?>" aria-hidden="true"><?php echo $icon; ?></span>
            <?php endif; ?>
            <div class="jps-tl-card">
                <?php if ($item->image !== '') : ?>
                    <div class="jps-tl-media"><?php echo H::image($item, 'jps-tl-img'); ?></div>
                <?php endif; ?>
                <?php if ($inCard) : ?>
                    <?php echo $dateHtml; ?>
                <?php endif; ?>
                <?php if ($item->title !== '') : ?>
                    <<?php echo $heading; ?> class="jps-tl-title"><?php echo H::e($item->title); ?></<?php echo $heading; ?>>
                <?php endif; ?>
                <?php if ($item->subtitle !== '') : ?>
                    <p class="jps-subtitle jps-tl-subtitle"><?php echo H::e($item->subtitle); ?></p>
                <?php endif; ?>
                <?php if ($item->text !== '') : ?>
                    <div class="jps-tl-text"><?php echo $item->text; ?></div>
                <?php endif; ?>
                <?php if ($linkText !== '') : ?>
                    <p class="jps-tl-action"><a class="btn btn-outline-primary btn-sm" <?php echo H::linkAttributes($item); ?>><?php echo H::e($linkText); ?></a></p>
                <?php endif; ?>
            </div>
        </li>
    <?php endforeach; ?>
</ol>
