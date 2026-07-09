# Shop Editorial Catalog Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Redesign `shop.php` into an editorial catalog that visually continues the Quiet Art Magazine home page while keeping search, category, formula type, price, sort, cart, wishlist, and legacy URL entry points functional.

**Architecture:** Keep catalog state server-rendered with GET parameters, because the existing PHP shop already filters and sorts from URL state. Use data-aware filters: Category, Formula Type, and Max Price are visible because `products.json` has useful data for them; legacy `skinType` URLs remain supported but are not the primary visible filter because all current products are `All Skin Types`. Use separate desktop and mobile GET forms with unique input IDs to avoid duplicated form controls and broken submissions.

**Tech Stack:** PHP templates, `products.json` via `db.php`, Bootstrap already loaded by `header.php`, FontAwesome, custom CSS in `css/custom.css`, vanilla JavaScript in `js/main.js`, project-local PHP smoke tests.

## Global Constraints

- Do not modify `products.json`, `db.php`, `header.php`, or `footer.php` for this redesign.
- Do not remove existing URL entry points: `?category=skincare`, `?categories[]=skincare`, `?type=cleansers`, `?types[]=cleansers`, `?skinType=dry`, `?skinTypes[]=dry`, `?search=toner`, `?maxPrice=50`, and `?sort=price_low`.
- Visible filters are Category, Formula Type, and Max Price. Do not expose Dry/Oily/Combination/Sensitive as primary filters until product data contains those values.
- Preserve cart and wishlist hooks exactly: `data-action="add-cart"` and `data-action="toggle-wish"`.
- Preserve product image/name navigation to `product.php?id=...`.
- Do not duplicate HTML IDs between desktop and mobile controls.
- Do not create a hidden form that owns visible checkbox inputs. Use real GET forms with unique controls and shared state-preserving hidden inputs.
- Because `header.php` already opens `<main class="flex-grow-1">` and `footer.php` closes it, `shop.php` should use `<div class="qam-shop">`, not another `<main>`.
- Keep CSS scoped through `.qam-shop` or shared `:where(.qam-home, .qam-shop)` selectors so Home and Shop editorial cards stay consistent.
- Existing broad smoke tests may currently fail for unrelated Home/header work. The Shop implementation gate is the new `scripts/test_shop_editorial.php` plus PHP lint for changed PHP files.

---

## File Structure

- Create: `scripts/test_shop_editorial.php`
  - Owns static and rendered smoke coverage for the Shop editorial catalog contract.
- Modify: `shop.php`
  - Owns catalog state normalization, filtering, active tag URL generation, editorial notes, forms, and product grid markup.
- Modify: `partials/product-card.php`
  - Owns reusable editorial product card markup with safe defaults.
- Modify: `css/custom.css`
  - Owns shared editorial card hooks and Shop-specific layout, filters, drawer, and empty state.
- Modify: `js/main.js`
  - Owns progressive-enhancement behavior for filter dropdowns, mobile drawer, range labels, and keyboard dismissal.

---

### Task 1: Shop Editorial Contract Test

**Files:**
- Create: `scripts/test_shop_editorial.php`

**Interfaces:**
- Consumes: Existing PHP templates and `products.json`.
- Produces: A runnable smoke test command for all later tasks.

- [ ] **Step 1: Create the failing test**

Create `scripts/test_shop_editorial.php` with this content:

```php
<?php

$root = dirname(__DIR__);
$files = [
    'shop' => $root . '/shop.php',
    'card' => $root . '/partials/product-card.php',
    'css' => $root . '/css/custom.css',
    'js' => $root . '/js/main.js',
    'products' => $root . '/products.json',
];

foreach ($files as $label => $path) {
    if (!is_file($path)) {
        fwrite(STDERR, "FAIL: Missing required file for $label: $path\n");
        exit(1);
    }
}

$shop = file_get_contents($files['shop']);
$card = file_get_contents($files['card']);
$css = file_get_contents($files['css']);
$js = file_get_contents($files['js']);
$products = json_decode(file_get_contents($files['products']), true);

function assertContains($haystack, $needle, $message) {
    if (strpos($haystack, $needle) === false) {
        fwrite(STDERR, "FAIL: $message\nMissing: $needle\n");
        exit(1);
    }
}

function assertNotContains($haystack, $needle, $message) {
    if (strpos($haystack, $needle) !== false) {
        fwrite(STDERR, "FAIL: $message\nUnexpected: $needle\n");
        exit(1);
    }
}

function failWith($message) {
    fwrite(STDERR, "FAIL: $message\n");
    exit(1);
}

if (!is_array($products) || count($products) < 1) {
    failWith('products.json should decode to a non-empty product array.');
}

$skinTypeCounts = [];
$typeCounts = [];
$categoryCounts = [];
foreach ($products as $product) {
    $skinTypeCounts[$product['skinType'] ?? '(none)'] = ($skinTypeCounts[$product['skinType'] ?? '(none)'] ?? 0) + 1;
    $typeCounts[$product['type'] ?? '(none)'] = ($typeCounts[$product['type'] ?? '(none)'] ?? 0) + 1;
    $categoryCounts[$product['category'] ?? '(none)'] = ($categoryCounts[$product['category'] ?? '(none)'] ?? 0) + 1;
}

if (($skinTypeCounts['All Skin Types'] ?? 0) !== count($products)) {
    failWith('Current implementation plan assumes all products are All Skin Types; update the plan/test if product data changes.');
}

foreach (['Skincare', 'Bodycare', 'Suncare'] as $category) {
    if (($categoryCounts[$category] ?? 0) < 1) {
        failWith("Catalog should include category data for $category.");
    }
}

foreach (['Cleansers', 'Toners', 'Serums', 'Moisturizers', 'Masks', 'Sunscreens'] as $type) {
    if (($typeCounts[$type] ?? 0) < 1) {
        failWith("Catalog should include formula type data for $type.");
    }
}

$requiredShopStrings = [
    '$categoryOptions',
    '$typeOptions',
    '$selected_types',
    'normalizeShopValues',
    'buildShopUrl',
    'getActiveFilterTags',
    'qam-shop',
    'The Full Shelf',
    'Formula Type',
    'name="types[]"',
    'desktop-cat-skincare',
    'mobile-cat-skincare',
    'desktop-type-cleansers',
    'mobile-type-cleansers',
    'shopSortForm',
    'shopFilterForm',
    'shopMobileFilterForm',
    'qam-shop-grid',
    'partials/product-card.php',
];

foreach ($requiredShopStrings as $needle) {
    assertContains($shop, $needle, "shop.php should include editorial catalog contract string.");
}

$bannedShopStrings = [
    'id="cat-skincare"',
    'id="skin-dry"',
    'Skin Type: Dry',
    '<main class="qam-shop"',
];

foreach ($bannedShopStrings as $needle) {
    assertNotContains($shop, $needle, "shop.php should avoid the old or unsafe catalog pattern.");
}

$requiredCardStrings = [
    '$cardIndex',
    '$shopNotes',
    '$cardKickerParts',
    'qam-product-desc',
    'data-action="add-cart"',
    'data-action="toggle-wish"',
];

foreach ($requiredCardStrings as $needle) {
    assertContains($card, $needle, "product-card.php should support the editorial card contract.");
}

$requiredCssStrings = [
    '.qam-shop',
    '.qam-shop-header',
    '.qam-shop-form',
    '.qam-filter-bar',
    '.qam-filter-dropdown',
    '.qam-filter-drawer',
    '.qam-shop-grid',
    '.qam-equal-card-grid',
    '.qam-product-desc',
    '.qam-price-row',
    '.qam-add-cart-full-btn',
    '.qam-wishlist-overlay',
    '[data-theme="dark"] .qam-shop',
];

foreach ($requiredCssStrings as $needle) {
    assertContains($css, $needle, "css/custom.css should include Shop editorial styling hook.");
}

$requiredJsStrings = [
    'initShopFilters',
    'qam-filter-trigger',
    'qam-filter-drawer',
    'qam-filter-overlay',
    'shopMobileFilterForm',
];

foreach ($requiredJsStrings as $needle) {
    assertContains($js, $needle, "js/main.js should include Shop filter behavior.");
}

$oldCwd = getcwd();
chdir($root);
$_SERVER['PHP_SELF'] = 'shop.php';
$_GET = [];
$sessionPath = $root . '/.tmp/sessions';
if (!is_dir($sessionPath) && !mkdir($sessionPath, 0777, true)) {
    failWith('Could not create test session directory.');
}
ini_set('session.save_path', $sessionPath);

ob_start();
include $files['shop'];
$html = ob_get_clean();
if ($oldCwd !== false) {
    chdir($oldCwd);
}

foreach ([
    'class="qam-shop"',
    'The Full Shelf',
    'Every formula, one quiet catalog.',
    'Formula Type',
    'SHOWING',
    'data-action="add-cart"',
    'data-action="toggle-wish"',
    'shop.php?id=',
] as $needle) {
    if ($needle === 'shop.php?id=') {
        assertNotContains($html, $needle, 'Rendered product links should point to product.php, not shop.php.');
        continue;
    }
    assertContains($html, $needle, "Rendered Shop HTML should include $needle.");
}

assertContains($html, 'product.php?id=', 'Rendered product links should point to product detail pages.');

echo "PASS: Shop editorial catalog contract is in place.\n";
```

