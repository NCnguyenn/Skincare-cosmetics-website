<?php
require_once 'db.php';
require_once 'header.php';

// Option arrays for editorial catalog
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
    $chapters = [
        'Skincare' => [],
        'Bodycare' => [],
        'Suncare' => [],
    ];
    foreach ($products as $product) {
        $cat = $product['category'] ?? '';
        $normalizedCat = ucfirst(strtolower(trim($cat)));
        if (array_key_exists($normalizedCat, $chapters)) {
            $chapters[$normalizedCat][] = $product;
        }
    }
    return array_filter($chapters, function($items) {
        return !empty($items);
    });
}

function getActiveFilterTags(array $categories, array $types, array $skinTypes, $maxPrice, $searchQuery, array $categoryOptions, array $typeOptions, array $legacySkinTypeOptions): array {
    $tags = [];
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
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'best';
if (!in_array($sort_by, ['best', 'price_low', 'price_high', 'new', 'rating'], true)) {
    $sort_by = 'best';
}
$search_query = isset($_GET['search']) ? trim(strtolower((string)$_GET['search'])) : '';

// For legacy HTML markup compatibility:
$type_filter = !empty($selected_types) ? $selected_types[0] : null;

// Normalize $_GET array in place for consistent form / link state
$_GET['categories'] = $selected_categories;
$_GET['types'] = $selected_types;
$_GET['skinTypes'] = $selected_skinTypes;
$_GET['maxPrice'] = $max_price;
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
} elseif ($sort_by === 'new') {
    usort($filtered_products, function($a, $b) {
        return (int) ($b['isNewArrival'] ?? false) <=> (int) ($a['isNewArrival'] ?? false);
    });
} elseif ($sort_by === 'rating') {
    usort($filtered_products, function($a, $b) {
        return (float) ($b['rating'] ?? 0.0) <=> (float) ($a['rating'] ?? 0.0);
    });
}
// default 'best' keeps order in db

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

$chapteredProducts = groupProductsByChapter($filtered_products);
?>

