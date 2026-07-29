<?php
declare(strict_types=1);

$testSessionPath = dirname(__DIR__) . '/sessions/php-tests';
if (!is_dir($testSessionPath)) {
    mkdir($testSessionPath, 0777, true);
}
ini_set('session.save_path', $testSessionPath);
session_id('lmnorderquery' . bin2hex(random_bytes(8)));

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/auth_service.php';
require_once __DIR__ . '/../lib/address_service.php';
require_once __DIR__ . '/../lib/checkout_service.php';

final class OrderQueryTestFailure extends RuntimeException {}

function orderQueryTrue(bool $value, string $message): void {
    if (!$value) {
        throw new OrderQueryTestFailure($message);
    }
}

function orderQuerySame(mixed $expected, mixed $actual, string $message): void {
    if ($expected !== $actual) {
        throw new OrderQueryTestFailure(
            $message . ' Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true) . '.'
        );
    }
}

function orderQueryScalar(PDO $db, string $sql, array $parameters = []): mixed {
    $statement = $db->prepare($sql);
    $statement->execute($parameters);
    return $statement->fetchColumn();
}

function orderQueryAddress(string $label): array {
    return [
        'recipient_name' => $label . ' Recipient',
        'phone' => '0912345678',
        'province_code' => '79',
        'district_code' => '760',
        'ward_code' => '26740',
        'address_line' => $label . ' Street',
        'postal_code' => '700000',
    ];
}

function orderQueryCleanup(PDO $db, array $userIds, array $product, array $shipping, array $promotion): void {
    if ($db->inTransaction()) {
        $db->rollBack();
    }

    $placeholders = implode(', ', array_fill(0, count($userIds), '?'));
    $db->beginTransaction();
    try {
        $db->prepare('UPDATE users SET default_address_id = NULL WHERE id IN (' . $placeholders . ')')
            ->execute($userIds);
        foreach ([
            'DELETE im FROM inventory_movements im INNER JOIN order_items oi ON oi.id = im.order_item_id INNER JOIN orders o ON o.id = oi.order_id WHERE o.user_id IN (' . $placeholders . ')',
            'DELETE osh FROM order_status_histories osh INNER JOIN orders o ON o.id = osh.order_id WHERE o.user_id IN (' . $placeholders . ')',
            'DELETE p FROM payments p INNER JOIN orders o ON o.id = p.order_id WHERE o.user_id IN (' . $placeholders . ')',
            'DELETE oi FROM order_items oi INNER JOIN orders o ON o.id = oi.order_id WHERE o.user_id IN (' . $placeholders . ')',
            'DELETE osa FROM order_shipping_addresses osa INNER JOIN orders o ON o.id = osa.order_id WHERE o.user_id IN (' . $placeholders . ')',
            'DELETE FROM orders WHERE user_id IN (' . $placeholders . ')',
            'DELETE FROM addresses WHERE user_id IN (' . $placeholders . ')',
            'DELETE FROM password_resets WHERE user_id IN (' . $placeholders . ')',
            'DELETE FROM users WHERE id IN (' . $placeholders . ')',
        ] as $sql) {
            $db->prepare($sql)->execute($userIds);
        }

        $db->prepare('UPDATE products SET sku = ?, name = ?, price = ?, stock_quantity = ?, status = ?, updated_at = ? WHERE id = ?')
            ->execute([$product['sku'], $product['name'], $product['price'], $product['stock_quantity'], $product['status'], $product['updated_at'], $product['id']]);
        $db->prepare('UPDATE shipping_methods SET name = ?, fee = ?, estimated_days_min = ?, estimated_days_max = ?, is_active = ?, updated_at = ? WHERE id = ?')
            ->execute([$shipping['name'], $shipping['fee'], $shipping['estimated_days_min'], $shipping['estimated_days_max'], $shipping['is_active'], $shipping['updated_at'], $shipping['id']]);
        $db->prepare('UPDATE promotions SET discount_type = ?, discount_value = ?, minimum_order_amount = ?, starts_at = ?, ends_at = ?, usage_limit = ?, is_active = ?, updated_at = ? WHERE id = ?')
            ->execute([$promotion['discount_type'], $promotion['discount_value'], $promotion['minimum_order_amount'], $promotion['starts_at'], $promotion['ends_at'], $promotion['usage_limit'], $promotion['is_active'], $promotion['updated_at'], $promotion['id']]);
        $db->commit();
    } catch (Throwable $exception) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $exception;
    }
}

