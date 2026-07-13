# Task 4 review — Lip Care catalog edit

## Findings

### P2 — The catalog regression test does not protect the specified product data

[`tests/lip_care_catalog_test.php:92`](../../tests/lip_care_catalog_test.php#L92) through [`tests/lip_care_catalog_test.php:105`](../../tests/lip_care_catalog_test.php#L105) only assert that the seeded records have a positive price and stock plus non-empty content.  They do not assert the promised SKU, type, exact price, stock, rating/review count, or Best Seller/New Arrival flags from [`database/seeds/007_lip_care.sql:40`](../../database/seeds/007_lip_care.sql#L40), [`:72`](../../database/seeds/007_lip_care.sql#L72), and [`:104`](../../database/seeds/007_lip_care.sql#L104).  Consequently, a rerun or future edit that assigns the wrong product metadata (for example, an incorrect $1 price, missing best-seller flag, or swapped Lip SPF type) would pass the only Task 4 regression test.  Add expected-record assertions for these contract fields for all three IDs.

## Verification performed

- `tests/lip_care_catalog_test.php` — PASS.
- `tests/shop_collection_test.php` — PASS.
- `test_db.php` — PASS (29 products, including the populated catalog).
- PHP lint: `shop.php`, `db.php` — PASS.
- `git diff --check 5776b87 eb35f87` — clean.
- Confirmed in the database that each Lip Care record is active with the specified SKU, price, stock, rating/reviews, flags, category/type, three image rows, and exactly one primary image.
- Inspected a representative generated PNG; it is a valid product-editorial asset with no visible copied logo or watermark.
