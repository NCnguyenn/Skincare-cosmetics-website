# Báo Cáo Triển Khai Database Lumenora

## Tổng Quan

Quá trình chuyển đổi từ JSON mock sang cơ sở dữ liệu MySQL thật đã hoàn tất. Lumenora hiện tại hoạt động dựa trên PDO PHP để kết nối với CSDL MySQL 8.4 cục bộ (Laragon).

Quá trình này giữ nguyên vẹn 100% logic UI và các thành phần giao diện hiện có của Shop, Blog, Wishlist, Cart và Quiz. Mọi thay đổi đều được thực hiện thông qua Data Access Layer (`db.php`) nhằm cô lập backend và frontend.

## Chi Tiết Các Hạng Mục Đã Hoàn Thành

### 1. Tạo Cấu Trúc Database (`database/migrations/`)
Đã triển khai thành công 5 file SQL migration theo đúng tài liệu thiết kế để tạo 22 bảng:
- **`001_identity.sql`**: Bảng `users`, `password_resets`, `addresses`.
- **`002_catalog.sql`**: Bảng `brands`, `product_categories`, `product_types`, `products`, `product_images`, `inventory_movements`.
- **`003_blog.sql`**: Bảng `blog_categories`, `blog_posts`, `blog_post_products`, `blog_post_links`.
- **`004_commerce.sql`**: Bảng `shipping_methods`, `promotions`, `orders`, `order_shipping_addresses`, `order_items`, `payments`, `order_status_histories`.
- **`005_site.sql`**: Bảng `newsletter_subscribers`, `contact_messages`.

### 2. Seed Data (`database/seeds/`)
Dữ liệu mẫu từ các file JSON cũ đã được chuyển đổi thành các file SQL sử dụng lệnh `INSERT ... ON DUPLICATE KEY UPDATE` để đảm bảo an toàn khi chạy lại nhiều lần.
- **`001_catalog.sql`**: 18 sản phẩm được gán mã SKU riêng (GC-001 đến GC-018) và gán `legacy_id` đúng theo ID trong `products.json` cũ để duy trì sự tương thích (có chứa ký tự `%` ở các ID đặc biệt).
- **`002_blog.sql`**: 8 bài viết blog được chuyển vào database với đầy đủ metadata, thẻ category và liên kết đến sản phẩm (bảng `blog_post_products`) và liên kết ngoài.
- **`003_store_configuration.sql`**: Các phương thức vận chuyển và mã khuyến mãi. Nổi bật nhất, mã khuyến mãi đã được cấu hình thành **`GLOW10`** (thay vì PROMO10) để đồng bộ với UI giỏ hàng hiện tại.

### 3. Cập Nhật PHP Codebase
- **`config/database.php`**: Thiết lập PDO singleton và module đọc `dotenv`. Đảm bảo kết nối tới cơ sở dữ liệu và xử lý UTF-8. Tệp `.env` cũng được tạo.
- **`db.php`**: Được viết lại hoàn toàn. Các hàm API truy xuất (`getProducts`, `getProductById`, v.v.) hiện tại sử dụng cơ sở dữ liệu SQL để nạp dữ liệu vào một cấu trúc mảng nội bộ (hash map). Điều này giúp UI (vốn chờ cấu trúc JSON cũ) có thể hoạt động liền mạch mà không cần sửa đổi nào.
- **`blog.php` / `article.php`**: Cập nhật hàm gọi danh sách bài blog qua hàm `getBlogPosts()` và `getBlogPostBySlug()` do PDO cung cấp.
- **`subscribe.php` / `contact.php`**: Viết lại để lưu trực tiếp vào CSDL MySQL thay vì thao tác trên file flat (`data/subscribers.json` hay bỏ qua tin nhắn) qua hàm `saveSubscriber` và `saveContactMessage`.

## Kiểm Thử Tính Tương Thích
- Bản kiểm tra cơ sở dữ liệu ban đầu xác nhận 18 sản phẩm và 8 bài blog; các kiểm thử duy trì hiện nằm trong `tests/` và `scripts/test_*.php`.
- Giao diện shop cũ vẫn hoạt động trơn tru dựa trên mảng JSON tương thích do PDO build.
- LocalStorage cho giỏ hàng, Wishlist không bị lỗi nhờ `legacy_id` được giữ nguyên làm khóa tìm kiếm trong code backend.
- Quá trình deploy lại seed an toàn mà không bị duplicate nhờ các constraints UNIQUE.

## Hướng Dẫn Deploy Lại (Tuỳ Chọn)
Nếu bạn muốn chạy lại các SQL file trong tương lai:
1. Mở cmd trong folder dự án Lumenora.
2. Đăng nhập mysql `mysql -u root` và chạy `USE lumenora;`.
3. Chạy lệnh `SOURCE` cho tất cả các file migration và seed theo thứ tự.

## Phase 2: Profile and Address Management

- Profile editing is live for full name, date of birth, gender, and phone number. The account email remains immutable and is never accepted as an editable profile field.
- Multi-address management is live, including create, list, edit, soft delete, default-address promotion, and automatic reassignment of the default when the current default is deleted.
- Province, district, and ward combinations are validated server-side against the bundled `assets/data/vn-locations.json` dataset before an address is persisted.
- Checkout integration and order history remain explicitly pending for Phase 3.

## Synchronization update — 2026-07-31

The older product counts in this historical report are no longer the runtime source of truth. The current MySQL database contains 29 products, with 19 active and 10 intentionally inactive under migration `011_catalog_backend_sync.sql`. User catalog hydration remains PDO-backed through `db.php`; no runtime page reads `products.json` as its product source.

The synchronization migration also removes the stale product-17 gallery path, restores the canonical UTF-8 trademark product name, and keeps the ten approved products hidden until Admin activation. SePay credentials now come from environment/database configuration rather than tracked source defaults, and webhook/simulation responses no longer expose exception details.
