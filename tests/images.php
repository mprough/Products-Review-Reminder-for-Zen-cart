<?php
define('IS_ADMIN_FLAG', $argv[1] === 'admin');
define('DIR_WS_CATALOG', $argv[2]);
define('DIR_FS_CATALOG', '/var/store/');
define('DIR_FS_CATALOG_IMAGES', '/var/store/images/');
define('DIR_WS_IMAGES', 'images/');
define('HTTP_CATALOG_SERVER', 'http://store.example');
define('HTTPS_CATALOG_SERVER', 'https://store.example/');
define('HTTPS_SERVER', 'https://store.example');
require dirname(__DIR__) . '/files/zc_plugins/ProductsReviewReminder/v2.0.25/catalog/includes/functions/products_review_reminder_mail.php';
$want = 'https://store.example' . $argv[2] . 'images/hardware/Mouse%20%26%20Pad%231.jpg';
if (prr_product_image_url('/hardware/Mouse & Pad#1.jpg') !== $want || prr_product_image_url('') !== '') {
    throw new Exception('Wrong image path');
}
