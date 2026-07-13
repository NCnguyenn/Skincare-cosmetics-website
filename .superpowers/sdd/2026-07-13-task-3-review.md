# Task 3 review — Shop collections and sale presentation

## Findings

### P2 — Restore the Shop breadcrumb removed with this feature

- **Location:** `shop.php:324`
- **Evidence:** This commit removes the existing breadcrumb block immediately before the Shop container, including its `Home → Shop All` / selected-category context. The approved design explicitly scopes this work to the Shop controls, sale presentation, and dynamic category visibility, and states that no unrelated redesign is included. Removing this navigation is neither required by the two-row layout nor replaced elsewhere.
- **Impact:** Users lose the site-level return path and current location context on Shop All, a regression from the base revision. Restore the prior breadcrumb block (updating its active-category label if necessary) while retaining the new collection and category controls.

## Verification

- `D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\shop_collection_test.php` — PASS
- PHP lint — `shop.php`, `product.php`, and `partials/product-card.php` — PASS
- `git diff --check e09d459 ffef571` — PASS

The collection/category intersections, URL-state preservation, effective sale-price data attributes, sale labels, focus styling, and narrow-layout overflow rules otherwise match the task brief. The dynamic HTTP test correctly derives expected product sets from active database sale rows and covers all four collections, invalid normalization, legacy sorting, and the Best Sellers + Suncare intersection.
