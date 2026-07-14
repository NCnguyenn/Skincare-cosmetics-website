# Editorial Commerce Home & Shop All Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Rebuild Lumenora Home and Shop All as a brand-first editorial-commerce experience using the approved Ink + Oxblood system while preserving existing shopping behavior and header structure.

**Architecture:** Keep PHP server rendering and the existing catalog/cart/wishlist contracts. Add one page-scoped stylesheet, reuse one normalized product-card partial across Home and Shop All, and retain the current filter drawer with a server-side Brand filter plus an accessible `#brand-filter` deep link.

**Tech Stack:** PHP 8.3, MySQL-backed catalog through `db.php`, HTML5, scoped CSS, vanilla JavaScript, Bootstrap utilities already present, plain PHP contract tests, Playwright visual checks.

## Global Constraints

- UI and marketing copy remain English.
- Header HTML structure, links, search, cart, wishlist, profile, and responsive menu behavior remain unchanged.
- Page colors are Paper `#F3EEE5`, Paper light `#FFF8EF`, Ink `#171312`, Oxblood `#7D1428`, and Sand `#DED4C8`.
- Keep Cormorant Garamond for display headings and Manrope for UI/body copy.
- Use identifiable catalog/brand product photography; do not add AI-generated campaign imagery.
- Do not add frameworks, animation libraries, API endpoints, schema changes, parallax, auto-carousels, or Quick View.
- Motion lasts 160–220ms and respects `prefers-reduced-motion: reduce`.
- Shop grid is 4 columns wide desktop, 3 laptop/tablet landscape, and 2 mobile.
- Quick Add is hover/`:focus-within` on fine pointers and persistent on coarse pointers.

---

## File structure

- Create `css/editorial-commerce.css`: all scoped tokens, Home layout, Shop layout, shared card, header refinements, responsive and reduced-motion rules.
- Modify `header.php`: identify Home/Shop pages, conditionally load the new stylesheet, and append a page-scoped body class without changing header markup.
- Modify `partials/product-card.php`: normalized brand-first card markup and preserved cart/wishlist hooks.
- Modify `index.php`: seven approved Home sections and product subset selection.
- Modify `shop.php`: Brand filter state, compact catalog intro, sticky toolbar, continuous grid, drawer and empty state.
- Modify `js/main.js`: remove obsolete Home-only initializers and add accessible Brand deep-link handling to the existing filter drawer.
- Modify `scripts/test_homepage_editorial.php`: new Home source contract.
- Modify `scripts/test_shop_full_edit.php`: new Shop/card/source contract.
- Modify `scripts/check_home_layout.js`: new selectors, responsive geometry, image and interaction checks.
- Modify `scripts/check_shop_layout.js`: text intro, 4/3/2 grid, brand hierarchy, drawer and deep-link checks.

---

### Task 1: Scoped theme and shared product card

**Files:**
- Create: `css/editorial-commerce.css`
- Modify: `header.php`
- Modify: `partials/product-card.php`
- Modify: `scripts/test_homepage_editorial.php`
- Modify: `scripts/test_shop_full_edit.php`

**Interfaces:**
- Consumes: `$current_page` from `header.php`; normalized product arrays from `db.php`; existing `data-action="add-cart"` and `data-action="toggle-wish"` event delegation.
- Produces: body class `editorial-commerce-page`; stylesheet `css/editorial-commerce.css`; product-card root `.ec-product-card`; product fields `$product['brand']`, `name`, `price`, `image`, `rating`, `reviews`, `isBestSeller`, and `isNewArrival`.

- [ ] **Step 1: Replace legacy contract expectations with scoped-theme/card expectations**

Add assertions equivalent to:

```php
assertContains($header, "in_array(\$current_page, ['index.php', 'shop.php'], true)", 'Header should scope editorial commerce pages.');
assertContains($header, 'css/editorial-commerce.css', 'Header should load the page stylesheet.');
assertContains($header, 'editorial-commerce-page', 'Header should add the page body class.');

mustContain($card, 'ec-product-card', 'product-card.php');
mustContain($card, "\$product['brand']", 'product-card.php');
mustContain($card, 'data-action="add-cart"', 'product-card.php');
mustContain($card, 'data-action="toggle-wish"', 'product-card.php');
mustNotContain($card, 'qam-quick-view-trigger', 'product-card.php');
```

