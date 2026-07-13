<?php
require_once 'db.php';
require_once 'header.php';

// Option arrays for editorial catalog. Categories come from active product data so
// a future collection can never render as an empty tab. Lip Care has a launch
// gate: its approved three-product edit must be complete before the chip appears.
function shopOptionKey(string $label): string {
    return trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($label)), '-');
}

$categoryLabels = [];
$categoryProductIds = [];
foreach (getProducts() as $catalogProduct) {
    $label = trim((string) ($catalogProduct['category'] ?? ''));
    if ($label !== '') {
        $categoryLabels[$label] = true;
        $categoryProductIds[$label][(string) ($catalogProduct['id'] ?? '')] = true;
    }
}

$categoryVisibilityRequirements = [
    'Lip Care' => [
        'Laneige-Lip-Sleeping-Mask-Berry',
        'Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige',
        'Coola-Liplux-Classic-Lip-Balm-SPF-30',
    ],
];

$categoryOptions = [];
foreach (['Skincare', 'Suncare', 'Bodycare', 'Lip Care'] as $preferredCategory) {
    $requiredProductIds = $categoryVisibilityRequirements[$preferredCategory] ?? [];
    $activeProductIds = array_keys($categoryProductIds[$preferredCategory] ?? []);
    $isCategoryReady = $requiredProductIds === []
        || array_diff($requiredProductIds, $activeProductIds) === [];

    if (isset($categoryLabels[$preferredCategory])) {
        if ($isCategoryReady) {
            $categoryOptions[shopOptionKey($preferredCategory)] = $preferredCategory;
        }
        unset($categoryLabels[$preferredCategory]);
    }
}
foreach (array_keys($categoryLabels) as $categoryLabel) {
    $categoryOptions[shopOptionKey($categoryLabel)] = $categoryLabel;
}

$collectionOptions = [
    'all' => 'All',
    'best' => 'Best Sellers',
    'sale' => 'On Sale',
    'new' => 'New Arrivals',
];

$typeOptions = [
    'cleansers' => 'Cleansers',
    'toners' => 'Toners',
    'serums' => 'Serums',
    'moisturizers' => 'Moisturizers',
    'masks' => 'Masks',
    'sunscreens' => 'Sunscreens',
];

$chapterCopy = [
    'Skincare' => 'Where gentle precision meets daily ritual.',
    'Bodycare' => 'Texture, scent, and skin-softening comfort beyond the face.',
    'Suncare' => 'Light made wearable, polished, and quietly protective.',
];

$legacySkinTypeOptions = [
    'all' => 'All Skin Types',
    'dry' => 'Dry',
    'oily' => 'Oily',
    'combination' => 'Combination',
    'sensitive' => 'Sensitive',
    'dull' => 'Dull Skin',
];

