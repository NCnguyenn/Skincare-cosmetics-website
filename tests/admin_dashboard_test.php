<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function adminDashboardFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function adminDashboardAssert(bool $condition, string $message): void {
    if (!$condition) adminDashboardFail($message);
}

$servicePath = __DIR__ . '/../lib/admin_dashboard_service.php';
if (!is_file($servicePath)) adminDashboardFail('lib/admin_dashboard_service.php must exist.');
require_once $servicePath;

$db = getDB();
$token = strtoupper(bin2hex(random_bytes(4)));
$db->beginTransaction();
try {
    $userInsert = $db->prepare(
        "INSERT INTO users (email, password_hash, full_name, profile_completed, status)
         VALUES (?, ?, 'Dashboard Customer', 1, 'active')"
    );
    $userInsert->execute(["dashboard-{$token}@example.test", password_hash('Password123!', PASSWORD_DEFAULT)]);
    $userId = (int) $db->lastInsertId();

    $orderInsert = $db->prepare(
        "INSERT INTO orders
            (order_number, user_id, status, currency, subtotal_amount, total_amount, placed_at)
         VALUES (?, ?, ?, 'USD', ?, ?, ?)"
    );
    $orderInsert->execute(["DASH-PENDING-{$token}", $userId, 'pending', '100.00', '100.00', '2099-01-15 10:00:00']);
    $orderInsert->execute(["DASH-CANCELLED-{$token}", $userId, 'cancelled', '500.00', '500.00', '2099-01-15 11:00:00']);

    $product = $db->query("SELECT id, stock_quantity FROM products WHERE status = 'active' ORDER BY id LIMIT 1")->fetch();
    adminDashboardAssert(is_array($product), 'Dashboard test requires one active product.');
    $db->prepare('UPDATE products SET stock_quantity = 2 WHERE id = ?')->execute([(int) $product['id']]);

    $messageInsert = $db->prepare(
        "INSERT INTO contact_messages (name, email, subject, message, status, created_at)
         VALUES ('Future Reader', ?, 'Dashboard fixture', 'Test message', 'new', '2099-01-15 12:00:00')"
    );
    $messageInsert->execute(["message-{$token}@example.test"]);

    $summary = adminDashboardSummary(
        $db,
        new DateTimeImmutable('2099-01-15 00:00:00'),
        new DateTimeImmutable('2099-01-16 00:00:00')
    );

    adminDashboardAssert(($summary['ok'] ?? false) === true, 'Dashboard summary must succeed.');
    adminDashboardAssert(($summary['revenue']['gross'] ?? null) === '100.00', 'Cancelled orders must be excluded from dashboard revenue.');
    adminDashboardAssert(($summary['orders_by_status']['pending'] ?? 0) === 1, 'Dashboard must count pending orders.');
    adminDashboardAssert(($summary['orders_by_status']['cancelled'] ?? 0) === 1, 'Dashboard must count cancelled orders.');
    adminDashboardAssert(in_array((int) $product['id'], array_column($summary['low_stock'], 'id'), true), 'Dashboard must include low-stock active products.');
    adminDashboardAssert(in_array("DASH-CANCELLED-{$token}", array_column($summary['recent_orders'], 'order_number'), true), 'Dashboard must return recent orders in the date range.');
    adminDashboardAssert(($summary['recent_messages'][0]['subject'] ?? '') === 'Dashboard fixture', 'Dashboard must return recent contact messages.');

    echo "PASS Admin dashboard aggregate contract\n";
} finally {
    $db->rollBack();
}
