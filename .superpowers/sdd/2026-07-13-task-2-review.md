# Task 2 Review — Canonical active-sale checkout pricing

Reviewed commit `3589c63` against `3619787` and the Task 2 brief/report.

## Findings

### P2 — Ensure the order-sale fixture is actually lower than the selected product price

**File:** `tests/checkout_order_test.php:264-271, 347-350`

The fixture only requires `p.price > 0`, but then always inserts a `$15.99`
sale.  The production join deliberately applies a sale only when
`ps.sale_price < p.price`; therefore any future first unsold product priced at
`$15.99` or less will silently make the active-sale assertions fail for a
fixture reason rather than exercising the order path.  The current seeded
first product happens to be `$42.00`, so the test passes today.  Select a
product with `p.price > 15.99` (or set and later restore a known regular price
inside the fixture) to keep this test deterministic and ensure it always tests
the intended active-sale branch.

## Verified

- The product lookup derives `effective_price` only from an enabled, in-window
  `product_sales` row whose price is below the regular product price
  (`lib/checkout_service.php:80-97`).  The Task 1 unique key on `product_id`
  prevents duplicated checkout rows from multiple sales.
- `quoteCheckout()` uses the server-derived effective price for unit and line
  totals before running cart-level coupon logic (`lib/checkout_service.php:119-121,
  172-295`).  Request `price` remains absent from normalization and pricing.
- `placeOrder()` continues to build its locked quote in the order transaction,
  so persisted item prices come from the same canonical quote.
- The quote test uses a transaction and rolls it back; the order test picks an
  initially unsold product and deletes its temporary sale during fixture
  cleanup.  Coupon behavior is asserted after sale pricing.
- Focused checks passed:
  - `tests/checkout_quote_test.php`
  - `tests/checkout_order_test.php`
  - `tests/checkout_api_test.php`
  - `tests/checkout_http_test.php`
  - `php -l lib/checkout_service.php`
  - `git diff --check 3619787 3589c63`

