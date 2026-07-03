<?php
/**
 * GlowCare Database mock file
 * Mimics a database using PHP Arrays
 */

$productsJsonPath = __DIR__ . '/products.json';
$products = [];
if (file_exists($productsJsonPath)) {
    $products = json_decode(file_get_contents($productsJsonPath), true);
    if (!is_array($products)) {
        $products = [];
    }
}

$blogPosts = [

    [
        "id" => "b2",
        "title" => "Why Ceramides Are Your Skin Barrier's Best Friend",
        "summary" => "Everything you need to know about repairing your skin barrier with ceramide-infused products.",
        "image" => "https://images.unsplash.com/photo-1556228578-0d85b1a4d571?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
        "date" => "Oct 05, 2023",
        "category" => "Ingredients",
        "content" => "<p>Ceramides are lipids (fats) that are naturally found in high concentrations in the uppermost layers of our skin. They make up over 50% of the skin’s composition, so it’s no surprise they play a vital role in determining how your skin looks and responds to environmental threats.</p><p>Think of ceramides as the mortar between bricks. If the bricks are your skin cells and the mortar is compromised, moisture escapes and irritants can easily enter. This leads to dryness, redness, and sensitivity.</p><p>To restore your barrier, look for products rich in ceramides and fatty acids. Our best-selling <a href=\"product.php?id=Ceramides-Restore-Hand-Cream\" class=\"text-primary-custom fw-bold\">Gentle Genius™ Barrier Care Rapid Rescue Hand Cream</a> is clinically proven to trigger your skin to renew its own barrier, keeping dry, chapped hands moisturized and healthy.</p>"
    ],
    [
        "id" => "b3",
        "title" => "Transitioning Your Skincare for Winter",
        "summary" => "Cold weather demands higher hydration. Here is how to adjust your routine.",
        "image" => "https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
        "date" => "Sep 28, 2023",
        "category" => "Seasonal",
        "content" => "<p>As temperatures drop, the humidity in the air plumets, and indoor heating further strips moisture from your skin. This transition can leave your skin feeling tight, flaky, or unusually sensitive. To keep your glow alive during winter, your routine needs a seasonal shift.</p><p>Switch from lightweight gel cleansers to hydrating ones, and swap your light summer lotion for a richer cream. Adding a soothing gel like our <a href=\"product.php?id=Birch-Moisturizing-Soothing-Gel\" class=\"text-primary-custom fw-bold\">Birch Moisturizing Soothing Gel</a> under your moisturizer can provide a deep moisture layer.</p><p>Finally, don't forget to protect exposed skin like your lips and hands. Incorporate a thick body butter like the <a href=\"product.php?id=Nourishing-Shea-Body-Butter\" class=\"text-primary-custom fw-bold\">Nourishing Shea Body Butter</a> to prevent cracks and dryness.</p>"
    ],
    [
        "id" => "blog-niacinamide",
        "title" => "Why The Ordinary Niacinamide 10% + Zinc 1% is a Must-Have for Oily Skin",
        "summary" => "Discover how this budget-friendly serum regulates sebum, minimizes pores, and helps prevent breakouts.",
        "image" => "images/Skincare/The-Ordinary-Niacinamide-10%25/The-Ordinary-Niacinamide-10%25-1.png",
        "date" => "Jul 03, 2026",
        "category" => "Ingredients",
        "content" => "<p>If you struggle with excess oil, large pores, or frequent breakouts, you have likely heard of Niacinamide. This powerhouse ingredient (also known as Vitamin B3) has taken the skincare world by storm, and for a good reason. Among various formulations, <strong>The Ordinary Niacinamide 10% + Zinc 1%</strong> stands out as a global favorite.</p><p>Niacinamide works by reinforcing the skin barrier, reducing water loss, and improving skin texture. At a 10% concentration, it helps fade hyperpigmentation and acne scars. The addition of 1% Zinc PCA is a game-changer for oily skin, as Zinc regulates sebum production and has anti-inflammatory properties that calm active breakouts.</p><p>Incorporating this serum into your morning and evening routines is simple. After toning, apply a few drops to your face and gently pat it in. Follow up with your favorite moisturizer and SPF.</p><p>Ready to experience the benefits? You can view and order <a href=\"product.php?id=The-Ordinary-Niacinamide-10%\" class=\"text-primary-custom fw-bold\">The Ordinary Niacinamide 10% + Zinc 1% here</a> directly on our store.</p>"
    ],
    [
        "id" => "blog-rice-water",
        "title" => "Deep Cleanse and Brighten with Rice Water Foaming Cleanser",
        "summary" => "Learn about the ancient Korean beauty secret of rice water and how it transforms dull skin.",
        "image" => "images/Skincare/Rice-Water-Bright/Rice-Water-Bright-1.png",
        "date" => "Jul 02, 2026",
        "category" => "Routine",
        "content" => "<p>Rice water has been used for centuries by women in East Asia (particularly in Korea and Japan) to wash their faces and hair, leaving them with smooth, bright, and radiant skin. Today, this traditional wisdom is backed by science and encapsulated in modern formulas like the <strong>Rice Water Bright Foaming Cleanser</strong>.</p><p>Rice water is naturally rich in vitamins (especially Vitamin A, B, and E), minerals, and amino acids. These nutrients help nourish the skin, soothe irritation, and gently brighten dull areas. When formulated as a creamy cleanser, it lifts away makeup, SPF, and excess sebum without stripping the skin's natural moisture barrier.</p><p>This foaming cleanser creates a rich, whipped-cream lather that feels incredibly luxurious on the skin. It cleanses deeply inside the pores, leaving your face feeling refreshed, soft, and visibly brighter after just one wash.</p><p>Experience this K-beauty essential by visiting the product page for <a href=\"product.php?id=Rice-Water-Bright\" class=\"text-primary-custom fw-bold\">Rice Water Bright Foaming Cleanser</a> to purchase it today.</p>"
    ],
    [
        "id" => "blog-hand-cream",
        "title" => "Repair Your Dry Hands with Ceramides Rapid Rescue Hand Cream",
        "summary" => "Why your hands age faster than your face, and how to repair the skin barrier on your hands.",
        "image" => "images/Bodycare/Ceramides-Restore-Hand-Cream/Ceramides-Restore-Hand-Cream-1.png",
        "date" => "Jul 01, 2026",
        "category" => "Seasonal",
        "content" => "<p>Did you know that the skin on the back of your hands is much thinner than the skin on your face? Additionally, our hands have very few sebaceous (oil) glands, making them highly susceptible to dryness, cracking, and premature aging—especially with frequent hand washing and exposure to cold weather.</p><p>To protect and repair dry hands, a simple moisturizer isn't always enough. You need barrier-repairing ingredients like <strong>Ceramides</strong> and <strong>Colloidal Oat</strong>. Ceramides mimic the natural lipids in your skin barrier to lock in moisture, while Colloidal Oat provides instant soothing and anti-inflammatory relief for dry, irritated skin.</p><p>Our <strong>Gentle Genius™ Barrier Care Rapid Rescue Hand Cream</strong> features a biomimicking Ceramide complex along with Shea Butter and Argan oil. This fast-absorbing formula leaves no greasy residue, making it perfect for daily use on the go.</p><p>Keep your hands soft and protected. Get your own <a href=\"product.php?id=Ceramides-Restore-Hand-Cream\" class=\"text-primary-custom fw-bold\">Gentle Genius Ceramides Restore Hand Cream here</a> on our online shop.</p>"
    ]
];

