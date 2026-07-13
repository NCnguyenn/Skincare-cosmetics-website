# Feature: OTP Login (Đăng nhập OTP)

## 1. Overview
Hệ thống đăng nhập bằng mã OTP (One-Time Password) gửi qua Email hoặc SMS giúp tăng cường bảo mật cho khách hàng của Lumenora, đồng thời đơn giản hóa trải nghiệm đăng nhập không cần mật khẩu (Passwordless Login).

## 2. Visual Requirements (Vision)
- [ ] Giao diện form đăng nhập hiển thị thêm tab "Đăng nhập OTP".
- [ ] Trường nhập số điện thoại hoặc email với hiệu ứng hover và active mượt mà.
- [ ] Nút "Gửi mã OTP" chuyển sang trạng thái countdown đếm ngược 60 giây sau khi nhấn.
- [ ] Trường nhập mã OTP gồm 6 ô số riêng biệt, tự động chuyển focus khi gõ.
- [ ] Thông báo lỗi (Error toast) màu đỏ dịu mắt khi nhập sai mã.

## 3. Functional Requirements
- [ ] **Gửi mã**:
  - Người dùng nhập Email/SĐT hợp lệ.
  - Hệ thống tạo mã OTP ngẫu nhiên gồm 6 chữ số, thời hạn sử dụng 5 phút.
  - Mã hóa OTP trước khi lưu trữ trong Database.
- [ ] **Xác thực**:
  - Người dùng nhập đúng mã OTP và nhấn "Xác nhận".
  - Hệ thống kiểm tra mã, thời hạn và kích hoạt phiên đăng nhập (Session/Token).
  - Tự động chuyển hướng về trang chủ `index.php`.

## 4. Data Model
- Tạo bảng `otp_requests` để theo dõi các yêu cầu gửi mã:
  - `id` (Primary Key)
  - `identifier` (Email/SĐT)
  - `otp_code` (Mã OTP đã mã hóa)
  - `expired_at` (Thời gian hết hạn)
  - `created_at` (Thời gian tạo)

## 5. Edge Cases (Trường hợp biên)
- [ ] **Yêu cầu quá số lần (Rate Limiting)**: Một Email/SĐT không được gửi quá 3 mã OTP trong vòng 5 phút để tránh spam.
- [ ] **Mã hết hạn**: Khi người dùng nhập OTP hợp lệ nhưng đã quá 5 phút, hệ thống phải thông báo "Mã OTP đã hết hạn" và yêu cầu gửi lại mã mới.
- [ ] **Nhập sai liên tục**: Nếu nhập sai OTP quá 5 lần, khóa tài khoản tạm thời trong 15 phút.
