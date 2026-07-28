# Lumenora Home + Shop All Reference Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Implement the approved reference-led Home and Shop All redesign with a database-backed brand rail directly below the Home hero, without changing commerce behavior.

**Architecture:** Keep `index.php` and `shop.php` as server-rendered composition roots. Add one focused catalog helper for unique brands, reuse `partials/product-card.php` for every product module, and contain presentation changes in the existing editorial CSS files. Contract tests will lock section order, real catalog usage, brand-link behavior, responsive selectors, and preserved cart/wishlist hooks.

**Tech Stack:** PHP 8.3, MySQL-backed `getProducts()` with JSON fallback, server-rendered HTML, existing CSS, existing PHP contract tests, Puppeteer browser smoke scripts.

## Global Constraints

- Product names, IDs, prices, sale prices, brands, ratings, sizes, badges, images, links, and cart actions come from `getProducts()` and the existing product-card contract.
- The Home brand block derives unique non-empty brand names from the real catalog and links each brand to the existing Shop All brand filter.
- The approved Home order places the brand block immediately below the hero.
- Preserve filtering, sorting, search, empty states, product links, wishlist controls, `data-action="add-cart"`, cart quote behavior, and checkout behavior.
- Use existing local/licensed editorial assets and the existing placeholder fallback; do not fabricate product media.
- Desktop Home collection tiles and Shop All product cards are four-up; tablet is two-up; mobile is two-up without horizontal overflow.

---

### Task 1: Lock the new Home and Shop All contracts with failing tests

**Files:**
- Modify: `scripts/test_home_editorial_commerce.php`
- Modify: `scripts/test_home_catalog.php`
- Modify: `scripts/test_shop_balanced_luxury.php`

**Interfaces:**
- Consumes: current `index.php`, `shop.php`, and `lib/home_catalog.php` markup/helpers.
- Produces: executable contracts that fail until the reference-led structure is implemented.

- [ ] **Step 1: Add Home section-order assertions**

Add assertions that `index.php` contains `ec-home-brand-rail`, `THE HOUSES WE CURATE`, and `brand=` links, and that the first occurrence of `ec-home-brand-rail` comes after `ec-home-hero` but before `ec-home-skin-goals`.

```php
$heroPosition = strpos($index, 'ec-home-hero');
$brandPosition = strpos($index, 'ec-home-brand-rail');
$goalsPosition = strpos($index, 'ec-home-skin-goals');
assertIvoryHome($brandPosition !== false, 'Home must render the catalog-backed brand rail.');
assertIvoryHome(str_contains($index, 'THE HOUSES WE CURATE'), 'Brand rail needs its approved label.');
assertIvoryHome(str_contains($index, 'brand='), 'Brand rail links must target the Shop All brand filter.');
assertIvoryHome($heroPosition < $brandPosition && $brandPosition < $goalsPosition, 'Brand rail must sit directly below the hero.');
```

- [ ] **Step 2: Add the catalog helper contract**

Require `ecHomeBrandOptions` and verify duplicate/blank brands are removed while display names are preserved.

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
], 'Brand options must be unique, non-empty, and stable.');
```

- [ ] **Step 3: Add Shop All preservation assertions**

Assert the Shop All contract still contains `data-action="add-cart"`, `data-wishlist-toggle`, the four category tabs, the editorial insert, and the dynamic brand count.

- [ ] **Step 4: Run the focused contracts and confirm they fail**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php scripts/test_home_catalog.php
& $php scripts/test_home_editorial_commerce.php
& $php scripts/test_shop_balanced_luxury.php
```

Expected: at least the new brand helper/order assertions fail before implementation.

- [ ] **Step 5: Commit the failing contracts**

```powershell
git add scripts/test_home_catalog.php scripts/test_home_editorial_commerce.php scripts/test_shop_balanced_luxury.php
git commit -m "test: lock reference-led home and shop contracts"
```

### Task 2: Add the deterministic database-backed Home brand helper

**Files:**
- Modify: `lib/home_catalog.php`
- Test: `scripts/test_home_catalog.php`

**Interfaces:**
- Consumes: an array of catalog product rows with an optional `brand` value.
- Produces: `ecHomeBrandOptions(array $products): array<string,string>`, keyed by lowercase brand slug and valued by the first trimmed display name.

- [ ] **Step 1: Implement the helper**

