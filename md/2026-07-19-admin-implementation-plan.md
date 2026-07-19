# Lumenora Admin Implementation Plan

> Implementation status (2026-07-19): completed inline. All ten tasks were implemented with red/green contract tests, per-task commits, User regression checks, and the final Admin browser release gate. This file remains the architectural checklist and handoff reference.

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Xây dựng khu vực Admin đơn giản, server-rendered, đầy đủ nghiệp vụ cho dự án Lumenora; Admin đăng nhập qua `login.php`, được chuyển tới `/admin/`, và mọi dữ liệu Admin tạo/sửa/xóa đều an toàn với User storefront.

**Architecture:** Dùng chung session và database hiện tại, thêm `requireAdminUser()` dựa trên `users.role = 'admin'`, không tạo RBAC nhiều tầng và không tạo logic commerce thứ hai. Admin dùng layout PHP riêng với các JSON endpoint nhỏ cho thao tác trạng thái/upload/dashboard; các service Admin bọc transaction, validation và audit nhưng tái sử dụng quote/order/catalog rules hiện có.

**Tech Stack:** PHP 8.3, PDO/MySQL 8, Bootstrap 5 hiện có, Font Awesome hiện có, vanilla JavaScript, CSS tokens dùng lại từ `css/custom.css`, Puppeteer Core cho browser smoke tests, PowerShell và MySQL CLI.

## Global Constraints

- Chỉ có một vai trò Admin: `users.role = 'admin'`.
- Admin dùng chung `login.php`, session, CSRF và `logout.php` với User.
- Không sửa lại logic tính giá, shipping, promotion, tax hoặc order placement; Admin gọi service canonical hiện tại.
- `legacy_id`, SKU và slug phải duy trì uniqueness; `legacy_id` không được đổi sau khi sản phẩm có liên kết Cart/order/blog.
- Sản phẩm chỉ được active/User-visible khi có primary image tồn tại và resolvable bằng cùng resolver của `db.php`.
- Xóa product/customer/content là soft-delete hoặc đổi status; không hard-delete bản ghi đã được tham chiếu bởi order, inventory hoặc lịch sử.
- Financial snapshot trong `orders`, `order_items`, `order_shipping_addresses` là bất biến sau khi đặt hàng.
- Mọi POST cần CSRF, prepared statements, server-side validation và transaction khi chạm nhiều bảng.
- Mọi thay đổi Admin ghi `admin_audit_logs`; không ghi password hash, token hoặc secret vào JSON audit.
- Admin dùng phong cách Lumenora của User: Cormorant Garamond cho heading, Manrope cho UI, cream/paper background, charcoal ink, oxblood accent, đường kẻ mảnh và khoảng thở editorial; layout Admin ưu tiên tốc độ thao tác, không sao chép hero/marketing layout của User.
- Mỗi task phải có test đỏ trước implementation, test xanh sau implementation và một commit riêng.
- Không bắt đầu viết Admin code cho task sau khi task trước chưa pass toàn bộ test liên quan.

---

## Giai đoạn 0 — Foundation, database và quyền Admin

### Task 1: Migration 007 và Admin auth guard

**Files:**
- Create: `database/migrations/007_admin_foundation.sql`
- Create: `lib/admin_auth.php`
- Modify: `lib/auth_service.php`
- Modify: `login.php`
- Test: `tests/admin_auth_test.php`
- Test: `tests/admin_migration_test.php`

**Interfaces:**
- `authenticateUser(PDO $db, string $email, string $password): ?array` trả thêm `role` nhưng giữ nguyên các field User hiện tại.
- `adminFindActiveUser(PDO $db, int $userId): ?array` là core prepared lookup dùng chung cho HTML/API guard.
- `requireAdminUser(PDO $db): array` trả user active có `id`, `email`, `full_name`, `role`; unauthorized HTML requests redirect `login.php`.
- `requireAdminApiUser(PDO $db): array` dùng cùng core lookup nhưng trả JSON `401/403` thay vì redirect để API client không nhận HTML.
- `isAdminUser(PDO $db, int $userId): bool` trả true duy nhất khi user active và role đúng `admin`.

- [ ] **Step 1: Viết test đỏ cho role redirect và guard**

