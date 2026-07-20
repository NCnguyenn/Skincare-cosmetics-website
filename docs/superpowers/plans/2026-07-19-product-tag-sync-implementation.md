# Product Tag Synchronization Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add one optional canonical product tag that Admin controls and every User product presentation renders consistently.

**Architecture:** `products.display_tag_code` is a nullable foreign key to a small extensible `product_tags` lookup. The PHP catalog exposes one nullable `{code,label}` tag object to both server templates and `window.PRODUCT_MAP`; shared PHP and JavaScript renderers keep all surfaces consistent.

**Tech Stack:** PHP 8.3, MySQL 8, vanilla JavaScript/CommonJS-compatible browser helpers, HTML/CSS, existing PHP/Node contract tests.

## Global Constraints

- Each product has exactly one of `NEW`, `SALE`, `BEST_SELLER`, or no tag.
- Admin assigns tags manually; `SALE` never changes or derives from price.
- `NEW` and `BEST_SELLER` are the only sources for their existing catalog grouping and sorting behavior.
- Untagged products emit no tag markup and reserve no tag space.
- Tag presentation must appear on Home, Shop, Product Detail, Related Products, Article products, Wishlist, Quiz, and Recently Viewed.
- Preserve existing User/Admin behavior outside product tags.

---

### Task 1: Canonical tag schema and catalog contract

**Files:**
- Create: `database/migrations/008_product_tags.sql`
- Modify: `database/migrations/002_catalog.sql`
- Modify: `database/seeds/001_catalog.sql`
- Modify: `README.md`
- Modify: `db.php`
- Modify: `lib/home_catalog.php`
- Modify: `shop.php`
- Create: `tests/product_tag_migration_test.php`
- Modify: `tests/catalog_visibility_test.php`
- Modify: `scripts/test_home_catalog.php`

**Interfaces:**
- Produces: nullable product field `tag: ?array{code:string,label:string}`.
- Produces: `product_tags(code,label,is_active,sort_order)` and `products.display_tag_code`.
- Removes: runtime reliance on `isNewArrival`, `isBestSeller`, `is_new_arrival`, and `is_best_seller`.

- [ ] **Step 1: Write failing migration and catalog tests**

```php
$columns = $db->query('SHOW COLUMNS FROM products')->fetchAll(PDO::FETCH_COLUMN);
tagAssert(in_array('display_tag_code', $columns, true), 'products must expose display_tag_code.');
tagAssert(!in_array('is_new_arrival', $columns, true), 'Legacy New flag must be removed.');
tagAssert(!in_array('is_best_seller', $columns, true), 'Legacy Best Seller flag must be removed.');

$tag = getProductById($knownId)['tag'] ?? null;
tagAssert($tag === null || array_keys($tag) === ['code', 'label'], 'Catalog tag shape must be canonical.');
```

