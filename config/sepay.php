<?php
declare(strict_types=1);

/**
 * Cấu hình Sepay.vn cho thanh toán qua mã VietQR
 */
$config = [
    // Tên viết tắt của Ngân hàng (VD: MB, VCB, TCB, ACB, v.v...)
    // Tham khảo danh sách tại: https://my.sepay.vn/banks
    'bank' => 'MB',

    // Số tài khoản nhận tiền
    'account_number' => '0366564953',

    // Tên chủ tài khoản (không dấu)
    'account_name' => 'NGUYEN CHI NGUYEN',

    // API Token để xác thực Webhook đến từ Sepay
    // Lấy tại: https://my.sepay.vn/developers/webhook
    'api_token' => 'LumenoraSepay2026Token',
];

if (!function_exists('getDB') && file_exists(__DIR__ . '/database.php')) {
    require_once __DIR__ . '/database.php';
}

if (function_exists('getDB')) {
    try {
        $db = getDB();
        $stmt = $db->query("SELECT setting_key, setting_value FROM site_settings WHERE setting_key LIKE 'sepay_%'");
        if ($stmt) {
            $rows = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
            if (!empty($rows)) {
                if (isset($rows['sepay_bank']) && $rows['sepay_bank'] !== '') {
                    $config['bank'] = $rows['sepay_bank'];
                }
                if (isset($rows['sepay_account_number']) && $rows['sepay_account_number'] !== '') {
                    $config['account_number'] = $rows['sepay_account_number'];
                }
                if (isset($rows['sepay_account_name']) && $rows['sepay_account_name'] !== '') {
                    $config['account_name'] = $rows['sepay_account_name'];
                }
                if (isset($rows['sepay_api_token']) && $rows['sepay_api_token'] !== '') {
                    $config['api_token'] = $rows['sepay_api_token'];
                }
            }
        }
    } catch (Throwable $e) {
        // Fallback to array defaults if database is uninitialized or table does not exist
    }
}

return $config;