Trong `tests/admin_auth_test.php`, tạo user fixture `customer` và `admin` bằng transaction; test `authenticateUser()` trả đúng role, `isAdminUser()` phân biệt hai tài khoản, và source `login.php` có nhánh role-first trước `profile_completed`.

```php
$admin = authenticateUser($db, 'admin-auth@example.test', 'ValidPassword123');
adminAuthAssert(($admin['role'] ?? null) === 'admin', 'Admin role must be returned by authentication.');
adminAuthAssert(isAdminUser($db, (int) $admin['id']), 'Active admin must pass the Admin guard.');
adminAuthAssert(!isAdminUser($db, $customerId), 'Customer must not pass the Admin guard.');
adminAuthAssert(str_contains(file_get_contents(__DIR__ . '/../login.php'), "\$user['role'] === 'admin'"), 'Login must route Admin before profile completion.');
```

- [ ] **Step 2: Chạy test đỏ**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests\admin_auth_test.php
```

Expected: FAIL vì `authenticateUser()` chưa trả role và chưa có `isAdminUser()`.

- [ ] **Step 3: Viết migration 007**

Migration phải đặt `SET NAMES utf8mb4`, thêm index `users(role,status,created_at)` bằng kiểm tra `information_schema`, tạo `admin_audit_logs`, và tạo lại `product_sales` bằng `CREATE TABLE IF NOT EXISTS` để database mới và database hiện tại có cùng schema.

```sql
CREATE TABLE IF NOT EXISTS admin_audit_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    actor_user_id BIGINT UNSIGNED NOT NULL,
    action VARCHAR(80) NOT NULL,
    entity_type VARCHAR(80) NOT NULL,
    entity_id VARCHAR(191) NULL,
    before_json JSON NULL,
    after_json JSON NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(500) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_admin_audit_actor_date (actor_user_id, created_at),
    INDEX idx_admin_audit_entity_date (entity_type, entity_id, created_at),
    CONSTRAINT fk_admin_audit_actor FOREIGN KEY (actor_user_id)
        REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
```

- [ ] **Step 4: Implement guard và login redirect**

`authenticateUser()` phải SELECT `role`; `findUserById()` phải trả `role` để header/guard không cần query trùng. Trong cả nhánh “đã có session” và nhánh POST của `login.php`, dùng thứ tự `role === 'admin' ? 'admin/index.php' : profile flow`.

```php
function requireAdminUser(PDO $db): array {
    $userId = currentUserId();
    if ($userId === null) redirectTo('../login.php');
    $user = adminFindActiveUser($db, $userId);
    if (!$user || $user['role'] !== 'admin') redirectTo('../login.php');
    return $user;
}

function requireAdminApiUser(PDO $db): array {
    $userId = currentUserId();
    if ($userId === null) adminJsonError(401, 'authentication_required');
    $user = adminFindActiveUser($db, $userId);
    if (!$user || $user['role'] !== 'admin') adminJsonError(403, 'admin_access_required');
    return $user;
}

function adminJsonError(int $status, string $code): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'code' => $code], JSON_THROW_ON_ERROR);
    exit;
}
```

- [ ] **Step 5: Chạy migration và test xanh**

```powershell
Get-Content -Raw -Encoding UTF8 database\migrations\007_admin_foundation.sql |
  & 'D:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe' -u root lumenora
