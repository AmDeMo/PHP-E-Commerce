# Online Store — Laravel 12 E-Commerce Web Application

- **Capstone Topic:** Topic A — Online Store (E-Commerce)
- **Author:** AmDeMo
- **Repository:** https://github.com/AmDeMo/PHP-E-Commerce

A server-side e-commerce web application built with **Laravel 12**, **MySQL**, **Tailwind CSS v4**, and **AJAX (`fetch()`)**, featuring separated **Viewer**, **Buyer**, and **Admin** portals, role-based access control, live session cart updates, and transactional checkout.

---

## Features

- **Separated Role Experiences**
  - **Viewer (Public Storefront):** Browse catalog, filter by category (instant select & category pills), search products, inspect product galleries, and add items to the session cart.
  - **Buyer Portal (`/buyer`):** Buyer Hub with spending/order stats, checkout with shipping details, and private order history (`/orders`).
  - **Admin Panel (`/admin` — accessible by route only, hidden from public navigation):** Store dashboard with revenue & low-stock alerts, full product CRUD with multi-image upload/primary selection/deletion, category CRUD, and order status management.
- **AJAX Shopping Cart (`fetch()`):** Add items to cart on the storefront or product page and update the navbar badge count and toast notifications without reloading the page.
- **Database Relationships & Transactional Checkout:**
  - One-to-many: `categories → products`, `products → product_images`, `users → orders`, `orders → order_items`.
  - Many-to-many: `orders ↔ products` via `order_items` (with `quantity` and purchase-time `unit_price` snapshot).
  - Atomic checkout wrapped in `DB::transaction()` with `lockForUpdate()` stock validation and automatic stock decrement.
- **Security Controls:**
  - Hashed passwords (`'password' => 'hashed'` cast), session regeneration on login, and session invalidation on logout.
  - Server-side authorization via `EnsureUserIsAdmin` (`admin`), `EnsureUserIsBuyer` (`buyer`), and `OrderPolicy` (blocks cross-user order access).
  - Validated image uploads (`jpg`, `jpeg`, `png`, `webp`, max 2 MB) stored with generated filenames on the `public` disk.
  - Eloquent parameterized queries, Blade `{{ }}` output escaping, and `@csrf` tokens on all forms and `fetch()` requests.
- **Seed Data Included:** 3 categories (**Electronics**, **Clothing**, **Accessories**) and **27 preloaded products** with product photos in `database/seeders/assets/products/`.

---

## Tech Stack & Prerequisites

- **PHP:** 8.2+ (built on PHP 8.3 with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- **Framework:** Laravel 12 (`laravel/framework: ^12.0`)
- **Database:** MySQL 8.0+
- **Frontend:** Vite 6 + Tailwind CSS v4 + Vanilla JavaScript (`fetch()`)
- **Package Managers:** Composer & Node.js / npm

---

## Installation & Setup

### 1. Clone the repository
```bash
git clone https://github.com/AmDeMo/PHP-E-Commerce.git
cd PHP-E-Commerce
```

### 2. Install PHP and Frontend dependencies
```bash
composer install
npm install
npm run build
```

### 3. Configure environment variables (`.env`)
Copy `.env.example` to `.env`:
- **Windows (PowerShell):**
  ```powershell
  Copy-Item .env.example .env
  ```
- **macOS / Linux:**
  ```bash
  cp .env.example .env
  ```

Create an empty MySQL database named `e-commerce`:
```sql
CREATE DATABASE IF NOT EXISTS `e-commerce`;
```

Update the database section inside `.env` to use MySQL:
```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=e-commerce
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

### 4. Generate app key, link storage, migrate & seed
```bash
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
```
> Running `php artisan migrate --seed` creates all tables, seeds the demo Admin and Buyer accounts, and imports all 27 product images from `database/seeders/assets/products/` into `storage/app/public/products/`.

### 5. Start the application
Run the Laravel server:
```bash
php artisan serve
```
Or start Laravel + Vite dev server + queue/log watchers together:
```bash
composer run dev
```
Open **http://127.0.0.1:8000** in your browser.

---

## Demo Credentials

| Role | Email | Password | Landing Route |
|---|---|---|---|
| **Admin** | `admin@store.test` | `password` | `/admin` |
| **Buyer (Customer)** | `customer@store.test` | `password` | `/buyer` |

---

## How to Use

### 1. Viewer (Public Storefront — `/`)
- Browse the 27 seeded products across pages.
- Filter instantly by selecting a category from the **Category dropdown** or clicking the **Category pills** (`All`, `Accessories`, `Clothing`, `Electronics`), or search by keyword.
- Click a product card to view full details (`/products/{slug}`), or click **Add to Cart** to add items via AJAX without reloading.
- Open `/cart` to adjust quantities or remove items. Guests are prompted to sign in or register before checking out.

### 2. Buyer (`/buyer`, `/checkout`, `/orders`)
- Register at `/register` or sign in at `/login` with `customer@store.test` / `password`.
- Manage your shopping activity from **Buyer Hub** (`/buyer`).
- Click **Proceed to Checkout** (`/checkout`), enter shipping details, and submit to create an order and decrement product stock atomically.
- Track order statuses and line-item receipts under **My Orders** (`/orders`).

### 3. Admin Panel (`/admin`)
- Admin links are intentionally hidden from the public storefront. Navigate directly to **http://127.0.0.1:8000/admin** (or sign in at `/login` with `admin@store.test` / `password`).
- **Dashboard (`/admin`):** View product/order counts, non-cancelled revenue, recent orders, and low-stock items (`<= 5`).
- **Products (`/admin/products`):** Search and filter products by category, add new products (`/admin/products/create`), upload up to 5 images per product, set primary images, edit stock/prices, or delete/archive items.
- **Categories (`/admin/categories`):** Create and remove product categories.
- **Orders (`/admin/orders`):** View all customer orders and update order statuses (`pending`, `paid`, `shipped`, `cancelled`).

---

## Running Tests

```bash
php artisan test
```

---

## Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/         # DashboardController, ProductController, CategoryController, OrderController
│   │   ├── Buyer/         # DashboardController
│   │   ├── AuthController.php
│   │   ├── CartController.php
│   │   ├── CatalogController.php
│   │   └── OrderController.php
│   ├── Middleware/        # EnsureUserIsAdmin, EnsureUserIsBuyer
├── Models/                # User, Category, Product, ProductImage, Order, OrderItem
├── Policies/              # OrderPolicy
└── Services/              # CartService, OrderService
database/
├── migrations/            # Users role, categories, products, product_images, orders, order_items
└── seeders/               # StoreSeeder + 27 seed images in assets/products/
resources/
├── js/app.js              # fetch() AJAX add-to-cart handler & toast UI
└── views/
    ├── layouts/           # viewer.blade.php, buyer.blade.php, admin.blade.php
    ├── viewer/            # catalog/, auth/, cart/
    ├── buyer/             # dashboard.blade.php, orders/
    └── admin/             # dashboard.blade.php, products/, categories/, orders/
```
