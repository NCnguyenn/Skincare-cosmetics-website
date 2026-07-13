<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth_service.php';

function failQuote(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function quoteTrue(bool $value, string $message): void {
    if (!$value) {
        failQuote($message);
    }
}

function quoteSame(mixed $expected, mixed $actual, string $message): void {
    if ($expected !== $actual) {
        failQuote($message . ' Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
    }
}

function configureQuotePromotion(
    PDO $db,
    string $code,
    string $type,
    string $value,
    ?string $minimum = null,
    ?string $startsAt = null,
    ?string $endsAt = null,
    ?int $usageLimit = null,
    bool $active = true
): void {
    $statement = $db->prepare(
        'UPDATE promotions
         SET discount_type = ?, discount_value = ?, minimum_order_amount = ?, starts_at = ?, ends_at = ?,
             usage_limit = ?, is_active = ?
         WHERE code = ?'
    );
    $statement->execute([
        $type,
        $value,
        $minimum,
        $startsAt,
        $endsAt,
        $usageLimit,
        $active ? 1 : 0,
        $code,
    ]);
}

function expectInvalidMoney(callable $operation, string $message): void {
    try {
        $operation();
    } catch (InvalidArgumentException) {
        return;
    }

    failQuote($message);
}

$service = __DIR__ . '/../lib/checkout_service.php';
if (!file_exists($service)) {
    failQuote('Expected checkout service.');
}
require_once $service;

$db = getDB();
$db->beginTransaction();
try {
    $product = $db->query(
        "SELECT p.id, p.legacy_id, p.sku, p.name
         FROM products p
         WHERE p.status = 'active'
           AND p.price > 0
           AND NOT EXISTS (SELECT 1 FROM product_sales ps WHERE ps.product_id = p.id)
         ORDER BY p.id
         LIMIT 1"
    )->fetch();
    quoteTrue((bool) $product, 'An active product without a configured sale is required.');

    $productId = (int) $product['id'];
    $legacyId = (string) $product['legacy_id'];
    $db->prepare("UPDATE products SET price = ?, stock_quantity = ?, status = 'active' WHERE id = ?")
        ->execute(['19.99', 20, $productId]);

    quoteSame(
        3,
        (int) $db->query("SELECT COUNT(*) FROM shipping_methods WHERE code IN ('standard', 'express', 'free')")->fetchColumn(),
        'Seeded shipping methods are required.'
    );
    $db->exec("UPDATE shipping_methods SET name = 'Standard Shipping', fee = 5.00,
              estimated_days_min = 3, estimated_days_max = 5, is_active = 1 WHERE code = 'standard'");
    $db->exec("UPDATE shipping_methods SET name = 'Express Shipping', fee = 15.00,
              estimated_days_min = 1, estimated_days_max = 2, is_active = 1 WHERE code = 'express'");
    $db->exec("UPDATE shipping_methods SET name = 'Free Shipping', fee = 0.00,
              estimated_days_min = 5, estimated_days_max = 7, is_active = 1 WHERE code = 'free'");

    quoteSame(
        3,
        (int) $db->query("SELECT COUNT(*) FROM promotions WHERE code IN ('GLOW10', 'WELCOME5', 'FREESHIP')")->fetchColumn(),
        'Seeded promotions are required.'
    );
    configureQuotePromotion($db, 'GLOW10', 'percent', '10.00');
    configureQuotePromotion($db, 'WELCOME5', 'flat', '5.00');
    configureQuotePromotion($db, 'FREESHIP', 'shipping', '5.00', '50.00');

    $db->prepare('UPDATE product_images SET is_primary = 0 WHERE product_id = ?')->execute([$productId]);
    $imageSortBaseStatement = $db->prepare('SELECT COALESCE(MAX(sort_order), 0) + 100 FROM product_images WHERE product_id = ?');
    $imageSortBaseStatement->execute([$productId]);
    $imageSortBase = (int) $imageSortBaseStatement->fetchColumn();
    $imageToken = bin2hex(random_bytes(8));
    $expectedImage = 'tests/quote-primary-' . $imageToken . '.jpg';
    $imageInsert = $db->prepare(
        'INSERT INTO product_images (product_id, image_path, sort_order, is_primary) VALUES (?, ?, ?, ?)'
    );
    $imageInsert->execute([$productId, 'tests/quote-non-primary-' . $imageToken . '.jpg', $imageSortBase, 0]);
    $imageInsert->execute([$productId, 'tests/quote-primary-later-' . $imageToken . '.jpg', $imageSortBase + 2, 1]);
    $imageInsert->execute([$productId, $expectedImage, $imageSortBase + 1, 1]);

    quoteSame(1999, moneyToCents('19.99'), 'Money parser must preserve cents.');
    quoteSame(1900, moneyToCents(19), 'Money parser must accept whole-number integers.');
    quoteSame('19.99', centsToMoney(1999), 'Money formatter must emit two decimals.');
    expectInvalidMoney(static fn (): int => moneyToCents('19.999'), 'Money parser must reject fractions beyond cents.');
    expectInvalidMoney(static fn (): string => centsToMoney(-1), 'Money formatter must reject negative cents.');

    quoteSame(
        [['id' => $legacyId, 'quantity' => 3]],
        normalizeCheckoutCart([
            ['id' => $product['legacy_id'], 'quantity' => 1],
            ['id' => $product['legacy_id'], 'quantity' => 2],
        ])['items'],
        'Duplicate rows must merge.'
    );
    quoteTrue(!normalizeCheckoutCart(array_fill(0, 51, ['id' => $legacyId, 'quantity' => 1]))['ok'], 'More than 50 cart rows must fail.');
    quoteTrue(!normalizeCheckoutCart([['id' => ' ', 'quantity' => 1]])['ok'], 'Blank product IDs must fail.');
    quoteTrue(!normalizeCheckoutCart([['id' => str_repeat('x', 192), 'quantity' => 1]])['ok'], 'Oversized product IDs must fail.');
    quoteTrue(!normalizeCheckoutCart([['id' => [], 'quantity' => 1]])['ok'], 'Non-scalar product IDs must fail.');
    quoteTrue(!normalizeCheckoutCart([['id' => $legacyId, 'quantity' => 60], ['id' => $legacyId, 'quantity' => 40]])['ok'], 'Merged quantity above 99 must fail.');

    $quote = quoteCheckout(
        $db,
        [['id' => $product['legacy_id'], 'quantity' => 2, 'price' => 0.01]],
        'standard',
        ' glow10 '
    );
    quoteTrue($quote['ok'], 'Canonical quote must succeed.');
    quoteSame(['standard', 'express'], array_column($quote['shipping_methods'], 'code'), 'Only selectable active shipping methods may be returned.');
    quoteSame('standard', $quote['shipping']['code'], 'Selected shipping must be canonical.');
    quoteSame('5.00', $quote['shipping']['fee'], 'Selected shipping fee must come from the database.');
    quoteSame($legacyId, $quote['items'][0]['legacy_id'], 'Quote item must expose the browser legacy ID.');
    quoteSame((string) $product['sku'], $quote['items'][0]['sku'], 'Quote item must expose canonical SKU.');
    quoteSame((string) $product['name'], $quote['items'][0]['name'], 'Quote item must expose canonical name.');
    quoteSame($expectedImage, $quote['items'][0]['image'], 'Image selection must prefer primary, then sort order, then id.');
    quoteSame('19.99', $quote['items'][0]['unit_price'], 'Quote item price must be canonical.');
    quoteSame(2, $quote['items'][0]['quantity'], 'Quote item quantity must be normalized.');
    quoteSame('39.98', $quote['items'][0]['line_total'], 'Line total must use canonical cents.');
    quoteSame(true, $quote['items'][0]['stock_available'], 'Sufficient stock must be reported.');
    quoteSame(['code' => 'GLOW10', 'type' => 'percent', 'discount' => '4.00'], $quote['promotion'], 'Promotion summary must be stable and canonical.');
    quoteSame('39.98', $quote['totals']['subtotal'], 'Client price must be ignored.');
    quoteSame('4.00', $quote['totals']['discount'], 'Ten-percent promotion must round to cents.');
    quoteSame('5.00', $quote['totals']['shipping'], 'Canonical standard shipping must be included.');
    quoteSame('2.88', $quote['totals']['tax'], 'Tax must apply after discount.');
    quoteSame('43.86', $quote['totals']['total'], 'Total must include canonical standard shipping.');
    quoteSame('USD', $quote['totals']['currency'], 'Quote currency must remain USD.');
    quoteSame('0.0800', $quote['totals']['tax_rate'], 'Quote tax rate must remain exact.');

    $saleStatement = $db->prepare(
        'INSERT INTO product_sales (product_id, sale_price, starts_at, ends_at, is_active)
         VALUES (?, ?, DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_ADD(NOW(), INTERVAL 1 DAY), 1)'
    );
    $saleStatement->execute([$productId, '15.99']);
    $saleQuote = quoteCheckout(
        $db,
        [['id' => $legacyId, 'quantity' => 2, 'price' => '0.01']],
        'standard',
        'GLOW10'
    );
    quoteTrue($saleQuote['ok'], 'An active product sale must produce a quote.');
    quoteSame('15.99', $saleQuote['items'][0]['unit_price'], 'An active sale must override forged request pricing.');
    quoteSame('31.98', $saleQuote['items'][0]['line_total'], 'Sale line totals must use the canonical sale price.');
    quoteSame('31.98', $saleQuote['totals']['subtotal'], 'Coupon calculation must start from the sale subtotal.');
    quoteSame('3.20', $saleQuote['totals']['discount'], 'Cart coupons must apply after the product sale price.');

    $db->prepare('UPDATE product_sales SET ends_at = DATE_SUB(NOW(), INTERVAL 1 DAY) WHERE product_id = ?')
        ->execute([$productId]);
    $expiredSaleQuote = quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', null);
    quoteTrue($expiredSaleQuote['ok'], 'An expired sale must still produce a quote.');
    quoteSame('19.99', $expiredSaleQuote['items'][0]['unit_price'], 'An expired sale must revert to the regular price.');

    $stockWarning = quoteCheckout($db, [['id' => $legacyId, 'quantity' => 21]], 'standard', null);
    quoteTrue($stockWarning['ok'], 'A quote with insufficient stock must still return canonical details.');
    quoteSame(false, $stockWarning['items'][0]['stock_available'], 'A quote must visibly warn about insufficient stock.');

    configureQuotePromotion($db, 'WELCOME5', 'flat', '5.00');
    $welcome = quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', 'WELCOME5');
    quoteTrue($welcome['ok'], 'WELCOME5 must apply when active.');
    quoteSame('5.00', $welcome['totals']['discount'], 'WELCOME5 must apply an exact flat discount.');

    configureQuotePromotion($db, 'WELCOME5', 'flat', '50.00');
    $cappedFlat = quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', 'WELCOME5');
    quoteTrue($cappedFlat['ok'], 'A flat promotion above subtotal must remain usable.');
    quoteSame('19.99', $cappedFlat['totals']['discount'], 'Flat discounts must be capped at subtotal.');

    configureQuotePromotion($db, 'FREESHIP', 'shipping', '5.00', '50.00');
    $freeShipping = quoteCheckout($db, [['id' => $legacyId, 'quantity' => 3]], 'standard', 'FREESHIP');
    quoteTrue($freeShipping['ok'], 'FREESHIP must apply above its minimum.');
    quoteSame('0.00', $freeShipping['totals']['shipping'], 'FREESHIP must waive the selected method fee.');
    quoteSame('0.00', $freeShipping['totals']['discount'], 'A shipping promotion must not reduce the taxable subtotal.');
    quoteTrue(!quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', 'FREESHIP')['ok'], 'Promotion minimum amount must be enforced.');

    $databaseNow = new DateTimeImmutable((string) $db->query('SELECT NOW()')->fetchColumn());
    configureQuotePromotion($db, 'GLOW10', 'percent', '10.00', null, null, null, null, false);
    quoteTrue(!quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', 'GLOW10')['ok'], 'Inactive promotions must fail visibly.');
    configureQuotePromotion($db, 'GLOW10', 'percent', '10.00', null, null, $databaseNow->modify('-1 day')->format('Y-m-d H:i:s'));
    quoteTrue(!quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', 'GLOW10')['ok'], 'Expired promotions must fail visibly.');
    configureQuotePromotion($db, 'GLOW10', 'percent', '10.00', null, $databaseNow->modify('+1 day')->format('Y-m-d H:i:s'));
    quoteTrue(!quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', 'GLOW10')['ok'], 'Not-started promotions must fail visibly.');
    configureQuotePromotion($db, 'GLOW10', 'percent', '10.00', '20.00');
    quoteTrue(!quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', 'GLOW10')['ok'], 'Promotion minimum amount must fail below threshold.');
    configureQuotePromotion($db, 'GLOW10', 'unsupported', '10.00');
    quoteTrue(!quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', 'GLOW10')['ok'], 'Unsupported promotion types must fail visibly.');
    configureQuotePromotion($db, 'GLOW10', 'percent', '101.00');
    quoteTrue(!quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', 'GLOW10')['ok'], 'Percent promotions above 100 must fail visibly.');

    $db->exec("UPDATE orders SET promotion_code = NULL WHERE promotion_code = 'GLOW10'");
    $password = 'Correct horse battery staple';
    $registration = registerUser(
        $db,
        'phase3-quote-' . bin2hex(random_bytes(8)) . '@example.test',
        $password,
        $password,
        true
    );
    quoteTrue($registration['ok'], 'Promotion usage fixture user must be registered.');
    $usageOrder = $db->prepare(
        'INSERT INTO orders (order_number, user_id, status, promotion_code) VALUES (?, ?, ?, ?)'
    );
    $orderToken = strtoupper(bin2hex(random_bytes(6)));
    $usageOrder->execute(['QUOTE-PENDING-' . $orderToken, $registration['user_id'], 'pending', 'GLOW10']);
    $usageOrder->execute(['QUOTE-CANCELLED-' . $orderToken, $registration['user_id'], 'cancelled', 'GLOW10']);
    configureQuotePromotion($db, 'GLOW10', 'percent', '10.00', null, null, null, 2);
    quoteTrue(
        quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', 'GLOW10')['ok'],
        'Cancelled orders must not consume promotion usage.'
    );
    configureQuotePromotion($db, 'GLOW10', 'percent', '10.00', null, null, null, 1);
    quoteTrue(
        !quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', 'GLOW10')['ok'],
        'Non-cancelled orders must consume promotion usage.'
    );

    quoteSame(
        ['ok' => false, 'code' => 'invalid_cart', 'error' => 'Your cart is empty or too large.'],
        quoteCheckout($db, [], 'standard', null),
        'Empty cart failure must be exact and contain no quote data.'
    );
    quoteTrue(!quoteCheckout($db, [['id' => $legacyId, 'quantity' => 100]], 'standard', null)['ok'], 'Quantity 100 must fail.');
    quoteTrue(!quoteCheckout($db, [['id' => 'missing-product', 'quantity' => 1]], 'standard', null)['ok'], 'Unknown product must fail.');
    quoteSame(
        ['ok' => false, 'code' => 'invalid_shipping', 'error' => 'Please select an available shipping method.'],
        quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'free', null),
        'Invalid shipping failure must be exact and contain no quote data.'
    );
    quoteSame(
        ['ok' => false, 'code' => 'invalid_promotion', 'error' => 'This promotion code is not valid.'],
        quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', 'MISSING'),
        'Unknown promotion failure must be exact and contain no quote data.'
    );

    $db->exec("UPDATE shipping_methods SET is_active = 0 WHERE code = 'standard'");
    quoteTrue(!quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', null)['ok'], 'Inactive selected shipping must fail.');
    $db->exec("UPDATE shipping_methods SET is_active = 1 WHERE code = 'standard'");

    $db->prepare("UPDATE products SET status = 'inactive' WHERE id = ?")->execute([$productId]);
    quoteTrue(!quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'standard', null)['ok'], 'Inactive products must fail.');
    $db->prepare("UPDATE products SET status = 'active' WHERE id = ?")->execute([$productId]);

    configureQuotePromotion($db, 'GLOW10', 'percent', '10.00');
    quoteTrue(
        quoteCheckout($db, [['id' => $legacyId, 'quantity' => 1]], 'express', null, true)['ok'],
        'Product locking mode must produce a valid quote inside a transaction.'
    );

    echo "PASS: checkout quote is canonical and exact\n";
} finally {
    $db->rollBack();
}