& $php tests\admin_migration_test.php
& $php tests\admin_auth_test.php
```

Expected: bảng audit tồn tại, `product_sales` có cùng columns live/schema, auth tests PASS.

- [ ] **Step 6: Commit**

```powershell
git add database/migrations/007_admin_foundation.sql lib/admin_auth.php lib/auth_service.php login.php tests/admin_auth_test.php tests/admin_migration_test.php
git commit -m "feat: add Admin foundation and authentication guard"
```

### Task 2: Audit service và status transition contract

**Files:**
- Create: `lib/admin_audit_service.php`
- Create: `lib/admin_status.php`
- Test: `tests/admin_audit_test.php`
- Test: `tests/admin_status_test.php`

**Interfaces:**
- `recordAdminAudit(PDO $db, int $actorUserId, string $action, string $entityType, string|int|null $entityId, ?array $before, ?array $after): void`
- `adminAllowedOrderTransitions(): array`
- `adminCanTransitionOrder(string $from, string $to): bool`

- [ ] **Step 1: Viết test đỏ** cho JSON before/after, actor, entity indexes và transition matrix `pending → processing|cancelled`, `processing → shipped|cancelled`, `shipped → delivered`, terminal `delivered/cancelled`.
- [ ] **Step 2: Chạy test đỏ** bằng `& $php tests\admin_audit_test.php` và `& $php tests\admin_status_test.php`; expected FAIL vì service chưa tồn tại.
- [ ] **Step 3: Implement service** với `json_encode(..., JSON_THROW_ON_ERROR)`, loại bỏ keys nhạy cảm, insert prepared statement và status map tập trung trong một file.
- [ ] **Step 4: Chạy test xanh** và kiểm tra rollback khi audit insert lỗi trong transaction.
- [ ] **Step 5: Commit** `git add lib tests && git commit -m "feat: add Admin audit and status contracts"`.

## Giai đoạn 1 — Admin design system và shell UI

### Task 3: Layout/sidebar/topbar theo phong cách User

**Files:**
- Create: `admin/_layout.php`
- Create: `admin/partials/sidebar.php`
- Create: `admin/partials/topbar.php`
- Create: `css/admin.css`
- Create: `admin/index.php`
- Test: `tests/admin_layout_contract_test.php`

**Interfaces:**
- Mọi page Admin gọi `requireAdminUser(getDB())` trước khi output, set `$adminPageTitle`, rồi include `admin/_layout.php`.
- Layout cung cấp `$adminUser`, `$adminPageTitle`, `$adminBreadcrumbs` và render `<main class="admin-main">`.

- [ ] **Step 1: Viết test đỏ** kiểm tra layout có `requireAdminUser`, sidebar routes cho 6 module, CSRF logout, CSS tokens `--lumenora-paper`, `--lumenora-ink`, `--lumenora-oxblood`, và không chứa link `href="#"`.
- [ ] **Step 2: Chạy test đỏ** bằng `& $php tests\admin_layout_contract_test.php`; expected FAIL vì `/admin` chưa tồn tại.
- [ ] **Step 3: Implement shell UI** dùng `Cormorant Garamond` headings, `Manrope` body, `#f5f1eb` paper, charcoal sidebar, oxblood active state, thin rules, `@media (max-width: 991.98px)` sidebar drawer, keyboard focus và `prefers-reduced-motion`.
- [ ] **Step 4: Thêm dashboard placeholder có dữ liệu tĩnh rỗng** chỉ để kiểm tra layout; chưa thêm business metrics trong task này.
- [ ] **Step 5: Chạy PHP contract + Puppeteer desktop/mobile** kiểm tra sidebar mở/đóng, không overflow và unauthorized redirect.
- [ ] **Step 6: Commit** `git add admin css/admin.css tests/admin_layout_contract_test.php && git commit -m "feat: add Lumenora Admin design system shell"`.

### Task 4: Dashboard metrics

**Files:**
- Create: `lib/admin_dashboard_service.php`
- Modify: `admin/index.php`
- Create: `admin-api/dashboard.php`
- Test: `tests/admin_dashboard_test.php`

**Interfaces:**
- `adminDashboardSummary(PDO $db, DateTimeImmutable $from, DateTimeImmutable $to): array` trả `revenue`, `orders_by_status`, `low_stock`, `catalog`, `recent_orders`, `recent_messages`.

- [ ] **Step 1: Viết test đỏ** tạo order fixture và product stock thấp, assert aggregate không tính cancelled order vào revenue và lọc ngày theo database timezone.
- [ ] **Step 2: Chạy test đỏ** bằng `& $php tests\admin_dashboard_test.php`; expected FAIL vì service/endpoint chưa tồn tại.
- [ ] **Step 3: Implement aggregate service** dùng prepared SQL, `DateTimeImmutable`, giới hạn ngày hợp lệ và format tiền từ DECIMAL string; không dùng `float` để tính tổng.
- [ ] **Step 4: Render cards/table** trên dashboard và GET endpoint chỉ cho Admin; lỗi trả JSON `401/403/422` đúng status.
- [ ] **Step 5: Chạy service/API/browser tests** và kiểm tra dashboard empty state khi không có contact/order.
- [ ] **Step 6: Commit** `git add lib/admin_dashboard_service.php admin admin-api/dashboard.php tests/admin_dashboard_test.php && git commit -m "feat: add Admin dashboard metrics"`.

