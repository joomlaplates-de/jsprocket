<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "counter", theme "default". Markup: _counter.php
 * Override: templates/<template>/html/layouts/com_jsprocket/counter/default.php
 */

\defined('_JEXEC') or die;

/**
 * @var array  $displayData
 * @var string $layoutPath
 */
extract($displayData);

require $layoutPath . '/tmpl/_counter.php';
