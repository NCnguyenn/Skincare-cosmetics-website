# Lumenora Admin Design Specification

Date: 2026-07-19  
Status: Approved for specification review  
Scope: Admin authentication, dashboard, catalog, commerce operations, customers, content, and store settings.

## Goal

Add a simple, server-rendered Admin area that uses the existing login session and database services, while guaranteeing that Admin create/update/delete actions produce data the User storefront can render safely and that the system remains easy to extend.

## Current project context

The current application is PHP 8.3 + PDO/MySQL with server-rendered User pages and vanilla JavaScript. The database already contains identity, catalog, blog, commerce, order, newsletter, and contact tables. The live database currently contains 12 users, 29 products, 1 order, and 8 published blog posts; 18 products are active and 11 are inactive after the User catalog quality migration.

Existing User services are authoritative for authentication, product lookup, checkout quotes, order placement, order ownership, profiles, addresses, and locations. Admin must call or extend these boundaries rather than duplicating pricing, inventory, or order calculations.

The `users.role` column already exists, but the current authentication layer treats every active user as a User and has no Admin route guard. There is no Admin route, layout, service layer, audit log, or Admin-specific migration. A live `product_sales` table exists but is not represented in the migration chain; the Admin migration must reconcile that schema drift idempotently.

## Product decisions

### Authentication and authorization

- Keep one login page: `login.php`.
- Extend `authenticateUser()` to return the current `role`. After successful authentication, route `role = 'admin'` to `admin/index.php` regardless of `profile_completed`; all other active users keep the existing User redirect/profile-completion flow.
- Update the already-authenticated branch at the top of `login.php` to apply the same role-first redirect, so an authenticated Admin never gets sent through the User profile setup path.
- Add `requireAdminUser(PDO $db): array` and `requireAdminApiUser(PDO $db): array` in `lib/admin_auth.php`. Both must require an active session, load the current active user, and require the exact role `admin`; the HTML guard redirects unauthorized sessions to `login.php`, while the API guard returns JSON `401/403` without revealing whether an account exists.
- Admin logout uses the existing `logout.php` and CSRF/session behavior.
- Do not create RBAC tables in this phase. The single role is intentionally represented by the existing `users.role` value so the later addition of permission tables remains possible without changing the route contract.

### Admin information architecture

All Admin pages live under `/admin/` and use a dedicated layout:

```text
admin/
  _layout.php
  index.php                 Dashboard
  products.php              Product list and filters
  product-edit.php          Product create/edit form
  orders.php                Order list and status filters
  order-detail.php          Order detail and permitted status actions
  customers.php             Customer list and account status
  customer-detail.php       Customer profile, addresses, and orders
  content.php               Blog, contact messages, and newsletter tabs
  blog-edit.php             Blog create/edit form
  settings.php              Shipping methods and promotions
  uploads/                  Optional controlled upload handler endpoint only
admin-api/
  product-status.php
  order-status.php
  media-upload.php
  dashboard.php
```

The UI is a PHP-rendered page first. JSON endpoints are used only where a partial update, upload, or dashboard refresh materially improves the workflow.

### Modules and capabilities

#### Dashboard

Show date-filtered gross order totals, order counts by status, low-stock products, active/inactive catalog counts, recent orders, and recent contact messages. Dashboard metrics are read-only and must use prepared aggregate queries.

#### Products

Admin can create, edit, activate/deactivate, and soft-delete products; manage SKU, legacy ID, slug, name, brand, category, type, skin type, price, stock, descriptions, flags, publication date, primary image, gallery order, and alt text.

Catalog invariants:

1. `sku`, `legacy_id`, and `slug` remain unique.
2. `legacy_id` is immutable after creation because Cart, Checkout, historical order references, and blog links use it.
3. A product cannot become User-visible unless it is active and has a resolvable primary image.
4. The primary image must be one of the product's own gallery records and its path must pass the same local file resolver used by `db.php`.
5. Product deletion is a status change to `inactive`; hard deletion is rejected when orders, blog links, or inventory movements reference the product.
6. Existing order item snapshots are never rewritten when a product is edited.
7. Price and stock changes are transactional and audit logged. No browser-provided values are trusted.

