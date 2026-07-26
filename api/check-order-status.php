<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';

header('Content-Type: application/json; charset=utf-8');

$userId = requireAuthenticatedUser();

$orderNumber = trim((string) ($_GET['order'] ?? ''));
if ($orderNumber === '') {
    http_response_code(400);
    echo json_encode([
        'ok' => false,
        'error' => 'Order number is required.'
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

try {
    $db = getDB();
    $stmt = $db->prepare(
        'SELECT o.id, o.status AS order_status, o.updated_at, p.status AS payment_status
         FROM orders o
         LEFT JOIN payments p ON p.id = (
             SELECT p2.id
             FROM payments p2
             WHERE p2.order_id = o.id
             ORDER BY p2.created_at DESC, p2.id DESC
             LIMIT 1
         )
         WHERE o.order_number = ? AND o.user_id = ?
         LIMIT 1'
    );
    $stmt->execute([$orderNumber, $userId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        http_response_code(404);
        echo json_encode([
            'ok' => false,
            'error' => 'Order not found.'
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    $orderStatus = (string) $row['order_status'];
    $paymentStatus = (string) ($row['payment_status'] ?? 'pending');
    $updatedAt = $row['updated_at'] === null ? null : (string) $row['updated_at'];

    echo json_encode([
        'ok' => true,
        'paid' => ($paymentStatus === 'paid'),
        'status' => $orderStatus,
        'payment_status' => $paymentStatus,
        'updated_at' => $updatedAt,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Database query failed.'
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
