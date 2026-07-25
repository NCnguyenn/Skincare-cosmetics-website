<?php
require_once __DIR__ . '/../config/database.php';

$db = getDB();

// 1. Fetch all products
$stmt = $db->query("
    SELECT p.*, b.name as brand_name, pc.name as category_name, pt.name as type_name 
    FROM products p 
    LEFT JOIN brands b ON p.brand_id = b.id 
    LEFT JOIN product_categories pc ON p.category_id = pc.id 
    LEFT JOIN product_types pt ON p.product_type_id = pt.id
    ORDER BY p.id ASC
");
$products = $stmt->fetchAll();

echo "========================================\n";
echo "1. OVERVIEW\n";
echo "========================================\n";
echo "Total products in database: " . count($products) . "\n";

$activeCount = 0;
$inactiveCount = 0;
foreach ($products as $p) {
    if ($p['status'] === 'active') $activeCount++;
    else $inactiveCount++;
}
echo "Active products: $activeCount\n";
echo "Inactive/Disabled products: $inactiveCount\n\n";

// 2. Fetch images
$imgStmt = $db->query("SELECT * FROM product_images ORDER BY product_id, sort_order");
$images = $imgStmt->fetchAll();
echo "Total product_images DB records: " . count($images) . "\n\n";

$imagesByProduct = [];
foreach ($images as $img) {
    $imagesByProduct[$img['product_id']][] = $img;
}

$missingImages = [];
$missingPrimary = [];
$missingFilesOnDisk = [];
$missingDataFields = [];

$rootDir = dirname(__DIR__);

foreach ($products as $p) {
    $pid = $p['id'];
    $pname = $p['name'];
    $status = $p['status'];
    $pImages = $imagesByProduct[$pid] ?? [];

    // Check images
    if (empty($pImages)) {
        $missingImages[] = [
            'id' => $pid,
            'legacy_id' => $p['legacy_id'],
            'name' => $pname,
            'status' => $status
        ];
    } else {
        $hasPrimary = false;
        foreach ($pImages as $img) {
            if ($img['is_primary']) $hasPrimary = true;
            
            $rawPath = $img['image_path'];
            $parsedUrl = parse_url($rawPath, PHP_URL_PATH) ?? '';
            $path = rawurldecode((string) $parsedUrl);
            $relativePath = ltrim(str_replace('\\', '/', $path), '/');
            $filePath = $rootDir . '/' . str_replace('/', '/', $relativePath);

            if (!file_exists($filePath)) {
                $missingFilesOnDisk[] = [
                    'product_id' => $pid,
                    'product_name' => $pname,
                    'image_id' => $img['id'],
                    'db_path' => $rawPath,
                    'checked_path' => $filePath
                ];
            }
        }
        if (!$hasPrimary) {
            $missingPrimary[] = [
                'id' => $pid,
                'name' => $pname
            ];
        }
    }

    // Check missing fields
    $nullFields = [];
    $fieldsToCheck = [
        'slug', 'price', 'skin_type', 'short_description', 
        'product_detail', 'benefits', 'how_to_use', 'stock_quantity',
        'brand_id', 'category_id', 'product_type_id'
    ];

    foreach ($fieldsToCheck as $field) {
        if (is_null($p[$field]) || trim((string)$p[$field]) === '') {
            $nullFields[] = $field;
        }
    }

    // Also check relations
    if (!$p['brand_name']) $nullFields[] = 'brand_name (Unlinked brand_id: ' . ($p['brand_id'] ?? 'NULL') . ')';
    if (!$p['category_name']) $nullFields[] = 'category_name (Unlinked category_id: ' . ($p['category_id'] ?? 'NULL') . ')';
    if (!$p['type_name']) $nullFields[] = 'type_name (Unlinked product_type_id: ' . ($p['product_type_id'] ?? 'NULL') . ')';

    if (!empty($nullFields)) {
        $missingDataFields[] = [
            'id' => $pid,
            'legacy_id' => $p['legacy_id'],
            'name' => $pname,
            'status' => $status,
            'missing_fields' => $nullFields
        ];
    }
}

echo "========================================\n";
echo "2. PRODUCTS WITHOUT ANY IMAGES IN DB\n";
echo "========================================\n";
if (empty($missingImages)) {
    echo "None! Every product has at least one image record in DB.\n\n";
} else {
    echo "Total missing images: " . count($missingImages) . "\n";
    foreach ($missingImages as $item) {
        echo "- ID {$item['id']} [{$item['legacy_id']}] ({$item['status']}): {$item['name']}\n";
    }
    echo "\n";
}

echo "========================================\n";
echo "3. PRODUCTS WITHOUT PRIMARY IMAGE SET\n";
echo "========================================\n";
if (empty($missingPrimary)) {
    echo "None! Every product with images has a primary image set.\n\n";
} else {
    echo "Total missing primary image: " . count($missingPrimary) . "\n";
    foreach ($missingPrimary as $item) {
        echo "- ID {$item['id']}: {$item['name']}\n";
    }
    echo "\n";
}

echo "========================================\n";
echo "4. DB IMAGE PATHS THAT DO NOT EXIST ON DISK\n";
echo "========================================\n";
if (empty($missingFilesOnDisk)) {
    echo "None! All image paths in product_images exist on disk.\n\n";
} else {
    echo "Total missing image files on disk: " . count($missingFilesOnDisk) . "\n";
    $groupedByProd = [];
    foreach ($missingFilesOnDisk as $item) {
        $groupedByProd[$item['product_id'] . ': ' . $item['product_name']][] = $item['db_path'];
    }
    foreach ($groupedByProd as $pInfo => $paths) {
        echo "- Product #$pInfo (Missing " . count($paths) . " file(s)):\n";
        foreach ($paths as $path) {
            echo "    * DB path: $path\n";
        }
    }
    echo "\n";
}

echo "========================================\n";
echo "5. PRODUCTS WITH MISSING/INCOMPLETE DATA FIELDS\n";
echo "========================================\n";
if (empty($missingDataFields)) {
    echo "None! All products have complete data fields.\n\n";
} else {
    echo "Total products with missing fields: " . count($missingDataFields) . "\n";
    foreach ($missingDataFields as $item) {
        echo "- ID {$item['id']} [{$item['legacy_id']}] ({$item['status']}): {$item['name']}\n";
        echo "   Missing fields: " . implode(', ', $item['missing_fields']) . "\n";
    }
    echo "\n";
}

// 6. Compare DB with products.json if products.json exists
$jsonPath = $rootDir . '/products.json';
if (file_exists($jsonPath)) {
    echo "========================================\n";
    echo "6. COMPARISON WITH products.json\n";
    echo "========================================\n";
    $jsonData = json_decode(file_get_contents($jsonPath), true);
    if (is_array($jsonData)) {
        echo "products.json contains " . count($jsonData) . " products.\n";
        $dbLegacyIds = array_filter(array_column($products, 'legacy_id'));
        $jsonIds = array_column($jsonData, 'id');

        $inJsonNotInDb = array_diff($jsonIds, $dbLegacyIds);
        $inDbNotInJson = array_diff($dbLegacyIds, $jsonIds);

        if (!empty($inJsonNotInDb)) {
            echo "In products.json but NOT in DB: " . implode(', ', $inJsonNotInDb) . "\n";
        }
        if (!empty($inDbNotInJson)) {
            echo "In DB but NOT in products.json: " . implode(', ', $inDbNotInJson) . "\n";
        }
        if (empty($inJsonNotInDb) && empty($inDbNotInJson)) {
            echo "All legacy IDs match between DB and products.json.\n";
        }
    }
}

