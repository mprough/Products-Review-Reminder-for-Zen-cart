<?php
/** Run once every five minutes from cron using PHP CLI. Never invoke through HTTP. */
if (PHP_SAPI !== 'cli' && !defined('PRR_AUTHORIZED_WORKER')) {
    http_response_code(404);
    exit;
}
if (!defined('IS_ADMIN_FLAG')) {
    $shopRoot = dirname(__DIR__, 4);
    chdir($shopRoot);
    $_SERVER['HTTP_HOST'] = parse_url(getenv('PRR_STORE_URL') ?: 'https://localhost', PHP_URL_HOST);
    $_SERVER['SERVER_NAME'] = $_SERVER['HTTP_HOST'];
    $_SERVER['SERVER_PORT'] = '443';
    $_SERVER['HTTPS'] = 'on';
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
    $_SERVER['REQUEST_URI'] = '/index.php';
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    $_SERVER['PHP_SELF'] = '/index.php';
    require $shopRoot . '/includes/application_top.php';
}
require_once __DIR__ . '/includes/functions/products_review_reminder_mail.php';
require_once __DIR__ . '/includes/functions/products_review_reminder_queue.php';
if (!function_exists('products_review_reminder_decode_text')) {
    function products_review_reminder_decode_text(string $text): string
    {
        for ($i = 0; $i < 5; $i++) {
            $value = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, CHARSET);
            if ($value === $text) break;
            $text = $value;
        }
        return $text;
    }
}
if (!prr_worker_enabled()) exit;
$lock = $db->Execute("SELECT GET_LOCK('" . prr_worker_lock() . "', 0) AS acquired");
if ((int)$lock->fields['acquired'] !== 1) exit;
try {
    $db->Execute('INSERT IGNORE INTO ' . DB_PREFIX . "addon_review_reminder_job (job_id, run_id, state, status_id, cooloff_days, window_days, batch_limit, product_limit, interval_minutes, started_at, last_heartbeat_at) VALUES (1, 0, 'idle', 3, 14, 30, 10, 0, 5, NOW(), NOW())");
    $db->Execute('UPDATE ' . DB_PREFIX . 'addon_review_reminder_job SET last_heartbeat_at = NOW() WHERE job_id = 1');
    $job = prr_queue_job();
    if (!$job || $job['state'] !== 'running' || (int)$job['seconds_until_due'] > 0) exit;
    if (!prrSigningReady()) {
        $db->Execute('UPDATE ' . DB_PREFIX . "addon_review_reminder_job SET state = 'paused', next_run_at = NULL, last_error = 'Restore the reminder signing key before sending' WHERE job_id = 1 AND state = 'running' AND run_id = " . (int)$job['run_id']);
        exit;
    }
    $runId = (int)$job['run_id'];
    $batchClock = $db->Execute('SELECT NOW() AS started_at');
    $batchStarted = $batchClock->fields['started_at'];
    $stuck = $db->Execute('SELECT orders_id FROM ' . DB_PREFIX . "addon_review_reminder_queue WHERE run_id = $runId AND state = 'processing' LIMIT 1");
    if (!$stuck->EOF) {
        $db->Execute('UPDATE ' . DB_PREFIX . "addon_review_reminder_job SET state = 'paused', next_run_at = NULL, last_error = 'Interrupted send requires review' WHERE job_id = 1");
        exit;
    }
    $batch = $db->Execute('SELECT orders_id FROM ' . DB_PREFIX . "addon_review_reminder_queue WHERE run_id = $runId AND state = 'pending' ORDER BY orders_id DESC LIMIT " . max(1, min(100, (int)$job['batch_limit'])));
    $ids = [];
    while (!$batch->EOF) { $ids[] = (int)$batch->fields['orders_id']; $batch->MoveNext(); }
    if (!$ids) {
        $db->Execute('UPDATE ' . DB_PREFIX . "addon_review_reminder_job SET state = 'complete', next_run_at = NULL WHERE job_id = 1");
        exit;
    }
    $config = $db->Execute('SELECT configuration_key, configuration_value FROM ' . TABLE_CONFIGURATION . " WHERE configuration_key IN ('STORE_NAME', 'STORE_NAME_ADDRESS', 'EMAIL_FROM')");
    $settings = [];
    while (!$config->EOF) { $settings[$config->fields['configuration_key']] = $config->fields['configuration_value']; $config->MoveNext(); }
    $store_name = products_review_reminder_decode_text($settings['STORE_NAME'] ?? STORE_NAME);
    $store_address = $settings['STORE_NAME_ADDRESS'] ?? '';
    $store_email = $settings['EMAIL_FROM'] ?? '';
    foreach ($ids as $oid) {
        $latest = prr_queue_job();
        if (!prr_worker_enabled() || !$latest || $latest['state'] !== 'running' || (int)$latest['run_id'] !== $runId) break;
        $status = (int)$job['status_id'];
        $start = date('Y-m-d', strtotime('-' . ((int)$job['cooloff_days'] + (int)$job['window_days']) . ' days'));
        $end = date('Y-m-d', strtotime('-' . (int)$job['cooloff_days'] . ' days')) . ' 23:59:59';
        $record = $db->Execute('SELECT o.customers_id, o.customers_name, o.customers_company, o.customers_email_address FROM ' . TABLE_ORDERS . ' o JOIN (SELECT orders_id, MAX(date_added) AS date_added FROM ' . TABLE_ORDERS_STATUS_HISTORY . ' WHERE orders_status_id = ' . $status . " GROUP BY orders_id) h ON h.orders_id = o.orders_id WHERE o.orders_id = $oid AND o.orders_status = $status AND h.date_added > '" . $start . "' AND h.date_added < '" . $end . "' AND o.orders_id NOT IN (SELECT orders_id FROM " . DB_PREFIX . 'addon_review_reminder_log) AND o.customers_id NOT IN (SELECT customers_id FROM ' . DB_PREFIX . 'addon_review_reminder_optout) LIMIT 1');
        if ($record->EOF || !prr_accepts_mail((int)$record->fields['customers_id']) || !get_products_pending_review($oid)) {
            $db->Execute('UPDATE ' . DB_PREFIX . "addon_review_reminder_queue SET state = 'skipped' WHERE run_id = $runId AND orders_id = $oid");
            continue;
        }
        $customer = $record->fields;
        $name = trim((string)$customer['customers_name']) ?: (string)$customer['customers_company'];
        $email = (string)$customer['customers_email_address'];
        $message = get_request_for_review_content($oid, (int)$job['product_limit'], $email, $name, (int)$customer['customers_id']);
        if (!$message) {
            $db->Execute('UPDATE ' . DB_PREFIX . "addon_review_reminder_queue SET state = 'skipped' WHERE run_id = $runId AND orders_id = $oid");
            continue;
        }
        $db->Execute('UPDATE ' . DB_PREFIX . "addon_review_reminder_queue SET state = 'processing' WHERE run_id = $runId AND orders_id = $oid");
        $tokens = ['{customer_name}' => $name, '{store_name}' => $store_name, '{order_number}' => (string)$oid];
        $subject = trim((string)preg_replace('/[\r\n]+/', ' ', strtr(products_review_reminder_decode_text(defined('REVIEWS_REMINDER_EMAIL_SUBJECT') ? REVIEWS_REMINDER_EMAIL_SUBJECT : '{customer_name}, how did your recent order from {store_name} work out?'), $tokens)));
        $block = ['EMAIL_TEMPLATE_FILENAME' => prr_mail_template(), 'EMAIL_MESSAGE_HTML' => $message['html'], 'EMAIL_TO_ADDRESS' => $email];
        $result = zen_mail($name, $email, $subject, $message['text'], STORE_OWNER, STORE_OWNER_EMAIL_ADDRESS, $block, 'addon_review_reminder');
        if (!review_reminder_mail_succeeded($result)) {
            $db->Execute('UPDATE ' . DB_PREFIX . "addon_review_reminder_queue SET state = 'failed' WHERE run_id = $runId AND orders_id = $oid");
            $db->Execute('UPDATE ' . DB_PREFIX . "addon_review_reminder_job SET state = 'paused', next_run_at = NULL, last_error = 'Email send failed for order $oid; check Zen Cart email logs' WHERE job_id = 1 AND state = 'running' AND run_id = $runId");
            break;
        }
        $db->Execute('INSERT IGNORE INTO ' . DB_PREFIX . "addon_review_reminder_log (orders_id, date_time, sent_by) VALUES ($oid, NOW(), 'queue')");
        $db->Execute('UPDATE ' . DB_PREFIX . "addon_review_reminder_queue SET state = 'sent' WHERE run_id = $runId AND orders_id = $oid");
    }
    $latest = prr_queue_job();
    if ($latest && (int)$latest['run_id'] === $runId && $latest['state'] === 'running') {
        $pending = $db->Execute('SELECT orders_id FROM ' . DB_PREFIX . "addon_review_reminder_queue WHERE run_id = $runId AND state = 'pending' LIMIT 1");
        $db->Execute('UPDATE ' . DB_PREFIX . 'addon_review_reminder_job SET state = ' . ($pending->EOF ? "'complete', next_run_at = NULL" : "'running', next_run_at = DATE_ADD('" . zen_db_input($batchStarted) . "', INTERVAL 5 MINUTE)") . " WHERE job_id = 1 AND run_id = $runId AND state = 'running'");
    }
} finally {
    $db->Execute("SELECT RELEASE_LOCK('" . prr_worker_lock() . "')");
}
