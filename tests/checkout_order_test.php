<?php
declare(strict_types=1);

ini_set('session.save_path', dirname(__DIR__) . '/.tmp/sessions');
session_id('lmnordertest' . bin2hex(random_bytes(8)));

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/auth_service.php';
require_once __DIR__ . '/../lib/address_service.php';

final class CheckoutOrderTestFailure extends RuntimeException {}

function orderTrue(bool $value, string $message): void {
    if (!$value) {
        throw new CheckoutOrderTestFailure($message);
    }
}

function orderSame(mixed $expected, mixed $actual, string $message): void {
    if ($expected !== $actual) {
        throw new CheckoutOrderTestFailure(
            $message . ' Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true) . '.'
        );
    }
}

function scalar(PDO $db, string $sql, array $parameters = []): mixed {
    $statement = $db->prepare($sql);
    $statement->execute($parameters);
    return $statement->fetchColumn();
}

function newOrderTestConnection(): PDO {
    $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
    $port = $_ENV['DB_PORT'] ?? '3306';
    $name = $_ENV['DB_NAME'] ?? 'lumenora';
    $user = $_ENV['DB_USER'] ?? 'root';
    $password = $_ENV['DB_PASS'] ?? '';

    return new PDO(
        "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_0900_ai_ci',
        ]
    );
}

