<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Layout "timeline", theme "blocks". Markup: _timeline.php
 * Override: templates/<template>/html/layouts/com_jsprocket/timeline/blocks.php
 */

\defined('_JEXEC') or die;

/**
 * @var array  $displayData
 * @var string $layoutPath
 */
extract($displayData);

$theme = 'blocks';

require $layoutPath . '/tmpl/_timeline.php';
