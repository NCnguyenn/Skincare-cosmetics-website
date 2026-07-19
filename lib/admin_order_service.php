<?php
declare(strict_types=1);

require_once __DIR__ . '/admin_audit_service.php';
require_once __DIR__ . '/admin_status.php';

function adminListOrders(PDO $db, array $filters, int $page = 1, int $perPage = 20): array {
    $page = max(1, $page);
    $perPage = max(1, min(100, $perPage));
    $where = [];
    $parameters = [];
    $search = trim((string) ($filters['search'] ?? ''));
    if ($search !== '') {
        $where[] = '(o.order_number LIKE ? OR u.email LIKE ? OR u.full_name LIKE ?)';
        $term = '%' . $search . '%';
        array_push($parameters, $term, $term, $term);
    }
    $status = trim((string) ($filters['status'] ?? ''));
    if (array_key_exists($status, adminAllowedOrderTransitions())) {
        $where[] = 'o.status = ?';
        $parameters[] = $status;
    }
    $whereSql = $where === [] ? '' : ' WHERE ' . implode(' AND ', $where);

    $count = $db->prepare('SELECT COUNT(*) FROM orders o JOIN users u ON u.id = o.user_id' . $whereSql);
    $count->execute($parameters);
    $total = (int) $count->fetchColumn();
    $offset = ($page - 1) * $perPage;

    $statement = $db->prepare(
        'SELECT o.id, o.order_number, o.status, o.currency, o.total_amount, o.placed_at, o.created_at,
                u.id AS customer_id, u.full_name AS customer_name, u.email AS customer_email,
                (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count,
                p.status AS payment_status, p.method AS payment_method
         FROM orders o
         JOIN users u ON u.id = o.user_id
         LEFT JOIN payments p ON p.id = (
             SELECT p2.id FROM payments p2 WHERE p2.order_id = o.id ORDER BY p2.created_at DESC, p2.id DESC LIMIT 1
         )' . $whereSql . '
         ORDER BY COALESCE(o.placed_at, o.created_at) DESC, o.id DESC
         LIMIT ? OFFSET ?'
    );
    $position = 1;
    foreach ($parameters as $value) $statement->bindValue($position++, $value, PDO::PARAM_STR);
    $statement->bindValue($position++, $perPage, PDO::PARAM_INT);
    $statement->bindValue($position, $offset, PDO::PARAM_INT);
    $statement->execute();
    $items = array_map(static fn (array $row): array => [
        'id' => (int) $row['id'],
        'order_number' => (string) $row['order_number'],
        'status' => (string) $row['status'],
        'currency' => (string) $row['currency'],
        'total' => (string) $row['total_amount'],
        'placed_at' => $row['placed_at'] === null ? null : (string) $row['placed_at'],
        'created_at' => $row['created_at'] === null ? null : (string) $row['created_at'],
        'customer_id' => (int) $row['customer_id'],
        'customer_name' => (string) ($row['customer_name'] ?? ''),
        'customer_email' => (string) $row['customer_email'],
        'item_count' => (int) $row['item_count'],
        'payment_method' => $row['payment_method'] === null ? null : (string) $row['payment_method'],
        'payment_status' => $row['payment_status'] === null ? null : (string) $row['payment_status'],
    ], $statement->fetchAll());
    return ['ok' => true, 'items' => $items, 'pagination' => [
        'page' => $page, 'per_page' => $perPage, 'total_items' => $total,
        'total_pages' => max(1, (int) ceil($total / $perPage)),
    ]];
}

function adminFindOrder(PDO $db, string $orderNumber): array {
    $statement = $db->prepare(
        'SELECT o.*, u.full_name AS customer_name, u.email AS customer_email, u.phone AS customer_phone,
                sm.code AS shipping_method_code, sm.name AS shipping_method_name
         FROM orders o
         JOIN users u ON u.id = o.user_id
         LEFT JOIN shipping_methods sm ON sm.id = o.shipping_method_id
         WHERE o.order_number = ? LIMIT 1'
    );
    $statement->execute([trim($orderNumber)]);
    $row = $statement->fetch();
    if (!$row) return ['ok' => false, 'code' => 'not_found', 'error' => 'Order not found.'];
    $orderId = (int) $row['id'];

    $itemStatement = $db->prepare(
        'SELECT id, product_id, product_sku, product_name, image_path, unit_price, quantity, line_total, created_at
         FROM order_items WHERE order_id = ? ORDER BY id ASC'
    );
    $itemStatement->execute([$orderId]);
    $items = array_map(static fn (array $item): array => [
        'id' => (int) $item['id'],
        'product_id' => $item['product_id'] === null ? null : (int) $item['product_id'],
        'product_sku' => (string) $item['product_sku'],
        'product_name' => (string) $item['product_name'],
        'image_path' => $item['image_path'] === null ? null : (string) $item['image_path'],
        'unit_price' => (string) $item['unit_price'],
        'quantity' => (int) $item['quantity'],
        'line_total' => (string) $item['line_total'],
        'created_at' => $item['created_at'] === null ? null : (string) $item['created_at'],
    ], $itemStatement->fetchAll());

    $addressStatement = $db->prepare('SELECT id, source_address_id, recipient_name, phone, country_code, province_name, district_name, ward_name, address_line, postal_code, created_at FROM order_shipping_addresses WHERE order_id = ? LIMIT 1');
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

    $paymentStatement = $db->prepare('SELECT id, method, status, amount, reference_code, paid_at, created_at, updated_at FROM payments WHERE order_id = ? ORDER BY created_at DESC, id DESC LIMIT 1');
    $paymentStatement->execute([$orderId]);
    $paymentRow = $paymentStatement->fetch();
    $payment = $paymentRow ? [
        'id' => (int) $paymentRow['id'], 'method' => (string) $paymentRow['method'], 'status' => (string) $paymentRow['status'],
        'amount' => (string) $paymentRow['amount'], 'reference_code' => $paymentRow['reference_code'] === null ? null : (string) $paymentRow['reference_code'],
        'paid_at' => $paymentRow['paid_at'] === null ? null : (string) $paymentRow['paid_at'],
        'created_at' => $paymentRow['created_at'] === null ? null : (string) $paymentRow['created_at'],
        'updated_at' => $paymentRow['updated_at'] === null ? null : (string) $paymentRow['updated_at'],
    ] : null;

    $historyStatement = $db->prepare('SELECT id, status, note, changed_by_user_id, created_at FROM order_status_histories WHERE order_id = ? ORDER BY created_at ASC, id ASC');
    $historyStatement->execute([$orderId]);
    $histories = array_map(static fn (array $history): array => [
        'id' => (int) $history['id'], 'status' => (string) $history['status'], 'note' => $history['note'] === null ? null : (string) $history['note'],
        'changed_by_user_id' => $history['changed_by_user_id'] === null ? null : (int) $history['changed_by_user_id'],
        'created_at' => $history['created_at'] === null ? null : (string) $history['created_at'],
    ], $historyStatement->fetchAll());

    return ['ok' => true, 'order' => [
        'id' => $orderId, 'order_number' => (string) $row['order_number'], 'user_id' => (int) $row['user_id'],
        'customer' => ['id' => (int) $row['user_id'], 'name' => (string) ($row['customer_name'] ?? ''), 'email' => (string) $row['customer_email'], 'phone' => $row['customer_phone'] === null ? null : (string) $row['customer_phone']],
        'status' => (string) $row['status'], 'currency' => (string) $row['currency'],
        'placed_at' => $row['placed_at'] === null ? null : (string) $row['placed_at'], 'created_at' => $row['created_at'] === null ? null : (string) $row['created_at'], 'updated_at' => $row['updated_at'] === null ? null : (string) $row['updated_at'],
        'shipping_method' => $row['shipping_method_code'] === null ? null : ['code' => (string) $row['shipping_method_code'], 'name' => (string) $row['shipping_method_name']],
        'totals' => ['subtotal' => (string) $row['subtotal_amount'], 'discount' => (string) $row['discount_amount'], 'shipping' => (string) $row['shipping_amount'], 'tax_rate' => (string) $row['tax_rate'], 'tax' => (string) $row['tax_amount'], 'total' => (string) $row['total_amount']],
        'promotion' => $row['promotion_code'] === null ? null : ['code' => (string) $row['promotion_code'], 'discount_amount' => (string) $row['promotion_discount_amount']],
        'items' => $items, 'shipping_address' => $shippingAddress, 'payment' => $payment, 'histories' => $histories,
    ]];
}

function adminTransitionOrder(PDO $db, string $orderNumber, string $toStatus, ?string $note, int $actorUserId): array {
    $toStatus = trim($toStatus);
    if (!array_key_exists($toStatus, adminAllowedOrderTransitions())) return ['ok' => false, 'code' => 'invalid_status', 'error' => 'Unknown order status.'];
    $ownsTransaction = !$db->inTransaction();
    if ($ownsTransaction) $db->beginTransaction();
    try {
        $statement = $db->prepare('SELECT * FROM orders WHERE order_number = ? LIMIT 1 FOR UPDATE');
        $statement->execute([trim($orderNumber)]);
        $before = $statement->fetch();
        if (!$before) {
            if ($ownsTransaction) $db->rollBack();
            return ['ok' => false, 'code' => 'not_found', 'error' => 'Order not found.'];
        }
        $fromStatus = (string) $before['status'];
        if (!adminCanTransitionOrder($fromStatus, $toStatus)) {
            if ($ownsTransaction) $db->rollBack();
            return ['ok' => false, 'code' => 'invalid_transition', 'error' => "Cannot change order from {$fromStatus} to {$toStatus}."];
        }
        $db->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$toStatus, (int) $before['id']]);
        $db->prepare('INSERT INTO order_status_histories (order_id, status, note, changed_by_user_id) VALUES (?, ?, ?, ?)')->execute([(int) $before['id'], $toStatus, $note === null ? null : trim($note), $actorUserId]);
        $after = $before;
        $after['status'] = $toStatus;
        recordAdminAudit($db, $actorUserId, 'order.status_changed', 'order', (int) $before['id'], $before, $after);
        if ($ownsTransaction) $db->commit();
        return ['ok' => true, 'data' => ['order_number' => (string) $before['order_number'], 'from' => $fromStatus, 'to' => $toStatus]];
    } catch (Throwable $exception) {
        if ($ownsTransaction && $db->inTransaction()) $db->rollBack();
        throw $exception;
    }
}
