<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "timeline", theme "classic". Markup: _timeline.php
 * Override: templates/<template>/html/layouts/com_jsprocket/timeline/classic.php
 */

\defined('_JEXEC') or die;

/**
 * @var array  $displayData
 * @var string $layoutPath
 */
extract($displayData);

$theme = 'classic';

require $layoutPath . '/tmpl/_timeline.php';