## Giai đoạn 2 — Catalog và media

### Task 5: Product/brand/category/type CRUD và media validation

**Files:**
- Create: `lib/admin_catalog_service.php`
- Create: `admin/products.php`
- Create: `admin/product-edit.php`
- Create: `admin-api/product-status.php`
- Create: `admin-api/media-upload.php`
- Create: `admin/brands.php`
- Create: `admin/categories.php`
- Create: `admin/types.php`
- Test: `tests/admin_catalog_test.php`
- Test: `tests/admin_catalog_http_test.php`

**Interfaces:**
- `adminListProducts(PDO $db, array $filters, int $page, int $perPage): array`
- `adminSaveProduct(PDO $db, ?int $productId, array $input, int $actorUserId): array`
- `adminSetProductStatus(PDO $db, string $legacyId, string $status, int $actorUserId): array`
- `adminUploadProductImage(PDO $db, int $productId, array $file, string $altText, int $actorUserId): array`

- [ ] **Step 1: Viết test đỏ** cho create, edit, duplicate SKU/slug/legacy ID, invalid primary image, active product without image, soft delete referenced product, stock movement insert, brand/category/type FK validation, and canonical `getProducts()` visibility.
- [ ] **Step 2: Chạy test đỏ** bằng `& $php tests\admin_catalog_test.php`; expected FAIL vì service/routes chưa tồn tại.
- [ ] **Step 3: Implement catalog service** với transaction; giữ `legacy_id` immutable, validate slug with `/^[a-z0-9]+(?:-[a-z0-9]+)*$/`, validate price as money string, validate stock integer `>= 0`, validate image MIME/size and `catalogImagePath()`.
- [ ] **Step 4: Implement form/endpoint** với field-level errors, CSRF, POST-redirect-GET, filter/search/pagination, primary image selector, gallery ordering, and explicit Activate/Deactivate confirmation.
- [ ] **Step 5: Chạy User regression** `& $php tests\catalog_visibility_test.php`, `& $php tests\home_product_contract_test.php`, browser smoke và Admin catalog tests; verify deactivated products disappear from User without breaking orders.
- [ ] **Step 6: Commit** `git add lib/admin_catalog_service.php admin admin-api tests && git commit -m "feat: add Admin catalog and media management"`.

## Giai đoạn 3 — Orders và customers

### Task 6: Order operations và immutable snapshots

**Files:**
- Create: `lib/admin_order_service.php`
- Create: `admin/orders.php`
- Create: `admin/order-detail.php`
- Create: `admin-api/order-status.php`
- Test: `tests/admin_order_test.php`
- Test: `tests/admin_order_http_test.php`

**Interfaces:**
- `adminListOrders(PDO $db, array $filters, int $page, int $perPage): array`
- `adminFindOrder(PDO $db, string $orderNumber): array`
- `adminTransitionOrder(PDO $db, int $actorUserId, string $orderNumber, string $toStatus, string $note): array`

- [ ] **Step 1: Viết test đỏ** cho list filters, detail hydration, allowed/forbidden transitions, history actor, audit row, no total/item/address mutation, and transaction rollback.
- [ ] **Step 2: Chạy test đỏ** bằng `& $php tests\admin_order_test.php`; expected FAIL vì service chưa tồn tại.
- [ ] **Step 3: Implement list/detail** bằng existing `order_service` query shape plus admin-wide access; always load order item/address/payment/history snapshots.
- [ ] **Step 4: Implement transition transaction**: lock order row, verify matrix, update order status, insert history with `changed_by_user_id`, write audit, commit; invalid transitions return `422`.
- [ ] **Step 5: Implement UI** with status timeline, read-only money/address/item sections, action note, confirmation and empty/not-found states.
- [ ] **Step 6: Chạy order tests + all existing checkout/order tests** and commit `git add lib/admin_order_service.php admin admin-api tests && git commit -m "feat: add Admin order operations"`.

