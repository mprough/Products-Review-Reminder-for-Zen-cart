<?php
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

/**
 * @package addon_review_reminder
 * @copyright Copyright 2003-2017 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: addon_my_reviews.php 2024/27/08 PRO-Webs.net v.1.2 $
 * @author: Will Davies Vasconcelos <willvasconcelos@outlook.com> $
 */

#FILE NAMES
if (!defined('FILENAME_ADDON_MY_REVIEWS')) {
    define('FILENAME_ADDON_MY_REVIEWS', 'addon_my_reviews');
}
if (!defined('FILENAME_ADDON_REVIEWS_REMINDER_OPTOUT')) {
    define('FILENAME_ADDON_REVIEWS_REMINDER_OPTOUT', 'addon_reviews_reminder_optout');
}

#TABLE NAMES
if (!defined('TABLE_ADDON_REVIEW_REMINDER_LOG')) {
    define('TABLE_ADDON_REVIEW_REMINDER_LOG', DB_PREFIX . 'addon_review_reminder_log');
}
if (!defined('TABLE_ADDON_REVIEW_REMINDER_OPTOUT')) {
    define('TABLE_ADDON_REVIEW_REMINDER_OPTOUT', DB_PREFIX . 'addon_review_reminder_optout');
}

// Serve the two small images from the installed plugin, even when zc_plugins is web-blocked.
function prr_star(bool $filled): string
{
    static $images = [];
    $name = $filled ? 'rating_star_on.png' : 'rating_star.png';
    return $images[$name] ??= 'data:image/png;base64,' . base64_encode(file_get_contents(dirname(__DIR__, 2) . '/images/review_reminder/' . $name));
}
