# Task 6 report — HTTP E2E, hardening, and Phase 3 verification

## RED / GREEN evidence

- RED 1: new `checkout_http_test.php` sentinel exited 1 with `FAIL: authenticated checkout HTTP flow test is not implemented.`
- GREEN 1: complete dynamic-port, real-cookie/CSRF/session/DB E2E passed with `PASS: authenticated checkout HTTP flow and ownership controls`.
- RED 2: deleted-address placement expected 422 but received 200. Root cause: `checkout.php` rendered service failures without setting an HTTP status. Fix: map correctable placement failures to 422 and unexpected failures to 500, retaining the required 200 consumed-token correction. GREEN confirmed.
- RED 3: form CSRF expected 403 but received 200. Root cause: the form verification branch did not set a status. Fix: set 403 while preserving the correction page and token/cart. GREEN confirmed.
- RED 4: a second visit to a historical success URL still contained `LUMENORA_ORDER_PLACED`. Root cause: cleanup authorization depended only on order ownership. Fix: bind the flag to the just-committed order number in session and consume it on first owner render. GREEN confirmed.

## Coverage and cleanup

The HTTP test covers malformed JSON, unauthenticated API access, bad API/form CSRF, inactive login and inactive authenticated session, real login, default/secondary address markup, forged-price canonical quote, deleted address, insufficient-stock rollback across all order tables and stock, COD placement, owner success marker, consumed-token replay, profile history, immutable detail snapshot, bank-transfer pending payment, and cross-user 404. It starts a dynamic-port PHP server, performs bounded termination, removes new session/log files, deletes transaction fixtures in reverse FK order, restores product state, and reports cleanup failures.

Final residue audit: `HTTP fixture users: 0`, `PHP test server processes: 0`, `Checkout test logs: 0`.

## Final verification outputs

- All 11 PHP suites printed PASS: auth service, auth session, auth page contract, location, profile, address, checkout quote, checkout order, order service, checkout API HTTP, checkout full HTTP.
- PHP lint: no syntax errors in every `lib/*.php`, `checkout-api.php`, `checkout.php`, `order-success.php`, `order-detail.php`, `profile.php`, and `tests/checkout_http_test.php`.
- `node --check js/checkout.js`: exit 0.
- Task 6 scoped `git diff --check -- README.md tests/checkout_http_test.php checkout.php order-success.php`: exit 0.
- Repository-wide `git diff --check` remains nonzero only because of preserved unrelated pre-existing whitespace in `.superpowers/sdd/task-{1,2,3}-brief.md` and `db.php`.

## Review and files

Two-stage review completed. Compliance review produced the 422/rollback hardening above. Security review produced the form-CSRF and one-time success binding above; it found no core transaction, locking, exact-money, SQL parameterization, escaping, token, or ownership defect. A low-priority future consideration is stricter `order-detail.php` image URL policy; no Task 6 failing acceptance case demonstrated a change.

Changed files: `tests/checkout_http_test.php`, `README.md`, `checkout.php`, `order-success.php`, and this report.

Manual GUI/browser responsive acceptance was not performed because no browser driver was available. Automated real-HTTP/static checks covered the server flow and markup contracts; 375px/desktop visual usability remains manual-only.

## Self-review

Only failing-test-demonstrated Phase 3 production changes were made. No unrelated dirty file was edited or staged. The E2E never depends on a manually running port 8088 server and guarantees bounded cleanup on pass/fail.

## Review-finding follow-up (2026-07-11, `c197bb0`)

- RED coverage sentinel: the strengthened HTTP test exited 1 with `FAIL: REVIEW RED: inactive-login guard, fresh correction token reuse, and product snapshot detail assertions are not implemented.`
- Added inactive-login session proof: after the rejected 200 login response, the same cookie jar receives a 302 checkout guard redirect to `login.php`.
- Added consumed-token recovery proof: the 200 correction response supplies a different `checkout_token`; a legitimate placement with that fresh token returns 302 and increases the user's order count by exactly one. Both orders are covered by the existing reverse-FK fixture cleanup.
- Added real detail-page product snapshot proof: the test captures the canonical product name/price and the committed `order_items` snapshot, mutates the live product name/price to nonce-unique values, then verifies the rendered Items section contains the original snapshots and excludes the mutated values. Cleanup now restores and asserts the original product name, price, stock, status, and timestamp.
- Debugging evidence: the first real assertion run failed with `FAIL: Detail must display the original product-price snapshot.` The detail template renders the unit price without a `$` prefix, so the assertion was corrected. A subsequent whole-page exclusion failed because the shared header intentionally embeds the live catalog; scoping snapshot assertions to the order detail's rendered Items section tests the required consumer without conflating header catalog data. No production defect was demonstrated and no production file changed.
- GREEN HTTP evidence: two consecutive fresh invocations printed `PASS: authenticated checkout HTTP flow and ownership controls`; after adding the explicit restore audit, two further consecutive invocations printed the same PASS.
- Focused regressions: `checkout_api_test.php`, `checkout_order_test.php`, `order_service_test.php`, and `auth_page_contract_test.php` each printed PASS.
- Syntax/quality: `tests/checkout_http_test.php`, every `lib/*.php`, `checkout-api.php`, `checkout.php`, `order-success.php`, `order-detail.php`, and `profile.php` reported no PHP syntax errors; `node --check js/checkout.js` and scoped `git diff --check` exited 0 (Git emitted only its LF-to-CRLF working-copy notice for the test).
- Final residue audit: `HTTP fixture users: 0`, `All PHP processes: 0`, `Checkout test logs: 0`. Product restoration is asserted inside each HTTP test's `finally` block.
