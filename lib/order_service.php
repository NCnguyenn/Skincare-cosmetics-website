<?php
declare(strict_types=1);

function listUserOrders(PDO $db, int $userId, int $page = 1, int $perPage = 10): array {
    try {
    $page = max(1, $page);
    $perPage = max(1, min(50, $perPage));

    $countStatement = $db->prepare('SELECT COUNT(*) FROM orders o WHERE o.user_id = ?');
    $countStatement->execute([$userId]);
    $total = (int) $countStatement->fetchColumn();

    $offset = ($page - 1) * $perPage;
    $statement = $db->prepare(
        'SELECT o.id, o.order_number, o.placed_at, o.status, o.currency, o.total_amount,
                sm.code AS shipping_method_code, sm.name AS shipping_method_name,
                p.method AS payment_method, p.status AS payment_status,
                (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
         FROM orders o
         LEFT JOIN shipping_methods sm ON sm.id = o.shipping_method_id
         LEFT JOIN payments p ON p.id = (
             SELECT p2.id
             FROM payments p2
             WHERE p2.order_id = o.id
             ORDER BY p2.created_at DESC, p2.id DESC
             LIMIT 1
         )
         WHERE o.user_id = ?
         ORDER BY o.placed_at DESC, o.id DESC
         LIMIT ? OFFSET ?'
    );
    $statement->bindValue(1, $userId, PDO::PARAM_INT);
    $statement->bindValue(2, $perPage, PDO::PARAM_INT);
    $statement->bindValue(3, $offset, PDO::PARAM_INT);
    $statement->execute();

    $orders = [];
    foreach ($statement->fetchAll() as $row) {
        $orders[] = [
            'id' => (int) $row['id'],
            'order_number' => (string) $row['order_number'],
            'placed_at' => $row['placed_at'] === null ? null : (string) $row['placed_at'],
            'status' => (string) $row['status'],
            'currency' => (string) $row['currency'],
            'total' => (string) $row['total_amount'],
            'shipping_method' => $row['shipping_method_code'] === null ? null : [
                'code' => (string) $row['shipping_method_code'],
                'name' => (string) $row['shipping_method_name'],
            ],
            'payment' => $row['payment_method'] === null ? null : [
                'method' => (string) $row['payment_method'],
                'status' => (string) $row['payment_status'],
            ],
            'item_count' => (int) $row['item_count'],
        ];
    }

    return ['ok' => true, 'orders' => $orders, 'pagination' => [
        'page' => $page,
        'per_page' => $perPage,
        'total_items' => $total,
        'total_pages' => max(1, (int) ceil($total / $perPage)),
    ]];
    } catch (Throwable) {
        return ['ok' => false, 'code' => 'order_query_failed', 'error' => 'Unable to load orders.'];
    }
}

function findUserOrder(PDO $db, int $userId, string $orderNumber): array {
    try {
    $statement = $db->prepare(
        'SELECT o.id, o.order_number, o.status, o.currency, o.subtotal_amount,
                o.discount_amount, o.shipping_amount, o.tax_rate, o.tax_amount,
                o.total_amount, o.promotion_code, o.promotion_discount_amount,
                o.placed_at, o.created_at, o.updated_at,
                sm.code AS shipping_method_code, sm.name AS shipping_method_name
         FROM orders o
         LEFT JOIN shipping_methods sm ON sm.id = o.shipping_method_id
         WHERE o.order_number = ? AND o.user_id = ?
         LIMIT 1'
    );
    $statement->execute([$orderNumber, $userId]);
    $row = $statement->fetch();
    if (!$row) {
        return ['ok' => false, 'code' => 'not_found', 'error' => 'Order not found.'];
    }

    $orderId = (int) $row['id'];

    $itemStatement = $db->prepare(
        'SELECT id, product_id, product_sku, product_name, image_path, unit_price,
                quantity, line_total, created_at
         FROM order_items
         WHERE order_id = ?
         ORDER BY id ASC'
    );
    $itemStatement->execute([$orderId]);
    $items = array_map(static function (array $item): array {
        return [
            'id' => (int) $item['id'],
            'product_id' => $item['product_id'] === null ? null : (int) $item['product_id'],
            'product_sku' => (string) $item['product_sku'],
            'product_name' => (string) $item['product_name'],
            'image_path' => $item['image_path'] === null ? null : (string) $item['image_path'],
            'unit_price' => (string) $item['unit_price'],
            'quantity' => (int) $item['quantity'],
            'line_total' => (string) $item['line_total'],
            'created_at' => $item['created_at'] === null ? null : (string) $item['created_at'],
        ];
    }, $itemStatement->fetchAll());

    $addressStatement = $db->prepare(
        'SELECT id, source_address_id, recipient_name, phone, country_code, province_name,
                district_name, ward_name, address_line, postal_code, created_at
         FROM order_shipping_addresses
         WHERE order_id = ?
         LIMIT 1'
    );
    $addressStatement->execute([$orderId]);
    $addressRow = $addressStatement->fetch();
    $shippingAddress = $addressRow ? [
        'id' => (int) $addressRow['id'],
        'source_address_id' => $addressRow['source_address_id'] === null ? null : (int) $addressRow['source_address_id'],
        'recipient_name' => (string) $addressRow['recipient_name'],
        'phone' => (string) $addressRow['phone'],
        'country_code' => (string) $addressRow['country_code'],
        'province_name' => (string) $addressRow['province_name'],
        'district_name' => (string) $addressRow['district_name'],
        'ward_name' => (string) $addressRow['ward_name'],
        'address_line' => (string) $addressRow['address_line'],
        'postal_code' => $addressRow['postal_code'] === null ? null : (string) $addressRow['postal_code'],
        'created_at' => $addressRow['created_at'] === null ? null : (string) $addressRow['created_at'],
    ] : null;

    $paymentStatement = $db->prepare(
        'SELECT id, method, status, amount, reference_code, paid_at, created_at, updated_at
         FROM payments
         WHERE order_id = ?
         ORDER BY created_at DESC, id DESC
         LIMIT 1'
    );
    $paymentStatement->execute([$orderId]);
    $paymentRow = $paymentStatement->fetch();
    $payment = $paymentRow ? [
        'id' => (int) $paymentRow['id'],
        'method' => (string) $paymentRow['method'],
        'status' => (string) $paymentRow['status'],
        'amount' => (string) $paymentRow['amount'],
        'reference_code' => $paymentRow['reference_code'] === null ? null : (string) $paymentRow['reference_code'],
        'paid_at' => $paymentRow['paid_at'] === null ? null : (string) $paymentRow['paid_at'],
        'created_at' => $paymentRow['created_at'] === null ? null : (string) $paymentRow['created_at'],
        'updated_at' => $paymentRow['updated_at'] === null ? null : (string) $paymentRow['updated_at'],
    ] : null;

    $historyStatement = $db->prepare(
        'SELECT id, status, note, changed_by_user_id, created_at
         FROM order_status_histories
         WHERE order_id = ?
         ORDER BY created_at ASC, id ASC'
    );
    $historyStatement->execute([$orderId]);
    $histories = array_map(static function (array $history): array {
        return [
            'id' => (int) $history['id'],
            'status' => (string) $history['status'],
            'note' => $history['note'] === null ? null : (string) $history['note'],
            'changed_by_user_id' => $history['changed_by_user_id'] === null ? null : (int) $history['changed_by_user_id'],
            'created_at' => $history['created_at'] === null ? null : (string) $history['created_at'],
        ];
    }, $historyStatement->fetchAll());

    return ['ok' => true, 'order' => [
        'id' => $orderId,
        'order_number' => (string) $row['order_number'],
        'status' => (string) $row['status'],
        'currency' => (string) $row['currency'],
        'placed_at' => $row['placed_at'] === null ? null : (string) $row['placed_at'],
        'created_at' => $row['created_at'] === null ? null : (string) $row['created_at'],
        'updated_at' => $row['updated_at'] === null ? null : (string) $row['updated_at'],
        'shipping_method' => $row['shipping_method_code'] === null ? null : [
            'code' => (string) $row['shipping_method_code'],
            'name' => (string) $row['shipping_method_name'],
        ],
        'totals' => [
            'subtotal' => (string) $row['subtotal_amount'],
            'discount' => (string) $row['discount_amount'],
            'shipping' => (string) $row['shipping_amount'],
            'tax_rate' => (string) $row['tax_rate'],
            'tax' => (string) $row['tax_amount'],
            'total' => (string) $row['total_amount'],
        ],
        'promotion' => $row['promotion_code'] === null ? null : [
            'code' => (string) $row['promotion_code'],
            'discount_amount' => (string) $row['promotion_discount_amount'],
        ],
        'items' => $items,
        'shipping_address' => $shippingAddress,
        'payment' => $payment,
        'histories' => $histories,
    ]];
    } catch (Throwable) {
        return ['ok' => false, 'code' => 'order_query_failed', 'error' => 'Unable to load orders.'];
    }
}