- [ ] **Step 2: Run the test to verify it fails before implementation**

Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_shop_editorial.php
```

Expected: `FAIL` because the current `shop.php`, CSS, JS, and partial do not yet include the new contract strings.

- [ ] **Step 3: Commit the failing test**

Run:

```powershell
git add scripts/test_shop_editorial.php
git commit -m "test: add shop editorial catalog contract"
```

Expected: commit succeeds if the working tree is in a committable state. If the Codex app manages branch state, stage the file and report the suggested commit message instead of forcing branch changes.

---

### Task 2: Server-Side Catalog State Model

**Files:**
- Modify: `shop.php`
- Test: `scripts/test_shop_editorial.php`

**Interfaces:**
- Consumes: `getProducts()`, `getProductById()`, `getIdsByCategory()`, `getIdsByType()`, `getIdsBySkinType()` from `db.php`.
- Produces: `$filtered_products`, `$categoryOptions`, `$typeOptions`, `$selected_categories`, `$selected_types`, `$selected_skinTypes`, `$max_price`, `$sort_by`, `$search_query`, `buildShopUrl(array $overrides = [], array $remove = []): string`, and `getActiveFilterTags(...): array`.

- [ ] **Step 1: Update the PHP state block**

In `shop.php`, keep the first three lines:

```php
<?php
require_once 'db.php';
require_once 'header.php';
```

Replace the current filtering/sorting block between those lines and the first closing `?>` with this state model:

```php
// Retrieve all products
$all_products = getProducts();
$filtered_products = [];

$categoryOptions = [
    'skincare' => 'Skincare',
    'bodycare' => 'Bodycare',
    'suncare' => 'Suncare',
];

$typeOptions = [
    'cleansers' => 'Cleansers',
    'toners' => 'Toners',
    'serums' => 'Serums',
    'moisturizers' => 'Moisturizers',
    'masks' => 'Masks',
    'sunscreens' => 'Sunscreens',
];

$legacySkinTypeOptions = [
    'all' => 'All Skin Types',
    'dry' => 'Dry',
    'oily' => 'Oily',
    'combination' => 'Combination',
    'sensitive' => 'Sensitive',
    'dull' => 'Dull Skin',
];

function normalizeShopValues($value, array $allowedKeys) {
    $values = is_array($value) ? $value : [$value];
    $normalized = [];
    foreach ($values as $item) {
        $key = strtolower(trim((string) $item));
        if ($key !== '' && in_array($key, $allowedKeys, true) && !in_array($key, $normalized, true)) {
            $normalized[] = $key;
        }
    }
    return $normalized;
}

function addShopValue(array $values, $value, array $allowedKeys) {
    $key = strtolower(trim((string) $value));
    if ($key !== '' && in_array($key, $allowedKeys, true) && !in_array($key, $values, true)) {
        $values[] = $key;
    }
    return $values;
}

$selected_categories = normalizeShopValues($_GET['categories'] ?? [], array_keys($categoryOptions));
if (!empty($_GET['category'])) {
    $selected_categories = addShopValue($selected_categories, $_GET['category'], array_keys($categoryOptions));
}

$selected_types = normalizeShopValues($_GET['types'] ?? [], array_keys($typeOptions));
if (!empty($_GET['type'])) {
    $selected_types = addShopValue($selected_types, $_GET['type'], array_keys($typeOptions));
}

$selected_skinTypes = normalizeShopValues($_GET['skinTypes'] ?? [], array_keys($legacySkinTypeOptions));
if (!empty($_GET['skinType'])) {
    $selected_skinTypes = addShopValue($selected_skinTypes, $_GET['skinType'], array_keys($legacySkinTypeOptions));
}

$raw_max_price = isset($_GET['maxPrice']) ? (float) $_GET['maxPrice'] : 150.0;
$max_price = max(0, min(150, $raw_max_price));

$allowedSorts = ['best', 'price_low', 'price_high', 'new'];
$sort_by = isset($_GET['sort']) && in_array($_GET['sort'], $allowedSorts, true) ? $_GET['sort'] : 'best';
$search_query = isset($_GET['search']) ? trim(strtolower((string) $_GET['search'])) : '';

$candidate_ids = array_column($all_products, 'id');

