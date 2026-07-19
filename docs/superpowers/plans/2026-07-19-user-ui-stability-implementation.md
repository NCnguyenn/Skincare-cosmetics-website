# User UI Stability Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Make the PHP/MySQL User storefront consistent and regression-tested across catalog, product detail, cart, wishlist, checkout, navigation, and data quality before Admin work begins.

**Architecture:** MySQL remains authoritative for product metadata, inventory, promotions, shipping, and tax. User catalog reads only active products with verified media; browser storage keeps IDs/quantities only; Cart preview and Checkout reuse `quoteCheckout()` through a read-only quote endpoint. Existing PHP page structure remains in place; changes are focused on data boundaries, shared normalization, and contracts rather than a framework rewrite.

**Tech Stack:** PHP 8.3, PDO/MySQL, vanilla browser JavaScript, Node.js with existing `puppeteer-core`, Apache/Laragon, PowerShell test commands.

## Global Constraints

- Do not build Admin UI or Admin database screens in this plan.
- Do not trust client-provided name, price, image, shipping, tax, or promotion totals for persisted orders.
- Keep Cart/Wishlist browser-local in this phase; migrate old `glowcare_*` keys without breaking existing users.
- Keep simulated COD and bank transfer behavior unchanged.
- Every production behavior change requires a failing regression test before implementation.
- Existing service, HTTP, JavaScript, and browser tests must remain green.

---

### Task 1: Catalog media readiness and data-quality migration

**Files:**
- Create: `database/migrations/006_user_catalog_quality.sql`
- Create: `tests/catalog_visibility_test.php`
- Modify: `db.php`
- Modify: `database/seeds/001_catalog.sql`

**Interfaces:**
- Produces `catalogImagePath(string $rawPath, string $root): ?string` for one-pass URL-decoded file resolution.
- `getProducts()` and `getProductById()` expose only active products whose primary image resolves to a real file.
- Checkout continues to query active DB rows directly, so catalog visibility does not alter canonical order validation.

- [ ] **Step 1: Write the failing test**

Add a test fixture that loads the real catalog and asserts that the ten known incomplete legacy IDs are absent from `getProducts()`, encoded-percent image paths remain valid, every returned product has an existing primary image, and corrected UTF-8 strings contain `™`/`—` rather than mojibake sequences.

```php
<?php
require_once __DIR__ . '/../db.php';

function catalogAssert(bool $condition, string $message): void {
    if (!$condition) { fwrite(STDERR, "FAIL: {$message}\n"); exit(1); }
}

$hidden = [
    'COSRX-Advanced-Snail-96-Mucin-Power-Essence',
    'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics',
    'Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam',
    'SKIN1004-Madagascar-Centella-Ampoule',
    'Round-Lab-1025-Dokdo-Toner',
    'Purito-Seoul-Oat-in-Calming-Gel-Cream',
    'Im-From-Mugwort-Mask',
    'Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50',
    'Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige',
    'Coola-Liplux-Classic-Lip-Balm-SPF-30',
];
$ids = array_column(getProducts(), 'id');
foreach ($hidden as $id) catalogAssert(!in_array($id, $ids, true), "Incomplete product remains visible: {$id}");
catalogAssert(in_array('Snail-Mucin-96%-Repair-Essence', $ids, true), 'Encoded percent path product was incorrectly hidden.');
foreach (getProducts() as $product) {
    $path = rawurldecode(parse_url((string) $product['image'], PHP_URL_PATH) ?? '');
    catalogAssert(is_file(dirname(__DIR__) . '/' . ltrim($path, '/')), "Missing image for {$product['id']}");
}
$name = getProductById('Ceramides-Restore-Hand-Cream')['name'] ?? '';
catalogAssert(str_contains($name, '™'), 'Product trademark encoding is not corrected.');
echo "PASS catalog visibility and data quality\n";
```

- [ ] **Step 2: Run test to verify it fails**

Run: `& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\catalog_visibility_test.php`

Expected: FAIL because the current catalog exposes incomplete products and contains mojibake.

- [ ] **Step 3: Write the migration and minimal catalog implementation**

Create `006_user_catalog_quality.sql` with idempotent updates by `legacy_id`: mark the ten incomplete records `inactive`; replace the three known corrupted strings with clean UTF-8. Apply the same corrected literals to `database/seeds/001_catalog.sql`.

