<?php
// CLI installer wrapper: runs migrations and seeds admin. Run from project root.
chdir(__DIR__ . '/..');
echo "Running migrations...\n";
passthru((defined('PHP_BINARY') ? PHP_BINARY : 'php') . ' migrations/run_migrations.php', $mrc);
if ($mrc !== 0) {
    echo "Migrations failed with code $mrc\n";
    exit($mrc);
}
echo "Seeding admin user...\n";
passthru((defined('PHP_BINARY') ? PHP_BINARY : 'php') . ' tools/seed_admin.php', $src);
if ($src !== 0) {
    echo "Seeding failed with code $src\n";
    exit($src);
}
echo "Install complete. Please remove or protect public/install.php if enabled.\n";
