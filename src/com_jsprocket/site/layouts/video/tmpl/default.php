<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "video", theme "default". Markup: _videos.php
 * Override: templates/<template>/html/layouts/com_jsprocket/video/default.php
 */

\defined('_JEXEC') or die;

/**
 * @var array  $displayData
 * @var string $layoutPath
 */
extract($displayData);

$grid = false;

require $layoutPath . '/tmpl/_videos.php';
