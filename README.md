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
```

Migration `006_user_catalog_quality.sql` is intentionally applied after the catalog seed: it repairs legacy UTF-8 data and keeps products without complete media inactive until Admin supplies their assets.

## Run locally

With Laragon Apache enabled, open `http://localhost/Lumenora/`.

For the PHP development server:

```powershell
New-Item -ItemType Directory -Force '.tmp\sessions' | Out-Null
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -d 'session.save_path=D:\laragon\www\Lumenora\.tmp\sessions' -S 127.0.0.1:8088 -t 'D:\laragon\www\Lumenora'
```

Set `UI_BASE_URL=http://127.0.0.1:8088/` when running browser checks against this server. The default is the Apache URL above.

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
```

The browser harness checks desktop and mobile rendering, public navigation, product/article details, the complete Quiz recommendation flow, ID-only Cart/Wishlist persistence, canonical Cart quote rendering, protected-route redirects, broken images, runtime errors, and horizontal overflow.

The most recent User release-gate evidence is recorded in [docs/user-ui-stability-report.md](docs/user-ui-stability-report.md).
