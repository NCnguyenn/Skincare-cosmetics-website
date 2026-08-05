# Lumenora

Lumenora is a PHP 8.3 and MySQL storefront for editorial beauty commerce. The User experience includes catalog discovery, product detail, skin quiz, wishlist, server-quoted Cart, authenticated Checkout, orders, profile/address management, blog, and contact/newsletter flows.

## Local requirements

- Laragon or equivalent Apache/PHP 8.3 environment
- MySQL 8
- Node.js and `puppeteer-core` for browser smoke tests
- Google Chrome (the default test path is `C:\Program Files\Google\Chrome\Application\chrome.exe`)

Copy `.env.example` to `.env` when local connection values differ from the defaults.

## Database setup

Create database `lumenora`, then apply migrations and seeds in this order:

```powershell
mysql -u root lumenora < database/migrations/001_identity.sql
mysql -u root lumenora < database/migrations/002_catalog.sql
mysql -u root lumenora < database/migrations/003_blog.sql
mysql -u root lumenora < database/migrations/004_commerce.sql
mysql -u root lumenora < database/migrations/005_site.sql
mysql -u root lumenora < database/seeds/001_catalog.sql
mysql -u root lumenora < database/seeds/002_blog.sql
mysql -u root lumenora < database/seeds/003_store_configuration.sql
mysql -u root lumenora < database/migrations/006_user_catalog_quality.sql
mysql -u root lumenora < database/migrations/007_admin_foundation.sql
mysql -u root lumenora < database/migrations/008_product_tags.sql
mysql -u root lumenora < database/migrations/009_site_settings.sql
mysql -u root lumenora < database/migrations/010_lumenora_brand.sql
mysql -u root lumenora < database/migrations/011_catalog_backend_sync.sql
```

Migration `006_user_catalog_quality.sql` is intentionally applied after the catalog seed: it repairs legacy UTF-8 data and keeps products without complete media inactive until Admin supplies their assets.

Migration `007_admin_foundation.sql` adds the Admin audit contract, the `users(role,status,created_at)` lookup index, and the shared `product_sales` schema. Apply it after migration 006 before using the Admin workspace.

Migration `008_product_tags.sql` upgrades legacy New/Best Seller flags to the canonical optional product tag and removes the deprecated flag columns.

Migration `011_catalog_backend_sync.sql` reconciles the ten approved legacy products to `inactive`, repairs the canonical UTF-8 product name, and removes the stale product-17 gallery path. Those products remain hidden from User pages until Admin explicitly activates them after confirming their media.

## Run locally

With Laragon Apache enabled, open `http://Lumenora.test/`.

For the PHP development server:

```powershell
New-Item -ItemType Directory -Force '.tmp\sessions' | Out-Null
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -d 'session.save_path=D:\laragon\www\Lumenora\.tmp\sessions' -S 127.0.0.1:8088 -t 'D:\laragon\www\Lumenora'
```

Set `UI_BASE_URL=http://127.0.0.1:8088/` when running browser checks against this server. The default is the Apache URL above.

## Admin access

Admin uses the same `login.php` entry point. A user with `role = 'admin'` is routed to `admin/index.php`; all other users remain in the User storefront flow. For local setup, create the single Admin account from the CLI (never commit the password):

```powershell
$env:LUMENORA_ADMIN_EMAIL = 'admin@example.test'
$env:LUMENORA_ADMIN_PASSWORD = 'replace-with-a-strong-password'
$env:LUMENORA_ADMIN_NAME = 'Lumenora Admin'
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\create_admin.php
```

The Admin workspace covers dashboard, catalog/media and taxonomy, orders, customers, editorial content, contact/newsletter status, shipping and promotions. Product activation requires a real primary image; historical products, orders, snapshots and customer records are never hard-deleted.

SePay credentials are loaded from `.env` or Admin-managed `site_settings`; tracked source files contain no bank account or webhook token defaults. The local simulation endpoint is for demo/testing only.

## Commerce data boundaries

- MySQL is authoritative for product metadata, stock, promotions, shipping, tax, and order totals.
- Browser Cart storage contains only product IDs and quantities; Wishlist contains only IDs.
- `cart-quote-api.php` and Checkout both use the shared canonical quote service. Client names, prices, images, fees, tax, and totals are never trusted.
- Currency is USD and the configured tax rate is 8%.
- COD and bank transfer are simulated methods that create pending payment records without contacting a payment provider.
- Cart and Wishlist intentionally remain local to the current browser/profile and do not synchronize across devices yet.

## Verification

Run all PHP tests and UI contracts:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
Get-ChildItem tests -Filter *.php | ForEach-Object { & $php $_.FullName; if ($LASTEXITCODE) { throw "Failed: $($_.Name)" } }
Get-ChildItem scripts -Filter test_*.php | ForEach-Object { & $php $_.FullName; if ($LASTEXITCODE) { throw "Failed: $($_.Name)" } }
node tests/storage_sync_test.js
node tests/checkout_js_test.js
node scripts/check_user_ui.js
node scripts/check_admin_ui.js
```

The User browser harness checks desktop and mobile rendering, public navigation, product/article details, the complete Quiz recommendation flow, ID-only Cart/Wishlist persistence, canonical Cart quote rendering, protected-route redirects, broken images, runtime errors, and horizontal overflow. The Admin harness adds role routing, Customer rejection, responsive Sidebar navigation, catalog/media CRUD, User visibility after activation, order/customer status actions, settings/content journeys, CSRF/API boundaries, broken-image detection, runtime errors, and horizontal-overflow checks.

The most recent User release-gate evidence is recorded in [docs/user-ui-stability-report.md](docs/user-ui-stability-report.md).