In `db.php`, add `catalogImagePath()` before the product query, resolve `rawurldecode((string) (parse_url($rawPath, PHP_URL_PATH) ?? ''))`, filter the mapped product list to active rows with a real primary image, then build indexes from that filtered list. Keep the raw SQL status check in `checkout_service.php` unchanged.

- [ ] **Step 4: Run the focused test to verify it passes**

Run: `mysql -u root lumenora < database\migrations\006_user_catalog_quality.sql`, then run `& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\catalog_visibility_test.php`.

Expected: PASS with ten incomplete products hidden and clean UTF-8 values.

- [ ] **Step 5: Run related tests and commit**

Run the existing checkout quote/order tests to confirm inactive products still fail canonical checkout and valid products still quote correctly. Commit with `git add db.php database/migrations/006_user_catalog_quality.sql database/seeds/001_catalog.sql tests/catalog_visibility_test.php && git commit -m "fix: hide incomplete catalog products and repair data"`.

### Task 2: Canonical Home Ritual metadata and Product Detail image safety

**Files:**
- Create: `tests/home_product_contract_test.php`
- Modify: `index.php`
- Modify: `product.php`
- Modify: `partials/product-card.php`

**Interfaces:**
- Every add-to-cart button for a catalog product carries the exact DB `id`, `name`, `price`, and resolved image.
- Product Detail redirects unavailable IDs to `shop.php` before rendering an image.

- [ ] **Step 1: Write the failing test**

Add a PHP contract test that fetches Home HTML through the local PHP server, extracts every `.ec-ritual-card [data-action="add-cart"]`, and compares its data attributes against `getProductById()`. Add a second assertion that every available product detail response contains no image path known to be missing.

```php
$html = file_get_contents('http://127.0.0.1:8088/index.php');
preg_match_all('/data-action="add-cart"[^>]*data-id="([^"]+)"[^>]*data-name="([^"]+)"[^>]*data-price="([^"]+)"/s', $html, $matches, PREG_SET_ORDER);
foreach ($matches as $match) {
    $product = getProductById(htmlspecialchars_decode($match[1]));
    homeAssert($product !== null, 'Home CTA references an unavailable product.');
    homeAssert(htmlspecialchars_decode($match[2]) === $product['name'], 'Home CTA name is not canonical.');
    homeAssert((float) $match[3] === (float) $product['price'], 'Home CTA price is not canonical.');
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\home_product_contract_test.php`

Expected: FAIL on the three invented Ritual names/prices.

- [ ] **Step 3: Implement minimal canonical rendering**

Replace `$ritualData` price/name usage in `index.php` with the current `$product['name']` and `$product['price']`; keep the editorial section labels only as display copy. Use the shared image resolver for the anchor image and add-to-cart `data-image`. In `product.php`, use the same resolver and redirect if the primary image cannot resolve; render the placeholder for any missing gallery URL instead of emitting a broken URL.

- [ ] **Step 4: Run focused tests and commit**

Run the new contract test plus `tests\checkout_quote_test.php`. Expected: both PASS. Commit with `git add index.php product.php partials/product-card.php tests/home_product_contract_test.php && git commit -m "fix: use canonical product metadata in User UI"`.

### Task 3: ID-only Cart/Wishlist storage migration

**Files:**
- Create: `tests/storage_sync_test.js`
- Modify: `js/main.js`
- Modify: `cart.php`
- Modify: `wishlist.php`

**Interfaces:**
- `normalizeCartItems(rawItems, productMap)` returns `{ id, quantity }[]`.
- `normalizeWishlistItems(rawItems, productMap)` returns `{ id }[]`.
- Existing localStorage keys remain `glowcare_cart` and `glowcare_wishlist` for backward compatibility.

- [ ] **Step 1: Write the failing Node test**

Use Node `vm` to load the pure normalization helpers from a small exported test module or a dedicated `js/storage.js` module. Assert stale name/price/image fields are removed, quantities are merged and bounded, invalid/inactive IDs are removed, and old string IDs migrate successfully.

