# Lumenora Checkout and Order History Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace the demo checkout with a server-authoritative MySQL order flow and expose owner-only order history and detail pages.

**Architecture:** The browser keeps only the existing `glowcare_cart`, sends legacy product IDs and quantities to PHP, and renders a quote returned by the server. `lib/checkout_service.php` owns canonical pricing and the order transaction; `lib/order_service.php` owns read-only user-scoped order queries. PHP pages enforce authentication, profile completion, CSRF, address ownership, and a one-time checkout token.

**Tech Stack:** PHP 8.3, PDO MySQL/InnoDB, MySQL 8, Bootstrap 5, vanilla JavaScript, local Vietnam location JSON, repository-native PHP test scripts.

## Global Constraints

- Currency remains exactly `USD`; tax rate remains exactly `0.0800` (8%).
- Accepted payment methods are exactly `cod` and `bank_transfer`; both create a `pending` payment without a real gateway.
- Customer-selectable shipping codes are exactly `standard` and `express`; the seeded `free` row is not directly selectable.
- The browser may send only product `legacy_id` and quantity; never trust client name, image, price, discount, shipping, tax, or total.
- Cart input is limited to 50 rows, legacy IDs to 191 characters, and merged quantity to the inclusive range 1–99.
- Use integer cents/decimal strings for money calculations; do not write PHP floating-point results to database money columns.
- A checkout uses exactly one active saved address owned by the authenticated user and stores an immutable address snapshot.
- The first address created through the existing address service becomes default; checkout initially selects `users.default_address_id` and lets the user choose another active address.
- `placeOrder()` owns its transaction. Any caller that is already inside a transaction must be rejected, so a failed service result cannot accidentally leave a caller-owned transaction open.
- The existing `glowcare_cart` localStorage key remains the cart source and is cleared only after a committed order is shown on the owner-only success page.
- No new Composer/npm dependency and no database migration are required; migrations `001_identity.sql`, `002_catalog.sql`, and `004_commerce.sql` already contain the required tables.
- Preserve unrelated dirty-worktree changes and stage only files named by the current task.

---

## File and Interface Map

- Create `lib/checkout_service.php`: cart normalization, exact money helpers, canonical quote lookup, promotion rules, one-time token helpers, and atomic `placeOrder()`.
- Create `lib/order_service.php`: paginated owner-scoped order list and complete owner-scoped order detail.
- Create `checkout-api.php`: authenticated CSRF-protected JSON quote endpoint.
- Replace `checkout.php`: authenticated checkout controller/view, inline address creation, saved-address selection, and place-order POST/redirect.
- Create `js/checkout.js`: safely reduce localStorage cart to `{id, quantity}`, request/re-render quotes, submit the server form, and clear cart only when instructed by the success page.
- Create `order-success.php`: owner-only post-order confirmation and cart-clear signal.
- Create `order-detail.php`: owner-only immutable order detail.
- Modify `profile.php`: add the `orders` tab and paginated order history cards.
- Modify `tests/auth_page_contract_test.php`: extend static security/page contracts for the new flow.
- Create `tests/checkout_quote_test.php`, `tests/checkout_order_test.php`, and `tests/order_service_test.php`: MySQL service tests that wrap fixtures in transactions and always roll them back.

The public service interfaces are fixed for all tasks:

```php
function normalizeCheckoutCart(array $rawItems): array;
function moneyToCents(string|int $amount): int;
function centsToMoney(int $cents): string;
function quoteCheckout(PDO $db, array $rawItems, string $shippingCode, ?string $promotionCode, bool $lockProducts = false): array;
function checkoutToken(): string;
function verifyCheckoutToken(?string $submittedToken, string $sessionToken): bool;
function placeOrder(PDO $db, int $userId, array $input, string $sessionToken): array;

function listUserOrders(PDO $db, int $userId, int $page = 1, int $perPage = 10): array;
function findUserOrder(PDO $db, int $userId, string $orderNumber): array;
```

