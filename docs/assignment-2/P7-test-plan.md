# P7 Context Guide — Multipage Website Test Plan

## Exact criterion

Create a suitable test plan that identifies key performance areas for reviewing the functionality and performance of the developed multipage website. Define testing and testing types; compare different tester types with advantages/disadvantages; create test-case tables and test logs for registration, login validation, UI and UX.

## What this criterion requires

ChatGPT Work must combine testing theory with a project-specific plan. General definitions and tester comparisons need Harvard-style external sources in the final report. Test cases, commands and result logs must use Lumenora evidence.

## Criterion boundary

P7 defines and records the test plan. M5 analyses the QA process. D3 evaluates aggregate results and overall success. Do not turn P7 into a QA essay or final evaluation.

## Theory topics requiring external sources

| Topic | What the final report should cover |
|---|---|
| Testing definition/purpose | defect discovery, verification against requirements, risk reduction |
| Functional testing | behaviour/output against functional requirements |
| Usability/UX testing | effectiveness, efficiency, learnability and satisfaction |
| UI/visual testing | layout, consistency, responsive rendering and visible states |
| Compatibility testing | browsers, viewports and environment differences |
| Performance testing | response time, resource loading and stability under defined conditions |
| Security testing | auth, authorization, validation, CSRF and sensitive-data handling |
| Regression testing | confirming changes do not break established behaviour |

### Tester-type comparison inputs

| Tester | Advantages | Limitations |
|---|---|---|
| Developer | understands code and can isolate defects quickly | familiarity can hide usability assumptions |
| Independent QA tester | objective, systematic and focused on requirements/edge cases | may need domain/context onboarding |
| End user/client | validates real goals, language and usability | smaller coverage; results can be subjective |
| Automated test suite | repeatable, fast regression evidence | only checks encoded expectations; setup can fail |

## Verified test environment facts

- PHP path used locally: `D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe`.
- Application target: Laragon/Apache `http://Lumenora.test/` or a PHP development server.
- Browser harness default: Google Chrome through `puppeteer-core` when installed.
- Recorded User browser viewports: desktop `1440×1000` and mobile `390×844`; the profile plan also uses tablet `768×1024`.
- Database-backed cases need MySQL and correct local environment configuration.

## Current focused baseline — 2026-08-02

These commands were executed from `D:\BTEC\WDD\Project` during context-pack preparation:

| Evidence ID | Command | Actual output | Status |
|---|---|---|---|
| BASE-01 | `php tests\auth_page_contract_test.php` | `PASS: auth page contract` | Pass |
| BASE-02 | `node tests\auth_validation_js_test.js` | `PASS: authentication JavaScript validation contract` | Pass |
| BASE-03 | `node tests\storage_sync_test.js` | `PASS ID-only cart and wishlist storage normalization` | Pass |
| BASE-04 | `php tests\global_chrome_contract_test.php` | `PASS global chrome contract` | Pass |

Do not treat these four focused contracts as proof that the full browser, database or performance suite passed on the same date.

## Registration test-case inputs

| ID | Scenario/input | Expected result | Best evidence | Current status |
|---|---|---|---|---|
| REG-01 | valid unique email, matching acceptable password, terms accepted | account created, session started, redirect to Profile Setup | `register.php`, `registerUser()`, auth tests | source-defined; execute with isolated fixture |
| REG-02 | malformed email | client field error and server rejection | `validateRegistration()`, `registerUser()` | BASE-02 supports JS contract |
| REG-03 | short/invalid password | validation prevents account creation | auth JS/service | BASE-02 supports JS contract |
| REG-04 | password confirmation mismatch | confirmation error; no account | auth JS/service | BASE-02 supports JS contract |
| REG-05 | terms not accepted | validation error; no account | auth JS/service | BASE-02 supports JS contract |
| REG-06 | duplicate email | server rejects duplicate account | `auth_service.php` query/response | requires database fixture |
| REG-07 | missing/invalid CSRF | request rejected | `register.php`, `lib/auth.php` | inspect/execute HTTP case |

## Login test-case inputs

| ID | Scenario/input | Expected result | Best evidence | Current status |
|---|---|---|---|---|
| LOG-01 | active Customer, valid credentials, complete profile | session established; redirect to Home | Login/auth service | requires account fixture |
| LOG-02 | active Customer, valid credentials, incomplete profile | redirect to Profile Setup | `login.php` routing | source-defined |
| LOG-03 | active Admin, valid credentials | redirect to Admin dashboard | auth routing/Admin tests | requires Admin fixture |
| LOG-04 | invalid email syntax | client/server validation error | auth JS/service | BASE-02 supports JS contract |
| LOG-05 | wrong password | generic authentication failure; no session | `authenticateUser()` | requires account fixture |
| LOG-06 | inactive/suspended account | no authenticated access | auth/Admin status contracts | requires fixture |
| LOG-07 | missing/invalid CSRF | request rejected | `login.php`, `lib/auth.php` | inspect/execute HTTP case |

## Functional test-case inputs

