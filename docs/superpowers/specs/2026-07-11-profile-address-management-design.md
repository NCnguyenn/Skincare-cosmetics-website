# Thiết kế Đợt 2 — My Profile và quản lý đa địa chỉ

**Ngày:** 2026-07-11

## 1. Mục tiêu

Đợt 2 biến `profile.php` thành khu vực tài khoản thật, cho phép user đã đăng nhập:

- Xem email nhưng không thay đổi email.
- Cập nhật tên hồ sơ, ngày sinh, giới tính và số điện thoại.
- Thêm, sửa, soft delete và đặt mặc định nhiều địa chỉ giao hàng.
- Chọn địa chỉ Việt Nam bằng dropdown phụ thuộc Tỉnh/Thành → Quận/Huyện → Phường/Xã từ dữ liệu JSON lưu local trong dự án.

Checkout, tạo đơn hàng và lịch sử đơn hàng thật không thuộc Đợt 2; các phần đó được triển khai ở Đợt 3 dựa trên địa chỉ đã lưu ở đây.

## 2. Kiến trúc

Giữ kiến trúc PHP server-rendered hiện có. Trang `profile.php` chịu trách nhiệm hiển thị và điều phối form, còn truy cập dữ liệu và quy tắc nghiệp vụ nằm trong hai service độc lập:

- `lib/profile_service.php`: validation và cập nhật thông tin hồ sơ.
- `lib/address_service.php`: đọc danh sách địa chỉ, thêm, sửa, soft delete và đổi địa chỉ mặc định.

JavaScript chỉ tải dữ liệu địa giới local và điều khiển ba dropdown phụ thuộc. Tất cả validation, kiểm tra quyền sở hữu và ghi database vẫn được thực hiện lại bằng PHP; dữ liệu do JavaScript gửi không được tin cậy.

## 3. Giao diện My Profile

`profile.php` có điều hướng hai tab trên desktop và bố cục xếp dọc trên mobile:

1. **Thông tin cá nhân**
   - Email hiển thị trong input `readonly` không có thuộc tính `name`, vì vậy không được gửi làm dữ liệu cập nhật.
   - Các trường có thể sửa: `full_name`, `date_of_birth`, `gender`, `phone`.
   - Sau POST thành công, trang redirect theo mẫu Post/Redirect/Get với thông báo thành công để tránh gửi lại form khi refresh.

2. **Sổ địa chỉ**
   - Hiển thị từng địa chỉ dưới dạng card, có nhãn `Mặc định` hoặc `Địa chỉ phụ`.
   - Mỗi card có hành động Sửa, Xóa và Đặt làm mặc định khi phù hợp.
   - Form thêm/sửa gồm: tên người nhận, số điện thoại, tỉnh/thành, quận/huyện, phường/xã, địa chỉ chi tiết và mã bưu điện tùy chọn.
   - Form thêm/sửa dùng lại cùng một cấu trúc trường; khi sửa, dropdown tự chọn đúng mã địa giới đang lưu.

Mọi hành động thay đổi dữ liệu dùng `POST` và CSRF token. Không sử dụng query string để xóa hoặc đổi địa chỉ mặc định.

## 4. Dữ liệu địa giới Việt Nam

Tạo `assets/data/vn-locations.json` với cấu trúc phân cấp:

```json
[
  {
    "code": "province-code",
    "name": "Tên Tỉnh/Thành",
    "districts": [
      {
        "code": "district-code",
        "name": "Tên Quận/Huyện",
        "wards": [
          { "code": "ward-code", "name": "Tên Phường/Xã" }
        ]
      }
    ]
  }
]
```

Trình duyệt dùng file này để tạo dropdown. Khi nhận POST, PHP tải cùng file JSON và xác nhận:

- `province_code` tồn tại và khớp `province_name`.
- `district_code` thuộc tỉnh đã chọn và khớp `district_name`.
- `ward_code` thuộc quận/huyện đã chọn và khớp `ward_name`.

Database lưu cả code và name để đơn hàng sau này có thể snapshot tên địa chỉ mà không phụ thuộc vào thay đổi của file địa giới.

## 5. Quy tắc hồ sơ

- Email là định danh chỉ đọc trong Đợt 2.
- `full_name` bắt buộc, sau trim dài tối đa 120 ký tự.
- `date_of_birth` phải là ngày hợp lệ và không nằm trong tương lai.
- `gender` chỉ nhận một trong: `female`, `male`, `non_binary`, `other`, `prefer_not_to_say`.
- `phone` bắt buộc và dùng cùng quy tắc validation số điện thoại đã áp dụng trong wizard Đợt 1.
- Câu `UPDATE users` luôn giới hạn theo `id = currentUserId()` và `status = 'active'`.

## 6. Quy tắc địa chỉ

