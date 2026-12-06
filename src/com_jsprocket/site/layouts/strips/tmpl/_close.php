<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Strips: navigation (arrows, page dots, play/pause) – shared by all strips themes.
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

$arrows = (bool) $params->get('strips_arrows', 1);
$dots   = (bool) $params->get('strips_dots', 1);
?>
        </ul>
    </div>
    <?php if ($arrows || $dots || $autoplay) : ?>
        <div class="jps-strips-nav">
            <?php if ($arrows) : ?>
                <button type="button" class="btn btn-outline-secondary btn-sm jps-strips-prev" data-prev aria-controls="<?php echo $id; ?>-viewport">
                    <span aria-hidden="true">‹</span><span class="visually-hidden"><?php echo Text::_('COM_JSPROCKET_PREVIOUS'); ?></span>
                </button>
            <?php endif; ?>
            <?php if ($dots) : ?>
                <div class="jps-strips-dots" data-dots></div>
            <?php endif; ?>
            <?php if ($arrows) : ?>
                <button type="button" class="btn btn-outline-secondary btn-sm jps-strips-next" data-next aria-controls="<?php echo $id; ?>-viewport">
                    <span aria-hidden="true">›</span><span class="visually-hidden"><?php echo Text::_('COM_JSPROCKET_NEXT'); ?></span>
                </button>
            <?php endif; ?>
            <?php if ($autoplay) : ?>
                <button type="button" class="jps-play-toggle jps-play-inline" data-jps-toggle aria-pressed="false"
                        data-label-pause="<?php echo H::e(Text::_('COM_JSPROCKET_PAUSE_AUTOPLAY')); ?>"
                        data-label-play="<?php echo H::e(Text::_('COM_JSPROCKET_PLAY_AUTOPLAY')); ?>"
                        aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_PAUSE_AUTOPLAY')); ?>">
                    <span class="jps-icon-pause" aria-hidden="true"></span>
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
