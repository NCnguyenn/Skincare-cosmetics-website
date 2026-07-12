# Task 2 Report: Atomic Order Placement and Inventory

## Status

DONE

Commit: `189588a` (`feat: place orders atomically`)

Base SHA: `6aa1ff7d0489c7bdc7404e288989a67df90bc856`

## Implementation

- Extended `lib/checkout_service.php` with the fixed public interfaces `checkoutToken()`, `verifyCheckoutToken()`, and `placeOrder()`.
- Required `lib/auth.php` so checkout tokens always use the application's secure-session setup.
- Rejects caller-owned transactions before starting work and owns every begin/commit/rollback performed by order placement.
- Validates the checkout token, an integer `address_id > 0`, and exactly `cod|bank_transfer` payment methods.
- Locks an active, profile-complete user; canonical products in stable ID order; the canonical promotion row; current promotion-usage rows; and the owned, non-deleted address.
- Uses a current locking usage read in placement mode. This prevents a stale MySQL `REPEATABLE READ` snapshot from accepting a promotion after a concurrently committed order reaches its usage limit.
- Inserts the order, immutable address and product snapshots, conditional stock decrements, negative `order_placed` inventory movements, pending payment, and initial pending history in one transaction.
- Stores the same promotion discount in both legacy-compatible discount columns while using Task 1's total exactly once.
- Generates `LMN-YYYYMMDD-XXXXXXXX` numbers and retries MySQL duplicate-key collisions at most three times.
- Consumes the session checkout token only after commit and preserves it on every rejected or rolled-back attempt.
- Converts expected business failures to structured `ok/error/code` results and hides every unexpected exception behind the generic `order_failed` response.

## Files

- Modified: `lib/checkout_service.php`
- Created: `tests/checkout_order_test.php`
- Updated for handoff only, intentionally not staged or committed: `.superpowers/sdd/task-2-report.md`

No plan, specification, schema, or unrelated source file was edited for this task.

## TDD evidence

The complete MySQL transaction test was created before any production implementation.

### Initial RED

Command:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_order_test.php
```

Exit code: `1`

Exact output:

```text
FAIL: Call to undefined function placeOrder()
```

This was the intended failure: the new public order-placement function did not exist.

### Concurrency regression RED

During self-review, a deterministic second-connection test established a `REPEATABLE READ` snapshot, committed a promotion-using order from the other connection, and then evaluated the locked quote. Before the current locking usage read was added, the test failed consistently.

Command:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_order_test.php
```

Exit code: `1`

Exact output:

```text
FAIL: Locked promotion usage must see a concurrently committed order. Expected false, got true.
```

### GREEN

After the minimal locking-read fix, the same command exited `0` with:

```text
PASS: atomic checkout order placement, rollback, token, and inventory invariants
```

## Final focused verification

Commands:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_order_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\checkout_quote_test.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l lib\checkout_service.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l tests\checkout_order_test.php
```

Exit code: `0`

Exact output:

```text
PASS: atomic checkout order placement, rollback, token, and inventory invariants
PASS: checkout quote is canonical and exact
No syntax errors detected in lib\checkout_service.php
No syntax errors detected in tests\checkout_order_test.php
```

## Full PHP regression suite

Command:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
$failed = $false
Get-ChildItem tests -Filter '*_test.php' | Sort-Object Name | ForEach-Object {
    & $php $_.FullName
    if ($LASTEXITCODE -ne 0) { $failed = $true }
}
if ($failed) { exit 1 }
```

Exit code: `0`

Exact output:

```text
PASS: address service lifecycle, ownership, and default invariants
PASS: auth page contract
PASS: auth service registration, authentication, and profile completion
PASS: auth session and CSRF helpers
PASS: atomic checkout order placement, rollback, token, and inventory invariants
PASS: checkout quote is canonical and exact
PASS: Vietnam location resolver
PASS: profile service editable fields and immutable email
```

## Fixture cleanup evidence

Post-test read-only database audit output:

```text
fixture_users=0
test_triggers=0
test_orders=0
0
```

The final `0` is the count of `sess_lmnordertest*` files. The test destroys its isolated CLI session, deletes order rows in foreign-key order, restores the selected product/promotion/shipping rows, and drops both temporary triggers in `finally`.

## Git evidence

`git diff --cached --check` exited `0` with no output. The exact staged file list was:

```text
lib/checkout_service.php
tests/checkout_order_test.php
```

Commit output:

```text
[feature/editorial-luxury-ui 189588a] feat: place orders atomically
 2 files changed, 970 insertions(+), 8 deletions(-)
 create mode 100644 tests/checkout_order_test.php
```

## Independent review

The read-only reviewer approved the latest implementation with no Critical or Important findings. Its two non-blocking test-hardening suggestions were incorporated before final verification: generic-error non-disclosure is asserted, and three consecutive order-number collisions are proven to stop at the retry cap with rollback and token preservation.

## Self-review

- Caller transaction rejection is tested to leave the caller transaction open and untouched.
- Active/profile-complete user state, address ownership, soft deletion, exact input types, payment allow-list, quote failures, insufficient stock, and promotion exhaustion all produce structured failures without partial rows or stock drift.
- A database trigger forces the inventory update to throw after earlier rows have been inserted; all order artifacts and stock changes are proven rolled back.
- A one-shot trigger forces a unique order-number collision and proves the retry commits with one stock decrement. Three forced collisions prove the cap, rollback, generic error, and token preservation.
- Stored order totals match a fresh canonical quote; both discount columns match without double counting.
- Item and shipping-address snapshots, pending payment, pending history, negative inventory movement, and `changed_by_user_id` are asserted from committed MySQL rows.
- A two-connection regression proves promotion usage is a current locking read even after a stale transaction snapshot exists.
- Token generation, stable reuse, constant-time verification contract, post-commit consumption, and failure preservation are covered.
- Full-suite verification and a residue audit were rerun after the final review changes.

## Concerns

- No correctness or commit blocker remains.
- The integration test requires MySQL permission to create and drop temporary triggers; the configured test database user has that permission in this environment.
- The current schema has no index on `orders.promotion_code`, so the correctness-preserving locking usage scan may lock more order rows as the table grows. Adding an index would require a schema task and was explicitly outside this task's allowed files.
