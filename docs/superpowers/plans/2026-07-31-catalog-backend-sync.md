# Catalog and Backend Synchronization Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task with checkpoints.

**Goal:** Reconcile catalog visibility, media records, regression contracts, and SePay error/configuration boundaries while preserving the user's uncommitted UI work.

**Architecture:** Add one forward-only SQL migration for the approved inactive catalog IDs and stale media row, keep `db.php` as the single User catalog boundary, and retain Admin writes through the existing service layer. Move SePay defaults to environment/database configuration and make webhook errors fail closed without leaking exception details.

**Tech Stack:** PHP 8.3, PDO, MySQL 8.4, PowerShell, Node.js/Puppeteer, existing standalone PHP contract tests.

## Global Constraints

- The ten legacy catalog IDs listed in migration `006_user_catalog_quality.sql` remain `inactive`.
- An Admin must explicitly activate one of those products after confirming its media.
- User pages may expose only active products with a valid primary image.
- Historical products, orders, snapshots, and customer accounts are not hard-deleted.
- Existing uncommitted UI files remain untouched.
- Production code changes require a failing test before implementation.

---

### Task 1: Catalog visibility and media reconciliation

**Files:**
- Create: `D:/laragon/www/Lumenora/database/migrations/011_catalog_backend_sync.sql`
- Verify: `D:/laragon/www/Lumenora/database/seeds/001_catalog.sql` (already excludes the stale row; no edit required)
- Create: `D:/laragon/www/Lumenora/tests/catalog_backend_sync_test.php`
- Existing behavior exercised: `D:/laragon/www/Lumenora/db.php`

**Interfaces:**
- Consumes: `products.legacy_id`, `products.status`, `product_images.image_path`, and `catalogImagePath()`.
- Produces: an idempotent migration and a test proving the ten approved IDs are hidden and every stored media path exists locally.

- [ ] **Step 1: Write the failing regression test**

Add a standalone PHP contract that requires `db.php`, asserts each approved legacy ID returns `null` from `getProductById()`, asserts the migration file exists, and checks every `product_images.image_path` through `catalogImagePath()`.

The core assertions must be:

```php
foreach ($hiddenIds as $legacyId) {
    catalogSyncAssert(getProductById($legacyId) === null, "Inactive product is visible: {$legacyId}");
}

$broken = [];
foreach ($db->query('SELECT image_path FROM product_images')->fetchAll(PDO::FETCH_COLUMN) as $path) {
    if (catalogImagePath((string) $path) === null) {
        $broken[] = (string) $path;
    }
}
catalogSyncAssert($broken === [], 'Broken catalog media paths: ' . implode(', ', $broken));
```

- [ ] **Step 2: Run the new test and verify the expected red failure**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\catalog_backend_sync_test.php
```

Expected: FAIL because the current database exposes at least one approved inactive ID and contains the stale product-17 gallery path.

- [ ] **Step 3: Add the forward-only migration**

Create `011_catalog_backend_sync.sql` with `SET NAMES utf8mb4`, an idempotent `UPDATE products SET status = 'inactive'` for the ten approved IDs, and an idempotent delete for exactly:

```sql
images/Suncare/Soothing-Aloe-Vera-After-Sun-Gel/Soothing-Aloe-Vera-After-Sun-Gel-2.png
```

Do not alter products, primary images, order snapshots, or historical records.

- [ ] **Step 4: Verify the catalog seed does not recreate the stale media row**

Confirm `database/seeds/001_catalog.sql` contains the product-17 primary `-1.png` row but no `Soothing-Aloe-Vera-After-Sun-Gel-2.png` row. The seed already satisfies this condition, so no seed edit is needed.

- [ ] **Step 5: Apply the migration to the local MySQL database**

Run:

```powershell
$mysql = 'D:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe'
& $mysql -h 127.0.0.1 -P 3306 -u root lumenora -e "source D:/laragon/www/Lumenora/database/migrations/011_catalog_backend_sync.sql"
```

Expected: exit code 0; the ten IDs have status `inactive`, and the stale media row count is zero.

- [ ] **Step 6: Run the regression test and existing catalog tests**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\catalog_backend_sync_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\catalog_visibility_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\home_product_contract_test.php
```

Expected: all three PASS, with no broken media paths.

### Task 2: Synchronize obsolete UI contract tests

**Files:**
- Modify: `D:/laragon/www/Lumenora/scripts/test_homepage_editorial.php`
- Modify: `D:/laragon/www/Lumenora/scripts/test_shop_balanced_luxury.php`

**Interfaces:**
- Consumes: current `index.php`, `shop.php`, and existing approved UI contract markers.
- Produces: contracts that fail on real regressions rather than on intentionally removed newsletter/filter copy.

