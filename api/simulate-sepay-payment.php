<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';

header('Content-Type: application/json; charset=utf-8');

$userId = requireAuthenticatedUser();

$input = $_POST;
if (empty($input)) {
    $rawBody = file_get_contents('php://input');
    if (is_string($rawBody) && $rawBody !== '') {
        $json = json_decode($rawBody, true);
        if (is_array($json)) {
            $input = $json;
        }
    }
}

$csrfToken = is_string($input['csrf_token'] ?? null)
    ? $input['csrf_token']
    : ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);

if (!verifyCsrfToken($csrfToken)) {
    http_response_code(403);
    echo json_encode([
        'ok' => false,
        'message' => 'CSRF token không hợp lệ hoặc đã hết hạn.'
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$orderNumber = trim((string) ($input['order_number'] ?? ''));
if ($orderNumber === '') {
    http_response_code(400);
    echo json_encode([
        'ok' => false,
        'message' => 'Vui lòng cung cấp mã đơn hàng.'
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

try {
    $db = getDB();

    $stmt = $db->prepare(
        'SELECT o.id, o.status AS order_status, o.total_amount, p.id AS payment_id, p.status AS payment_status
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
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        http_response_code(404);
        echo json_encode([
            'ok' => false,
            'message' => 'Không tìm thấy đơn hàng trong hệ thống.'
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    $orderId = (int) $order['id'];
    $paymentStatus = (string) ($order['payment_status'] ?? 'pending');
    $paymentId = $order['payment_id'] !== null ? (int) $order['payment_id'] : 0;
    $orderTotalAmount = (string) $order['total_amount'];

    if ($paymentStatus === 'paid') {
        echo json_encode([
            'ok' => true,
            'message' => 'Đơn hàng đã được thanh toán trước đó.'
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    $db->beginTransaction();

    $referenceCode = 'DEMO-' . time();

    if ($paymentId > 0) {
        $updatePayment = $db->prepare(
            "UPDATE payments
             SET status = 'paid', reference_code = ?, paid_at = NOW(), updated_at = NOW()
             WHERE id = ?"
        );
        $updatePayment->execute([$referenceCode, $paymentId]);
    } else {
        $insertPayment = $db->prepare(
            "INSERT INTO payments (order_id, method, status, amount, reference_code, paid_at, created_at, updated_at)
             VALUES (?, 'bank_transfer', 'paid', ?, ?, NOW(), NOW(), NOW())"
        );
        $insertPayment->execute([$orderId, $orderTotalAmount, $referenceCode]);
    }

    $updateOrder = $db->prepare(
        "UPDATE orders SET status = 'processing', updated_at = NOW() WHERE id = ?"
    );
    $updateOrder->execute([$orderId]);

    $insertHistory = $db->prepare(
        "INSERT INTO order_status_histories (order_id, status, note, changed_by_user_id, created_at)
         VALUES (?, 'processing', ?, ?, NOW())"
    );
    $insertHistory->execute([$orderId, 'Thanh toán giả lập SePay (Demo Sandbox)', $userId]);

    $db->commit();

    echo json_encode([
        'ok' => true,
        'message' => 'Thanh toán giả lập SePay thành công!'
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Throwable $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    error_log('Lumenora simulated SePay payment failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'message' => 'Có lỗi xảy ra trong quá trình xử lý thanh toán giả lập.'
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
