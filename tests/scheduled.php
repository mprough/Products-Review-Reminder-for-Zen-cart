<?php
// Isolate the actual worker from the storefront, mail transport and database.
define('IS_ADMIN_FLAG',false);
define('CHARSET','UTF-8');
define('DB_DATABASE','fixture');
define('TABLE_PLUGIN_CONTROL','test_plugin_control');
define('DB_PREFIX','test_');
foreach (['TABLE_CONFIGURATION','STORE_NAME','HTTP_SERVER','DIR_WS_CATALOG','DIR_WS_IMAGES','DIR_WS_TEMPLATES','TABLE_ORDERS','TABLE_ORDERS_STATUS_HISTORY','STORE_OWNER','STORE_OWNER_EMAIL_ADDRESS'] as $key) define($key,$key);
$template_dir='test';
function zen_db_input($s){return $s;}
function zen_mail($name,$email,$subject,...$args) {
    if ($email !== 'fixture@example.invalid' || !str_contains($subject,'Test Buyer')) throw new Exception('Recipient or subject');
    $GLOBALS['sent']++;
    return true;
}
$sent=0;
$db=new class {
    public array $sql=[];
    public function Execute($sql) {
        $this->sql[]=$sql;
        $row=match(true) {
            str_contains($sql,'FROM test_plugin_control')=>['status'=>1,'version'=>'v2.0.27'],
            str_contains($sql,'GET_LOCK')=>['acquired'=>1],
            str_contains($sql,'TIMESTAMPDIFF')=>['run_id'=>7,'state'=>'running','status_id'=>3,'seconds_until_due'=>0,'batch_limit'=>10,'cooloff_days'=>14,'window_days'=>30,'product_limit'=>0],
            str_contains($sql,'NOW() AS started_at')=>['started_at'=>'2026-12-21 06:00:00'],
            str_contains($sql,'ORDER BY orders_id DESC LIMIT 10')=>['orders_id'=>123],
            str_contains($sql,'SELECT o.customers_id')=>['customers_name'=>'Test Buyer','customers_id'=>44,'customers_email_address'=>'fixture@example.invalid'],
            default=>[]
        };
        $r=new class {public array $fields; public bool $EOF; public function MoveNext(){$this->EOF=true;}};
        $r->fields=$row; $r->EOF=!$row;return $r;
    }
};
$src=dirname(__DIR__).'/files/zc_plugins/ProductsReviewReminder/v2.0.27/catalog';
$dir=sys_get_temp_dir().'/prr-'.bin2hex(random_bytes(6)).'/v2.0.27/catalog';
mkdir($dir.'/includes/functions',0700,true);
copy($src.'/reminder_worker.php',$dir.'/reminder_worker.php');
copy($src.'/includes/functions/products_review_reminder_queue.php',$dir.'/includes/functions/products_review_reminder_queue.php');
file_put_contents($dir.'/includes/functions/products_review_reminder_mail.php', <<<'STUB'
<?php
function prrSigningReady(){return true;}
function prr_accepts_mail($id){return $id===44;}
function prr_mail_template(){return "fixture";}
function get_products_pending_review($id){return $id===123;}
function get_request_for_review_content(...$args){return ['html'=>'test','text'=>'test'];}
function review_reminder_mail_succeeded($result){return $result===true;}
STUB);
require $dir.'/reminder_worker.php';
$sqlText=implode("\n",$db->sql);
if ($sent!==1 || !str_contains($sqlText,"state = 'sent'") || !str_contains($sqlText,"state = 'complete'") || !str_contains($sqlText,"VALUES (123, NOW(), 'queue')")) throw new Exception('Worker did not finish');
echo "Scheduled fixture passed\n";