```js
const products = { serum: { id: 'serum', name: 'Current Serum', price: 20, image: 'current.png' } };
assert.deepStrictEqual(normalizeCartItems([
  { id: 'serum', name: 'Old Name', price: 999, image: 'old.png', quantity: 2 },
  { id: 'serum', quantity: 1 },
  { id: 'missing', quantity: 1 },
], products), [{ id: 'serum', quantity: 3 }]);
assert.deepStrictEqual(normalizeWishlistItems(['serum', { id: 'serum', name: 'Old Name' }], products), [{ id: 'serum' }]);
```

- [ ] **Step 2: Run test to verify it fails**

Run: `node tests\storage_sync_test.js`

Expected: FAIL because current storage cleanup retains stale cart snapshots and duplicate wishlist metadata.

- [ ] **Step 3: Implement shared normalization**

Create `js/storage.js` with the two pure helpers and browser-safe storage read/write helpers. Update `main.js`, `cart.php`, and `wishlist.php` to use the helpers and hydrate display fields from `window.PRODUCT_MAP`. Preserve the existing keys and dispatch `cartUpdated`/`wishlistUpdated` after migration.

- [ ] **Step 4: Run focused JavaScript and browser storage tests**

Run `node tests\storage_sync_test.js` and the existing `node tests\checkout_js_test.js`. Then use Puppeteer to seed stale localStorage and assert Cart/Wishlist render current DB name/price only.

- [ ] **Step 5: Commit**

Run `git add js/storage.js js/main.js cart.php wishlist.php tests/storage_sync_test.js && git commit -m "fix: normalize User cart and wishlist storage"`.

### Task 4: Canonical Cart quote endpoint and preview rendering

**Files:**
- Create: `cart-quote-api.php`
- Create: `tests/cart_quote_api_test.php`
- Modify: `cart.php`

**Interfaces:**
- `POST /cart-quote-api.php` accepts `{items, shipping_code, promotion_code}` and returns the existing `quoteCheckout()` result shape.
- The endpoint is read-only and unauthenticated; it never creates orders or exposes user data.
- Cart defaults to `standard` shipping and uses the server response for subtotal, discount, shipping, tax, and total.

- [ ] **Step 1: Write the failing HTTP test**

Add a dynamic-port PHP test that POSTs a valid ID-only cart and asserts standard shipping is `5.00`, tax rate is `0.0800`, and the line item name/price come from DB even when the request includes stale client metadata. Add an invalid `FREESHIP` below its DB minimum assertion.

```php
$response = postJson($base . '/cart-quote-api.php', [
    'items' => [['id' => $legacyId, 'quantity' => 1, 'name' => 'STALE', 'price' => 999]],
    'shipping_code' => 'standard',
    'promotion_code' => '',
]);
assertSame('5.00', $response['shipping']['fee']);
assertSame($canonicalName, $response['items'][0]['name']);
assertSame($canonicalPrice, $response['items'][0]['unit_price']);
```

- [ ] **Step 2: Run test to verify it fails**

Run: `& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\cart_quote_api_test.php`

Expected: FAIL with 404 because the endpoint does not exist.

- [ ] **Step 3: Implement endpoint and client rendering**

Create the JSON endpoint with method/body validation and call `quoteCheckout($db, $items, $shippingCode, $promotionCode)`. Return 422 for validation/promotion errors and 500 only for quote failures. Replace Cart’s `PROMO_CODES`, `$5.99`, and hardcoded tax math with `requestCartQuote()` that posts ID-only items, renders response totals, shows errors, and disables Proceed to Checkout until a valid quote exists.

- [ ] **Step 4: Run focused API/JS tests**

Run `tests\cart_quote_api_test.php`, `tests\checkout_api_test.php`, `tests\checkout_http_test.php`, and `node tests\checkout_js_test.js`. Expected: all PASS.

- [ ] **Step 5: Commit**

Run `git add cart-quote-api.php cart.php tests/cart_quote_api_test.php && git commit -m "fix: use canonical server quotes in Cart"`.

### Task 5: Navigation, 404, branding, and UTF-8 contracts

**Files:**
- Create: `tests/user_navigation_contract_test.php`
- Modify: `.htaccess`
- Modify: `footer.php`
- Modify: `about.php`
- Modify: `contact.php`
- Modify: `database/seeds/001_catalog.sql` if not completed in Task 1

