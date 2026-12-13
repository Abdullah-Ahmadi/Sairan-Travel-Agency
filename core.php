<?php
declare(strict_types=1);
date_default_timezone_set('Asia/Kabul');
ini_set('display_errors','0');
ini_set('log_errors','1');
set_exception_handler(function(Throwable $e){
    error_log('Sairan '.get_class($e).' '.$e->getCode().' '.basename($e->getFile()).' line '.$e->getLine());
    http_response_code(500);
    exit('Service unavailable / سیستم در دسترس نیست');
});
$config = is_file(__DIR__.'/config.local.php') ? require __DIR__.'/config.local.php' : [];
$db = new PDO('mysql:host='.($config['host'] ?? '127.0.0.1').';port='.($config['port'] ?? 3306).';dbname=sairan;charset=utf8mb4',
    $config['user'] ?? 'root',$config['password'] ?? '',[
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES=>false]);
$db->exec("SET time_zone='+04:30'");
function query($sql,...$values){
    global $db;
    $stmt=$db->prepare($sql);
    $stmt->execute($values);
    return $stmt;
}
function row($sql,...$values){ return query($sql,...$values)->fetch(); }
function scalar($sql,...$values){ return query($sql,...$values)->fetchColumn(); }
function check($ok,$message='Invalid or outdated input|معلومات نادرست یا قدیمی است'){
    if(!$ok) throw new DomainException($message);
}
function passwordHash($password){
    check(strlen($password)>=10 && strlen($password)<=72,'Password must be 10–72 bytes|رمز باید بین ۱۰ و ۷۲ بایت باشد');
    return password_hash($password,PASSWORD_DEFAULT);
}
function audit($event,$target=null){
    global $me;
    query('INSERT INTO audit(actor,dept,event,target,source_hash) VALUES(?,?,?,?,?)',
        $me['id']??null,$me['dept']??null,$event,$target,hash('sha256',$_SERVER['REMOTE_ADDR']??'cli'));
}
if(PHP_SAPI==='cli') return;
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
session_name('Sairan');
session_start(['cookie_httponly'=>true,'cookie_secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off',
    'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
if(time()-($_SESSION['last']??time())>1800) $_SESSION=[];
$_SESSION['last']=time();
$_SESSION['token']??=bin2hex(random_bytes(32));
if(isset($_GET['lang'])) $_SESSION['lang']=$_GET['lang']==='en'?'en':'fa';
$lang=$_SESSION['lang']??'fa';
function tr($label){
    global $lang;
    $parts=explode('|',$label);
    return $lang==='fa' ? ($parts[1]??$parts[0]) : $parts[0];
}
function esc($value){return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}
function titleOf($item){return $GLOBALS['lang']==='fa'?$item['fa']:$item['name'];}
function go($page){
    header('Location: index.php?p='.rawurlencode($page),true,303);
    exit;
}
function field($key,$max=150){
    $v=$_POST[$key]??null;
    check(is_string($v) && trim($v)!=='' && strlen($v)<= $max);
    return trim($v);
}
function number($key,$min=1){
    $v=filter_var($_POST[$key]??null,FILTER_VALIDATE_INT);
    check($v!==false && $v>=$min && $v<=1000000000);
    return $v;
}
function dateValue($key){
    $v=field($key,10);
    $date=DateTimeImmutable::createFromFormat('!Y-m-d',$v);
    check($date && $date->format('Y-m-d')===$v && $v>='1000-01-01');
    return $v;
}
function choice($key,$options){
    $v=field($key);
    check(isset($options[$v]));
    return $v;
}
$roles=['admin'=>'Manager|مدیر','employee'=>'Employee|کارمند','customer'=>'Customer|مشتری','accountant'=>'Accountant|حسابدار'];
$types=['ticket'=>'Ticket|تکت','roundtrip'=>'Round trip|رفت و برگشت','group'=>'Group tour|سفر گروهی','visa'=>'Visa|ویزا','car'=>'Car|موتر','cancellation'=>'Cancellation|کنسلی'];
$states=['new'=>'New|جدید','pending'=>'Pending|در انتظار','completed'=>'Completed|تکمیل','cancelled'=>'Cancelled|لغو'];
$kinds=['income'=>'Income|درآمد','expense'=>'Expense|مصرف','salary'=>'Salary|معاش','payment'=>'Payment|پرداخت','refund'=>'Refund|بازپرداخت','settlement'=>'Debt paid|پرداخت بدهی'];
$partners=['hotel'=>'Hotel|هتل','taxi'=>'Taxi|تکسی','staff'=>'Staff|کارمند'];
$post=$_SERVER['REQUEST_METHOD']==='POST';
if($post){
    if(!hash_equals($_SESSION['token'],(string)($_POST['token']??''))){http_response_code(403);exit;}
    $db->beginTransaction();
}
$lock=$post?' FOR UPDATE':'';
$me=row("SELECT * FROM users WHERE id=? AND version=? AND active=1".$lock,$_SESSION['uid']??0,$_SESSION['version']??0);
$role=$me['role']??'guest';
$uid=$me['id']??0;
$dept=$me['dept']??0;
$admin=$role==='admin';
$staff=$role==='employee';
$finance=$role==='accountant';
$customer=$role==='customer';
$scope=match($role){
    'customer'=>'customer='.(int)$uid,
    'employee'=>'dept='.(int)$dept.' AND (assignee IS NULL OR assignee='.(int)$uid.')',
    'admin','accountant'=>'1=1',
    default=>'1=0'
};
$home=$me?$role:'home';
$page=$_GET['p']??$home;
if(!is_string($page)) go($home);
if($post) require __DIR__.'/actions.php';
