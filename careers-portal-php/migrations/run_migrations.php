<?php
require_once __DIR__ . '/../config/config.php';

$config = require __DIR__ . '/../config/config.php';
$db = $config['db'];
$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $db['host'], $db['port'], $db['database']);

try {
    $pdo = new PDO($dsn, $db['username'], $db['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_MULTI_STATEMENTS => false,
    ]);

    $sql = file_get_contents(__DIR__ . '/initial_schema.sql');

    // strip block comments and single-line SQL comments
    $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);
    $sql = preg_replace('/^\s*--.*$/m', '', $sql);

    // Split into individual statements and execute each separately.
    $parts = array_filter(array_map('trim', explode(";", $sql)));
    foreach ($parts as $idx => $statement) {
        // skip empty or comment-only statements
        if ($statement === '' || preg_match('/^\s*(--|\/\*)/', $statement)) {
            continue;
        }
        echo "Executing statement #" . ($idx+1) . "...\n";
        try {
            $pdo->exec($statement);
            echo "  OK\n";
        } catch (Exception $se) {
            throw new Exception("Error executing statement #" . ($idx+1) . ": " . $se->getMessage() . "\nStatement: " . $statement);
        }
    }

    echo "Migrations executed successfully.\n";
} catch (Exception $e) {
    echo "Migration error: " . $e->getMessage() . "\n";
    exit(1);
}
