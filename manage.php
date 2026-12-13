<?php
if(!defined('SAIRAN')) exit;
if($page==='audit'){
    $languageColumn=$lang==='fa'?'fa':'name';
    table(['Department|بخش','Event|فعالیت','Count|تعداد'],query("SELECT d.$languageColumn,a.event,COUNT(*) FROM audit a LEFT JOIN departments d ON a.dept=d.id GROUP BY d.$languageColumn,a.event"));
    table(['Time|زمان','Username|نام کاربری','Event|فعالیت','ID'],query('SELECT a.created,u.username,a.event,a.target FROM audit a LEFT JOIN users u ON a.actor=u.id ORDER BY a.id DESC'));
    return;
}
$departments=options('SELECT * FROM departments WHERE active=1');
$where=$staff?' WHERE dept='.(int)$dept:'';
$items=query('SELECT * FROM '.$page.'s'.$where.' ORDER BY id DESC')->fetchAll();
array_unshift($items,[]);
foreach($items as $item){
    $id=$item['id']??0;
    if($page==='user' && $id==$uid) continue;
    $active=$item['active']??true;
    echo '<article><details><summary>'.($id?'#'.$id.' '.esc($item['name']):tr('＋ Create|＋ ایجاد'));
    if($id && $page==='user') echo ' · '.tr($roles[$item['role']]);
    if(!$active) echo ' · '.tr('Archived|غیرفعال');
    echo '</summary>';
    if($page==='user' && $id) docLink($id);
    form($page,$id);
    input('name',in_array($page,['department','service'])?'English name|نام انگلیسی':'Name|نام','text',$item['name']??'');
    if(in_array($page,['department','service'])) input('fa','Persian name|نام فارسی','text',$item['fa']??'');
    if($page==='user'){
        input('username','Username|نام کاربری','text',$item['username']??'');
        input('phone','Phone|شماره تماس','tel',$item['phone']??'');
        input('password','Password · required for new accounts and role changes|رمز برای حساب جدید یا تغییر نقش الزامی است','password','',!$id);
        selectBox('role','Role|نقش',array_map('tr',$roles),$item['role']??'customer');
    }
    if(!$staff && in_array($page,['service','user'])) selectBox('dept','Service or employee department|بخش خدمت یا کارمند',$departments,$item['dept']??null);
    if($page==='service'){
        selectBox('kind','Type|نوع',array_map('tr',$types),$item['kind']??null);
        input('price','AFN','number',$item['price']??0);
        input('capacity','Capacity|ظرفیت','number',$item['capacity']??1);
    }
    if($page==='contract'){
        selectBox('kind','Type|نوع',array_map('tr',$partners),$item['kind']??null);
        input('expires','Expires|انقضا','date',$item['expires']??'');
        echo '<label>'.tr('Terms|شرایط').'<textarea required name="terms">'.esc($item['terms']??'').'</textarea></label>';
    }
    echo '<label><input name="active" type="checkbox" '.($active?'checked':'').'>'.tr('Active · clear to archive|فعال · برای حذف غیرفعال کنید').'</label>';
    finish();
    echo '</details></article>';
}
