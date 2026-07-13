# Final review — Shop collections, product sales, and Lip Care

Reviewed range: `a707496..8b04c58`

## Findings

### P1 — Lip Care tab appears when fewer than the required three products remain active

`shop.php:11-28` builds `$categoryOptions` from any active product category. Consequently, if one or two of the seeded Lip Care records are set to inactive (or are not yet available after a partial seed/deployment), the remaining active product is enough to render the **Lip Care** chip at `shop.php:378-381`.

The approved specification requires that Lip Care appears **only when all three Lip Care products are active**, not merely when the category has one active product. This also bypasses the intended guard against exposing an incomplete catalog edit. The current HTTP test only exercises the all-active and all-inactive states, so it does not catch this partial-active case (`tests/lip_care_catalog_test.php:166-168`).

Suggested fix: count active products in the `Lip Care` category (or validate the three approved legacy IDs) before adding it to `$categoryOptions`, and add a regression test with one or two Lip Care products inactive.

## Verified

- Focused sales, checkout, Shop collection, and Lip Care tests passed.
- Full standalone PHP suite passed: 17 tests.
- PHP lint passed for `db.php`, `shop.php`, `product.php`, `partials/product-card.php`, and `lib/checkout_service.php`.
- `git diff --check a707496..8b04c58` completed without whitespace errors.

No other blocking issue was found in the reviewed range.
