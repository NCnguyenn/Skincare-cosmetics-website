# Thiết kế Đợt 3 — Checkout và lịch sử đơn hàng thật

**Ngày:** 2026-07-11

## 1. Mục tiêu

Đợt 3 thay checkout mô phỏng bằng luồng đặt hàng thật trên MySQL:

- Checkout chỉ dành cho user đã đăng nhập và hoàn thiện hồ sơ.
- Dùng địa chỉ đã lưu trong My Profile; mặc định chọn `users.default_address_id` và cho phép đổi sang địa chỉ phụ.
- Nếu chưa có địa chỉ, hiển thị form thêm địa chỉ ngay tại Checkout và lưu vào sổ địa chỉ trước khi đặt hàng.
- PHP đọc lại sản phẩm, giá, tồn kho, khuyến mãi và phí vận chuyển từ MySQL.
- Tạo đơn, snapshot địa chỉ, chi tiết sản phẩm, payment mô phỏng, lịch sử trạng thái và biến động tồn kho trong một transaction.
- My Profile hiển thị lịch sử đơn thật và user có thể mở chi tiết đơn của chính mình.

Giỏ hàng tiếp tục dùng `localStorage` trong Đợt 3. Đồng bộ cart đa thiết bị là một đợt riêng sau khi checkout ổn định.

## 2. Quyết định kiến trúc

Chọn mô hình **server-authoritative checkout**:

- Trình duyệt chỉ gửi danh sách `{id, quantity}`, trong đó `id` là `products.legacy_id`.
- PHP không nhận hoặc tin `name`, `price`, `image`, subtotal, discount, shipping, tax hay total do trình duyệt gửi.
- Một endpoint quote trả về dữ liệu đã tính từ database để UI hiển thị.
- Khi đặt hàng, PHP tính lại lần nữa bên trong transaction và khóa sản phẩm bằng `SELECT ... FOR UPDATE`.

Các đơn vị chính:

- `lib/checkout_service.php`: chuẩn hóa cart, tính quote, kiểm tra promotion/shipping và tạo đơn atomically.
- `lib/order_service.php`: danh sách đơn theo user và chi tiết một đơn có ownership check.
- `checkout-api.php`: endpoint JSON chỉ phục vụ quote.
- `checkout.php`: hiển thị checkout, thêm địa chỉ inline và nhận lệnh đặt hàng.
- `order-success.php`: xác nhận đơn vừa tạo.
- `order-detail.php`: chi tiết đơn thuộc user.
- `js/checkout.js`: đọc cart local, gọi quote, điền hidden cart payload, render summary và xóa cart sau thành công.

## 3. Phạm vi thanh toán và tiền tệ

- Giữ tiền tệ hiện tại là `USD`.
- Thuế mặc định là `8%` (`0.0800`).
- Phương thức thanh toán: `cod` và `bank_transfer`.
- Đây là payment mô phỏng; không lưu dữ liệu thẻ và không gọi cổng thanh toán thật.
- Payment mới có `status = pending`. COD được thanh toán khi nhận hàng; chuyển khoản được xác nhận thủ công ở đợt quản trị sau.

## 4. Cart contract

Cart payload hợp lệ:

```json
[
  { "id": "product-legacy-id", "quantity": 2 }
]
```

Quy tắc:

- Tối đa 50 dòng cart.
- `id` là string không rỗng, dài tối đa 191 ký tự.
- `quantity` là số nguyên từ 1 đến 99.
- Các dòng trùng `id` được gộp, tổng quantity sau gộp không vượt 99.
- Cart rỗng, JSON lỗi, ID không tồn tại hoặc sản phẩm không active đều bị từ chối.
- Quote có thể báo thiếu tồn kho; đặt hàng luôn kiểm tra lại tồn kho trong transaction.

`localStorage` chỉ bị xóa sau khi server đã commit đơn thành công. Nếu validation hoặc transaction thất bại, cart được giữ nguyên.

## 5. Quote server-side

`checkout-api.php` nhận POST JSON:

```json
{
  "action": "quote",
  "csrf_token": "...",
  "items": [{"id": "...", "quantity": 1}],
  "shipping_code": "standard",
  "promotion_code": "GLOW10"
}
```

Endpoint yêu cầu session đăng nhập, profile hoàn tất và CSRF hợp lệ. Response thành công gồm:

- Sản phẩm canonical: id, sku, name, image, unit price, quantity, line total và stock availability.
- Shipping method canonical: code, name, fee và estimated days.
- Promotion đã áp dụng hoặc lỗi promotion cụ thể.
- `subtotal`, `discount`, `shipping`, `tax`, `total`, `currency`.

Response không chứa exception/database detail. HTTP 422 dùng cho input nghiệp vụ không hợp lệ; 403 cho auth/CSRF; 500 cho lỗi server chung.

## 6. Công thức tiền

Toàn bộ phép tính dùng decimal string/đơn vị cent ở PHP, không dùng float để ghi database.

```text
subtotal = tổng(unit_price × quantity)
promotion_discount = discount percent hoặc flat, không vượt subtotal
taxable = max(0, subtotal - promotion_discount)
shipping = phí shipping method, hoặc 0 nếu promotion loại shipping hợp lệ
tax = round(taxable × 0.08, 2)
total = taxable + shipping + tax
```

`orders.discount_amount` và `orders.promotion_discount_amount` cùng lưu số promotion đã trừ trong phiên bản chỉ hỗ trợ một promotion. Không cộng hai cột này lần nữa khi tính total.

Shipping method khách được chọn chỉ gồm `standard` và `express`, phải đang active trong database. Dòng cấu hình `free` không phải lựa chọn trực tiếp; promotion `shipping` đưa phí của phương thức đã chọn về 0.

## 7. Promotion

Một đơn dùng tối đa một mã promotion. PHP chuẩn hóa mã bằng trim + uppercase và xác minh:

- `is_active = 1`.
- `starts_at` đã bắt đầu hoặc NULL.
- `ends_at` chưa hết hạn hoặc NULL.
- Đạt `minimum_order_amount` nếu có.
- Chưa vượt `usage_limit`; số lần dùng được đếm từ `orders.promotion_code` với trạng thái không phải `cancelled`.
- `discount_type` chỉ nhận `percent`, `flat`, `shipping`.

Percent được giới hạn logic từ 0 đến 100. Flat discount không vượt subtotal. Mã không hợp lệ không được âm thầm bỏ qua; quote và place-order trả lỗi để user biết.

## 8. Địa chỉ checkout

- Checkout tải danh sách địa chỉ active bằng `listUserAddresses()`.
- Địa chỉ mặc định được chọn ban đầu. User có thể chọn địa chỉ phụ.
- `address_id` gửi lên phải thuộc user và chưa soft delete.
- Place-order đọc và khóa địa chỉ đã chọn trong transaction trước khi snapshot.
- Snapshot lưu toàn bộ recipient, phone, country, province/district/ward names, address line và postal code vào `order_shipping_addresses`.
- Sửa/xóa địa chỉ trong My Profile sau này không thay đổi đơn cũ.

Nếu user chưa có địa chỉ, `checkout.php` hiển thị form địa chỉ dùng dataset/dropdown Đợt 2. POST `action=create_checkout_address` gọi `createUserAddress()` rồi redirect lại Checkout; địa chỉ đầu tiên tự thành mặc định. Việc thêm địa chỉ là request riêng, không nằm trong transaction đặt hàng.

## 9. Transaction đặt hàng

`placeOrder()` sở hữu transaction và thực hiện theo thứ tự:

1. Xác minh user active và khóa row user.
2. Xác minh single-use checkout token.
3. Chuẩn hóa cart.
4. Đọc và khóa toàn bộ product row theo thứ tự ID tăng dần để giảm nguy cơ deadlock.
5. Xác minh status, giá và `stock_quantity >= quantity`.
6. Đọc shipping method và promotion canonical.
7. Khóa địa chỉ thuộc user.
8. Tính lại toàn bộ totals.
9. Tạo `orders` với `status = pending`, `placed_at = NOW()`.
10. Tạo một `order_shipping_addresses` snapshot.
11. Tạo `order_items` với SKU/name/image/price snapshot.
12. Với từng item: trừ tồn kho bằng update có điều kiện và tạo `inventory_movements` loại `order_placed`, `quantity_delta` âm, liên kết `order_item_id`.
13. Tạo `payments` với method đã chọn, `status = pending`, amount bằng total.
14. Tạo `order_status_histories` trạng thái `pending`, `changed_by_user_id` là user hiện tại.
15. Commit.

Bất kỳ lỗi nào đều rollback toàn bộ. Dịch vụ không gọi address mutation service bên trong transaction. Nếu một update tồn kho có `rowCount() !== 1`, coi là hết hàng và rollback.

