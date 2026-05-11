# XAMPP MySQL Setup

To run this project with XAMPP MySQL instead of SQLite, use:

## 1. Create database in XAMPP phpMyAdmin

- Open `http://localhost/phpmyadmin`
- Create a database named `multilang_store`

## 2. Update `.env`

Use these values:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=multilang_store
DB_USERNAME=root
DB_PASSWORD=
```

## 3. Run migrations and seeders

```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

## 4. Start the app

```bash
php artisan serve
npm run build
```

## Demo accounts

- Admin: `admin@example.com` / `password`
- Vendor: `vendor@example.com` / `password`
- Customer: `customer@example.com` / `password`
