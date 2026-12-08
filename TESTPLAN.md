# Manual Test Plan & Security Self-Check

This document complements the automated PHPUnit suite (`php artisan test`) for **Topic A — Online Store (E-Commerce)**.

---

## Manual Feature Test Plan

| # | Scenario | Steps | Expected Result | OK? |
|---|---|---|---|---|
| 1 | Register buyer | Open `/register`, enter valid name, unique email, matching 8+ char password, submit | Account created with `customer` role; redirected to `/buyer` | ✔ |
| 2 | Duplicate email | Submit `/register` using `customer@store.test` | Validation error on `email`; no duplicate user row created | ✔ |
| 3 | Viewer role boundary | As guest, open `/buyer`, `/checkout`, or `/admin` | Redirected to `/login`; restricted pages are not shown | ✔ |
| 4 | Buyer role boundary | Signed in as `customer@store.test`, open `/admin` or `/admin/products` | HTTP `403 Forbidden` returned by server middleware | ✔ |
| 5 | Public storefront hides admin | Inspect `/`, `/products/{slug}`, `/cart`, `/login` | Zero Admin buttons, banners, or admin links rendered | ✔ |
| 6 | Instant category filter | Select `Electronics` in the category dropdown (or click a category pill) on `/` | Catalog immediately filters to Electronics products (`10`) | ✔ |
| 7 | Search filter | Enter `Keyboard` in search bar and submit | Matching product (`Mechanical Keyboard`) shown | ✔ |
| 8 | AJAX Add to Cart | Click **Add to Cart** on `/` or `/products/{slug}` | `fetch()` `POST /cart/add` returns JSON; `#cart-count` & toast update with no page reload | ✔ |
| 9 | Cart quantity & remove | Open `/cart`, update quantity and click **Update**; click **Remove** | Subtotal and total recalculate from DB prices; item removed | ✔ |
| 10 | Checkout & stock decrement | As Buyer, open `/checkout`, enter shipping details + promo `WELCOME10`, click **Place Order** | Order created with 10% discount, `order_items` saved, product `stock` decremented, cart cleared | ✔ |
| 11 | Cross-user order block | As Buyer B, open `/orders/{id}` belonging to Buyer A | HTTP `403 Forbidden` returned by `OrderPolicy` | ✔ |
| 12 | Product review & rating | As Buyer, submit a 1–5 star rating and comment on `/products/{slug}` | Review saved; average star rating updates on product detail & catalog card | ✔ |
| 13 | Admin product CRUD + upload | Visit `/admin` as `admin@store.test`, open `/admin/products/create`, upload `.jpg` image | Product created, image stored with generated name under `storage/app/public/products/` | ✔ |
| 14 | Admin sales chart | Open `/admin` | 7-day sales bar chart renders via Chart.js from `GET /admin/sales-data` JSON | ✔ |

---

## Security Self-Check

| Check | How It Was Tested | Outcome |
|---|---|---|
| SQL Injection (`' OR 1=1 --`) | Entered `' OR 1=1 --` in the storefront search box (`/?search=' OR 1=1 --`) and in `CatalogTest` | Parameterized Eloquent queries treat input as literal text; no inactive rows leaked | ✔ |
| XSS Output Escaping (`<script>alert(1)</script>`) | Created product with `<script>alert(1)</script>` name in `CatalogTest`; verified Blade `{{ }}` escaping | Rendered literally as `&lt;script&gt;alert(1)&lt;/script&gt;`, script never executes | ✔ |
| CSRF Protection | Verified `@csrf` in all Blade `<form>` tags and `X-CSRF-TOKEN` header in `resources/js/app.js` `fetch()` | State-changing requests without a valid CSRF token are rejected with `419` | ✔ |
| Hashed Passwords | Checked `users.password` column and verified `Hash::check()` in `AuthAndAuthorizationTest` | Passwords hashed via `'password' => 'hashed'` cast; no plain-text passwords stored | ✔ |
| Broken Access Control / IDOR | Tampered `/orders/{id}` across users, accessed `/admin` as buyer/guest, sent `role=admin` on `/register` | Blocked with `403` / `302`; `role` remains `customer` | ✔ |
| Malicious / Oversized File Upload | Submitted `.php` file (`shell.php`) to `POST /admin/products` in `AdminProductTest` | Rejected by `SaveProductRequest` (`image|mimes:jpg,jpeg,png,webp|max:2048`) | ✔ |
