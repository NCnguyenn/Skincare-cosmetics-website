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
