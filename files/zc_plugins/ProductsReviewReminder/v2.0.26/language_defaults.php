<?php
declare(strict_types=1);
if (!defined('IS_ADMIN_FLAG')) {
    exit;
}

// Use the plugin's own English dictionary only for text missing after language loading.
function prrLanguageDefaults(string $page): void
{
    $area = IS_ADMIN_FLAG ? 'admin' : 'catalog';
    $labels = require __DIR__ . "/$area/includes/languages/english/defaults/lang.$page.php";
    foreach ($labels as $key => $label) {
        if (!defined($key)) {
            define($key, $label);
        }
    }
}
