<?php

declare(strict_types=1);

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

require DIR_WS_MODULES . zen_get_module_directory('require_languages.php');
require_once dirname(__DIR__, 5) . '/language_defaults.php';
prrLanguageDefaults('addon_reviews_reminder_optout');
require_once dirname(__DIR__, 3) . '/functions/prr_optout.php';
$breadcrumb->add(NAVBAR_TITLE);
header('Referrer-Policy: no-referrer');
header('Cache-Control: private, no-store');
$reviewReminderTest = isset($_GET['test']);
if ($reviewReminderTest) {
    return;
}

$account = (int)($_SESSION['customer_id'] ?? 0);
$hasLink = isset($_GET['token']) || isset($_GET['customer_id']);
$customerId = $hasLink
    ? (int)filter_var($_GET['customer_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
    : $account;
$proof = is_string($_GET['token'] ?? null) ? $_GET['token'] : '';
// Legacy links identify the account only. They never authorize a change.
$legacy = $customerId > 0 && preg_match('/^[0-9a-f]{64}$/D', $proof);
if ((!$hasLink || $legacy) && $account < 1) {
    $_SESSION['navigation']->set_snapshot();
    zen_redirect(zen_href_link(FILENAME_LOGIN, '', 'SSL'));
}
$authorized = $customerId > 0 && ($legacy || !$hasLink
    ? $account === $customerId
    : prrSigningReady() && hash_equals(prrOptOutToken($customerId), $proof));
if (!$authorized || ($account && $account !== $customerId) ||
    $db->Execute('SELECT customers_id FROM ' . TABLE_CUSTOMERS . " WHERE customers_id=$customerId LIMIT 1")->EOF) {
    $prrInvalidLink = true;
    return;
}

$nonce = $_SESSION['prr_confirm'][$customerId] ?? '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && $nonce !== '' &&
    is_string($_POST['optOutToken'] ?? null) && hash_equals($nonce, $_POST['optOutToken'])) {
    $db->Execute('INSERT INTO ' . TABLE_ADDON_REVIEW_REMINDER_OPTOUT .
        " (customers_id, orders_id, date_time) VALUES ($customerId, 0, NOW())
          ON DUPLICATE KEY UPDATE date_time = NOW()");
    unset($_SESSION['prr_confirm'][$customerId]);
} else {
    $prrConfirmation = $_SESSION['prr_confirm'][$customerId] ??= bin2hex(random_bytes(32));
    $prrAction = zen_href_link('addon_reviews_reminder_optout',
        $hasLink ? 'customer_id=' . $customerId . '&token=' . rawurlencode($proof) : '', 'SSL');
}
