<?php
// Usage: php tools/generate_install_token.php
// Generates a one-time token for the web installer and writes it to .install_token
chdir(__DIR__ . '/..');
$token = bin2hex(random_bytes(16));
$file = __DIR__ . '/..' . '/.install_token';
file_put_contents($file, $token, LOCK_EX);
@chmod($file, 0600);
echo "Install token generated:\n" . $token . "\n";
echo "Place this token in the web installer to run migrations, then the token will be deleted after successful run.\n";
