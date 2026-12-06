<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Strips: wrapper + scroll viewport (shared by all strips themes).
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

$perView  = max(1, min(6, (int) $params->get('strips_per_view', 3)));
$ratio    = H::option($params->get('strips_ratio'), ['1/1', '4/3', '3/2', '16/9', '3/4', '2/3'], '4/3');
$autoplay = $params->get('strips_autoplay', 0) && count($items) > $perView ? max(2, (int) $params->get('strips_interval', 5)) * 1000 : 0;
$showText = (bool) $params->get('strips_show_text', 1);
?>
<div class="jps-strips" data-jps-strips
     data-autoplay="<?php echo $autoplay; ?>"
     data-label-page="<?php echo H::e(Text::_('COM_JSPROCKET_GOTO_PAGE')); ?>"
     style="--jps-per-view: <?php echo $perView; ?>; --jps-ratio: <?php echo $ratio; ?>">
    <div class="jps-strips-viewport" id="<?php echo $id; ?>-viewport" tabindex="0" role="region"
         aria-roledescription="carousel" aria-label="<?php echo H::e($widget->title); ?>">
        <ul class="jps-strips-track">
