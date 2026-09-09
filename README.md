# DemoHub — Laravel 13 Project Showcase & Marketplace

A modern Laravel 13 platform for presenting your own website/SaaS projects, collecting orders, and publishing verified customer reviews.

## Included
- Modern responsive public showcase homepage
- Project catalog with preview image, price, category, tech stack and description
- Live Demo button using a secure external demo URL
- Customer registration/login
- Project ordering workflow
- Admin-only login and dashboard
- Admin project upload: ZIP source, SQL database dump, preview image, demo URL
- Order status management
- Verified reviews available only after an order is completed
- SQLite default setup, MySQL option in config
- No frontend build dependency required; UI uses CDN fonts and embedded responsive CSS

## Important security design
Uploaded Laravel/PHP source code is stored as a private ZIP and is **not executed by this marketplace application**. This is intentional: executing arbitrary uploaded PHP inside the same web process would allow a malicious project to compromise the marketplace. Deploy each demo in an isolated hosting/container/subdomain and paste its HTTPS URL into `Live demo URL`.

## Install
Requirements: PHP 8.3+, Composer, SQLite or MySQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create SQLite database if using the default:
```bash
mkdir -p database
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
php artisan storage:link
```

Set admin credentials in `.env`:
```env
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD_HASH=<bcrypt hash>
```
Generate a bcrypt hash:
```bash
php -r "echo password_hash('ChangeThisStrongPassword', PASSWORD_BCRYPT), PHP_EOL;"
```

Then:
```bash
php artisan serve
```
Admin: `/admin/login`

## Recommended demo deployment
For each uploaded project, deploy it separately (for example on a dedicated subdomain/container), import its SQL database there, configure its `.env`, verify it, and set the resulting HTTPS URL in DemoHub. This keeps client demos isolated from the main marketplace.