if (!empty($selected_categories)) {
    $cat_ids = [];
    foreach ($selected_categories as $cat) {
        $cat_ids = array_merge($cat_ids, getIdsByCategory($categoryOptions[$cat]));
    }
    $candidate_ids = array_intersect($candidate_ids, array_unique($cat_ids));
}

if (!empty($selected_types)) {
    $type_ids = [];
    foreach ($selected_types as $type) {
        $type_ids = array_merge($type_ids, getIdsByType($typeOptions[$type]));
    }
    $candidate_ids = array_intersect($candidate_ids, array_unique($type_ids));
}

if (!empty($selected_skinTypes) && !in_array('all', $selected_skinTypes, true)) {
    $skin_ids = [];
    foreach ($selected_skinTypes as $skinType) {
        if (!isset($legacySkinTypeOptions[$skinType])) {
            continue;
        }
        $skin_ids = array_merge($skin_ids, getIdsBySkinType($legacySkinTypeOptions[$skinType]));
    }

    // Products marked All Skin Types are compatible with any legacy skin-type link.
    $skin_ids = array_merge($skin_ids, getIdsBySkinType('All Skin Types'));
    $candidate_ids = array_intersect($candidate_ids, array_unique($skin_ids));
}

foreach ($candidate_ids as $id) {
    $product = getProductById($id);
    if (!$product) {
        continue;
    }

    if ((float) $product['price'] > $max_price) {
        continue;
    }

    if ($search_query !== '') {
        $searchable = strtolower(
            ($product['name'] ?? '') . ' ' .
            ($product['description'] ?? '') . ' ' .
            ($product['category'] ?? '') . ' ' .
            ($product['type'] ?? '')
        );
        if (strpos($searchable, $search_query) === false) {
            continue;
        }
    }

    $filtered_products[] = $product;
}

if ($sort_by === 'price_low') {
    usort($filtered_products, function($a, $b) {
        return (float) $a['price'] <=> (float) $b['price'];
    });
} elseif ($sort_by === 'price_high') {
    usort($filtered_products, function($a, $b) {
        return (float) $b['price'] <=> (float) $a['price'];
    });
} elseif ($sort_by === 'new') {
    usort($filtered_products, function($a, $b) {
        return (int) ($b['isNewArrival'] ?? false) <=> (int) ($a['isNewArrival'] ?? false);
    });
}

function buildShopUrl(array $overrides = [], array $remove = []) {
    $params = $_GET;

    foreach ($remove as $key => $value) {
        if (!array_key_exists($key, $params)) {
            continue;
        }
        if ($value === true) {
            unset($params[$key]);
            continue;
        }
        $values = is_array($params[$key]) ? $params[$key] : [$params[$key]];
        $params[$key] = array_values(array_filter($values, function($item) use ($value) {
            return strtolower((string) $item) !== strtolower((string) $value);
        }));
        if (empty($params[$key])) {
            unset($params[$key]);
        }
    }

    foreach ($overrides as $key => $value) {
        if ($value === null || $value === '' || $value === []) {
            unset($params[$key]);
        } else {
            $params[$key] = $value;
        }
    }

    $query = http_build_query($params);
    return 'shop.php' . ($query !== '' ? '?' . $query : '');
}

function getActiveFilterTags(array $categories, array $types, array $skinTypes, $maxPrice, $searchQuery, array $categoryOptions, array $typeOptions, array $legacySkinTypeOptions) {
    $tags = [];
    foreach ($categories as $category) {
        $tags[] = ['label' => 'Category: ' . $categoryOptions[$category], 'href' => buildShopUrl([], ['categories' => $category, 'category' => true])];
    }
    foreach ($types as $type) {
        $tags[] = ['label' => 'Formula: ' . $typeOptions[$type], 'href' => buildShopUrl([], ['types' => $type, 'type' => true])];
    }
    foreach ($skinTypes as $skinType) {
        if ($skinType !== 'all' && isset($legacySkinTypeOptions[$skinType])) {
            $tags[] = ['label' => 'Compatible: ' . $legacySkinTypeOptions[$skinType], 'href' => buildShopUrl([], ['skinTypes' => $skinType, 'skinType' => true])];
        }
    }
    if ((float) $maxPrice < 150.0) {
        $tags[] = ['label' => 'Under: $' . number_format((float) $maxPrice, 0), 'href' => buildShopUrl(['maxPrice' => null])];
    }
    if ($searchQuery !== '') {
        $tags[] = ['label' => 'Search: ' . $searchQuery, 'href' => buildShopUrl(['search' => null])];
    }
    return $tags;
}

$activeFilterTags = getActiveFilterTags(
    $selected_categories,
    $selected_types,
    $selected_skinTypes,
    $max_price,
    $search_query,
    $categoryOptions,
    $typeOptions,
    $legacySkinTypeOptions
);

$shopNotes = [
    'Bamboo-Ultra-Hydrating-Toner' => 'A fluid veil for skin that wants water, not weight.',
    'Rice-Water-Bright' => 'A soft cleanse that leaves the surface calm and clear.',
    'Mugwort-Calming-Cream' => 'A quiet cream for days when the barrier asks for less.',
    'Green-Tea-Deep-Cleansing' => 'A fresh reset with a polished, never-stripped finish.',
    'Body-Lotion-Lavender-Patchouli' => 'Body care with the hush of linen and warm skin.',
    'Birch-Moisturizing-Soothing-Gel' => 'A cool seal of comfort for light-catching skin.',
    'Vitamin-C-15%-Brightening-Ampoule' => 'A brightening ampoule for dull mornings and uneven-looking tone.',
    'Snail-Mucin-96%-Repair-Essence' => 'A cushiony essence for bounce, barrier comfort, and post-cleanse glow.',
    'Invisible-Shield-Daily-UV-Sunscreen-SPF-50' => 'Weightless daily SPF for summer light, city glare, and polished bare skin.',
    'Mineral-Sport-Protection-Sunscreen-SPF-50' => 'A mineral shield made for outdoor days without a heavy finish.',
    'Volcanic-Sea-Clay-Detox-Masque' => 'A clay edit for texture, pores, and Sunday stillness.',
];
```

- [ ] **Step 2: Run syntax check**

Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l shop.php
```

Expected: `No syntax errors detected in shop.php`.

- [ ] **Step 3: Run the Shop contract test**

Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_shop_editorial.php
```

Expected: still `FAIL`, but the failure should move past the state-model strings and point to missing markup/CSS/JS/card work.

---

### Task 3: Editorial Product Card Partial

**Files:**
- Modify: `partials/product-card.php`
- Test: `scripts/test_shop_editorial.php`

**Interfaces:**
- Consumes: `$product`, optional `$productCardColClass`, optional `$cardIndex`, optional `$shopNotes`.
- Produces: A card with stable cart/wishlist data attributes, editorial kicker, description, price, and CTA.

- [ ] **Step 1: Replace `partials/product-card.php` with safe-default card markup**

Use this complete content:

```php
<?php
$productCardColClass = $productCardColClass ?? 'col';
$cardIndex = $cardIndex ?? null;
$shopNotes = isset($shopNotes) && is_array($shopNotes) ? $shopNotes : [];
$editorialDescription = $shopNotes[$product['id']] ?? ($product['description'] ?? 'A composed essential for the edited routine.');

