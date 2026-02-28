# Careers Portal (scaffold)

This folder contains a scaffold for a standalone careers/social portal built with Laravel. It's intended to be run as a separate project (for hosting on a subdomain) while still linked from your main site.

Goals implemented in scaffold:
- Docker Compose environment (PHP-FPM + Nginx + MySQL)
- GitHub Actions CI workflow skeleton
- `.env.example` with essential variables
- Instructions to bootstrap a full Laravel app using Composer

Quick start (recommended):
1. Install Docker and Docker Compose.
2. From this folder run to create a Laravel app using Composer (host machine must have Composer):

```bash
composer create-project laravel/laravel .
```

3. Copy `.env.example` to `.env` and update DB credentials to match `docker-compose.yml` (or override as needed).
4. Start containers:

```bash
docker-compose up -d --build
```

5. Install PHP dependencies (inside container or locally):

```bash
# from project root (host) if composer installed
composer install

# or inside container (service name 'app')
docker-compose exec app composer install
```

6. Generate app key and run migrations:

```bash
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --seed
```

7. Visit `http://localhost:8080` (or bind your subdomain to the host) and follow further setup.

OAuth & Socialite
- We'll use Laravel Socialite to support Google, LinkedIn and GitHub sign-in. After creating the app with Composer, run:

```bash
composer require laravel/socialite
```

- Add provider credentials to `.env` (e.g., `GOOGLE_CLIENT_ID`, `LINKEDIN_CLIENT_ID`, etc.) and configure `config/services.php`.

Next steps I will take (after you confirm):
- Create database schema migrations for users, jobs, applications, social connections, posts, friendships, messages, notifications, and premium promotions.
- Implement auth scaffolding and Socialite integration with admin-managed providers.
- Add job sharing, SEO meta tags, and public job pages optimized for crawlers.
- Add real-time chat (WebSockets via Laravel Echo + Redis) and notification pipelines.
- Integrate payments (Stripe) for premium promotion products.
- Implement admin dashboards, user dashboards, analytics, and secure file uploads.

If you want I can now run the Composer `create-project` here (requires Composer on this machine) or provide step-by-step commands for your environment. Which do you prefer?