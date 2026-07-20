<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function adminCatalogFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function adminCatalogAssert(bool $condition, string $message): void {
    if (!$condition) adminCatalogFail($message);
}

$servicePath = __DIR__ . '/../lib/admin_catalog_service.php';
if (!is_file($servicePath)) adminCatalogFail('lib/admin_catalog_service.php must exist.');
require_once $servicePath;

$db = getDB();
$token = strtoupper(bin2hex(random_bytes(4)));
$db->beginTransaction();
try {
    $db->prepare(
        "INSERT INTO users (email, password_hash, full_name, role, profile_completed, status)
         VALUES (?, ?, 'Catalog Admin', 'admin', 1, 'active')"
    )->execute(["catalog-admin-{$token}@example.test", password_hash('AdminPassword123!', PASSWORD_DEFAULT)]);
    $actorId = (int) $db->lastInsertId();

    $brandId = (int) $db->query('SELECT id FROM brands WHERE is_active = 1 ORDER BY id LIMIT 1')->fetchColumn();
    $categoryId = (int) $db->query('SELECT id FROM product_categories WHERE is_active = 1 ORDER BY id LIMIT 1')->fetchColumn();
    $typeId = (int) $db->query('SELECT id FROM product_types WHERE is_active = 1 ORDER BY id LIMIT 1')->fetchColumn();
    adminCatalogAssert($brandId > 0 && $categoryId > 0 && $typeId > 0, 'Catalog test needs active taxonomy rows.');

    $input = [
        'sku' => "ADMIN-{$token}",
        'legacy_id' => "Admin-Test-{$token}",
        'slug' => strtolower("admin-test-{$token}"),
        'name' => "Admin Test Product {$token}",
        'brand_id' => $brandId,
        'category_id' => $categoryId,
        'product_type_id' => $typeId,
        'skin_type' => 'All Skin Types',
        'price' => '24.50',
        'stock_quantity' => 5,
        'short_description' => 'A controlled Admin catalogue fixture.',
        'product_detail' => 'Created through the canonical Admin service.',
        'benefits' => 'Testing',
        'how_to_use' => 'Use during automated verification.',
        'display_tag_code' => 'NEW',
        'published_at' => null,
        'status' => 'inactive',
    ];

    $created = adminSaveProduct($db, null, $input, $actorId);
    adminCatalogAssert(($created['ok'] ?? false) === true, 'Valid inactive product creation must succeed.');
    $productId = (int) ($created['data']['id'] ?? 0);
    adminCatalogAssert($productId > 0, 'Product creation must return a database ID.');
    adminCatalogAssert(($created['data']['display_tag_code'] ?? null) === 'NEW', 'Admin must persist the selected product tag.');

    $invalidTag = $input;
    $invalidTag['sku'] .= '-TAG';
    $invalidTag['legacy_id'] .= '-tag';
    $invalidTag['slug'] .= '-tag';
    $invalidTag['display_tag_code'] = 'FORGED';
    $invalidTagResult = adminSaveProduct($db, null, $invalidTag, $actorId);
    adminCatalogAssert(
        isset($invalidTagResult['errors']['display_tag_code']),
        'Unknown product tags must return a field-level validation error.'
    );

    $duplicate = $input;
    $duplicate['legacy_id'] .= '-duplicate';
    $duplicate['slug'] .= '-duplicate';
    $duplicateResult = adminSaveProduct($db, null, $duplicate, $actorId);
    adminCatalogAssert(($duplicateResult['ok'] ?? true) === false, 'Duplicate SKU must be rejected.');
    adminCatalogAssert(isset($duplicateResult['errors']['sku']), 'Duplicate SKU must return a field error.');

    $activationWithoutMedia = adminSetProductStatus($db, $input['legacy_id'], 'active', $actorId);
    adminCatalogAssert(($activationWithoutMedia['ok'] ?? true) === false, 'Product without a primary image must not activate.');
    adminCatalogAssert(($activationWithoutMedia['code'] ?? '') === 'media_required', 'Missing primary image must use media_required code.');

    $db->prepare(
        "INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary)
         VALUES (?, 'images/product-placeholder.svg', 'Admin test product', 0, 1)"
    )->execute([$productId]);
    $activated = adminSetProductStatus($db, $input['legacy_id'], 'active', $actorId);
    adminCatalogAssert(($activated['ok'] ?? false) === true, 'Product with valid primary media must activate.');

    require_once __DIR__ . '/../db.php';
    $userProduct = getProductById($input['legacy_id']);
    adminCatalogAssert(is_array($userProduct), 'Activated Admin product must be visible through the User catalog layer.');
    adminCatalogAssert($userProduct['name'] === $input['name'], 'User catalog must receive canonical Admin product metadata.');

    $changedLegacy = $input;
    $changedLegacy['legacy_id'] = $input['legacy_id'] . '-changed';
    $immutable = adminSaveProduct($db, $productId, $changedLegacy, $actorId);
    adminCatalogAssert(($immutable['ok'] ?? true) === false && isset($immutable['errors']['legacy_id']), 'Existing legacy ID must be immutable.');

    $updatedInput = $input;
    $updatedInput['name'] = $input['name'] . ' Updated';
    $updatedInput['price'] = '29.75';
    $updatedInput['stock_quantity'] = 8;
    $updatedInput['display_tag_code'] = 'SALE';
    $updatedInput['status'] = 'active';
    $updated = adminSaveProduct($db, $productId, $updatedInput, $actorId);
    adminCatalogAssert(($updated['ok'] ?? false) === true, 'Valid product update must succeed.');
    adminCatalogAssert(($updated['data']['display_tag_code'] ?? null) === 'SALE', 'Admin must replace the product tag.');

    $movement = $db->prepare(
        "SELECT quantity_delta, movement_type FROM inventory_movements
         WHERE product_id = ? ORDER BY id DESC LIMIT 1"
    );
    $movement->execute([$productId]);
    $movementRow = $movement->fetch();
    adminCatalogAssert((int) $movementRow['quantity_delta'] === 3, 'Stock update must create the exact inventory delta.');
    adminCatalogAssert($movementRow['movement_type'] === 'admin_adjustment', 'Stock update must use admin_adjustment movement type.');

    $list = adminListProducts($db, ['search' => $token, 'status' => 'active'], 1, 20);
    adminCatalogAssert(($list['ok'] ?? false) === true, 'Product list query must succeed.');
    adminCatalogAssert(in_array($input['legacy_id'], array_column($list['items'], 'legacy_id'), true), 'Product list must find the created product.');
    $listedIndex = array_search($input['legacy_id'], array_column($list['items'], 'legacy_id'), true);
    adminCatalogAssert(($list['items'][$listedIndex]['display_tag_code'] ?? null) === 'SALE', 'Admin list must expose tag code.');
    adminCatalogAssert(($list['items'][$listedIndex]['display_tag_label'] ?? null) === 'SALE', 'Admin list must expose tag label.');

    $updatedInput['display_tag_code'] = '';
    $cleared = adminSaveProduct($db, $productId, $updatedInput, $actorId);
    adminCatalogAssert(($cleared['ok'] ?? false) === true, 'Admin must allow clearing a product tag.');
    adminCatalogAssert(
        array_key_exists('display_tag_code', $cleared['data']) && $cleared['data']['display_tag_code'] === null,
        'Cleared product tag must persist NULL.'
    );

    $allProducts = adminListProducts($db, [], 1, 100);
    foreach ($allProducts['items'] as $listedProduct) {
        adminCatalogAssert(
            $listedProduct['image_path'] === null || adminCatalogImagePath($listedProduct['image_path']) !== null,
            'Admin product list must not expose a broken local image path.'
        );
        if ($listedProduct['has_primary_image']) {
            adminCatalogAssert(adminProductHasValidPrimaryImage($db, (int) $listedProduct['id']), 'Primary-media badge must reflect a real file.');
        }
    }

    $deactivated = adminSetProductStatus($db, $input['legacy_id'], 'inactive', $actorId);
    adminCatalogAssert(($deactivated['ok'] ?? false) === true, 'Referenced products must be soft-deactivated rather than hard deleted.');
    $status = $db->prepare('SELECT status FROM products WHERE id = ?');
    $status->execute([$productId]);
    adminCatalogAssert($status->fetchColumn() === 'inactive', 'Deactivation must persist inactive status.');

    $audit = $db->prepare("SELECT COUNT(*) FROM admin_audit_logs WHERE actor_user_id = ? AND entity_type = 'product'");
    $audit->execute([$actorId]);
    adminCatalogAssert((int) $audit->fetchColumn() >= 3, 'Product create/update/status actions must be audited.');

    echo "PASS Admin catalog CRUD, media and User visibility contract\n";
} finally {
    $db->rollBack();
}
