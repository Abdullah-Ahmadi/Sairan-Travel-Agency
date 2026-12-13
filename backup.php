<?php
if(PHP_SAPI!=='cli') exit;
require __DIR__.'/core.php';
if(!isset($argv[1])) exit("Usage: php backup.php /private/path/new.sql\n");
$dir=realpath(dirname($argv[1]));
if(!$dir || str_starts_with($dir.DIRECTORY_SEPARATOR,__DIR__.DIRECTORY_SEPARATOR)) exit("Choose an existing private directory outside the project.\n");
umask(0077);
$file=fopen($argv[1],'xb');
if(!$file) exit(1);
$cmd=[$config['dump']??'mysqldump','--host='.($config['host']??'127.0.0.1'),
    '--port='.($config['port']??3306),'--user='.($config['user']??'root'),
    '--single-transaction','--hex-blob','--no-tablespaces','--databases','sairan'];
$process=proc_open($cmd,[STDIN,$file,STDERR],$pipes,null,array_merge(getenv(),['MYSQL_PWD'=>$config['password']??'']));
$ok=$process && proc_close($process)===0 && fstat($file)['size']>0;
fclose($file);
if(!$ok){unlink($argv[1]);exit(1);}
audit('backup');
echo "Backup complete.\n";
