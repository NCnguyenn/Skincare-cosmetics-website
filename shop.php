<?php
require_once 'db.php';

$categoryOptions = [
    'skincare' => 'Skincare',
    'bodycare' => 'Bodycare',
    'suncare' => 'Suncare',
    'fragrance' => 'Fragrance',
];

$typeOptions = [
    'cleansers' => 'Cleansers',
    'toners' => 'Toners',
    'serums' => 'Serums',
    'moisturizers' => 'Moisturizers',
    'masks' => 'Masks',
    'sunscreens' => 'Sunscreens',
];

$skinTypeOptions = [
    'all' => 'All Skin Types',
    'dry' => 'Dry',
    'oily' => 'Oily',
    'combination' => 'Combination',
    'sensitive' => 'Sensitive',
    'dull' => 'Dull Skin',
];

function normalizeShopValues($value, array $allowedKeys): array {
    if (empty($value)) {
        return [];
    }
    $values = is_array($value) ? $value : [$value];
    $normalized = [];
    foreach ($values as $item) {
        $key = strtolower(trim((string) $item));
        if (in_array($key, $allowedKeys, true)) {
            $normalized[] = $key;
        }
    }
    return array_values(array_unique($normalized));
}

function buildShopUrl(array $overrides = [], array $remove = []): string {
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
        $params[$key] = array_values(array_filter($values, static function ($item) use ($value): bool {
            return strtolower((string) $item) !== strtolower((string) $value);
        }));
        if ($params[$key] === []) {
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

function getActiveFilterTags(
    array $brands,
    array $brandOptions,
    array $categories,
    array $categoryOptions,
    array $types,
    array $typeOptions,
    array $skinTypes,
    array $skinTypeOptions,
    float $maxPrice,
    string $searchQuery
): array {
    $tags = [];
    foreach ($brands as $brandKey) {
        if (isset($brandOptions[$brandKey])) {
            $tags[] = ['label' => 'Brand: ' . $brandOptions[$brandKey], 'href' => buildShopUrl([], ['brands' => $brandKey])];
        }
    }
    foreach ($categories as $category) {
        if (isset($categoryOptions[$category])) {
            $tags[] = ['label' => 'Category: ' . $categoryOptions[$category], 'href' => buildShopUrl([], ['categories' => $category, 'category' => true])];
        }
    }
    foreach ($types as $type) {
        if (isset($typeOptions[$type])) {
            $tags[] = ['label' => 'Type: ' . $typeOptions[$type], 'href' => buildShopUrl([], ['types' => $type, 'type' => true])];
        }
    }
    foreach ($skinTypes as $skinType) {
        if ($skinType !== 'all' && isset($skinTypeOptions[$skinType])) {
            $tags[] = ['label' => 'Skin: ' . $skinTypeOptions[$skinType], 'href' => buildShopUrl([], ['skinTypes' => $skinType, 'skinType' => true])];
        }
    }
    if ($maxPrice < 150.0) {
        $tags[] = ['label' => 'Under $' . number_format($maxPrice, 0), 'href' => buildShopUrl(['maxPrice' => null])];
    }
    if ($searchQuery !== '') {
        $tags[] = ['label' => 'Search: ' . $searchQuery, 'href' => buildShopUrl(['search' => null])];
    }
    return $tags;
}

function shopEsc($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$all_products = getProducts();
$brandOptions = [];
foreach ($all_products as $product) {
    $brand = trim((string) ($product['brand'] ?? ''));
    if ($brand !== '') {
        $brandOptions[strtolower($brand)] = $brand;
    }
}
natcasesort($brandOptions);

$rawCategories = $_GET['categories'] ?? [];
if (!empty($_GET['category'])) {
    $rawCategories = is_array($rawCategories) ? $rawCategories : [$rawCategories];
    $rawCategories[] = $_GET['category'];
}
$selected_categories = normalizeShopValues($rawCategories, array_keys($categoryOptions));

$rawTypes = $_GET['types'] ?? [];
if (!empty($_GET['type'])) {
    $rawTypes = is_array($rawTypes) ? $rawTypes : [$rawTypes];
    $rawTypes[] = $_GET['type'];
}
$selected_types = normalizeShopValues($rawTypes, array_keys($typeOptions));

$rawSkinTypes = $_GET['skinTypes'] ?? [];
if (!empty($_GET['skinType'])) {
    $rawSkinTypes = is_array($rawSkinTypes) ? $rawSkinTypes : [$rawSkinTypes];
    $rawSkinTypes[] = $_GET['skinType'];
}
$selected_skinTypes = normalizeShopValues($rawSkinTypes, array_keys($skinTypeOptions));
$selected_brands = normalizeShopValues($_GET['brands'] ?? [], array_keys($brandOptions));

$max_price = isset($_GET['maxPrice']) && $_GET['maxPrice'] !== '' ? (float) $_GET['maxPrice'] : 150.0;
$max_price = max(10.0, min(150.0, $max_price));
$sort_by = (string) ($_GET['sort'] ?? 'best');
if (!in_array($sort_by, ['best', 'price_low', 'price_high', 'new', 'rating'], true)) {
    $sort_by = 'best';
}
$search_query = strtolower(trim((string) ($_GET['search'] ?? '')));

$_GET['categories'] = $selected_categories;
$_GET['types'] = $selected_types;
$_GET['skinTypes'] = $selected_skinTypes;
$_GET['brands'] = $selected_brands;
$_GET['maxPrice'] = $max_price;
$_GET['sort'] = $sort_by;
$_GET['search'] = $search_query;
unset($_GET['category'], $_GET['type'], $_GET['skinType']);

$filtered_products = array_values(array_filter($all_products, static function (array $product) use (
    $selected_categories,
    $categoryOptions,
    $selected_types,
    $typeOptions,
    $selected_skinTypes,
    $skinTypeOptions,
    $selected_brands,
    $max_price,
    $search_query
): bool {
    $brandKey = strtolower(trim((string) ($product['brand'] ?? '')));
    if ($selected_brands !== [] && !in_array($brandKey, $selected_brands, true)) {
        return false;
    }

    if ($selected_categories !== []) {
        $allowedCategories = array_map(static fn (string $key): string => $categoryOptions[$key], $selected_categories);
        if (!in_array((string) ($product['category'] ?? ''), $allowedCategories, true)) {
            return false;
        }
    }

    if ($selected_types !== []) {
        $allowedTypes = array_map(static fn (string $key): string => $typeOptions[$key], $selected_types);
        if (!in_array((string) ($product['type'] ?? ''), $allowedTypes, true)) {
            return false;
        }
    }

    if ($selected_skinTypes !== [] && !in_array('all', $selected_skinTypes, true)) {
        $productSkin = (string) ($product['skinType'] ?? '');
        $allowedSkinTypes = array_map(static fn (string $key): string => $skinTypeOptions[$key], $selected_skinTypes);
        if ($productSkin !== 'All Skin Types' && !in_array($productSkin, $allowedSkinTypes, true)) {
            return false;
        }
    }

    if ((float) ($product['price'] ?? 0) > $max_price) {
        return false;
    }

    if ($search_query !== '') {
        $searchable = strtolower(implode(' ', [
            (string) ($product['brand'] ?? ''),
            (string) ($product['name'] ?? ''),
            (string) ($product['description'] ?? ''),
            (string) ($product['category'] ?? ''),
            (string) ($product['type'] ?? ''),
        ]));
        if (strpos($searchable, $search_query) === false) {
            return false;
        }
    }

    return true;
}));

if ($sort_by === 'price_low') {
    usort($filtered_products, static fn (array $a, array $b): int => (float) $a['price'] <=> (float) $b['price']);
} elseif ($sort_by === 'price_high') {
    usort($filtered_products, static fn (array $a, array $b): int => (float) $b['price'] <=> (float) $a['price']);
} elseif ($sort_by === 'new') {
    usort($filtered_products, static fn (array $a, array $b): int =>
        (int) (($b['tag']['code'] ?? null) === 'NEW') <=> (int) (($a['tag']['code'] ?? null) === 'NEW')
    );
} elseif ($sort_by === 'rating') {
    usort($filtered_products, static fn (array $a, array $b): int => (float) ($b['rating'] ?? 0) <=> (float) ($a['rating'] ?? 0));
} else {
    usort($filtered_products, static function (array $a, array $b): int {
        $bestOrder = (int) (($b['tag']['code'] ?? null) === 'BEST_SELLER')
            <=> (int) (($a['tag']['code'] ?? null) === 'BEST_SELLER');
        return $bestOrder !== 0 ? $bestOrder : (float) ($b['rating'] ?? 0) <=> (float) ($a['rating'] ?? 0);
    });
}

$activeFilterTags = getActiveFilterTags(
    $selected_brands,
    $brandOptions,
    $selected_categories,
    $categoryOptions,
    $selected_types,
    $typeOptions,
    $selected_skinTypes,
    $skinTypeOptions,
    $max_price,
    $search_query
);

require_once 'header.php';

$isAllActive = $selected_categories === [];
$categoryTabState = static fn (string $key): bool => count($selected_categories) === 1 && $selected_categories[0] === $key;
$hydrationProducts = array_slice($filtered_products, 0, 3);
if (count($hydrationProducts) < 3) {
    $hydrationProducts = array_slice($all_products, 0, 3);
}
$hydrationProductImage = static function (array $product): string {
    $rawImage = trim((string) ($product['image'] ?? ''));
    $imagePath = rawurldecode((string) (parse_url($rawImage, PHP_URL_PATH) ?? ''));
    $imageFile = __DIR__ . '/' . ltrim(str_replace('\\', '/', $imagePath), '/');
    return $rawImage !== '' && is_file($imageFile) ? $rawImage : 'images/product-placeholder.svg';
};
?>

<main class="ec-shop" data-shop-magazine>
  <section class="ec-shop-intro" aria-labelledby="ec-shop-title">
    <div class="ec-shop-intro__content">
      <p class="ec-kicker">THE COMPLETE SELECTION</p>
      <h1 id="ec-shop-title">Shop All</h1>
      <p class="ec-shop-intro__desc">Independent and established beauty selected across skin, body, sun, and fragrance — curated for how formulas work together.</p>
      
      <div class="ec-shop-intro__stats">
        <div>
          <span class="ec-shop-intro__count"><?php echo count($filtered_products); ?></span>
          <span class="ec-shop-intro__label">Products</span>
        </div>
        <span class="ec-shop-intro__divider">/</span>
        <div>
          <span class="ec-shop-intro__count"><?php echo count($brandOptions); ?></span>
          <span class="ec-shop-intro__label"><?php echo count($brandOptions) === 1 ? 'Brand' : 'Brands'; ?></span>
        </div>
      </div>
    </div>
    <div class="ec-shop-intro__image">
      <img src="images/editorial-reference/shop-hero.webp" alt="Lumenora botanical skincare still life on pale stone" loading="eager" fetchpriority="high" decoding="async">
    </div>
  </section>

  <section class="ec-shop-toolbar" aria-label="Catalog controls">
    <nav class="ec-shop-tabs" aria-label="Product categories">
      <a href="<?php echo shopEsc(buildShopUrl(['categories' => []])); ?>" class="ec-shop-tab <?php echo $isAllActive ? 'is-active' : ''; ?>" <?php echo $isAllActive ? 'aria-current="page"' : ''; ?>>ALL</a>
      <a href="<?php echo shopEsc(buildShopUrl(['categories' => ['skincare']])); ?>" class="ec-shop-tab <?php echo $categoryTabState('skincare') ? 'is-active' : ''; ?>" <?php echo $categoryTabState('skincare') ? 'aria-current="page"' : ''; ?>>SKIN</a>
      <a href="<?php echo shopEsc(buildShopUrl(['categories' => ['bodycare']])); ?>" class="ec-shop-tab <?php echo $categoryTabState('bodycare') ? 'is-active' : ''; ?>" <?php echo $categoryTabState('bodycare') ? 'aria-current="page"' : ''; ?>>BODY</a>
      <a href="<?php echo shopEsc(buildShopUrl(['categories' => ['suncare']])); ?>" class="ec-shop-tab <?php echo $categoryTabState('suncare') ? 'is-active' : ''; ?>" <?php echo $categoryTabState('suncare') ? 'aria-current="page"' : ''; ?>>SUN</a>
      <a href="<?php echo shopEsc(buildShopUrl(['categories' => ['fragrance']])); ?>" class="ec-shop-tab <?php echo $categoryTabState('fragrance') ? 'is-active' : ''; ?>" <?php echo $categoryTabState('fragrance') ? 'aria-current="page"' : ''; ?>>FRAGRANCE</a>
    </nav>
    <div class="ec-shop-actions">
      <button type="button" class="ec-shop-filter-trigger" id="filterDrawerTrigger" aria-expanded="false" aria-controls="filterDrawer">
        <i class="fa-solid fa-sliders" aria-hidden="true"></i>
        <span>FILTERS</span>
        <?php if ($activeFilterTags !== []): ?><b><?php echo count($activeFilterTags); ?></b><?php endif; ?>
      </button>
      <span class="ec-shop-product-count"><?php echo count($filtered_products); ?> products</span>
      <label class="visually-hidden" for="desktop-sort-select">Sort products</label>
      <select id="desktop-sort-select" name="sort" form="filterForm" onchange="document.getElementById('filterForm').requestSubmit()" class="ec-shop-sort">
        <option value="best" <?php echo $sort_by === 'best' ? 'selected' : ''; ?>>SORT: FEATURED</option>
        <option value="price_low" <?php echo $sort_by === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
        <option value="price_high" <?php echo $sort_by === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
        <option value="new" <?php echo $sort_by === 'new' ? 'selected' : ''; ?>>New Arrivals</option>
        <option value="rating" <?php echo $sort_by === 'rating' ? 'selected' : ''; ?>>Top Rated</option>
      </select>
    </div>
  </section>

  <?php if ($activeFilterTags !== []): ?>
    <div class="ec-active-filters" aria-label="Active filters">
      <span class="ec-active-filters__label">Active filters</span>
      <div class="ec-active-filters__chips">
        <?php foreach ($activeFilterTags as $tag): ?>
          <a href="<?php echo shopEsc($tag['href']); ?>" class="ec-filter-tag">
            <span><?php echo shopEsc($tag['label']); ?></span>
            <span class="ec-filter-tag__remove" aria-hidden="true">&times;</span>
            <span class="visually-hidden">Remove <?php echo shopEsc($tag['label']); ?></span>
          </a>
        <?php endforeach; ?>
      </div>
      <a href="shop.php" class="ec-filter-clear">Clear all</a>
    </div>
  <?php endif; ?>

  <?php if ($filtered_products === []): ?>
    <section class="ec-shop-empty">
      <p class="ec-kicker">NO RESULTS</p>
      <h2>No products match these filters.</h2>
      <p>Remove a filter or clear all filters to return to the full selection.</p>
      <a href="shop.php" class="ec-button ec-button--dark">CLEAR FILTERS</a>
    </section>
  <?php else: ?>
    <section class="ec-shop-grid" aria-label="Products">
      <?php foreach ($filtered_products as $cardIndex => $product): ?>
        <?php
        $productCardVariant = 'standard';
        $productCardColClass = '';
        include __DIR__ . '/partials/product-card.php';
        ?>
      <?php endforeach; ?>
    </section>

    <section class="ec-shop-hydration-edit" aria-labelledby="ec-shop-hydration-title">
      <div class="ec-shop-hydration-edit__copy">
        <p class="ec-kicker">THE LUMENORA EDIT</p>
        <h2 id="ec-shop-hydration-title">Thoughtful rituals for radiant skin.</h2>
        <p>A considered edit of formulas from independent and established houses, chosen to work beautifully together.</p>
        <a class="ec-button ec-button--dark" href="<?php echo shopEsc(buildShopUrl(['categories' => ['skincare']])); ?>">EXPLORE THE EDIT</a>
      </div>
      <div class="ec-shop-hydration-edit__image">
        <img src="images/editorial-reference/shop-campaign.webp" alt="Dark botanical leaves with oxblood veins" loading="lazy" decoding="async">
      </div>
    </section>
  <?php endif; ?>

  <div class="qam-filter-drawer" id="filterDrawer" aria-hidden="true">
    <button type="button" class="qam-filter-drawer-backdrop" data-filter-close aria-label="Close filters"></button>
    <div class="qam-filter-drawer-panel" role="dialog" aria-modal="true" aria-labelledby="filterDrawerTitle">
      <form action="shop.php" method="GET" id="filterForm" class="qam-filter-form" data-shop-filter-form>
        <header class="qam-filter-drawer-header">
          <div>
            <p class="ec-kicker">REFINE THE SELECTION</p>
            <h2 class="qam-filter-drawer-title" id="filterDrawerTitle">Filter products</h2>
          </div>
          <button type="button" class="qam-filter-drawer-close" data-filter-close aria-label="Close filters">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
          </button>
        </header>

        <div class="qam-filter-drawer-body">
          <div class="qam-filter-search">
            <label for="shop-filter-search" class="qam-filter-label">Search</label>
            <input type="search" id="shop-filter-search" name="search" value="<?php echo shopEsc($search_query); ?>" placeholder="Brand, product or formula" class="qam-search-input" data-shop-filter-auto-submit>
          </div>

          <details class="qam-filter-accordion" id="brand-filter" data-filter-accordion <?php echo $selected_brands !== [] ? 'open' : ''; ?>>
            <summary><span>Brand</span><span><?php echo count($selected_brands); ?> selected</span></summary>
            <div class="qam-filter-options">
              <?php foreach ($brandOptions as $brandKey => $brandLabel): ?>
                <?php $brandId = preg_replace('/[^a-z0-9]+/', '-', $brandKey); ?>
                <div class="qam-checkbox-group">
                  <input type="checkbox" name="brands[]" value="<?php echo shopEsc($brandKey); ?>" id="filter-brand-<?php echo shopEsc($brandId); ?>" <?php echo in_array($brandKey, $selected_brands, true) ? 'checked' : ''; ?> data-shop-filter-auto-submit>
                  <label for="filter-brand-<?php echo shopEsc($brandId); ?>"><?php echo shopEsc($brandLabel); ?></label>
                </div>
              <?php endforeach; ?>
            </div>
          </details>

          <details class="qam-filter-accordion" data-filter-accordion <?php echo $selected_categories !== [] ? 'open' : ''; ?>>
            <summary><span>Category</span><span><?php echo count($selected_categories); ?> selected</span></summary>
            <div class="qam-filter-options">
              <?php foreach ($categoryOptions as $key => $label): ?>
                <div class="qam-checkbox-group">
                  <input type="checkbox" name="categories[]" value="<?php echo $key; ?>" id="filter-cat-<?php echo $key; ?>" <?php echo in_array($key, $selected_categories, true) ? 'checked' : ''; ?> data-shop-filter-auto-submit>
                  <label for="filter-cat-<?php echo $key; ?>"><?php echo shopEsc($label); ?></label>
                </div>
              <?php endforeach; ?>
            </div>
          </details>

          <details class="qam-filter-accordion" data-filter-accordion <?php echo $selected_types !== [] ? 'open' : ''; ?>>
            <summary><span>Product Type</span><span><?php echo count($selected_types); ?> selected</span></summary>
            <div class="qam-filter-options">
              <?php foreach ($typeOptions as $key => $label): ?>
                <div class="qam-checkbox-group">
                  <input type="checkbox" name="types[]" value="<?php echo $key; ?>" id="filter-type-<?php echo $key; ?>" <?php echo in_array($key, $selected_types, true) ? 'checked' : ''; ?> data-shop-filter-auto-submit>
                  <label for="filter-type-<?php echo $key; ?>"><?php echo shopEsc($label); ?></label>
                </div>
              <?php endforeach; ?>
            </div>
          </details>

          <details class="qam-filter-accordion" data-filter-accordion <?php echo $selected_skinTypes !== [] ? 'open' : ''; ?>>
            <summary><span>Skin Compatibility</span><span><?php echo count($selected_skinTypes); ?> selected</span></summary>
            <div class="qam-filter-options">
              <?php foreach ($skinTypeOptions as $key => $label): ?>
                <div class="qam-checkbox-group">
                  <input type="checkbox" name="skinTypes[]" value="<?php echo $key; ?>" id="filter-skin-<?php echo $key; ?>" <?php echo in_array($key, $selected_skinTypes, true) ? 'checked' : ''; ?> data-shop-filter-auto-submit>
                  <label for="filter-skin-<?php echo $key; ?>"><?php echo shopEsc($label); ?></label>
                </div>
              <?php endforeach; ?>
            </div>
          </details>

          <details class="qam-filter-accordion" data-filter-accordion <?php echo $max_price < 150 ? 'open' : ''; ?>>
            <summary><span>Maximum Price</span><span data-price-output>$<?php echo number_format($max_price, 0); ?></span></summary>
            <div class="qam-filter-range-wrap">
              <input type="range" name="maxPrice" min="10" max="150" value="<?php echo shopEsc($max_price); ?>" id="shop-filter-max-price" class="qam-price-range" data-shop-filter-auto-submit>
              <div class="qam-price-labels"><span>$10</span><span>$150+</span></div>
            </div>
          </details>
        </div>

        <footer class="qam-filter-drawer-footer">
          <span class="qam-filter-result-count"><?php echo count($filtered_products); ?> results</span>
          <a href="shop.php" class="qam-btn-reset">Clear filters</a>
        </footer>
      </form>
    </div>
  </div>
</main>

<?php require_once 'footer.php'; ?>