- Một user có thể có nhiều địa chỉ chưa bị xóa.
- User có tối đa một địa chỉ mặc định, được tham chiếu bởi `users.default_address_id`.
- Địa chỉ đầu tiên được tạo tự động trở thành mặc định, kể cả khi client không yêu cầu.
- Các địa chỉ tạo sau mặc định là địa chỉ phụ, trừ khi user chủ động chọn đặt làm mặc định.
- Đặt một địa chỉ phụ làm mặc định chỉ cập nhật `users.default_address_id`; địa chỉ mặc định cũ tự trở thành địa chỉ phụ.
- Xóa địa chỉ là soft delete bằng `addresses.deleted_at`.
- Nếu xóa địa chỉ mặc định, trong cùng transaction hệ thống chọn địa chỉ chưa xóa có `updated_at` mới nhất, sau đó `id` lớn nhất, làm mặc định mới. Nếu không còn địa chỉ thì `default_address_id = NULL`.
- Không cho sửa, xóa hoặc chọn mặc định một địa chỉ đã soft delete.
- Mọi query địa chỉ đều phải ràng buộc cả `addresses.id` và `addresses.user_id`; user A không thể thao tác địa chỉ của user B.

## 7. Transaction và tính nhất quán

Các thao tác sau chạy trong transaction:

- Tạo địa chỉ đầu tiên và gán làm mặc định.
- Chọn địa chỉ mặc định mới.
- Xóa địa chỉ mặc định và chọn địa chỉ thay thế.

Khi lỗi database, transaction rollback toàn bộ. UI hiển thị thông báo chung, còn lỗi chi tiết không được đưa trực tiếp ra trình duyệt.

`users.default_address_id` tiếp tục là nguồn duy nhất xác định địa chỉ mặc định; không thêm cột `is_default` vào bảng `addresses`.

## 8. Luồng request

Mỗi POST gửi trường `action` để định tuyến:

- `update_profile`
- `create_address`
- `update_address`
- `delete_address`
- `set_default_address`

Controller thực hiện theo thứ tự:

1. Yêu cầu đăng nhập và hồ sơ Đợt 1 đã hoàn tất.
2. Xác minh CSRF token.
3. Chọn service theo `action`.
4. Service validation input và quyền sở hữu.
5. Ghi database hoặc trả lỗi có cấu trúc.
6. Thành công thì redirect về đúng tab Profile/Addresses bằng query `?tab=profile&saved=1` hoặc `?tab=addresses&saved=1`.

## 9. Xử lý lỗi

- Input không hợp lệ: giữ lại dữ liệu form, hiển thị thông báo cụ thể cạnh khu vực form.
- Mã địa giới không khớp cấu trúc local: từ chối request, không lưu name do client gửi.
- Địa chỉ không thuộc user: trả kết quả không tìm thấy chung, không tiết lộ địa chỉ có tồn tại cho user khác hay không.
- CSRF sai hoặc hết hạn: không ghi dữ liệu và yêu cầu tải lại trang.
- Lỗi database: rollback transaction và hiển thị thông báo thử lại.

## 10. Kiểm thử

Test service chạy với PDO MySQL và transaction rollback sau mỗi nhóm kiểm thử:

- Cập nhật tên, ngày sinh, giới tính và điện thoại hợp lệ.
- Email không thay đổi dù request gửi kèm trường email.
- Validation hồ sơ chặn ngày tương lai, giới tính không hợp lệ và số điện thoại sai.
- Địa chỉ đầu tiên tự thành mặc định.
- Tạo nhiều địa chỉ phụ không thay đổi mặc định.
- Chọn địa chỉ phụ làm mặc định.
- Sửa địa chỉ đúng owner và từ chối sửa địa chỉ user khác.
- Soft delete địa chỉ phụ.
- Xóa địa chỉ mặc định chọn địa chỉ cập nhật gần nhất còn lại.
- Xóa địa chỉ cuối cùng đưa `default_address_id` về `NULL`.
- Mã tỉnh/quận/phường không có trong JSON hoặc không cùng nhánh bị từ chối.
- Contract test xác nhận mọi form POST có CSRF và không còn nội dung “under development” cho khu vực địa chỉ.

Kiểm thử HTTP cuối cùng thực hiện luồng: đăng nhập → cập nhật hồ sơ → tạo địa chỉ mặc định → thêm địa chỉ phụ → đổi mặc định → sửa → xóa → tải lại Profile và đối chiếu dữ liệu database.

## 11. Ngoài phạm vi

- Đổi email, đổi mật khẩu và xác minh số điện thoại bằng OTP.
- Tự động gợi ý địa chỉ theo GPS hoặc bản đồ.
- Đồng bộ địa chỉ với đơn vị vận chuyển.
- Checkout, tạo đơn, payment và lịch sử đơn hàng.
- Đồng bộ cart/wishlist đa thiết bị.

Các phần Checkout và lịch sử đơn hàng sẽ dùng service địa chỉ của Đợt 2 trong spec Đợt 3 riêng.