## 10. Chống đặt trùng

- Khi render Checkout, server tạo `checkout_token` ngẫu nhiên 32 byte và lưu trong session.
- Form place-order gửi token cùng CSRF.
- Server dùng `hash_equals()` và chỉ chấp nhận token hiện tại.
- Sau commit thành công, token bị xóa/rotate trước khi trả response.
- PHP session locking tuần tự hóa hai request cùng session; request thứ hai không còn token hợp lệ.
- Khi đặt hàng thất bại và rollback, token được giữ để user sửa lỗi và thử lại.

Order number có dạng `LMN-YYYYMMDD-XXXXXXXX`, phần cuối từ random bytes. UNIQUE index là lớp bảo vệ collision; service retry tạo order number tối đa ba lần trước khi trả lỗi chung.

## 11. Trang xác nhận và cart cleanup

Sau thành công, server redirect:

```text
order-success.php?order=LMN-...
```

Trang xác nhận chỉ tải đơn khi `orders.user_id = currentUserId()`. Trang render cờ JavaScript `window.LUMENORA_ORDER_PLACED = true`; `js/checkout.js` xóa `glowcare_cart` và cập nhật cart badge. Refresh trang xác nhận không tạo lại đơn.

## 12. Lịch sử và chi tiết đơn

My Profile thêm tab **Đơn hàng**:

- Danh sách phân trang 10 đơn/trang, mới nhất trước.
- Hiển thị order number, ngày đặt, tổng tiền, payment method và trạng thái.
- Empty state khi chưa có đơn.

`order-detail.php?order=LMN-...`:

- Query luôn ràng buộc `order_number` và `user_id`.
- Hiển thị items snapshot, totals, shipping method, payment, status history và shipping-address snapshot.
- User A không thể suy luận hoặc xem đơn của user B; trả trang không tìm thấy chung.

## 13. Error handling

- Cart hoặc promotion sai: giữ cart, hiển thị lỗi cụ thể và cho quote lại.
- Thiếu tồn kho: rollback, trả tên sản phẩm bị thiếu và tồn hiện tại nhưng không lộ SQL.
- Địa chỉ không còn hợp lệ: yêu cầu chọn/thêm địa chỉ khác.
- CSRF/checkout token sai: không tạo đơn; yêu cầu tải lại Checkout.
- PDO/transaction lỗi: rollback và trả thông báo thử lại chung.
- JSON API luôn trả đúng content type và không render PHP warning/stack trace.

## 14. Testing

Service tests chạy trên MySQL với fixture có cleanup/rollback phù hợp:

- Cart normalization, duplicate merge, quantity limit và unknown product.
- Quote bỏ qua price/name giả từ client.
- Shipping chỉ nhận standard/express active.
- Promotion percent/flat/shipping, min amount, thời hạn và usage limit.
- Công thức subtotal/discount/shipping/tax/total chính xác đến cent.
- Địa chỉ khác user hoặc đã xóa bị từ chối.
- Place-order tạo đủ order, snapshot, items, payment, status history và inventory movements.
- Tồn kho giảm đúng; thiếu tồn kho rollback không để lại bất kỳ row giao dịch nào.
- Snapshot không đổi khi địa chỉ/product thay đổi sau đơn.
- Checkout token dùng một lần; retry sau lỗi vẫn dùng được.
- Order list/detail chỉ trả dữ liệu của owner.
- Order detail dùng snapshot thay vì dữ liệu hiện tại.

HTTP E2E:

1. Tạo user và hai địa chỉ.
2. Đưa cart vào localStorage-compatible payload.
3. Quote và kiểm tra server price.
4. Đặt COD với địa chỉ phụ.
5. Kiểm tra redirect success và cart-clear flag.
6. Kiểm tra Profile có đơn mới và detail có snapshot đúng.
7. Gửi lại checkout token cũ và xác nhận không tạo đơn thứ hai.
8. Đặt vượt tồn kho và xác nhận rollback.
9. Mark test user inactive; không hard-delete dữ liệu giao dịch.

## 15. Ngoài phạm vi

- Cổng thanh toán thật, webhook và hoàn tiền.
- Admin xử lý/tracking/hủy đơn.
- Đồng bộ cart/wishlist đa thiết bị.
- Guest checkout.
- Nhiều promotion trên một đơn.
- Tính phí vận chuyển theo vùng/đơn vị vận chuyển thật.
