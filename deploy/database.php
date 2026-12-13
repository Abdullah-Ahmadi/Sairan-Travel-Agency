<?php
$config = [];
foreach (['host', 'port', 'user', 'password'] as $key) {
    $value = getenv('DB_' . strtoupper($key));
    if ($value === false || $value === '') {
        throw new RuntimeException('Missing database configuration');
    }
    $config[$key] = $value;
}
return $config;
