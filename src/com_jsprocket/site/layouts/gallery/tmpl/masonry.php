<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "gallery", theme "masonry": masonry – every picture keeps its own proportions.
 * Override: templates/<template>/html/layouts/com_jsprocket/gallery/masonry.php
 */

\defined('_JEXEC') or die;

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

$masonry = true;

require $layoutPath . '/tmpl/_gallery.php';
