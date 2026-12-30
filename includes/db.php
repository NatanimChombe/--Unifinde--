<?php
// includes/db.php

$configFile = __DIR__ . '/config.php';

if (!file_exists($configFile)) {
    die('Configuration file missing. Copy includes/config.example.php to includes/config.php and enter your database credentials.');
}

$config = require $configFile;

$host    = $config['host'] ?? '127.0.0.1';
$db      = $config['db'] ?? '';
$user    = $config['user'] ?? '';
$pass    = $config['pass'] ?? '';
$charset = $config['charset'] ?? 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    die('Unable to connect to the database right now.');
}