$cardKickerParts = [];
if ($cardIndex !== null && $cardIndex !== '') {
    $cardKickerParts[] = $cardIndex;
}
if (!empty($product['category'])) {
    $cardKickerParts[] = $product['category'];
}
if (!empty($product['type'])) {
    $cardKickerParts[] = $product['type'];
}
$cardKicker = implode(' / ', $cardKickerParts);
?>

<div class="<?php echo htmlspecialchars($productCardColClass, ENT_QUOTES, 'UTF-8'); ?> product-card-col">
  <article class="qam-gallery-card reveal">
    <div class="qam-image-wrapper">
      <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-gallery-image">
        <img
          src="<?php echo htmlspecialchars($product['image']); ?>"
          alt="<?php echo htmlspecialchars($product['name']); ?>"
          width="420"
          height="520"
          loading="lazy"
        />
      </a>
      <button
        data-wishlist-id="<?php echo htmlspecialchars($product['id']); ?>"
        data-action="toggle-wish"
        data-id="<?php echo htmlspecialchars($product['id']); ?>"
        data-name="<?php echo htmlspecialchars($product['name']); ?>"
        data-price="<?php echo htmlspecialchars($product['price']); ?>"
        data-image="<?php echo htmlspecialchars($product['image']); ?>"
        class="wishlist-btn qam-icon-button qam-wishlist-overlay"
        type="button"
        aria-label="Add <?php echo htmlspecialchars($product['name']); ?> to wishlist"
      >
        <i class="fa-regular fa-heart"></i>
      </button>
    </div>

    <div class="qam-gallery-copy">
      <span class="qam-category-label">
        <?php echo htmlspecialchars($cardKicker); ?>
      </span>

      <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-product-name">
        <?php echo htmlspecialchars($product['name']); ?>
      </a>

      <p class="qam-product-desc"><?php echo htmlspecialchars($editorialDescription); ?></p>

      <div class="qam-price-row">
        <strong>$<?php echo number_format((float) $product['price'], 2); ?></strong>
      </div>

      <button
        data-action="add-cart"
        data-id="<?php echo htmlspecialchars($product['id']); ?>"
        data-name="<?php echo htmlspecialchars($product['name']); ?>"
        data-price="<?php echo htmlspecialchars($product['price']); ?>"
        data-image="<?php echo htmlspecialchars($product['image']); ?>"
        class="qam-add-cart-full-btn"
        type="button"
      >
        ADD TO CART
      </button>
    </div>
  </article>
</div>

<?php
unset($productCardColClass, $cardIndex, $editorialDescription, $cardKickerParts, $cardKicker);
?>
```

- [ ] **Step 2: Run syntax check**

Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l partials\product-card.php
```

Expected: `No syntax errors detected in partials\product-card.php`.