/**
 * Pre-computed hash index for O(1) product lookups.
 * Key: product ID → Value: product array
 * Build complexity: O(n) once at include time.
 */
$productIndex = array_combine(array_column($products, 'id'), $products);

// Build inverted indexes for O(1) category, skin type, and type searches.
$categoryIndex = [];
$skinTypeIndex = [];
$typeIndex = [];

// Determine all unique skin types (excluding "All Skin Types") to associate with "All Skin Types" products
$allSpecificSkinTypes = [];
foreach ($products as $p) {
    if ($p['skinType'] !== 'All Skin Types') {
        $allSpecificSkinTypes[$p['skinType']] = true;
    }
}
$allSpecificSkinTypes = array_merge(array_keys($allSpecificSkinTypes), ['Combination']);

foreach ($products as $p) {
    $id = $p['id'];
    
    // Category indexing
    $cat = $p['category'];
    if (!isset($categoryIndex[$cat])) {
        $categoryIndex[$cat] = [];
    }
    $categoryIndex[$cat][] = $id;
    
    // Type indexing
    $type = $p['type'];
    if (!isset($typeIndex[$type])) {
        $typeIndex[$type] = [];
    }
    $typeIndex[$type][] = $id;
    
    // Skin type indexing
    $skinType = $p['skinType'];
    if ($skinType === 'All Skin Types') {
        if (!isset($skinTypeIndex['All Skin Types'])) {
            $skinTypeIndex['All Skin Types'] = [];
        }
        $skinTypeIndex['All Skin Types'][] = $id;
        
        foreach ($allSpecificSkinTypes as $st) {
            if (!isset($skinTypeIndex[$st])) {
                $skinTypeIndex[$st] = [];
            }
            $skinTypeIndex[$st][] = $id;
        }
    } else {
        if (!isset($skinTypeIndex[$skinType])) {
            $skinTypeIndex[$skinType] = [];
        }
        $skinTypeIndex[$skinType][] = $id;
    }
}

