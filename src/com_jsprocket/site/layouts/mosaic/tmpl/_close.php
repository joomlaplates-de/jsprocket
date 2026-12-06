<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 JoomlaPlates
 * @license     GNU General Public License version 2 or later
 *
 * Mosaic: end of grid, live status and "load more" (shared by all mosaic themes).
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

?>
    </div>

    <p class="visually-hidden" data-status aria-live="polite"></p>

    <?php if ($perView > 0 && count($items) > $perView) : ?>
        <div class="jps-mosaic-more">
            <button type="button" class="btn btn-outline-primary" data-more><?php echo Text::_('COM_JSPROCKET_LOAD_MORE'); ?></button>
        </div>
    <?php endif; ?>
</div>
