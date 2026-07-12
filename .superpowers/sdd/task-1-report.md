# Phase 3 Task 1 Report: Canonical Quote and Promotion Engine

## Status

Implementation and verification are complete. The two Task 1 files are staged with a clean cached diff, but this worker did not attempt the commit after the controller directed that Git commit ownership remain with the controller because of the sandbox boundary.

Required commit subject for the controller:

```text
feat: add server-authoritative checkout quotes
```

Base commit before Task 1: `39892e5`.

## Implementation summary

- Added strict integer-cent helpers `moneyToCents()` and `centsToMoney()` without floating-point calculations.
- Added `normalizeCheckoutCart()` with the 50-row limit, 191-character legacy-ID limit, integer quantity validation, deterministic duplicate merging, and merged quantity cap of 99.
- Added `quoteCheckout(PDO $db, array $rawItems, string $shippingCode, ?string $promotionCode, bool $lockProducts = false): array`.
- Product price, name, SKU, image, status, stock, shipping fee, and promotion state are read canonically from MySQL; client-supplied price is ignored.
- Product lookup is a single parameterized active-product query, ordered by product ID and optionally suffixed with `FOR UPDATE`.
- Image selection uses `is_primary DESC, sort_order ASC, id ASC`.
- Customer-selectable shipping is restricted to active `standard` and `express` rows; `free` cannot be selected directly.
- Promotion codes are normalized with trim and uppercase. Active state, start/end dates, minimum subtotal, supported type, percent range, and usage limit are validated. Usage counts exclude cancelled orders.
- Percent and flat promotions are capped at subtotal. Shipping promotions waive the selected canonical shipping fee without reducing taxable subtotal.
- Tax uses the required integer half-up 8% formula after discount, and all returned money values use two-decimal strings.
- Public quote failures are structured and do not expose SQL or exception details.

## TDD evidence

### RED — test written before production service

Exact command:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_quote_test.php
```

Exact result:

```text
FAIL: Expected checkout service.
Exit code: 1
```

This was the expected failure: `tests/checkout_quote_test.php` existed, while `lib/checkout_service.php` had not yet been created.

### GREEN — minimal service implemented from the failing contract

Exact command:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_quote_test.php
```

Exact result:

```text
PASS: checkout quote is canonical and exact
Exit code: 0
```

The focused suite exercises exact money parsing/formatting; cart normalization; canonical price, item metadata, image, stock, and shipping; `GLOW10`, `WELCOME5`, and `FREESHIP`; inactive, expired, not-started, below-minimum, exhausted, unsupported, and out-of-range promotions; cancelled-order usage exclusion; stock warnings; cart row/quantity/ID limits; unknown/inactive products; inactive/direct-free shipping; and the product-locking call path.

## Focused lint verification

Exact command:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l lib\checkout_service.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l tests\checkout_quote_test.php
```

Exact result:

```text
No syntax errors detected in lib\checkout_service.php
No syntax errors detected in tests\checkout_quote_test.php
Exit code: 0
```

## Existing regression suite

Exact command:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
$tests = @(
    'tests\auth_service_test.php',
    'tests\auth_session_test.php',
    'tests\profile_service_test.php',
    'tests\location_service_test.php',
    'tests\address_service_test.php',
    'tests\auth_page_contract_test.php'
)
foreach ($test in $tests) {
    Write-Output "RUN: $test"
    & $php $test
    if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
}
```

Exact result:

```text
RUN: tests\auth_service_test.php
PASS: auth service registration, authentication, and profile completion
RUN: tests\auth_session_test.php
PASS: auth session and CSRF helpers
RUN: tests\profile_service_test.php
PASS: profile service editable fields and immutable email
RUN: tests\location_service_test.php
PASS: Vietnam location resolver
RUN: tests\address_service_test.php
PASS: address service lifecycle, ownership, and default invariants
RUN: tests\auth_page_contract_test.php
PASS: auth page contract
Exit code: 0
```

## Fresh final verification

