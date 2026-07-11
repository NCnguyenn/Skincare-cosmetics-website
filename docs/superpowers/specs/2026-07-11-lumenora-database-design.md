# Thiết kế database Lumenora (bản demo)

**Ngày:** 2026-07-11

**Hệ quản trị:** MySQL 8.4 trong Laragon

**Công cụ quản trị:** phpMyAdmin 6

**Tên database:** `lumenora`

## 1. Mục tiêu và phạm vi

Lumenora hiện là một website PHP có giao diện hoàn chỉnh nhưng phần lớn dữ liệu động vẫn là demo:

- `products.json` chứa 18 sản phẩm và `blogs.json` chứa 8 bài viết.
- `login.php`, `register.php` và `profile.php` chưa có dữ liệu tài khoản thật.
- `cart.php`, `wishlist.php` và `checkout.php` dùng `localStorage`/`sessionStorage`.
- `subscribe.php` ghi email vào JSON; `contact.php` không lưu tin nhắn.

Mục tiêu của thiết kế này là đưa **dữ liệu nghiệp vụ** vào MySQL để website có tài khoản, hồ sơ, catalog, bài viết, địa chỉ, checkout và lịch sử đơn hàng thật. Đây là sản phẩm demo cho giảng viên, nên thiết kế chọn **22 bảng cốt lõi**: đủ chuẩn hoá, có khóa ngoại và lịch sử giao dịch, nhưng không tạo bảng cho những chức năng chưa có yêu cầu nghiệp vụ thực tế.

Không đưa vào database ở giai đoạn này:

- Lịch sử `recently_viewed`: chỉ là tiện ích ẩn danh theo trình duyệt.
- Câu hỏi quiz và wishlist/giỏ hàng đồng bộ: có thể làm ở đợt sau khi cần đa thiết bị. Quiz hiện là cấu hình JavaScript tĩnh; wishlist/giỏ hàng hiện là trạng thái giao diện.
- Cổng thanh toán thật, dữ liệu thẻ ngân hàng, kho nhiều chi nhánh, đánh giá sản phẩm hoặc phân quyền quản trị chi tiết.

## 2. Quy ước kỹ thuật

- Engine: `InnoDB`; charset `utf8mb4`; collation `utf8mb4_0900_ai_ci`.
- Khóa chính chuẩn: `id BIGINT UNSIGNED AUTO_INCREMENT`.
- Tiền: `DECIMAL(12,2)`, không dùng `FLOAT`/`DOUBLE`.
- Ngày giờ: `DATETIME` theo timezone ứng dụng; các bảng nghiệp vụ có `created_at`, `updated_at`.
- Mã URL: `slug VARCHAR(191) UNIQUE`; không dùng ID số nội bộ trong URL công khai.
- Mật khẩu: chỉ lưu `password_hash` do `password_hash()` tạo ra; xác thực bằng `password_verify()`.
- Không xoá cứng user, sản phẩm hoặc địa chỉ đã liên quan đến đơn. Dùng `status` hoặc `deleted_at`.
- PHP dùng PDO và prepared statements. Session chỉ giữ `user_id` sau đăng nhập, không giữ thông tin hồ sơ/địa chỉ/đơn hàng.

## 3. Tổng quan schema