**Interfaces:**
- All footer anchors point to real internal routes, meaningful anchors, `mailto:`, or documented external URLs.
- Unknown Apache URLs render the project 404 page, not a generic server page.
- Visible User copy consistently uses Lumenora.

- [ ] **Step 1: Write the failing contract test**

Scan `footer.php` and assert zero `href="#"`; assert `.htaccess` contains `ErrorDocument 404 /Lumenora/404.php`; assert public page source contains no visible `GlowCare` copy; assert known corrected data strings exist in the seed.

- [ ] **Step 2: Run test to verify it fails**

Run: `& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\user_navigation_contract_test.php`

Expected: FAIL on the 15 footer placeholders, old ErrorDocument path, and legacy visible branding.

- [ ] **Step 3: Implement real destinations**

Map Skin Guide to `quiz.php`, Help Center and Shipping & Returns to `contact.php` anchors, Orders & Tracking to `login.php`/`profile.php` flow, and informational links to real About/Contact sections. Remove or replace social placeholders with configured real URLs; never leave a dead `#`. Update `.htaccess` and visible copy while keeping internal `glowcare_*` storage keys for migration compatibility.

- [ ] **Step 4: Run focused route checks and commit**

Run the contract test and curl every public/authenticated/invalid route through Apache. Expected: valid pages 200 or intentional auth 302; invalid URL 404 with Lumenora 404 body. Commit with `git add .htaccess footer.php about.php contact.php tests/user_navigation_contract_test.php && git commit -m "fix: complete User navigation and branding contracts"`.

### Task 6: Replace stale UI contracts and add one browser smoke harness

**Files:**
- Create: `scripts/check_user_ui.js`
- Modify: `scripts/test_homepage_editorial.php`
- Modify: `scripts/test_home_editorial_commerce.php`
- Modify: `scripts/check_home_layout.js`
- Modify: `scripts/check_shop_layout.js`

**Interfaces:**
- Browser scripts use installed `puppeteer-core` rather than unavailable `playwright`.
- Home and Shop contract tests assert the current editorial markup, not removed legacy sections.

- [ ] **Step 1: Write the failing browser/contract assertions**

Run the current scripts and record the expected failures: missing Playwright module and obsolete Home selectors/content. Add the new harness assertions for all catalog-eligible product detail images, scrolling Shop, Cart/Wishlist interaction, search/filter navigation, and unauthenticated Checkout redirect.

- [ ] **Step 2: Implement test harness updates**

Port only the required APIs from Playwright to Puppeteer (`page.goto`, `page.evaluate`, `page.click`, `page.$eval`, response listeners). Update Home contracts to current `.ec-home-*` sections and current hero asset. Keep external CDN `ERR_NETWORK_ACCESS_DENIED` events excluded from local-code failure reporting.

- [ ] **Step 3: Run all UI scripts**

Run `& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_homepage_editorial.php`, `& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_home_catalog.php`, `& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_home_editorial_commerce.php`, `& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_shop_full_edit.php`, `node scripts\check_user_ui.js`, `node scripts\check_home_layout.js`, and `node scripts\check_shop_layout.js`. Expected: all PASS.

- [ ] **Step 4: Commit**

Run `git add scripts tests && git commit -m "test: align User UI contracts with current storefront"`.

### Task 7: Full verification and User release gate

**Files:**
- Modify: `README.md`
- Create: `docs/user-ui-stability-report.md`

- [ ] **Step 1: Run complete verification**

Run PHP lint over every non-vendor PHP file, all existing PHP tests, all new focused tests, all JavaScript tests, all browser scripts, and Apache route/media checks. Expected: zero failures, no missing catalog-eligible media, no stale Cart/Wishlist metadata, and no placeholder footer links.

- [ ] **Step 2: Review the complete output**

Record exact counts for PHP lint files, PHP test files, JS tests, browser cases, visible products, hidden incomplete products, and route statuses. Treat any failure as a blocker; do not claim User stability while a check is red.

- [ ] **Step 3: Document the release gate**

Update README with the new migration and quote endpoint test commands. Write `docs/user-ui-stability-report.md` containing the verification commands, results, known intentional browser-local Cart limitation, and explicit “Admin work may begin” criteria.

- [ ] **Step 4: Commit verification artifacts**

Run `git add README.md docs/user-ui-stability-report.md && git commit -m "docs: record User UI stability verification"`.
