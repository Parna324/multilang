# Laravel Unit Coverage for This Project

This project can now be presented against your syllabus units with these concrete mappings:

## Unit I

- MVC framework:
  Controllers in `app/Http/Controllers`, models in `app/Models`, Blade views in `resources/views`
- Laravel structure and Artisan:
  Standard Laravel 12 app structure with `routes`, `app`, `database`, `resources`, `public`

## Unit II

- Request, Routing, Responses:
  `routes/web.php`, `routes/api.php`, request handling in product, auth, order, and vendor controllers
- Views and passing data:
  Homepage, product pages, customer dashboard, vendor dashboard, admin dashboard

## Unit III

- Controllers and Blade:
  Admin, API, and Vendor controller groups
- Advanced routing:
  named routes, route groups, prefixes such as `/admin`, `/vendor`, `/api`

## Unit IV

- Request data and uploaded files:
  vendor product posting form with image upload
- Localization and sessions:
  language switcher, `SetLanguage` middleware, session-based locale persistence

## Unit V

- Form validation:
  vendor product posting validation, auth validation, checkout validation, CSRF usage in all forms

## Unit VI

- Model creation, migrations, seeding:
  users, roles, products, product_translations, categories, orders, reviews, vendors, wishlists
- CRUD using Eloquent:
  vendor product CRUD and admin management
- REST APIs:
  `/api/auth`, `/api/products`, `/api/orders`, `/api/reviews`, `/api/vendors`

## Extra project point

- Separate dashboards:
  Customer dashboard at `/dashboard`
  Vendor dashboard at `/vendor/dashboard`
  Admin dashboard at `/admin/dashboard`