function orderAddressInput(string $label): array {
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

function orderArtifactCounts(PDO $db, int $userId): array {
    return [
        'orders' => (int) scalar($db, 'SELECT COUNT(*) FROM orders WHERE user_id = ?', [$userId]),
        'addresses' => (int) scalar(
            $db,
            'SELECT COUNT(*) FROM order_shipping_addresses osa
             INNER JOIN orders o ON o.id = osa.order_id
             WHERE o.user_id = ?',
            [$userId]
        ),
        'items' => (int) scalar(
            $db,
            'SELECT COUNT(*) FROM order_items oi
             INNER JOIN orders o ON o.id = oi.order_id
             WHERE o.user_id = ?',
            [$userId]
        ),
        'movements' => (int) scalar(
            $db,
            'SELECT COUNT(*) FROM inventory_movements im
             INNER JOIN order_items oi ON oi.id = im.order_item_id
             INNER JOIN orders o ON o.id = oi.order_id
             WHERE o.user_id = ?',
            [$userId]
        ),
        'payments' => (int) scalar(
            $db,
            'SELECT COUNT(*) FROM payments p
             INNER JOIN orders o ON o.id = p.order_id
             WHERE o.user_id = ?',
            [$userId]
        ),
        'histories' => (int) scalar(
            $db,
            'SELECT COUNT(*) FROM order_status_histories osh
             INNER JOIN orders o ON o.id = osh.order_id
             WHERE o.user_id = ?',
            [$userId]
        ),
    ];
}

function expectOrderFailureWithoutArtifacts(
    PDO $db,
    int $userId,
    int $productId,
    array $input,
    string $sessionToken,
    string $expectedCode,
    string $message
): array {
    $beforeCounts = orderArtifactCounts($db, $userId);
    $beforeStock = (int) scalar($db, 'SELECT stock_quantity FROM products WHERE id = ?', [$productId]);
    $result = placeOrder($db, $userId, $input, $sessionToken);

    orderSame(false, $result['ok'] ?? null, $message . ' must fail.');
    orderSame($expectedCode, $result['code'] ?? null, $message . ' must return a useful code.');
    orderSame($beforeCounts, orderArtifactCounts($db, $userId), $message . ' must create no partial rows.');
    orderSame(
        $beforeStock,
        (int) scalar($db, 'SELECT stock_quantity FROM products WHERE id = ?', [$productId]),
        $message . ' must not drift stock.'
    );

    return $result;
}

function dropOrderTestTrigger(PDO $db, ?string &$triggerName): void {
    if ($triggerName === null) {
        return;
    }

    $db->exec('DROP TRIGGER IF EXISTS `' . $triggerName . '`');
    $triggerName = null;
}

function cleanupOrderFixtures(
    PDO $db,
    array $userIds,
    array $product,
    array $promotion,
    array $shipping
): void {
    if ($db->inTransaction()) {
        $db->rollBack();
    }

    $db->beginTransaction();
    try {
        $placeholders = implode(', ', array_fill(0, count($userIds), '?'));

        $db->prepare('UPDATE users SET default_address_id = NULL WHERE id IN (' . $placeholders . ')')
            ->execute($userIds);
        $db->prepare(
            'DELETE im FROM inventory_movements im
             INNER JOIN order_items oi ON oi.id = im.order_item_id
             INNER JOIN orders o ON o.id = oi.order_id
             WHERE o.user_id IN (' . $placeholders . ')'
        )->execute($userIds);
        $db->prepare(
            'DELETE osh FROM order_status_histories osh
             INNER JOIN orders o ON o.id = osh.order_id
             WHERE o.user_id IN (' . $placeholders . ')'
        )->execute($userIds);
        $db->prepare(
            'DELETE p FROM payments p
             INNER JOIN orders o ON o.id = p.order_id
             WHERE o.user_id IN (' . $placeholders . ')'
        )->execute($userIds);
        $db->prepare(
            'DELETE oi FROM order_items oi
             INNER JOIN orders o ON o.id = oi.order_id
             WHERE o.user_id IN (' . $placeholders . ')'
        )->execute($userIds);
        $db->prepare(
            'DELETE osa FROM order_shipping_addresses osa
             INNER JOIN orders o ON o.id = osa.order_id
             WHERE o.user_id IN (' . $placeholders . ')'
        )->execute($userIds);
        $db->prepare('DELETE FROM orders WHERE user_id IN (' . $placeholders . ')')->execute($userIds);
        $db->prepare('DELETE FROM addresses WHERE user_id IN (' . $placeholders . ')')->execute($userIds);
        $db->prepare('DELETE FROM password_resets WHERE user_id IN (' . $placeholders . ')')->execute($userIds);
        $db->prepare('DELETE FROM users WHERE id IN (' . $placeholders . ')')->execute($userIds);
        $db->prepare('DELETE FROM product_sales WHERE product_id = ?')->execute([$product['id']]);

        $db->prepare(
            'UPDATE products
             SET price = ?, stock_quantity = ?, status = ?, updated_at = ?
             WHERE id = ?'
        )->execute([
            $product['price'],
            $product['stock_quantity'],
            $product['status'],
            $product['updated_at'],
            $product['id'],
        ]);
        $db->prepare(
            'UPDATE promotions
             SET discount_type = ?, discount_value = ?, minimum_order_amount = ?, starts_at = ?, ends_at = ?,
                 usage_limit = ?, is_active = ?, updated_at = ?
             WHERE id = ?'
        )->execute([
            $promotion['discount_type'],
            $promotion['discount_value'],
            $promotion['minimum_order_amount'],
            $promotion['starts_at'],
            $promotion['ends_at'],
            $promotion['usage_limit'],
            $promotion['is_active'],
            $promotion['updated_at'],
            $promotion['id'],
        ]);
        $db->prepare(
            'UPDATE shipping_methods
             SET name = ?, fee = ?, estimated_days_min = ?, estimated_days_max = ?, is_active = ?, updated_at = ?
             WHERE id = ?'
        )->execute([
            $shipping['name'],
            $shipping['fee'],
            $shipping['estimated_days_min'],
            $shipping['estimated_days_max'],
            $shipping['is_active'],
            $shipping['updated_at'],
            $shipping['id'],
        ]);

        $db->commit();
    } catch (Throwable $exception) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $exception;
    }
}

$service = __DIR__ . '/../lib/checkout_service.php';
orderTrue(file_exists($service), 'Expected checkout service.');
require_once $service;

$db = getDB();
$fixture = __DIR__ . '/fixtures/vn-locations.json';
$password = 'Correct horse battery staple';
$userIds = [];
$product = null;
$promotion = null;
$shipping = null;
$setupCommitted = false;
$inventoryTrigger = null;
$collisionTrigger = null;
$failure = null;

