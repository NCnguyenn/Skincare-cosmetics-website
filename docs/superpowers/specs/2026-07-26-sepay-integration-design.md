# SePay VietQR Payment Integration & Interactive Demo - Design Spec

**Date:** 2026-07-26  
**Status:** Proposed / Approved  
**Target Project:** Lumenora Skincare & Cosmetics E-Commerce (`d:\laragon\www\Lumenora`)  

---

## 1. Executive Summary & Goals

Tích hợp cổng thanh toán chuyển khoản tự động **SePay VietQR** vào website mỹ phẩm Lumenora. Giải pháp cung cấp trải nghiệm thanh toán hiện đại, tự động gạch nợ real-time 24/7 khi ngân hàng báo có tiền về, đồng thời trang bị **Công cụ Giả lập Thanh toán (Demo Sandbox)** giúp thuyết trình / demo mượt mà mà không cần giao dịch tiền thật.

---

## 2. Key Components & Architecture

### 2.1 Configuration Layer (`config/sepay.php` & `admin/settings.php`)
- **Centralized Configuration**:
  - `bank`: Tên viết tắt ngân hàng (VD: `MB`, `VCB`, `TCB`, `ACB`).
  - `account_number`: Số tài khoản nhận tiền.
  - `account_name`: Tên chủ tài khoản.
  - `api_token`: Webhook Secret Token từ SePay Dashboard.
- **Admin Management**: Cung cấp giao diện chỉnh sửa cấu hình SePay trong `admin/settings.php` kèm hướng dẫn và Webhook URL (`http://<domain>/sepay_webhook.php`).

### 2.2 Checkout & Payment Selection (`checkout.php` & `js/checkout.js`)
- Cập nhật tùy chọn thanh toán **"Chuyển khoản Ngân hàng qua VietQR (Tự động 24/7 với SePay)"** với logo VietQR/Bank badge.
- Đơn hàng khởi tạo với `payment_method = 'bank_transfer'`, `payment_status = 'pending'`, và `order_status = 'pending'`.

### 2.3 Interactive Payment Page (`order-success.php` & `order-detail.php`)
Khi đơn hàng ở trạng thái `bank_transfer` & `pending`:
1. **Dynamic VietQR Box**:
   - Hiển thị QR Code tạo trực tiếp qua API SePay:  
     `https://qr.sepay.vn/img?bank={BANK}&acc={ACC}&amount={AMOUNT}&des={ORDER_NUMBER}`
   - Thông tin chuyển khoản chi tiết (Ngân hàng, Chủ TK, STK, Số tiền, Nội dung).
2. **1-Click Copy Buttons**:
   - Nút sao chép Nhanh STK, Số tiền, và Nội dung chuyển khoản (`LMN-YYYYMMDD-XXXXXXXX`) có toast / tooltip phản hồi "Đã chép!".
3. **Real-time Status Polling (`js/sepay-status.js` & `api/check-order-status.php`)**:
   - Phía frontend thực hiện polling mỗi 3 giây tới `api/check-order-status.php?order=LMN-...`.
   - Hiển thị hiệu ứng sóng xung nhịp ("Đang chờ chuyển khoản...").
   - Ngay khi trạng thái thanh toán chuyển sang `paid` / `processing`, màn hình chuyển đổi mượt mà (smooth fade-in) sang thông báo **"Thanh toán thành công 🎉"** với hiệu ứng Checkmark động mà không cần tải lại trang (F5).
4. **Demo Sandbox Helper Button**:
   - Hiển thị khung phụ dành cho Demo: `🧪 Công cụ Giả lập Thanh toán SePay`.
   - Nhấp vào nút **"Xác nhận đã chuyển tiền (Simulate SePay Webhook)"** -> Gửi HTTP request đến `api/simulate-sepay-payment.php` -> Kích hoạt xử lý Webhook -> Trạng thái chuyển `paid` real-time lập tức.

### 2.4 Webhook Handler (`sepay_webhook.php`)
- Nhận HTTP POST từ SePay (hoặc Demo Simulator).
- Xác thực `Authorization: Apikey [token]` hoặc `Bearer [token]`.
- Trích xuất `transferAmount`, `content` (tìm regex mã đơn `LMN-\d{8}-[A-F0-9]{8}`), và `referenceCode`.
- Thực hiện Database Transaction:
  1. Đổi `payments.status` thành `'paid'`, lưu `reference_code` và `paid_at`.
  2. Đổi `orders.status` thành `'processing'`.
  3. Thêm nhật ký vào `order_status_histories`.

### 2.5 API Endpoints (`api/check-order-status.php` & `api/simulate-sepay-payment.php`)
- `api/check-order-status.php`: Trả về JSON `{ ok: true, paid: true/false, status: 'processing' }` cho giao diện polling.
- `api/simulate-sepay-payment.php`: Nhận `order_number` và `csrf_token`, giả lập dữ liệu webhook SePay gửi tới `sepay_webhook.php` hoặc xử lý trực tiếp.

---

## 3. Data Flow Diagram

```
[ Khách hàng đặt hàng (checkout.php) ]
               │
               ▼
[ Trang Chờ Thanh Toán (order-success.php) ]
    ├── 1. Hiển thị VietQR từ SePay API
    ├── 2. Nút Sao Chép STK / Nội Dung
    ├── 3. JS Polling (check-order-status.php) ◄────────────┐
    └── 4. Nút Giả lập Thanh toán (Demo Button)            │
               │                                            │ (Mỗi 3s)
               ├── (Thực tế): Khách quét QR -> SePay Webhook │
               └── (Khi Demo): Bấm nút Giả lập             │
                       │                                    │
                       ▼                                    │
             [ sepay_webhook.php ]                          │
                       │                                    │
            (Cập nhật DB: paid & processing) ───────────────┘
                       │
                       ▼
          [ Giao diện tự động báo THÀNH CÔNG 🎉 ]
```

---

## 4. Security & Safety Controls

- **Webhook Auth**: Kiểm tra secret API Token được định nghĩa trong `config/sepay.php`.
- **CSRF & Auth Verification**: API kiểm tra trạng thái đơn hàng giới hạn theo người dùng đang đăng nhập (User ID match).
- **Exact Matching**: Mã đơn hàng được trích xuất chính xác bằng Regular Expression `(LMN-\d{8}-[A-F0-9]{8})` để tránh sai sót.

---

## 5. Verification & Testing Plan

1. **Kiểm tra Giao diện Checkout**: Chọn phương thức Chuyển khoản VietQR SePay và tạo đơn hàng mới.
2. **Kiểm tra Mã VietQR & Nút Sao Chép**: Đảm bảo QR hiển thị đúng STK, Ngân hàng, Số tiền và Nút Copy hoạt động mượt.
3. **Kiểm tra Giả Lập Real-time (Demo Tool)**:
   - Mở trang `order-success.php` của đơn vừa tạo.
   - Bấm nút **"Giả lập thanh toán SePay"**.
   - Quan sát giao diện tự động nhảy sang "Thanh toán thành công 🎉" trong vòng 1-3 giây không cần F5.
4. **Kiểm tra Admin Settings**: Chỉnh sửa thông tin Ngân hàng / STK trong Admin và xác nhận QR cập nhật tương ứng.
