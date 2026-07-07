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

?>

<div class="container-xxl px-4 py-5">
  <div class="row g-5">
    
    <!-- Left Sidebar Filter -->
    <aside class="col-12 col-md-3 flex-shrink-0 pt-2">
      <form action="shop.php" method="GET" id="filterForm">
        <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom border-charcoal-10">
          <h2 class="text-[13px] font-bold uppercase tracking-[0.2em] text-charcoal mb-0">Filter</h2>
          <button type="submit" class="btn btn-dark py-1 px-3 text-[11px] uppercase tracking-widest text-white rounded-0 border-0" style="background-color: var(--color-charcoal);">Apply</button>
        </div>

        <div class="d-flex flex-column gap-4">
          <!-- Category Filter -->
          <div class="border-bottom border-charcoal-10 pb-4">
            <h3 class="text-xs uppercase font-bold tracking-widest text-charcoal mb-3">Category</h3>
            <div class="d-flex flex-column gap-2">
              <?php 
              $cats = ['skincare' => 'Skincare', 'bodycare' => 'Bodycare', 'suncare' => 'Suncare'];
              foreach ($cats as $key => $label):
                  $checked = in_array($key, $selected_categories) ? 'checked' : '';
                  $input_id = 'cat-' . $key;
              ?>
                <div class="form-check d-flex align-items-center gap-2 mb-0">
                  <input 
                    type="checkbox" 
                    name="categories[]" 
                    value="<?php echo $key; ?>" 
                    id="<?php echo $input_id; ?>"
                    <?php echo $checked; ?> 
                    onchange="document.getElementById('filterForm').submit()" 
                    class="form-check-input mt-0 border-secondary focus:ring-0 cursor-pointer rounded-0"
                    style="width: 16px; height: 16px;"
                  />
                  <label class="form-check-label text-charcoal-70 cursor-pointer" for="<?php echo $input_id; ?>" style="font-size: 14px;"><?php echo $label; ?></label>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Skin Type Filter -->
          <div class="border-bottom border-charcoal-10 pb-4">
            <h3 class="text-xs uppercase font-bold tracking-widest text-charcoal mb-3">Skin Type</h3>
            <div class="d-flex flex-column gap-2">
              <?php 
              $skin_types = ['all' => 'All Skin Types', 'dry' => 'Dry', 'oily' => 'Oily', 'combination' => 'Combination', 'sensitive' => 'Sensitive'];
              foreach ($skin_types as $key => $label):
                  $checked = in_array($key, $selected_skinTypes) ? 'checked' : '';
                  $input_id = 'skin-' . $key;
              ?>
                <div class="form-check d-flex align-items-center gap-2 mb-0">
                  <input 
                    type="checkbox" 
                    name="skinTypes[]" 
                    value="<?php echo $key; ?>" 
                    id="<?php echo $input_id; ?>"
                    <?php echo $checked; ?> 
                    onchange="document.getElementById('filterForm').submit()" 
                    class="form-check-input mt-0 border-secondary focus:ring-0 cursor-pointer rounded-0"
                    style="width: 16px; height: 16px;"
                  />
                  <label class="form-check-label text-charcoal-70 cursor-pointer" for="<?php echo $input_id; ?>" style="font-size: 14px;"><?php echo $label; ?></label>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Price Filter -->
          <div class="border-bottom border-charcoal-10 pb-4">
             <h3 class="text-xs uppercase font-bold tracking-widest text-charcoal mb-3">Max Price</h3>
             <div class="pt-2">
               <input 
                 type="range" 
                 name="maxPrice" 
                 min="10" 
                 max="150" 
                 value="<?php echo $max_price; ?>" 
                 oninput="document.getElementById('priceVal').innerText = '$' + this.value"
                 onchange="document.getElementById('filterForm').submit()"
                 class="form-range"
                 style="accent-color: var(--color-primary);"
               />
               <div class="d-flex justify-content-between text-xs text-secondary mt-2">
                 <span>Min: $10</span>
                 <span id="priceVal" class="fw-bold text-charcoal">$<?php echo $max_price; ?></span>
               </div>
             </div>
          </div>
          
          <a href="shop.php" class="text-[11px] text-uppercase tracking-widest text-danger text-decoration-none border-bottom border-danger pb-1" style="width: fit-content; border-color: rgba(220, 53, 69, 0.3) !important;">Reset Filters</a>
        </div>
      </form>
    </aside>

    <!-- Main Product Area -->
    <div class="col-12 col-md-9">
      <!-- Top Control Bar -->
      <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center mb-4 pb-3 border-bottom border-charcoal-10">
        <div class="text-xs text-charcoal-60 mb-3 mb-sm-0 tracking-wider text-uppercase">
          SHOWING <span class="fw-bold text-charcoal"><?php echo count($filtered_products); ?></span> PRODUCTS
        </div>
        
        <div class="d-flex align-items-center gap-3">
          <label for="sort" class="text-xs text-uppercase fw-bold tracking-widest text-charcoal mb-0">Sort By:</label>
          <select 
            id="sort" 
            name="sort" 
            form="filterForm"
            onchange="document.getElementById('filterForm').submit()"
            class="form-select form-select-sm border-0 border-bottom border-charcoal-30 rounded-0 bg-transparent text-xs py-1 px-2 outline-none shadow-none cursor-pointer text-charcoal"
          >
            <option value="best" <?php echo ($sort_by == 'best') ? 'selected' : ''; ?>>Best Sellers</option>
            <option value="price_low" <?php echo ($sort_by == 'price_low') ? 'selected' : ''; ?>>Price: Low to High</option>
            <option value="price_high" <?php echo ($sort_by == 'price_high') ? 'selected' : ''; ?>>Price: High to Low</option>
            <option value="new" <?php echo ($sort_by == 'new') ? 'selected' : ''; ?>>New Arrivals</option>
            <option value="rating" <?php echo ($sort_by == 'rating') ? 'selected' : ''; ?>>Top Rated</option>
          </select>
        </div>
      </div>

      <!-- Product Grid -->
      <?php if (empty($filtered_products)): ?>
        <div class="text-center py-5">
          <p class="text-charcoal-50 text-sm">No products found matching the filters.</p>
        </div>
      <?php else: ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 reveal-stagger">
          <?php foreach ($filtered_products as $product): ?>
            <?php include 'partials/product-card.php'; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<?php
require_once 'footer.php';
?>