```mermaid
erDiagram
    USERS ||--o{ ADDRESSES : owns
    USERS ||--o{ ORDERS : places
    USERS ||--o{ PASSWORD_RESETS : requests

    BRANDS ||--o{ PRODUCTS : has
    PRODUCT_CATEGORIES ||--o{ PRODUCTS : groups
    PRODUCT_TYPES ||--o{ PRODUCTS : classifies
    PRODUCTS ||--o{ PRODUCT_IMAGES : has
    PRODUCTS ||--o{ INVENTORY_MOVEMENTS : changes

    BLOG_CATEGORIES ||--o{ BLOG_POSTS : groups
    BLOG_POSTS ||--o{ BLOG_POST_PRODUCTS : recommends
    PRODUCTS ||--o{ BLOG_POST_PRODUCTS : appears_in
    BLOG_POSTS ||--o{ BLOG_POST_LINKS : cites

    ORDERS ||--|| ORDER_SHIPPING_ADDRESSES : snapshots
    ORDERS ||--|{ ORDER_ITEMS : contains
    ORDERS ||--o{ PAYMENTS : records
    ORDERS ||--o{ ORDER_STATUS_HISTORIES : tracks
    PRODUCTS o|--o{ ORDER_ITEMS : references
    SHIPPING_METHODS ||--o{ ORDERS : selected_for
    PROMOTIONS o|--o{ ORDER_PROMOTIONS : snapshots
    ORDERS ||--o{ ORDER_PROMOTIONS : applies
```

## 4. Danh sách 22 bảng

Mọi bảng bên dưới có `id`, `created_at`, `updated_at` trừ bảng nối được ghi rõ khóa ghép.

### 4.1. Tài khoản và hồ sơ (3 bảng)

| Bảng | Cột quan trọng | Khóa và quy tắc |
|---|---|---|
| `users` | `email VARCHAR(254)`, `password_hash VARCHAR(255)`, `full_name VARCHAR(120) NULL`, `phone VARCHAR(30) NULL`, `date_of_birth DATE NULL`, `gender VARCHAR(20) NULL`, `role VARCHAR(20)`, `profile_completed TINYINT(1)`, `status VARCHAR(20)`, `default_address_id BIGINT NULL`, `terms_accepted_at DATETIME NULL` | PK `id`; UNIQUE `email`; `role` mặc định `customer`; `status` mặc định `active`; tạo xong đăng ký có `profile_completed = 0`. |
| `password_resets` | `user_id`, `token_hash CHAR(64)`, `expires_at`, `used_at NULL` | PK `id`; FK `user_id -> users.id`; UNIQUE `token_hash`; chỉ dùng khi làm quên mật khẩu thật. |
| `addresses` | `user_id`, `recipient_name`, `phone`, `country_code CHAR(2)`, `province_code/name`, `district_code/name`, `ward_code/name`, `address_line`, `postal_code NULL`, `deleted_at NULL` | PK `id`; FK `user_id -> users.id`; index `(user_id, deleted_at)`; soft delete khi người dùng xoá. |

**Địa chỉ mặc định:** không dùng cột `is_default` trên nhiều dòng địa chỉ. `users.default_address_id` là địa chỉ mặc định duy nhất. Trong migration, thêm UNIQUE `(id, user_id)` ở `addresses`, rồi tạo FK ghép `(default_address_id, id)` từ `users` sang `(id, user_id)` của `addresses`. Ràng buộc này bảo đảm user không thể chọn địa chỉ của người khác làm mặc định.

### 4.2. Catalog sản phẩm (6 bảng)

| Bảng | Cột quan trọng | Khóa và quy tắc |
|---|---|---|
| `brands` | `name`, `slug`, `is_active` | UNIQUE `name`, `slug`. Seed hiện tại có `GlowCare`. |
| `product_categories` | `name`, `slug`, `description NULL`, `sort_order`, `is_active` | UNIQUE `name`, `slug`. Seed: Skincare, Bodycare, Suncare. |
| `product_types` | `name`, `slug`, `sort_order`, `is_active` | UNIQUE `name`, `slug`. Seed: Cleansers, Toners, Serums, Moisturizers, Masks, Sunscreens. |
| `products` | `sku`, `slug`, `name`, `brand_id`, `category_id`, `product_type_id`, `skin_type VARCHAR(50)`, `price`, `stock_quantity`, `short_description`, `product_detail`, `benefits`, `how_to_use`, `published_at NULL`, `status` | PK `id`; UNIQUE `sku`, `slug`; FK tới brand/category/type; `status` là `draft`, `active` hoặc `archived`. `skin_type` giữ một giá trị vì toàn bộ dữ liệu hiện tại chỉ có một loại da/sản phẩm. |
| `product_images` | `product_id`, `image_path`, `alt_text NULL`, `sort_order`, `is_primary` | FK `product_id -> products.id`; UNIQUE `(product_id, sort_order)`. Lưu ảnh chính và gallery hiện có. |
| `inventory_movements` | `product_id`, `order_item_id NULL`, `movement_type`, `quantity_delta`, `note NULL` | FK tới sản phẩm; index `(product_id, created_at)`. Mỗi lần đặt/hủy đơn phải có dòng lịch sử thay đổi tồn kho. |

