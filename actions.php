<?php
if(!defined('SAIRAN')) exit;
try {
    $action=field('action');
    $id=number('id',0);
    $next=$page;
    switch($action){
        case 'login':
            check(!$me);
            $ip=hash('sha256',$_SERVER['REMOTE_ADDR']??'');
            check(scalar("SELECT COUNT(*) FROM audit WHERE source_hash=? AND event='failed_login' AND created>NOW()-INTERVAL 10 MINUTE",$ip)<10,
                'Try again in ten minutes|ده دقیقه بعد تلاش کنید');
            $user=row('SELECT * FROM users WHERE username=? AND active=1',field('username',60));
            if(!$user || !password_verify($_POST['password']??'',$user['password_hash'])){
                audit('failed_login');
                $db->commit();
                throw new DomainException('Incorrect login|نام کاربری یا رمز اشتباه است');
            }
            $me=$user;
            session_regenerate_id(true);
            $_SESSION=['lang'=>$lang,'uid'=>$user['id'],'version'=>$user['version']];
            $next=$user['role'];
            $id=$user['id'];
            break;
        case 'logout':
            $_SESSION=[];
            session_regenerate_id(true);
            $next='home';
            break;
        case 'password':
            check($me && password_verify($_POST['current']??'',$me['password_hash']));
            query('UPDATE users SET password_hash=?,version=version+1 WHERE id=?',passwordHash($_POST['password']),$uid);
            $_SESSION=[];
            $next='login';
            $id=$uid;
            break;
        case 'signup':
        case 'user':
            $signup=$action==='signup';
            check($signup ? !$me && !$id : $admin && $id!=$uid);
            $newRole=$signup?'customer':choice('role',$roles);
            $department=$newRole==='employee'?number('dept'):null;
            if($department) check(row('SELECT id FROM departments WHERE id=? AND active=1 FOR UPDATE',$department));
            $args=[field('username',60),field('name'),field('phone',40),$newRole,$department];
            $pass=$_POST['password']??'';
            if($id){
                $old=row('SELECT * FROM users WHERE id=? FOR UPDATE',$id);
                check($old && ($old['role']===$newRole || $pass!==''));
                query('UPDATE users SET username=?,name=?,phone=?,role=?,dept=?,active=?,password_hash=?,version=version+1 WHERE id=?',
                    ...array_merge($args,[isset($_POST['active'])?1:0,$pass===''?$old['password_hash']:passwordHash($pass),$id]));
                if($department!=$old['dept'] || !isset($_POST['active']))
                    query("UPDATE bookings SET assignee=NULL WHERE assignee=? AND status IN ('new','pending')",$id);
            } else {
                query('INSERT INTO users(username,name,phone,role,dept,password_hash) VALUES(?,?,?,?,?,?)',...array_merge($args,[passwordHash($pass)]));
                $id=(int)$db->lastInsertId();
            }
            if($signup && getenv('SAIRAN_PREVIEW')){
                $next='login';
            } elseif($signup){
                $file=$_FILES['document']??[];
                check(($file['error']??1)===0 && $file['size']<=2097152 && is_uploaded_file($file['tmp_name']));
                $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
                check(in_array($mime,['image/jpeg','image/png','application/pdf'],true));
                query('INSERT INTO documents VALUES(?,?,?)',$id,$mime,file_get_contents($file['tmp_name']));
                $next='login';
            }
            break;
        case 'department':
        case 'contract':
        case 'service':
            check($admin || ($staff && $action==='service'));
            $table=$action.'s';
            $old=$id?row("SELECT * FROM $table WHERE id=? FOR UPDATE",$id):null;
            check(!$id || $old);
            $values=['name'=>field('name'),'active'=>isset($_POST['active'])?1:0];
            if($action==='contract'){
                $values+=['kind'=>choice('kind',$partners),'terms'=>field('terms',4000),'expires'=>dateValue('expires')];
            } else {
                $values['fa']=field('fa');
            }
            if($action==='department' && $id && !$values['active']){
                check(!scalar('SELECT COUNT(*) FROM users WHERE dept=? AND active=1',$id) &&
                    !scalar('SELECT COUNT(*) FROM services WHERE dept=? AND active=1',$id),
                    'Move active staff and services first|نخست کارمندان و خدمات فعال را انتقال دهید');
            }
            if($action==='service'){
                $d=$staff?$dept:number('dept');
                check(!$staff || !$old || $old['dept']==$dept);
                check(row('SELECT id FROM departments WHERE id=? AND active=1 FOR UPDATE',$d));
                $values+=['dept'=>$d,'kind'=>choice('kind',$types),'price'=>number('price',0),'capacity'=>number('capacity',0)];
                if($id){
                    $count=scalar("SELECT COUNT(*) FROM bookings WHERE service=? AND status<>'cancelled'",$id);
                    check($values['capacity']>=$count);
                    if(scalar('SELECT COUNT(*) FROM bookings WHERE service=?',$id))
                        check($old['dept']==$d && $old['kind']===$values['kind'],'Booked service type and department are fixed|نوع و بخش خدمت رزرو شده ثابت است');
                }
            }
            $set=implode('=?, ',array_keys($values)).'=?';
            if($id) query("UPDATE $table SET $set WHERE id=?",...array_merge(array_values($values),[$id]));
            else {
                query("INSERT INTO $table SET $set",...array_values($values));
                $id=(int)$db->lastInsertId();
            }
            break;
        case 'book':
            check($customer || $staff || $admin);
            $client=$customer?$uid:number('customer');
            check(row("SELECT id FROM users WHERE id=? AND role='customer' AND active=1",$client));
            $service=row('SELECT * FROM services WHERE active=1 AND id=? FOR UPDATE',number('service'));
            check($service && (!$staff || $service['dept']==$dept));
            check(scalar("SELECT COUNT(*) FROM bookings WHERE service=? AND status<>'cancelled'",$service['id'])<$service['capacity'],
                'Fully booked|ظرفیت تکمیل است');
            $date=dateValue('travel');
            check($date>=date('Y-m-d'));
            $agent=$staff?$uid:scalar("SELECT u.id FROM users u WHERE u.active=1 AND u.role='employee' AND u.dept=?
                ORDER BY (SELECT COUNT(*) FROM bookings b WHERE b.assignee=u.id AND b.status IN ('new','pending')),u.id LIMIT 1",$service['dept']);
            query('INSERT INTO bookings(customer,service,assignee,travel,details,amount) VALUES(?,?,?,?,?,?)',
                $client,$service['id'],$agent?:null,$date,field('details',2000),$service['price']);
            $id=(int)$db->lastInsertId();
            $next='requests';
            break;
        case 'status':
        case 'message':
        case 'payment':
        case 'refund':
            check($me && row('SELECT id FROM bookings WHERE id=? FOR UPDATE',$id));
            $b=row("SELECT * FROM balances WHERE id=? AND $scope",$id);
            check($b);
            if($action==='status'){
                $status=choice('status',$states);
                check(($admin || $staff || ($customer && $status==='cancelled')) && in_array($b['status'],['new','pending']));
                check(in_array($status,['pending','cancelled','completed']));
                query('UPDATE bookings SET status=?,assignee=COALESCE(assignee,?) WHERE id=?',$status,$staff?$uid:null,$id);
            } elseif($action==='message'){
                check(!$finance);
                $channel=(!$customer && isset($_POST['call']))?'call':'message';
                query('INSERT INTO messages(booking,sender,channel,body) VALUES(?,?,?,?)',$id,$uid,$channel,field('body',2000));
            } else {
                $amount=number('amount');
                if($action==='refund') check(($finance || $admin) && $b['status']==='cancelled' && $amount<=$b['paid']);
                else check(!$customer && $b['status']!=='cancelled' && $amount<=$b['amount']-$b['paid']);
                query('INSERT INTO ledger(kind,amount,booking,actor,note) VALUES(?,?,?,?,?)',$action,$amount,$id,$uid,field('note'));
            }
            break;
        case 'debt':
            check($finance || $admin);
            query('INSERT INTO debts(name,amount,due) VALUES(?,?,?)',field('name'),number('amount'),dateValue('due'));
            $id=(int)$db->lastInsertId();
            break;
        case 'settlement':
            check($finance || $admin);
            $debt=row('SELECT * FROM debts WHERE id=? AND settled=0 FOR UPDATE',$id);
            check($debt);
            query('UPDATE debts SET settled=1 WHERE id=?',$id);
            query("INSERT INTO ledger(kind,amount,debt,actor,note) VALUES('settlement',?,?,?,?)",$debt['amount'],$id,$uid,$debt['name']);
            break;
        case 'entry':
            check($finance || $admin);
            $kind=choice('kind',array_slice($kinds,0,3,true));
            $person=$until=null;
            if($kind==='salary'){
                $person=number('staff');
                check(row("SELECT id FROM users WHERE id=? AND role IN ('employee','accountant') FOR UPDATE",$person));
                $until=dateValue('paid_until');
                check($until>scalar("SELECT COALESCE(MAX(paid_until),'') FROM ledger WHERE staff=?",$person));
            }
            query('INSERT INTO ledger(kind,amount,staff,paid_until,actor,note) VALUES(?,?,?,?,?,?)',$kind,number('amount'),$person,$until,$uid,field('note'));
            $id=(int)$db->lastInsertId();
            break;
        default: check(false);
    }
    audit($action,$id);
    $db->commit();
    $_SESSION['flash']='Saved|ثبت شد';
    go($next);
} catch(Throwable $e){
    if($db->inTransaction()) $db->rollBack();
    if(!$e instanceof DomainException) error_log('Sairan action '.($action??'invalid').' code '.$e->getCode().' line '.$e->getLine());
    $_SESSION['flash']=$e instanceof DomainException?$e->getMessage():'Could not save. Check details and duplicate names.|ذخیره نشد. معلومات و نام تکراری را بررسی کنید';
    go($page);
}
