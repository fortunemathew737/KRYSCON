<?php
// Hardened web installer — requires a one-time token file created by CLI.
// Security: this file will attempt to delete the token and rename itself to .disabled after successful install.

declare(strict_types=1);
chdir(__DIR__ . '/..');
require_once __DIR__ . '/../config/config.php';

$tokenFile = __DIR__ . '/../.install_token';

function renderForm($message = '') {
    echo "<h1>Careers Portal Installer</h1>";
    if ($message) echo '<p>' . htmlspecialchars($message) . '</p>';
    echo '<form method="post">';
    echo '<label>Install token: <input type="text" name="token" required></label><br><br>';
    echo '<button type="submit">Run installer</button>';
    echo '</form>';
}

if (!file_exists($tokenFile)) {
    echo "<h1>Installer unavailable</h1>";
    echo "<p>No install token found. Generate one on the server with:</p>";
    echo "<pre>php tools/generate_install_token.php</pre>";
    echo "<p>Then paste the token here to run the installer.</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted = trim($_POST['token'] ?? '');
    $expected = trim(file_get_contents($tokenFile));
    if (!hash_equals($expected, $submitted)) {
        renderForm('Invalid token');
        exit;
    }

    // Run the CLI installer safely
    $php = defined('PHP_BINARY') ? PHP_BINARY : 'php';
    echo "<pre>Running migrations...\n";
    flush();
    $cmd = escapeshellarg($php) . ' migrations/run_migrations.php';
    passthru($cmd, $rc1);
    if ($rc1 !== 0) {
        echo "Migrations failed with code $rc1\n</pre>";
        exit(1);
    }

    echo "Seeding admin...\n";
    $cmd2 = escapeshellarg($php) . ' tools/seed_admin.php';
    passthru($cmd2, $rc2);
    if ($rc2 !== 0) {
        echo "Seeding failed with code $rc2\n</pre>";
        exit(1);
    }

    // Delete token and disable installer
    @unlink($tokenFile);
    @rename(__FILE__, __DIR__ . '/install.php.disabled');

    echo "Installation complete. Installer disabled.\n</pre>";
    exit;
}

// GET: show form
renderForm();
