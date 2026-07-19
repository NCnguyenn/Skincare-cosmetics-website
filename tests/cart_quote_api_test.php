<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/checkout_service.php';

function cartQuoteAssert(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

cartQuoteAssert(is_file(__DIR__ . '/../cart-quote-api.php'), 'Cart quote endpoint is missing.');

$db = getDB();
$product = $db->query("SELECT legacy_id, name, price FROM products WHERE status = 'active' ORDER BY id LIMIT 1")->fetch();
cartQuoteAssert(is_array($product), 'Active quote fixture product is missing.');

$quote = quoteCheckout($db, [[
    'id' => $product['legacy_id'],
    'name' => 'STALE CLIENT NAME',
    'price' => '999.00',
    'image' => 'stale.png',
    'quantity' => 1,
]], 'standard', null);

cartQuoteAssert(($quote['ok'] ?? false) === true, 'Canonical quote failed.');
cartQuoteAssert($quote['items'][0]['name'] === $product['name'], 'Quote trusted stale client name.');
cartQuoteAssert($quote['items'][0]['unit_price'] === number_format((float) $product['price'], 2, '.', ''), 'Quote trusted stale client price.');
cartQuoteAssert($quote['shipping']['fee'] === '5.00', 'Quote did not use DB standard shipping fee.');
cartQuoteAssert($quote['totals']['tax_rate'] === '0.0800', 'Quote tax rate is not canonical.');

$invalidPromo = quoteCheckout($db, [['id' => $product['legacy_id'], 'quantity' => 1]], 'standard', 'FREESHIP');
cartQuoteAssert(($invalidPromo['ok'] ?? true) === false, 'FREESHIP minimum was not enforced.');

echo "PASS canonical Cart quote contract\n";