Add this function alongside the existing Home selection helpers:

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

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_home_catalog.php
```

Expected: the brand helper assertions pass; markup assertions remain pending.

- [ ] **Step 3: Commit the helper**

```powershell
git add lib/home_catalog.php scripts/test_home_catalog.php
git commit -m "feat: derive unique home brand options from catalog"
```

### Task 3: Recompose Home around the approved reference order

**Files:**
- Modify: `index.php`
- Modify: `css/home-editorial.css`
- Test: `scripts/test_home_editorial_commerce.php`

**Interfaces:**
- Consumes: `getProducts()`, `ecHomeBrandOptions`, current Home product selectors, and shared product-card partial.
- Produces: hero → brand rail → collection/editorial sections with real catalog-driven brand links and products.

- [ ] **Step 1: Build the brand rail data in `index.php`**

Immediately after `$allProducts = getProducts();`, add:

```php
$brandOptions = ecHomeBrandOptions($allProducts);
```

- [ ] **Step 2: Render the brand rail directly after the hero**

Insert this section between the closing `ec-home-hero` section and `ec-home-skin-goals`:

```php
<section class="ec-home-brand-rail ec-home-shell" aria-labelledby="ec-home-brand-title">
  <p class="ec-home-kicker">THE HOUSES WE CURATE</p>
  <div class="ec-home-brand-rail__row">
    <h2 id="ec-home-brand-title">Independent and established beauty.</h2>
    <a href="shop.php#catalog" class="ec-home-arrow-link">EXPLORE ALL BRANDS <span aria-hidden="true">&rarr;</span></a>
  </div>
  <nav class="ec-home-brand-rail__list" aria-label="Brands we carry">
    <?php foreach ($brandOptions as $brandKey => $brandName): ?>
      <a href="<?php echo ecHomeEsc('shop.php?' . http_build_query(['brands' => [$brandKey]]) . '#catalog'); ?>">
        <?php echo ecHomeEsc($brandName); ?>
      </a>
    <?php endforeach; ?>
  </nav>
</section>
```

- [ ] **Step 3: Align Home content copy and section hierarchy**

Keep existing dynamic metrics and product selectors, but update visible headings/labels to the approved reference language: “Less routine. More ritual.” hero, “Four shelves. Many houses.” collection intro, “Morning Sequence”, “Compositions for the Skin”, “Many houses. One considered edit.”, “Cleanse. Treat. Protect.”, “New & Most Loved”, and “The Lumenora Journal”.

- [ ] **Step 4: Add the brand rail layout rules**

Append one scoped rule group to `css/home-editorial.css` after the current Home overrides:

```css
.editorial-commerce-home .ec-home-brand-rail {
  border-block: 1px solid rgba(34, 30, 24, .16);
  padding-block: 1.7rem;
  margin-block: 0;
}
.editorial-commerce-home .ec-home-brand-rail__row {
  align-items: end;
  display: flex;
  gap: 2rem;
  justify-content: space-between;
}
.editorial-commerce-home .ec-home-brand-rail__row h2 {
  font-family: var(--font-serif, Georgia, serif);
  font-size: clamp(1.5rem, 2.4vw, 2.35rem);
  font-weight: 400;
  margin: 0;
}
.editorial-commerce-home .ec-home-brand-rail__list {
  display: flex;
  gap: clamp(1.2rem, 3vw, 3.25rem);
  margin-top: 1.4rem;
  overflow-x: auto;
  padding-bottom: .3rem;
  scrollbar-width: thin;
}
.editorial-commerce-home .ec-home-brand-rail__list a {
  color: inherit;
  flex: 0 0 auto;
  font-family: var(--font-serif, Georgia, serif);
  font-size: clamp(1rem, 1.7vw, 1.45rem);
  text-decoration: none;
  white-space: nowrap;
}
@media (max-width: 767.98px) {
  .editorial-commerce-home .ec-home-brand-rail__row { align-items: start; flex-direction: column; gap: .8rem; }
  .editorial-commerce-home .ec-home-brand-rail__list { gap: 1.2rem; margin-top: 1rem; }
}
```

- [ ] **Step 5: Run Home contracts and PHP syntax**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l index.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_home_catalog.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_home_editorial_commerce.php
```

Expected: all three commands pass.

- [ ] **Step 6: Commit Home composition**

```powershell
git add index.php css/home-editorial.css lib/home_catalog.php scripts/test_home_catalog.php scripts/test_home_editorial_commerce.php
git commit -m "feat: align home with reference editorial layout"
```

### Task 4: Refine Shop All to the approved catalog reference

