# Catalog and Backend Synchronization Design

Date: 2026-07-31
Status: Approved for implementation

## Goal

Bring the local runtime database, catalog visibility rules, media records, regression contracts, and SePay configuration into one consistent state without changing the user's existing uncommitted UI work.

The approved catalog policy is:

- The ten legacy catalog IDs listed in migration `006_user_catalog_quality.sql` remain `inactive`.
- An Admin must explicitly activate one of those products after confirming its media.
- User pages may expose only active products with a valid primary image.
- Historical products, orders, snapshots, and customer accounts are not hard-deleted.

## Scope

### Catalog and media

1. Add a forward-only migration after migration 010 that reconciles the ten approved hidden product IDs to `inactive`.
2. Remove the stale `product_images` row whose path points to the missing gallery file for product 17. Keep the product and its valid media intact so Admin can upload a replacement later.
3. Remove the same stale media row from the catalog seed so a future seed run cannot recreate the broken path.
4. Preserve the existing User data boundary in `db.php`: `status = 'active'` plus a real local primary image. The Admin catalog continues to list both active and inactive records.

### Regression contracts

1. Keep the existing catalog visibility assertions and add a migration/data-integrity contract for the ten inactive IDs and missing-file count.
2. Update only obsolete UI contract expectations that no longer describe the current approved UI (the removed home newsletter section and renamed shop filter label).
3. Do not weaken the failing catalog tests to match the bad runtime state.

### SePay configuration and error handling

1. Remove the tracked fallback bank account and webhook token from `config/sepay.php`.
2. Load non-secret defaults from environment variables, with database `site_settings` values taking precedence when configured.
3. Add the corresponding placeholder keys to `.env.example`.
4. Reject POST webhook processing with a clear configuration error when no webhook token is configured; do not process unauthenticated callbacks.
5. Log server exceptions internally and return generic API error messages without exposing database or filesystem details.
6. Keep the explicitly named simulation endpoint as a local/demo flow, but apply the same error-message sanitization.

## Data flow after implementation

```text
MySQL products + product_images
        |
        v
db.php: active status + valid primary image
        |
        +--> User home/shop/product/quiz/cart quote
        |
        +--> Admin catalog remains status-aware

Admin product save/upload/activate
        |
        v
canonical Admin catalog service -> MySQL -> db.php User visibility

SePay environment/database settings -> webhook token validation -> generic error boundary
```

## Acceptance criteria

- All ten approved hidden legacy IDs are absent from `getProducts()` and direct User product lookup.
- Every active product has a valid primary image; no `product_images` path points to a missing local file.
- Admin product create, update, media upload, stock adjustment, activation, and User visibility remain covered by existing tests.
- Customer status management remains deactivate/reactivate only; no hard-delete behavior is introduced.
- SePay credentials are absent from tracked source defaults, and webhook/simulation errors do not expose exception text.
- PHP tests, JavaScript tests, PHP/JavaScript syntax checks, User browser smoke, and Admin browser smoke pass without new warnings.
- Existing UI changes in the working tree are preserved and not reformatted or reverted.

## Non-goals

- Rebuilding the UI or changing the current product card, header, shop filter, or home layout work.
- Introducing a generic REST API for server-rendered Admin forms.
- Enabling live payment-provider verification beyond securing the existing SePay webhook boundary.
- Hard-deleting products, users, orders, or historical snapshots.
