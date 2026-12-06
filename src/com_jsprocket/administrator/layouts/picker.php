<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Picture card picker for layouts and themes: a radio group (form fields) or links (cards with "href",
 * used by the "New widget" page).
 *
 * @var array $displayData {
 *     id: string, name: string, selected: string, onchange: string, size: string, required: bool, label: string,
 *     cards: array<int, array{value: string, title: string, description: string, image: string, badge?: int, href?: string}>
 * }
 */

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

$wa = Factory::getApplication()->getDocument()->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('com_jsprocket');
$wa->useStyle('com_jsprocket.admin');

$e = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$d = $displayData + ['name' => '', 'selected' => '', 'onchange' => '', 'size' => 'md', 'required' => false, 'label' => ''];
$links = $d['name'] === '';
?>
<div class="jps-picker jps-picker-<?php echo $e($d['size']); ?>" id="<?php echo $e($d['id']); ?>"
     <?php echo $links ? 'role="list"' : 'role="radiogroup"'; ?> aria-label="<?php echo $e($d['label']); ?>">
    <?php foreach ($d['cards'] as $i => $card) : ?>
        <?php $cid = $d['id'] . '_' . $i; ?>
        <?php if ($links) : ?>
        <a class="jps-picker-card" role="listitem" href="<?php echo $e($card['href'] ?? '#'); ?>" data-jps-search-item>
        <?php else : ?>
        <label class="jps-picker-card" for="<?php echo $e($cid); ?>" data-jps-search-item>
            <input type="radio" class="visually-hidden" id="<?php echo $e($cid); ?>" name="<?php echo $e($d['name']); ?>"
                   value="<?php echo $e($card['value']); ?>"
                   <?php echo $card['value'] === $d['selected'] ? 'checked' : ''; ?>
                   <?php echo $d['required'] ? 'required' : ''; ?>
                   <?php echo $d['onchange'] !== '' ? 'onchange="' . $e($d['onchange']) . '"' : ''; ?>>
        <?php endif; ?>
            <span class="jps-picker-image">
                <?php if ($card['image'] !== '') : ?>
                    <img src="<?php echo $e($card['image']); ?>" alt="" width="320" height="200" loading="lazy">
                <?php else : ?>
                    <span class="jps-picker-noimage icon-images" aria-hidden="true"></span>
                <?php endif; ?>
                <?php if (!$links) : ?>
                    <span class="jps-picker-check icon-check" aria-hidden="true"></span>
                <?php endif; ?>
            </span>
            <span class="jps-picker-body">
                <span class="jps-picker-title">
                    <?php echo $e($card['title']); ?>
                    <?php if (!empty($card['badge']) && $card['badge'] > 1) : ?>
                        <span class="badge bg-secondary-subtle text-secondary-emphasis"><?php echo Text::plural('COM_JSPROCKET_N_THEMES', (int) $card['badge']); ?></span>
                    <?php endif; ?>
                </span>
                <?php if ($card['description'] !== '') : ?>
                    <span class="jps-picker-desc"><?php echo $e($card['description']); ?></span>
                <?php endif; ?>
            </span>
        <?php echo $links ? '</a>' : '</label>'; ?>
    <?php endforeach; ?>
</div>
