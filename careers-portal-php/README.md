# Careers Portal — Pure PHP Scaffold

This folder is a scaffold for a standalone careers + social portal implemented in pure PHP (no framework). It provides a minimal, production-ready structure you can extend. The development environment uses Apache + PHP-FPM (php-apache image) and MySQL.

What's included:
- `docker-compose.yml`, `Dockerfile`, and `nginx.conf` for local dev with PHP-FPM + Nginx + MySQL + Redis
- `composer.json` with a few recommended libraries (`league/oauth2-client`, `phpmailer/phpmailer`)
- A tiny PSR-4 autoload-based structure in `src/`
- A simple router in `public/index.php` and `src/Router.php`
- Initial SQL migrations in `migrations/initial_schema.sql`
- `config/` with a sample `config.php`

docker-compose up -d --build
docker-compose up -d --build
Quick start (shared hosting guidance)

This project is designed to run on plain shared hosting (Apache + PHP + MySQL) without requiring a framework. You can also use Docker for local development if desired.

Shared hosting deployment checklist:

1. Place the project outside the webroot if possible. Only the `public/` directory needs to be exposed to the web server. Example layout on the server:

```
/home/user/kryscon-careers/        # project root (not public)
	config/
	src/
	migrations/
	uploads/                          # uploads stored outside webroot
	public/                           # copy contents of this folder into public_html
```

2. Copy the contents of `public/` into your `public_html` or `www` folder. Keep the rest of the project outside the webroot when possible.

3. Create a writable folder for uploads and rate storage (if not already present):

```
mkdir /home/user/kryscon-careers/uploads
mkdir /home/user/kryscon-careers/storage/rate
chown -R www-data:www-data uploads storage/rate   # or set appropriate owner/permissions for your host
```

4. Configure `.env` (or edit `config/config.php`) with MySQL credentials and mail settings. You can copy `.env.example` to `.env` in the project root and edit values.

5. If you cannot run Composer on the server, the site will still run: Composer dependencies are optional at runtime. However for OAuth features (Social login) and more robust email sending you should install Composer packages locally and upload the `vendor/` directory, or run `composer install` on the host.

6. Run migrations to create database tables. If you have PHP CLI access, run:

```bash
php migrations/run_migrations.php
```

If you don't have CLI access, you may run the script via the browser once (e.g., `https://yourdomain.com/migrations/run_migrations.php`) and then delete or protect the file.

7. Set proper permissions for runtime directories (`uploads/`, `storage/rate/`) so PHP can write files.

8. Configure OAuth provider redirect URIs to point to your hosted domain (e.g., `https://jobs.example.com/auth/google/callback`).

Notes:
- The app will attempt to use Composer packages (OAuth client, PHPMailer) if `vendor/` is present. If not present, the application will fall back to simpler flows where available (email uses `mail()` as fallback).
- For secure uploads, the app stores resumes in the `uploads/` path configured in `config/config.php` (by default this is outside the `public/` directory). Keep it outside webroot and set proper permissions.
- If you want me to vendor dependencies (create `vendor/`) or generate a zip for direct upload to your host, I can prepare that here; say `vendorize` and I'll run Composer and bundle `vendor/` into the project.

Next steps I will implement (per your feature list):
- Full DB schema and migrations for users, jobs, posts, messages, payments
- Auth + OAuth providers (Google, LinkedIn, GitHub) using `league/oauth2-client` and provider packages
- Admin-managed OAuth toggles and user management UI
- Job sharing with short links, SEO tags, JSON-LD for jobs
- Real-time chat (WebSocket service) and notification system
- Payments integration (Stripe) and premium promotion flows
- Analytics and admin/user dashboards

Tell me to `start migrations` to scaffold the full DB schema and initial models/services now.

Both the hardened web installer and the admin 2FA/lockout UI have been implemented. See `INSTALL.md` and `public/admin/user_security.php` for usage.

## Deploying to shared hosting

- If your host doesn't provide Composer, run `php tools/build_deploy_zip.php` locally to generate `deploy.zip` containing `public/`, `vendor/`, and minimal required files for upload.
- Keep the main project (configs, src, migrations) outside the webroot when possible and only copy `public/` contents to `public_html`.

## Installer

This project includes a CLI installer at `tools/run_installer.php` which runs migrations and seeds an admin user. This is the recommended and safest installer for shared hosting.

For environments where CLI access is not available, a web installer template exists at `public/install.php.disabled`. To use it temporarily, rename it to `public/install.php`, run it, and then delete or rename it immediately. See `INSTALL.md` for full instructions and security notes.

## Virus scanning

- A placeholder scan utility is available at `tools/virus_scan_placeholder.php`. Integrate a real scanner (ClamAV, vendor API) on your host or run scans via hooks before moving uploaded files into `uploads/`.

## Quick smoke test (local)

Start PHP built-in server from the project root and open `http://127.0.0.1:8001/`:

```bash
php -S 127.0.0.1:8001 -t public
```