| ID | Area | Expected behaviour | Evidence |
|---|---|---|---|
| FUN-01 | navigation | public links return intended pages; protected links redirect anonymous users | `scripts/check_user_ui.js`, navigation contract |
| FUN-02 | Cart storage | only valid product IDs/quantities survive normalization | BASE-03, `js/storage.js` |
| FUN-03 | Cart quote | server returns current item/stock/promotion/shipping/tax totals | quote service/API tests |
| FUN-04 | Profile | unauthorized/incomplete users redirect; valid updates persist | profile/service tests |
| FUN-05 | Address | valid province/district/ward combinations persist; invalid combinations fail | address/location tests |
| FUN-06 | Checkout | requires active profile-complete user, valid Cart/address/shipping/payment | Checkout tests |
| FUN-07 | Product visibility | only active products with valid media appear to Users | catalog visibility tests |
| FUN-08 | 404 | unknown route returns 404 and branded error body | browser/http evidence |

## UI, UX and responsive test-case inputs

| ID | Review | Procedure/viewport | Expected result | Evidence/status source |
|---|---|---|---|---|
| UI-01 | global brand chrome | Home/Shop/Profile at desktop/mobile | consistent header/footer, no overlap | BASE-04 + browser harness |
| UI-02 | form presentation | Login/Register/Contact | labels, errors and focus visible | manual/browser screenshot |
| UI-03 | image integrity | representative User pages | no broken local images | `check_user_ui.js` |
| UI-04 | horizontal overflow | `1440×1000`, `768×1024`, `390×844` | scroll width does not exceed viewport unexpectedly | browser script/manual |
| UX-01 | discovery | Home -> Shop/Product/Quiz | routes and calls to action are understandable | manual scenario/browser harness |
| UX-02 | authentication | Register -> Profile Setup -> protected page | clear progress and recovery feedback | manual/HTTP flow |
| UX-03 | Cart | empty, add, quantity, remove, quote error | state/total changes understandable | storage/quote tests + manual |
| UX-04 | Profile | four tabs, address actions, order links | controls reachable and current state clear | profile test plan/manual |
| A11Y-01 | keyboard/focus | navigation, forms, actions | logical focus order and visible focus | manual keyboard review |
| A11Y-02 | labels/names | forms and icon controls | accessible labels/names present | markup inspection/browser audit |
| COMP-01 | browser compatibility | current Chrome plus one alternative browser | core journeys behave consistently | must be executed; not implied by Chrome evidence |

## Performance review inputs

| ID | Area | Measure needed | Do not claim without evidence |
|---|---|---|---|
| PERF-01 | page response | server response time for representative public/protected pages | numerical milliseconds |
| PERF-02 | asset loading | transferred bytes, image sizes, request count | optimization success |
| PERF-03 | interaction | Cart quote/search/filter responsiveness | performance threshold pass |
| PERF-04 | database paths | representative catalog/Checkout query latency | database scalability |
| PERF-05 | stability | runtime/console/network errors during journeys | error-free result outside tested harness |

## Test log structure for the final report

Every executed row should contain: Test ID; date; environment/browser/viewport; precondition; steps/input; expected result; actual result; status (`Pass`, `Fail`, `Blocked`, `Not run`); screenshot/log path; defect/retest note.

## Relevant source and documentary evidence

| Priority | Evidence | Purpose |
|---:|---|---|
| 1 | `tests/auth_validation_js_test.js` | Login/Register client-validation contract |
| 1 | `tests/auth_page_contract_test.php` | authentication page wiring/contract |
| 1 | `scripts/check_user_ui.js` | public/protected journeys, images, errors and overflow |
| 1 | `docs/user-ui-stability-report.md` | dated release snapshot; preserve date |
| 2 | `tests/storage_sync_test.js` | local storage normalization |
| 2 | `tests/global_chrome_contract_test.php` | shared navigation/footer contract |
| 2 | `docs/test-plans/2026-07-30-my-profile-ui.md` | detailed profile manual plan |
| 3 | service/API tests under `tests/` | exact business-flow cases as needed |

## What ChatGPT should explain

- Why each testing type is appropriate for Lumenora.
- Advantages/limitations of tester types.
- How cases trace to authentication, commerce and UI requirements.
- Difference between expected evidence, current execution and historical evidence.
- How pass/fail/blocker data should be logged and later evaluated in D3.

## Suggested report structure

1. Testing definition, purpose and types with citations.
2. Tester-type comparison.
3. Environment, scope, entry/exit criteria.
4. Registration table/log.
5. Login table/log.
6. Functional table/log.
7. UI/UX/responsive/accessibility table/log.
8. Performance review plan.
9. Evidence and defect-recording method.

## Claims and mistakes to avoid

- Do not call source inspection an executed user journey.
- Do not convert the 2026-07-19 stability report into a 2026-08-02 run.
- Do not claim cross-browser or numerical performance results without executing them.
- Do not mark database/browser-dependent cases passed from unit-contract evidence alone.
- Do not expose test credentials or personal fixture data.
- Do not evaluate overall success here; reserve that for D3.

## Minimal reading instructions

1. Read this guide.
2. Open the four baseline test files for exact assertions.
3. Open `check_user_ui.js` only when documenting browser coverage.
4. Open the dated stability/profile reports only when using their dated evidence.
5. Open a business-service test only for the specific case being added.

## Completion checklist

- [ ] Testing definition/types use credible external sources.
- [ ] Tester advantages/disadvantages are compared.
- [ ] Registration and Login validation cases/logs are present.
- [ ] UI and UX cases/logs are present.
- [ ] Responsive, accessibility, compatibility and performance areas are identified.
- [ ] Expected/current/historical/blocked/not-run evidence is distinguished.
- [ ] All passes have traceable evidence and dates.
- [ ] Environment and evidence limitations are stated.
