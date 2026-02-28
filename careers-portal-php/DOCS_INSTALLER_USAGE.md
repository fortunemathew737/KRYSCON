# Installer Usage — Careers Portal PHP

This document shows how to run the installer safely according to your environment.

CLI (recommended)

1. Ensure `.env` or `config/config.php` is filled with correct DB and mail settings.
2. From project root run:

```bash
php tools/run_installer.php
```

3. Verify admin user created (see `tools/seed_admin.php` output) and log in at `/admin`.

Web installer (only if CLI not available)

1. On the server, rename `public/install.php.disabled` to `public/install.php`.
2. Visit `https://your-site.example/install.php` and follow the prompts.
3. Immediately remove `public/install.php` or revert the filename to `.disabled`.

Security considerations

- Never leave the web installer accessible after setup.
- Use HTTPS during installation.
- Prefer the CLI installer executed by a trusted operator.
