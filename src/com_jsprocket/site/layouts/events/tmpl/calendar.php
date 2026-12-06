<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "events", theme "calendar". Markup: _events.php
 * Override: templates/<template>/html/layouts/com_jsprocket/events/calendar.php
 */

\defined('_JEXEC') or die;

/**
 * @var array  $displayData
 * @var string $layoutPath
 */
extract($displayData);

$view = 'calendar';

require $layoutPath . '/tmpl/_events.php';
