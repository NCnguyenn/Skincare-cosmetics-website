### Task 1: Canonical Quote and Promotion Engine

**Files:**
- Create: `lib/checkout_service.php`
- Create: `tests/checkout_quote_test.php`

**Interfaces:**
- Consumes: `products.legacy_id`, `product_images`, `shipping_methods`, `promotions`, and `orders.promotion_code` from the existing schema.
- Produces: `normalizeCheckoutCart()`, `moneyToCents()`, `centsToMoney()`, and `quoteCheckout()` with the exact signatures in the interface map.

- [ ] **Step 1: Write the failing quote test**

Create a repository-native test that starts one database transaction, registers a uniquely named test user only if fixture ownership is needed, identifies one active seeded product, temporarily gives it deterministic stock/price, and restores everything with `rollBack()`:

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function failQuote(string $message): never { fwrite(STDERR, "FAIL: {$message}\n"); exit(1); }
function quoteTrue(bool $value, string $message): void { if (!$value) failQuote($message); }
function quoteSame(mixed $expected, mixed $actual, string $message): void {
    if ($expected !== $actual) failQuote($message . ' Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
}

$service = __DIR__ . '/../lib/checkout_service.php';
if (!file_exists($service)) failQuote('Expected checkout service.');
require_once $service;

$db = getDB();
$db->beginTransaction();
try {
    $product = $db->query("SELECT id, legacy_id FROM products WHERE status = 'active' ORDER BY id LIMIT 1")->fetch();
    quoteTrue((bool) $product, 'Seeded active product is required.');
    $db->prepare('UPDATE products SET price = ?, stock_quantity = ? WHERE id = ?')->execute(['19.99', 20, $product['id']]);
    $db->exec("UPDATE shipping_methods SET fee = 5.00, is_active = 1 WHERE code = 'standard'");
    $db->exec("UPDATE promotions SET discount_type = 'percent', discount_value = 10.00,
              minimum_order_amount = NULL, starts_at = NULL, ends_at = NULL,
              usage_limit = NULL, is_active = 1 WHERE code = 'GLOW10'");

    quoteSame(1999, moneyToCents('19.99'), 'Money parser must preserve cents.');
    quoteSame('19.99', centsToMoney(1999), 'Money formatter must emit two decimals.');
    quoteSame(
        [['id' => (string) $product['legacy_id'], 'quantity' => 3]],
        normalizeCheckoutCart([
            ['id' => $product['legacy_id'], 'quantity' => 1],
            ['id' => $product['legacy_id'], 'quantity' => 2],
        ])['items'],
        'Duplicate rows must merge.'
    );

    $quote = quoteCheckout($db, [['id' => $product['legacy_id'], 'quantity' => 2, 'price' => 0.01]], 'standard', 'GLOW10');
    quoteTrue($quote['ok'], 'Canonical quote must succeed.');
    quoteSame('39.98', $quote['totals']['subtotal'], 'Client price must be ignored.');
    quoteSame('4.00', $quote['totals']['discount'], 'Ten-percent promotion must round to cents.');
    quoteSame('2.88', $quote['totals']['tax'], 'Tax must apply after discount.');
    quoteSame('43.86', $quote['totals']['total'], 'Total must include canonical standard shipping.');

    quoteTrue(!quoteCheckout($db, [], 'standard', null)['ok'], 'Empty cart must fail.');
    quoteTrue(!quoteCheckout($db, [['id' => $product['legacy_id'], 'quantity' => 100]], 'standard', null)['ok'], 'Quantity 100 must fail.');
    quoteTrue(!quoteCheckout($db, [['id' => 'missing-product', 'quantity' => 1]], 'standard', null)['ok'], 'Unknown product must fail.');
    quoteTrue(!quoteCheckout($db, [['id' => $product['legacy_id'], 'quantity' => 1]], 'free', null)['ok'], 'Free shipping cannot be selected.');
    quoteTrue(!quoteCheckout($db, [['id' => $product['legacy_id'], 'quantity' => 1]], 'standard', 'MISSING')['ok'], 'Unknown promotion must fail visibly.');

    echo "PASS: checkout quote is canonical and exact\n";
} finally {
    $db->rollBack();
}
```

Set every shipping/promotion row used by a case to deterministic values inside the test transaction. Add assertions for `WELCOME5`, `FREESHIP`, inactive/expired/not-started promotions, minimum amount, usage limit excluding cancelled orders, stock warning, more than 50 rows, malformed IDs, duplicate total above 99, inactive shipping, inactive products, and image selection ordered by `is_primary DESC, sort_order ASC, id ASC`.

- [ ] **Step 2: Run the quote test and verify RED**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_quote_test.php
```

Expected: `FAIL: Expected checkout service.`

- [ ] **Step 3: Implement exact money and cart normalization**

In `lib/checkout_service.php`, begin with strict types and implement decimal parsing without floats:

```php
<?php
declare(strict_types=1);

function moneyToCents(string|int $amount): int {
    $value = trim((string) $amount);
    if (!preg_match('/^([0-9]+)(?:\.([0-9]{1,2}))?$/', $value, $parts)) {
        throw new InvalidArgumentException('Invalid money value.');
    }
    $fraction = str_pad($parts[2] ?? '', 2, '0');
    return ((int) $parts[1] * 100) + (int) $fraction;
}

function centsToMoney(int $cents): string {
    if ($cents < 0) throw new InvalidArgumentException('Money cannot be negative.');
    return intdiv($cents, 100) . '.' . str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
}

function normalizeCheckoutCart(array $rawItems): array {
    if ($rawItems === [] || count($rawItems) > 50) {
        return ['ok' => false, 'code' => 'invalid_cart', 'error' => 'Your cart is empty or too large.'];
    }
    $merged = [];
    foreach ($rawItems as $row) {
        $id = is_array($row) ? trim((string) ($row['id'] ?? '')) : '';
        $quantity = is_array($row) ? filter_var($row['quantity'] ?? null, FILTER_VALIDATE_INT) : false;
        if ($id === '' || strlen($id) > 191 || $quantity === false || $quantity < 1 || $quantity > 99) {
            return ['ok' => false, 'code' => 'invalid_cart', 'error' => 'Your cart contains an invalid item.'];
        }
        $merged[$id] = ($merged[$id] ?? 0) + $quantity;
        if ($merged[$id] > 99) {
            return ['ok' => false, 'code' => 'invalid_cart', 'error' => 'An item quantity is too large.'];
        }
    }
    ksort($merged, SORT_STRING);
    return ['ok' => true, 'items' => array_map(
        static fn (string $id, int $quantity): array => ['id' => $id, 'quantity' => $quantity],
        array_keys($merged), array_values($merged)
    )];
}
```

- [ ] **Step 4: Implement canonical quote lookup and totals**

Implement `quoteCheckout()` so it uses one parameterized product query, optionally appends `FOR UPDATE`, checks every normalized ID was found, loads only `standard`/`express` active shipping, validates the promotion rules in the spec, and produces this stable result shape:

```php
return [
    'ok' => true,
    'items' => $items, // legacy_id, sku, name, image, unit_price, quantity, line_total, stock_available
    'shipping_methods' => $shippingMethods,
    'shipping' => $selectedShipping,
    'promotion' => $promotionSummary, // null or code, type, discount
    'totals' => [
        'subtotal' => centsToMoney($subtotalCents),
        'discount' => centsToMoney($discountCents),
        'shipping' => centsToMoney($shippingCents),
        'tax' => centsToMoney($taxCents),
        'total' => centsToMoney($taxableCents + $shippingCents + $taxCents),
        'currency' => 'USD',
        'tax_rate' => '0.0800',
    ],
];
```

Use `intdiv(($taxableCents * 800) + 5000, 10000)` for half-up 8% tax. Convert a percent promotion such as `10.00` to 1000 basis points and use `intdiv(($subtotalCents * $basisPoints) + 5000, 10000)`. Cap all discounts at subtotal. Count promotion usage with `SELECT COUNT(*) FROM orders WHERE promotion_code = ? AND status <> 'cancelled'`.

- [ ] **Step 5: Run quote tests and lint**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_quote_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l lib\checkout_service.php
```

Expected: `PASS: checkout quote is canonical and exact` and `No syntax errors detected`.

- [ ] **Step 6: Commit Task 1 only**

```powershell
git add -- lib/checkout_service.php tests/checkout_quote_test.php
git diff --cached --check
git commit -m "feat: add server-authoritative checkout quotes"
```

---
