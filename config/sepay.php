<?php
declare(strict_types=1);

/**
 * Cấu hình Sepay.vn cho thanh toán qua mã VietQR
 */
return [
    // Tên viết tắt của Ngân hàng (VD: MB, VCB, TCB, ACB, v.v...)
    // Tham khảo danh sách tại: https://my.sepay.vn/banks
    'bank' => 'MB',

    // Số tài khoản nhận tiền
    'account_number' => '123456789',

    // Tên chủ tài khoản (không dấu)
    'account_name' => 'NGUYEN VAN A',

    // API Token để xác thực Webhook đến từ Sepay
    // Lấy tại: https://my.sepay.vn/developers/webhook
    'api_token' => 'YOUR_SEPAY_API_TOKEN_HERE',
];
