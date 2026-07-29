# Lumenora Reference Parity Pass Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Refine the existing Home and Shop All server-rendered pages to match the approved Lumenora reference mockups while preserving catalog, filtering, cart, wishlist, and Quick Add behavior.

**Architecture:** Keep `index.php` and `shop.php` as composition roots, use `lib/home_catalog.php` for deterministic catalog-derived Home selections and brands, and reuse `partials/product-card.php` for every product card. Contain visual changes in the existing Home and Shop editorial stylesheets, with narrowly scoped header/footer adjustments only if the reference proportions require them.

**Tech Stack:** PHP 8.3, MySQL-backed `getProducts()` with JSON fallback, server-rendered HTML, existing CSS, PHP contract tests, Puppeteer browser checks.

## Global Constraints

- Product names, IDs, prices, sale prices, brands, ratings, sizes, badges, images, links, and cart actions come from `getProducts()` and the existing product-card contract.
- The Home brand block derives unique non-empty brand names from the real catalog and links each brand to the existing Shop All brand filter.
- Preserve filtering, sorting, search, empty states, product links, wishlist controls, `data-action="add-cart"`, cart quote behavior, and checkout behavior.
- Use existing local/licensed editorial assets and the existing placeholder fallback; do not fabricate product media.
- Desktop Home collection tiles and Shop All product cards are four-up; tablet is two-up; mobile is two-up without horizontal overflow.
- The working tree already contains unrelated user changes; stage only files explicitly touched by this plan.

---

### Task 1: Lock the parity contracts before visual edits

**Files:**

- Modify: `scripts/test_home_catalog.php`
- Modify: `scripts/test_home_editorial_commerce.php`
- Modify: `scripts/test_shop_balanced_luxury.php`

**Interfaces:**

- Consumes: current Home/Shop markup and `lib/home_catalog.php`.
- Produces: executable assertions for the approved section order, brand derivation, and preserved commerce hooks.

- [ ] **Step 1: Add the catalog-derived brand contract**

Add this assertion to `scripts/test_home_catalog.php`:

```php
$brands = ecHomeBrandOptions([
    ['brand' => 'Solenne'],
    ['brand' => 'Aurelle Lab'],
    ['brand' => 'solenne'],
    ['brand' => ''],
]);
assertHomeContract($brands === [
    'aurelle lab' => 'Aurelle Lab',
    'solenne' => 'Solenne',
], 'Brand options must be unique, non-empty, stable, and sorted.');
```

- [ ] **Step 2: Add the Home order contract**

Add assertions to `scripts/test_home_editorial_commerce.php` that `ec-home-hero`, `ec-home-brand-rail`, and `ec-home-skin-goals` exist in that order, and that the brand rail includes `THE HOUSES WE CURATE` plus `brand=` links.

- [ ] **Step 3: Add Shop All preservation assertions**

Add assertions to `scripts/test_shop_balanced_luxury.php` for the four category tabs, dynamic product/brand counts, editorial insert, `data-action="add-cart"`, and `data-wishlist-toggle`.

- [ ] **Step 4: Run the focused contracts**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php scripts/test_home_catalog.php
& $php scripts/test_home_editorial_commerce.php
& $php scripts/test_shop_balanced_luxury.php
```

Expected: the new brand/order assertions fail until the implementation tasks are complete.

- [ ] **Step 5: Commit the contract changes**

```powershell
git add scripts/test_home_catalog.php scripts/test_home_editorial_commerce.php scripts/test_shop_balanced_luxury.php
git commit -m "test: lock reference parity home and shop contracts"
```

### Task 2: Make Home brand data deterministic and catalog-backed

**Files:**

- Modify: `lib/home_catalog.php`
- Test: `scripts/test_home_catalog.php`

**Interfaces:**

- Consumes: `array $products` where each row may contain `brand`.
- Produces: `ecHomeBrandOptions(array $products): array<string,string>`, keyed by lowercase brand key and valued by the first trimmed display name.

- [ ] **Step 1: Implement the helper**

Add alongside the existing Home helpers:

```php
function ecHomeBrandOptions(array $products): array {
    $brands = [];
    foreach ($products as $product) {
        $displayName = trim((string) ($product['brand'] ?? ''));
        if ($displayName === '') {
            continue;
        }
        $key = strtolower($displayName);
        if (!isset($brands[$key])) {
            $brands[$key] = $displayName;
        }
    }
    ksort($brands, SORT_NATURAL | SORT_FLAG_CASE);
    return $brands;
}
```

- [ ] **Step 2: Run the helper contract**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_home_catalog.php
```

Expected: brand helper assertions pass.

- [ ] **Step 3: Commit the helper**

```powershell
git add lib/home_catalog.php scripts/test_home_catalog.php
git commit -m "feat: derive Home brands from catalog"
```

### Task 3: Recompose Home to match the reference hierarchy

**Files:**

- Modify: `index.php`
- Modify: `css/home-editorial.css`
- Test: `scripts/test_home_editorial_commerce.php`

**Interfaces:**

- Consumes: `getProducts()`, `ecHomeBrandOptions()`, existing Home selection helpers, and the shared product-card partial.
- Produces: still-life reference hero, brand rail directly under hero, reference section copy/order, and responsive editorial styling.

- [ ] **Step 1: Add brand options to the Home data setup**

Immediately after `$allProducts = getProducts();`, add:

```php
$brandOptions = ecHomeBrandOptions($allProducts);
```

- [ ] **Step 2: Render the brand rail directly below the hero**

Insert a section between the closing `ec-home-hero` and the first collection section:

