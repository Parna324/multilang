# Deployment Guide

## Requirements

- PHP 8.2+
- Composer
- Node.js 20+
- MySQL 8+
- Web server configured to serve Laravel from `/public`

## Environment

Copy `.env.example` to `.env` and configure:

```env
APP_NAME="LocalLingua Bazaar"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=locallingua
DB_USERNAME=locallingua_user
DB_PASSWORD=strong-password

FILESYSTEM_DISK=public
QUEUE_CONNECTION=database
```

For live payments, add official Razorpay or Stripe SDK credentials and verify gateway signatures before marking non-COD orders as paid.

## Install

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan key:generate
php artisan storage:link
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Scheduler and Queue

Run the queue worker under Supervisor/systemd:

```bash
php artisan queue:work --tries=3 --timeout=90
```

Add the Laravel scheduler:

```cron
* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
```

## Security Checklist

- Serve only `/public`.
- Keep `APP_DEBUG=false`.
- Use HTTPS and secure cookies.
- Restrict CORS to trusted storefront domains if exposing the API cross-origin.
- Configure database backups.
- Validate uploaded images and use Laravel image processing/CDN optimization in production.
- Add real gateway signature verification for Razorpay/Stripe before launch.

## Demo Accounts

After seeding:

- Admin: `admin@example.com` / `password`
- Vendor: `vendor@example.com` / `password`
- Customer: `customer@example.com` / `password`
