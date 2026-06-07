<?php
/**
 * GlowCare Database mock file
 * Mimics a database using PHP Arrays
 */

$products = [
    [
        "id" => "p1",
        "name" => "Hydrating Rose Petal Toner",
        "brand" => "GlowCare",
        "price" => 32.00,
        "rating" => 4.8,
        "reviews" => 124,
        "category" => "Skincare",
        "type" => "Toners",
        "skinType" => "All Skin Types",
        "image" => "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
        "gallery" => [
            "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1556228720-192a6af4e86e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
        ],
        "description" => "A deeply hydrating, gentle toner formulated with real rose petals to soothe and refresh skin while balancing pH levels.",
        "isBestSeller" => true,
        "isNewArrival" => false,
        "stock" => 15
    ],
    [
        "id" => "p2",
        "name" => "Vitamin C Brightening Serum",
        "brand" => "GlowCare",
        "price" => 48.00,
        "rating" => 4.9,
        "reviews" => 312,
        "category" => "Skincare",
        "type" => "Serums",
        "skinType" => "Dull Skin",
        "image" => "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
        "gallery" => [
            "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1571781550435-67fb2b15c929?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
        ],
        "description" => "A potent 15% Vitamin C serum packed with antioxidants to visibly brighten tone, firm skin, and reduce the appearance of dark spots.",
        "isBestSeller" => true,
        "isNewArrival" => false,
        "stock" => 4
    ],
    [
        "id" => "p3",
        "name" => "Mineral Daily Suncare SPF 50",
        "brand" => "GlowCare",
        "price" => 36.00,
        "rating" => 4.6,
        "reviews" => 89,
        "category" => "Suncare",
        "type" => "Sunscreens",
        "skinType" => "Sensitive",
        "image" => "https://images.unsplash.com/photo-1556228578-0d85b1a4d571?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
        "gallery" => [
            "https://images.unsplash.com/photo-1556228578-0d85b1a4d571?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1556228720-192a6af4e86e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
        ],
        "description" => "A lightweight, zero white-cast mineral sunscreen offering broad-spectrum UVA/UVB protection.",
        "isBestSeller" => false,
        "isNewArrival" => true,
        "stock" => 25
    ],
    [
        "id" => "p4",
        "name" => "Gentle Matcha Cleanser",
        "brand" => "GlowCare",
        "price" => 28.00,
        "rating" => 4.7,
        "reviews" => 145,
        "category" => "Skincare",
        "type" => "Cleansers",
        "skinType" => "Oily",
        "image" => "https://images.unsplash.com/photo-1556228720-192a6af4e86e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
        "gallery" => [
            "https://images.unsplash.com/photo-1556228720-192a6af4e86e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1571781550435-67fb2b15c929?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
        ],
        "description" => "An antioxidant-rich gel cleanser that effortlessly melts away makeup and impurities without stripping natural moisture.",
        "isBestSeller" => true,
        "isNewArrival" => true,
        "stock" => 0
    ],
    [
        "id" => "p5",
        "name" => "Nourishing Body Butter",
        "brand" => "GlowCare",
        "price" => 42.00,
        "rating" => 4.8,
        "reviews" => 210,
        "category" => "Bodycare",
        "type" => "Moisturizers",
        "skinType" => "Dry",
        "image" => "https://images.unsplash.com/photo-1617897903246-719242758050?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
        "gallery" => [
            "https://images.unsplash.com/photo-1617897903246-719242758050?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
        ],
        "description" => "Whipped shea and cocoa body butter that locks in moisture for 24 hours, leaving skin incredibly soft.",
        "isBestSeller" => false,
        "isNewArrival" => true,
        "stock" => 8
    ],
    [
        "id" => "p6",
        "name" => "Peptide Rescue Cream",
        "brand" => "GlowCare",
        "price" => 55.00,
        "rating" => 4.9,
        "reviews" => 420,
        "category" => "Skincare",
        "type" => "Moisturizers",
        "skinType" => "Dry",
        "image" => "https://images.unsplash.com/photo-1571781550435-67fb2b15c929?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
        "gallery" => [
            "https://images.unsplash.com/photo-1571781550435-67fb2b15c929?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
        ],
        "description" => "A deeply hydrating cream rich in peptides and ceramides to repair the skin barrier overnight.",
        "isBestSeller" => true,
        "isNewArrival" => false,
        "stock" => 3
    ],
    [
        "id" => "p7",
        "name" => "Rose Quartz Facial Roller",
        "brand" => "GlowTools",
        "price" => 24.00,
        "rating" => 4.5,
        "reviews" => 75,
        "category" => "Skincare",
        "type" => "Tools",
        "skinType" => "All Skin Types",
        "image" => "https://images.unsplash.com/photo-1596755389378-c31d21fd1273?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
        "gallery" => [
            "https://images.unsplash.com/photo-1596755389378-c31d21fd1273?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1556228578-0d85b1a4d571?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1556228720-192a6af4e86e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
        ],
        "description" => "A cooling, authentic rose quartz roller to depuff, soothe, and enhance serum absorption.",
        "isBestSeller" => false,
        "isNewArrival" => false,
        "stock" => 12
    ],
    [
        "id" => "p8",
        "name" => "Clarifying Clay Mask",
        "brand" => "GlowCare",
        "price" => 34.00,
        "rating" => 4.6,
        "reviews" => 142,
        "category" => "Skincare",
        "type" => "Masks",
        "skinType" => "Oily",
        "image" => "https://images.unsplash.com/photo-1549482199-bc1ca6f58502?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
        "gallery" => [
            "https://images.unsplash.com/photo-1549482199-bc1ca6f58502?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            "https://images.unsplash.com/photo-1556228720-192a6af4e86e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
        ],
        "description" => "A purifying clay mask that draws out impurities and refines pores without over-drying.",
        "isBestSeller" => false,
        "isNewArrival" => true,
        "stock" => 0
    ]
];

$blogPosts = [
    [
        "id" => "b1",
        "title" => "The Ultimate Layering Guide for Skincare",
        "summary" => "Discover the exact order you should apply your skincare products to maximize efficacy.",
        "image" => "https://images.unsplash.com/photo-1616683693504-3ea7e9ad6ece?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
        "date" => "Oct 12, 2023",
        "category" => "Routine"
    ],
    [
        "id" => "b2",
        "title" => "Why Ceramides Are Your Skin Barrier's Best Friend",
        "summary" => "Everything you need to know about repairing your skin barrier with ceramide-infused products.",
        "image" => "https://images.unsplash.com/photo-1556228578-0d85b1a4d571?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
        "date" => "Oct 05, 2023",
        "category" => "Ingredients"
    ],
    [
        "id" => "b3",
        "title" => "Transitioning Your Skincare for Winter",
        "summary" => "Cold weather demands higher hydration. Here is how to adjust your routine.",
        "image" => "https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
        "date" => "Sep 28, 2023",
        "category" => "Seasonal"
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
        if ($p['isBestSeller']) {
            $res[] = $p;
        }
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