- [ ] **Step 3: Run the Shop contract test**

Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_shop_editorial.php
```

Expected: still `FAIL`, but no card-contract failure remains.

---

### Task 4: Shop Markup With State-Preserving Forms

**Files:**
- Modify: `shop.php`
- Test: `scripts/test_shop_editorial.php`

**Interfaces:**
- Consumes: Variables and helpers from Task 2, partial from Task 3.
- Produces: `.qam-shop`, `shopSortForm`, `shopFilterForm`, `shopMobileFilterForm`, active tags, product grid, and empty state.

- [ ] **Step 1: Replace the old Bootstrap sidebar markup**

In `shop.php`, replace the current HTML from the first line after the PHP closing tag through the line before `require_once 'footer.php';` with this structure. Keep the PHP loops exactly as shown so desktop and mobile controls have unique IDs.

```php
<div class="qam-shop">
  <section class="qam-shop-header reveal" aria-labelledby="qam-shop-title">
    <span class="qam-issue-kicker">The Full Shelf</span>
    <h1 id="qam-shop-title">Every formula, one quiet catalog.</h1>
    <p>Browse the complete Lumenora catalog by category, formula type, price, or search.</p>

    <div class="qam-shop-control-row">
      <div class="qam-shop-count">
        SHOWING <strong><?php echo count($filtered_products); ?></strong> PRODUCTS
      </div>

      <form id="shopSortForm" class="qam-shop-sort-form" action="shop.php" method="GET">
        <?php foreach ($selected_categories as $value): ?>
          <input type="hidden" name="categories[]" value="<?php echo htmlspecialchars($value); ?>">
        <?php endforeach; ?>
        <?php foreach ($selected_types as $value): ?>
          <input type="hidden" name="types[]" value="<?php echo htmlspecialchars($value); ?>">
        <?php endforeach; ?>
        <?php foreach ($selected_skinTypes as $value): ?>
          <input type="hidden" name="skinTypes[]" value="<?php echo htmlspecialchars($value); ?>">
        <?php endforeach; ?>
        <?php if ($search_query !== ''): ?>
          <input type="hidden" name="search" value="<?php echo htmlspecialchars($search_query); ?>">
        <?php endif; ?>
        <input type="hidden" name="maxPrice" value="<?php echo htmlspecialchars((string) $max_price); ?>">
        <label for="shop-sort" class="visually-hidden">Sort products</label>
        <select id="shop-sort" name="sort" class="qam-shop-sort" onchange="this.form.submit()">
          <option value="best" <?php echo $sort_by === 'best' ? 'selected' : ''; ?>>Best Sellers</option>
          <option value="price_low" <?php echo $sort_by === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
          <option value="price_high" <?php echo $sort_by === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
          <option value="new" <?php echo $sort_by === 'new' ? 'selected' : ''; ?>>New Arrivals</option>
        </select>
      </form>
    </div>
  </section>

  <form id="shopFilterForm" class="qam-shop-form qam-filter-bar" action="shop.php" method="GET">
    <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort_by); ?>">
    <?php if ($search_query !== ''): ?>
      <input type="hidden" name="search" value="<?php echo htmlspecialchars($search_query); ?>">
    <?php endif; ?>
    <?php foreach ($selected_skinTypes as $value): ?>
      <input type="hidden" name="skinTypes[]" value="<?php echo htmlspecialchars($value); ?>">
    <?php endforeach; ?>

    <div class="qam-filter-group">
      <div class="qam-filter-menu">
        <button class="qam-filter-trigger" type="button" aria-expanded="false">Category</button>
        <div class="qam-filter-dropdown">
          <?php foreach ($categoryOptions as $key => $label): ?>
            <label class="qam-filter-checkbox" for="desktop-cat-<?php echo htmlspecialchars($key); ?>">
              <input id="desktop-cat-<?php echo htmlspecialchars($key); ?>" type="checkbox" name="categories[]" value="<?php echo htmlspecialchars($key); ?>" <?php echo in_array($key, $selected_categories, true) ? 'checked' : ''; ?> onchange="this.form.submit()">
              <span><?php echo htmlspecialchars($label); ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="qam-filter-menu">
        <button class="qam-filter-trigger" type="button" aria-expanded="false">Formula Type</button>
        <div class="qam-filter-dropdown">
          <?php foreach ($typeOptions as $key => $label): ?>
            <label class="qam-filter-checkbox" for="desktop-type-<?php echo htmlspecialchars($key); ?>">
              <input id="desktop-type-<?php echo htmlspecialchars($key); ?>" type="checkbox" name="types[]" value="<?php echo htmlspecialchars($key); ?>" <?php echo in_array($key, $selected_types, true) ? 'checked' : ''; ?> onchange="this.form.submit()">
              <span><?php echo htmlspecialchars($label); ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="qam-filter-menu qam-price-filter">
        <button class="qam-filter-trigger" type="button" aria-expanded="false">Under: $<?php echo number_format((float) $max_price, 0); ?></button>
        <div class="qam-filter-dropdown">
          <label for="desktop-max-price" class="qam-range-label">Max price <span data-price-output>$<?php echo number_format((float) $max_price, 0); ?></span></label>
          <input id="desktop-max-price" class="qam-filter-slider" type="range" name="maxPrice" min="0" max="150" step="1" value="<?php echo htmlspecialchars((string) $max_price); ?>" data-price-range onchange="this.form.submit()">
        </div>
      </div>
    </div>

    <a class="qam-filter-clear" href="shop.php">Clear All</a>
  </form>

  <?php if (!empty($activeFilterTags)): ?>
    <div class="qam-filter-tags" aria-label="Active filters">
      <?php foreach ($activeFilterTags as $tag): ?>
        <a class="qam-filter-tag" href="<?php echo htmlspecialchars($tag['href']); ?>">
          <?php echo htmlspecialchars($tag['label']); ?> <span aria-hidden="true">x</span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="qam-mobile-filter-shell">
    <button class="qam-refine-btn" type="button" aria-controls="qam-filter-drawer" aria-expanded="false">Refine Filters</button>
  </div>

  <div class="qam-filter-overlay" hidden></div>
  <aside id="qam-filter-drawer" class="qam-filter-drawer" aria-hidden="true" aria-label="Filter products">
    <form id="shopMobileFilterForm" action="shop.php" method="GET">
      <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort_by); ?>">
      <?php if ($search_query !== ''): ?>
        <input type="hidden" name="search" value="<?php echo htmlspecialchars($search_query); ?>">
      <?php endif; ?>
      <?php foreach ($selected_skinTypes as $value): ?>
        <input type="hidden" name="skinTypes[]" value="<?php echo htmlspecialchars($value); ?>">
      <?php endforeach; ?>

      <div class="qam-filter-drawer-header">
        <strong>Refine</strong>
        <button class="qam-filter-drawer-close" type="button" aria-label="Close filters">x</button>
      </div>

      <div class="qam-filter-drawer-body">
        <fieldset class="qam-filter-fieldset">
          <legend>Category</legend>
          <?php foreach ($categoryOptions as $key => $label): ?>
            <label class="qam-filter-checkbox" for="mobile-cat-<?php echo htmlspecialchars($key); ?>">
              <input id="mobile-cat-<?php echo htmlspecialchars($key); ?>" type="checkbox" name="categories[]" value="<?php echo htmlspecialchars($key); ?>" <?php echo in_array($key, $selected_categories, true) ? 'checked' : ''; ?>>
              <span><?php echo htmlspecialchars($label); ?></span>
            </label>
          <?php endforeach; ?>
        </fieldset>

        <fieldset class="qam-filter-fieldset">
          <legend>Formula Type</legend>
          <?php foreach ($typeOptions as $key => $label): ?>
            <label class="qam-filter-checkbox" for="mobile-type-<?php echo htmlspecialchars($key); ?>">
              <input id="mobile-type-<?php echo htmlspecialchars($key); ?>" type="checkbox" name="types[]" value="<?php echo htmlspecialchars($key); ?>" <?php echo in_array($key, $selected_types, true) ? 'checked' : ''; ?>>
              <span><?php echo htmlspecialchars($label); ?></span>
            </label>
          <?php endforeach; ?>
        </fieldset>

        <fieldset class="qam-filter-fieldset">
          <legend>Max Price</legend>
          <label for="mobile-max-price" class="qam-range-label">Under <span data-price-output>$<?php echo number_format((float) $max_price, 0); ?></span></label>
          <input id="mobile-max-price" class="qam-filter-slider" type="range" name="maxPrice" min="0" max="150" step="1" value="<?php echo htmlspecialchars((string) $max_price); ?>" data-price-range>
        </fieldset>
      </div>

      <div class="qam-filter-drawer-footer">
        <button class="qam-add-cart-full-btn" type="submit">Apply Filters</button>
      </div>
    </form>
  </aside>

  <section class="qam-shop-products" aria-label="Product catalog">
    <?php if (empty($filtered_products)): ?>
      <div class="qam-shop-empty reveal">
        <span class="qam-issue-kicker">No Results</span>
        <h2>No formulas matched this edit.</h2>
        <p>Try adjusting your filters or browse the full catalog.</p>
        <a href="shop.php" class="qam-link-primary">Reset & Browse All</a>
      </div>
    <?php else: ?>
      <div class="qam-shop-grid qam-equal-card-grid reveal-stagger">
        <?php foreach ($filtered_products as $loop_index => $product): ?>
          <?php
            $productCardColClass = 'qam-shop-card-cell';
            $cardIndex = str_pad((string) ($loop_index + 1), 2, '0', STR_PAD_LEFT);
            include 'partials/product-card.php';
          ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</div>
```

- [ ] **Step 2: Run syntax check**

Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l shop.php
```

Expected: `No syntax errors detected in shop.php`.

- [ ] **Step 3: Run the Shop contract test**

Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_shop_editorial.php
```

Expected: still `FAIL`, but only CSS/JS contract failures should remain.

---

### Task 5: Shared Editorial Card CSS and Shop Layout CSS

**Files:**
- Modify: `css/custom.css`
- Test: `scripts/test_shop_editorial.php`

**Interfaces:**
- Consumes: Markup from Tasks 3 and 4.
- Produces: Styled, responsive editorial catalog and shared product-card hooks used by both Home and Shop.

- [ ] **Step 1: Add shared card hooks**

In `css/custom.css`, after the existing `.qam-gallery-copy` rules and before dark-mode QAM rules, add shared selectors for both Home and Shop:

```css
:where(.qam-home, .qam-shop) .qam-equal-card-grid {
  grid-auto-rows: 1fr;
  align-items: stretch;
}

