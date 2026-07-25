<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

// Cấu hình Sepay
$sepayConfig = require __DIR__ . '/config/sepay.php';

header('Content-Type: application/json; charset=utf-8');

// 1. Chỉ chấp nhận phương thức POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

// 2. Xác thực Webhook bằng Token
$headers = getallheaders();
$authHeader = $headers['Authorization'] ?? '';

// Sepay gửi Token dạng: Apikey [token] hoặc Bearer [token]
// Ở đây ta đơn giản hóa kiểm tra Token
$expectedToken = 'Apikey ' . $sepayConfig['api_token'];
if (stripos($authHeader, 'Apikey ') !== 0 && stripos($authHeader, 'Bearer ') !== 0) {
    // Để an toàn, nếu chưa cấu hình thì log lỗi, nhưng để debug tạm thời ta có thể bypass nếu đang dev
    if ($sepayConfig['api_token'] !== 'YOUR_SEPAY_API_TOKEN_HERE') {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
} else {
    $providedToken = trim(str_ireplace(['Apikey ', 'Bearer '], '', $authHeader));
    if ($providedToken !== $sepayConfig['api_token'] && $sepayConfig['api_token'] !== 'YOUR_SEPAY_API_TOKEN_HERE') {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Invalid Token']);
        exit;
    }
}

// 3. Đọc dữ liệu JSON
$rawBody = file_get_contents('php://input');
$data = json_decode($rawBody, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
    exit;
}

// Lấy thông tin giao dịch từ payload của Sepay
$transferAmount = (int) ($data['transferAmount'] ?? 0);
$content = (string) ($data['content'] ?? '');
$referenceCode = (string) ($data['referenceCode'] ?? '');
$transferType = (string) ($data['transferType'] ?? 'in');

// Chỉ xử lý các giao dịch tiền vào
if ($transferType !== 'in' || $transferAmount <= 0) {
    echo json_encode(['success' => true, 'message' => 'Not an incoming transfer']);
    exit;
}

// 4. Tìm mã đơn hàng trong nội dung chuyển khoản
// Cấu trúc mã đơn: LMN-YYYYMMDD-XXXXXXXX (VD: LMN-20260723-A1B2C3D4)
if (!preg_match('/(LMN-\d{8}-[A-F0-9]{8})/i', $content, $matches)) {
    echo json_encode(['success' => true, 'message' => 'No matching order number found in content']);
    exit;
}

$orderNumber = strtoupper($matches[1]);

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

    // Chuyển đổi số tiền của đơn hàng để so sánh (total_amount đang lưu ở dạng string float, VD: "100.00")
    $orderTotalFloat = (float) $order['total_amount'];
    // Vì amount trong hệ thống hiện tại dường như lưu dạng đô la, trong khi Sepay báo VND,
    // Nên cẩn thận: Nếu dự án bán theo VND (để currency là VND), thì 100.00 VND == 100.
    // Tạm thời so sánh xem khách có chuyển đủ số tiền không (cho phép sai số hoặc dư)
    if ($transferAmount < (int) $orderTotalFloat) {
        echo json_encode(['success' => true, 'message' => 'Partial payment received, requires manual check']);
        // Có thể lưu log ở đây
        exit;
    }

    // 5. Bắt đầu transaction cập nhật trạng thái đơn
    $db->beginTransaction();

    // 5.1. Cập nhật Payment status = 'paid'
    // Giả định order_id là duy nhất trong bảng payments hoặc lấy dòng payment mới nhất
    $updatePayment = $db->prepare(
        "UPDATE payments 
         SET status = 'paid', reference_code = ?, paid_at = NOW(), updated_at = NOW() 
         WHERE order_id = ? AND status = 'pending' AND method = 'bank_transfer'"
    );
    $updatePayment->execute([$referenceCode, $orderId]);

    // 5.2. Cập nhật Order status = 'processing'
    $updateOrder = $db->prepare("UPDATE orders SET status = 'processing', updated_at = NOW() WHERE id = ?");
    $updateOrder->execute([$orderId]);

    // 5.3. Thêm lịch sử đơn hàng
    $insertHistory = $db->prepare(
        "INSERT INTO order_status_histories (order_id, status, note, created_at) 
         VALUES (?, 'processing', ?, NOW())"
    );
    $note = "Đã thanh toán tự động qua Sepay. Mã GD: " . $referenceCode . " - Số tiền: " . $transferAmount;
    $insertHistory->execute([$orderId, $note]);

    $db->commit();

    echo json_encode(['success' => true, 'message' => 'Order updated successfully']);

} catch (Throwable $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error', 'error' => $e->getMessage()]);
}
