<?php
if(PHP_SAPI!=='cli') exit;
require __DIR__.'/core.php';
if(scalar("SELECT COUNT(*) FROM users WHERE role='admin' AND active=1")) exit("Manager already exists.\n");
$password=bin2hex(random_bytes(12));
$db->beginTransaction();
query("INSERT INTO users(username,password_hash,name,phone,role) VALUES('manager',?,'Manager','—','admin')",passwordHash($password));
audit('setup',(int)$db->lastInsertId());
$db->commit();
echo "manager / $password\nChange this password under Profile.\n";