#### Orders

Admin can list and filter orders by order number, customer, date, order status, payment status, and shipping method; view items, immutable financial snapshots, shipping address snapshot, payment, and status history; and perform only valid status transitions.

The first status transition matrix is:

```text
pending   -> processing | cancelled
processing -> shipped  | cancelled
shipped   -> delivered
delivered -> (terminal)
cancelled -> (terminal)
```

Admin cannot edit subtotal, discount, shipping, tax, total, item price, item quantity, or shipping-address snapshots after placement. A status update inserts `order_status_histories.changed_by_user_id` and writes an audit log in one transaction. Payment status changes are constrained to the existing simulated COD/bank-transfer model.

#### Customers

Admin can search active/inactive customers, view profile fields, addresses, order history, and payment/order summaries, and activate/deactivate accounts. Customer deletion is not exposed because order and address foreign keys require ownership history. Deactivation prevents login and does not delete historical records.

#### Content

Admin can create/edit/publish/unpublish blog posts, manage blog categories, attach related products, edit external links, review contact messages, and manage newsletter subscriber status. A published blog post requires a valid category and cover image path; related product links are limited to existing catalog rows. Contact and newsletter records are never hard-deleted from the UI.

#### Store settings

Admin can manage existing shipping methods and promotions. Shipping code, fee, active state, and estimated days are validated before save. Promotion code, discount type, value, date window, minimum order, and usage limit are validated against `quoteCheckout()`. Existing orders retain their snapshots and are never recalculated when a setting changes.

## Database design

### Existing tables reused without duplication

Admin reads and writes the existing `users`, `addresses`, `brands`, `product_categories`, `product_types`, `products`, `product_images`, `inventory_movements`, `blog_categories`, `blog_posts`, `blog_post_products`, `blog_post_links`, `shipping_methods`, `promotions`, `orders`, `order_shipping_addresses`, `order_items`, `payments`, `order_status_histories`, `newsletter_subscribers`, and `contact_messages` tables through services.

### Migration 007: Admin foundation

Create `database/migrations/007_admin_foundation.sql` with idempotent statements:

1. Add an index on `users (role, status, created_at)` if it is not already present.
2. Create `admin_audit_logs`:

```sql
CREATE TABLE IF NOT EXISTS admin_audit_logs (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    actor_user_id  BIGINT UNSIGNED NOT NULL,
    action         VARCHAR(80) NOT NULL,
    entity_type    VARCHAR(80) NOT NULL,
    entity_id      VARCHAR(191) NULL,
    before_json    JSON NULL,
    after_json     JSON NULL,
    ip_address     VARCHAR(45) NULL,
    user_agent     VARCHAR(500) NULL,
    created_at     DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_admin_audit_actor_date (actor_user_id, created_at),
    INDEX idx_admin_audit_entity_date (entity_type, entity_id, created_at),
    CONSTRAINT fk_admin_audit_actor
        FOREIGN KEY (actor_user_id) REFERENCES users (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
```

3. Reconcile the live `product_sales` table with an idempotent `CREATE TABLE IF NOT EXISTS` using the existing `product_id`, `sale_price`, date window, and active fields. The first Admin release may display this data only if the canonical User pricing service is extended to consume it; otherwise the Product form must not imply that sale prices affect User checkout.

No migration changes existing customer roles, order snapshots, or product legacy IDs.

## Service and API boundaries

### Admin auth service

`lib/admin_auth.php` owns `adminFindActiveUser()`, `requireAdminUser()`, `requireAdminApiUser()`, `adminJsonError()`, and a small `isAdminUser()` helper. It must not contain CRUD logic.

### Admin services

Keep modules independently testable:

- `lib/admin_catalog_service.php`: product/brand/category/type/image validation, activation, soft deletion, stock movements, and audit calls.
- `lib/admin_order_service.php`: list/detail queries and validated status transitions; delegates transaction ownership to this service.
- `lib/admin_customer_service.php`: customer search, status changes, addresses, and order summaries.
- `lib/admin_content_service.php`: blog/category/link/message/subscriber operations.
- `lib/admin_settings_service.php`: shipping and promotion validation and persistence.
- `lib/admin_audit_service.php`: immutable audit insert and safe before/after serialization.

