# How to push this project to GitHub

This guide covers creating a GitHub repository, adding your local project, and pushing it to GitHub. Adjust commands for your OS and environment.

1. Prerequisites
- Install Git locally: https://git-scm.com/downloads
- (Optional) Install GitHub CLI `gh` for convenience: https://cli.github.com/
- Create a GitHub account if you don't have one.

2. Prepare the repo locally
Open a terminal in the project root (the folder that contains `public/`, `src/`, `config/`, etc.).

```bash
# initialize git repository
git init
# set your identity (only if not set globally)
git config user.name "Your Name"
git config user.email "you@example.com"

# Create a helpful .gitignore (see example below)
cat > .gitignore <<'EOF'
# Environment and sensitive
.env
uploads/
storage/
deploy*.zip

# Composer vendor (recommend to not commit vendor; if you prefer to include vendor for deployment, remove this line)
vendor/

# OS / editor
.DS_Store
Thumbs.db
*.log
EOF

# Add files and commit
git add .
git commit -m "Initial commit: careers portal scaffold"
```

3. Create a remote repository
Option A — using GitHub web UI
- Go to https://github.com/new
- Name the repository (e.g., `careers-portal-php`), set visibility, and create it.
- Follow the "…or push an existing repository from the command line" instructions GitHub provides, e.g.:

```bash
git remote add origin https://github.com/yourusername/careers-portal-php.git
git branch -M main
git push -u origin main
```

Option B — using GitHub CLI (requires `gh`)

```bash
gh repo create yourusername/careers-portal-php --public --source=. --remote=origin --push
```

4. (Optional) Include `vendor/`
- Best practice for PHP projects is to exclude `vendor/` and rely on `composer install` in CI/deploy.
- If your shared host cannot run Composer, you may include `vendor/` in the repo by removing `vendor/` from `.gitignore`, then committing and pushing. Be mindful of repository size.

5. Protect secrets
- Do NOT commit `.env`. Use GitHub Secrets or CI/CD to inject environment variables in deployments.

6. Create a release (optional)
- Tag the commit and push the tag:

```bash
git tag -a v1.0.0 -m "Release v1.0.0"
git push origin v1.0.0
```

7. Automate deploy (optional)
- Add a CI workflow (GitHub Actions) to run tests, build artifacts, or deploy to your host.

Troubleshooting & Notes
- If Git is not installed on your machine, install it and retry.
- If pushing over HTTPS prompts for a password, create a GitHub Personal Access Token (PAT) and use it as the password, or configure SSH keys.

If you want, I can generate a sample `.github/workflows/deploy.yml` for simple FTP or SFTP upload to shared hosting. Say "add deploy workflow" and I will scaffold it.