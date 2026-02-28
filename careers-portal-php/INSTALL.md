# Installation Guide — Careers Portal PHP

This document describes two safe installation methods:

- Automated web installer (temporary; use only on private/staging environments)
- CLI installer (recommended for shared hosting or production)

Prerequisites
- PHP 8.0+ with `pdo_mysql`, `fileinfo`, `mbstring`, `openssl`.
- MySQL or MariaDB.
- Apache (recommended) with `mod_rewrite` if using `public/` as webroot.
- Writable directories: `uploads/`, `storage/rate/`.

1) Prepare files
- Upload the project to your server. Place everything except `public/` outside your webroot if possible and point DocumentRoot to the `public/` folder.
- Copy `config/.env.example` (or `careers-portal-php/.env.example`) to `.env` at project root and edit values: `DB_*`, `MAIL_*`, `APP_URL`, `SECRET_KEY`, and paths.

2) Ensure writable directories

```
mkdir -p uploads storage/rate
chown -R www-data:www-data uploads storage/rate
chmod -R 750 uploads storage/rate
```

3) CLI installer (recommended)
- This runs migrations and seeds the admin using PHP CLI (safer on shared hosts).

From the project root run:

```
php tools/create_db.php    # optional: creates database if configured
php migrations/run_migrations.php
php tools/seed_admin.php
```

4) Web installer (temporary, use only if you cannot run CLI)
- The web installer file exists as `public/install.php.disabled` for safety. To run it temporarily:

```
# Rename on the server (careful!)
mv public/install.php.disabled public/install.php
# Visit https://your-site.example/install.php in a browser and follow prompts
# Immediately remove or rename the file after a successful install:
rm public/install.php
mv public/install.php.disabled public/install.php.disabled
```

Security notes
- Never leave `install.php` accessible on a production server. Delete it after use.
- Use HTTPS for the site and restrict access to admin pages.

Troubleshooting
- If migrations fail with syntax or duplicate errors, verify the database is empty or restore from backup before re-running.
- If Composer packages are required (OAuth, PHPMailer), run `composer install` locally and upload `vendor/` if your host lacks Composer.

Next steps
- Configure SMTP and test emails from the admin panel.
- Configure backups for the database and `uploads/` directory.