/**
 * Gets all products.
 * Time Complexity: O(1) - returns reference to global array.
 * Space Complexity: O(1).
 *
 * @return array List of all products
 */
function getProducts() {
    global $products;
    return $products;
}

/**
 * Gets a product by ID.
 * Time Complexity: O(1) - O(1) Hash Map lookup.
 * Space Complexity: O(1).
 *
 * @param string $id Product ID
 * @return array|null Product array or null if not found
 */
function getProductById($id) {
    global $productIndex;
    return $productIndex[$id] ?? null;
}

/**
 * Gets multiple products by their IDs using batch lookup.
 * Time Complexity: O(k) where k is the number of requested IDs.
 * Space Complexity: O(k) to store the returned array.
 *
 * @param array $ids Array of product IDs to fetch
 * @return array List of products found
 */
function getProductsByIds(array $ids) {
    global $productIndex;
    $res = [];
    foreach ($ids as $id) {
        if (isset($productIndex[$id])) {
            $res[] = $productIndex[$id];
        }
    }
    return $res;
}

/**
 * Gets best selling products.
 * Time Complexity: O(n) to scan and filter all products, then O(limit) to slice.
 * Space Complexity: O(n) to store intermediate matches.
 *
 * @param int $limit Max number of items to return
 * @return array List of best seller products
 */
function getBestSellers($limit = 4) {
    global $products;
    $res = [];
    foreach ($products as $p) {
        if (!empty($p['isBestSeller'])) {
            $res[] = $p;
        }
    }
    if (empty($res)) {
        return array_slice($products, 0, $limit);
    }
    return array_slice($res, 0, $limit);
}

/**
 * Gets new arrival products.
 * Time Complexity: O(n) to scan and filter all products, then O(limit) to slice.
 * Space Complexity: O(n) to store intermediate matches.
 *
 * @param int $limit Max number of items to return
 * @return array List of new arrival products
 */
function getNewArrivals($limit = 4) {
    global $products;
    $res = [];
    foreach ($products as $p) {
        if ($p['isNewArrival']) {
            $res[] = $p;
        }
    }
    return array_slice($res, 0, $limit);
}

/**
 * Gets all blog posts.
 * Time Complexity: O(1) - returns reference to global array.
 * Space Complexity: O(1).
 *
 * @return array List of blog posts
 */
