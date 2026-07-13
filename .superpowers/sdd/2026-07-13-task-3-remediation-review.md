# Task 3 remediation review — Breadcrumb restoration

**Status: clean**

## Scope check

Commit `5776b87` changes only `shop.php` and `tests/shop_collection_test.php` relative to `ffef571`.

- It restores the same breadcrumb structure present immediately before the Task 3 collection work: `Home → Shop All`, with a selected single category appended as the active page.
- It leaves the two collection/category control rows, their generated URLs, and the sale/new/best filtering code untouched.
- The restored breadcrumb uses the shared `partials/breadcrumb.php` partial and appears before the Shop hero, so it retains the site navigation context without altering the collection controls.

## Regression assertion

The added HTTP assertions validate that the rendered default Shop response contains the shared breadcrumb marker (`data-breadcrumb-bar`) and both required labels (`Home`, `Shop All`). This directly fails if the restored breadcrumb block is removed, while the existing collection test continues to verify the collection filtering and sale display behavior.

## Verification

- `D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\shop_collection_test.php` — PASS
- `D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l shop.php` — PASS
- `git diff --check ffef571 5776b87` — PASS
