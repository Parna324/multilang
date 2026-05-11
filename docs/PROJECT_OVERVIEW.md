# LocalLingua Bazaar - Project Overview

Audience: teacher, client, and developers

## 1) Project Summary

LocalLingua Bazaar is a multilingual marketplace for local products. It supports three roles (customer, vendor, admin), with separate dashboards and workflows. Customers browse and buy products, vendors post products and manage inventory, and admins approve products and manage the platform.

## 2) Key Features

- Multilingual storefront (English, Hindi, Punjabi) with session-based locale switching.
- Role-based dashboards:
    - Customer dashboard: order stats and recent orders.
    - Vendor dashboard: product stats, quick actions, and sales snapshot.
    - Admin dashboard: moderation and management tools.
- Vendor product management (create, edit, inventory, status).
- Admin approval workflow for vendor products.
- Cart and checkout flow with order creation.
- Reviews and ratings.
- REST API for auth, products, orders, vendors, and analytics.

## 3) How It Works (High Level Flow)

1. Visitor opens the storefront and selects a language.
2. Products are fetched with translated names/descriptions based on locale.
3. Customer can add items to cart and checkout.
4. Vendors register, submit products, and await admin approval.
5. Admin approves products, enabling them to appear in the storefront.

## 4) Role-Based Access

- Customer: shop, checkout, view dashboard.
- Vendor: manage own products and view vendor dashboard.
- Admin: manage categories/products/orders/vendors.

## 5) Multilingual Support

- Session-based locale stored via SetLanguage middleware.
- Language switcher updates session and persists across pages.
- Translated product content comes from ProductTranslation records.

## 6) Architecture and Tech Stack

- Backend: Laravel 12 (PHP 8.2+)
- Frontend: Blade, Tailwind CSS, Vite
- Database: MySQL (or SQLite in dev)
- Auth: Laravel auth with role-based middleware

## 7) Directory Guide (What Lives Where)

- app/Http/Controllers
    - Web controllers (home, products, cart, checkout, dashboards)
    - Admin controllers (moderation and management)
    - Vendor controllers (product CRUD, dashboard)
- app/Models
    - Eloquent models for Product, Category, Order, Review, Vendor, User
- app/Http/Middleware
    - SetLanguage (locale), IsAdmin, IsVendor
- routes/
    - web.php: storefront, dashboards, vendor/admin routes
    - api.php: API endpoints (auth, products, orders, vendors)
- resources/views
    - Blade templates for pages and components
- resources/css and resources/js
    - Theme styles and JS (theme toggle, Alpine)
- database/migrations
    - Schema for users, roles, products, translations, orders, reviews, vendors
- public/
    - Static assets and compiled build output
- docs/
    - API, deployment, unit mapping, and setup guidance

## 8) Important Pages and Routes

- / (Home)
- /products (Product listing)
- /products/{slug} (Product detail)
- /cart (Cart)
- /checkout (Checkout)
- /dashboard (Customer dashboard)
- /vendor/dashboard (Vendor dashboard)
- /admin/dashboard (Admin dashboard)

## 9) API Summary (from docs/API.md)

- Auth: /api/auth/register, /api/auth/login, /api/auth/me, /api/auth/logout
- Products: /api/products, /api/products/{id}
- Orders: /api/orders
- Reviews: /api/products/{product}/reviews
- Vendors: /api/vendors, /api/vendors/{vendor}, /api/vendors/me
- Admin: /api/admin/products/{product}/approve, /api/admin/analytics

## 10) Database Highlights

- products: base data (price, stock, image, vendor_id, category_id)
- product_translations: localized name/description per language
- orders and order_items: checkout records
- vendors: store profile, location, status
- roles: customer/vendor/admin

## 11) Localization Details

- Config: config/languages.php lists supported locales.
- Middleware: app/Http/Middleware/SetLanguage stores locale in session.
- Blade: use \_\_('messages.key') for UI strings.

## 12) How to Run (Local)

Prereqs: PHP 8.2+, Composer, Node.js 20+, MySQL 8+

1. Install

- composer install
- npm install

2. Setup env

- Copy .env.example to .env and update database settings
- php artisan key:generate
- php artisan migrate --seed
- php artisan storage:link

3. Run

- php artisan serve
- npm run dev

## 13) Deployment Notes (from docs/DEPLOYMENT.md)

- Serve only /public
- Set APP_ENV=production and APP_DEBUG=false
- Build assets with npm run build
- Cache config/routes/views in production
- Add queue worker and scheduler for background tasks

## 14) Demo Accounts (after seeding)

- Admin: admin@example.com / password
- Vendor: vendor@example.com / password
- Customer: customer@example.com / password

## 15) What Was Built for This Project

- Multilingual storefront UI with language switcher
- Role-based dashboards and access control
- Vendor onboarding with product approval workflow
- REST API for core marketplace operations
- Themed UI with light/dark toggle

## 16) Quick Demo Script (Presentation Friendly)

1. Open home page and switch language.
2. Browse products and open a product detail page.
3. Log in as vendor and show vendor dashboard.
4. Show create product page (vendor).
5. Log in as admin and approve a product.
6. Log in as customer and place an order.
7. Show customer dashboard with recent orders.

---

If you want, I can tailor this for slides (short bullet version) or add screenshots and architecture diagrams.
