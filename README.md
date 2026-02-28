# Kryscon Website — Careers Portal

This project includes a simple careers portal built with PHP and MySQL located in the `careers/` directory.

Quick overview:
- Public job listings: `careers/index.php`
- Job detail + apply: `careers/job.php`
- Application processing: `careers/apply.php`
- Admin UI: `careers/admin/` (login at `careers/admin/login.php`)
- Database helper: `careers/db.php`
- DB setup script: `careers/create_tables.php`
- Config: `careers/config.php` (update DB credentials and `from_email`)
- Small header/footer snippets: `header-snippet.php`, `footer-snippet.php`

Setup steps:
1. Install PHP 7.4+ and MySQL (or MariaDB).
2. Create a database, or let the `create_tables.php` script run against an existing DB:

   - Update `careers/config.php` with your database credentials.
   - From a terminal run (or access in the browser):

```bash
php careers/create_tables.php
```

   This will create the required tables and insert a default admin user:
   - username: `admin`
   - password: `ChangeMe123!`

   Change the password immediately via the admin UI (`Change Password`) or by editing the DB.

3. Serve the site with PHP's built-in server (for local testing):

```bash
php -S localhost:8000
```

Open `http://localhost:8000/careers/` to view listings and `http://localhost:8000/careers/admin/login.php` to log in.

What I implemented (high level):
- Admin features: create, edit, delete jobs; view applications; change admin password.
- Security: CSRF protection for admin forms and public application form; basic input validation and file checks.
- Rate-limiting: public application submissions limited to 6 per hour per IP.
- Notifications: simple in-app notifications table is written when an application is received.
- Email: application notification emails are sent; if PHPMailer is installed and SMTP is enabled in `careers/config.php` it will use SMTP, otherwise it falls back to PHP `mail()`.

SMTP (PHPMailer) quick setup:

1. Install Composer (https://getcomposer.org/) and run in the project root:

```bash
composer require phpmailer/phpmailer
```

2. Update `careers/config.php` and set `smtp.enabled = true` and provide host/port/username/password.

3. The portal will use PHPMailer if available; otherwise it will fall back to `mail()`.

Security & production notes (important):
- Update `careers/config.php` with real DB credentials and `from_email`.
- Change the default admin password immediately.
- Use HTTPS in production.
- Harden file uploads: store outside webroot or restrict access via server rules; limit file types and sizes; scan for malware if needed.
- Use a robust email provider (SMTP with authenticated credentials) and do not rely on `mail()` in production.
- Add stronger admin authentication (2FA, account lockouts) and CSRF for all state-changing endpoints.

Files added/changed summary:
- `careers/` new PHP portal with `db.php`, `create_tables.php`, `config.php` (updated), `index.php`, `job.php`, `apply.php`
- `careers/admin/` admin pages: `login.php`, `dashboard.php`, `create_job.php`, `edit_job.php`, `delete_job.php`, `applications.php`, `change_password.php`, `_helpers.php`
- `header-snippet.php`, `footer-snippet.php` added for reuse by PHP pages
- Small improvements to CSS/JS for responsive/mobile features

Next recommended improvements (I can implement):
- Harden authentication (2FA, rate-limit admin login, account lockout)
- Add email templates and integrate PHPMailer fully with attachments stored securely
- Add pagination and filters to public jobs and admin application lists
- Add unit tests and a migration-based DB setup (SQL files or migrations)

If you want, I can proceed implementing any of those next steps now — tell me which to start with.
