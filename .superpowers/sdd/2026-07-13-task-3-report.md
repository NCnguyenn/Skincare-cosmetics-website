# Task 3 report — Shop collections and sale presentation

## Delivered

- Data-backed collection filtering and collection/category intersections in Shop.
- Two-row collection/category controls with sorting separated from collections.
- Sale-aware card, product-detail, and cross-sell presentation using effective prices.
- Responsive/accessibility CSS and HTTP coverage in `tests/shop_collection_test.php`.

## Verification

- `tests/shop_collection_test.php` — PASS.
- `tests/product_sale_service_test.php` — PASS.
- `tests/checkout_quote_test.php` — PASS.
- `tests/checkout_order_test.php` — PASS.
- PHP lint for `shop.php`, `product.php`, and `partials/product-card.php` — PASS.
- `node --check js/main.js` — PASS.
- `git diff --check` — exit code 0.

## Commit

- `ffef571 feat: add shop collections and sale pricing`
