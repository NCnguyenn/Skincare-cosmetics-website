<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function moneyToCents(string|int $amount): int {
    $value = trim((string) $amount);
    if (!preg_match('/^([0-9]+)(?:\.([0-9]{1,2}))?$/', $value, $parts)) {
        throw new InvalidArgumentException('Invalid money value.');
    }

    $fraction = str_pad($parts[2] ?? '', 2, '0');
    return ((int) $parts[1] * 100) + (int) $fraction;
}

function centsToMoney(int $cents): string {
    if ($cents < 0) {
        throw new InvalidArgumentException('Money cannot be negative.');
    }

    return intdiv($cents, 100) . '.' . str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
}

function normalizeCheckoutCart(array $rawItems): array {
    if ($rawItems === [] || count($rawItems) > 50) {
        return ['ok' => false, 'code' => 'invalid_cart', 'error' => 'Your cart is empty or too large.'];
    }

    $merged = [];
    foreach ($rawItems as $row) {
        $rawId = is_array($row) ? ($row['id'] ?? null) : null;
        $id = is_string($rawId) || is_int($rawId) ? trim((string) $rawId) : '';
        $rawQuantity = is_array($row) ? ($row['quantity'] ?? null) : null;
        $quantity = is_int($rawQuantity) || is_string($rawQuantity)
            ? filter_var($rawQuantity, FILTER_VALIDATE_INT)
            : false;

        if ($id === '' || strlen($id) > 191 || $quantity === false || $quantity < 1 || $quantity > 99) {
            return ['ok' => false, 'code' => 'invalid_cart', 'error' => 'Your cart contains an invalid item.'];
        }

        $merged[$id] = ($merged[$id] ?? 0) + $quantity;
        if ($merged[$id] > 99) {
            return ['ok' => false, 'code' => 'invalid_cart', 'error' => 'An item quantity is too large.'];
        }
    }

    ksort($merged, SORT_STRING);
    return [
        'ok' => true,
        'items' => array_map(
            static fn (string $id, int $quantity): array => ['id' => $id, 'quantity' => $quantity],
            array_keys($merged),
            array_values($merged)
        ),
    ];
}