- [ ] **Step 2: Run contracts and verify failure**

Run:

```powershell
php scripts/test_homepage_editorial.php
php scripts/test_shop_full_edit.php
```

Expected: FAIL because `editorial-commerce.css`, the body class, and `.ec-product-card` do not exist.

- [ ] **Step 3: Add page scoping in `header.php`**

Use this contract before the document head:

```php
$isEditorialCommercePage = in_array($current_page, ['index.php', 'shop.php'], true);
$bodyClasses = 'd-flex flex-column min-h-screen';
if ($isEditorialCommercePage) {
    $bodyClasses .= ' editorial-commerce-page editorial-commerce-' . ($current_page === 'index.php' ? 'home' : 'shop');
}
```

Load the file after `custom.css` only when `$isEditorialCommercePage`, and render `<body class="<?php echo htmlspecialchars($bodyClasses, ENT_QUOTES, 'UTF-8'); ?>">`.

- [ ] **Step 4: Create the scoped CSS foundation**

Start `css/editorial-commerce.css` with:

```css
.editorial-commerce-page {
  --ec-paper: #f3eee5;
  --ec-paper-light: #fff8ef;
  --ec-ink: #171312;
  --ec-oxblood: #7d1428;
  --ec-sand: #ded4c8;
  --ec-muted: rgba(23, 19, 18, 0.68);
  --ec-rule: rgba(23, 19, 18, 0.22);
  background: var(--ec-paper);
  color: var(--ec-ink);
}

.editorial-commerce-page .site-header {
  background: var(--ec-paper-light);
  color: var(--ec-ink);
  border-bottom: 1px solid var(--ec-rule);
}

.editorial-commerce-page .nav-link-custom.active,
.editorial-commerce-page .nav-link-custom:hover,
.editorial-commerce-page .nav-link-custom:focus-visible {
  color: var(--ec-oxblood);
}
```

- [ ] **Step 5: Normalize `partials/product-card.php`**

Escape product fields once, render brand before name, preserve wishlist/cart attributes, and use this hierarchy:

```php
$pbrand = htmlspecialchars(trim((string) ($product['brand'] ?? '')), ENT_QUOTES, 'UTF-8');
$previews = (int) ($product['reviews'] ?? 0);
?>
<article class="ec-product-card" data-product-card>
  <div class="ec-product-card__media">
    <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="ec-product-card__image-link">
      <img src="<?php echo $pimage; ?>" alt="<?php echo $pname; ?>" width="480" height="600" loading="lazy" decoding="async">
    </a>
    <!-- existing wishlist button with unchanged data attributes -->
    <!-- NEW/BEST SELLER badge when corresponding data is true -->
    <!-- existing add-cart data attributes on .ec-product-card__quick-add -->
  </div>
  <div class="ec-product-card__copy">
    <?php if ($pbrand !== ''): ?><p class="ec-product-card__brand"><?php echo $pbrand; ?></p><?php endif; ?>
    <h3 class="ec-product-card__name"><a href="product.php?id=<?php echo urlencode($product['id']); ?>"><?php echo $pname; ?></a></h3>
    <p class="ec-product-card__price">$<?php echo number_format((float) $product['price'], 2); ?></p>
    <?php if ((float) ($product['rating'] ?? 0) > 0 && $previews > 0): ?>
      <p class="ec-product-card__rating" aria-label="<?php echo $prating; ?> out of 5 from <?php echo $previews; ?> reviews">★ <?php echo $prating; ?> <span>(<?php echo $previews; ?>)</span></p>
    <?php endif; ?>
  </div>
</article>
```

- [ ] **Step 6: Add shared card CSS and pointer behavior**

Use a 4:5 media field, no card border/shadow/radius, `:focus-within` Quick Add visibility, and a coarse-pointer override:

```css
.ec-product-card { min-width: 0; }
.ec-product-card__media { position: relative; aspect-ratio: 4 / 5; overflow: hidden; background: var(--ec-sand); }
.ec-product-card__media img { width: 100%; height: 100%; object-fit: cover; transition: transform 200ms ease; }
.ec-product-card__quick-add { position: absolute; inset: auto 0 0; min-height: 44px; opacity: 0; transform: translateY(100%); transition: opacity 180ms ease, transform 180ms ease; }
.ec-product-card:hover .ec-product-card__quick-add,
.ec-product-card:focus-within .ec-product-card__quick-add { opacity: 1; transform: translateY(0); }
.ec-product-card__brand { margin: 0.85rem 0 0; font: 700 0.69rem/1.2 var(--font-body); letter-spacing: 0.14em; text-transform: uppercase; }
.ec-product-card__name { margin: 0.35rem 0 0; font: 500 1.1rem/1.16 var(--font-display); }
@media (hover: none), (pointer: coarse) {
  .ec-product-card__quick-add { position: static; opacity: 1; transform: none; }
}
@media (prefers-reduced-motion: reduce) {
  .ec-product-card__media img, .ec-product-card__quick-add { transition: none; }
}
```

- [ ] **Step 7: Run contracts and lint**

Run:

```powershell
php -l header.php
php -l partials/product-card.php
php scripts/test_homepage_editorial.php
php scripts/test_shop_full_edit.php
```

Expected: all commands PASS.

- [ ] **Step 8: Commit**

```powershell
git add header.php partials/product-card.php css/editorial-commerce.css scripts/test_homepage_editorial.php scripts/test_shop_full_edit.php
git commit -m "feat(ui): add editorial commerce foundation"
```

---

### Task 2: Rebuild Home as seven editorial-commerce sections

**Files:**
- Modify: `index.php`
- Modify: `css/editorial-commerce.css`
- Modify: `js/main.js`
- Modify: `scripts/test_homepage_editorial.php`
- Modify: `scripts/check_home_layout.js`

**Interfaces:**
- Consumes: `getProducts()`, `getNewArrivals(4)`, `getBestSellers(4)`, `getProductsByIds(array $ids)`, and the shared `partials/product-card.php`.
- Produces: `.ec-home`, `.ec-home-hero`, `.ec-standard`, `.ec-new`, `.ec-feature`, `.ec-best`, `.ec-categories`, `.ec-newsletter`; no legacy conveyor, parallax, review, folio, or Quick View markup.

- [ ] **Step 1: Write the new Home source contract**

Require the seven section markers in order and ban legacy markers:

```php
$required = ['ec-home-hero', 'Beauty worth knowing.', 'ec-standard', 'ec-new', 'ec-feature', 'ec-best', 'ec-categories', 'ec-newsletter'];
$banned = ['qam-folio', 'qam-pull-quote', 'qam-best-conveyor', 'quickViewModal', 'The Quiet Ritual Issue', 'Customer Reviews'];
```

Update the order check to match the seven `.ec-*` section roots. Update `scripts/check_home_layout.js` selectors to `.ec-new .ec-product-card` and `.ec-best .ec-product-card`, and assert `.ec-home-hero` copy/media do not overlap at 1440, 900, and 390 widths.

- [ ] **Step 2: Run the Home contract and verify failure**

Run `php scripts/test_homepage_editorial.php`.

Expected: FAIL with missing `ec-home-hero`.

- [ ] **Step 3: Replace Home data preparation**

Use deterministic catalog subsets:

```php
$allProducts = getProducts();
$newProducts = getNewArrivals(4);
$bestProducts = getBestSellers(4);
$heroProduct = $newProducts[0] ?? $bestProducts[0] ?? $allProducts[0] ?? null;
$featureProducts = getProductsByIds([
    'The-Ordinary-Niacinamide-10%',
    'Vitamin-C-15%-Brightening-Ampoule',
    'Mugwort-Calming-Cream',
]);

function ecFillProductSelection(array $preferred, array $catalog, int $limit): array {
    $selected = [];
    $seen = [];
    foreach (array_merge($preferred, $catalog) as $product) {
        $id = (string) ($product['id'] ?? '');
        if ($id === '' || isset($seen[$id])) continue;
        $seen[$id] = true;
        $selected[] = $product;
        if (count($selected) === $limit) break;
    }
    return $selected;
}

$newProducts = ecFillProductSelection($newProducts, $allProducts, 4);
$bestProducts = ecFillProductSelection($bestProducts, $allProducts, 4);
```

