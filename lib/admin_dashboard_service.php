<?php
declare(strict_types=1);

function adminDashboardSummary(PDO $db, DateTimeImmutable $from, DateTimeImmutable $to): array {
    if ($from >= $to) {
        return ['ok' => false, 'code' => 'invalid_date_range', 'error' => 'The dashboard date range is invalid.'];
    }

    $fromValue = $from->format('Y-m-d H:i:s');
    $toValue = $to->format('Y-m-d H:i:s');

    $revenueStatement = $db->prepare(
        "SELECT COALESCE(SUM(total_amount), 0.00) AS gross,
                COUNT(*) AS order_count
         FROM orders
         WHERE placed_at >= ? AND placed_at < ? AND status <> 'cancelled'"
    );
    $revenueStatement->execute([$fromValue, $toValue]);
    $revenueRow = $revenueStatement->fetch();

    $statusStatement = $db->prepare(
        'SELECT status, COUNT(*) AS total
         FROM orders
         WHERE placed_at >= ? AND placed_at < ?
         GROUP BY status'
    );
    $statusStatement->execute([$fromValue, $toValue]);
    $ordersByStatus = [];
    foreach ($statusStatement->fetchAll() as $row) {
        $ordersByStatus[(string) $row['status']] = (int) $row['total'];
    }

    $lowStock = array_map(static fn (array $row): array => [
        'id' => (int) $row['id'],
        'legacy_id' => (string) $row['legacy_id'],
        'sku' => (string) $row['sku'],
        'name' => (string) $row['name'],
        'stock_quantity' => (int) $row['stock_quantity'],
    ], $db->query(
        "SELECT id, legacy_id, sku, name, stock_quantity
         FROM products
         WHERE status = 'active' AND stock_quantity <= 5
         ORDER BY stock_quantity ASC, name ASC
         LIMIT 12"
    )->fetchAll());

    $catalogRows = $db->query('SELECT status, COUNT(*) AS total FROM products GROUP BY status')->fetchAll();
    $catalog = ['active' => 0, 'inactive' => 0];
    foreach ($catalogRows as $row) {
        $catalog[(string) $row['status']] = (int) $row['total'];
    }

    $recentOrderStatement = $db->prepare(
        'SELECT o.order_number, o.status, o.currency, o.total_amount, o.placed_at,
                u.full_name AS customer_name, u.email AS customer_email
         FROM orders o
         JOIN users u ON u.id = o.user_id
         WHERE o.placed_at >= ? AND o.placed_at < ?
         ORDER BY o.placed_at DESC, o.id DESC
         LIMIT 8'
    );
    $recentOrderStatement->execute([$fromValue, $toValue]);
    $recentOrders = array_map(static fn (array $row): array => [
        'order_number' => (string) $row['order_number'],
        'status' => (string) $row['status'],
        'currency' => (string) $row['currency'],
        'total' => (string) $row['total_amount'],
        'placed_at' => (string) $row['placed_at'],
        'customer_name' => $row['customer_name'] === null ? null : (string) $row['customer_name'],
        'customer_email' => (string) $row['customer_email'],
    ], $recentOrderStatement->fetchAll());

    $messageStatement = $db->prepare(
        'SELECT id, name, email, subject, status, created_at
         FROM contact_messages
         WHERE created_at >= ? AND created_at < ?
         ORDER BY created_at DESC, id DESC
         LIMIT 6'
    );
    $messageStatement->execute([$fromValue, $toValue]);
    $recentMessages = array_map(static fn (array $row): array => [
        'id' => (int) $row['id'],
        'name' => (string) $row['name'],
        'email' => (string) $row['email'],
        'subject' => (string) $row['subject'],
        'status' => (string) $row['status'],
        'created_at' => (string) $row['created_at'],
    ], $messageStatement->fetchAll());

    return [
        'ok' => true,
        'period' => ['from' => $fromValue, 'to' => $toValue],
        'revenue' => [
            'gross' => number_format((float) ($revenueRow['gross'] ?? 0), 2, '.', ''),
            'order_count' => (int) ($revenueRow['order_count'] ?? 0),
        ],
        'orders_by_status' => $ordersByStatus,
        'low_stock' => $lowStock,
        'catalog' => $catalog,
        'recent_orders' => $recentOrders,
        'recent_messages' => $recentMessages,
    ];
}
