<?php
declare(strict_types=1);

define('IS_ADMIN_FLAG', false);
define('PRR_OPTOUT_SIGNING_KEY', bin2hex(random_bytes(32)));
require dirname(__DIR__) . '/files/zc_plugins/ProductsReviewReminder/v2.0.27/catalog/includes/functions/prr_optout.php';

$token = prrOptOutToken(17);
if (!preg_match('/^v2_[a-f0-9]{64}$/D', $token) || $token !== prrOptOutToken(17) || $token === prrOptOutToken(18)) {
    throw new RuntimeException('Unexpected opt-out token format or account binding');
}
try {
    prrOptOutToken(0);
} catch (RuntimeException $expected) {
    exit(0);
}
throw new RuntimeException('Invalid customer accepted');
