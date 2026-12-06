<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "events", theme "cards". Markup: _events.php
 * Override: templates/<template>/html/layouts/com_jsprocket/events/cards.php
 */

\defined('_JEXEC') or die;

/**
 * @var array  $displayData
 * @var string $layoutPath
 */
extract($displayData);

$view = 'cards';

require $layoutPath . '/tmpl/_events.php';
