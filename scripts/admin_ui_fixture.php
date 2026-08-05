<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/admin_auth.php';
require_once __DIR__ . '/../lib/admin_catalog_service.php';

$action = $argv[1] ?? '';
$token = strtoupper(trim((string) getenv('ADMIN_UI_TOKEN')));
$password = (string) (getenv('ADMIN_UI_PASSWORD') ?: 'AdminUiPassword123!');
if (!preg_match('/^[A-F0-9]{8,32}$/', $token)) { fwrite(STDERR, "ADMIN_UI_TOKEN must be 8-32 hexadecimal characters.\n"); exit(1); }
$adminEmail = 'admin-ui-' . strtolower($token) . '@example.test';
$customerEmail = 'admin-ui-customer-' . strtolower($token) . '@example.test';
$orderNumber = 'ADMIN-UI-' . $token;
$legacyId = 'Admin-UI-' . $token;
$promotionCode = 'AUI' . $token;
$db = getDB();

function cleanupAdminUiFixture(PDO $db, string $adminEmail, string $customerEmail, string $orderNumber, string $legacyId, string $promotionCode): void {
    $adminFind = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1'); $adminFind->execute([$adminEmail]); $adminId = $adminFind->fetchColumn();
    $customerFind = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1'); $customerFind->execute([$customerEmail]); $customerId = $customerFind->fetchColumn();
    $orderFind = $db->prepare('SELECT id FROM orders WHERE order_number = ? LIMIT 1'); $orderFind->execute([$orderNumber]); $orderId = $orderFind->fetchColumn();
    $productFind = $db->prepare('SELECT id FROM products WHERE legacy_id = ? LIMIT 1'); $productFind->execute([$legacyId]); $productId = $productFind->fetchColumn();
    $storedImages = [];
    if ($productId !== false) { $images = $db->prepare('SELECT image_path FROM product_images WHERE product_id = ?'); $images->execute([(int) $productId]); $storedImages = $images->fetchAll(PDO::FETCH_COLUMN); }
    $db->beginTransaction();
    try {
        if ($adminId !== false) $db->prepare('DELETE FROM admin_audit_logs WHERE actor_user_id = ?')->execute([(int) $adminId]);
        if ($orderId !== false) {
            $db->prepare('DELETE FROM order_status_histories WHERE order_id = ?')->execute([(int) $orderId]);
            $db->prepare('DELETE FROM payments WHERE order_id = ?')->execute([(int) $orderId]);
            $db->prepare('DELETE FROM order_shipping_addresses WHERE order_id = ?')->execute([(int) $orderId]);
            $db->prepare('DELETE FROM order_items WHERE order_id = ?')->execute([(int) $orderId]);
            $db->prepare('DELETE FROM orders WHERE id = ?')->execute([(int) $orderId]);
        }
        if ($productId !== false) {
            $db->prepare('DELETE FROM inventory_movements WHERE product_id = ?')->execute([(int) $productId]);
            $db->prepare('DELETE FROM blog_post_products WHERE product_id = ?')->execute([(int) $productId]);
            $db->prepare('DELETE FROM product_images WHERE product_id = ?')->execute([(int) $productId]);
            $db->prepare('DELETE FROM product_sales WHERE product_id = ?')->execute([(int) $productId]);
            $db->prepare('DELETE FROM products WHERE id = ?')->execute([(int) $productId]);
        }
        $db->prepare('DELETE FROM promotions WHERE code = ?')->execute([$promotionCode]);
        if ($customerId !== false) { $db->prepare('DELETE FROM addresses WHERE user_id = ?')->execute([(int) $customerId]); $db->prepare('DELETE FROM users WHERE id = ?')->execute([(int) $customerId]); }
        if ($adminId !== false) $db->prepare('DELETE FROM users WHERE id = ?')->execute([(int) $adminId]);
        $db->commit();
    } catch (Throwable $exception) { if ($db->inTransaction()) $db->rollBack(); throw $exception; }
    $root = realpath(dirname(__DIR__)) ?: dirname(__DIR__); $allowedPrefix = str_replace('\\', '/', $root . '/images/products/admin/') ;
    foreach ($storedImages as $relative) {
        $candidate = str_replace('\\', '/', $root . '/' . ltrim((string) $relative, '/'));
        if (!str_starts_with($candidate, $allowedPrefix)) {
            continue;
        }

        $deadline = microtime(true) + 3.0;
        while (is_file($candidate) && microtime(true) < $deadline) {
            if (@unlink($candidate)) {
                break;
            }
            usleep(100000);
        }
    }
    $directory = $root . '/images/products/admin/' . preg_replace('/[^A-Za-z0-9_-]/', '-', $legacyId); if (is_dir($directory) && count(scandir($directory) ?: []) === 2) rmdir($directory);
}

