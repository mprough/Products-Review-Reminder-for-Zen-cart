<?php
declare(strict_types=1);

if (!defined('IS_ADMIN_FLAG')) {
    exit;
}

function prrOptOutToken(int $customerId): string
{
    if ($customerId < 1 || !defined('PRR_OPTOUT_SIGNING_KEY') ||
        !preg_match('/^[a-f0-9]{64}$/D', PRR_OPTOUT_SIGNING_KEY)) {
        throw new RuntimeException('Review reminder signing key or customer unavailable.');
    }
    return 'v2_' . hash_hmac('sha256', 'review-reminder:optout:' . $customerId, hex2bin(PRR_OPTOUT_SIGNING_KEY));
}
