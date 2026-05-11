# LocalLingua Bazaar API

Base URL: `/api`

Authentication uses bearer tokens issued by `/api/auth/login` or `/api/auth/register`.

## Auth

### Register

`POST /api/auth/register`

```json
{
  "name": "Vendor Name",
  "email": "vendor@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "vendor",
  "store_name": "Punjab Local Foods",
  "region": "Punjab",
  "location_lat": 30.901,
  "location_lng": 75.8573
}
```

### Login

`POST /api/auth/login`

```json
{
  "email": "customer@example.com",
  "password": "password"
}
```

### Current User

`GET /api/auth/me`

Headers: `Authorization: Bearer <token>`

### Logout

`POST /api/auth/logout`

Headers: `Authorization: Bearer <token>`

## Products

### List Products

`GET /api/products?q=pickle&language=hi&category=local-foods&min_price=100&max_price=500&region=Punjab`

Supports localized search, category filter, price range, and region-based discovery.

### Show Product

`GET /api/products/{id}?language=pa`

Returns localized product data and AI-inspired recommendations based on category, region, and product popularity.

### Create Product

`POST /api/products`

Vendor token required. New products are created as `pending` until admin approval.

```json
{
  "category_id": 1,
  "price": 249,
  "stock": 25,
  "image": "https://example.com/product.jpg",
  "region": "Punjab",
  "seo_keywords": ["local", "pickle"],
  "translations": {
    "en": {
      "name": "Punjabi Pickle Trio",
      "description": "Mango, lemon, and mixed vegetable pickles."
    },
    "hi": {
      "name": "पंजाबी अचार सेट",
      "description": "आम, नींबू और मिक्स सब्जियों का अचार।"
    },
    "pa": {
      "name": "ਪੰਜਾਬੀ ਅਚਾਰ ਸੈੱਟ",
      "description": "ਅੰਬ, ਨਿੰਬੂ ਅਤੇ ਮਿਲੀ-ਜੁਲੀ ਸਬਜ਼ੀਆਂ ਦਾ ਅਚਾਰ।"
    }
  }
}
```

### Admin Approval

`POST /api/admin/products/{product}/approve`

Admin token required.

## Orders

### Create Order

`POST /api/orders`

Customer token required.

```json
{
  "payment_method": "cod",
  "shipping_address": {
    "name": "Test Customer",
    "line1": "221 Local Street",
    "city": "Ludhiana",
    "state": "Punjab",
    "postal_code": "141001"
  },
  "items": [
    { "product_id": 1, "quantity": 2 }
  ]
}
```

Payment methods: `cod`, `razorpay`, `stripe`. Razorpay/Stripe hooks are represented by `payment_method` and optional gateway references; add gateway verification before accepting live payments.

## Reviews

`GET /api/products/{product}/reviews`

`POST /api/products/{product}/reviews`

```json
{
  "rating": 5,
  "comment": "Authentic product and fast delivery."
}
```

## Vendors

`GET /api/vendors?region=Punjab`

`GET /api/vendors/{vendor}`

`PUT /api/vendors/me`

`POST /api/admin/vendors/{vendor}/approve`

## Wishlist

`GET /api/wishlist`

`POST /api/wishlist/{product}`

Toggles the product in the authenticated customer's wishlist.

## Admin Analytics

`GET /api/admin/analytics`

Returns sales total, order/user counts, pending moderation counts, and top viewed products.
