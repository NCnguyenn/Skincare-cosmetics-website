<div align="center">
<img width="1200" height="475" alt="GHBanner" src="https://github.com/user-attachments/assets/0aa67016-6eaf-458a-adb2-6e31a0763ed6" />
</div>

# Run and deploy your AI Studio app

This contains everything you need to run your app locally.
https://ai.studio/apps/20f38554-0416-40c5-a44b-3ade575af4db

## Run Locally

**Prerequisites:**  Node.js


1. Install dependencies:
   `npm install`
2. Set the `GEMINI_API_KEY` in [.env.local](.env.local) to your Gemini API key
3. Run the app:
   `npm run dev`

## MySQL commerce flow

The PHP commerce application expects MySQL database `lumenora` and the connection values documented in `.env.example`. Apply SQL files in dependency order:

```powershell
mysql -u root lumenora < database/migrations/001_identity.sql
mysql -u root lumenora < database/migrations/002_catalog.sql
mysql -u root lumenora < database/migrations/003_blog.sql
mysql -u root lumenora < database/migrations/004_commerce.sql
mysql -u root lumenora < database/migrations/005_site.sql
mysql -u root lumenora < database/migrations/006_product_sales.sql
mysql -u root lumenora < database/seeds/001_catalog.sql
mysql -u root lumenora < database/seeds/002_blog.sql
mysql -u root lumenora < database/seeds/003_store_configuration.sql
mysql -u root lumenora < database/seeds/004_demo_branded_products.sql
mysql -u root lumenora < database/seeds/005_demo_branded_products_round_two.sql
mysql -u root lumenora < database/seeds/006_product_sales.sql
mysql -u root lumenora < database/seeds/007_lip_care.sql
```

The catalog and product-sale seed files are idempotent, so they can be safely re-applied after the prerequisite migrations and catalog seeds.

Start the local PHP application from the repository root:

```powershell
New-Item -ItemType Directory -Force '.tmp\sessions' | Out-Null
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -d 'session.save_path=D:\laragon\www\Lumenora\.tmp\sessions' -S 127.0.0.1:8088 -t 'D:\laragon\www\Lumenora'
```

Commerce values use USD and an 8% tax rate. Cash on delivery and bank transfer are simulated payment methods; both create a pending payment record and do not contact a payment provider. The browser cart currently lives in `localStorage`, so it is limited to that browser/profile and is not synchronized between devices. Cart identifiers and quantities are requests, never prices: the server reloads products, promotions, shipping fees, tax, and stock and calculates all persisted prices and totals canonically.

Run the Phase 1–3 PHP test suite (each HTTP test starts its own dynamic-port server and cleans it up):

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests\auth_service_test.php
& $php tests\auth_session_test.php
& $php tests\auth_page_contract_test.php
& $php tests\location_service_test.php
& $php tests\profile_service_test.php
& $php tests\address_service_test.php
& $php tests\checkout_quote_test.php
& $php tests\checkout_order_test.php
& $php tests\order_service_test.php
& $php tests\checkout_api_test.php
& $php tests\checkout_http_test.php
```
