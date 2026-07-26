<?php
declare(strict_types=1);

if (!isset($order) || !is_array($order)) {
    return;
}

$sepayConfig = file_exists(__DIR__ . '/../config/sepay.php') ? require __DIR__ . '/../config/sepay.php' : null;
if (!$sepayConfig) {
    return;
}

$isPending = (($order['payment']['method'] ?? '') === 'bank_transfer') && (($order['payment']['status'] ?? '') === 'pending');
if (!$isPending) {
    return;
}

$amountVal = floatval($order['totals']['total'] ?? $order['total_amount'] ?? $order['total'] ?? 0);
$formattedAmountStr = ($order['currency'] ?? 'VND') . ' ' . number_format($amountVal, 2);
$orderNumber = (string) ($order['order_number'] ?? '');

$qrUrl = "https://qr.sepay.vn/img?bank=" . urlencode((string) $sepayConfig['bank'])
    . "&acc=" . urlencode((string) $sepayConfig['account_number'])
    . "&amount=" . $amountVal
    . "&des=" . urlencode($orderNumber);
?>

<div id="sepayPaymentBlock" class="card border-1 shadow-sm mt-4 mb-4 overflow-hidden">
  <div class="card-header bg-white border-bottom py-3 text-center">
    <h3 class="h5 font-serif fw-bold mb-1">Thanh toán qua chuyển khoản VietQR (SePay)</h3>
    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill d-inline-flex align-items-center gap-2 shadow-sm fs-6">
      <span class="spinner-grow spinner-grow-sm text-dark" role="status" aria-hidden="true"></span>
      Đang chờ chuyển khoản...
    </span>
  </div>

  <div id="sepayPendingSection" class="card-body p-4">
    <div class="row align-items-center g-4">
      <div class="col-12 col-md-5 text-center border-end-md">
        <div class="p-2 bg-white rounded border d-inline-block shadow-sm">
          <img src="<?php echo htmlspecialchars($qrUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Mã VietQR Thanh Toán SePay" class="img-fluid rounded" style="max-width: 220px; height: auto;">
        </div>
        <p class="small text-muted mt-2 mb-0">Quét mã bằng ứng dụng Ngân hàng (App Banking) để thanh toán tự động 24/7</p>
      </div>

      <div class="col-12 col-md-7">
        <h4 class="fs-6 font-serif fw-bold mb-3 text-uppercase text-muted">Thông tin chuyển khoản thủ công</h4>
        
        <div class="list-group list-group-flush border-top border-bottom mb-3">
          <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-0">
            <div>
              <span class="text-muted small d-block">Ngân hàng</span>
              <strong class="text-dark fs-6"><?php echo htmlspecialchars((string) $sepayConfig['bank'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-copy-text="<?php echo htmlspecialchars((string) $sepayConfig['bank'], ENT_QUOTES, 'UTF-8'); ?>">
              Sao chép
            </button>
          </div>

          <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-0">
            <div>
              <span class="text-muted small d-block">Chủ tài khoản</span>
              <strong class="text-dark fs-6"><?php echo htmlspecialchars((string) $sepayConfig['account_name'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-copy-text="<?php echo htmlspecialchars((string) $sepayConfig['account_name'], ENT_QUOTES, 'UTF-8'); ?>">
              Sao chép
            </button>
          </div>

          <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-0">
            <div>
              <span class="text-muted small d-block">Số tài khoản</span>
              <strong class="text-primary fs-5"><?php echo htmlspecialchars((string) $sepayConfig['account_number'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-copy-text="<?php echo htmlspecialchars((string) $sepayConfig['account_number'], ENT_QUOTES, 'UTF-8'); ?>">
              Sao chép
            </button>
          </div>

          <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-0">
            <div>
              <span class="text-muted small d-block">Số tiền thanh toán</span>
              <strong class="text-danger fs-5"><?php echo htmlspecialchars($formattedAmountStr, ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-copy-text="<?php echo htmlspecialchars((string) $amountVal, ENT_QUOTES, 'UTF-8'); ?>">
              Sao chép
            </button>
          </div>

          <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-0">
            <div>
              <span class="text-muted small d-block">Nội dung chuyển khoản (Bắt buộc)</span>
              <strong class="text-dark fs-5 font-monospace"><?php echo htmlspecialchars($orderNumber, ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-copy-text="<?php echo htmlspecialchars($orderNumber, ENT_QUOTES, 'UTF-8'); ?>">
              Sao chép
            </button>
          </div>
        </div>

        <div class="card bg-light border-dashed">
          <div class="card-body text-center p-3">
            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
              <span class="badge text-bg-dark">Demo Sandbox</span>
              <small class="text-muted">Kiểm thử tính năng tự động xác nhận SePay</small>
            </div>
            <button type="button" id="btnSimulatePayment" class="btn btn-success btn-sm px-4 fw-bold shadow-sm">
              🚀 Giả lập thanh toán thành công
            </button>
          </div>
        </div>

      </div>
    </div>
  </div>

  <div id="sepaySuccessSection" class="alert alert-success text-center p-4 border-0 shadow-sm rounded-0 mb-0 d-none">
    <div class="display-4 text-success mb-2" style="animation: pulse 1.5s infinite;">🎉</div>
    <h3 class="h4 font-serif fw-bold text-success mb-2">Thanh toán thành công!</h3>
    <p class="mb-0 text-secondary">Hệ thống SePay đã xác nhận thanh toán cho đơn hàng <strong><?php echo htmlspecialchars($orderNumber, ENT_QUOTES, 'UTF-8'); ?></strong>. Đơn hàng hiện đang được xử lý.</p>
  </div>
</div>