:where(.qam-home, .qam-shop) .qam-gallery-card {
  display: flex;
  flex-direction: column;
  height: 100%;
  overflow: hidden;
  border: 1px solid var(--qam-rule);
  border-radius: 6px;
  background:
    linear-gradient(180deg, rgba(255, 255, 255, 0.52), rgba(255, 250, 242, 0.84)),
    var(--qam-paper);
  transition: box-shadow var(--dur-normal) var(--ease-spring), transform var(--dur-normal) var(--ease-spring);
}

:where(.qam-home, .qam-shop) .qam-gallery-card:hover,
:where(.qam-home, .qam-shop) .qam-gallery-card:focus-within {
  box-shadow: 0 16px 48px -12px rgba(23, 20, 17, 0.14);
  transform: translateY(-3px);
}

:where(.qam-home, .qam-shop) .qam-image-wrapper {
  position: relative;
  overflow: hidden;
}

:where(.qam-home, .qam-shop) .qam-wishlist-overlay {
  position: absolute;
  top: 0.85rem;
  right: 0.85rem;
  z-index: 2;
  background: rgba(255, 250, 242, 0.82);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
}

:where(.qam-home, .qam-shop) .qam-gallery-copy {
  display: flex;
  flex: 1;
  flex-direction: column;
  min-height: 284px;
  padding: 1.25rem 1.35rem 1.5rem;
}

:where(.qam-home, .qam-shop) .qam-category-label {
  display: -webkit-box;
  margin: 0 0 0.6rem;
  overflow: hidden;
  color: var(--qam-clay);
  font-size: 0.62rem;
  font-weight: 800;
  letter-spacing: 0.18em;
  line-height: 1.45;
  text-transform: uppercase;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 2;
}

:where(.qam-home, .qam-shop) .qam-product-desc {
  display: -webkit-box;
  margin: 0.75rem 0 0;
  overflow: hidden;
  color: var(--qam-muted);
  font-size: 0.76rem;
  line-height: 1.5;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 3;
}

:where(.qam-home, .qam-shop) .qam-price-row {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin-top: auto;
  padding-top: 1rem;
}

:where(.qam-home, .qam-shop) .qam-price-row strong {
  color: var(--qam-ink);
  font-size: 0.92rem;
  font-weight: 800;
}

:where(.qam-home, .qam-shop) .qam-add-cart-full-btn {
  width: 100%;
  min-height: 44px;
  margin-top: 1rem;
  border: 1px solid var(--qam-ink);
  background: var(--qam-ink);
  color: var(--qam-paper);
  font-family: var(--font-body);
  font-size: 0.68rem;
  font-weight: 700;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  transition: background var(--dur-normal) var(--ease-spring), border-color var(--dur-normal) var(--ease-spring), transform var(--dur-normal) var(--ease-spring);
}

:where(.qam-home, .qam-shop) .qam-add-cart-full-btn:hover {
  border-color: var(--qam-clay);
  background: var(--qam-clay);
  transform: translateY(-1px);
}
```

- [ ] **Step 2: Add Shop-specific CSS**

Append this section before `/* 23. ACCESSIBILITY, DARK MODE FORM OVERRIDES & REDUCED MOTION */`. If that section number already exists, name the new comment `/* 23. SHOP EDITORIAL CATALOG */` and renumber the later accessibility comment to `/* 24. ... */`.

```css
/* ==========================================================================
   23. SHOP EDITORIAL CATALOG
   ========================================================================== */
.qam-shop {
  --qam-ivory: #fbf7ef;
  --qam-paper: #fffdf8;
  --qam-ink: #171411;
  --qam-muted: rgba(23, 20, 17, 0.58);
  --qam-rule: rgba(23, 20, 17, 0.14);
  --qam-sage: #7b856d;
  --qam-clay: #9f6759;
  --qam-gold: #b79a63;
  overflow: hidden;
  background:
    linear-gradient(180deg, rgba(255, 253, 248, 0.82), rgba(251, 247, 239, 0.96)),
    var(--qam-ivory);
  color: var(--qam-ink);
}

.qam-shop img {
  display: block;
  max-width: 100%;
}

.qam-shop-header,
.qam-filter-tags,
.qam-mobile-filter-shell,
.qam-shop-products {
  padding-right: max(1.5rem, calc((100% - 1320px) / 2));
  padding-left: max(1.5rem, calc((100% - 1320px) / 2));
}

.qam-shop-header {
  padding-top: 3.5rem;
  padding-bottom: 2rem;
}

.qam-shop-header h1 {
  max-width: 12ch;
  margin: 0;
  color: var(--qam-ink);
  font-family: var(--font-display);
  font-size: 3.35rem;
  font-weight: 400;
  line-height: 1;
  letter-spacing: 0;
}

.qam-shop-header p {
  max-width: 42rem;
  margin: 1rem 0 0;
  color: var(--qam-muted);
  font-size: 0.96rem;
  line-height: 1.8;
}

.qam-shop-control-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1.25rem;
  margin-top: 2rem;
  padding-bottom: 1.35rem;
  border-bottom: 1px solid var(--qam-rule);
}

.qam-shop-count {
  color: var(--qam-muted);
  font-size: 0.68rem;
  font-weight: 700;
  letter-spacing: 0.18em;
  text-transform: uppercase;
}

.qam-shop-count strong {
  color: var(--qam-ink);
}

.qam-shop-sort {
  width: 180px;
  min-height: 38px;
  border: 0;
  border-bottom: 1px solid var(--qam-rule);
  border-radius: 0;
  background: transparent;
  color: var(--qam-ink);
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  outline: 0;
}

.qam-filter-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 2rem;
  padding: 1rem max(1.5rem, calc((100% - 1320px) / 2));
  border-top: 1px solid var(--qam-rule);
  border-bottom: 1px solid var(--qam-rule);
  background: rgba(255, 250, 242, 0.72);
}

.qam-shop-form {
  margin: 0;
}

.qam-filter-group {
  display: flex;
  align-items: center;
  gap: 2rem;
}

.qam-filter-menu {
  position: relative;
}

.qam-filter-trigger {
  min-height: 38px;
  border: 0;
  border-bottom: 1px solid var(--qam-rule);
  background: transparent;
  color: var(--qam-ink);
  font-size: 0.68rem;
  font-weight: 700;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  cursor: pointer;
  transition: color var(--dur-normal) var(--ease-spring);
}

.qam-filter-trigger:hover,
.qam-filter-trigger.is-active {
  color: var(--qam-clay);
}