$service = __DIR__ . '/../lib/order_service.php';
if (!file_exists($service)) {
    fwrite(STDERR, "FAIL: Expected order service.\n");
    exit(1);
}
require_once $service;

final class ThrowingOrderQueryPDO extends PDO {
    public function __construct() {}

    public function prepare(string $query, array $options = []): PDOStatement|false {
        throw new PDOException('SENSITIVE order query database detail');
    }
}

$throwingDb = new ThrowingOrderQueryPDO();
$queryFailure = ['ok' => false, 'code' => 'order_query_failed', 'error' => 'Unable to load orders.'];
$listFailure = listUserOrders($throwingDb, 123);
$detailFailure = findUserOrder($throwingDb, 123, 'LMN-SENSITIVE');
orderQuerySame($queryFailure, $listFailure, 'List database failures must use the generic structured response.');
orderQuerySame($queryFailure, $detailFailure, 'Detail database failures must use the generic structured response.');
orderQueryTrue(!str_contains(json_encode([$listFailure, $detailFailure], JSON_THROW_ON_ERROR), 'SENSITIVE'), 'Database failure responses must not leak exception detail.');

$db = getDB();
$fixture = __DIR__ . '/fixtures/vn-locations.json';
$userIds = [];
$product = null;
$shipping = null;
$promotion = null;
$setupCommitted = false;
$failure = null;

