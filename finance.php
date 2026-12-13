<?php
if(!defined('SAIRAN')) exit;
if($page==='debts'){
    form('debt');
    input('name','Partner|شرکت همکار');
    input('amount','AFN','number');
    input('due','Due date|سررسید','date');
    finish('Record debt|ثبت بدهی');
    foreach(query('SELECT * FROM debts ORDER BY settled,due') as $d){
        echo '<article>'.esc($d['name'].' · '.$d['amount'].' AFN · '.$d['due']);
        if($d['settled']) echo ' · '.tr('Paid|پرداخت شده');
        else {form('settlement',$d['id']);finish('Record full settlement|تصفیه کامل');}
        echo '</article>';
    }
    return;
}
echo '<h2>'.tr('Cash flow · AFN|جریان نقدی · افغانی').'</h2>';
foreach(['%Y-%m-%d'=>'Daily|روزانه','%Y-%m'=>'Monthly|ماهانه','%Y'=>'Annual|سالانه'] as $fmt=>$label){
    echo '<details><summary>'.tr($label).'</summary>';
    table(['Period|دوره','In|ورودی','Out|خروجی','Net|خالص'],query("SELECT DATE_FORMAT(created,'$fmt') period_key,
        SUM(IF(kind IN ('income','payment'),amount,0)) incoming,
        SUM(IF(kind IN ('income','payment'),0,amount)) outgoing,
        SUM(IF(kind IN ('income','payment'),CAST(amount AS SIGNED),-CAST(amount AS SIGNED))) net
        FROM ledger GROUP BY period_key ORDER BY period_key DESC"));
    echo '</details>';
}
form('entry');
selectBox('kind','Type|نوع',array_map('tr',array_slice($kinds,0,3,true)));
input('amount','AFN','number');
input('note','Reference|مرجع');
selectBox('staff','Salary only · employee|فقط معاش · کارمند',[0=>'—']+options("SELECT id,CONCAT(name,' · ',username) name FROM users WHERE role IN ('employee','accountant')"));
input('paid_until','Salary through|معاش تا','date','',false);
finish();
table(['Employee|کارمند','Username|نام کاربری','Salary paid through|معاش تا'],query("SELECT u.name,u.username,MAX(l.paid_until) FROM users u LEFT JOIN ledger l ON u.id=l.staff WHERE u.role IN ('employee','accountant') GROUP BY u.id,u.name,u.username"));
echo '<h2>'.tr('Transactions|تراکنش‌ها').'</h2>';
$history=[];
foreach(query('SELECT l.*,u.username FROM ledger l JOIN users u ON u.id=l.actor ORDER BY l.id DESC') as $l)
    $history[]=[$l['id'],$l['created'],tr($kinds[$l['kind']]),$l['amount'],$l['booking'],$l['staff'],$l['paid_until'],$l['username'],$l['note']];
table(['#','Date|تاریخ','Type|نوع','AFN','Request|درخواست','Staff ID|کد کارمند','Until|تا','By|مسئول','Note|یادداشت'],$history);
