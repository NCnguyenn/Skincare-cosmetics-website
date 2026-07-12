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
