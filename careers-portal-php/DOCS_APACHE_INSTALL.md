# Manual Apache Installation — Careers Portal PHP

This guide describes how to manually install and configure the Careers Portal PHP app on an Apache (shared) hosting environment.

Prerequisites
- PHP 8.0+ with extensions: `pdo_mysql`, `fileinfo`, `mbstring`, `openssl`.
- MySQL / MariaDB database.
- Apache with `mod_rewrite` enabled.

1) Upload files
- Place the project root outside the Apache webroot when possible. Only the `public/` directory should be served by Apache.
- Example layout on the server:

```
/home/user/careers/             # project root (not web accessible)
  public/                       # public webroot files -> copy into public_html
  src/
  config/
  vendor/
  uploads/                      # writable by PHP (outside webroot)
  storage/rate/
```

2) Apache configuration
- If you control Apache vhost config (recommended), point DocumentRoot to the `public/` folder. Example vhost:

```
<VirtualHost *:80>
    ServerName jobs.example.com
    DocumentRoot /home/user/careers/public

    <Directory /home/user/careers/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/careers-error.log
    CustomLog ${APACHE_LOG_DIR}/careers-access.log combined
</VirtualHost>
```

- If you cannot edit vhost, copy the contents of `public/` into your host `public_html/` and ensure `.htaccess` is respected (AllowOverride All).

3) Ensure `.htaccess` exists in the webroot
- `public/.htaccess` already contains a rewrite rule to route non-file requests to `index.php`.

4) Configure PHP environment
- Create `.env` in the project root (next to `config/`) with your values or edit `config/config.php` directly. Example `.env`:

```
APP_URL=https://jobs.example.com
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=careers
DB_USERNAME=careers
DB_PASSWORD=secret
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=smtp-user
MAIL_PASSWORD=smtp-pass
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="Careers Portal"
```

5) Create writable directories

```
mkdir -p /home/user/careers/uploads
mkdir -p /home/user/careers/storage/rate
chown -R www-data:www-data uploads storage/rate   # or adjust to your host user
chmod -R 750 uploads storage/rate
```

6) Install Composer dependencies (if possible)
- If your host supports Composer:

```
cd /home/user/careers
composer install --no-dev --prefer-dist
```

- If Composer not available, run `composer install` locally and upload the `vendor/` directory, or use the provided `deploy-min.zip` containing `vendor/`.

7) Run migrations
- If you have PHP CLI access, run:

```
php migrations/run_migrations.php
php tools/seed_admin.php
```

- If you don't have CLI, temporarily enable `public/install.php` (carefully) to create `.env`, run migrations, and create an admin, then remove it.

8) Secure the installer and admin
- Remove or restrict `public/install.php` after setup.
- Ensure HTTPS is enabled and consider IP allowlisting for `public/admin` pages via `.htaccess` or server firewall.

9) Logs and monitoring
- Check Apache logs (`error_log` and `access_log`) for issues.
- Confirm uploads, applications, and admin pages function.

If you want I can create an `.htaccess` snippet to restrict access to `public/admin` to specific IPs. Provide the allowed IP(s) and I'll add it.