.qam-filter-dropdown {
  position: absolute;
  top: calc(100% + 0.6rem);
  left: 0;
  z-index: 100;
  display: none;
  min-width: 230px;
  padding: 1.1rem 1.25rem;
  border: 1px solid var(--qam-rule);
  background: var(--qam-paper);
  box-shadow: 0 16px 48px -12px rgba(23, 20, 17, 0.14);
}

.qam-filter-dropdown.is-open {
  display: block;
  animation: qamFilterIn var(--dur-normal) var(--ease-spring);
}

@keyframes qamFilterIn {
  from { opacity: 0; transform: translateY(-4px); }
  to { opacity: 1; transform: translateY(0); }
}

.qam-filter-checkbox {
  display: flex;
  align-items: center;
  gap: 0.65rem;
  margin: 0;
  padding: 0.45rem 0;
  color: var(--qam-ink);
  font-size: 0.82rem;
  cursor: pointer;
}

.qam-filter-checkbox input {
  width: 14px;
  height: 14px;
  border-radius: 0;
  accent-color: var(--qam-ink);
}

.qam-range-label {
  display: block;
  margin-bottom: 0.8rem;
  color: var(--qam-muted);
  font-size: 0.68rem;
  font-weight: 700;
  letter-spacing: 0.14em;
  text-transform: uppercase;
}

.qam-filter-slider {
  width: 100%;
  accent-color: var(--qam-clay);
}

.qam-filter-clear {
  color: var(--qam-ink);
  font-size: 0.68rem;
  font-weight: 700;
  letter-spacing: 0.18em;
  text-decoration: none;
  text-transform: uppercase;
  border-bottom: 1px solid currentColor;
}

.qam-filter-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 0.6rem;
  padding-top: 0.9rem;
}

.qam-filter-tag {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  min-height: 32px;
  padding: 0 0.75rem;
  border: 1px solid var(--qam-rule);
  color: var(--qam-ink);
  font-size: 0.62rem;
  font-weight: 700;
  letter-spacing: 0.14em;
  text-decoration: none;
  text-transform: uppercase;
}

.qam-mobile-filter-shell {
  display: none;
  padding-top: 1rem;
}

.qam-refine-btn {
  min-height: 44px;
  border: 1px solid var(--qam-ink);
  background: transparent;
  color: var(--qam-ink);
  padding: 0 1.4rem;
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.18em;
  text-transform: uppercase;
}

.qam-filter-overlay {
  position: fixed;
  inset: 0;
  z-index: 1990;
  background: rgba(23, 20, 17, 0.4);
}

.qam-filter-drawer {
  position: fixed;
  top: 0;
  right: 0;
  z-index: 2000;
  width: min(85vw, 360px);
  height: 100vh;
  overflow-y: auto;
  background: var(--qam-paper);
  box-shadow: -20px 0 60px -32px rgba(23, 20, 17, 0.48);
  transform: translateX(100%);
  transition: transform var(--dur-normal) var(--ease-spring);
}

.qam-filter-drawer.is-open {
  transform: translateX(0);
}

.qam-filter-drawer-header,
.qam-filter-drawer-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1.2rem 1.35rem;
  border-bottom: 1px solid var(--qam-rule);
}

.qam-filter-drawer-header strong,
.qam-filter-fieldset legend {
  color: var(--qam-ink);
  font-size: 0.68rem;
  font-weight: 800;
  letter-spacing: 0.2em;
  text-transform: uppercase;
}

.qam-filter-drawer-close {
  width: 34px;
  height: 34px;
  border: 1px solid var(--qam-rule);
  background: transparent;
  color: var(--qam-ink);
}

.qam-filter-drawer-body {
  padding: 0 1.35rem;
}

.qam-filter-fieldset {
  margin: 0;
  padding: 1.4rem 0;
  border: 0;
  border-bottom: 1px solid var(--qam-rule);
}

.qam-filter-drawer-footer {
  position: sticky;
  bottom: 0;
  border-top: 1px solid var(--qam-rule);
  border-bottom: 0;
  background: var(--qam-paper);
}

.qam-shop-products {
  padding-top: 2rem;
  padding-bottom: 6rem;
}

.qam-shop-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 1.5rem;
  border-top: 1px solid var(--qam-rule);
  padding-top: 2rem;
}

.qam-shop-card-cell {
  min-width: 0;
}

.qam-shop-empty {
  max-width: 620px;
  margin: 0 auto;
  padding: 5rem 2rem;
  text-align: center;
}

.qam-shop-empty h2 {
  margin: 0;
  color: var(--qam-ink);
  font-family: var(--font-display);
  font-size: 2.2rem;
  font-weight: 400;
}

.qam-shop-empty p {
  margin: 1rem 0 0;
  color: var(--qam-muted);
  font-size: 0.96rem;
}

.qam-shop-empty .qam-link-primary {
  margin-top: 1.5rem;
}

[data-theme="dark"] .qam-shop {
  --qam-ivory: #181715;
  --qam-paper: #201f1d;
  --qam-ink: #fbf7ef;
  --qam-muted: rgba(251, 247, 239, 0.62);
  --qam-rule: rgba(251, 247, 239, 0.16);
  background: #181715;
}

@media (max-width: 991.98px) {
  .qam-shop-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 767.98px) {
  .qam-shop-header,
  .qam-filter-tags,
  .qam-mobile-filter-shell,
  .qam-shop-products {
    padding-right: 1rem;
    padding-left: 1rem;
  }

  .qam-shop-header h1 {
    font-size: 2.65rem;
  }

  .qam-shop-control-row {
    align-items: flex-start;
    flex-direction: column;
  }

  .qam-shop-sort {
    width: 100%;
  }

  .qam-filter-bar {
    display: none;
  }

  .qam-mobile-filter-shell {
    display: block;
  }

  .qam-refine-btn {
    width: 100%;
  }

  .qam-shop-grid {
    grid-template-columns: 1fr;
  }

  :where(.qam-home, .qam-shop) .qam-gallery-copy {
    min-height: 250px;
  }
}
```

- [ ] **Step 3: Run the Shop contract test**

Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_shop_editorial.php
```

Expected: still `FAIL`, but only JS contract failures should remain.

---

### Task 6: Shop Filter JavaScript

**Files:**
- Modify: `js/main.js`
- Test: `scripts/test_shop_editorial.php`

**Interfaces:**
- Consumes: `.qam-filter-trigger`, `.qam-filter-dropdown`, `.qam-refine-btn`, `.qam-filter-drawer`, `.qam-filter-overlay`, `.qam-filter-drawer-close`, `#shopMobileFilterForm`, and `[data-price-range]`.
- Produces: Progressive enhancement for dropdowns, drawer open/close, Escape close, range label sync, and body scroll restoration.

- [ ] **Step 1: Call `initShopFilters()` from `initApp()`**

In `js/main.js`, inside `initApp()`, after `initEditorialConveyor();`, add:

```js
    initShopFilters();
```

