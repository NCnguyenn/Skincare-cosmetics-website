<?php
require_once 'db.php';
require_once 'header.php';

// Retrieve all products
$all_products = getProducts();
$filtered_products = [];

// Get filter parameters from URL/GET
$selected_categories = isset($_GET['categories']) ? (array)$_GET['categories'] : [];
$selected_skinTypes = isset($_GET['skinTypes']) ? (array)$_GET['skinTypes'] : [];
$max_price = isset($_GET['maxPrice']) ? floatval($_GET['maxPrice']) : 150.0;
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'best';

// Pre-fill categories from single query param if exists (from categories links on homepage)
if (isset($_GET['category']) && !empty($_GET['category'])) {
    $selected_categories[] = strtolower($_GET['category']);
}
if (isset($_GET['type']) && !empty($_GET['type'])) {
    // If filtering by specific product type
    $type_filter = strtolower($_GET['type']);
} else {
    $type_filter = null;
}
if (isset($_GET['skinType']) && !empty($_GET['skinType'])) {
    $selected_skinTypes[] = strtolower($_GET['skinType']);
}

$search_query = isset($_GET['search']) ? trim(strtolower($_GET['search'])) : '';

// Perform filtering via Set Intersection on Inverted Indexes
$candidate_ids = array_column($all_products, 'id');

// 1. Filter by category
if (!empty($selected_categories)) {
    $cat_ids = [];
    foreach ($selected_categories as $cat) {
        $capitalized = ucfirst(strtolower($cat));
        $cat_ids = array_merge($cat_ids, getIdsByCategory($capitalized));
    }
    $candidate_ids = array_intersect($candidate_ids, $cat_ids);
}

// 2. Filter by type (specific product type like cleansers, serums)
if ($type_filter !== null) {
    $capitalized_type = ucfirst(strtolower($type_filter));
    $type_ids = getIdsByType($capitalized_type);
    $candidate_ids = array_intersect($candidate_ids, $type_ids);
}

// 3. Filter by skin type
if (!empty($selected_skinTypes)) {
    $skin_ids = [];
    foreach ($selected_skinTypes as $st) {
        $mapped_key = null;
        if ($st === 'all') $mapped_key = 'All Skin Types';
        elseif ($st === 'dry') $mapped_key = 'Dry';
        elseif ($st === 'oily') $mapped_key = 'Oily';
        elseif ($st === 'sensitive') $mapped_key = 'Sensitive';
        elseif ($st === 'combination') $mapped_key = 'Combination';
        elseif ($st === 'dull') $mapped_key = 'Dull Skin';
        
        if ($mapped_key !== null) {
            $skin_ids = array_merge($skin_ids, getIdsBySkinType($mapped_key));
        }
    }
    $candidate_ids = array_intersect($candidate_ids, $skin_ids);
}

// Resolve remaining candidates and apply secondary filters (price & search)
foreach ($candidate_ids as $id) {
    $product = getProductById($id);
    if ($product) {
        // 4. Filter by price
        if ($product['price'] > $max_price) {
            continue;
        }
        
        // 5. Filter by search query
        if (!empty($search_query)) {
            if (strpos(strtolower($product['name']), $search_query) === false && 
                strpos(strtolower($product['description'] ?? ''), $search_query) === false) {
                continue;
            }
        }
        
        $filtered_products[] = $product;
    }
}

// Perform sorting
if ($sort_by === 'price_low') {
    usort($filtered_products, function($a, $b) {
        return $a['price'] <=> $b['price'];
    });
} elseif ($sort_by === 'price_high') {
    usort($filtered_products, function($a, $b) {
        return $b['price'] <=> $a['price'];
    });
} elseif ($sort_by === 'new') {
    // Put new arrivals first
    usort($filtered_products, function($a, $b) {
        return $b['isNewArrival'] <=> $a['isNewArrival'];
    });
} // default 'best' keeps order in db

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
            style="width: 160px;"
          >
            <option value="best" <?php echo ($sort_by == 'best') ? 'selected' : ''; ?>>Best Sellers</option>
            <option value="price_low" <?php echo ($sort_by == 'price_low') ? 'selected' : ''; ?>>Price: Low to High</option>
            <option value="price_high" <?php echo ($sort_by == 'price_high') ? 'selected' : ''; ?>>Price: High to Low</option>
            <option value="new" <?php echo ($sort_by == 'new') ? 'selected' : ''; ?>>New Arrivals</option>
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