<div class="qam-shop" data-shop-magazine>
  
  <!-- Breadcrumb -->
  <?php
  $activeCategoryName = '';
  if (count($selected_categories) === 1) {
      $activeCategoryName = $categoryOptions[$selected_categories[0]] ?? '';
  }
  ?>
  <nav class="qam-shop-breadcrumb" aria-label="Breadcrumb">
    <div class="qam-shop-breadcrumb-container">
      <ol class="breadcrumb mb-0 py-2">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item <?php echo empty($activeCategoryName) ? 'active' : ''; ?>">
          <?php if (!empty($activeCategoryName)): ?>
            <a href="shop.php">Shop</a>
          <?php else: ?>
            Shop
          <?php endif; ?>
        </li>
        <?php if (!empty($activeCategoryName)): ?>
          <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($activeCategoryName); ?></li>
        <?php endif; ?>
      </ol>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="qam-shop-hero" aria-labelledby="qam-shop-title">
    <div class="qam-shop-hero-container">
      <div class="qam-shop-hero-content">
        <span class="qam-shop-hero-kicker">Lumenora / The Full Edit</span>
        <h1 id="qam-shop-title" class="qam-shop-hero-title">The Full Edit</h1>
        <p class="qam-shop-hero-lead">Every formula, every texture, arranged like a quiet magazine shelf.</p>
        <div class="qam-shop-hero-meta">
          Collection / Full Shelf / <?php echo count($filtered_products); ?> Products
        </div>
      </div>
      <div class="qam-shop-hero-image-wrap">
        <img src="images/Editorial/quiet-cover.png" alt="Lumenora The Full Edit Editorial Cover" class="qam-shop-hero-image" />
      </div>
    </div>
  </section>

  <!-- Sticky Filter Bar -->
  <?php
  $isAllActive = empty($selected_categories);
  $isSkincareActive = (count($selected_categories) === 1 && $selected_categories[0] === 'skincare');
  $isBodycareActive = (count($selected_categories) === 1 && $selected_categories[0] === 'bodycare');
  $isSuncareActive = (count($selected_categories) === 1 && $selected_categories[0] === 'suncare');
  ?>
  <section class="qam-shop-filter-bar" aria-label="Shop filters">
    <div class="qam-shop-filter-bar-container">
      
      <!-- Category Tabs (Horizontal Scroll) -->
      <div class="qam-shop-category-tabs" role="tablist">
        <a href="<?php echo buildShopUrl(['categories' => []]); ?>" class="qam-category-tab <?php echo $isAllActive ? 'is-active' : ''; ?>">All</a>
        <a href="<?php echo buildShopUrl(['categories' => ['skincare']]); ?>" class="qam-category-tab <?php echo $isSkincareActive ? 'is-active' : ''; ?>">Skincare</a>
        <a href="<?php echo buildShopUrl(['categories' => ['bodycare']]); ?>" class="qam-category-tab <?php echo $isBodycareActive ? 'is-active' : ''; ?>">Bodycare</a>
        <a href="<?php echo buildShopUrl(['categories' => ['suncare']]); ?>" class="qam-category-tab <?php echo $isSuncareActive ? 'is-active' : ''; ?>">Suncare</a>
      </div>

      <!-- Actions -->
      <div class="qam-shop-filter-actions">
        <!-- Desktop Sort Select -->
        <div class="qam-sort-control desktop-only">
          <label for="desktop-sort-select" class="sr-only">Sort By</label>
          <select 
            id="desktop-sort-select" 
            name="sort" 
            form="filterForm"
            onchange="document.getElementById('filterForm').submit()"
            class="qam-sort-select"
          >
            <option value="best" <?php echo ($sort_by == 'best') ? 'selected' : ''; ?>>Best Sellers</option>
            <option value="price_low" <?php echo ($sort_by == 'price_low') ? 'selected' : ''; ?>>Price: Low to High</option>
            <option value="price_high" <?php echo ($sort_by == 'price_high') ? 'selected' : ''; ?>>Price: High to Low</option>
            <option value="new" <?php echo ($sort_by == 'new') ? 'selected' : ''; ?>>New Arrivals</option>
            <option value="rating" <?php echo ($sort_by == 'rating') ? 'selected' : ''; ?>>Top Rated</option>
          </select>
        </div>

        <!-- Mobile Sort Select -->
        <div class="qam-sort-control mobile-only">
          <label for="mobile-sort-select" class="sr-only">Sort By</label>
          <select 
            id="mobile-sort-select" 
            name="sort" 
            form="mobileFilterForm"
            onchange="document.getElementById('mobileFilterForm').submit()"
            class="qam-sort-select"
          >
            <option value="best" <?php echo ($sort_by == 'best') ? 'selected' : ''; ?>>Best Sellers</option>
            <option value="price_low" <?php echo ($sort_by == 'price_low') ? 'selected' : ''; ?>>Price: Low to High</option>
            <option value="price_high" <?php echo ($sort_by == 'price_high') ? 'selected' : ''; ?>>Price: High to Low</option>
            <option value="new" <?php echo ($sort_by == 'new') ? 'selected' : ''; ?>>New Arrivals</option>
            <option value="rating" <?php echo ($sort_by == 'rating') ? 'selected' : ''; ?>>Top Rated</option>
          </select>
        </div>

        <!-- Filter Toggle Button -->
        <button type="button" class="qam-filter-toggle-btn" id="filterDrawerTrigger" aria-expanded="false" aria-controls="filterDrawer">
          <span class="qam-filter-btn-text">Filters</span>
          <span class="qam-filter-active-indicator" style="<?php echo !empty($activeFilterTags) ? 'display: inline-block;' : 'display: none;'; ?>"></span>
          <i class="fa-solid fa-sliders"></i>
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
              $isFeature = false;
              $chapterCount = count($chapterProducts);
              if ($chapterCount <= 3) {
                  if ($index === 0) {
                      $isFeature = true;
                  }
              } else {
                  if ($index === 3) {
                      $isFeature = true;
                  }
              }
              // Uses qam-feature-card styling for the featured product cards
              $productCardVariant = $isFeature ? 'feature' : 'standard';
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