### Task 7: Customer management

**Files:**
- Create: `lib/admin_customer_service.php`
- Create: `admin/customers.php`
- Create: `admin/customer-detail.php`
- Test: `tests/admin_customer_test.php`

**Interfaces:**
- `adminListCustomers(PDO $db, array $filters, int $page, int $perPage): array`
- `adminFindCustomer(PDO $db, int $userId): array`
- `adminSetCustomerStatus(PDO $db, int $actorUserId, int $userId, string $status): array`

- [ ] **Step 1: Viết test đỏ** cho email/name search, active/inactive filter, addresses/order summary, cannot deactivate the last Admin account, and no hard-delete route.
- [ ] **Step 2: Chạy test đỏ** bằng `& $php tests\admin_customer_test.php`; expected FAIL vì service/page chưa tồn tại.
- [ ] **Step 3: Implement customer service** with prepared search, status transaction, audit log, and guard preventing the current/last Admin from being deactivated.
- [ ] **Step 4: Implement list/detail UI** with contact/profile/address/order tabs; password and secrets never shown; customer status action uses POST/CSRF.
- [ ] **Step 5: Chạy tests + browser route smoke** and commit `git add lib/admin_customer_service.php admin tests && git commit -m "feat: add Admin customer management"`.

## Giai đoạn 4 — Content và store settings

### Task 8: Blog/content, contact và newsletter

**Files:**
- Create: `lib/admin_content_service.php`
- Modify: `admin/content.php`
- Create: `admin/blog-edit.php`
- Test: `tests/admin_content_test.php`

**Interfaces:**
- `adminListBlogPosts(PDO $db, array $filters, int $page, int $perPage): array`
- `adminSaveBlogPost(PDO $db, ?int $postId, array $input, int $actorUserId): array`
- `adminSetContactStatus(PDO $db, int $actorUserId, int $messageId, string $status): array`
- `adminSetSubscriberStatus(PDO $db, int $actorUserId, int $subscriberId, string $status): array`

- [ ] **Step 1: Viết test đỏ** for blog category/cover validation, publish/unpublish, related product FK safety, link URL validation, contact status and newsletter status changes.
- [ ] **Step 2: Chạy test đỏ** bằng `& $php tests\admin_content_test.php`; expected FAIL vì service chưa tồn tại.
- [ ] **Step 3: Implement content service** with transaction for post + related products + links, allowed statuses `draft|published|archived`, required category/cover on published posts, and audit records.
- [ ] **Step 4: Implement tabbed content UI** preserving Lumenora typography/colors, with editor textarea first and no untrusted HTML preview; sanitize or render stored `content_html` only through the existing trusted seed/content policy.
- [ ] **Step 5: Chạy content tests + User blog/article browser smoke** and commit `git add lib/admin_content_service.php admin tests && git commit -m "feat: add Admin content management"`.

### Task 9: Shipping và promotions settings

**Files:**
- Create: `lib/admin_settings_service.php`
- Create: `admin/settings.php`
- Create: `admin-api/settings.php`
- Test: `tests/admin_settings_test.php`

**Interfaces:**
- `adminSaveShippingMethod(PDO $db, ?int $id, array $input, int $actorUserId): array`
- `adminSavePromotion(PDO $db, ?int $id, array $input, int $actorUserId): array`
- `adminSetSettingStatus(PDO $db, string $entity, int $id, bool $active, int $actorUserId): array`

- [ ] **Step 1: Viết test đỏ** for shipping fee/estimated-day validation, unique code, promotion percent/flat/shipping ranges, date windows, minimum order, usage limits, and quote compatibility.
- [ ] **Step 2: Chạy test đỏ** bằng `& $php tests\admin_settings_test.php`; expected FAIL vì service/page chưa tồn tại.
- [ ] **Step 3: Implement settings service** using money strings and the same validation rules consumed by `quoteCheckout()`; changing a setting must not update old orders.
- [ ] **Step 4: Implement settings UI** with separate Shipping and Promotions sections, active toggle confirmation, current usage count, and warning when a promotion is already referenced by orders.
- [ ] **Step 5: Chạy settings tests + `checkout_quote_test.php` + `cart_quote_api_test.php`** and commit `git add lib/admin_settings_service.php admin admin-api tests && git commit -m "feat: add Admin store settings"`.

