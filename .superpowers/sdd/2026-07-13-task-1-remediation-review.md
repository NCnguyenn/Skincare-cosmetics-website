# Task 1 remediation review — product sales data projection

Review target: `3619787 test: cover invalid product sale states` (following `6c41fa8`) against `a707496`.

## Result: clean

### Verification

- `README.md` setup instructions required by Task 1 are committed in `3619787`: migration `006_product_sales.sql` is applied after migration 005, and `006_product_sales.sql` is seeded after the prerequisite catalog/configuration seeds.  The commit contains only those two sale-setup instructions and its idempotency note; it does **not** commit the unrelated demo-catalog seed commands currently present in the working tree.
- `tests/product_sale_service_test.php` now checks every validity predicate used by `db.php`: active/in-window/discounted, expired, future-dated, equal-to-regular-price, and inactive sales.  The future and non-discount cases assert the effective price, original price, exposed sale price, and `onSale` flag, so they cannot silently regress into valid projected sales.

## Checks run

- `php tests/product_sale_service_test.php` — passed.
- `php -l db.php` — passed.
- `git diff --check a707496..3619787` — passed.

No Critical, Important, or Minor findings remain from the prior review.
