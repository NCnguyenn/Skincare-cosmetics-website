<?php
/**
 * Lumenora Data Layer
 * PDO-backed replacement for JSON mock data
 */
require_once __DIR__ . '/config/database.php';

/**
 * Resolve a catalog media URL to a local file using one URL-decoding pass.
 * Catalog paths may contain encoded percent signs such as %25.
 */
function catalogImagePath(string $rawPath, string $root = __DIR__): ?string {
    $path = rawurldecode((string) (parse_url($rawPath, PHP_URL_PATH) ?? ''));
    if ($path === '') {
        return null;
    }

    $relativePath = ltrim(str_replace('\\', '/', $path), '/');
    $filePath = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    return is_file($filePath) ? $filePath : null;
}

// Load all active products from database
$db = getDB();
$productStmt = $db->query("
    SELECT
        p.id AS db_id,
        p.legacy_id,
        p.slug,
        p.name,
        p.price,
        p.skin_type,
        p.display_tag_code,
        p.short_description,
        p.product_detail,
        p.benefits,
        p.how_to_use,
        p.stock_quantity,
        p.rating_cached,
        p.review_count_cached,
        b.name AS brand_name,
        pc.name AS category_name,
        pt.name AS type_name,
        ptag.label AS display_tag_label
    FROM products p
    JOIN brands b ON p.brand_id = b.id
    JOIN product_categories pc ON p.category_id = pc.id
    JOIN product_types pt ON p.product_type_id = pt.id
    LEFT JOIN product_tags ptag ON p.display_tag_code = ptag.code
    WHERE p.status = 'active'
    ORDER BY p.id ASC
");
$rawProducts = $productStmt->fetchAll();

// Load all product images
$imageStmt = $db->query("SELECT product_id, image_path, sort_order, is_primary FROM product_images ORDER BY product_id, sort_order");
$allImages = $imageStmt->fetchAll();

// Group images by product db_id
$imagesByProduct = [];
foreach ($allImages as $img) {
    $imagesByProduct[$img['product_id']][] = $img;
}

// Build legacy-format product arrays
$products = [];
foreach ($rawProducts as $row) {
    $dbId = $row['db_id'];
    $images = $imagesByProduct[$dbId] ?? [];

    $primaryImage = '';
    $gallery = [];
    foreach ($images as $img) {
        if ($img['is_primary'] || $img['sort_order'] == 0) {
            if ($primaryImage === '' && catalogImagePath((string) $img['image_path']) !== null) {
                $primaryImage = (string) $img['image_path'];
            }
        } elseif (catalogImagePath((string) $img['image_path']) !== null) {
            $gallery[] = $img['image_path'];
        }
    }

    if ($primaryImage === '') {
        continue;
    }

    $products[] = [
        'id' => $row['legacy_id'],
        'name' => $row['name'],
        'price' => (float)$row['price'],
        'type' => $row['type_name'],
        'skinType' => $row['skin_type'],
        'tag' => $row['display_tag_code'] === null ? null : [
            'code' => (string) $row['display_tag_code'],
            'label' => (string) $row['display_tag_label'],
        ],
        'description' => $row['short_description'],
        'productDetail' => $row['product_detail'],
        'benefits' => $row['benefits'],
        'howToUse' => $row['how_to_use'],
        'category' => $row['category_name'],
        'brand' => $row['brand_name'],
        'rating' => (float)$row['rating_cached'],
        'reviews' => (int)$row['review_count_cached'],
        'stock' => (int)$row['stock_quantity'],
        'image' => $primaryImage,
        'gallery' => $gallery,
    ];
}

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
        if (($p['tag']['code'] ?? null) === 'BEST_SELLER') {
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
        if (($p['tag']['code'] ?? null) === 'NEW') {
            $res[] = $p;
        }
    }
    return array_slice($res, 0, $limit);
}

/**
 * Gets all blog posts from database.
 * Returns array compatible with legacy format.
 */
function getBlogPosts() {
    $db = getDB();
    $stmt = $db->query("
        SELECT bp.id, bp.slug, bp.title, bp.author_name, bp.cover_image_path,
               bp.content_html, bp.published_at, bp.status,
               bc.name AS category_name
        FROM blog_posts bp
        JOIN blog_categories bc ON bp.category_id = bc.id
        WHERE bp.status = 'published'
        ORDER BY bp.published_at DESC
    ");
    $posts = $stmt->fetchAll();

    $result = [];
    foreach ($posts as $post) {
        // Get related products
        $relStmt = $db->prepare("SELECT p.legacy_id FROM blog_post_products bpp JOIN products p ON bpp.product_id = p.id WHERE bpp.post_id = ? ORDER BY bpp.sort_order");
        $relStmt->execute([$post['id']]);
        $relatedProducts = $relStmt->fetchAll(PDO::FETCH_COLUMN);

        // Get external links
        $linkStmt = $db->prepare("SELECT label AS text, url FROM blog_post_links WHERE post_id = ? ORDER BY sort_order");
        $linkStmt->execute([$post['id']]);
        $links = $linkStmt->fetchAll();

        $result[] = [
            'id' => $post['slug'],
            'title' => $post['title'],
            'author' => $post['author_name'],
            'date' => $post['published_at'] ? date('M d, Y', strtotime($post['published_at'])) : null,
            'category' => $post['category_name'],
            'image' => $post['cover_image_path'],
            'content' => $post['content_html'],
            'relatedProducts' => $relatedProducts,
            'externalLinks' => $links,
        ];
    }

    return $result;
}

/**
 * Gets a single blog post by slug.
 */
function getBlogPostBySlug(string $slug) {
    $posts = getBlogPosts();
    foreach ($posts as $post) {
        if ($post['id'] === $slug) {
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

/**
 * Saves a newsletter subscriber email to database.
 * Returns true if saved (new or existing), false on error.
 */
function saveSubscriber(string $email): bool {
    $db = getDB();
    $stmt = $db->prepare("
        INSERT INTO newsletter_subscribers (email, status, subscribed_at)
        VALUES (?, 'active', NOW())
        ON DUPLICATE KEY UPDATE status = 'active', subscribed_at = IF(status = 'unsubscribed', NOW(), subscribed_at), unsubscribed_at = NULL
    ");
    return $stmt->execute([$email]);
}

/**
 * Saves a contact message to database.
 * Returns true on success.
 */
function saveContactMessage(string $name, string $email, string $subject, string $message): bool {
    $db = getDB();
    $stmt = $db->prepare("
        INSERT INTO contact_messages (name, email, subject, message, status)
        VALUES (?, ?, ?, ?, 'new')
    ");
    return $stmt->execute([$name, $email, $subject, $message]);
}