<!-- Filter Drawer and bottom sheet container -->
<div class="qam-filter-drawer" id="filterDrawer" aria-hidden="true">
  <div class="qam-filter-drawer-backdrop" data-filter-close></div>
  <div class="qam-filter-drawer-panel">
    
    <!-- Close Button -->
    <button type="button" class="qam-filter-drawer-close" data-filter-close aria-label="Close filters">
      <i class="fa-solid fa-xmark"></i>
    </button>
    
    <!-- Desktop Filter Form -->
    <form action="shop.php" method="GET" id="filterForm" class="qam-filter-form-desktop">
      <h2 class="qam-filter-drawer-title">Refine The Edit</h2>
      
      <!-- Search Input -->
      <div class="qam-filter-section">
        <label for="desktop-search" class="qam-filter-label">Search Formulas</label>
        <div class="qam-search-input-wrapper">
          <input type="search" id="desktop-search" name="search" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Search..." class="qam-search-input" />
        </div>
      </div>

      <!-- Categories -->
      <div class="qam-filter-section">
        <span class="qam-filter-label">Categories</span>
        <div class="qam-filter-options">
          <?php foreach ($categoryOptions as $key => $label): ?>
            <?php $checked = in_array($key, $selected_categories) ? 'checked' : ''; ?>
            <div class="qam-checkbox-group">
              <input type="checkbox" name="categories[]" value="<?php echo $key; ?>" id="desktop-cat-<?php echo $key; ?>" <?php echo $checked; ?> />
              <label for="desktop-cat-<?php echo $key; ?>"><?php echo $label; ?></label>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Formula Types -->
      <div class="qam-filter-section">
        <span class="qam-filter-label">Formula Types</span>
        <div class="qam-filter-options">
          <?php foreach ($typeOptions as $key => $label): ?>
            <?php $checked = in_array($key, $selected_types) ? 'checked' : ''; ?>
            <div class="qam-checkbox-group">
              <input type="checkbox" name="types[]" value="<?php echo $key; ?>" id="desktop-type-<?php echo $key; ?>" <?php echo $checked; ?> />
              <label for="desktop-type-<?php echo $key; ?>"><?php echo $label; ?></label>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Skin Type Compatibility -->
      <div class="qam-filter-section">
        <span class="qam-filter-label">Skin Compatibility</span>
        <div class="qam-filter-options">
          <?php foreach ($legacySkinTypeOptions as $key => $label): ?>
            <?php $checked = in_array($key, $selected_skinTypes) ? 'checked' : ''; ?>
            <div class="qam-checkbox-group">
              <input type="checkbox" name="skinTypes[]" value="<?php echo $key; ?>" id="desktop-skin-<?php echo $key; ?>" <?php echo $checked; ?> />
              <label for="desktop-skin-<?php echo $key; ?>"><?php echo $label; ?></label>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Max Price -->
      <div class="qam-filter-section">
        <label for="desktop-max-price" class="qam-filter-label">Max Price</label>
        <input 
          type="range" 
          name="maxPrice" 
          min="10" 
          max="150" 
          value="<?php echo $max_price; ?>" 
          id="desktop-max-price" 
          class="qam-price-range" 
          oninput="document.getElementById('desktop-price-val').innerText = '$' + this.value"
        />
        <div class="qam-price-labels">
          <span>$10</span>
          <span class="qam-price-current" id="desktop-price-val">$<?php echo $max_price; ?></span>
          <span>$150</span>
        </div>
      </div>

      <!-- Form Actions -->
      <div class="qam-filter-actions-group">
        <button type="submit" class="qam-btn-apply">Apply Edit</button>
        <a href="shop.php" class="qam-btn-reset">Reset</a>
      </div>
    </form>

    <!-- Mobile Filter Form -->
    <form action="shop.php" method="GET" id="mobileFilterForm" class="qam-filter-form-mobile">
      <h2 class="qam-filter-drawer-title">Refine The Edit</h2>

      <!-- Search Input -->
      <div class="qam-filter-section">
        <label for="mobile-search" class="qam-filter-label">Search Formulas</label>
        <div class="qam-search-input-wrapper">
          <input type="search" id="mobile-search" name="search" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Search..." class="qam-search-input" />
        </div>
      </div>

      <!-- Categories -->
      <div class="qam-filter-section">
        <span class="qam-filter-label">Categories</span>
        <div class="qam-filter-options">
          <?php foreach ($categoryOptions as $key => $label): ?>
            <?php $checked = in_array($key, $selected_categories) ? 'checked' : ''; ?>
            <div class="qam-checkbox-group">
              <input type="checkbox" name="categories[]" value="<?php echo $key; ?>" id="mobile-cat-<?php echo $key; ?>" <?php echo $checked; ?> />
              <label for="mobile-cat-<?php echo $key; ?>"><?php echo $label; ?></label>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Formula Types -->
      <div class="qam-filter-section">
        <span class="qam-filter-label">Formula Types</span>
        <div class="qam-filter-options">
          <?php foreach ($typeOptions as $key => $label): ?>
            <?php $checked = in_array($key, $selected_types) ? 'checked' : ''; ?>
            <div class="qam-checkbox-group">
              <input type="checkbox" name="types[]" value="<?php echo $key; ?>" id="mobile-type-<?php echo $key; ?>" <?php echo $checked; ?> />
              <label for="mobile-type-<?php echo $key; ?>"><?php echo $label; ?></label>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Skin Type Compatibility -->
      <div class="qam-filter-section">
        <span class="qam-filter-label">Skin Compatibility</span>
        <div class="qam-filter-options">
          <?php foreach ($legacySkinTypeOptions as $key => $label): ?>
            <?php $checked = in_array($key, $selected_skinTypes) ? 'checked' : ''; ?>
            <div class="qam-checkbox-group">
              <input type="checkbox" name="skinTypes[]" value="<?php echo $key; ?>" id="mobile-skin-<?php echo $key; ?>" <?php echo $checked; ?> />
              <label for="mobile-skin-<?php echo $key; ?>"><?php echo $label; ?></label>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Max Price -->
      <div class="qam-filter-section">
        <label for="mobile-max-price" class="qam-filter-label">Max Price</label>
        <input 
          type="range" 
          name="maxPrice" 
          min="10" 
          max="150" 
          value="<?php echo $max_price; ?>" 
          id="mobile-max-price" 
          class="qam-price-range"
          oninput="document.getElementById('mobile-price-val').innerText = '$' + this.value"
        />
        <div class="qam-price-labels">
          <span>$10</span>
          <span class="qam-price-current" id="mobile-price-val">$<?php echo $max_price; ?></span>
          <span>$150</span>
        </div>
      </div>

      <!-- Form Actions -->
      <div class="qam-filter-actions-group">
        <button type="submit" class="qam-btn-apply">Apply Edit</button>
        <a href="shop.php" class="qam-btn-reset">Reset</a>
      </div>
    </form>

  </div>
</div>

<!-- Back to Top Button -->
<button type="button" class="back-to-top-btn" id="backToTopBtn" aria-label="Back to top">
  <i class="fa-solid fa-arrow-up"></i>
</button>

<!-- Quick View Modal Placeholder Shell -->
<div class="qam-quick-view" id="shopQuickView" aria-hidden="true">
  <div class="qam-quick-view-backdrop" data-quick-view-close></div>
  <section class="qam-quick-view-panel" role="dialog" aria-modal="true" aria-labelledby="shopQuickViewTitle">
    <button type="button" class="qam-quick-view-close" data-quick-view-close aria-label="Close quick view">
      <i class="fa-solid fa-xmark"></i>
    </button>
    <div class="qam-quick-view-media"></div>
    <div class="qam-quick-view-copy"></div>
  </section>
</div>

<?php
require_once 'footer.php';
?>