try {
    $db->beginTransaction();

    $product = $db->query(
        "SELECT p.id, p.legacy_id, p.sku, p.name, p.price, p.stock_quantity, p.status, p.updated_at
         FROM products p
         WHERE p.price > 15.99
           AND NOT EXISTS (SELECT 1 FROM product_sales ps WHERE ps.product_id = p.id)
         ORDER BY p.id ASC
         LIMIT 1"
    )->fetch();
    orderTrue((bool) $product, 'A seeded product without a configured sale is required.');
    $product['id'] = (int) $product['id'];

    $promotion = $db->query(
        "SELECT id, code, discount_type, discount_value, minimum_order_amount, starts_at, ends_at,
                usage_limit, is_active, updated_at
         FROM promotions
         WHERE code = 'GLOW10'
         LIMIT 1"
    )->fetch();
    orderTrue((bool) $promotion, 'The seeded GLOW10 promotion is required.');
    $promotion['id'] = (int) $promotion['id'];

    $shipping = $db->query(
        "SELECT id, code, name, fee, estimated_days_min, estimated_days_max, is_active, updated_at
         FROM shipping_methods
         WHERE code = 'standard'
         LIMIT 1"
    )->fetch();
    orderTrue((bool) $shipping, 'The seeded standard shipping method is required.');
    $shipping['id'] = (int) $shipping['id'];

    $db->prepare("UPDATE products SET price = '19.99', stock_quantity = 20, status = 'active' WHERE id = ?")
        ->execute([$product['id']]);
    $db->prepare(
        "UPDATE promotions
         SET discount_type = 'percent', discount_value = '10.00', minimum_order_amount = NULL,
             starts_at = NULL, ends_at = NULL, usage_limit = NULL, is_active = 1
         WHERE id = ?"
    )->execute([$promotion['id']]);
    $db->prepare(
        "UPDATE shipping_methods
         SET name = 'Standard Shipping', fee = '5.00', estimated_days_min = 3,
             estimated_days_max = 5, is_active = 1
         WHERE id = ?"
    )->execute([$shipping['id']]);

    foreach (['a', 'b'] as $label) {
        $registration = registerUser(
            $db,
            'phase3-order-' . $label . '-' . bin2hex(random_bytes(8)) . '@example.test',
            $password,
            $password,
            true
        );
        orderTrue($registration['ok'], 'Order fixture registration must succeed.');
        $userId = (int) $registration['user_id'];
        $userIds[] = $userId;

        $profile = completeUserProfile($db, $userId, 'Order User ' . strtoupper($label), '1995-03-20', 'other', '0912345678');
        orderTrue($profile['ok'], 'Order fixture profile must be complete.');
    }
    [$userA, $userB] = $userIds;

    $createdA = createUserAddress($db, $userA, orderAddressInput('Home'), $fixture);
    $createdB = createUserAddress($db, $userB, orderAddressInput('Other'), $fixture);
    orderTrue($createdA['ok'], 'First owned address must be created.');
    orderTrue($createdB['ok'], 'Second owned address must be created.');
    $addressA = (int) $createdA['address_id'];
    $addressB = (int) $createdB['address_id'];

    $db->commit();
    $setupCommitted = true;

    $productSnapshot = $db->prepare(
        'SELECT p.id, p.legacy_id, p.sku, p.name, p.price,
                (SELECT pi.image_path
                 FROM product_images pi
                 WHERE pi.product_id = p.id
                 ORDER BY pi.is_primary DESC, pi.sort_order ASC, pi.id ASC
                 LIMIT 1) AS image
         FROM products p
         WHERE p.id = ?'
    );
    $productSnapshot->execute([$product['id']]);
    $canonicalProduct = $productSnapshot->fetch();
    orderTrue((bool) $canonicalProduct, 'Canonical product snapshot must be readable.');
    $legacyId = (string) $canonicalProduct['legacy_id'];

    $db->prepare(
        'INSERT INTO product_sales (product_id, sale_price, starts_at, ends_at, is_active)
         VALUES (?, ?, DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_ADD(NOW(), INTERVAL 1 DAY), 1)'
    )->execute([$product['id'], '15.99']);

    $addressStatement = $db->prepare(
        'SELECT recipient_name, phone, country_code, province_name, district_name, ward_name, address_line, postal_code
         FROM addresses
         WHERE id = ?'
    );
    $addressStatement->execute([$addressA]);
    $canonicalAddress = $addressStatement->fetch();
    orderTrue((bool) $canonicalAddress, 'Canonical address must be readable.');

    $input = [
        'items' => [['id' => $legacyId, 'quantity' => 2, 'price' => '0.01']],
        'shipping_code' => 'standard',
        'promotion_code' => 'GLOW10',
        'payment_method' => 'cod',
        'address_id' => $addressA,
        'checkout_token' => 'valid-token',
    ];
    $freshQuote = quoteCheckout($db, $input['items'], 'standard', 'GLOW10');
    orderTrue($freshQuote['ok'], 'A fresh canonical quote is required before placement.');
    orderSame('15.99', $freshQuote['items'][0]['unit_price'], 'An active sale must override the forged request price.');
    orderSame('31.98', $freshQuote['totals']['subtotal'], 'The quote subtotal must use the active product sale.');

    startSecureSession();
    $_SESSION['checkout_token'] = 'valid-token';
    $placed = placeOrder($db, $userA, $input, 'valid-token');
    orderTrue($placed['ok'], 'Valid order must commit.');
    orderTrue(
        (bool) preg_match('/^LMN-[0-9]{8}-[A-F0-9]{8}$/', (string) $placed['order_number']),
        'Order number must use the LMN date/random format.'
    );
    orderSame(1, (int) scalar($db, 'SELECT COUNT(*) FROM order_shipping_addresses WHERE order_id = ?', [$placed['order_id']]), 'Address snapshot required.');
    orderSame(1, (int) scalar($db, 'SELECT COUNT(*) FROM payments WHERE order_id = ? AND method = ? AND status = ?', [$placed['order_id'], 'cod', 'pending']), 'Pending COD payment required.');
    orderSame(1, (int) scalar($db, 'SELECT COUNT(*) FROM order_status_histories WHERE order_id = ? AND status = ? AND changed_by_user_id = ?', [$placed['order_id'], 'pending', $userA]), 'Initial status required.');
    orderSame(-2, (int) scalar($db, 'SELECT quantity_delta FROM inventory_movements WHERE order_item_id = (SELECT id FROM order_items WHERE order_id = ? LIMIT 1)', [$placed['order_id']]), 'Inventory movement must be negative.');
    orderSame('order_placed', (string) scalar($db, 'SELECT movement_type FROM inventory_movements WHERE order_item_id = (SELECT id FROM order_items WHERE order_id = ? LIMIT 1)', [$placed['order_id']]), 'Inventory movement type must explain the decrement.');
    orderSame(18, (int) scalar($db, 'SELECT stock_quantity FROM products WHERE id = ?', [$product['id']]), 'Stock must decrease exactly once.');

    $storedOrderStatement = $db->prepare(
        'SELECT status, shipping_method_id, currency, subtotal_amount, discount_amount, shipping_amount,
                tax_rate, tax_amount, total_amount, promotion_code, promotion_discount_amount,
                placed_at
         FROM orders
         WHERE id = ?'
    );
    $storedOrderStatement->execute([$placed['order_id']]);
    $storedOrder = $storedOrderStatement->fetch();
    orderTrue((bool) $storedOrder, 'Committed order must be readable.');
    orderSame('pending', (string) $storedOrder['status'], 'Order must begin pending.');
    orderSame($shipping['id'], (int) $storedOrder['shipping_method_id'], 'Canonical shipping row must be referenced.');
    orderSame($freshQuote['totals']['currency'], (string) $storedOrder['currency'], 'Currency must match the quote.');
    orderSame($freshQuote['totals']['subtotal'], (string) $storedOrder['subtotal_amount'], 'Subtotal must match the quote.');
    orderSame($freshQuote['totals']['discount'], (string) $storedOrder['discount_amount'], 'Discount must match the quote.');
    orderSame($freshQuote['totals']['discount'], (string) $storedOrder['promotion_discount_amount'], 'Legacy promotion discount must match without double counting.');
    orderSame($freshQuote['totals']['shipping'], (string) $storedOrder['shipping_amount'], 'Shipping must match the quote.');
    orderSame($freshQuote['totals']['tax_rate'], (string) $storedOrder['tax_rate'], 'Tax rate must match the quote.');
    orderSame($freshQuote['totals']['tax'], (string) $storedOrder['tax_amount'], 'Tax must match the quote.');
    orderSame($freshQuote['totals']['total'], (string) $storedOrder['total_amount'], 'Total must match the quote exactly once.');
    orderSame('GLOW10', (string) $storedOrder['promotion_code'], 'Canonical promotion code must be stored.');
    orderTrue($storedOrder['placed_at'] !== null, 'Placed timestamp is required.');

    $storedItemStatement = $db->prepare(
        'SELECT product_id, product_sku, product_name, image_path, unit_price, quantity, line_total
         FROM order_items
         WHERE order_id = ?'
    );
    $storedItemStatement->execute([$placed['order_id']]);
    $storedItem = $storedItemStatement->fetch();
    orderTrue((bool) $storedItem, 'Committed item must be readable.');
    orderSame($product['id'], (int) $storedItem['product_id'], 'Item must reference the canonical product.');
    orderSame((string) $canonicalProduct['sku'], (string) $storedItem['product_sku'], 'SKU snapshot must be canonical.');
    orderSame((string) $canonicalProduct['name'], (string) $storedItem['product_name'], 'Name snapshot must be canonical.');
    orderSame($canonicalProduct['image'], $storedItem['image_path'], 'Image snapshot must be canonical.');
    orderSame($freshQuote['items'][0]['unit_price'], (string) $storedItem['unit_price'], 'Unit price snapshot must be canonical.');
    orderSame('15.99', (string) $storedItem['unit_price'], 'Order item snapshots must persist the active sale price.');
    orderSame(2, (int) $storedItem['quantity'], 'Stored quantity must be normalized.');
    orderSame($freshQuote['items'][0]['line_total'], (string) $storedItem['line_total'], 'Line total snapshot must be canonical.');

    $storedAddressStatement = $db->prepare(
        'SELECT source_address_id, recipient_name, phone, country_code, province_name, district_name,
                ward_name, address_line, postal_code
         FROM order_shipping_addresses
         WHERE order_id = ?'
    );
    $storedAddressStatement->execute([$placed['order_id']]);
    $storedAddress = $storedAddressStatement->fetch();
    orderTrue((bool) $storedAddress, 'Committed address snapshot must be readable.');
    orderSame($addressA, (int) $storedAddress['source_address_id'], 'Address snapshot must retain its source id.');
    foreach (['recipient_name', 'phone', 'country_code', 'province_name', 'district_name', 'ward_name', 'address_line', 'postal_code'] as $field) {
        orderSame($canonicalAddress[$field], $storedAddress[$field], 'Address snapshot field ' . $field . ' must be immutable.');
    }

    orderTrue(!isset($_SESSION['checkout_token']) || $_SESSION['checkout_token'] !== 'valid-token', 'A committed order must consume its checkout token.');
    $rotatedToken = checkoutToken();
    orderSame(64, strlen($rotatedToken), 'Checkout token must contain 32 random bytes.');
    orderSame($rotatedToken, checkoutToken(), 'Checkout token must remain stable until consumed.');
    orderTrue(verifyCheckoutToken($rotatedToken, $rotatedToken), 'Exact checkout tokens must verify.');
    orderTrue(!verifyCheckoutToken(null, $rotatedToken), 'Missing checkout tokens must fail.');
    orderTrue(!verifyCheckoutToken('', $rotatedToken), 'Blank checkout tokens must fail.');
    orderTrue(!verifyCheckoutToken('wrong', $rotatedToken), 'Mismatched checkout tokens must fail.');

    $_SESSION['checkout_token'] = 'cross-token';
    $crossUser = $input;
    $crossUser['address_id'] = $addressB;
    $crossUser['checkout_token'] = 'cross-token';
    expectOrderFailureWithoutArtifacts($db, $userA, $product['id'], $crossUser, 'cross-token', 'address_unavailable', 'Cross-user address');
    orderSame('cross-token', checkoutToken(), 'A correctable address failure must preserve its token.');

    $_SESSION['checkout_token'] = 'valid-token';
    $wrongToken = $input;
    $wrongToken['checkout_token'] = 'wrong';
    expectOrderFailureWithoutArtifacts($db, $userA, $product['id'], $wrongToken, 'valid-token', 'invalid_checkout_token', 'Token mismatch');
    orderSame('valid-token', checkoutToken(), 'A token mismatch must not consume the current token.');

    $stringAddress = $input;
    $stringAddress['address_id'] = (string) $addressA;
    expectOrderFailureWithoutArtifacts($db, $userA, $product['id'], $stringAddress, 'valid-token', 'address_unavailable', 'String address id');

    $invalidPayment = $input;
    $invalidPayment['payment_method'] = 'card';
    expectOrderFailureWithoutArtifacts($db, $userA, $product['id'], $invalidPayment, 'valid-token', 'invalid_payment_method', 'Invalid payment method');

    $db->prepare("UPDATE users SET status = 'inactive' WHERE id = ?")->execute([$userA]);
    expectOrderFailureWithoutArtifacts($db, $userA, $product['id'], $input, 'valid-token', 'account_unavailable', 'Inactive user');
    $db->prepare("UPDATE users SET status = 'active' WHERE id = ?")->execute([$userA]);

    $db->prepare('UPDATE users SET profile_completed = 0 WHERE id = ?')->execute([$userA]);
    expectOrderFailureWithoutArtifacts($db, $userA, $product['id'], $input, 'valid-token', 'account_unavailable', 'Incomplete profile');
    $db->prepare('UPDATE users SET profile_completed = 1 WHERE id = ?')->execute([$userA]);

    $db->prepare('UPDATE addresses SET deleted_at = NOW() WHERE id = ?')->execute([$addressA]);
    expectOrderFailureWithoutArtifacts($db, $userA, $product['id'], $input, 'valid-token', 'address_unavailable', 'Deleted address');
    $db->prepare('UPDATE addresses SET deleted_at = NULL WHERE id = ?')->execute([$addressA]);

    $badQuote = $input;
    $badQuote['items'] = [['id' => 'missing-order-product', 'quantity' => 1]];
    expectOrderFailureWithoutArtifacts($db, $userA, $product['id'], $badQuote, 'valid-token', 'product_unavailable', 'Quote failure');

    $insufficient = $input;
    $insufficient['items'] = [['id' => $legacyId, 'quantity' => 19]];
    expectOrderFailureWithoutArtifacts($db, $userA, $product['id'], $insufficient, 'valid-token', 'insufficient_stock', 'Insufficient stock');

    $promotionUses = (int) scalar(
        $db,
        "SELECT COUNT(*) FROM orders WHERE promotion_code = 'GLOW10' AND status <> 'cancelled'"
    );
    $db->prepare('UPDATE promotions SET usage_limit = ? WHERE id = ?')->execute([$promotionUses, $promotion['id']]);
    expectOrderFailureWithoutArtifacts($db, $userA, $product['id'], $input, 'valid-token', 'invalid_promotion', 'Exhausted promotion');
    $db->prepare('UPDATE promotions SET usage_limit = NULL WHERE id = ?')->execute([$promotion['id']]);

    $usageBeforeConcurrentOrder = (int) scalar(
        $db,
        "SELECT COUNT(*) FROM orders WHERE promotion_code = 'GLOW10' AND status <> 'cancelled'"
    );
    $db->prepare('UPDATE promotions SET usage_limit = ? WHERE id = ?')
        ->execute([$usageBeforeConcurrentOrder + 1, $promotion['id']]);
    $concurrentDb = newOrderTestConnection();
    $db->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
    $db->beginTransaction();
    scalar($db, 'SELECT COUNT(*) FROM orders');
    $concurrentUsageOrder = $concurrentDb->prepare(
        "INSERT INTO orders (order_number, user_id, status, promotion_code)
         VALUES (?, ?, 'pending', 'GLOW10')"
    );
    $concurrentUsageOrder->execute([
        'ORDER-USAGE-' . strtoupper(bin2hex(random_bytes(8))),
        $userB,
    ]);
    $lockedUsageQuote = quoteCheckout(
        $db,
        [['id' => $legacyId, 'quantity' => 1]],
        'standard',
        'GLOW10',
        true
    );
    orderSame(false, $lockedUsageQuote['ok'] ?? null, 'Locked promotion usage must see a concurrently committed order.');
    orderSame('invalid_promotion', $lockedUsageQuote['code'] ?? null, 'Concurrent usage exhaustion must be visible.');
    $db->rollBack();
    $db->prepare('UPDATE promotions SET usage_limit = NULL WHERE id = ?')->execute([$promotion['id']]);

    $collisionTrigger = 'lmn_order_collision_' . bin2hex(random_bytes(6));
    $collisionOrderNumber = $db->quote((string) $placed['order_number']);
    $db->exec(
        'CREATE TRIGGER `' . $collisionTrigger . '` BEFORE INSERT ON orders
         FOR EACH ROW
         BEGIN
             IF COALESCE(@lumenora_order_collisions_remaining, 0) > 0 THEN
                 SET NEW.order_number = ' . $collisionOrderNumber . ';
                 SET @lumenora_order_collisions_remaining = @lumenora_order_collisions_remaining - 1;
                 SET @lumenora_order_collision_attempts = COALESCE(@lumenora_order_collision_attempts, 0) + 1;
             END IF;
         END'
    );
    $db->exec('SET @lumenora_order_collisions_remaining = 1, @lumenora_order_collision_attempts = 0');
    $_SESSION['checkout_token'] = 'collision-token';
    $bankInput = $input;
    $bankInput['items'] = [['id' => $legacyId, 'quantity' => 1]];
    $bankInput['promotion_code'] = null;
    $bankInput['payment_method'] = 'bank_transfer';
    $bankInput['checkout_token'] = 'collision-token';
    $bankPlaced = placeOrder($db, $userA, $bankInput, 'collision-token');
    orderTrue($bankPlaced['ok'], 'A one-time order-number collision must retry and commit.');
    orderTrue($bankPlaced['order_number'] !== $placed['order_number'], 'Collision retry must produce a fresh order number.');
    orderSame(1, (int) scalar($db, 'SELECT @lumenora_order_collision_attempts'), 'One collision must cause exactly one retry.');
    orderSame(1, (int) scalar($db, 'SELECT COUNT(*) FROM payments WHERE order_id = ? AND method = ? AND status = ?', [$bankPlaced['order_id'], 'bank_transfer', 'pending']), 'Pending bank-transfer payment required.');
    orderSame(17, (int) scalar($db, 'SELECT stock_quantity FROM products WHERE id = ?', [$product['id']]), 'Retried order must decrement stock only once.');
    orderTrue(!isset($_SESSION['checkout_token']) || $_SESSION['checkout_token'] !== 'collision-token', 'Retried committed order must consume its token.');

    $db->exec('SET @lumenora_order_collisions_remaining = 3, @lumenora_order_collision_attempts = 0');
    $_SESSION['checkout_token'] = 'collision-limit-token';
    $collisionLimitInput = $bankInput;
    $collisionLimitInput['checkout_token'] = 'collision-limit-token';
    $collisionLimitFailure = expectOrderFailureWithoutArtifacts(
        $db,
        $userA,
        $product['id'],
        $collisionLimitInput,
        'collision-limit-token',
        'order_failed',
        'Three consecutive order-number collisions'
    );
    orderSame(3, (int) scalar($db, 'SELECT @lumenora_order_collision_attempts'), 'Order-number collision retries must stop after three attempts.');
    orderSame('Your order could not be placed. Please try again.', $collisionLimitFailure['error'] ?? null, 'Collision exhaustion must return only the generic order error.');
    orderSame('collision-limit-token', checkoutToken(), 'Collision exhaustion must preserve its token.');
    dropOrderTestTrigger($db, $collisionTrigger);
    $db->exec('SET @lumenora_order_collisions_remaining = NULL, @lumenora_order_collision_attempts = NULL');

    $inventoryTrigger = 'lmn_inventory_failure_' . bin2hex(random_bytes(6));
    $db->exec(
        'CREATE TRIGGER `' . $inventoryTrigger . '` BEFORE UPDATE ON products
         FOR EACH ROW
         BEGIN
             IF OLD.id = ' . $product['id'] . ' AND NEW.stock_quantity < OLD.stock_quantity THEN
                 SIGNAL SQLSTATE \'45000\' SET MESSAGE_TEXT = \'forced inventory update failure\';
             END IF;
         END'
    );
    $_SESSION['checkout_token'] = 'inventory-token';
    $inventoryFailure = $bankInput;
    $inventoryFailure['checkout_token'] = 'inventory-token';
    $forcedFailure = expectOrderFailureWithoutArtifacts($db, $userA, $product['id'], $inventoryFailure, 'inventory-token', 'order_failed', 'Forced inventory update failure');
    orderSame('Your order could not be placed. Please try again.', $forcedFailure['error'] ?? null, 'Unexpected database failures must return only the generic order error.');
    orderTrue(!str_contains((string) ($forcedFailure['error'] ?? ''), 'forced inventory'), 'Trigger details must never leak through the service boundary.');
    orderSame('inventory-token', checkoutToken(), 'A rolled-back inventory failure must preserve its token.');
    dropOrderTestTrigger($db, $inventoryTrigger);

    $_SESSION['checkout_token'] = 'transaction-token';
    $beforeConflictCounts = orderArtifactCounts($db, $userA);
    $beforeConflictStock = (int) scalar($db, 'SELECT stock_quantity FROM products WHERE id = ?', [$product['id']]);
    $db->beginTransaction();
    $conflictInput = $bankInput;
    $conflictInput['checkout_token'] = 'transaction-token';
    $conflict = placeOrder($db, $userA, $conflictInput, 'transaction-token');
    orderSame(false, $conflict['ok'] ?? null, 'Caller-owned transaction must be rejected.');
    orderSame('transaction_conflict', $conflict['code'] ?? null, 'Caller-owned transaction must return transaction_conflict.');
    orderTrue($db->inTransaction(), 'Service must not commit or roll back the caller transaction.');
    orderSame($beforeConflictCounts, orderArtifactCounts($db, $userA), 'Transaction conflict must create no rows.');
    orderSame($beforeConflictStock, (int) scalar($db, 'SELECT stock_quantity FROM products WHERE id = ?', [$product['id']]), 'Transaction conflict must not drift stock.');
    orderSame('transaction-token', checkoutToken(), 'Transaction conflict must preserve its token.');
    $db->rollBack();
} catch (Throwable $exception) {
    $failure = $exception;
} finally {
    try {
        dropOrderTestTrigger($db, $inventoryTrigger);
        dropOrderTestTrigger($db, $collisionTrigger);
        $db->exec('SET @lumenora_order_collisions_remaining = NULL, @lumenora_order_collision_attempts = NULL');
        if ($setupCommitted && $product !== null && $promotion !== null && $shipping !== null && $userIds !== []) {
            cleanupOrderFixtures($db, $userIds, $product, $promotion, $shipping);
        } elseif ($db->inTransaction()) {
            $db->rollBack();
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_destroy();
        }
    } catch (Throwable $cleanupException) {
        if ($failure === null) {
            $failure = $cleanupException;
        } else {
            $failure = new RuntimeException(
                $failure->getMessage() . ' Cleanup also failed: ' . $cleanupException->getMessage(),
                0,
                $failure
            );
        }
    }
}

if ($failure !== null) {
    fwrite(STDERR, 'FAIL: ' . $failure->getMessage() . "\n");
    exit(1);
}

echo "PASS: atomic checkout order placement, rollback, token, and inventory invariants\n";
