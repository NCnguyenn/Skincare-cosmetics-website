<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/admin_status.php';

function adminOrderFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function adminOrderAssert(bool $condition, string $message): void {
    if (!$condition) adminOrderFail($message);
}

$servicePath = __DIR__ . '/../lib/admin_order_service.php';
if (!is_file($servicePath)) adminOrderFail('lib/admin_order_service.php must exist.');
require_once $servicePath;

$db = getDB();
$token = strtoupper(bin2hex(random_bytes(4)));
$db->beginTransaction();
try {
    $hash = password_hash('AdminPassword123!', PASSWORD_DEFAULT);
    $db->prepare("INSERT INTO users (email, password_hash, full_name, role, profile_completed, status) VALUES (?, ?, ?, 'admin', 1, 'active')")
        ->execute(["orders-admin-{$token}@example.test", $hash, 'Orders Admin']);
    $adminId = (int) $db->lastInsertId();
    $db->prepare("INSERT INTO users (email, password_hash, full_name, role, profile_completed, status) VALUES (?, ?, ?, 'customer', 1, 'active')")
        ->execute(["orders-customer-{$token}@example.test", $hash, 'Order Customer']);
    $customerId = (int) $db->lastInsertId();
    $shippingId = (int) $db->query('SELECT id FROM shipping_methods ORDER BY id LIMIT 1')->fetchColumn();
    $productId = (int) $db->query('SELECT id FROM products ORDER BY id LIMIT 1')->fetchColumn();
    adminOrderAssert($shippingId > 0 && $productId > 0, 'Order test needs seeded shipping and product rows.');

    $orderNumber = "LUM-ADMIN-{$token}";
    $db->prepare(
        "INSERT INTO orders (order_number, user_id, status, shipping_method_id, currency, subtotal_amount, discount_amount, shipping_amount, tax_rate, tax_amount, total_amount, placed_at)
         VALUES (?, ?, 'pending', ?, 'USD', 20.00, 0.00, 5.00, 0.0800, 2.00, 27.00, NOW())"
    )->execute([$orderNumber, $customerId, $shippingId]);
    $orderId = (int) $db->lastInsertId();
    $db->prepare(
        "INSERT INTO order_items (order_id, product_id, product_sku, product_name, image_path, unit_price, quantity, line_total)
         VALUES (?, ?, 'TEST-SKU', 'Snapshot Serum', 'images/product-placeholder.svg', 20.00, 1, 20.00)"
    )->execute([$orderId, $productId]);
    $db->prepare(
        "INSERT INTO order_shipping_addresses (order_id, recipient_name, phone, country_code, province_name, district_name, ward_name, address_line)
         VALUES (?, 'Snapshot Customer', '0900000000', 'VN', 'HCM', 'District 1', 'Ben Nghe', '1 Test Street')"
    )->execute([$orderId]);
    $db->prepare("INSERT INTO payments (order_id, method, status, amount) VALUES (?, 'cod', 'pending', 27.00)")->execute([$orderId]);
    $db->prepare("INSERT INTO order_status_histories (order_id, status, note) VALUES (?, 'pending', 'Created')")->execute([$orderId]);

    $list = adminListOrders($db, ['search' => $orderNumber, 'status' => 'pending'], 1, 20);
    adminOrderAssert(($list['ok'] ?? false) === true, 'Admin order list must succeed.');
    adminOrderAssert(count($list['items']) === 1 && $list['items'][0]['order_number'] === $orderNumber, 'Admin order list must filter by order number.');
    adminOrderAssert($list['items'][0]['customer_name'] === 'Order Customer', 'Admin order list must expose customer name.');

    $detail = adminFindOrder($db, $orderNumber);
    adminOrderAssert(($detail['ok'] ?? false) === true, 'Admin order detail must succeed.');
    adminOrderAssert($detail['order']['shipping_address']['address_line'] === '1 Test Street', 'Order detail must expose immutable shipping snapshot.');
    adminOrderAssert($detail['order']['items'][0]['product_name'] === 'Snapshot Serum', 'Order detail must expose item snapshot.');
    adminOrderAssert($detail['order']['totals']['total'] === '27.00', 'Order detail must expose persisted totals, not recalculate them.');

    $processing = adminTransitionOrder($db, $orderNumber, 'processing', 'Packed by Admin', $adminId);
    adminOrderAssert(($processing['ok'] ?? false) === true, 'pending -> processing must be allowed.');
    $invalid = adminTransitionOrder($db, $orderNumber, 'delivered', null, $adminId);
    adminOrderAssert(($invalid['ok'] ?? true) === false && ($invalid['code'] ?? '') === 'invalid_transition', 'pending/processing -> delivered must be rejected.');
    $shipped = adminTransitionOrder($db, $orderNumber, 'shipped', null, $adminId);
    adminOrderAssert(($shipped['ok'] ?? false) === true, 'processing -> shipped must be allowed.');
    $delivered = adminTransitionOrder($db, $orderNumber, 'delivered', 'Delivered to customer', $adminId);
    adminOrderAssert(($delivered['ok'] ?? false) === true, 'shipped -> delivered must be allowed.');
    $terminal = adminTransitionOrder($db, $orderNumber, 'cancelled', null, $adminId);
    adminOrderAssert(($terminal['ok'] ?? true) === false, 'Delivered order must be terminal.');

    $after = adminFindOrder($db, $orderNumber);
    adminOrderAssert($after['order']['items'][0]['product_name'] === 'Snapshot Serum', 'Status transitions must not mutate item snapshots.');
    adminOrderAssert($after['order']['shipping_address']['address_line'] === '1 Test Street', 'Status transitions must not mutate address snapshots.');
    adminOrderAssert(count($after['order']['histories']) === 4, 'Every accepted status transition must append history.');
    $audit = $db->prepare("SELECT COUNT(*) FROM admin_audit_logs WHERE actor_user_id = ? AND entity_type = 'order' AND entity_id = ?");
    $audit->execute([$adminId, (string) $orderId]);
    adminOrderAssert((int) $audit->fetchColumn() === 3, 'Accepted transitions must be audited exactly once.');

    echo "PASS Admin order listing, snapshots and status workflow contract\n";
} finally {
    $db->rollBack();
}
