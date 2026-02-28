<?php
require_once __DIR__ . '/../config/config.php';
$config = require __DIR__ . '/../config/config.php';
$db = $config['db'];
$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $db['host'], $db['port'], $db['database']);

try {
    $pdo = new PDO($dsn, $db['username'], $db['password']);
    echo "DB connection OK\n";
    $stmt = $pdo->query('SELECT 1');
    echo "Query succeeded\n";
} catch (Throwable $e) {
    echo "DB connection failed: " . $e->getMessage() . "\n";
    exit(1);
}
