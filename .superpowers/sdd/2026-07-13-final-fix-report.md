# Final review P1 remediation — Lip Care launch gate

## Change

- `shop.php` now tracks active product legacy IDs by category.
- The Lip Care chip has a category-specific completeness requirement for the three
  approved Lip Care products. It is rendered only when all three are active.
- Other categories keep their existing data-driven behavior: an active category is
  rendered without a hard-coded product requirement.

## Regression coverage

`tests/lip_care_catalog_test.php` now verifies that the Shop page:

1. shows Lip Care when all three approved products are active;
2. hides it when two are active;
3. hides it when one is active; and
4. shows it again once all three are restored.

The test snapshots original product statuses and restores them in `finally`.

## Verification

Completed successfully:

```text
php -l shop.php
php -l tests/lip_care_catalog_test.php
php tests/lip_care_catalog_test.php
PASS: Lip Care catalog records, galleries, and Shop visibility
php tests/shop_collection_test.php
PASS: Shop collections filter data-backed product sets and sale presentation
git diff --check -- shop.php tests/lip_care_catalog_test.php
```

After the test run, a database check confirmed all three approved Lip Care records
were restored to `active`.
