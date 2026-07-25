<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/auth_service.php';
require_once __DIR__ . '/lib/order_service.php';

$userId = requireAuthenticatedUser();
$db = getDB();
$user = findUserById($db, $userId);
if ($user === null) { logoutUser(); redirectTo('login.php'); }
if ((int) $user['profile_completed'] !== 1) { redirectTo('profile-setup.php'); }
$orderNumber = (string) ($_GET['order'] ?? '');
$result = preg_match('/^LMN-[0-9]{8}-[A-F0-9]{8}$/', $orderNumber) === 1
    ? findUserOrder($db, $userId, $orderNumber) : ['ok' => false];
if (!($result['ok'] ?? false)) { http_response_code(404); $order = null; } else { $order = $result['order']; }
$authorizeCartCleanup = $order !== null
    && is_string($_SESSION['placed_order_number'] ?? null)
    && hash_equals($_SESSION['placed_order_number'], (string) $order['order_number']);
if ($authorizeCartCleanup) unset($_SESSION['placed_order_number']);
function successEscape(mixed $value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
require_once __DIR__ . '/header.php';

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Order Success']
];
require __DIR__ . '/partials/breadcrumb.php';
?>
<main class="bg-background min-vh-100 py-5"><div class="container" style="max-width:760px">
<?php if ($order === null): ?><section class="border p-5 text-center"><h1 class="font-serif">Order not found</h1><p>The requested order is unavailable.</p><a href="profile.php?tab=orders">View your orders</a></section>
<?php else: $address = $order['shipping_address']; ?>
<section class="border border-charcoal-10 p-4 p-md-5"><p class="text-uppercase fw-bold">Order confirmed</p><h1 class="font-serif">Thank you for your order</h1>
<dl class="row mt-4"><dt class="col-sm-4">Order number</dt><dd class="col-sm-8"><?php echo successEscape($order['order_number']); ?></dd><dt class="col-sm-4">Date</dt><dd class="col-sm-8"><?php echo successEscape($order['placed_at']); ?></dd><dt class="col-sm-4">Total</dt><dd class="col-sm-8"><?php echo successEscape($order['currency']); ?> <?php echo number_format((float) $order['totals']['total'], 2); ?></dd><dt class="col-sm-4">Status</dt><dd class="col-sm-8"><?php echo successEscape($order['status']); ?></dd><dt class="col-sm-4">Payment</dt><dd class="col-sm-8"><?php echo successEscape($order['payment']['method'] ?? 'Pending'); ?></dd></dl>
<?php if ($address !== null): ?><h2 class="font-serif fs-4">Delivery address</h2><address><?php echo successEscape($address['recipient_name']); ?> · <?php echo successEscape($address['phone']); ?><br><?php echo successEscape($address['address_line']); ?>, <?php echo successEscape($address['ward_name']); ?>, <?php echo successEscape($address['district_name']); ?>, <?php echo successEscape($address['province_name']); ?><?php if ($address['postal_code'] !== null): ?> <?php echo successEscape($address['postal_code']); ?><?php endif; ?></address><?php endif; ?>
<?php 
if (($order['payment']['method'] ?? '') === 'bank_transfer' && ($order['payment']['status'] ?? '') === 'pending'): 
    $sepayConfig = file_exists(__DIR__ . '/config/sepay.php') ? require __DIR__ . '/config/sepay.php' : null;
    if ($sepayConfig):
        // Assuming currency is integer representation without decimals, or standard float. We pass it exactly as stored or cast appropriately.
        // The totals are stored as strings e.g. "100.00" or similar. Sepay QR accepts numeric values.
        $amountForQr = floatval($order['totals']['total']);
        // Remove spaces and make it safe
        $qrUrl = "https://qr.sepay.vn/img?acc=" . urlencode($sepayConfig['account_number']) . "&bank=" . urlencode($sepayConfig['bank']) . "&amount=" . $amountForQr . "&des=" . urlencode($order['order_number']);
?>
<div class="alert alert-info mt-4 mb-4">
    <h3 class="h5 font-serif fw-bold text-center">Hướng dẫn thanh toán</h3>
    <p class="text-center">Vui lòng quét mã QR dưới đây bằng ứng dụng ngân hàng của bạn để thanh toán. Đơn hàng sẽ tự động được xử lý ngay sau khi thanh toán thành công.</p>
    <div class="text-center">
        <img src="<?php echo successEscape($qrUrl); ?>" alt="Mã QR Thanh Toán" class="img-fluid border rounded p-2 bg-white" style="max-width: 250px;">
    </div>
    <div class="mt-3 text-center">
        <p class="mb-1"><strong>Ngân hàng:</strong> <?php echo successEscape($sepayConfig['bank']); ?></p>
        <p class="mb-1"><strong>Chủ tài khoản:</strong> <?php echo successEscape($sepayConfig['account_name']); ?></p>
        <p class="mb-1"><strong>Số tài khoản:</strong> <span class="fw-bold text-primary"><?php echo successEscape($sepayConfig['account_number']); ?></span></p>
        <p class="mb-1"><strong>Số tiền:</strong> <span class="fw-bold text-danger"><?php echo successEscape($order['currency']); ?> <?php echo number_format((float) $order['totals']['total'], 2); ?></span></p>
        <p class="mb-0"><strong>Nội dung:</strong> <span class="fw-bold"><?php echo successEscape($order['order_number']); ?></span></p>
    </div>
</div>
<?php endif; endif; ?>
<div class="d-flex gap-2"><a class="btn btn-dark" href="order-detail.php?order=<?php echo rawurlencode((string) $order['order_number']); ?>">View order details</a><a class="btn btn-outline-dark" href="shop.php">Continue shopping</a></div></section>
<?php if ($authorizeCartCleanup): ?><script>window.LUMENORA_ORDER_PLACED = true;</script><?php endif; ?>
<script src="js/checkout.js"></script>
<?php endif; ?></div></main><?php require_once __DIR__ . '/footer.php'; ?>
