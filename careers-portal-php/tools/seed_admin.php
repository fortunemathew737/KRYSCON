<?php
// Seed an admin user if not exists using config/.env credentials
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/DB.php';

$config = require __DIR__ . '/../config/config.php';
$db = $config['db'];
$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $db['host'], $db['port'], $db['database']);
try {
    $pdo = new PDO($dsn, $db['username'], $db['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (Throwable $e) {
    echo "DB connection failed: " . $e->getMessage() . "\n";
    exit(1);
}

$adminEmail = getenv('ADMIN_EMAIL') ?: 'admin@example.com';
$adminPass = getenv('ADMIN_PASSWORD') ?: 'ChangeMe123!';

// check exists
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
$stmt->execute(['email' => $adminEmail]);
$exists = $stmt->fetch();
if ($exists) {
    echo "Admin user already exists: " . $adminEmail . "\n";
    exit(0);
}

$hash = password_hash($adminPass, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (email, password, name, role) VALUES (:email, :password, :name, :role)');
$stmt->execute(['email' => $adminEmail, 'password' => $hash, 'name' => 'Administrator', 'role' => 'admin']);

echo "Admin user created: " . $adminEmail . "\n";
