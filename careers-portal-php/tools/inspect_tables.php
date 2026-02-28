<?php
require_once __DIR__ . '/../config/config.php';
$config = require __DIR__ . '/../config/config.php';
$db = $config['db'];
$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $db['host'], $db['port'], $db['database']);
try {
    $pdo = new PDO($dsn, $db['username'], $db['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->query("SHOW CREATE TABLE users");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "SHOW CREATE TABLE users:\n" . $row['Create Table'] . "\n\n";
    $stmt2 = $pdo->query("SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = '" . $db['database'] . "' AND TABLE_NAME = 'users'");
    $cols = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    echo "Users columns:\n";
    foreach ($cols as $c) {
        echo "- {$c['COLUMN_NAME']} : {$c['COLUMN_TYPE']} ({$c['IS_NULLABLE']})\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