- [ ] **Step 2: Run tests to verify they fail**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\product_tag_migration_test.php
```

Expected: FAIL because `display_tag_code` and `product_tags` do not exist.

- [ ] **Step 3: Add the forward-compatible schema and upgrade migration**

Define the canonical base schema in `002_catalog.sql` and an idempotent upgrade in `008_product_tags.sql`:

```sql
CREATE TABLE IF NOT EXISTS product_tags (
    code VARCHAR(32) PRIMARY KEY,
    label VARCHAR(64) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO product_tags (code, label, is_active, sort_order) VALUES
('NEW', 'NEW', 1, 10), ('SALE', 'SALE', 1, 20), ('BEST_SELLER', 'BEST SELLER', 1, 30)
ON DUPLICATE KEY UPDATE label=VALUES(label), sort_order=VALUES(sort_order);

ALTER TABLE products
    ADD COLUMN display_tag_code VARCHAR(32) NULL,
    ADD CONSTRAINT fk_products_display_tag
        FOREIGN KEY (display_tag_code) REFERENCES product_tags(code)
        ON UPDATE CASCADE ON DELETE RESTRICT;
```

The upgrade migration uses `information_schema` plus prepared `ALTER` statements so it can add/backfill the field on an existing database, prefer `NEW` when both flags are set, then drop both legacy columns. The canonical base schema already contains only `display_tag_code`.

- [ ] **Step 4: Convert catalog seeds and application queries**

Seed each product with `display_tag_code` instead of two booleans. Update `db.php` to join the lookup and normalize:

```php
'tag' => $row['display_tag_code'] === null ? null : [
    'code' => (string) $row['display_tag_code'],
    'label' => (string) $row['display_tag_label'],
],
```

Use `($product['tag']['code'] ?? null) === 'NEW'` and `=== 'BEST_SELLER'` in catalog helpers and Shop sorting.

- [ ] **Step 5: Apply migration and run focused tests**

Run:

```powershell
Get-Content database\migrations\008_product_tags.sql -Raw | mysql -u root lumenora
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\product_tag_migration_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\catalog_visibility_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_home_catalog.php
```

Expected: all commands print `PASS`.

- [ ] **Step 6: Commit**

```powershell
git add database/migrations/002_catalog.sql database/migrations/008_product_tags.sql database/seeds/001_catalog.sql README.md db.php lib/home_catalog.php shop.php tests/product_tag_migration_test.php tests/catalog_visibility_test.php scripts/test_home_catalog.php
git commit -m "feat: add canonical product tags"
```

### Task 2: Admin assignment and visibility

**Files:**
- Modify: `lib/admin_catalog_service.php`
- Modify: `admin/product-edit.php`
- Modify: `admin/products.php`
- Modify: `css/admin.css`
- Modify: `tests/admin_catalog_test.php`
- Modify: `tests/admin_catalog_http_test.php`

**Interfaces:**
- Consumes: `product_tags` and `products.display_tag_code` from Task 1.
- Produces: `adminListProductTags(PDO $db, ?string $currentCode = null): array`.
- Produces: normalized Admin field `display_tag_code: ?string`.

- [ ] **Step 1: Extend Admin tests first**

Add assertions that create with `NEW`, update to `SALE`, clear to `NULL`, reject unknown/inactive new assignments, retain an already assigned inactive tag, expose list label/code, and include the tag in audit snapshots.

```php
$input['display_tag_code'] = 'NEW';
$created = adminSaveProduct($db, null, $input, $actorId);
adminCatalogAssert($created['data']['display_tag_code'] === 'NEW', 'Admin must persist NEW.');

$invalid = $input;
$invalid['display_tag_code'] = 'FORGED';
adminCatalogAssert(isset(adminSaveProduct($db, null, $invalid, $actorId)['errors']['display_tag_code']), 'Unknown tags must fail.');
```

- [ ] **Step 2: Run Admin tests to verify failure**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\admin_catalog_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\admin_catalog_http_test.php
```

Expected: FAIL because the service/editor do not expose `display_tag_code`.

- [ ] **Step 3: Implement Admin service validation and persistence**

Normalize empty input to `null`; accept an active code or the unchanged inactive code already on the edited product. Add the field to insert/update statements and return tag label/code from product lists.

```php
function adminListProductTags(PDO $db, ?string $currentCode = null): array {
    $statement = $db->prepare(
        'SELECT code, label, is_active, sort_order FROM product_tags
         WHERE is_active = 1 OR code = ? ORDER BY sort_order, label'
    );
    $statement->execute([$currentCode]);
    return $statement->fetchAll();
}
```

- [ ] **Step 4: Replace Admin checkboxes with a select and add list chip**

```php
<select name="display_tag_code">
  <option value="">No tag</option>
  <?php foreach ($productTags as $tag): ?>
    <option value="<?php echo $adminEscape($tag['code']); ?>"><?php echo $adminEscape($tag['label']); ?></option>
  <?php endforeach; ?>
</select>
```

Add a dedicated Tag table column and `.admin-product-tag` chip style.

- [ ] **Step 5: Run Admin tests and commit**

Run the two focused Admin tests; expect `PASS`.

```powershell
git add lib/admin_catalog_service.php admin/product-edit.php admin/products.php css/admin.css tests/admin_catalog_test.php tests/admin_catalog_http_test.php
git commit -m "feat: manage product tags in Admin"
```

### Task 3: Shared PHP tag presentation

**Files:**
- Create: `partials/product-tag.php`
- Modify: `partials/product-card.php`
- Modify: `css/custom.css`
- Modify: `css/editorial-commerce.css`
- Modify: `index.php`
- Modify: `product.php`
- Modify: `article.php`
- Create: `tests/product_tag_render_test.php`
- Modify: `tests/home_product_contract_test.php`
- Modify: `scripts/test_homepage_editorial.php`
- Modify: `scripts/test_shop_full_edit.php`

**Interfaces:**
- Consumes: `$product['tag']`.
- Produces: `.product-tag.product-tag--<safe-code>` markup or an empty string.

- [ ] **Step 1: Write failing renderer and surface contracts**

Render the partial with valid, null, and malformed tags and assert escaped output, safe modifier names, and no markup for invalid input. Add source/HTML assertions for each server-rendered surface.

- [ ] **Step 2: Run focused contracts to verify failure**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\product_tag_render_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\home_product_contract_test.php
```

Expected: FAIL because the shared renderer does not exist.

- [ ] **Step 3: Build the partial and global styling**

```php
$tag = is_array($product['tag'] ?? null) ? $product['tag'] : null;
$tagCode = strtoupper(trim((string) ($tag['code'] ?? '')));
$tagLabel = trim((string) ($tag['label'] ?? ''));
if ($tagLabel !== '' && preg_match('/^[A-Z][A-Z0-9_]{1,31}$/', $tagCode)):
```

Render `.product-tag` at the media top-left. Put cross-page styles in `custom.css`; remove the obsolete card-specific badge rules from `editorial-commerce.css`.

- [ ] **Step 4: Wire every PHP-rendered surface**

Use the partial in the shared Home/Shop card, Product Detail primary media, related-product media, and Article product media. Remove `$suppressProductBadge` and the old boolean badge fallback.

- [ ] **Step 5: Run focused PHP contracts and commit**

Run the renderer, Home, homepage editorial, and Shop contract tests; expect `PASS`.

```powershell
git add partials/product-tag.php partials/product-card.php css/custom.css css/editorial-commerce.css index.php product.php article.php tests/product_tag_render_test.php tests/home_product_contract_test.php scripts/test_homepage_editorial.php scripts/test_shop_full_edit.php
git commit -m "feat: render product tags across PHP surfaces"
```

### Task 4: JavaScript-rendered tag presentation

**Files:**
- Create: `js/product-tags.js`
- Modify: `footer.php`
- Modify: `wishlist.php`
- Modify: `quiz.php`
- Modify: `product.php`
- Create: `tests/product_tag_js_test.js`
- Modify: `tests/storage_sync_test.js`

**Interfaces:**
- Consumes: product `tag: {code,label}|null` from `window.PRODUCT_MAP`.
- Produces: `LumenoraProductTags.render(tag): string`.

- [ ] **Step 1: Write failing JavaScript renderer tests**

```js
const { render } = require('../js/product-tags.js');
assert.strictEqual(render(null), '');
assert(render({ code: 'SALE', label: 'SALE' }).includes('product-tag--sale'));
assert(!render({ code: 'BAD CODE', label: '<img>' }).includes('<img>'));
```

Add source contracts requiring Wishlist, Quiz, and Recently Viewed to call the helper with the canonical product tag.

- [ ] **Step 2: Run Node tests to verify failure**

Run: `node tests/product_tag_js_test.js`

Expected: FAIL because `js/product-tags.js` does not exist.

- [ ] **Step 3: Implement and load the UMD-style renderer**

Mirror `storage.js` browser/CommonJS structure. Validate code with `/^[A-Z][A-Z0-9_]{1,31}$/`, escape label HTML, and return an empty string for invalid data. Load it before page scripts and `main.js`.

- [ ] **Step 4: Add tags to dynamic cards**

Insert `${window.LumenoraProductTags.render(product.tag)}` inside a positioned media wrapper in Wishlist, Quiz, and Recently Viewed. These products come from `PRODUCT_MAP`, so Admin changes are reflected on reload without persisting tag snapshots.

- [ ] **Step 5: Run Node tests and commit**

Run:

```powershell
node tests\product_tag_js_test.js
node tests\storage_sync_test.js
```

Expected: both print `PASS`.

```powershell
git add js/product-tags.js footer.php wishlist.php quiz.php product.php tests/product_tag_js_test.js tests/storage_sync_test.js
git commit -m "feat: sync tags in dynamic product cards"
```

### Task 5: Full regression and visual verification

**Files:**
- Modify if required by discovered regression: only files already listed above.
- Verify: `tests/*.php`, `scripts/test_*.php`, Node tests, browser smoke checks.

**Interfaces:**
- Consumes: completed Tasks 1–4.
- Produces: verified User/Admin release candidate.

- [ ] **Step 1: Run all PHP and Node tests**

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
Get-ChildItem tests -Filter *.php | ForEach-Object { & $php $_.FullName; if ($LASTEXITCODE) { throw "Failed: $($_.Name)" } }
Get-ChildItem scripts -Filter test_*.php | ForEach-Object { & $php $_.FullName; if ($LASTEXITCODE) { throw "Failed: $($_.Name)" } }
node tests\storage_sync_test.js
node tests\checkout_js_test.js
node tests\product_tag_js_test.js
```

Expected: every test reports `PASS` and the command exits 0.

- [ ] **Step 2: Run User/Admin browser smoke checks**

Run:

```powershell
node scripts\check_user_ui.js
node scripts\check_admin_ui.js
```

Expected: both checks exit 0 with no console/page errors.

- [ ] **Step 3: Verify tag assignment end to end**

Assign `NEW`, `SALE`, `BEST_SELLER`, and `No tag` to controlled fixtures through Admin. Confirm consistent text/placement on desktop and mobile for every scoped surface, no empty tag markup for untagged products, and no collision with wishlist controls.

- [ ] **Step 4: Check repository state and final commit**

```powershell
git diff --check
git status --short
```

Commit only required regression corrections with `fix: complete product tag integration`.