try {
    $product = $db->query('SELECT id, legacy_id, sku, name, price, stock_quantity, status, updated_at FROM products ORDER BY id ASC LIMIT 1')->fetch();
    $shipping = $db->query("SELECT id, code, name, fee, estimated_days_min, estimated_days_max, is_active, updated_at FROM shipping_methods WHERE code = 'standard' LIMIT 1")->fetch();
    $promotion = $db->query("SELECT id, code, discount_type, discount_value, minimum_order_amount, starts_at, ends_at, usage_limit, is_active, updated_at FROM promotions WHERE code = 'GLOW10' LIMIT 1")->fetch();
    orderQueryTrue((bool) $product, 'A seeded product is required.');
    orderQueryTrue((bool) $shipping, 'The standard shipping method is required.');
    orderQueryTrue((bool) $promotion, 'The GLOW10 promotion is required.');
    $product['id'] = (int) $product['id'];
    $shipping['id'] = (int) $shipping['id'];
    $promotion['id'] = (int) $promotion['id'];

    $db->beginTransaction();
    $db->prepare("UPDATE products SET sku = 'QUERY-SNAPSHOT-SKU', name = 'Query Snapshot Product', price = '20.00', stock_quantity = 20, status = 'active' WHERE id = ?")
        ->execute([$product['id']]);
    $db->prepare("UPDATE shipping_methods SET name = 'Standard Shipping', fee = '5.00', estimated_days_min = 3, estimated_days_max = 5, is_active = 1 WHERE id = ?")
        ->execute([$shipping['id']]);
    $db->prepare("UPDATE promotions SET discount_type = 'percent', discount_value = '10.00', minimum_order_amount = NULL, starts_at = NULL, ends_at = NULL, usage_limit = NULL, is_active = 1 WHERE id = ?")
        ->execute([$promotion['id']]);

    foreach (['a', 'b'] as $label) {
        $registration = registerUser($db, 'phase3-query-' . $label . '-' . bin2hex(random_bytes(8)) . '@example.test', 'Correct horse battery staple', 'Correct horse battery staple', true);
        orderQueryTrue($registration['ok'], 'Fixture user registration must succeed.');
        $userId = (int) $registration['user_id'];
        $userIds[] = $userId;
        orderQueryTrue(completeUserProfile($db, $userId, 'Query User ' . strtoupper($label), '1995-03-20', 'other', '0912345678')['ok'], 'Fixture profile must complete.');
    }
    [$userA, $userB] = $userIds;
    $addressAResult = createUserAddress($db, $userA, orderQueryAddress('Snapshot Home'), $fixture);
    $addressBResult = createUserAddress($db, $userB, orderQueryAddress('Other Home'), $fixture);
    orderQueryTrue($addressAResult['ok'] && $addressBResult['ok'], 'Fixture addresses must be created.');
    $addressA = (int) $addressAResult['address_id'];
    $addressB = (int) $addressBResult['address_id'];
    $db->commit();
    $setupCommitted = true;

    $legacyId = (string) $product['legacy_id'];
    $place = static function (int $userId, int $addressId, string $token, ?string $promotionCode, string $paymentMethod = 'cod') use ($db, $legacyId): array {
        return placeOrder($db, $userId, [
            'items' => [['id' => $legacyId, 'quantity' => 1]],
            'shipping_code' => 'standard',
            'promotion_code' => $promotionCode,
            'payment_method' => $paymentMethod,
            'address_id' => $addressId,
            'checkout_token' => $token,
        ], $token);
    };

    $orderA1 = $place($userA, $addressA, 'query-a1', 'GLOW10');
    $orderA2 = $place($userA, $addressA, 'query-a2', null, 'bank_transfer');
    $orderA3 = $place($userA, $addressA, 'query-a3', null);
    $orderB = $place($userB, $addressB, 'query-b1', null);
    foreach ([$orderA1, $orderA2, $orderA3, $orderB] as $placed) {
        orderQueryTrue($placed['ok'], 'All query fixtures must be real committed orders.');
    }

    $aOrderIds = [(int) $orderA1['order_id'], (int) $orderA2['order_id'], (int) $orderA3['order_id']];
    $db->prepare('UPDATE orders SET placed_at = ? WHERE id IN (?, ?, ?)')
        ->execute(['2026-07-11 10:00:00', ...$aOrderIds]);
    $db->prepare('UPDATE order_status_histories SET created_at = ? WHERE order_id = ?')
        ->execute(['2026-07-11 10:01:00', $orderA1['order_id']]);
    $db->prepare("INSERT INTO order_status_histories (order_id, status, note, changed_by_user_id, created_at) VALUES (?, 'processing', 'Packed.', ?, ?)")
        ->execute([$orderA1['order_id'], $userA, '2026-07-11 10:02:00']);
    $db->prepare('UPDATE payments SET created_at = ?, updated_at = ? WHERE order_id = ?')
        ->execute(['2026-07-11 10:00:00', '2026-07-11 10:00:00', $orderA1['order_id']]);
    $db->prepare("INSERT INTO payments (order_id, method, status, amount, reference_code, created_at) VALUES (?, 'bank_transfer', 'paid', '24.44', 'LATEST-PAYMENT', ?)")
        ->execute([$orderA1['order_id'], '2026-07-11 10:03:00']);

    $snapshotName = 'Snapshot Home Recipient';
    $db->prepare("UPDATE addresses SET recipient_name = 'Changed Source Recipient', address_line = 'Changed Source Street' WHERE id = ?")
        ->execute([$addressA]);
    $db->prepare("UPDATE products SET sku = 'CHANGED-SKU', name = 'Changed Source Product', price = '99.99' WHERE id = ?")
        ->execute([$product['id']]);

    $list = listUserOrders($db, $userA, 1, 10);
    orderQueryTrue($list['ok'], 'Order list must load.');
    orderQuerySame(1, $list['pagination']['page'], 'Page must normalize to one.');
    orderQuerySame(3, $list['pagination']['total_items'], 'Count must be owner scoped.');
    orderQuerySame(1, $list['pagination']['total_pages'], 'Page total must be correct.');
    orderQueryTrue(in_array($orderA1['order_number'], array_column($list['orders'], 'order_number'), true), 'Owner order must be listed.');
    orderQueryTrue(!in_array($orderB['order_number'], array_column($list['orders'], 'order_number'), true), 'Other user order must not leak.');
    orderQuerySame([$orderA3['order_number'], $orderA2['order_number'], $orderA1['order_number']], array_column($list['orders'], 'order_number'), 'List must sort by placed_at DESC then id DESC.');
    orderQuerySame('standard', $list['orders'][0]['shipping_method']['code'], 'List must include shipping method code.');
    orderQuerySame('pending', $list['orders'][0]['payment']['status'], 'List must include newest payment status.');
    orderQuerySame(1, $list['orders'][0]['item_count'], 'List must include item count.');

    $minimum = listUserOrders($db, $userA, -9, 0);
    orderQuerySame(1, $minimum['pagination']['page'], 'Invalid page must clamp to one.');
    orderQuerySame(1, $minimum['pagination']['per_page'], 'Page size must clamp to one.');
    orderQuerySame(3, $minimum['pagination']['total_pages'], 'Minimum page size must calculate totals.');
    orderQuerySame(1, count($minimum['orders']), 'Minimum page size must limit rows.');
    $maximum = listUserOrders($db, $userA, 2, 99);
    orderQuerySame(50, $maximum['pagination']['per_page'], 'Page size must clamp to fifty.');
    orderQuerySame(2, $maximum['pagination']['page'], 'Valid page must be preserved.');
    orderQuerySame(1, $maximum['pagination']['total_pages'], 'Maximum page size must calculate totals.');
    orderQuerySame([], $maximum['orders'], 'Out-of-range pages must return no orders.');
    $secondPage = listUserOrders($db, $userA, 2, 2);
    orderQuerySame([$orderA1['order_number']], array_column($secondPage['orders'], 'order_number'), 'Offset must use normalized pagination.');

    $detail = findUserOrder($db, $userA, (string) $orderA1['order_number']);
    orderQueryTrue($detail['ok'], 'Owner detail must load.');
    orderQuerySame($snapshotName, $detail['order']['shipping_address']['recipient_name'], 'Detail must use address snapshot.');
    orderQuerySame('Snapshot Home Street', $detail['order']['shipping_address']['address_line'], 'Address lines must remain snapshotted.');
    orderQuerySame('QUERY-SNAPSHOT-SKU', $detail['order']['items'][0]['product_sku'], 'Item SKU must remain snapshotted.');
    orderQuerySame('Query Snapshot Product', $detail['order']['items'][0]['product_name'], 'Item name must remain snapshotted.');
    orderQuerySame('20.00', $detail['order']['items'][0]['unit_price'], 'Item price must remain snapshotted.');
    orderQuerySame('standard', $detail['order']['shipping_method']['code'], 'Detail must hydrate shipping method.');
    orderQuerySame('LATEST-PAYMENT', $detail['order']['payment']['reference_code'], 'Detail must hydrate only the newest payment.');
    orderQuerySame(['pending', 'processing'], array_column($detail['order']['histories'], 'status'), 'Histories must be chronological.');
    orderQuerySame('GLOW10', $detail['order']['promotion']['code'], 'Detail must include promotion data.');
    orderQuerySame('20.00', $detail['order']['totals']['subtotal'], 'Detail must include subtotal.');
    orderQuerySame('2.00', $detail['order']['totals']['discount'], 'Detail must include discount.');
    orderQuerySame('24.44', $detail['order']['totals']['total'], 'Detail must include total.');
    orderQuerySame('not_found', findUserOrder($db, $userA, (string) $orderB['order_number'])['code'], 'Cross-user detail must look missing.');
    orderQuerySame('not_found', findUserOrder($db, $userA, 'LMN-20000101-00000000')['code'], 'Unknown detail must look missing.');
} catch (Throwable $exception) {
    $failure = $exception;
} finally {
    try {
        if ($setupCommitted && $userIds !== [] && $product !== null && $shipping !== null && $promotion !== null) {
            orderQueryCleanup($db, $userIds, $product, $shipping, $promotion);
        } elseif (isset($db) && $db->inTransaction()) {
            $db->rollBack();
        }
    } catch (Throwable $cleanupException) {
        $failure = $failure === null
            ? $cleanupException
            : new RuntimeException($failure->getMessage() . ' Cleanup also failed: ' . $cleanupException->getMessage(), 0, $failure);
    }
}

if ($failure !== null) {
    fwrite(STDERR, 'FAIL: ' . $failure->getMessage() . "\n");
    exit(1);
}

echo "PASS: owner-scoped order list, detail hydration, snapshots, sorting, and pagination\n";