**Files:**
- Modify: `shop.php`
- Modify: `partials/product-card.php`
- Modify: `css/editorial-commerce.css`
- Test: `scripts/test_shop_balanced_luxury.php`

**Interfaces:**
- Consumes: existing normalized filters, `filtered_products`, `brandOptions`, and product-card commerce hooks.
- Produces: reference-led Shop All hero, toolbar, four-column desktop grid, database-backed editorial insert, and responsive cards.

- [ ] **Step 1: Keep Shop All dynamic data and correct hero copy**

Retain the current count expressions and filter query state. Update only the static description/labels to mention skin, body, sun, and fragrance, matching the approved reference language; do not hard-code product or brand counts.

- [ ] **Step 2: Preserve real product cards and commerce hooks**

Keep the `include __DIR__ . '/partials/product-card.php';` path and verify the partial retains:

```php
data-action="add-cart"
data-wishlist-toggle
```

Use the existing product fields for brand, name, benefit, size, price, rating, and image.

- [ ] **Step 3: Keep the editorial insert after eight products**

Retain the existing `$hydrationProducts` selection and insert placement after the first eight grid products. The campaign image may be local editorial media, but every curated product tile remains a real catalog row.

- [ ] **Step 4: Add/adjust reference proportions**

Append scoped Shop All rules in `css/editorial-commerce.css` for the supplied reference proportions:

```css
.editorial-commerce-shop .ec-shop-intro { min-height: clamp(24rem, 42vw, 38rem); }
.editorial-commerce-shop .ec-shop-intro__content { padding: clamp(2rem, 6vw, 6.5rem); }
.editorial-commerce-shop .ec-shop-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: clamp(2rem, 3.5vw, 4rem) clamp(1rem, 2vw, 2rem); }
.editorial-commerce-shop .ec-product-card__media { aspect-ratio: 1 / 1; }
.editorial-commerce-shop .ec-product-card__quick-add { border-radius: 0; }
@media (max-width: 991.98px) {
  .editorial-commerce-shop .ec-shop-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
```

- [ ] **Step 5: Run Shop All contracts and PHP syntax**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l shop.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l partials/product-card.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_shop_balanced_luxury.php
```

Expected: all commands pass.

- [ ] **Step 6: Commit Shop All refinement**

```powershell
git add shop.php partials/product-card.php css/editorial-commerce.css scripts/test_shop_balanced_luxury.php
git commit -m "feat: align shop all with reference catalog layout"
```

### Task 5: Run responsive/browser verification and close the loop

**Files:**
- Modify: `scripts/check_home_responsive_parity.js` only if the new brand rail needs a contract update.
- Test: `scripts/test_home_interactions.php`, `scripts/check_user_ui.js`, existing browser smoke scripts.

**Interfaces:**
- Consumes: completed Home and Shop All server-rendered pages.
- Produces: evidence for desktop/tablet/mobile layout, real images, navigation, filtering, wishlist, Quick Add, and zero overflow.

- [ ] **Step 1: Run all PHP and JavaScript contracts**

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
Get-ChildItem tests -Filter *.php | ForEach-Object { & $php $_.FullName; if ($LASTEXITCODE) { throw "Failed: $($_.Name)" } }
Get-ChildItem scripts -Filter test_*.php | ForEach-Object { & $php $_.FullName; if ($LASTEXITCODE) { throw "Failed: $($_.Name)" } }
node tests/storage_sync_test.js
node tests/checkout_js_test.js
```

- [ ] **Step 2: Run the user UI browser harness**

```powershell
node scripts/check_user_ui.js
```

Expected: Home and Shop All load at desktop/mobile sizes with no broken image, runtime, or horizontal-overflow failures.

- [ ] **Step 3: Manually verify brand links and real catalog data**

Open `index.php`, click a brand in the rail, confirm `shop.php?brands[]=...` filters the grid, and confirm every visible product card uses a product ID present in `window.VALID_PRODUCT_IDS`.

- [ ] **Step 4: Capture final screenshots**

Render Home and Shop All at 1440px, 1024px, and 390px. Confirm the brand rail is immediately below the hero, the Shop All campaign follows the product grid, and Quick Add/wishlist controls remain usable.

- [ ] **Step 5: Commit verification-only adjustments**

```powershell
git add scripts/check_home_responsive_parity.js scripts/test_home_interactions.php
git commit -m "test: verify reference-led home and shop responsiveness"
```

