<?php
define('SAIRAN',true);
require __DIR__.'/core.php';
if($page==='document'){
    $owner=(int)($_GET['id']??0);
    if(!$admin && (!$me || $owner!=$uid)){http_response_code(403);exit;}
    $doc=row('SELECT * FROM documents WHERE owner_id=?',$owner);
    if(!$doc){http_response_code(404);exit;}
    audit('download',$owner);
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="identity.'.explode('/',$doc['mime'])[1].'"');
    exit($doc['contents']);
}
function form($action,$id=0){
    echo '<form method="post" enctype="multipart/form-data"><input type="hidden" name="token" value="'.$_SESSION['token'].'">
    <input type="hidden" name="action" value="'.$action.'"><input type="hidden" name="id" value="'.(int)$id.'">';
}
function input($key,$label,$type='text',$value='',$required=true){
    echo '<label>'.tr($label).'<input name="'.$key.'" type="'.$type.'" value="'.esc($value).'"'.($required?' required':'').
        ($type==='number'?' min="0"':'').'></label>';
}
function selectBox($key,$label,$options,$value=null){
    echo '<label>'.tr($label).'<select name="'.$key.'">';
    foreach($options as $k=>$v) echo '<option value="'.esc($k).'"'.($k==$value?' selected':'').'>'.esc($v).'</option>';
    echo '</select></label>';
}
function options($sql){
    $out=[];
    foreach(query($sql) as $r) $out[$r['id']]=isset($r['fa'])?titleOf($r):$r['name'];
    return $out;
}
function finish($label='Save|ذخیره'){echo '<button>'.tr($label).'</button></form>';}
function table($labels,$rows){
    echo '<div class="scroll"><table><thead><tr>';
    foreach($labels as $l) echo '<th>'.tr($l).'</th>';
    echo '</tr></thead><tbody>';
    foreach($rows as $r){
        echo '<tr>';
        foreach($r as $v) echo '<td>'.esc($v).'</td>';
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}
function docLink($id){
    if(scalar('SELECT owner_id FROM documents WHERE owner_id=?',$id))
        echo '<a href="?p=document&id='.$id.'">'.tr('Identity document|سند هویت').'</a>';
}
$nav=[$home=>$me?$roles[$role]:'Home|خانه','catalog'=>'Services|خدمات','about'=>'About|درباره ما'];
if(!$me) $nav+=['login'=>'Sign in|ورود','signup'=>'Register|ثبت نام','forgot'=>'Password help|بازیابی رمز'];
else {
    $nav+=['requests'=>'Requests & receipts|درخواست‌ها و رسیدها','profile'=>'Profile|حساب من'];
    if($admin || $staff) $nav+=['service'=>'Manage services|مدیریت خدمات'];
    if($admin) $nav+=['user'=>'People|کاربران','department'=>'Departments|بخش‌ها','contract'=>'Contracts|قراردادها','audit'=>'Activity|فعالیت‌ها'];
    if($admin || $finance) $nav+=['ledger'=>'Accounts|حساب‌ها','debts'=>'Debts|بدهکاری‌ها'];
}
if(!isset($nav[$page])){http_response_code(403);exit(tr('Access denied|دسترسی مجاز نیست'));}
?>
<!doctype html>
<html lang="<?=$lang?>" dir="<?=$lang==='fa'?'rtl':'ltr'?>">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=tr($nav[$page])?> · Sairan</title><link rel="stylesheet" href="portal.css"></head>
<body><header><a class="brand" href="index.php"><img src="img/logo.jpg" alt=""> <?=tr('Sairan|سیران')?></a>
<a href="?p=<?=$page?>&lang=<?=$lang==='en'?'fa':'en'?>"><?=$lang==='en'?'فارسی':'English'?></a>
<?php if($me){echo '<strong>'.esc($me['name']).'</strong>';form('logout');finish('Sign out|خروج');} ?></header>
<nav><?php foreach($nav as $key=>$label): ?><a class="<?=$page===$key?'current':''?>" href="?p=<?=$key?>"><?=tr($label)?></a><?php endforeach ?></nav>
<main>
<?php if(getenv('SAIRAN_PREVIEW')): ?>
<aside><?=tr('Temporary demo · Use fictional details only. Data resets after sleep or redeployment.|نسخه آزمایشی · فقط از معلومات فرضی استفاده کنید. اطلاعات پس از توقف یا نشر مجدد پاک می‌شود.')?></aside>
<?php endif ?>
<?php
if(isset($_SESSION['flash'])){
    echo '<aside role="status">'.tr($_SESSION['flash']).'</aside>';
    unset($_SESSION['flash']);
}
if($page==='home' || $page==='about'){
    echo '<section class="hero"><h1>'.tr('Explore Afghanistan and beyond|افغانستان و جهان را کشف کنید').'</h1><p>'.
        tr('Sairan Travel Agency · Flights, group tours, visas and transfers|آژانس مسافرتی سیران · پرواز، سفر گروهی، ویزا و ترانسپورت').'</p>
        <a class="button" href="?p=catalog">'.tr('Explore services|مشاهده خدمات').'</a></section>';
} else echo '<h1>'.tr($nav[$page]).'</h1>';
if($page==='forgot') echo '<p>'.tr('Contact your agency manager to verify your identity and reset your password. Change it under Profile after signing in.|برای تأیید هویت و تغییر رمز با مدیر آژانس تماس بگیرید. پس از ورود رمز را در حساب خود تغییر دهید.').'</p>';
if($page==='login' || $page==='signup'){
    form($page);
    input('username','Username|نام کاربری');
    if($page==='signup'){
        input('name','Full name|نام کامل');
        input('phone','Phone|شماره تماس','tel');
        if(!getenv('SAIRAN_PREVIEW')) input('document','ID or passport · PDF, JPG, PNG ≤ 2 MB|تذکره یا پاسپورت تا ۲ مگابایت','file');
    }
    input('password','Password · 10–72 bytes|رمز عبور · ۱۰ تا ۷۲ بایت','password');
    finish($nav[$page]);
}
if($page==='profile'){
    table(['Name|نام','Username|نام کاربری','Phone|تماس','Role|نقش','Department|بخش'],[[$me['name'],$me['username'],$me['phone'],tr($roles[$role]),$dept?titleOf(row('SELECT * FROM departments WHERE id=?',$dept)):'—']]);
    docLink($uid);
    form('password');
    input('current','Current password|رمز فعلی','password');
    input('password','New password|رمز جدید','password');
    finish('Change password|تغییر رمز');
}
if($page===$home && $me){
    $metrics=[];
    if($admin){
        $tickets=query("SELECT s.capacity,(SELECT COUNT(*) FROM bookings b WHERE b.service=s.id AND b.status='completed') sold,
        (SELECT COUNT(*) FROM bookings b WHERE b.service=s.id AND b.status<>'cancelled') reserved,s.active FROM services s WHERE kind IN ('ticket','roundtrip')");
        $sold=$left=0;
        foreach($tickets as $r){$sold+=$r['sold'];if($r['active']) $left+=$r['capacity']-$r['reserved'];}
        $metrics=['Sold tickets|تکت فروخته شده'=>$sold,'Available tickets|تکت باقی‌مانده'=>$left,
        'Active customers|مشتریان فعال'=>scalar("SELECT COUNT(*) FROM users WHERE role='customer' AND active=1"),
        'Last month income · AFN|درآمد ماه گذشته · افغانی'=>scalar("SELECT COALESCE(SUM(amount),0) FROM ledger WHERE kind IN ('payment','income') AND DATE_FORMAT(created,'%Y-%m')=DATE_FORMAT(CURRENT_DATE - INTERVAL 1 MONTH,'%Y-%m')")];
    }
    foreach($states as $k=>$label) $metrics[$label]=scalar("SELECT COUNT(*) FROM balances WHERE $scope AND status=?",$k);
    echo '<div class="grid">';
    foreach($metrics as $label=>$n) echo '<article>'.tr($label).'<h2>'.number_format($n).'</h2></article>';
    echo '</div>';
}
if(in_array($page,['home','catalog','customer'])){
    echo '<div class="grid">';
    $filter=$staff?' AND s.dept='.(int)$dept:'';
    foreach(query("SELECT s.*,capacity-(SELECT COUNT(*) FROM bookings WHERE service=s.id AND status<>'cancelled') available FROM services s WHERE active=1 $filter") as $s){
        echo '<article><small>'.tr($types[$s['kind']]).'</small><h2>'.esc(titleOf($s)).'</h2><b>'.number_format($s['price']).' AFN</b> · '.$s['available'].' '.tr('left|باقی').'<p>';
        if(!$me) echo '<a href="?p=login">'.tr('Sign in to book|ورود برای رزرو').'</a>';
        elseif(!$finance && $s['available']>0){
            echo '<details><summary>'.tr('Request service|ثبت درخواست').'</summary>';
            form('book');
            echo '<input type="hidden" name="service" value="'.$s['id'].'">';
            if(!$customer) selectBox('customer','Customer|مشتری',options("SELECT id,CONCAT(name,' · ',username) name FROM users WHERE active=1 AND role='customer'"));
            input('travel','Date|تاریخ','date',date('Y-m-d'));
            input('details','Destination and details|مقصد و جزئیات');
            finish('Book|رزرو');
            echo '</details>';
        }
        echo '</article>';
    }
    echo '</div>';
}
if(in_array($page,['requests','employee','accountant','admin'])) require __DIR__.'/requests.php';
if(in_array($page,['department','contract','service','user','audit'])) require __DIR__.'/manage.php';
if(in_array($page,['ledger','debts','accountant'])) require __DIR__.'/finance.php';
?>
</main></body></html>
