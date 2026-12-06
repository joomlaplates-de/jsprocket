<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "gallery", theme "grid": even tiles in a fixed ratio; single entries can be wide, tall or big.
 * Override: templates/<template>/html/layouts/com_jsprocket/gallery/grid.php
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

$masonry = false;

require $layoutPath . '/tmpl/_gallery.php';
