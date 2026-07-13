# Task 1 review — product sales data projection

Review target: `6c41fa8 feat: add data-backed product sales` against `a707496`.

## Findings

### P1 — Required setup documentation is not part of the task commit

`README.md:31` and `README.md:37-43` contain the required `006_product_sales.sql` migration and sale-seed setup instructions, but `README.md` is absent from commit `6c41fa8`. The Task 1 brief explicitly includes the relevant README setup instructions, and `db.php:42-50` now queries `product_sales` unconditionally. Therefore, a checkout of the implementation commit alone has no documented route to create the required table or seed the sale data; loading a page against a database at migration 005 will fail with a missing-table error. The report correctly explains that the working-tree README also contains unrelated catalog changes, but that requires selectively staging only the Task 1 documentation hunk in a follow-up integration commit before this work is considered releasable.

### P3 — The sale-projection test does not exercise two of the validity predicates

`tests/product_sale_service_test.php:110-130` verifies active, expired, and inactive sales, but it does not verify that a future-dated sale, or an enabled in-window sale at/above the regular price, remains inactive in the projection. `db.php:46-49` implements both predicates correctly, so this is a coverage gap rather than a demonstrated functional defect. Add focused assertions for those states if the test is being expanded during integration.

## Checks run

- `git diff --check a707496 6c41fa8` — passed.
- `php tests/product_sale_service_test.php` — passed.
- `php -l db.php` — passed.
- Existing checkout regression tests: `checkout_quote_test.php`, `checkout_order_test.php`, `order_service_test.php`, and `checkout_api_test.php` — all passed.

## Compatibility assessment

The schema has the needed unique product relationship, foreign key, time-window columns, and idempotent seed upserts. The hydration query correctly exposes `originalPrice`, `salePrice`, `onSale`, and uses the effective sale price only for enabled, time-valid discounts below catalog price. Its data shape is compatible with Task 2's canonical checkout pricing work.