## Giai đoạn 5 — Integration, security và release

### Task 10: End-to-end Admin API and browser smoke suite

**Files:**
- Create: `scripts/check_admin_ui.js`
- Create: `tests/admin_release_gate_test.php`
- Modify: `README.md`
- Modify: `docs/user-ui-stability-report.md`

**Interfaces:**
- Browser harness uses `puppeteer-core` and the same Chrome path/base URL strategy as `scripts/check_user_ui.js`.
- Release gate keeps all existing User checks unchanged and adds Admin-specific routes and invariants.

- [ ] **Step 1: Viết test đỏ** for Admin login redirect, customer rejection, desktop/mobile shell, sidebar navigation, product form validation, image upload failure/success, order status action, customer status action, content tab, settings save, CSRF rejection and unauthorized API responses.
- [ ] **Step 2: Chạy test đỏ** bằng `node scripts/check_admin_ui.js` và `& $php tests\admin_release_gate_test.php`; expected FAIL vì Admin modules chưa hoàn chỉnh.
- [ ] **Step 3: Implement browser harness** to listen for page errors/local `>=400` responses, reject broken images/overflow, complete one create/edit/deactivate product journey, one order transition, one customer status change, and verify User reflects Admin changes.
- [ ] **Step 4: Chạy toàn bộ verification**:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
Get-ChildItem -Path . -Recurse -Filter *.php |
  Where-Object { $_.FullName -notmatch '\\vendor\\|\\.tmp\\' } |
  ForEach-Object { & $php -l $_.FullName }
Get-ChildItem tests -Filter *.php | ForEach-Object { & $php $_.FullName }
Get-ChildItem scripts -Filter test_*.php | ForEach-Object { & $php $_.FullName }
node tests/storage_sync_test.js
node tests/checkout_js_test.js
node scripts/check_user_ui.js
node scripts/check_admin_ui.js
```

Expected: zero failures; active product media, User catalog visibility, canonical Cart/Checkout quote, Admin permissions, audit logs and all Admin UI journeys pass.

- [ ] **Step 5: Cập nhật tài liệu** với migration 007, Admin routes, test commands, the intentional browser-local Cart/Wishlist limitation, and the rule that Admin data changes must keep User regression green.
- [ ] **Step 6: Commit release gate**:

```powershell
git add README.md docs/user-ui-stability-report.md scripts/check_admin_ui.js tests/admin_release_gate_test.php
git commit -m "test: verify Admin and User integration gate"
```

## Milestones and handoff gates

| Milestone | Deliverable | Gate before next phase |
|---|---|---|
| M0 | Migration 007, shared login redirect, Admin guard, audit contract | Auth/migration tests green |
| M1 | Lumenora Admin shell and responsive design system | Layout contract + desktop/mobile smoke green |
| M2 | Dashboard and catalog/media CRUD | User catalog/product/media regression green |
| M3 | Orders and customers | Transition, snapshot, ownership and audit tests green |
| M4 | Content and store settings | Blog, quote, promotion and shipping tests green |
| M5 | Integrated release | Full User + Admin release gate green |

## Required User-style visual rules

The Admin implementation is considered incomplete if it uses a generic dashboard style that breaks Lumenora identity. Each Admin screen must use:

1. Existing Google font loading strategy: Cormorant Garamond for titles and Manrope for operational UI.
2. Existing brand palette translated to operational tokens: paper/cream canvas, charcoal ink/sidebar, oxblood active/action accent, muted gray borders.
3. Editorial spacing and thin separators from `css/custom.css`, with denser table rows only where task efficiency requires it.
4. Shared focus, reduced-motion, error, loading and empty states consistent with User accessibility behavior.
5. Lumenora wordmark and tone in the Admin shell, while avoiding marketing claims or User checkout controls inside Admin.

## Non-goals for this implementation

- Multiple roles or a permission editor.
- Separate React/SPA build pipeline.
- Payment-provider integration.
- Hard deletion of historical commerce/customer records.
- Rewriting User checkout/pricing or cross-device Cart/Wishlist synchronization.
