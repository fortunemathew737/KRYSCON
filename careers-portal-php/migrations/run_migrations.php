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

    // Execute all .sql files in this directory in sorted order
    $files = glob(__DIR__ . '/*.sql');
    sort($files, SORT_STRING);
    foreach ($files as $file) {
        echo "Processing migration: " . basename($file) . "\n";
        $sql = file_get_contents($file);
        // strip block comments and single-line SQL comments
        $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);
        $sql = preg_replace('/^\s*--.*$/m', '', $sql);
        $parts = array_filter(array_map('trim', explode(";", $sql)));
        foreach ($parts as $idx => $statement) {
            if ($statement === '' || preg_match('/^\s*(--|\/\*)/', $statement)) continue;
            echo "  Executing statement #" . ($idx+1) . "... ";
            try {
                $pdo->exec($statement);
                echo "OK\n";
            } catch (Exception $se) {
                echo "FAILED\n";
                throw new Exception("Error executing statement in " . basename($file) . ": " . $se->getMessage() . "\nStatement: " . $statement);
            }
        }
    }

    echo "Migrations executed successfully.\n";
} catch (Exception $e) {
    echo "Migration error: " . $e->getMessage() . "\n";
    exit(1);
}
