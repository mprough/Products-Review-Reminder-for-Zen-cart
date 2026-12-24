<?php
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

/**
 * @package addon_review_reminder
 * @copyright Copyright 2003-2017 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: addon_my_reviews.php 2017-07-12 08:00 v.1.0 $
 * @author Will Vasconcelos willvasconcelos@outlook.com $
 */
	if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_GET['prr_save'] ?? '') === '1') {
        require dirname(__DIR__, 4) . '/addon_my_reviews.php';
        exit;
    }
    if (empty($_SESSION['customer_id'])) {
	  $_SESSION['navigation']->set_snapshot();
	  zen_redirect(zen_href_link(FILENAME_LOGIN, '', 'SSL'));
	}

	require DIR_WS_MODULES . zen_get_module_directory('require_languages.php');
    require_once dirname(__DIR__, 5) . '/language_defaults.php';
    prrLanguageDefaults('addon_my_reviews');

	$breadcrumb->add(NAVBAR_TITLE);
