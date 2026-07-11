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
            'SELECT p.id, p.legacy_id, p.sku, p.name, p.price, p.stock_quantity,
                    (SELECT pi.image_path
                     FROM product_images pi
                     WHERE pi.product_id = p.id
                     ORDER BY pi.is_primary DESC, pi.sort_order ASC, pi.id ASC
                     LIMIT 1) AS image
             FROM products p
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
            $unitPriceCents = moneyToCents((string) $productRow['price']);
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
            $promotionStatement = $db->prepare(
                'SELECT code, discount_type, discount_value, minimum_order_amount, starts_at, ends_at,
                        usage_limit, is_active, NOW() AS database_now
                 FROM promotions
                 WHERE code = ?
                 LIMIT 1'
            );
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

                $usageStatement = $db->prepare(
                    "SELECT COUNT(*) FROM orders WHERE promotion_code = ? AND status <> 'cancelled'"
                );
                $usageStatement->execute([(string) $promotion['code']]);
                if ((int) $usageStatement->fetchColumn() >= $usageLimit) {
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
