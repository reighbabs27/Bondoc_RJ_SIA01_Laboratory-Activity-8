# Bondoc_RJ_SIA01-Laboratory-Activity-8

This repository contains a **Stripe PHP e-commerce demo** that lets you:

- Fetch products from Stripe
- Display them in a modern UI
- Create Stripe Checkout Sessions
- Show success/cancel pages

---

## ✅ Setup (Local Dev)

### Prerequisites
- PHP 7.4+
- Composer
- XAMPP (Apache + PHP)

### 1) Install dependencies
```bash
composer install
```

### 2) Configure Stripe
1. Create a Stripe account (https://stripe.com)
2. Copy your test API keys from Dashboard
3. Create a `.env` file at project root:

```
STRIPE_SECRET_KEY=sk_test_...
STRIPE_PUBLISHABLE_KEY=pk_test_...
```

### 3) Create Stripe Products
- In Dashboard → Products, create product entries
- Create one-time Prices for each product
- Optionally upload product images

### 4) Run Locally
- Place this project at: `C:\xampp\htdocs\RJB_stripe_php-app`
- Start XAMPP Apache
- Visit: `http://localhost/RJB_stripe_php-app/products.php`

---

## ⚙️ Key Files
- `products.php` – product catalog UI (reads from Stripe)
- `checkout.php` – creates a Stripe Checkout session
- `success.php` – payment success page
- `cancel.php` – payment canceled
- `debug.php` – Stripe connectivity test

---

## 🧪 Testing (Stripe Test Cards)
- ✅ Success: `4242 4242 4242 4242`
- ❌ Decline: `4000 0000 0000 0002`
- 🛡 Requires auth: `4000 0025 0000 3155`

---

## Notes
- Stripe Checkout handles card collection securely.
- Automatic tax is disabled by default in this demo.
- Do NOT commit `.env` to GitHub.
