<?php
declare(strict_types=1);

// Zen Cart may load plugin English after a store translation. In that case
// the page supplies just the missing keys after all translations are loaded.
return ($_SESSION['language'] ?? 'english') === 'english'
    ? require __DIR__ . '/defaults/lang.addon_reviews_reminder_optout.php'
    : [];