```php
<section class="ec-home-brand-rail ec-home-shell" aria-labelledby="ec-home-brand-title">
  <div class="ec-home-brand-rail__heading">
    <p class="ec-home-kicker">THE HOUSES WE CURATE</p>
    <h2 id="ec-home-brand-title">Many houses. One considered edit.</h2>
  </div>
  <nav class="ec-home-brand-rail__list" aria-label="Brands we carry">
    <?php foreach ($brandOptions as $brandKey => $brandName): ?>
      <a href="<?php echo ecHomeEsc('shop.php?' . http_build_query(['brands' => [$brandKey]]) . '#catalog'); ?>">
        <?php echo ecHomeEsc($brandName); ?>
      </a>
    <?php endforeach; ?>
    <a class="ec-home-brand-rail__all" href="shop.php#catalog">EXPLORE ALL BRANDS <span aria-hidden="true">&rarr;</span></a>
  </nav>
</section>
```

- [ ] **Step 3: Align visible Home headings with the mockup**

Keep dynamic metrics and product selectors, while using the approved labels “Less routine. More ritual.”, “Four shelves. Many houses.”, “Morning Sequence”, “Compositions for the Skin”, “Many houses. One considered edit.”, “Cleanse. Treat. Protect.”, “New & Most Loved”, and “The Lumenora Journal”.

- [ ] **Step 4: Add the reference visual rules**

Append scoped rules to `css/home-editorial.css` for ivory borders, serif rail heading, horizontally scrollable brand names, still-life hero overlay, four-up collections, and the mobile stacked behavior. Ensure all rules are scoped below the Home page root and include a mobile media query at `max-width: 767.98px`.

- [ ] **Step 5: Run Home syntax and contracts**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l index.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_home_catalog.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_home_editorial_commerce.php
```

Expected: syntax and focused Home contracts pass.

- [ ] **Step 6: Commit the Home pass**

```powershell
git add index.php css/home-editorial.css lib/home_catalog.php scripts/test_home_catalog.php scripts/test_home_editorial_commerce.php
git commit -m "feat: bring Home to reference parity"
```

### Task 4: Recompose Shop All without changing commerce behavior

**Files:**

- Modify: `shop.php`
- Modify: `partials/product-card.php`
- Modify: `css/editorial-commerce.css`
- Test: `scripts/test_shop_balanced_luxury.php`

**Interfaces:**

- Consumes: normalized filter state, `filtered_products`, `brandOptions`, and the existing product-card contract.
- Produces: reference split hero, four-up desktop catalog, preserved toolbar/filter state, editorial campaign insert, and responsive card sizing.

- [ ] **Step 1: Update only static Shop All copy**

Keep dynamic counts and query-state code intact. Update the hero description and labels to the reference wording for skincare, body, sun, and fragrance.

- [ ] **Step 2: Preserve product-card hooks**

Keep the shared partial include and confirm the rendered card still contains:

```php
data-action="add-cart"
data-wishlist-toggle
```

- [ ] **Step 3: Preserve the post-catalog campaign placement**

Keep the existing campaign insert after the first eight rendered products. Use the existing editorial image path and keep all product tiles catalog-backed.

- [ ] **Step 4: Add the reference proportions**

Append scoped Shop All rules to `css/editorial-commerce.css`:

```css
.editorial-commerce-shop .ec-shop-intro {
  min-height: clamp(24rem, 42vw, 38rem);
}
.editorial-commerce-shop .ec-shop-intro__content {
  padding: clamp(2rem, 6vw, 6.5rem);
}
.editorial-commerce-shop .ec-shop-grid {
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: clamp(2rem, 3.5vw, 4rem) clamp(1rem, 2vw, 2rem);
}
.editorial-commerce-shop .ec-product-card__media {
  aspect-ratio: 1 / 1;
}
@media (max-width: 991.98px) {
  .editorial-commerce-shop .ec-shop-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}
```

- [ ] **Step 5: Run Shop All syntax and contract checks**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l shop.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l partials/product-card.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_shop_balanced_luxury.php
```

Expected: all commands pass.

- [ ] **Step 6: Commit the Shop All pass**

```powershell
git add shop.php partials/product-card.php css/editorial-commerce.css scripts/test_shop_balanced_luxury.php
git commit -m "feat: bring Shop All to reference parity"
```

### Task 5: Run full responsive and browser verification

**Files:**

- Modify only if needed: `scripts/check_home_responsive_parity.js`, `scripts/test_home_interactions.php`
- Test: existing PHP and JavaScript test suites plus browser harness.

**Interfaces:**

- Consumes: completed Home and Shop All pages.
- Produces: evidence for desktop/tablet/mobile layout, working navigation/filtering, real images, Quick Add, wishlist, and zero overflow.

- [ ] **Step 1: Run all PHP and JavaScript contracts**

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
Get-ChildItem tests -Filter *.php | ForEach-Object { & $php $_.FullName; if ($LASTEXITCODE) { throw "Failed: $($_.Name)" } }
Get-ChildItem scripts -Filter test_*.php | ForEach-Object { & $php $_.FullName; if ($LASTEXITCODE) { throw "Failed: $($_.Name)" } }
node tests/storage_sync_test.js
node tests/checkout_js_test.js
```

Expected: every command exits successfully.

- [ ] **Step 2: Run the User UI harness**

```powershell
node scripts/check_user_ui.js
```

Expected: no broken-image, runtime-error, or horizontal-overflow failures.

- [ ] **Step 3: Capture the three target viewport sizes**

Render Home and Shop All at 1440px, 1024px, and 390px. Confirm the brand rail sits immediately below the Home hero, the Shop All campaign follows the catalog, and Quick Add/wishlist controls remain usable.

- [ ] **Step 4: Commit verification-only adjustments**

```powershell
git add scripts/check_home_responsive_parity.js scripts/test_home_interactions.php
git commit -m "test: verify reference parity responsive behavior"
```