Every service returns a structured array and catches database exceptions at its public boundary. Successful quote results contain `ok`, `items`, `shipping_methods`, `shipping`, `promotion`, and `totals`. Successful order placement returns `['ok' => true, 'order_id' => int, 'order_number' => string]`. Expected business failures return `['ok' => false, 'error' => string, 'code' => string]` without SQL or exception text.

---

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

### Task 2: Atomic Order Placement and Inventory

**Files:**
- Modify: `lib/checkout_service.php`
- Create: `tests/checkout_order_test.php`

**Interfaces:**
- Consumes: Task 1 `quoteCheckout($db, $rawItems, $shippingCode, $promotionCode, true)`, existing order/address/inventory tables, and `address_id`, cart, shipping, promotion, payment, and token input.
- Produces: `checkoutToken()`, `verifyCheckoutToken()`, and `placeOrder()` from the interface map.

- [ ] **Step 1: Write the failing transaction test**

Create two active registered/profile-complete users, an address for each through `createUserAddress()`, and a deterministic stocked product inside one outer fixture transaction only for setup. Because `placeOrder()` must own its transaction, commit the fixture setup, record all inserted IDs, and use `finally` to delete transaction rows in foreign-key order and restore product stock. Test:

```php
$input = [
    'items' => [['id' => $legacyId, 'quantity' => 2, 'price' => '0.01']],
    'shipping_code' => 'standard',
    'promotion_code' => 'GLOW10',
    'payment_method' => 'cod',
    'address_id' => $addressA,
    'checkout_token' => 'valid-token',
];

$placed = placeOrder($db, $userA, $input, 'valid-token');
orderTrue($placed['ok'], 'Valid order must commit.');
orderSame(1, scalar($db, 'SELECT COUNT(*) FROM order_shipping_addresses WHERE order_id = ?', [$placed['order_id']]), 'Address snapshot required.');
orderSame(1, scalar($db, 'SELECT COUNT(*) FROM payments WHERE order_id = ? AND method = ? AND status = ?', [$placed['order_id'], 'cod', 'pending']), 'Pending COD payment required.');
orderSame(1, scalar($db, 'SELECT COUNT(*) FROM order_status_histories WHERE order_id = ? AND status = ?', [$placed['order_id'], 'pending']), 'Initial status required.');
orderSame(-2, (int) scalar($db, 'SELECT quantity_delta FROM inventory_movements WHERE order_item_id = (SELECT id FROM order_items WHERE order_id = ? LIMIT 1)', [$placed['order_id']]), 'Inventory movement must be negative.');

$crossUser = $input;
$crossUser['address_id'] = $addressB;
orderTrue(!placeOrder($db, $userA, $crossUser, 'valid-token')['ok'], 'Cross-user address must fail.');

$wrongToken = $input;
$wrongToken['checkout_token'] = 'wrong';
orderSame('invalid_checkout_token', placeOrder($db, $userA, $wrongToken, 'valid-token')['code'], 'Token mismatch must fail.');
```

Also assert the stored order totals equal a fresh quote; `order_items` store SKU/name/image/price snapshots; `order_shipping_addresses` stores recipient/phone/location snapshots; stock decreases exactly once; inactive user, deleted address, invalid payment, insufficient stock, and quote failure create no partial rows; a forced inventory update failure rolls everything back; and calling while `$db->inTransaction()` returns `transaction_conflict` without committing or rolling back the caller transaction.