All write functions return a consistent result shape:

```php
['ok' => true, 'data' => $record]
['ok' => false, 'code' => 'validation_error', 'errors' => ['field' => 'message']]
```

### JSON endpoints

Every endpoint requires `requireAdminApiUser()` (the same core lookup as the HTML guard), validates `POST`, verifies CSRF, returns JSON with an explicit HTTP status, and uses the same service as the corresponding HTML form. Endpoint names and payloads are:

```text
POST admin-api/product-status.php
  {id: legacy_id, status: active|inactive, csrf_token: string}

POST admin-api/order-status.php
  {order_number: string, status: pending|processing|shipped|delivered|cancelled,
   note: string, csrf_token: string}

POST admin-api/media-upload.php
  multipart/form-data {product_id: numeric, image: file, alt_text: string,
                       csrf_token: string}

GET admin-api/dashboard.php
  ?from=YYYY-MM-DD&to=YYYY-MM-DD
```

The Admin HTML forms remain usable without JavaScript; JSON is an enhancement, not the only path.

## UX/UI design

Admin uses a neutral operational design distinct from the editorial User storefront:

- Fixed dark charcoal sidebar on desktop with Lumenora mark, active module, and logout.
- White/soft-gray workspace with compact topbar, page title, breadcrumbs, date/filter controls, and account menu.
- Tables use clear status badges, sortable columns, pagination, row actions, and empty/loading/error states.
- Forms use two-column desktop grids and one-column mobile layout, grouped into Basics, Commerce, Media, and Publishing sections.
- Destructive-looking actions are replaced with explicit “Deactivate”/“Archive” labels and confirmation dialogs.
- Product image upload shows client preview but server validation remains authoritative; a product cannot be activated while its primary image is invalid.
- Order detail uses a status timeline and a right-side action panel; financial snapshots are visually read-only.
- All Admin controls have keyboard focus states, labels, error summaries, and responsive sidebar drawer behavior.

## Error handling and safety

- All write operations use CSRF, prepared statements, strict field validation, and transaction boundaries.
- Unique-key conflicts return field-level errors rather than generic database pages.
- Foreign-key constraints are surfaced as “cannot remove while referenced; deactivate instead.”
- File uploads enforce MIME/extension/size limits, generated filenames, project-local paths, and image existence before activation.
- Audit logging records the actor, action, entity, before/after values, IP, user agent, and timestamp; password hashes and secrets are never serialized.
- Unauthorized, invalid-method, invalid-CSRF, and validation failures have explicit 401/403/405/422 responses.

## Testing and acceptance criteria

Before Admin coding is considered complete:

1. Existing User PHP, JavaScript, and browser release gates remain green.
2. Admin authentication tests prove customer rejection, admin acceptance, session regeneration, and logout.
3. Catalog tests prove create/edit/deactivate/activate invariants, unique SKU/slug/legacy ID errors, image validation, soft deletion, and User catalog visibility.
4. Order tests prove status transition rules, immutable snapshots, transaction rollback, ownership-independent Admin access, and audit history.
5. Customer/content/settings tests prove validation, status changes, FK safety, and no hard deletion of historical records.
6. Admin browser smoke tests cover desktop/mobile login redirect, sidebar navigation, tables, forms, upload validation, order status update, and dashboard loading.
7. A full migration test starts from the current migration chain plus 007 and verifies the resulting live schema.

## Explicit non-goals for the first Admin release

- No multiple roles or permission editor.
- No separate Admin SPA or build pipeline.
- No payment-provider integration.
- No bulk destructive deletion.
- No rewriting of existing User pages or checkout calculation logic.
- No cross-device Cart/Wishlist synchronization.

## Extensibility rules

Future roles can be added behind `admin_auth.php` without changing Admin page paths. New modules must add a focused service, migration, route guard, audit action, contract tests, and browser smoke coverage. User-visible behavior may change only through shared canonical services and explicit migrations.
