<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

// Cấu hình Sepay
$sepayConfig = require __DIR__ . '/config/sepay.php';

header('Content-Type: application/json; charset=utf-8');

// Helper function to get request headers safely
function getRequestHeaders(): array {
    if (function_exists('getallheaders')) {
        $headers = getallheaders();
        if (is_array($headers)) {
            return array_change_key_case($headers, CASE_LOWER);
        }
    }
    $headers = [];
    foreach ($_SERVER as $name => $value) {
        if (str_starts_with($name, 'HTTP_')) {
            $key = str_replace('_', '-', strtolower(substr($name, 5)));
            $headers[$key] = $value;
        }
    }
    return $headers;
}

// 1. Xử lý GET/HEAD request từ SePay để test kết nối webhook
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'GET' || $method === 'HEAD') {
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'SePay Webhook Endpoint Active']);
    exit;
}

if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

// 2. Xác thực Webhook bằng Token
$headers = getRequestHeaders();
$authHeader = $headers['authorization'] ?? $headers['apikey'] ?? $headers['x-sepay-api-key'] ?? '';

// Sepay gửi Token dạng: Apikey [token] hoặc Bearer [token] hoặc raw token
$expectedToken = $sepayConfig['api_token'] ?? '';
if ($expectedToken === '' || $expectedToken === 'YOUR_SEPAY_API_TOKEN_HERE') {
    http_response_code(503);
    echo json_encode([
        'success' => false,
        'code' => 'webhook_not_configured',
        'message' => 'Webhook authentication is not configured.',
    ]);
    exit;
}

$providedToken = trim(str_ireplace(['Apikey ', 'Bearer '], '', $authHeader));
if (!hash_equals($expectedToken, $providedToken)) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Invalid or Unauthorized Token']);
    exit;
}

// 3. Đọc dữ liệu JSON
$rawBody = file_get_contents('php://input');
$data = json_decode(is_string($rawBody) ? $rawBody : '', true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON payload']);
    exit;
}

// Lấy thông tin giao dịch từ payload của Sepay (hỗ trợ các dạng key chuẩn của SePay)
$transferAmount = (int) round((float) ($data['transferAmount'] ?? $data['amountIn'] ?? $data['accumulated'] ?? 0));
$content = (string) ($data['content'] ?? $data['description'] ?? '');
$referenceCode = (string) ($data['referenceCode'] ?? $data['referenceNum'] ?? $data['id'] ?? '');
$transferType = strtolower((string) ($data['transferType'] ?? 'in'));

// Chỉ xử lý các giao dịch tiền vào (transferType = 'in' hoặc amount > 0)
if ($transferType !== 'in' || $transferAmount <= 0) {
    echo json_encode(['success' => true, 'message' => 'Not an incoming transfer or zero amount']);
    exit;
}

// 4. Tìm mã đơn hàng trong nội dung chuyển khoản
// Cấu trúc mã đơn: LMN-YYYYMMDD-XXXXXXXX hoặc DH-YYYYMMDD-XXXXXXXX
if (!preg_match('/((?:LMN|DH)[-\s]?\d{8}-[A-Za-z0-9]{8}|DH\d+|LMN\d+)/i', $content, $matches)) {
    echo json_encode(['success' => true, 'message' => 'No matching order number found in content']);
    exit;
}

$orderNumber = strtoupper($matches[1]);

// 5. Thực thi cập nhật trạng thái đơn hàng trong Database
try {
    $db = getDB();

    // Tìm đơn hàng trong hệ thống
    $stmt = $db->prepare('SELECT id, total_amount, status FROM orders WHERE order_number = ? LIMIT 1');
    $stmt->execute([$orderNumber]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        echo json_encode(['success' => true, 'message' => 'Order not found']);
        exit;
    }

    $orderId = (int) $order['id'];

    // Kiểm tra nếu đơn hàng đã được xử lý (không phải pending)
    if ($order['status'] !== 'pending') {
        echo json_encode(['success' => true, 'message' => 'Order is already processed or cancelled']);
        exit;
    }

    // Chuyển đổi số tiền của đơn hàng để so sánh
    $orderTotalFloat = (float) $order['total_amount'];
    if ($transferAmount < (int) round($orderTotalFloat)) {
        echo json_encode(['success' => true, 'message' => 'Partial payment received, requires manual check']);
        exit;
    }

    // Bắt đầu transaction
    $db->beginTransaction();

    // 5.1. Cập nhật Payment status = 'paid'
    $updatePayment = $db->prepare(
        "UPDATE payments
         SET status = 'paid', reference_code = ?, paid_at = NOW(), updated_at = NOW()
         WHERE order_id = ? AND status = 'pending'"
    );
    $updatePayment->execute([$referenceCode, $orderId]);

    // Nếu chưa có dòng payment pending nào, chèn mới dòng payment paid
    if ($updatePayment->rowCount() === 0) {
        $insertPayment = $db->prepare(
            "INSERT INTO payments (order_id, method, status, amount, reference_code, paid_at, created_at, updated_at)
             VALUES (?, 'bank_transfer', 'paid', ?, ?, NOW(), NOW(), NOW())"
        );
        $insertPayment->execute([$orderId, (string) $orderTotalFloat, $referenceCode]);
    }

    // 5.2. Cập nhật Order status = 'processing'
    $updateOrder = $db->prepare("UPDATE orders SET status = 'processing', updated_at = NOW() WHERE id = ?");
    $updateOrder->execute([$orderId]);

    // 5.3. Thêm lịch sử đơn hàng
    $insertHistory = $db->prepare(
        "INSERT INTO order_status_histories (order_id, status, note, created_at)
         VALUES (?, 'processing', ?, NOW())"
    );
    $note = "Đã thanh toán tự động qua SePay. Mã GD: " . $referenceCode . " - Số tiền: " . number_format((float) $transferAmount);
    $insertHistory->execute([$orderId, $note]);

    $db->commit();

    echo json_encode(['success' => true, 'message' => 'Order updated successfully']);

} catch (Throwable $e) {
    if (isset($db) && $db->inTransaction()) {
        try {
            $db->rollBack();
        } catch (Throwable) {
        }
    }
    http_response_code(500);
    error_log('Lumenora SePay webhook failed: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
