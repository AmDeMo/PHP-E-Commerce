# Online Store (Laravel 12)

An online shopping web application built with Laravel 12, MySQL, Tailwind CSS, and AJAX, with separate views for Visitors, Buyers, and Admins.

- Author: Sao Mony
- GitHub: https://github.com/AmDeMo/PHP-E-Commerce

---

## Features

- Storefront (`/`): Browse 27 sample products across 3 categories (Electronics, Clothing, Accessories), filter or search, read product reviews, and add items to the cart without reloading the page.
- Buyer Account (`/buyer`): Sign up or log in, check out with shipping details and promo codes (`WELCOME10`, `SAVE20`), track your orders (`/orders`), and write product reviews.
- Admin Panel (`/admin`): Add or edit products (up to 5 images each), manage categories, create promo codes, update order statuses, and view a 7-day sales chart. (Hidden from public menus, go directly to `/admin`.)

---

## Requirements

- PHP 8.2+ (with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- Composer
- Node.js & npm
- MySQL 8.0+

---

## Quick Setup

### 1. Clone the project
```bash
git clone https://github.com/AmDeMo/PHP-E-Commerce.git
cd PHP-E-Commerce
```

### 2. Install dependencies and build assets
```bash
composer install
npm install
npm run build
```

### 3. Configure `.env` and MySQL
Copy `.env.example` to `.env`:

```powershell
# Windows (PowerShell)
Copy-Item .env.example .env
```

```bash
# macOS / Linux
cp .env.example .env
```

Create an empty MySQL database named `e-commerce`:

```sql
CREATE DATABASE IF NOT EXISTS `e-commerce`;
```

Note: `.env.example` is already set up for MySQL (`e-commerce`, user `root`, blank password). If your MySQL username or password is different, update `DB_USERNAME` and `DB_PASSWORD` inside `.env`.

### 4. Initialize key, storage link, tables, and sample data
```bash
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
```

This creates all database tables, adds the demo accounts and promo codes, and imports all 27 product images.

### 5. Start the server
```bash
php artisan serve
```

Open http://127.0.0.1:8000 in your browser.

(Optional: run `composer run dev` instead if you want Vite hot-reload running alongside Laravel.)

---

## Demo Accounts & Promo Codes

| Role | Email | Password | Page |
|---|---|---|---|
| Admin | `admin@store.test` | `password` | `/admin` |
| Buyer (Customer) | `customer@store.test` | `password` | `/buyer` |

- Promo codes: `WELCOME10` (10% off) · `SAVE20` (20% off)

---

## How to Use

1. Shop as a Visitor: Open `/` to browse, search, filter by category, and click Add to Cart. View your cart at `/cart`.
2. Checkout as a Buyer: Sign in with the Buyer account (or create one at `/register`), open `/cart`, and click Proceed to Checkout (`/checkout`). Apply a promo code like `WELCOME10` and submit to place an order. View receipts in `/orders`.
3. Manage the Store as Admin: Go directly to http://127.0.0.1:8000/admin and sign in with the Admin account to manage products, categories, promo codes, and orders.

---

## Running Tests

```bash
php artisan test
```

Tests run against a separate `e_commerce_test` database (configured in `phpunit.xml`), so your `e-commerce` database is never modified. See [TESTPLAN.md](TESTPLAN.md) for the manual testing checklist.

---

## Project Structure

| Folder / File | Purpose |
|---|---|
| `app/` | Controllers, Models, Form Requests, Middleware, Policy, Services |
| `database/` | Migrations, factories, seeders, and 27 sample product images |
| `resources/views/` | Blade views for `viewer/`, `buyer/`, `admin/`, and `layouts/` |
| `routes/web.php` | Storefront, Buyer, and Admin web routes |
| `tests/Feature/` | Automated PHPUnit feature tests |