function getBlogPosts() {
    global $blogPosts;
    return $blogPosts;
}

/**
 * Gets a blog post by its ID.
 *
 * @param string $id
 * @return array|null The blog post data or null if not found
 */
function getBlogPostById($id) {
    global $blogPosts;
    foreach ($blogPosts as $post) {
        if ($post['id'] === $id) {
            return $post;
        }
    }
    return null;
}

/**
 * Gets product IDs matching a category.
 * Time Complexity: O(1) inverted index lookup.
 * Space Complexity: O(1).
 *
 * @param string $category
 * @return array Array of product IDs
 */
function getIdsByCategory($category) {
    global $categoryIndex;
    return $categoryIndex[$category] ?? [];
}

/**
 * Gets product IDs matching a skin type.
 * Time Complexity: O(1) inverted index lookup.
 * Space Complexity: O(1).
 *
 * @param string $skinType
 * @return array Array of product IDs
 */
function getIdsBySkinType($skinType) {
    global $skinTypeIndex;
    return $skinTypeIndex[$skinType] ?? [];
}

/**
 * Gets product IDs matching a product type.
 * Time Complexity: O(1) inverted index lookup.
 * Space Complexity: O(1).
 *
 * @param string $type
 * @return array Array of product IDs
 */
function getIdsByType($type) {
    global $typeIndex;
    return $typeIndex[$type] ?? [];
}

/**
 * Calculates the Jaccard Similarity between two sets of features.
 * Formula: J(A, B) = |A ∩ B| / |A ∪ B|
 *
 * Time Complexity: O(count(a) + count(b))
 * Space Complexity: O(count(a) + count(b)) to store union and intersection.
 *
 * @param array $a Features of product A
 * @param array $b Features of product B
 * @return float Similarity score between 0.0 and 1.0
 */
function jaccardSimilarity(array $a, array $b): float {
    $intersection = array_intersect($a, $b);
    $union = array_unique(array_merge($a, $b));
    
    $unionCount = count($union);
    if ($unionCount === 0) {
        return 0.0;
    }
    
    return (float) (count($intersection) / $unionCount);
}

/**
 * Helper to extract tag sets like [category, type, skinType, brand].
 * Time Complexity: O(1).
 * Space Complexity: O(1).
 *
 * @param array $product
 * @return array List of similarity tags
 */
function getProductFeatures(array $product): array {
    return [
        $product['category'],
        $product['type'],
        $product['skinType'],
        $product['brand']
    ];
}

/**
 * Recommends products using Jaccard Similarity based on product attributes.
 * Excludes the target product itself.
 * Uses PHP's usort with the spaceship operator (<=>) for stable ranking.
 *
 * Time Complexity: O(n * log(n)) where n is the total number of products.
 * Space Complexity: O(n) to store similarity scores.
 *
 * @param array $product The target product to base recommendations on
 * @param int $limit Number of recommendations to return
 * @return array Recommended products sorted by similarity descending
 */
function getRecommendedProducts(array $product, int $limit = 4): array {
    global $products;
    
    $targetFeatures = getProductFeatures($product);
    $scoredProducts = [];
    
    foreach ($products as $p) {
        if ($p['id'] === $product['id']) {
            continue;
        }
        
        $pFeatures = getProductFeatures($p);
        $score = jaccardSimilarity($targetFeatures, $pFeatures);
        
        $scoredProducts[] = [
            'product' => $p,
            'score' => $score
        ];
    }
    
    usort($scoredProducts, function($a, $b) {
        if ($b['score'] <=> $a['score']) {
            return $b['score'] <=> $a['score'];
        }
        return $b['product']['rating'] <=> $a['product']['rating'];
    });
    
    $recommended = [];
    for ($i = 0; $i < min($limit, count($scoredProducts)); $i++) {
        $recommended[] = $scoredProducts[$i]['product'];
    }
    
    return $recommended;
}
?>