- [ ] **Step 2: Run the order test and verify RED**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_order_test.php
```

Expected: FAIL because `placeOrder()` is undefined.

- [ ] **Step 3: Implement token helpers and validated input**

Add:

```php
function checkoutToken(): string {
    startSecureSession();
    if (!isset($_SESSION['checkout_token']) || !is_string($_SESSION['checkout_token'])) {
        $_SESSION['checkout_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['checkout_token'];
}

function verifyCheckoutToken(?string $submittedToken, string $sessionToken): bool {
    return is_string($submittedToken)
        && $submittedToken !== ''
        && $sessionToken !== ''
        && hash_equals($sessionToken, $submittedToken);
}
```

Require `auth.php` from the service so the token helper always uses the application's secure cookie/session configuration. Within `placeOrder()`, accept only integer `address_id > 0`, payment `cod|bank_transfer`, and a valid checkout token. Reject an existing caller transaction before `beginTransaction()`.

- [ ] **Step 4: Implement the owned transaction**

Use this exact sequence: begin; lock active/profile-complete user; normalize cart; call `quoteCheckout($db, $rawItems, $shippingCode, $promotionCode, true)`; when a promotion is supplied, lock its canonical row with `FOR UPDATE` before checking usage count; lock address by both `id` and `user_id` with `deleted_at IS NULL`; insert order; insert snapshot; insert each item; conditionally decrement stock with `UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ? AND stock_quantity >= ?`; require `rowCount() === 1`; insert its `inventory_movements` row; insert payment; insert pending history; commit. Return recognized quote/stock/address/token errors after rolling back so the UI can correct them. On unexpected throwables, roll back only the transaction owned here and return a generic `order_failed` response.

Generate `LMN-YYYYMMDD-XXXXXXXX` from `bin2hex(random_bytes(4))`, uppercase it, and retry an order-number unique collision at most three times. Store the same promotion amount in both legacy-compatible discount columns, but calculate total only once from Task 1 totals.

- [ ] **Step 5: Run transaction, quote, and lint tests**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_order_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_quote_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l lib\checkout_service.php
```

Expected: both test suites PASS and lint is clean.

- [ ] **Step 6: Commit Task 2 only**

```powershell
git add -- lib/checkout_service.php tests/checkout_order_test.php
git diff --cached --check
git commit -m "feat: place orders atomically"
```

---

### Task 3: Owner-Scoped Order Query Service

**Files:**
- Create: `lib/order_service.php`
- Create: `tests/order_service_test.php`

**Interfaces:**
- Consumes: committed order fixture created through Task 2 `placeOrder()`.
- Produces: `listUserOrders()` and `findUserOrder()` from the interface map.

- [ ] **Step 1: Write failing ownership and snapshot tests**

Create one order for user A and another user B. Assert:

```php
$list = listUserOrders($db, $userA, 1, 10);
orderQueryTrue($list['ok'], 'Order list must load.');
orderQuerySame(1, $list['pagination']['page'], 'Page must normalize to one.');
orderQueryTrue(in_array($orderA['order_number'], array_column($list['orders'], 'order_number'), true), 'Owner order must be listed.');
orderQueryTrue(!in_array($orderB['order_number'], array_column($list['orders'], 'order_number'), true), 'Other user order must not leak.');

$detail = findUserOrder($db, $userA, $orderA['order_number']);
orderQueryTrue($detail['ok'], 'Owner detail must load.');
orderQuerySame($snapshotName, $detail['order']['shipping_address']['recipient_name'], 'Detail must use snapshot.');
orderQuerySame('not_found', findUserOrder($db, $userA, $orderB['order_number'])['code'], 'Cross-user detail must look missing.');
```

Also assert page size clamps to 1–50, invalid page becomes 1, count/page totals are correct, order list is `placed_at DESC, id DESC`, and detail includes item snapshots, shipping method, one payment, chronological histories, totals, promotion, and address snapshot.

- [ ] **Step 2: Run and verify RED**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\order_service_test.php
```

Expected: `FAIL: Expected order service.`

- [ ] **Step 3: Implement the paginated list**

Use a user-scoped count query and a data query with bound integer `LIMIT`/`OFFSET`. Return:

```php
return ['ok' => true, 'orders' => $orders, 'pagination' => [
    'page' => $page,
    'per_page' => $perPage,
    'total_items' => $total,
    'total_pages' => max(1, (int) ceil($total / $perPage)),
]];
```

Each row includes order number, placed date, status, currency, total, shipping method code/name, payment method/status, and item count. Never query an order without `WHERE o.user_id = ?`.

- [ ] **Step 4: Implement owner-only detail hydration**

First select the order using `WHERE o.order_number = ? AND o.user_id = ? LIMIT 1`. If absent, return `['ok' => false, 'code' => 'not_found', 'error' => 'Order not found.']`. Then fetch `order_items`, the single `order_shipping_addresses` row, the newest payment, and histories ordered `created_at ASC, id ASC`; attach them beneath `order`.

- [ ] **Step 5: Run service tests and lint**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\order_service_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l lib\order_service.php
```

Expected: ownership/snapshot suite PASS and lint clean.

- [ ] **Step 6: Commit Task 3 only**

```powershell
git add -- lib/order_service.php tests/order_service_test.php
git diff --cached --check
git commit -m "feat: add owner-scoped order queries"
```

---

### Task 4: Authenticated Checkout API and Page

**Files:**
- Create: `checkout-api.php`
- Replace: `checkout.php`
- Create: `js/checkout.js`
- Modify: `tests/auth_page_contract_test.php`

**Interfaces:**
- Consumes: Task 1 quote, Task 2 placement/token functions, Phase 1 auth helpers, Phase 2 address service and local locations dataset.
- Produces: a POST JSON quote endpoint and PRG checkout controller that redirects only after a committed order.

- [ ] **Step 1: Extend the static page/API contract test**

Add exact assertions:

```php
assertPageContains($root . '/checkout-api.php', 'quoteCheckout(');
assertPageContains($root . '/checkout-api.php', 'verifyCsrfToken(');
assertPageContains($root . '/checkout.php', 'requireAuthenticatedUser()');
assertPageContains($root . '/checkout.php', 'createUserAddress(');
assertPageContains($root . '/checkout.php', 'placeOrder(');
assertPageContains($root . '/checkout.php', 'name="checkout_token"');
assertPageContains($root . '/checkout.php', 'name="cart_payload"');
assertPageContains($root . '/checkout.php', 'js/checkout.js');
assertPageContains($root . '/checkout.php', 'assets/data/vn-locations.json');
assertPageContains($root . '/checkout.php', 'bank_transfer');
```

Also fail if `checkout.php` contains `item.price * item.quantity`, `window.location.href = 'index.php'`, card-number fields, or the old inline simulated submit handler.

- [ ] **Step 2: Run and verify RED**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\auth_page_contract_test.php
```

Expected: FAIL because the endpoint and server checkout contracts do not exist.

- [ ] **Step 3: Implement `checkout-api.php`**

Set `Content-Type: application/json; charset=utf-8`, accept only POST, parse `php://input`, return 400 for malformed JSON, require an authenticated active/profile-complete user, verify the JSON CSRF token, call `quoteCheckout()`, and map codes to 422/403/500 without emitting exception details. The success body is the service response serialized with `JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES`.

- [ ] **Step 4: Replace `checkout.php` with the real controller**

At the top, require database/auth/auth-service/address/checkout services, then enforce authenticated and profile-complete user. Load `listUserAddresses()`, active standard/express shipping methods via an initial empty-independent lookup helper or direct read-only query, and `$csrf = csrfToken(); $checkoutToken = checkoutToken();`.

Handle POST actions:

```php
if ($action === 'create_checkout_address') {
    $result = createUserAddress($db, $userId, $_POST, $locationsPath);
    if ($result['ok']) redirectTo('checkout.php?address=' . (int) $result['address_id']);
}

if ($action === 'place_order') {
    $items = json_decode((string) ($_POST['cart_payload'] ?? ''), true);
    $result = placeOrder($db, $userId, [
        'items' => is_array($items) ? $items : [],
        'shipping_code' => (string) ($_POST['shipping_code'] ?? ''),
        'promotion_code' => (string) ($_POST['promotion_code'] ?? ''),
        'payment_method' => (string) ($_POST['payment_method'] ?? ''),
        'address_id' => (int) ($_POST['address_id'] ?? 0),
        'checkout_token' => (string) ($_POST['checkout_token'] ?? ''),
    ], $checkoutToken);
    if ($result['ok']) {
        unset($_SESSION['checkout_token']);
        redirectTo('order-success.php?order=' . rawurlencode($result['order_number']));
    }
}
```

Both actions must verify CSRF first. Render saved addresses as radios, preselect `?address=` when it is owned and otherwise the default address, show the Phase 2 dependent Vietnam dropdown form only when there are no addresses (plus a link to manage/add more in My Profile), use server shipping rows, expose only COD/bank transfer, include hidden CSRF/token/cart payload, and show a loading state instead of money values until the quote returns. Escape every database/user value.

- [ ] **Step 5: Implement `js/checkout.js`**

Use only `textContent` and DOM creation for product/user-controlled fields. Implement:

```javascript
function readCheckoutCart() {
  try {
    const value = JSON.parse(localStorage.getItem('glowcare_cart') || '[]');
    if (!Array.isArray(value)) return [];
    return value.map(item => ({ id: String(item && item.id || ''), quantity: Number(item && item.quantity) }))
      .filter(item => item.id && Number.isInteger(item.quantity) && item.quantity > 0);
  } catch (_) { return []; }
}

async function requestQuote() {
  const response = await fetch('checkout-api.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
    body: JSON.stringify({
      action: 'quote', csrf_token: config.csrfToken, items: readCheckoutCart(),
      shipping_code: selectedShipping(), promotion_code: promotionInput.value.trim()
    })
  });
  const body = await response.json();
  if (!response.ok || !body.ok) throw new Error(body.error || 'Checkout could not be updated.');
  renderQuote(body);
  cartPayload.value = JSON.stringify(readCheckoutCart());
}
```

Debounce promotion input or provide an Apply button; re-quote on shipping change; disable Place Order while quoting/invalid/empty; preserve localStorage on every error. Do not intercept a valid form submit except to copy the reduced cart JSON into the hidden field. Reuse `window.updateCounters()` after cart cleanup when available.

- [ ] **Step 6: Run page contract, JavaScript syntax, PHP lint, and service regression tests**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\auth_page_contract_test.php
node --check js\checkout.js
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l checkout-api.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l checkout.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_quote_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_order_test.php
```

Expected: all tests PASS, JS parses, and both PHP pages lint clean.

- [ ] **Step 7: Commit Task 4 only**

```powershell
git add -- checkout-api.php checkout.php js/checkout.js tests/auth_page_contract_test.php
git diff --cached --check
git commit -m "feat: replace demo checkout with account checkout"
```

---

### Task 5: Success Page, Profile Order History, and Detail Page

**Files:**
- Create: `order-success.php`
- Create: `order-detail.php`
- Modify: `profile.php`
- Modify: `tests/auth_page_contract_test.php`

**Interfaces:**
- Consumes: Task 3 owner-scoped order queries and Phase 1 auth/profile guards.
- Produces: owner-only success/detail pages and a 10-row paginated Profile order tab.

- [ ] **Step 1: Add failing page contracts**

```php
assertPageContains($root . '/order-success.php', 'findUserOrder(');
assertPageContains($root . '/order-success.php', 'window.LUMENORA_ORDER_PLACED = true');
assertPageContains($root . '/order-detail.php', 'findUserOrder(');
assertPageContains($root . '/profile.php', "'orders'");
assertPageContains($root . '/profile.php', 'listUserOrders(');
assertPageContains($root . '/profile.php', 'order-detail.php?order=');
```

Fail if either new order page queries `orders` directly without using `findUserOrder()`, ensuring ownership stays centralized.

- [ ] **Step 2: Run and verify RED**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\auth_page_contract_test.php
```

Expected: FAIL because order pages do not exist.

- [ ] **Step 3: Create owner-only success and detail pages**

Both pages call `requireAuthenticatedUser()`, verify active/profile-complete user, validate order number against `/^LMN-[0-9]{8}-[A-F0-9]{8}$/`, call `findUserOrder($db, $userId, $orderNumber)`, and set HTTP 404 with the shared generic not-found view when it fails.

`order-success.php` shows number, date, total, status, payment method, selected address snapshot, and links to detail/shop. It emits exactly:

```html
<script>window.LUMENORA_ORDER_PLACED = true;</script>
<script src="js/checkout.js"></script>
```

At startup, `js/checkout.js` checks this flag, writes `[]` to `glowcare_cart`, removes `glowcare_applied_promo`, updates counters, and performs no quote request when checkout DOM is absent.

`order-detail.php` renders item snapshots, subtotal/discount/shipping/tax/total, shipping method, payment/status, immutable address, and ordered status timeline. Escape snapshots and format decimal strings with `number_format((float) $value, 2)` only for display; never feed that float back to persistence.

- [ ] **Step 4: Add Profile orders tab**

Normalize active tab with:

```php
$requestedTab = (string) ($_GET['tab'] ?? 'profile');
$activeTab = in_array($requestedTab, ['profile', 'addresses', 'orders'], true) ? $requestedTab : 'profile';
$ordersResult = $activeTab === 'orders'
    ? listUserOrders($db, $userId, max(1, (int) ($_GET['page'] ?? 1)), 10)
    : ['ok' => true, 'orders' => [], 'pagination' => null];
```

Add the third navigation link, empty state, cards/table with number/date/total/payment/status, owner detail links, and Previous/Next plus numbered pagination that preserves `tab=orders`. Address/profile POST behavior and existing address JavaScript configuration must remain unchanged.

- [ ] **Step 5: Run page, service, JavaScript, and lint checks**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\auth_page_contract_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\order_service_test.php
node --check js\checkout.js
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l order-success.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l order-detail.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l profile.php
```

Expected: all PASS/clean.

- [ ] **Step 6: Commit Task 5 only**

```powershell
git add -- order-success.php order-detail.php profile.php js/checkout.js tests/auth_page_contract_test.php
git diff --cached --check
git commit -m "feat: add customer order history and detail"
```

---

### Task 6: HTTP E2E, Security Hardening, and Phase 3 Verification

**Files:**
- Create: `tests/checkout_http_test.php`
- Modify only if a failing test demonstrates a defect: `lib/checkout_service.php`, `lib/order_service.php`, `checkout-api.php`, `checkout.php`, `js/checkout.js`, `order-success.php`, `order-detail.php`, `profile.php`
- Modify: `README.md`

**Interfaces:**
- Consumes: the complete Phase 3 flow and a local PHP server at `127.0.0.1:8088`.
- Produces: repeatable HTTP smoke coverage, operating instructions, and final evidence that the branch is ready for Phase 3 acceptance.

- [ ] **Step 1: Write the HTTP E2E test before hardening**

The test creates two unique users and addresses directly through services, logs user A in through the real form while retaining a cookie jar and CSRF, obtains checkout/token markup, calls `checkout-api.php` with a forged client price, submits one COD order to a secondary owned address, follows the success redirect, verifies order history/detail, resubmits the consumed token, and attempts to read user B's order. It records inserted IDs and cleans up transaction rows in reverse foreign-key order in `finally`.

Required assertions:

```php
httpSame(200, $quoteResponse['status'], 'Authenticated quote must return 200.');
httpSame($databasePrice, $quoteResponse['json']['items'][0]['unit_price'], 'HTTP quote must ignore forged price.');
httpSame(302, $placeResponse['status'], 'Committed order must redirect.');
httpTrue(str_starts_with($placeResponse['location'], 'order-success.php?order='), 'Redirect must target success page.');
httpTrue(str_contains($successHtml, 'LUMENORA_ORDER_PLACED'), 'Success page must authorize cart cleanup.');
$countBeforeRetry = countUserOrders($db, $userA);
$retryResponse = httpPostForm($baseUrl . '/checkout.php', $placeForm, $cookieJar);
httpSame(200, $retryResponse['status'], 'Consumed token retry must render a correction instead of redirecting.');
httpSame($countBeforeRetry, countUserOrders($db, $userA), 'Consumed token cannot create a second order.');
httpSame(404, $crossUserDetailStatus, 'Another user order must look missing.');
```

Include malformed JSON (400), missing auth (redirect/403 as appropriate), bad CSRF (403), deleted address (422), insufficient stock (422 with no partial rows), bank transfer pending payment, and inactive user rejection.

- [ ] **Step 2: Start the approved local PHP server**

```powershell
New-Item -ItemType Directory -Force '.tmp\sessions' | Out-Null
Start-Process -FilePath 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -ArgumentList @('-d','session.save_path=D:\laragon\www\Lumenora\.tmp\sessions','-S','127.0.0.1:8088','-t','D:\laragon\www\Lumenora') -WorkingDirectory 'D:\laragon\www\Lumenora' -WindowStyle Hidden
```

Expected: PHP development server listens at `127.0.0.1:8088`.

- [ ] **Step 3: Run E2E, diagnose any failure before editing, and make the smallest fix**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_http_test.php
```

Expected after fixes: `PASS: authenticated checkout HTTP flow and ownership controls`.

- [ ] **Step 4: Document the real commerce flow**

Add a `MySQL commerce flow` section to `README.md` with migration/seed order, the PHP server command, all Phase 1–3 test commands, USD/8% tax, COD/bank-transfer simulation, localStorage cart limitation, and the rule that checkout recalculates all prices on the server.

- [ ] **Step 5: Run the complete regression suite from a clean command invocation**

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests\auth_service_test.php
& $php tests\auth_session_test.php
& $php tests\auth_page_contract_test.php
& $php tests\location_service_test.php
& $php tests\profile_service_test.php
& $php tests\address_service_test.php
& $php tests\checkout_quote_test.php
& $php tests\checkout_order_test.php
& $php tests\order_service_test.php
& $php tests\checkout_http_test.php
Get-ChildItem lib\*.php, checkout-api.php, checkout.php, order-success.php, order-detail.php, profile.php | ForEach-Object { & $php -l $_.FullName; if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE } }
node --check js\checkout.js
git diff --check
```

Expected: ten PASS lines, every PHP file reports no syntax error, Node exits 0, and `git diff --check` exits 0.

- [ ] **Step 6: Perform focused manual browser acceptance**

At `http://127.0.0.1:8088`, verify: login/profile guard; default address preselected; secondary address selectable; no-address inline Vietnamese dropdown creation; server quote changes for standard/express and GLOW10/WELCOME5/FREESHIP; double-click Place Order creates one order; success clears cart; Profile lists the order; snapshots remain unchanged after editing the saved address; another account receives a generic not-found page for the order URL; responsive layout remains usable at 375px and desktop width.

- [ ] **Step 7: Request a two-stage code review**

First review exact compliance against `docs/superpowers/specs/2026-07-11-checkout-orders-design.md`; fix any missing requirement. Then review implementation quality/security with emphasis on transaction ownership, row locks, integer money, SQL parameterization, output escaping, CSRF/token lifecycle, and user ownership; rerun the affected test plus the full suite after every fix.

- [ ] **Step 8: Commit final verification and documentation**

```powershell
git add -- tests/checkout_http_test.php README.md lib/checkout_service.php lib/order_service.php checkout-api.php checkout.php js/checkout.js order-success.php order-detail.php profile.php
git diff --cached --check
git commit -m "test: verify authenticated checkout flow"
```

Do not stage any listed implementation file unless it actually changed during hardening.

---

## Completion Criteria

- Checkout is impossible without an active authenticated profile-complete account.
- Empty/malformed/forged carts cannot create an order and client price/totals never reach persistence.
- The default address is selected automatically, any owned secondary address can be selected, and a first address can be created inline with the local Vietnam dataset.
- A successful request creates exactly one internally consistent order, immutable snapshots, pending payment, pending history, inventory movements, and stock decrement in one transaction.
- Retrying a consumed token does not create another order; failed transactions keep the token and local cart.
- Success clears localStorage only after the committed owner-only confirmation loads.
- Profile order list and detail expose only the authenticated user's orders and display snapshots rather than mutable catalog/address data.
- All Phase 1–3 tests, PHP lint, JavaScript syntax check, HTTP E2E, `git diff --check`, and manual responsive acceptance pass.