// Helper functions
function normalizeShopValues($value, array $allowedKeys): array {
    if (empty($value)) {
        return [];
    }
    $values = is_array($value) ? $value : [$value];
    $normalized = [];
    foreach ($values as $val) {
        $valClean = strtolower(trim((string)$val));
        if (in_array($valClean, $allowedKeys, true)) {
            $normalized[] = $valClean;
        }
    }
    return array_unique($normalized);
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

function groupProductsByChapter(array $products): array {
    $chapters = [];
    foreach ($products as $product) {
        $category = trim((string) ($product['category'] ?? ''));
        if ($category === '') {
            continue;
        }
        $chapters[$category][] = $product;
    }

    $orderedChapters = [];
    foreach (['Skincare', 'Suncare', 'Bodycare', 'Lip Care'] as $preferredCategory) {
        if (isset($chapters[$preferredCategory])) {
            $orderedChapters[$preferredCategory] = $chapters[$preferredCategory];
            unset($chapters[$preferredCategory]);
        }
    }
    ksort($chapters);
    return $orderedChapters + $chapters;
}

function getActiveFilterTags(string $collection, array $categories, array $types, array $skinTypes, $maxPrice, $searchQuery, array $collectionOptions, array $categoryOptions, array $typeOptions, array $legacySkinTypeOptions): array {
    $tags = [];
    if ($collection !== 'all' && isset($collectionOptions[$collection])) {
        $tags[] = ['label' => 'Collection: ' . $collectionOptions[$collection], 'href' => buildShopUrl(['collection' => 'all'])];
    }
    foreach ($categories as $category) {
        if (isset($categoryOptions[$category])) {
            $tags[] = ['label' => 'Category: ' . $categoryOptions[$category], 'href' => buildShopUrl([], ['categories' => $category, 'category' => true])];
        }
    }
    foreach ($types as $type) {
        if (isset($typeOptions[$type])) {
            $tags[] = ['label' => 'Formula: ' . $typeOptions[$type], 'href' => buildShopUrl([], ['types' => $type, 'type' => true])];
        }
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

// Retrieve and normalize parameters from GET (preserving legacy single parameter formats)
$raw_categories = $_GET['categories'] ?? [];
if (isset($_GET['category']) && $_GET['category'] !== '') {
    $raw_categories = is_array($raw_categories) ? $raw_categories : [$raw_categories];
    $raw_categories[] = $_GET['category'];
}
$selected_categories = normalizeShopValues($raw_categories, array_keys($categoryOptions));

$raw_types = $_GET['types'] ?? [];
if (isset($_GET['type']) && $_GET['type'] !== '') {
    $raw_types = is_array($raw_types) ? $raw_types : [$raw_types];
    $raw_types[] = $_GET['type'];
}
$selected_types = normalizeShopValues($raw_types, array_keys($typeOptions));

$raw_skinTypes = $_GET['skinTypes'] ?? [];
if (isset($_GET['skinType']) && $_GET['skinType'] !== '') {
    $raw_skinTypes = is_array($raw_skinTypes) ? $raw_skinTypes : [$raw_skinTypes];
    $raw_skinTypes[] = $_GET['skinType'];
}
$selected_skinTypes = normalizeShopValues($raw_skinTypes, array_keys($legacySkinTypeOptions));

$max_price = isset($_GET['maxPrice']) && $_GET['maxPrice'] !== '' ? floatval($_GET['maxPrice']) : 150.0;
$max_price = max(10.0, min(150.0, $max_price));
$collection = strtolower(trim((string) ($_GET['collection'] ?? 'all')));
if (!array_key_exists($collection, $collectionOptions)) {
    $collection = 'all';
}

$sort_by = strtolower(trim((string) ($_GET['sort'] ?? 'featured')));
$sort_by = match ($sort_by) {
    'best' => 'featured',
    'new' => 'newest',
    default => $sort_by,
};
if (!in_array($sort_by, ['featured', 'price_low', 'price_high', 'newest', 'rating'], true)) {
    $sort_by = 'featured';
}
$search_query = isset($_GET['search']) ? trim(strtolower((string)$_GET['search'])) : '';

// For legacy HTML markup compatibility:
$type_filter = !empty($selected_types) ? $selected_types[0] : null;

// Normalize $_GET array in place for consistent form / link state
$_GET['categories'] = $selected_categories;
$_GET['types'] = $selected_types;
$_GET['skinTypes'] = $selected_skinTypes;
$_GET['maxPrice'] = $max_price;
$_GET['collection'] = $collection;
$_GET['sort'] = $sort_by;
$_GET['search'] = $search_query;
unset($_GET['category'], $_GET['type'], $_GET['skinType']);

// Data layer retrieval and filtering
$all_products = getProducts();
$candidate_ids = array_column($all_products, 'id');

// 1. Filter by category
if (!empty($selected_categories)) {
    $cat_ids = [];
    foreach ($selected_categories as $cat) {
        $capitalized = $categoryOptions[$cat] ?? ucfirst(strtolower($cat));
        $cat_ids = array_merge($cat_ids, getIdsByCategory($capitalized));
    }
    $candidate_ids = array_intersect($candidate_ids, array_unique($cat_ids));
}

// 2. Filter by type
if (!empty($selected_types)) {
    $type_ids = [];
    foreach ($selected_types as $type) {
        $capitalized_type = $typeOptions[$type] ?? ucfirst(strtolower($type));
        $type_ids = array_merge($type_ids, getIdsByType($capitalized_type));
    }
    $candidate_ids = array_intersect($candidate_ids, array_unique($type_ids));
}

// 3. Filter by skinType compatibility
if (!empty($selected_skinTypes) && !in_array('all', $selected_skinTypes, true)) {
    $skin_ids = [];
    foreach ($selected_skinTypes as $st) {
        $mapped_key = $legacySkinTypeOptions[$st] ?? null;
        if ($mapped_key !== null) {
            $skin_ids = array_merge($skin_ids, getIdsBySkinType($mapped_key));
        }
    }
    // Products marked All Skin Types are compatible with any specific skin type selection
    $skin_ids = array_merge($skin_ids, getIdsBySkinType('All Skin Types'));
    $candidate_ids = array_intersect($candidate_ids, array_unique($skin_ids));
}

// Resolve remaining candidates and apply secondary filters (price & search)
$filtered_products = [];
foreach ($candidate_ids as $id) {
    $product = getProductById($id);
    if ($product) {
        // 1b. Collection selection intersects with all advanced filters.
        if ($collection === 'best' && empty($product['isBestSeller'])) {
            continue;
        }
        if ($collection === 'sale' && empty($product['onSale'])) {
            continue;
        }
        if ($collection === 'new' && empty($product['isNewArrival'])) {
            continue;
        }

        // 4. Filter by price
        if ((float) $product['price'] > $max_price) {
            continue;
        }

        // 5. Filter by search query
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
}

// Perform sorting
if ($sort_by === 'price_low') {
    usort($filtered_products, function($a, $b) {
        return (float) $a['price'] <=> (float) $b['price'];
    });
} elseif ($sort_by === 'price_high') {
    usort($filtered_products, function($a, $b) {
        return (float) $b['price'] <=> (float) $a['price'];
    });
} elseif ($sort_by === 'newest') {
    usort($filtered_products, function($a, $b) {
        return (int) ($b['isNewArrival'] ?? false) <=> (int) ($a['isNewArrival'] ?? false);
    });
} elseif ($sort_by === 'rating') {
    usort($filtered_products, function($a, $b) {
        return (float) ($b['rating'] ?? 0.0) <=> (float) ($a['rating'] ?? 0.0);
    });
}
// Default Featured keeps editorial database order.

$activeFilterTags = getActiveFilterTags(
    $collection,
    $selected_categories,
    $selected_types,
    $selected_skinTypes,
    $max_price,
    $search_query,
    $collectionOptions,
    $categoryOptions,
    $typeOptions,
    $legacySkinTypeOptions
);

$chapteredProducts = groupProductsByChapter($filtered_products);
?>

<div class="qam-shop" data-shop-magazine>

  <!-- Breadcrumb -->
  <?php
  $activeCategoryName = '';
  if (count($selected_categories) === 1) {
      $activeCategoryName = $categoryOptions[$selected_categories[0]] ?? '';
  }
  $breadcrumbs = [
      ['label' => 'Home', 'url' => 'index.php']
  ];
  if (!empty($activeCategoryName)) {
      $breadcrumbs[] = ['label' => 'Shop All', 'url' => 'shop.php'];
      $breadcrumbs[] = ['label' => $activeCategoryName];
  } else {
      $breadcrumbs[] = ['label' => 'Shop All'];
  }
  require __DIR__ . '/partials/breadcrumb.php';
  ?>

  <!-- Hero Section -->
  <section class="qam-shop-hero" aria-labelledby="qam-shop-title">
    <div class="qam-shop-hero-container">
      <div class="qam-shop-hero-content">
        <span class="qam-shop-hero-kicker">Lumenora / Shop</span>
        <h1 id="qam-shop-title" class="qam-shop-hero-title">Shop</h1>
        <p class="qam-shop-hero-lead">Every formula, arranged like a quiet magazine shelf—priced clearly for daily rituals.</p>
        <div class="qam-shop-hero-meta">
          <?php echo count($filtered_products); ?> products
        </div>
      </div>
      <div class="qam-shop-hero-image-wrap">
        <img src="images/Editorial/shop-all-cover.webp" alt="Editorial skincare vessels arranged for the Lumenora Shop All collection" class="qam-shop-hero-image" />
      </div>
    </div>
  </section>

  <!-- Sticky Filter Bar -->
  <?php
  $isAllCategoriesActive = empty($selected_categories);
  ?>
  <section class="qam-shop-filter-bar" aria-label="Shop filters">
    <div class="qam-shop-filter-bar-container">

      <div class="qam-shop-filter-rows">
        <nav class="qam-shop-collection-tabs" aria-label="Browse collections">
          <?php foreach ($collectionOptions as $collectionKey => $collectionLabel): ?>
            <?php $isCollectionActive = $collection === $collectionKey; ?>
            <a href="<?php echo htmlspecialchars(buildShopUrl(['collection' => $collectionKey])); ?>" class="qam-collection-tab <?php echo $isCollectionActive ? 'is-active' : ''; ?>" <?php echo $isCollectionActive ? 'aria-current="page"' : ''; ?>><?php echo htmlspecialchars($collectionLabel); ?></a>
          <?php endforeach; ?>
        </nav>

        <nav class="qam-shop-category-tabs" aria-label="Browse categories">
          <a href="<?php echo htmlspecialchars(buildShopUrl(['categories' => []])); ?>" class="qam-category-tab <?php echo $isAllCategoriesActive ? 'is-active' : ''; ?>" <?php echo $isAllCategoriesActive ? 'aria-current="page"' : ''; ?>>All Categories</a>
          <?php foreach ($categoryOptions as $categoryKey => $categoryLabel): ?>
            <?php $isCategoryActive = count($selected_categories) === 1 && $selected_categories[0] === $categoryKey; ?>
            <a href="<?php echo htmlspecialchars(buildShopUrl(['categories' => [$categoryKey]])); ?>" class="qam-category-tab <?php echo $isCategoryActive ? 'is-active' : ''; ?>" <?php echo $isCategoryActive ? 'aria-current="page"' : ''; ?>><?php echo htmlspecialchars($categoryLabel); ?></a>
          <?php endforeach; ?>
        </nav>
      </div>

      <!-- Actions -->
      <div class="qam-shop-filter-actions">
        <div class="qam-sort-control">
          <label for="desktop-sort-select" class="visually-hidden">Sort By</label>
          <select 
            id="desktop-sort-select" 
            name="sort" 
            form="filterForm"
            onchange="document.getElementById('filterForm').submit()"
            class="qam-sort-select"
          >
            <option value="featured" <?php echo ($sort_by === 'featured') ? 'selected' : ''; ?>>Featured</option>
            <option value="price_low" <?php echo ($sort_by == 'price_low') ? 'selected' : ''; ?>>Price: Low to High</option>
            <option value="price_high" <?php echo ($sort_by == 'price_high') ? 'selected' : ''; ?>>Price: High to Low</option>
            <option value="newest" <?php echo ($sort_by === 'newest') ? 'selected' : ''; ?>>Newest</option>
            <option value="rating" <?php echo ($sort_by == 'rating') ? 'selected' : ''; ?>>Top Rated</option>
          </select>
        </div>

        <!-- Filter Toggle Button -->
        <button type="button" class="qam-filter-toggle-btn" id="filterDrawerTrigger" aria-expanded="false" aria-controls="filterDrawer">
          <span class="qam-filter-btn-text">Filter &amp; sort<?php echo !empty($activeFilterTags) ? ' (' . count($activeFilterTags) . ')' : ''; ?></span>
          <span class="qam-filter-active-indicator" style="<?php echo !empty($activeFilterTags) ? 'display: inline-block;' : 'display: none;'; ?>"></span>
        </button>
      </div>

    </div>
  </section>

  <!-- Active Filter Tags -->
  <?php if (!empty($activeFilterTags)): ?>
    <div class="qam-shop-active-filters">
      <div class="qam-shop-active-filters-container">
        <span class="qam-active-filters-label">Active Filters:</span>
        <div class="qam-active-filter-tags">
          <?php foreach ($activeFilterTags as $tag): ?>
            <a href="<?php echo htmlspecialchars($tag['href']); ?>" class="qam-filter-tag" aria-label="Remove filter: <?php echo htmlspecialchars($tag['label']); ?>">
              <span><?php echo htmlspecialchars($tag['label']); ?></span>
              <i class="fa-solid fa-xmark"></i>
            </a>
          <?php endforeach; ?>
          <a href="shop.php" class="qam-filter-clear-all">Clear All</a>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- Chapters and Products -->
  <?php if (empty($chapteredProducts)): ?>
    <div class="qam-shop-empty-state">
      <div class="qam-shop-empty-container">
        <i class="fa-regular fa-folder-open qam-shop-empty-icon"></i>
        <h3 class="qam-shop-empty-title">No formulas matched this edit.</h3>
        <p class="qam-shop-empty-text">Try clearing one filter or returning to The Full Edit.</p>
        <a href="shop.php" class="qam-btn-reset-large">Reset Filters</a>
      </div>
    </div>
  <?php else: ?>
    <?php
    $chapterIndex = 1;
    foreach ($chapteredProducts as $chapterName => $chapterProducts):
        $chapterNumber = str_pad($chapterIndex, 2, '0', STR_PAD_LEFT);
        $copy = $chapterCopy[$chapterName] ?? '';
        $count = count($chapterProducts);
    ?>
      <section class="qam-shop-chapter" aria-labelledby="chapter-heading-<?php echo $chapterIndex; ?>">
        <header class="qam-shop-chapter-header">
          <div class="qam-shop-chapter-header-container">
            <span class="qam-shop-chapter-kicker">Chapter <?php echo $chapterNumber; ?> / <?php echo htmlspecialchars($chapterName); ?></span>
            <h2 id="chapter-heading-<?php echo $chapterIndex; ?>" class="qam-shop-chapter-title"><?php echo htmlspecialchars($chapterName); ?></h2>
            <?php if (!empty($copy)): ?>
              <p class="qam-shop-chapter-copy"><?php echo htmlspecialchars($copy); ?></p>
            <?php endif; ?>
            <span class="qam-shop-chapter-count"><?php echo $count; ?> <?php echo $count === 1 ? 'formula' : 'formulas'; ?></span>
          </div>
        </header>

        <!-- Product Grid -->
        <div class="qam-shop-grid">
          <?php foreach ($chapterProducts as $index => $product): ?>
            <?php
              $productCardVariant = 'standard';
              $cardIndex = $index;
            ?>
            <?php include 'partials/product-card.php'; ?>
          <?php endforeach; ?>
        </div>
      </section>
    <?php
        $chapterIndex++;
    endforeach;
    ?>
  <?php endif; ?>

</div>

<!-- Compact filter drawer -->
<div class="qam-filter-drawer" id="filterDrawer" aria-hidden="true">
  <div class="qam-filter-drawer-backdrop" data-filter-close></div>
  <div class="qam-filter-drawer-panel" role="dialog" aria-modal="true" aria-labelledby="filterDrawerTitle">
    <form action="shop.php" method="GET" id="filterForm" class="qam-filter-form" data-shop-filter-form>
      <input type="hidden" name="collection" value="<?php echo htmlspecialchars($collection); ?>" />
      <header class="qam-filter-drawer-header">
        <div>
          <span class="qam-filter-drawer-kicker">Refine the collection</span>
          <h2 class="qam-filter-drawer-title" id="filterDrawerTitle">Filter products</h2>
        </div>
        <button type="button" class="qam-filter-drawer-close" data-filter-close aria-label="Close filters">
          <span aria-hidden="true">×</span>
        </button>
      </header>

      <div class="qam-filter-drawer-body">
        <div class="qam-filter-search">
          <label for="shop-filter-search" class="qam-filter-label">Search formulas</label>
          <div class="qam-search-input-wrapper">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input type="search" id="shop-filter-search" name="search" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Product, formula, concern..." class="qam-search-input" data-shop-filter-auto-submit />
          </div>
        </div>

        <details class="qam-filter-accordion" data-filter-accordion open>
          <summary><span>Categories</span><span class="qam-filter-summary-count"><?php echo count($selected_categories); ?> selected</span></summary>
          <div class="qam-filter-options">
            <?php foreach ($categoryOptions as $key => $label): ?>
              <?php $checked = in_array($key, $selected_categories, true) ? 'checked' : ''; ?>
              <div class="qam-checkbox-group">
                <input type="checkbox" name="categories[]" value="<?php echo $key; ?>" id="filter-cat-<?php echo $key; ?>" <?php echo $checked; ?> data-shop-filter-auto-submit />
                <label for="filter-cat-<?php echo $key; ?>"><?php echo $label; ?></label>
              </div>
            <?php endforeach; ?>
          </div>
        </details>

        <details class="qam-filter-accordion" data-filter-accordion <?php echo !empty($selected_types) ? 'open' : ''; ?>>
          <summary><span>Formula types</span><span class="qam-filter-summary-count"><?php echo count($selected_types); ?> selected</span></summary>
          <div class="qam-filter-options">
            <?php foreach ($typeOptions as $key => $label): ?>
              <?php $checked = in_array($key, $selected_types, true) ? 'checked' : ''; ?>
              <div class="qam-checkbox-group">
                <input type="checkbox" name="types[]" value="<?php echo $key; ?>" id="filter-type-<?php echo $key; ?>" <?php echo $checked; ?> data-shop-filter-auto-submit />
                <label for="filter-type-<?php echo $key; ?>"><?php echo $label; ?></label>
              </div>
            <?php endforeach; ?>
          </div>
        </details>

        <details class="qam-filter-accordion" data-filter-accordion <?php echo !empty($selected_skinTypes) ? 'open' : ''; ?>>
          <summary><span>Skin compatibility</span><span class="qam-filter-summary-count"><?php echo count($selected_skinTypes); ?> selected</span></summary>
          <div class="qam-filter-options">
            <?php foreach ($legacySkinTypeOptions as $key => $label): ?>
              <?php $checked = in_array($key, $selected_skinTypes, true) ? 'checked' : ''; ?>
              <div class="qam-checkbox-group">
                <input type="checkbox" name="skinTypes[]" value="<?php echo $key; ?>" id="filter-skin-<?php echo $key; ?>" <?php echo $checked; ?> data-shop-filter-auto-submit />
                <label for="filter-skin-<?php echo $key; ?>"><?php echo $label; ?></label>
              </div>
            <?php endforeach; ?>
          </div>
        </details>

        <details class="qam-filter-accordion" data-filter-accordion <?php echo $max_price < 150 ? 'open' : ''; ?>>
          <summary><span>Maximum price</span><span class="qam-filter-summary-count" data-price-output>$<?php echo number_format($max_price, 0); ?></span></summary>
          <div class="qam-filter-range-wrap">
            <input type="range" name="maxPrice" min="10" max="150" value="<?php echo $max_price; ?>" id="shop-filter-max-price" class="qam-price-range" data-shop-filter-auto-submit />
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

<!-- Back to Top Button -->
<button type="button" class="back-to-top-btn" id="backToTopBtn" aria-label="Back to top">
  <i class="fa-solid fa-arrow-up"></i>
</button>

<?php
require_once 'footer.php';
?>
