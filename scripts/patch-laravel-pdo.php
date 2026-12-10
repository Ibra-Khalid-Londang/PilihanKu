<?php

// Backport the PDO constant rename for the framework defaults loaded before app config.
$file = __DIR__.'/../vendor/laravel/framework/config/database.php';
$contents = file_get_contents($file);
$old = 'PDO::MYSQL_ATTR_SSL_CA =>';
$new = '(PHP_VERSION_ID >= 80400 ? \Pdo\Mysql::ATTR_SSL_CA : \PDO::MYSQL_ATTR_SSL_CA) =>';

if (str_contains($contents, $old)) {
    $patched = str_replace($old, $new, $contents);
    if (file_put_contents($file, $patched) === false) {
        throw new RuntimeException('Gagal menerapkan kompatibilitas PDO untuk Laravel.');
    }
}