- [ ] **Step 2: Add `initShopFilters()` near the other initializer functions**

Add this function after `initEditorialConveyor()`:

```js
/**
 * Handles Shop editorial filter dropdowns and mobile drawer behavior.
 */
function initShopFilters() {
    const triggers = document.querySelectorAll('.qam-filter-trigger');
    const drawer = document.querySelector('.qam-filter-drawer');
    const overlay = document.querySelector('.qam-filter-overlay');
    const refineBtn = document.querySelector('.qam-refine-btn');
    const closeBtn = document.querySelector('.qam-filter-drawer-close');
    const mobileForm = document.getElementById('shopMobileFilterForm');
    let previousBodyOverflow = '';

    const closeDropdowns = () => {
        triggers.forEach(trigger => {
            trigger.classList.remove('is-active');
            trigger.setAttribute('aria-expanded', 'false');
            const dropdown = trigger.parentElement ? trigger.parentElement.querySelector('.qam-filter-dropdown') : null;
            if (dropdown) dropdown.classList.remove('is-open');
        });
    };

    triggers.forEach(trigger => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            const dropdown = trigger.parentElement ? trigger.parentElement.querySelector('.qam-filter-dropdown') : null;
            const willOpen = dropdown && !dropdown.classList.contains('is-open');
            closeDropdowns();
            if (dropdown && willOpen) {
                dropdown.classList.add('is-open');
                trigger.classList.add('is-active');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('.qam-filter-menu')) {
            closeDropdowns();
        }
    });

    const setDrawerOpen = (open) => {
        if (!drawer || !overlay || !refineBtn) return;
        drawer.classList.toggle('is-open', open);
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
        refineBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        overlay.hidden = !open;
        if (open) {
            previousBodyOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = previousBodyOverflow || '';
        }
    };

    if (refineBtn && drawer && overlay) {
        refineBtn.addEventListener('click', () => setDrawerOpen(true));
        overlay.addEventListener('click', () => setDrawerOpen(false));
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', () => setDrawerOpen(false));
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeDropdowns();
            setDrawerOpen(false);
        }
    });

    document.querySelectorAll('[data-price-range]').forEach(range => {
        const form = range.closest('form') || mobileForm;
        const output = form ? form.querySelector('[data-price-output]') : null;
        const syncOutput = () => {
            if (output) output.textContent = `$${range.value}`;
        };
        syncOutput();
        range.addEventListener('input', syncOutput);
    });
}
```

- [ ] **Step 3: Run the Shop contract test**

Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_shop_editorial.php
```

Expected: `PASS: Shop editorial catalog contract is in place.`

---

### Task 7: Functional Verification

**Files:**
- Test: `shop.php`, `partials/product-card.php`, `scripts/test_shop_editorial.php`

**Interfaces:**
- Consumes: All prior tasks.
- Produces: Verified implementation report.

- [ ] **Step 1: Run PHP syntax checks**

Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l shop.php
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l partials\product-card.php
```

Expected:

```text
No syntax errors detected in shop.php
No syntax errors detected in partials\product-card.php
```

- [ ] **Step 2: Run the Shop contract test**

Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_shop_editorial.php
```

Expected:

```text
PASS: Shop editorial catalog contract is in place.
```

- [ ] **Step 3: Start the local PHP server if one is not already running**

Run this approved command if needed:

```powershell
C:\WINDOWS\System32\WindowsPowerShell\v1.0\powershell.exe -Command "Start-Process -FilePath 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -ArgumentList @('-d','session.save_path=D:\laragon\www\Lumenora\.tmp\sessions','-S','127.0.0.1:8088','-t','D:\laragon\www\Lumenora') -WorkingDirectory 'D:\laragon\www\Lumenora' -WindowStyle Hidden"
```

Expected: server is available at `http://127.0.0.1:8088/shop.php`.

- [ ] **Step 4: Manually verify catalog URLs**

Open these URLs and verify the expected behavior:

| URL | Expected |
|---|---|
| `http://127.0.0.1:8088/shop.php` | Editorial Shop loads, product count is 18, 3-column desktop grid |
| `http://127.0.0.1:8088/shop.php?category=skincare` | Category tag appears, only Skincare products show |
| `http://127.0.0.1:8088/shop.php?type=cleansers` | Formula tag appears, cleanser products show |
| `http://127.0.0.1:8088/shop.php?types[]=sunscreens&sort=price_low` | Sunscreen products show in ascending price order |
| `http://127.0.0.1:8088/shop.php?search=toner` | Search tag appears, toner-related products show |
| `http://127.0.0.1:8088/shop.php?maxPrice=0` | Products priced at `$0.00` show, empty state does not appear if matching items exist |
| `http://127.0.0.1:8088/shop.php?category=bodycare&type=cleansers` | Empty state appears if no product matches both filters |
| `http://127.0.0.1:8088/shop.php?skinType=dry` | Legacy compatibility tag appears and catalog remains usable |

- [ ] **Step 5: Manually verify interactions**

In the browser:

1. Desktop width: click Category, Formula Type, and Price triggers. Expected: one dropdown opens at a time, outside click closes it.
2. Desktop width: toggle a category checkbox. Expected: page reloads with `categories[]` in the URL and active tag visible.
3. Mobile width below `768px`: click Refine Filters. Expected: drawer opens, overlay appears, body scroll locks.
4. Mobile width: choose a Formula Type and click Apply Filters. Expected: URL includes `types[]`, drawer closes after navigation, filtered products render.
5. Click an active tag. Expected: only that filter is removed and the remaining URL state is preserved.
6. Click Add To Cart. Expected: existing toast/counter behavior still runs.
7. Click wishlist heart. Expected: existing wishlist state still toggles.

- [ ] **Step 6: Run broad smoke tests and report unrelated failures**

Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_homepage_editorial.php
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_header_navigation.php
```

Expected after only Shop work: these may still fail because the current workspace already has unrelated Home/header contract gaps. Report their exact output. Do not silently treat them as Shop failures unless the output mentions files changed in this plan.

---

## Self-Review Checklist

- Spec coverage: Editorial header, filters, active tags, grid, product card, empty state, mobile drawer, sort, search, cart, and wishlist are covered by Tasks 2-7.
- Data fit: Visible filters use real product data. Skin-type URLs remain compatible but are not primary UI because current data is all `All Skin Types`.
- Form safety: Desktop and mobile controls use separate forms and unique IDs. No hidden form owns visible controls.
- URL safety: Existing `category`, `categories[]`, `type`, `types[]`, `skinType`, `skinTypes[]`, `search`, `maxPrice`, and `sort` are preserved.
- HTML boundary: Shop wrapper is `<div class="qam-shop">`, avoiding a nested `<main>` inside the header/footer main.
- Regression safety: New Shop test is the implementation gate; broad existing tests are informational until their unrelated failures are fixed.