`rating` và `reviews` hiện trong JSON chỉ là số liệu demo tổng hợp, không có nội dung review gốc. Vì chưa có UI review, không tạo bảng review giả. Giao diện có thể giữ các số seed ban đầu trong `products` dưới tên `rating_cached`, `review_count_cached`, rồi thay bằng bảng review khi chức năng đó thực sự được xây dựng.

### 4.3. Blog (4 bảng)

| Bảng | Cột quan trọng | Khóa và quy tắc |
|---|---|---|
| `blog_categories` | `name`, `slug`, `description NULL` | UNIQUE `name`, `slug`. |
| `blog_posts` | `slug`, `title`, `author_name`, `category_id`, `cover_image_path`, `content_html`, `published_at NULL`, `status` | UNIQUE `slug`; FK `category_id -> blog_categories.id`; index `(category_id, status, published_at)`. |
| `blog_post_products` | `post_id`, `product_id`, `sort_order` | PK ghép `(post_id, product_id)`; FK tới post và product. Thay mảng `relatedProducts`. |
| `blog_post_links` | `post_id`, `label`, `url`, `sort_order` | PK `id`; FK `post_id -> blog_posts.id`. Thay mảng `externalLinks`. |

Không cần bảng tác giả vì code hiện tại chỉ hiển thị text `author`, chưa có tài khoản hoặc trang quản lý tác giả.

### 4.4. Checkout, đơn hàng và thanh toán mô phỏng (7 bảng)

| Bảng | Cột quan trọng | Khóa và quy tắc |
|---|---|---|
| `shipping_methods` | `code`, `name`, `fee`, `estimated_days_min`, `estimated_days_max`, `is_active` | UNIQUE `code`. Seed Standard Delivery ($5.99) và Express Delivery ($14.99). |
| `promotions` | `code`, `discount_type`, `discount_value`, `minimum_order_amount NULL`, `starts_at NULL`, `ends_at NULL`, `usage_limit NULL`, `is_active` | UNIQUE `code`. Seed: `PROMO10`, `FREESHIP`, `WELCOME5`. |
| `orders` | `order_number`, `user_id`, `status`, `shipping_method_id`, `currency CHAR(3)`, `subtotal_amount`, `discount_amount`, `shipping_amount`, `tax_rate`, `tax_amount`, `total_amount`, `placed_at` | UNIQUE `order_number`; FK user/shipping method; index `(user_id, created_at)` và `(status, created_at)`. |
| `order_shipping_addresses` | `order_id`, `source_address_id NULL`, `recipient_name`, `phone`, `country_code`, `province_name`, `district_name`, `ward_name`, `address_line`, `postal_code NULL` | UNIQUE `order_id`; FK tới order. Đây là snapshot; không đọc lại địa chỉ hiện tại khi hiển thị đơn cũ. |
| `order_items` | `order_id`, `product_id NULL`, `product_sku`, `product_name`, `image_path`, `unit_price`, `quantity`, `line_total` | FK `order_id`; `product_id` có thể NULL để vẫn giữ lịch sử nếu product bị archive. |
| `payments` | `order_id`, `method`, `status`, `amount`, `reference_code NULL`, `paid_at NULL` | FK order; `method`: `cod` hoặc `bank_transfer`; không có số thẻ. |
| `order_status_histories` | `order_id`, `status`, `note NULL`, `changed_by_user_id NULL` | FK order/user; index `(order_id, created_at)`; lịch sử `pending`, `confirmed`, `shipping`, `completed`, `cancelled`. |