if ($action === 'cleanup') { cleanupAdminUiFixture($db, $adminEmail, $customerEmail, $orderNumber, $legacyId, $promotionCode); echo json_encode(['ok'=>true,'action'=>'cleanup'], JSON_THROW_ON_ERROR) . PHP_EOL; exit; }
if ($action !== 'create') { fwrite(STDERR, "Usage: admin_ui_fixture.php create|cleanup\n"); exit(1); }
cleanupAdminUiFixture($db, $adminEmail, $customerEmail, $orderNumber, $legacyId, $promotionCode);
$admin = createAdminAccount($db, $adminEmail, $password, 'Admin UI Test'); if (!($admin['ok'] ?? false)) throw new RuntimeException((string) ($admin['error'] ?? 'Admin fixture failed.')); $adminId = (int) $admin['user_id'];
$hash = password_hash($password, PASSWORD_DEFAULT); $db->prepare("INSERT INTO users (email,password_hash,full_name,phone,role,profile_completed,status) VALUES (?,?,?,'0900000099','customer',1,'active')")->execute([$customerEmail,$hash,'Admin UI Customer']); $customerId=(int)$db->lastInsertId();
$brandId=(int)$db->query('SELECT id FROM brands WHERE is_active=1 ORDER BY id LIMIT 1')->fetchColumn();$categoryId=(int)$db->query('SELECT id FROM product_categories WHERE is_active=1 ORDER BY id LIMIT 1')->fetchColumn();$typeId=(int)$db->query('SELECT id FROM product_types WHERE is_active=1 ORDER BY id LIMIT 1')->fetchColumn();
$product=adminSaveProduct($db,null,['sku'=>'AUI-'.$token,'legacy_id'=>$legacyId,'slug'=>strtolower($legacyId),'name'=>'Admin UI Test Essence','brand_id'=>$brandId,'category_id'=>$categoryId,'product_type_id'=>$typeId,'skin_type'=>'All Skin Types','price'=>'31.50','stock_quantity'=>4,'short_description'=>'Temporary integrated Admin test product.','product_detail'=>'Created and cleaned by the Admin UI release harness.','benefits'=>'Release verification','how_to_use'=>'For automated testing only.','status'=>'inactive'], $adminId); if(!($product['ok']??false))throw new RuntimeException('Product fixture failed: '.json_encode($product));$fixtureProductId=(int)$product['data']['id'];
$shippingId=(int)$db->query("SELECT id FROM shipping_methods WHERE code='standard' LIMIT 1")->fetchColumn();$seedProductId=(int)$db->query("SELECT id FROM products WHERE status='active' ORDER BY id LIMIT 1")->fetchColumn();
$db->prepare("INSERT INTO orders (order_number,user_id,status,shipping_method_id,currency,subtotal_amount,shipping_amount,tax_amount,total_amount,placed_at) VALUES (?,?,'pending',?,'USD',20.00,5.00,2.00,27.00,NOW())")->execute([$orderNumber,$customerId,$shippingId]);$orderId=(int)$db->lastInsertId();
$db->prepare("INSERT INTO order_items (order_id,product_id,product_sku,product_name,image_path,unit_price,quantity,line_total) SELECT ?,id,sku,name,'images/product-placeholder.svg',20.00,1,20.00 FROM products WHERE id=?")->execute([$orderId,$seedProductId]);
$db->prepare("INSERT INTO order_shipping_addresses (order_id,recipient_name,phone,country_code,province_name,district_name,ward_name,address_line) VALUES (?,'Admin UI Customer','0900000099','VN','HCM','District 1','Ben Nghe','99 Release Gate Street')")->execute([$orderId]);$db->prepare("INSERT INTO payments (order_id,method,status,amount) VALUES (?,'cod','pending',27.00)")->execute([$orderId]);$db->prepare("INSERT INTO order_status_histories (order_id,status,note) VALUES (?,'pending','Release fixture')")->execute([$orderId]);
echo json_encode(['ok'=>true,'admin_email'=>$adminEmail,'customer_email'=>$customerEmail,'password'=>$password,'customer_id'=>$customerId,'order_number'=>$orderNumber,'product_id'=>$fixtureProductId,'legacy_id'=>$legacyId,'promotion_code'=>$promotionCode],JSON_THROW_ON_ERROR).PHP_EOL;
