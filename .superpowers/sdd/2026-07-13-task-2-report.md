# Task 2 report — canonical active-sale checkout pricing

## Commit

`3589c63 feat: price active product sales canonically`

## Changed and committed files

- `lib/checkout_service.php`
- `tests/checkout_quote_test.php`
- `tests/checkout_order_test.php`

## Behaviour delivered

- Checkout retains each product's regular price and derives `effective_price` from a joined `product_sales` row only when the sale is enabled, below the regular price, and inside its database `NOW()` validity window.
- Quotes, totals, cart-level coupon calculations, and persisted `order_items.unit_price` / `line_total` snapshots use that effective price.
- Request-supplied prices remain ignored.
- Quote tests use transaction-scoped temporary sales; order tests select a product with no configured sale, create a temporary active sale, and remove it during cleanup.

## RED evidence

Before changing `lib/checkout_service.php`:

```text
FAIL: An active sale must override forged request pricing. Expected '15.99', got '19.99'
FAIL: An active sale must override the forged request price. Expected '15.99', got '19.99'.
```

## GREEN / verification

```text
PASS: checkout quote is canonical and exact
PASS: atomic checkout order placement, rollback, token, and inventory invariants
PASS: checkout API HTTP contract
PASS: authenticated checkout HTTP flow and ownership controls
No syntax errors detected in lib\checkout_service.php
git diff --check: exit 0
```

## Concerns

- The checkout service now requires the `product_sales` migration from Task 1 to be applied before checkout requests run.
- No Shop UI, product presentation, sale seeds, or Lip Care files were modified.
