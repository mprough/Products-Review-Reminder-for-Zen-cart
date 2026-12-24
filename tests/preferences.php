<?php
declare(strict_types=1);

// Render the actual account controls even when no purchased products remain.
define('IS_ADMIN_FLAG', false);
define('DB_PREFIX', '');
define('DIR_WS_CATALOG', '/');
define('CHARSET', 'UTF-8');
define('SMALL_IMAGE_WIDTH', 100);
define('SMALL_IMAGE_HEIGHT', 100);
foreach (['CUSTOMERS', 'ORDERS_PRODUCTS', 'ORDERS', 'REVIEWS', 'REVIEWS_DESCRIPTION',
          'PRODUCTS', 'MANUFACTURERS', 'CONFIGURATION'] as $table) {
    define('TABLE_' . $table, $table);
}
function zen_href_link($page, ...$args) { return '/index.php?main_page=' . $page; }
function zen_back_link($flag) { return '/'; }
function zen_db_prepare_input($value) { return $value; }
$messageStack = new class { public function size($key) { return 0; } };
$db = new class {
    public bool $out = false;
    public function Execute($query) {
        return (object)['EOF' => !$this->out || !str_contains($query, TABLE_ADDON_REVIEW_REMINDER_OPTOUT)];
    }
};
$_SESSION = ['customer_id' => 17, 'languages_id' => 1];
$root = dirname(__DIR__) . '/files/zc_plugins/ProductsReviewReminder/v2.0.27';
require $root . '/language_defaults.php';
require $root . '/catalog/includes/extra_datafiles/addon_my_reviews.php';
require $root . '/catalog/includes/functions/products_review_reminder_mail.php';
prrLanguageDefaults('addon_reviews_reminder_optout');
prrLanguageDefaults('addon_my_reviews');
if (prrSigningReady() || get_request_for_review_content(1, 1, '', '', 17) !== false) {
    throw new RuntimeException('Missing key must prevent real mail');
}
define('PRR_OPTOUT_SIGNING_KEY', '');
if (prrSigningReady() || get_request_for_review_content(1, 1, '', '', 0, true, true) !== false) {
    throw new RuntimeException('Blank key or unavailable account must prevent live tests');
}
$templates = $root . '/catalog/includes/templates/template_default/templates/';
$prrInvalidLink = true;
ob_start();
require $templates . 'tpl_addon_reviews_reminder_optout_default.php';
$page = ob_get_clean();
if (!str_contains($page, 'main_page=addon_my_reviews') || str_contains($page, 'name="optOutToken"')) {
    throw new RuntimeException('Rejected link must lead to account preferences without authorizing changes');
}
foreach ([false, true] as $out) {
    $db->out = $out;
    ob_start();
    require $templates . 'tpl_addon_my_reviews_default.php';
    $page = ob_get_clean();
    if (str_contains($page, 'id="cbxOptIn"') !== $out ||
        str_contains($page, 'id="prr-optout" href="/index.php?main_page=addon_reviews_reminder_optout"') === $out) {
        throw new RuntimeException('Incorrect reminder control');
    }
}
echo "Preference checks passed\n";
