<?php
require_once __DIR__ . '/../config/config.php';
$config = require __DIR__ . '/../config/config.php';
$dsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', $config['db']['host'], $config['db']['port']);
try {
    $pdo = new PDO($dsn, $config['db']['username'], $config['db']['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $db = $config['db']['database'];
    $pdo->exec("USE `" . $db . "`");
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS is_active TINYINT(1) DEFAULT 1");
    echo "Migration complete: is_active added or already present\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