`order_promotions` là bảng nối nhưng không tính là bảng độc lập trong phạm vi 22 vì có thể lưu một mã khuyến mãi duy nhất trực tiếp ở `orders` trong bản demo: thêm `promotion_code NULL` và `promotion_discount_amount` vào `orders`. Khi website cần áp dụng nhiều chương trình trên cùng đơn, tách thành bảng nối ở migration sau.

### 4.5. Dữ liệu website (2 bảng)

| Bảng | Cột quan trọng | Khóa và quy tắc |
|---|---|---|
| `newsletter_subscribers` | `email`, `status`, `subscribed_at`, `unsubscribed_at NULL` | UNIQUE `email`. Thay `data/subscribers.json`. |
| `contact_messages` | `name`, `email`, `subject`, `message`, `status`, `handled_at NULL` | PK `id`; index `(status, created_at)`. Thay thông báo thành công không lưu dữ liệu. |

> Tổng: 3 + 6 + 4 + 7 + 2 = **22 bảng**.

## 5. Khóa ngoại và hành vi xoá

- `users -> addresses`: không xoá cứng user. Khi cần đóng tài khoản, đổi `users.status = 'inactive'`.
- `products -> product_images`, `blog_posts -> blog_post_products/blog_post_links`: có thể `ON DELETE CASCADE` vì đây là dữ liệu phụ thuộc nội dung.
- `products -> order_items`: không cascade. Product được archive; `order_items` giữ snapshot để lịch sử đơn không hỏng.
- `orders -> order_items/order_shipping_addresses/payments/order_status_histories`: không xoá order; dữ liệu giao dịch phải tồn tại.
- `addresses -> order_shipping_addresses.source_address_id`: dùng `ON DELETE SET NULL` nếu sau này cần xoá cứng. Bản demo ưu tiên soft delete địa chỉ.
- `brands`, `product_categories`, `product_types`, `shipping_methods`: `ON DELETE RESTRICT` nếu còn được dùng.

## 6. Index cần tạo

- `users(email)` UNIQUE.
- `products(sku)` UNIQUE; `products(slug)` UNIQUE; `(category_id, product_type_id, status, price)` cho filter Shop.
- `product_images(product_id, sort_order)` UNIQUE.
- `blog_posts(category_id, status, published_at)`.
- `addresses(user_id, deleted_at)`.
- `orders(user_id, created_at)` và `orders(status, created_at)`.
- `order_items(order_id)` và `order_items(product_id)`.
- `inventory_movements(product_id, created_at)`.
- `contact_messages(status, created_at)`.

## 7. Dữ liệu seed ban đầu

| Nguồn | Cách nạp | Dữ liệu |
|---|---|---|
| `products.json` | Script seed chuyển 18 object thành brand, category, type, product và product image | 18 sản phẩm; đường dẫn ảnh giữ nguyên dưới thư mục `images/`. |
| `blogs.json` | Script seed chuyển category, post, related products và external links | 8 bài viết. |
| Dữ liệu cấu hình | SQL seed viết tay | 1 brand, 3 category, 6 product type, 2 shipping method, 3 promotion. |
| Dữ liệu demo | SQL seed tùy chọn | 1 admin, 1 khách hàng, 2 địa chỉ, 1-2 đơn ở trạng thái completed để minh họa hồ sơ/đơn hàng. |

Không seed mật khẩu dạng text. Tài khoản demo phải được tạo bằng PHP để có `password_hash`, hoặc nhập sẵn hash đã tạo bằng `password_hash()`.

## 8. Luồng dữ liệu bắt buộc

### Đăng ký và hoàn thiện hồ sơ

