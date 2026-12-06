<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "video", theme "grid". Markup: _videos.php
 * Override: templates/<template>/html/layouts/com_jsprocket/video/grid.php
 */

\defined('_JEXEC') or die;

/**
 * @var array  $displayData
 * @var string $layoutPath
 */
extract($displayData);

$grid = true;

require $layoutPath . '/tmpl/_videos.php';
