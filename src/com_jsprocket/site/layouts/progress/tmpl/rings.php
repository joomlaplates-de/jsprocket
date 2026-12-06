<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "progress", theme "rings". Markup: _progress.php
 * Override: templates/<template>/html/layouts/com_jsprocket/progress/rings.php
 */

\defined('_JEXEC') or die;

/**
 * @var array  $displayData
 * @var string $layoutPath
 */
extract($displayData);

$rings = true;

require $layoutPath . '/tmpl/_progress.php';