Exact command:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
$checks = @(
    'tests\checkout_quote_test.php',
    'tests\auth_service_test.php',
    'tests\auth_session_test.php',
    'tests\profile_service_test.php',
    'tests\location_service_test.php',
    'tests\address_service_test.php',
    'tests\auth_page_contract_test.php'
)
foreach ($test in $checks) {
    Write-Output "RUN: $test"
    & $php $test
    if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
}
Write-Output 'LINT: lib\checkout_service.php'
& $php -l lib\checkout_service.php
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
Write-Output 'LINT: tests\checkout_quote_test.php'
& $php -l tests\checkout_quote_test.php
exit $LASTEXITCODE
```

Exact result:

```text
RUN: tests\checkout_quote_test.php
PASS: checkout quote is canonical and exact
RUN: tests\auth_service_test.php
PASS: auth service registration, authentication, and profile completion
RUN: tests\auth_session_test.php
PASS: auth session and CSRF helpers
RUN: tests\profile_service_test.php
PASS: profile service editable fields and immutable email
RUN: tests\location_service_test.php
PASS: Vietnam location resolver
RUN: tests\address_service_test.php
PASS: address service lifecycle, ownership, and default invariants
RUN: tests\auth_page_contract_test.php
PASS: auth page contract
LINT: lib\checkout_service.php
No syntax errors detected in lib\checkout_service.php
LINT: tests\checkout_quote_test.php
No syntax errors detected in tests\checkout_quote_test.php
Exit code: 0
```

## Files changed

- `lib/checkout_service.php` — created; canonical quote, money, cart, shipping, and promotion logic.
- `tests/checkout_quote_test.php` — created; transactional MySQL contract and edge-case coverage.
- `.superpowers/sdd/task-1-report.md` — replaced with this Phase 3 execution report; intentionally not staged in the Task 1 source commit.

No plan, specification, migration, seed, or unrelated production file was modified by this worker.

## Scope and cached-diff verification

Exact staging command already completed:

```powershell
git add -- lib/checkout_service.php tests/checkout_quote_test.php
```

Git emitted only the repository's line-ending notices that LF will be replaced by CRLF when Git next touches the two files; the command exited 0.

Exact cached-diff check:

```powershell
git diff --cached --check
```

Exact result:

```text
Exit code: 0
```

Exact staged file list:

```text
lib/checkout_service.php
tests/checkout_quote_test.php
```

Cached stat:

```text
lib/checkout_service.php      | 288 ++++++++++++++++++++++++++++++++++++++++++
tests/checkout_quote_test.php | 246 ++++++++++++++++++++++++++++++++++++
2 files changed, 534 insertions(+)
```

## Self-review

- Confirmed all four public signatures match the approved interface map exactly.
- Confirmed no float arithmetic is used for quote money, percentage discount, tax, or totals.
- Confirmed client `price` is ignored and active canonical products are required.
- Confirmed every normalized legacy ID must be returned by the product query.
- Confirmed image precedence is expressed exactly as required in SQL.
- Confirmed only active `standard` and `express` shipping rows are loaded and directly selectable.
- Confirmed promotion time windows use the database clock and usage counts use the required non-cancelled-order query.
- Confirmed promotion and tax rounding formulas match the approved plan verbatim.
- Confirmed insufficient stock is a quote warning rather than a quote rejection; Task 2 will recheck stock atomically.
- Confirmed database exceptions are caught at the quote public boundary and mapped to a generic structured response.
- Confirmed transactional fixtures roll back product, image, shipping, promotion, user, and order changes.
- Confirmed only the two Task 1 source/test files are staged; unrelated dirty-worktree changes remain untouched.

## Concerns

- The controller must create the exact scoped commit because this worker was explicitly instructed not to attempt Git commit across the sandbox boundary. No commit SHA exists yet.
- Independent read-only review found no production implementation defect, but identified two test-strength limitations: the `lockProducts=true` case proves that the SQL path executes successfully, not cross-connection lock contention; and many business failures assert structured failure through `ok=false` without pinning an exact error-code taxonomy that the approved design did not define. The production query visibly contains the required `FOR UPDATE`, all public failures return `ok`, `code`, and `error`, and neither limitation blocks the explicitly enumerated Task 1 acceptance cases.
- The image test proves `is_primary` and `sort_order` precedence. The schema's unique `(product_id, sort_order)` constraint makes an equal-sort, same-product fixture for independently exercising the final `id` tiebreak impossible; the SQL nevertheless contains the exact required `id ASC` clause.
