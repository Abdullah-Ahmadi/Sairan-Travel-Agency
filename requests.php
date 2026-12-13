<?php
if(!defined('SAIRAN')) exit;
echo '<h2>'.tr('Requests & receipts|درخواست‌ها و رسیدها').'</h2>';
$filter=$_GET['status']??'';
echo '<nav><a href="?p=requests">'.tr('All|همه').'</a>';
foreach($states as $key=>$label) echo '<a href="?p=requests&status='.$key.'">'.tr($label).'</a>';
echo '</nav>';
$sql="SELECT * FROM balances WHERE $scope";
$args=[];
if(is_string($filter) && isset($states[$filter])){$sql.=' AND status=?';$args[]=$filter;}
foreach(query($sql.' ORDER BY id DESC',...$args) as $b){
    $id=$b['id'];
    $cancel=$b['status']==='cancelled';
    $due=$cancel?-$b['paid']:$b['amount']-$b['paid'];
    $label=$cancel?($due?'Refund due|قابل برگشت':'Closed|بسته'):($due?'Unpaid|پرداخت نشده':'Paid|پرداخت شده');
    echo '<article><h3>#'.$id.' · '.esc(titleOf($b)).' · '.tr($states[$b['status']]).'</h3>';
    echo esc($b['client']).' · '.esc($b['travel']).' · <b>'.tr($label).' '.abs($due).' AFN</b>';
    echo '<details><summary>'.tr('Details and receipt|جزئیات و رسید').'</summary><p>'.esc($b['details']).'</p>';
    if(!$customer) echo '<a href="tel:'.preg_replace('/[^0-9+]/','',$b['phone']).'">'.esc($b['phone']).'</a>';
    table(['Created|تاریخ ثبت','Price|قیمت','Net paid|پرداخت خالص','Agent|مسئول'],[[$b['created'],$b['amount'],$b['paid'],
        scalar('SELECT name FROM users WHERE id=?',$b['assignee'])?:'—']]);
    $lines=[];
    foreach(query('SELECT * FROM ledger WHERE booking=? ORDER BY id',$id) as $line)
        $lines[]=[$line['id'],$line['created'],tr($kinds[$line['kind']]),$line['amount'],$line['note']];
    table(['#','Date|تاریخ','Type|نوع','AFN','Note|یادداشت'],$lines);
    if(!$finance && in_array($b['status'],['new','pending'])){
        form('status',$id);
        if($customer) echo '<input type="hidden" name="status" value="cancelled">';
        else selectBox('status','Status|وضعیت',array_map('tr',array_slice($states,1,null,true)));
        finish($customer?'Cancel request|لغو درخواست':'Update|به‌روزرسانی');
    }
    if(!$customer && ($due>0 || ($due<0 && !$staff))){
        form($cancel?'refund':'payment',$id);
        input('amount','AFN','number',abs($due));
        input('note','Reference|مرجع');
        finish($cancel?'Record refund|ثبت برگشت':'Record payment|ثبت پرداخت');
    }
    if(!$finance){
        foreach(query('SELECT m.*,u.name FROM messages m JOIN users u ON m.sender=u.id WHERE booking=? ORDER BY m.id',$id) as $m)
            echo '<p>'.esc($m['created'].' · '.$m['name']).' · '.tr($m['channel']==='call'?'Call|تماس':'Message|پیام').' — '.esc($m['body']).'</p>';
        form('message',$id);
        input('body','Message or call summary|پیام یا خلاصه تماس');
        if(!$customer) echo '<label><input type="checkbox" name="call">'.tr('Call log|ثبت تماس').'</label>';
        finish('Send|ارسال');
    }
    echo '</details></article>';
}