If `$heroProduct` is null, render the same hero copy with an empty `.ec-home-hero__media` using the Sand background and no broken `<img>`.

- [ ] **Step 4: Replace Home markup**

Render exactly:

```php
<main class="ec-home">
  <section class="ec-home-hero">...</section>
  <section class="ec-standard">...</section>
  <section class="ec-new">...</section>
  <section class="ec-feature">...</section>
  <section class="ec-best">...</section>
  <section class="ec-categories">...</section>
  <section class="ec-newsletter">...</section>
</main>
```

Hero CTA targets are `shop.php` and `shop.php#brand-filter`. Use product brand/name as the image credit. Category links are `shop.php?categories%5B0%5D=skincare`, `bodycare`, and `suncare`.

- [ ] **Step 5: Add Home CSS**

Implement the approved ratios and responsive grid with these structural rules, then fill typography/spacing from the tokens in Task 1:

```css
.ec-home-hero { display: grid; grid-template-columns: 41% 59%; min-height: min(760px, calc(100vh - 150px)); border-bottom: 1px solid var(--ec-rule); }
.ec-home-hero__copy { display: flex; flex-direction: column; justify-content: flex-end; padding: clamp(2rem, 5vw, 5.5rem); }
.ec-home-hero__title { max-width: 8ch; font: 500 clamp(3.4rem, 6vw, 7.5rem)/0.88 var(--font-display); letter-spacing: -0.045em; }
.ec-home-hero__media img { width: 100%; height: 100%; object-fit: cover; }
.ec-standard { display: grid; grid-template-columns: repeat(3, 1fr); border-bottom: 1px solid var(--ec-rule); }
.ec-standard__item { padding: 1.4rem; border-right: 1px solid var(--ec-rule); }
.ec-product-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: clamp(1rem, 2vw, 2rem); }
.ec-feature { display: grid; grid-template-columns: 58% 42%; background: var(--ec-oxblood); color: var(--ec-paper-light); }
.ec-category-grid { display: grid; grid-template-columns: 1.25fr 1fr 1fr; }
@media (max-width: 991.98px) { .ec-product-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (max-width: 767.98px) {
  .ec-home-hero, .ec-feature { grid-template-columns: 1fr; }
  .ec-home-hero__media { min-height: 58vh; }
  .ec-standard { grid-template-columns: 1fr; }
  .ec-product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .ec-category-grid { grid-template-columns: 1fr; }
}
```

- [ ] **Step 6: Remove obsolete Home initializers from `js/main.js`**

Delete these calls from app initialization and their now-unused functions when no other page references them:

```js
initEditorialConveyor();
initHomeQuickView();
initHomeConveyorToggle();
initHomeHeroParallax();
```

Keep shared reveal, cart, wishlist, header, search, and back-to-top behavior.

- [ ] **Step 7: Run Home tests and lint**

Run:

```powershell
php -l index.php
php scripts/test_homepage_editorial.php
node --check js/main.js
node scripts/check_home_layout.js
```

Expected: contract PASS, syntax PASS, and Playwright prints `Home layout checks passed.`

- [ ] **Step 8: Commit**

```powershell
git add index.php css/editorial-commerce.css js/main.js scripts/test_homepage_editorial.php scripts/check_home_layout.js
git commit -m "feat(ui): rebuild home editorial commerce layout"
```

---

### Task 3: Add Brand filtering and rebuild Shop All product index

**Files:**
- Modify: `shop.php`
- Modify: `css/editorial-commerce.css`
- Modify: `js/main.js`
- Modify: `scripts/test_shop_full_edit.php`
- Modify: `scripts/check_shop_layout.js`