1. `register.php` nhận email, password, password confirmation.
2. Tạo `users` với password hash, `profile_completed = 0`.
3. Đăng nhập ngay, session chỉ lưu `user_id`.
4. Chuyển tới `profile-setup.php` để cập nhật tên, ngày sinh, giới tính và số điện thoại.
5. Cập nhật `profile_completed = 1`, sau đó về Home.

### Checkout

1. User chọn địa chỉ mặc định; nếu không có, chọn địa chỉ có nhiều đơn `completed` nhất; nếu vẫn không có thì hiển thị form thêm địa chỉ.
2. PHP đọc lại sản phẩm, giá, tồn kho, mã giảm giá và phí giao từ database. Không dùng giá/tổng do JavaScript gửi.
3. Trong một transaction: tạo `orders`, tạo snapshot `order_shipping_addresses`, tạo `order_items`, tạo `payments`, ghi `inventory_movements`, giảm tồn kho.
4. Nếu lỗi hoặc thiếu tồn kho: rollback toàn bộ transaction.
5. Khi hủy đơn: thêm inventory movement hoàn hàng, đổi order status và ghi lịch sử status.

## 9. Kế hoạch tạo bằng phpMyAdmin 6

1. Trong Laragon, bảo đảm MySQL 8.4 đang chạy.
2. Mở **Menu Laragon → MySQL → phpMyAdmin 6**.
3. Tạo database `lumenora` với collation `utf8mb4_0900_ai_ci`.
4. Lưu SQL vào project thay vì chỉ chạy thủ công trong phpMyAdmin:

   ```text
   database/
     migrations/
       001_identity.sql
       002_catalog.sql
       003_blog.sql
       004_commerce.sql
       005_site.sql
     seeds/
       001_catalog.sql
       002_blog.sql
       003_store_configuration.sql
   ```

5. Chạy các migration theo thứ tự trên tab **Import** hoặc **SQL** của phpMyAdmin.
6. Chạy seed, kiểm tra foreign key, dữ liệu catalog, blog và các index.
7. Tạo backup trước mỗi thay đổi lớn: **Export → Custom → Add DROP TABLE / IF EXISTS → Save output to file**.
8. Chụp minh chứng cho giảng viên: danh sách bảng, tab Structure của `orders`, Relation view/Designer và dữ liệu các bảng seed.

## 10. Lộ trình code sau khi database được tạo

1. **Đợt 1 — Auth:** PDO config, users, password resets, đăng ký/đăng nhập/đăng xuất, wizard hoàn thiện hồ sơ.
2. **Đợt 2 — Catalog và nội dung:** thay `db.php`, products JSON và blogs JSON bằng query PDO; seed xong trước khi chuyển trang.
3. **Đợt 3 — Profile:** cập nhật thông tin cá nhân, CRUD địa chỉ, địa chỉ mặc định, lịch sử đơn.
4. **Đợt 4 — Checkout:** tạo đơn và payment mô phỏng thật, snapshot địa chỉ, order items, tồn kho và promotion.
5. **Đợt 5 — Tùy chọn:** chuyển cart/wishlist sang database theo tài khoản, lưu lịch sử quiz, thêm reviews hoặc cổng thanh toán thật.

## 11. Kiểm tra trước khi nghiệm thu

- Đăng ký email trùng bị chặn bởi validation và UNIQUE index.
- Password trong database là hash, không phải text.
- User A không đọc/sửa địa chỉ, wishlist hay đơn của user B.
- Sửa/xóa địa chỉ sau đặt hàng không thay đổi snapshot của đơn cũ.
- Sửa giá sản phẩm không thay đổi `unit_price` trong đơn cũ.
- Đặt hàng vượt tồn kho bị rollback.
- Mã khuyến mãi hết hạn/không hợp lệ không được áp dụng.
- Export database có thể import lại trên Laragon và dựng đúng schema + seed.