- [ ] **Step 1: Run the two existing scripts to confirm their current red failures**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php scripts\test_homepage_editorial.php
& $php scripts\test_shop_balanced_luxury.php
```

Expected: the first reports the removed `ec-home-newsletter` marker; the second reports the removed `ALL FILTERS` label.

- [ ] **Step 2: Update only stale assertions**

In `test_homepage_editorial.php`, remove the newsletter section from the ordered marker list and remove the newsletter-only copy from the approved content list; retain all section order, product-card hooks, and current CSS assertions.

In `test_shop_balanced_luxury.php`, replace `ALL FILTERS` with the current trigger marker `>FILTERS<` from `shop.php`, preserving the rest of the shop/product-card layout assertions.

- [ ] **Step 3: Run both scripts and the neighboring UI contracts**

Run:

```powershell
& $php scripts\test_homepage_editorial.php
& $php scripts\test_shop_balanced_luxury.php
& $php tests\home_newsletter_footer_density_contract_test.php
& $php tests\product_card_ui_contract_test.php
& $php tests\shop_filter_ui_contract_test.php
```

Expected: all PASS; no production UI file is changed by this task.

### Task 3: Secure SePay configuration and error boundaries

**Files:**
- Modify: `D:/laragon/www/Lumenora/config/sepay.php`
- Modify: `D:/laragon/www/Lumenora/.env.example`
- Modify: `D:/laragon/www/Lumenora/sepay_webhook.php`
- Modify: `D:/laragon/www/Lumenora/api/simulate-sepay-payment.php`
- Create: `D:/laragon/www/Lumenora/tests/sepay_security_contract_test.php`

**Interfaces:**
- Consumes: `loadEnv()`/`getDB()`, `site_settings` keys `sepay_bank`, `sepay_account_number`, `sepay_account_name`, and `sepay_api_token`.
- Produces: `sepay.php` configuration with environment/database precedence, fail-closed webhook behavior, and generic client-facing errors.

- [ ] **Step 1: Write the failing security contract**

Add a static contract that asserts tracked `config/sepay.php` does not contain the current hard-coded account/token literals, `.env.example` documents `SEPAY_BANK`, `SEPAY_ACCOUNT_NUMBER`, `SEPAY_ACCOUNT_NAME`, and `SEPAY_API_TOKEN`, and both endpoints contain `error_log` plus no `$e->getMessage()` in JSON response construction.

- [ ] **Step 2: Run the security contract and verify it fails for the current hard-coded defaults/leaks**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\sepay_security_contract_test.php
```

Expected: FAIL on the tracked defaults and exception response text.

- [ ] **Step 3: Replace hard-coded defaults with environment/database loading**

Use empty environment-backed defaults in `config/sepay.php`, preserve database settings as the higher-priority override, and do not print any secret values.

- [ ] **Step 4: Fail closed when webhook authentication is not configured**

In `sepay_webhook.php`, before reading a POST payload, return HTTP 503 and a stable `webhook_not_configured` code when the resolved token is empty. Keep GET/HEAD health behavior unchanged.

- [ ] **Step 5: Sanitize exception responses**

In both SePay endpoints, call `error_log()` with the exception server-side and return only a generic message/code to the client. Preserve transaction rollback behavior.

- [ ] **Step 6: Run the security contract and endpoint tests**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\sepay_security_contract_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_api_test.php
```

Expected: both PASS; checkout behavior is unchanged.

### Task 4: Full verification and documentation sync

**Files:**
- Modify: `D:/laragon/www/Lumenora/README.md`
- Modify: `D:/laragon/www/Lumenora/docs/user-ui-stability-report.md`
- Modify: `D:/laragon/www/Lumenora/docs/database-implementation-report.md`

**Interfaces:**
- Consumes: all passing tests and current MySQL/media audit output.
- Produces: documentation that reports the current runtime state instead of the stale 18-product snapshot.

- [ ] **Step 1: Run the complete PHP, JavaScript, and syntax gates**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
Get-ChildItem tests -Filter *.php | Sort-Object Name | ForEach-Object { & $php $_.FullName; if ($LASTEXITCODE) { throw "Failed: $($_.Name)" } }
Get-ChildItem scripts -Filter 'test_*.php' | Sort-Object Name | ForEach-Object { & $php $_.FullName; if ($LASTEXITCODE) { throw "Failed: $($_.Name)" } }
node tests\storage_sync_test.js
node tests\checkout_js_test.js
node tests\product_tag_js_test.js
```

Expected: every command exits 0.

- [ ] **Step 2: Run PHP and JavaScript syntax checks**

Run the project-wide `php -l` and `node --check` loops used in the audit. Expected: zero syntax errors.

- [ ] **Step 3: Run real User/Admin browser smoke tests**

Run:

```powershell
node scripts\check_user_ui.js
node scripts\check_admin_ui.js
```

Expected: both suites pass at desktop/mobile viewports with no runtime errors, broken images, placeholder links, or overflow.

- [ ] **Step 4: Run the catalog/media audit and verify DB state**

Run:

```powershell
& $php scripts\audit_products.php
```

Expected: ten approved products are inactive, all active products have valid primary images, and missing image files on disk is zero.

- [ ] **Step 5: Update README/reports with fresh counts and intentional limitations**

Document the approved inactive policy, migration 011, current verification commands, browser-local cart/wishlist limitation, and the fact that live SePay provider verification remains outside the automated local smoke suite.

- [ ] **Step 6: Check the diff and preserve unrelated UI work**

Run:

```powershell
git status --short
git diff --check
git diff --name-only
```

Expected: only the planned backend/database/test/docs files are changed by this implementation; the pre-existing UI changes remain intact.
