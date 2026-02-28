# Deployment Checklist — Careers Portal PHP

Use this checklist when deploying to shared hosting.

1. Upload files
- Upload `deploy.zip` to your host and extract. Alternatively, upload the `public/` contents to your webroot and keep the rest of the repository outside the webroot.

2. PHP version
- Ensure PHP 8.0+ is available. Enable `pdo_mysql`, `fileinfo`, and `mbstring` extensions.

3. Composer dependencies
- If your host supports Composer, run `composer install --no-dev --prefer-dist` in the project root.
- If not, upload the `vendor/` directory included in `deploy.zip`.

Quick Apache checklist
- Ensure the server DocumentRoot points to the `public/` folder (recommended) or copy `public/` contents into your host `public_html/`.
- Ensure `AllowOverride All` so `.htaccess` is respected.
- Ensure `uploads/` and `storage/rate/` are writable by the webserver user.
- Secure `public/install.php` by deleting or renaming it after setup.

4. Environment
- Create a `.env` in the project root (next to `config/`) with DB and mail settings. Example keys:
  - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
  - `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`
  - Optionally: `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GITHUB_CLIENT_ID`, etc.

5. Database
- Create the MySQL database and ensure the configured DB user has access.
- Run migrations (if PHP CLI available):

```bash
php migrations/run_migrations.php
php tools/seed_admin.php
```

- If CLI is not available, temporarily enable `public/install.php` (or run the installer locally and upload `.env`) and then delete or protect it.

6. File permissions
- Ensure `uploads/` and `storage/rate/` are writable by the webserver (e.g., `chmod 755` or appropriate owner).

7. Secure admin
- Protect `public/admin.php`, `public/admin/*` using HTTPS and consider IP allowlist for production.
- Remove or protect `public/install.php` (installer) after setup.

8. Email
- Configure SMTP credentials and test sending an email via the admin panel or by triggering an application flow.

9. Optional
- Integrate ClamAV or host-provided virus scanning for uploaded files.
- Configure regular backups for database and uploads.

10. Post-deploy checks
- Visit the site root and login to the admin.
- Verify uploads, application flow, and email notifications.
- Check the `audit_logs` table for admin actions.

If you want, I can produce a single `deploy.zip` containing only `public/` + `vendor/` and a minimal `config/` for easier upload; say "build zip" and I'll create it.