**Interfaces:**
- Consumes: `getProducts()`, existing category/type/skin/price/search/sort query parameters, shared product card, existing filter drawer initializer.
- Produces: `brands[]` query parameter, `$brandOptions`, `$selected_brands`, Brand active tags, `#brand-filter` deep-link behavior, `.ec-shop-grid` continuous catalog.

- [ ] **Step 1: Write failing Shop contracts**

Require:

```php
foreach (['ec-shop', 'THE COMPLETE SELECTION', 'ec-shop-toolbar', 'ec-shop-grid', 'brands[]', 'brand-filter', '$selected_brands'] as $needle) {
    mustContain($shop, $needle, 'shop.php');
}
foreach (['qam-shop-hero', 'qam-shop-chapter', 'groupProductsByChapter', 'shop-all-cover.webp'] as $needle) {
    mustNotContain($shop, $needle, 'shop.php');
}
```

Update Playwright checks to count first-row `.ec-product-card` elements: 4 at 1440, 3 at 900, and 2 at 390. Assert every rendered card with a non-empty catalog brand displays `.ec-product-card__brand` before `.ec-product-card__name`.

- [ ] **Step 2: Run Shop contract and verify failure**

Run `php scripts/test_shop_full_edit.php`.

Expected: FAIL with missing `ec-shop` or `$selected_brands`.

- [ ] **Step 3: Derive and normalize Brand options**

Immediately after `$all_products = getProducts()` derive:

```php
$brandOptions = [];
foreach ($all_products as $product) {
    $brand = trim((string) ($product['brand'] ?? ''));
    if ($brand === '') continue;
    $brandOptions[strtolower($brand)] = $brand;
}
natcasesort($brandOptions);
$selected_brands = normalizeShopValues($_GET['brands'] ?? [], array_keys($brandOptions));
$_GET['brands'] = $selected_brands;
```

Filter candidates by comparing `strtolower(trim($product['brand']))` to `$selected_brands`; include brand in the search haystack. Extend `getActiveFilterTags()` with Brand inputs and removable `brands` links.

Use this exact filtering/tag logic:

```php
if (!empty($selected_brands)) {
    $all_products = array_values(array_filter($all_products, function (array $product) use ($selected_brands): bool {
        return in_array(strtolower(trim((string) ($product['brand'] ?? ''))), $selected_brands, true);
    }));
}

foreach ($selected_brands as $brandKey) {
    if (isset($brandOptions[$brandKey])) {
        $tags[] = [
            'label' => 'Brand: ' . $brandOptions[$brandKey],
            'href' => buildShopUrl([], ['brands' => $brandKey]),
        ];
    }
}
```

Update the `getActiveFilterTags()` signature to accept `array $brands` and `array $brandOptions` before category arguments, and pass `$selected_brands` / `$brandOptions` at the call site.

- [ ] **Step 4: Replace Shop markup**

Render a text-only `.ec-shop-intro`, sticky `.ec-shop-toolbar`, active filter tags, one `.ec-shop-grid`, and the existing drawer shell. Add a Brand `<details id="brand-filter">` as the first filter group with inputs named `brands[]`.

Use the empty state:

```html
<h2>No products match these filters.</h2>
<p>Remove a filter or clear all filters to return to the full selection.</p>
<a href="shop.php">CLEAR FILTERS</a>
```

- [ ] **Step 5: Add Brand deep-link behavior**

Change `openDrawer()` to accept an optional focus target, then add:

```js
function openBrandFilterFromHash() {
  if (window.location.hash !== '#brand-filter') return;
  const brandGroup = document.getElementById('brand-filter');
  if (!(brandGroup instanceof HTMLDetailsElement)) return;
  brandGroup.open = true;
  openDrawer(brandGroup.querySelector('summary'));
}

openBrandFilterFromHash();
window.addEventListener('hashchange', openBrandFilterFromHash);
```

`openDrawer(focusTarget)` sets focus to `focusTarget` when supplied, otherwise the close button.

- [ ] **Step 6: Add Shop CSS**

Implement compact intro, sticky toolbar, 4/3/2 grid, active state, and drawer geometry with:

```css
.ec-shop-intro { display: grid; grid-template-columns: 1fr auto; align-items: end; padding: clamp(2.5rem, 6vw, 6.5rem) clamp(1rem, 4vw, 4.5rem) 2rem; border-bottom: 1px solid var(--ec-rule); }
.ec-shop-toolbar { position: sticky; top: var(--header-height, 96px); z-index: 20; display: flex; justify-content: space-between; background: var(--ec-paper); border-bottom: 1px solid var(--ec-rule); }
.ec-shop-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: clamp(1rem, 2vw, 2rem); padding: clamp(1rem, 4vw, 4.5rem); }
.ec-shop-tab.is-active { color: var(--ec-oxblood); border-bottom: 2px solid var(--ec-oxblood); }
.qam-filter-drawer-panel { width: min(440px, 100vw); background: var(--ec-paper-light); }
.ec-active-filters { display: flex; flex-wrap: wrap; gap: 0.5rem; padding-inline: clamp(1rem, 4vw, 4.5rem); }
@media (max-width: 991.98px) { .ec-shop-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (max-width: 767.98px) {
  .ec-shop-intro { grid-template-columns: 1fr; }
  .ec-shop-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.8rem; }
  .qam-filter-drawer-panel { width: 100vw; }
}
```

- [ ] **Step 7: Run Shop tests and lint**

Run:

```powershell
php -l shop.php
php scripts/test_shop_full_edit.php
node --check js/main.js
node scripts/check_shop_layout.js
```

Expected: all syntax/contracts PASS and Playwright prints `Shop layout checks passed.`

- [ ] **Step 8: Commit**

```powershell
git add shop.php css/editorial-commerce.css js/main.js scripts/test_shop_full_edit.php scripts/check_shop_layout.js
git commit -m "feat(ui): rebuild shop all product index"
```

---

### Task 4: Cross-page regression and visual QA

**Files:**
- Modify if verification finds a defect: `css/editorial-commerce.css`, `index.php`, `shop.php`, `partials/product-card.php`, `js/main.js`
- Test: all modified scripts plus existing authentication/commerce tests

**Interfaces:**
- Consumes: completed Home, Shop, header, card, and drawer behavior.
- Produces: verified desktop/tablet/mobile screenshots in ignored `.tmp/`; clean worktree-ready implementation.

- [ ] **Step 1: Run PHP syntax on all touched PHP files**

```powershell
php -l header.php
php -l index.php
php -l shop.php
php -l partials/product-card.php
```

Expected: `No syntax errors detected` for each file.

- [ ] **Step 2: Run structural and JavaScript checks**

```powershell
php scripts/test_homepage_editorial.php
php scripts/test_shop_full_edit.php
node --check js/main.js
```

Expected: both contracts PASS and Node exits 0.

- [ ] **Step 3: Run visual browser checks**

Start the approved PHP development server at `127.0.0.1:8088`, then run:

```powershell
node scripts/check_home_layout.js
node scripts/check_shop_layout.js
```

Expected: no horizontal overflow, console/page errors, failed local requests, image/copy overlap, or grid-count failures; screenshots are written to `.tmp/`.

- [ ] **Step 4: Run existing regression tests**

```powershell
Get-ChildItem tests -Filter '*_test.php' | ForEach-Object { php $_.FullName }
node tests/checkout_js_test.js
```

Expected: every test exits 0.

- [ ] **Step 5: Inspect screenshots and correct only observed defects**

Review Home and Shop screenshots at 1440, 900, and 390 widths. Corrections are limited to scoped editorial CSS/markup; do not refactor unrelated pages.

- [ ] **Step 6: Re-run the failing command and the full visual pair after any correction**

Expected: all commands return PASS after the correction.

- [ ] **Step 7: Commit verified polish if Task 4 changed files**

```powershell
git add css/editorial-commerce.css index.php shop.php partials/product-card.php js/main.js scripts/check_home_layout.js scripts/check_shop_layout.js
git commit -m "fix(ui): polish editorial commerce responsiveness"
```

If verification required no file changes, do not create an empty commit.