function quoteCheckout(
    PDO $db,
    array $rawItems,
    string $shippingCode,
    ?string $promotionCode,
    bool $lockProducts = false
): array {
    $normalized = normalizeCheckoutCart($rawItems);
    if (!$normalized['ok']) {
        return $normalized;
    }

    try {
        $quantitiesByLegacyId = [];
        foreach ($normalized['items'] as $normalizedItem) {
            $quantitiesByLegacyId[$normalizedItem['id']] = $normalizedItem['quantity'];
        }

        $legacyIds = array_keys($quantitiesByLegacyId);
        $placeholders = implode(', ', array_fill(0, count($legacyIds), '?'));
        $productSql =
            'SELECT p.id, p.legacy_id, p.sku, p.name, p.price AS regular_price, p.stock_quantity,
                    CASE
                        WHEN ps.id IS NOT NULL THEN ps.sale_price
                        ELSE p.price
                    END AS effective_price,
                    (SELECT pi.image_path
                     FROM product_images pi
                     WHERE pi.product_id = p.id
                     ORDER BY pi.is_primary DESC, pi.sort_order ASC, pi.id ASC
                     LIMIT 1) AS image
             FROM products p
             LEFT JOIN product_sales ps
                ON ps.product_id = p.id
               AND ps.is_active = 1
               AND ps.sale_price < p.price
               AND (ps.starts_at IS NULL OR ps.starts_at <= NOW())
               AND (ps.ends_at IS NULL OR ps.ends_at >= NOW())
             WHERE p.status = \'active\' AND p.legacy_id IN (' . $placeholders . ')
             ORDER BY p.id ASC';
        if ($lockProducts) {
            $productSql .= ' FOR UPDATE';
        }

        $productStatement = $db->prepare($productSql);
        $productStatement->execute($legacyIds);
        $productRows = $productStatement->fetchAll();
        if (count($productRows) !== count($legacyIds)) {
            return [
                'ok' => false,
                'code' => 'product_unavailable',
                'error' => 'One or more products are unavailable.',
            ];
        }

        $items = [];
        $subtotalCents = 0;
        foreach ($productRows as $productRow) {
            $legacyId = (string) $productRow['legacy_id'];
            $quantity = $quantitiesByLegacyId[$legacyId];
            $unitPriceCents = moneyToCents((string) $productRow['effective_price']);
            $lineTotalCents = $unitPriceCents * $quantity;
            $subtotalCents += $lineTotalCents;
            $items[] = [
                'legacy_id' => $legacyId,
                'sku' => (string) $productRow['sku'],
                'name' => (string) $productRow['name'],
                'image' => $productRow['image'] === null ? null : (string) $productRow['image'],
                'unit_price' => centsToMoney($unitPriceCents),
                'quantity' => $quantity,
                'line_total' => centsToMoney($lineTotalCents),
                'stock_available' => (int) $productRow['stock_quantity'] >= $quantity,
            ];
        }

        $shippingStatement = $db->prepare(
            "SELECT code, name, fee, estimated_days_min, estimated_days_max
             FROM shipping_methods
             WHERE is_active = 1 AND code IN (?, ?)
             ORDER BY CASE code WHEN 'standard' THEN 1 WHEN 'express' THEN 2 ELSE 3 END"
        );
        $shippingStatement->execute(['standard', 'express']);
        $shippingMethods = [];
        $shippingByCode = [];
        foreach ($shippingStatement->fetchAll() as $shippingRow) {
            $fee = centsToMoney(moneyToCents((string) $shippingRow['fee']));
            $method = [
                'code' => (string) $shippingRow['code'],
                'name' => (string) $shippingRow['name'],
                'fee' => $fee,
                'estimated_days_min' => $shippingRow['estimated_days_min'] === null
                    ? null
                    : (int) $shippingRow['estimated_days_min'],
                'estimated_days_max' => $shippingRow['estimated_days_max'] === null
                    ? null
                    : (int) $shippingRow['estimated_days_max'],
            ];
            $shippingMethods[] = $method;
            $shippingByCode[$method['code']] = $method;
        }

        $selectedShippingCode = trim($shippingCode);
        if (!in_array($selectedShippingCode, ['standard', 'express'], true)
            || !isset($shippingByCode[$selectedShippingCode])) {
            return [
                'ok' => false,
                'code' => 'invalid_shipping',
                'error' => 'Please select an available shipping method.',
            ];
        }

        $selectedShipping = $shippingByCode[$selectedShippingCode];
        $shippingCents = moneyToCents($selectedShipping['fee']);
        $discountCents = 0;
        $promotionSummary = null;
        $normalizedPromotionCode = $promotionCode === null ? '' : strtoupper(trim($promotionCode));

        if ($normalizedPromotionCode !== '') {
            $promotionSql =
                'SELECT code, discount_type, discount_value, minimum_order_amount, starts_at, ends_at,
                        usage_limit, is_active, NOW() AS database_now
                 FROM promotions
                 WHERE code = ?
                 LIMIT 1';
            if ($lockProducts) {
                $promotionSql .= ' FOR UPDATE';
            }

            $promotionStatement = $db->prepare($promotionSql);
            $promotionStatement->execute([$normalizedPromotionCode]);
            $promotion = $promotionStatement->fetch();
            if (!$promotion) {
                return [
                    'ok' => false,
                    'code' => 'invalid_promotion',
                    'error' => 'This promotion code is not valid.',
                ];
            }

            $promotionType = (string) $promotion['discount_type'];
            $databaseNow = (string) $promotion['database_now'];
            if ((int) $promotion['is_active'] !== 1
                || !in_array($promotionType, ['percent', 'flat', 'shipping'], true)
                || ($promotion['starts_at'] !== null && (string) $promotion['starts_at'] > $databaseNow)
                || ($promotion['ends_at'] !== null && (string) $promotion['ends_at'] < $databaseNow)) {
                return [
                    'ok' => false,
                    'code' => 'invalid_promotion',
                    'error' => 'This promotion code is not currently available.',
                ];
            }

            try {
                $promotionValue = moneyToCents((string) $promotion['discount_value']);
                $minimumCents = $promotion['minimum_order_amount'] === null
                    ? null
                    : moneyToCents((string) $promotion['minimum_order_amount']);
            } catch (InvalidArgumentException) {
                return [
                    'ok' => false,
                    'code' => 'invalid_promotion',
                    'error' => 'This promotion code is not valid.',
                ];
            }

            if ($minimumCents !== null && $subtotalCents < $minimumCents) {
                return [
                    'ok' => false,
                    'code' => 'invalid_promotion',
                    'error' => 'Your order does not meet this promotion minimum.',
                ];
            }

            if ($promotion['usage_limit'] !== null) {
                $usageLimit = (int) $promotion['usage_limit'];
                if ($usageLimit < 0) {
                    return [
                        'ok' => false,
                        'code' => 'invalid_promotion',
                        'error' => 'This promotion code is not valid.',
                    ];
                }

                if ($lockProducts) {
                    $usageStatement = $db->prepare(
                        "SELECT id
                         FROM orders
                         WHERE promotion_code = ? AND status <> 'cancelled'
                         ORDER BY id ASC
                         FOR UPDATE"
                    );
                    $usageStatement->execute([(string) $promotion['code']]);
                    $usageCount = 0;
                    while ($usageStatement->fetchColumn() !== false) {
                        $usageCount++;
                    }
                } else {
                    $usageStatement = $db->prepare(
                        "SELECT COUNT(*) FROM orders WHERE promotion_code = ? AND status <> 'cancelled'"
                    );
                    $usageStatement->execute([(string) $promotion['code']]);
                    $usageCount = (int) $usageStatement->fetchColumn();
                }

                if ($usageCount >= $usageLimit) {
                    return [
                        'ok' => false,
                        'code' => 'invalid_promotion',
                        'error' => 'This promotion has reached its usage limit.',
                    ];
                }
            }

            if ($promotionType === 'percent') {
                if ($promotionValue > 10000) {
                    return [
                        'ok' => false,
                        'code' => 'invalid_promotion',
                        'error' => 'This promotion code is not valid.',
                    ];
                }
                $discountCents = intdiv(($subtotalCents * $promotionValue) + 5000, 10000);
            } elseif ($promotionType === 'flat') {
                $discountCents = $promotionValue;
            } else {
                $shippingCents = 0;
            }

            $discountCents = min($discountCents, $subtotalCents);
            $promotionSummary = [
                'code' => strtoupper((string) $promotion['code']),
                'type' => $promotionType,
                'discount' => centsToMoney($discountCents),
            ];
        }

        $taxableCents = max(0, $subtotalCents - $discountCents);
        $taxCents = intdiv(($taxableCents * 800) + 5000, 10000);

        return [
            'ok' => true,
            'items' => $items,
            'shipping_methods' => $shippingMethods,
            'shipping' => $selectedShipping,
            'promotion' => $promotionSummary,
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
    } catch (Throwable) {
        return [
            'ok' => false,
            'code' => 'quote_failed',
            'error' => 'The checkout quote could not be calculated. Please try again.',
        ];
    }
}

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

function checkoutOrderFailure(string $code, string $error): array {
    return ['ok' => false, 'error' => $error, 'code' => $code];
}

function rollbackCheckoutOrder(PDO $db, string $code, string $error): array {
    if ($db->inTransaction()) {
        $db->rollBack();
    }

    return checkoutOrderFailure($code, $error);
}

function newCheckoutOrderNumber(): string {
    return 'LMN-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
}

function isOrderNumberCollision(PDOException $exception): bool {
    return $exception->getCode() === '23000'
        && isset($exception->errorInfo[1])
        && (int) $exception->errorInfo[1] === 1062;
}

function placeOrder(PDO $db, int $userId, array $input, string $sessionToken): array {
    if ($db->inTransaction()) {
        return checkoutOrderFailure(
            'transaction_conflict',
            'Checkout cannot start while another transaction is active.'
        );
    }

    $submittedToken = is_string($input['checkout_token'] ?? null)
        ? $input['checkout_token']
        : null;
    if (!verifyCheckoutToken($submittedToken, $sessionToken)) {
        return checkoutOrderFailure(
            'invalid_checkout_token',
            'This checkout session is no longer valid. Please try again.'
        );
    }

    $addressId = $input['address_id'] ?? null;
    if (!is_int($addressId) || $addressId <= 0) {
        return checkoutOrderFailure(
            'address_unavailable',
            'Please select an available delivery address.'
        );
    }

    $paymentMethod = $input['payment_method'] ?? null;
    if (!is_string($paymentMethod) || !in_array($paymentMethod, ['cod', 'bank_transfer'], true)) {
        return checkoutOrderFailure(
            'invalid_payment_method',
            'Please select an available payment method.'
        );
    }

    $rawItems = is_array($input['items'] ?? null) ? $input['items'] : [];
    $shippingCode = is_string($input['shipping_code'] ?? null) ? $input['shipping_code'] : '';
    $rawPromotionCode = $input['promotion_code'] ?? null;
    if ($rawPromotionCode !== null && !is_string($rawPromotionCode)) {
        return checkoutOrderFailure('invalid_promotion', 'This promotion code is not valid.');
    }
    $promotionCode = $rawPromotionCode;

    $transactionStarted = false;
    try {
        if (!$db->beginTransaction()) {
            throw new RuntimeException('Checkout transaction could not be started.');
        }
        $transactionStarted = true;

        $userStatement = $db->prepare(
            "SELECT id
             FROM users
             WHERE id = ? AND status = 'active' AND profile_completed = 1
             LIMIT 1
             FOR UPDATE"
        );
        $userStatement->execute([$userId]);
        if (!$userStatement->fetch()) {
            return rollbackCheckoutOrder(
                $db,
                'account_unavailable',
                'Your account is not available for checkout.'
            );
        }

        $normalized = normalizeCheckoutCart($rawItems);
        if (!$normalized['ok']) {
            return rollbackCheckoutOrder($db, (string) $normalized['code'], (string) $normalized['error']);
        }

        $quote = quoteCheckout($db, $rawItems, $shippingCode, $promotionCode, true);
        if (!$quote['ok']) {
            return rollbackCheckoutOrder($db, (string) $quote['code'], (string) $quote['error']);
        }

        foreach ($quote['items'] as $quotedItem) {
            if (!$quotedItem['stock_available']) {
                return rollbackCheckoutOrder(
                    $db,
                    'insufficient_stock',
                    'One or more products no longer have enough stock.'
                );
            }
        }

        $addressStatement = $db->prepare(
            'SELECT id, recipient_name, phone, country_code, province_name, district_name,
                    ward_name, address_line, postal_code
             FROM addresses
             WHERE id = ? AND user_id = ? AND deleted_at IS NULL
             LIMIT 1
             FOR UPDATE'
        );
        $addressStatement->execute([$addressId, $userId]);
        $address = $addressStatement->fetch();
        if (!$address) {
            return rollbackCheckoutOrder(
                $db,
                'address_unavailable',
                'Please select an available delivery address.'
            );
        }

        $shippingStatement = $db->prepare(
            'SELECT id FROM shipping_methods WHERE code = ? AND is_active = 1 LIMIT 1'
        );
        $shippingStatement->execute([(string) $quote['shipping']['code']]);
        $shippingMethodId = $shippingStatement->fetchColumn();
        if ($shippingMethodId === false) {
            return rollbackCheckoutOrder(
                $db,
                'invalid_shipping',
                'Please select an available shipping method.'
            );
        }

        $orderInsert = $db->prepare(
            "INSERT INTO orders (
                order_number, user_id, status, shipping_method_id, currency,
                subtotal_amount, discount_amount, shipping_amount, tax_rate,
                tax_amount, total_amount, promotion_code, promotion_discount_amount, placed_at
             ) VALUES (?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())"
        );
        $orderId = 0;
        $orderNumber = '';
        for ($attempt = 0; $attempt < 3; $attempt++) {
            $orderNumber = newCheckoutOrderNumber();
            try {
                $orderInsert->execute([
                    $orderNumber,
                    $userId,
                    (int) $shippingMethodId,
                    (string) $quote['totals']['currency'],
                    (string) $quote['totals']['subtotal'],
                    (string) $quote['totals']['discount'],
                    (string) $quote['totals']['shipping'],
                    (string) $quote['totals']['tax_rate'],
                    (string) $quote['totals']['tax'],
                    (string) $quote['totals']['total'],
                    $quote['promotion'] === null ? null : (string) $quote['promotion']['code'],
                    (string) $quote['totals']['discount'],
                ]);
                $orderId = (int) $db->lastInsertId();
                break;
            } catch (PDOException $exception) {
                if (!isOrderNumberCollision($exception) || $attempt === 2) {
                    throw $exception;
                }
            }
        }
        if ($orderId <= 0) {
            throw new RuntimeException('Order insert did not return an id.');
        }

        $addressInsert = $db->prepare(
            'INSERT INTO order_shipping_addresses (
                order_id, source_address_id, recipient_name, phone, country_code,
                province_name, district_name, ward_name, address_line, postal_code
             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $addressInsert->execute([
            $orderId,
            (int) $address['id'],
            (string) $address['recipient_name'],
            (string) $address['phone'],
            (string) $address['country_code'],
            (string) $address['province_name'],
            (string) $address['district_name'],
            (string) $address['ward_name'],
            (string) $address['address_line'],
            $address['postal_code'] === null ? null : (string) $address['postal_code'],
        ]);

        $productIdStatement = $db->prepare('SELECT id FROM products WHERE legacy_id = ? LIMIT 1');
        $itemInsert = $db->prepare(
            'INSERT INTO order_items (
                order_id, product_id, product_sku, product_name, image_path,
                unit_price, quantity, line_total
             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stockUpdate = $db->prepare(
            'UPDATE products
             SET stock_quantity = stock_quantity - ?
             WHERE id = ? AND stock_quantity >= ?'
        );
        $movementInsert = $db->prepare(
            'INSERT INTO inventory_movements (
                product_id, order_item_id, movement_type, quantity_delta, note
             ) VALUES (?, ?, ?, ?, ?)'
        );

        foreach ($quote['items'] as $quotedItem) {
            $productIdStatement->execute([(string) $quotedItem['legacy_id']]);
            $productId = $productIdStatement->fetchColumn();
            if ($productId === false) {
                throw new RuntimeException('Locked product could not be resolved.');
            }

            $quantity = (int) $quotedItem['quantity'];
            $itemInsert->execute([
                $orderId,
                (int) $productId,
                (string) $quotedItem['sku'],
                (string) $quotedItem['name'],
                $quotedItem['image'] === null ? null : (string) $quotedItem['image'],
                (string) $quotedItem['unit_price'],
                $quantity,
                (string) $quotedItem['line_total'],
            ]);
            $orderItemId = (int) $db->lastInsertId();

            $stockUpdate->execute([$quantity, (int) $productId, $quantity]);
            if ($stockUpdate->rowCount() !== 1) {
                return rollbackCheckoutOrder(
                    $db,
                    'insufficient_stock',
                    'One or more products no longer have enough stock.'
                );
            }

            $movementInsert->execute([
                (int) $productId,
                $orderItemId,
                'order_placed',
                -$quantity,
                'Order ' . $orderNumber,
            ]);
        }

        $paymentInsert = $db->prepare(
            "INSERT INTO payments (order_id, method, status, amount)
             VALUES (?, ?, 'pending', ?)"
        );
        $paymentInsert->execute([$orderId, $paymentMethod, (string) $quote['totals']['total']]);

        $historyInsert = $db->prepare(
            "INSERT INTO order_status_histories (order_id, status, note, changed_by_user_id)
             VALUES (?, 'pending', ?, ?)"
        );
        $historyInsert->execute([$orderId, 'Order placed.', $userId]);

        $db->commit();
        $transactionStarted = false;

        if (session_status() === PHP_SESSION_ACTIVE
            && isset($_SESSION['checkout_token'])
            && is_string($_SESSION['checkout_token'])
            && $_SESSION['checkout_token'] !== ''
            && hash_equals($sessionToken, $_SESSION['checkout_token'])) {
            unset($_SESSION['checkout_token']);
        }

        return ['ok' => true, 'order_id' => $orderId, 'order_number' => $orderNumber];
    } catch (Throwable) {
        if ($transactionStarted && $db->inTransaction()) {
            try {
                $db->rollBack();
            } catch (Throwable) {
            }
        }

        return checkoutOrderFailure(
            'order_failed',
            'Your order could not be placed. Please try again.'
        );
    }
}
