# User UI Stability Report

Date: 2026-07-19  
Branch: `feature/editorial-luxury-ui`

## Runtime synchronization update — 2026-07-31

The earlier snapshot above is historical. The current runtime database is now reconciled by migration `011_catalog_backend_sync.sql`:

- 29 products exist in MySQL: 19 active and 10 intentionally inactive.
- The ten products listed by migration 006 remain hidden until Admin explicitly activates them.
- All 102 stored product-image paths resolve to local files; the stale product-17 gallery row was removed.
- The catalog visibility, media-integrity, User browser, and Admin browser gates were rerun after synchronization.
- SePay tracked defaults were removed; environment/database settings are authoritative and webhook errors are generic.

## Release decision

The User storefront passes the current release gate with no known blocking defect. Admin UI and Admin database work may begin without changing the established User-side data contracts.

This result is evidence-based rather than an absolute guarantee that future environments or changes can never introduce a defect. Any Admin implementation must keep this suite green.

## User page inventory

The application has 18 User-facing page types:

- 13 public/error pages: Home, Shop, Product Detail, Skin Quiz, Blog, Article Detail, About, Contact, Cart, Wishlist, Login, Register, and 404.
- 5 authenticated pages: Checkout, Profile, Profile Setup, Order Detail, and Order Success.

Action/API endpoints such as logout, newsletter subscription, Checkout API, and Cart Quote API are not counted as interface pages; their contracts are covered separately.

## Data and media state

- 18 active products are visible to User pages.
- 11 products are inactive in total; migration 006 intentionally deactivated the 10 catalog entries whose media packages were incomplete.
- 0 active products lack a primary-image database record.
- Every product returned by the User catalog resolves to a real local primary image; encoded-percent paths are decoded once and remain valid.
- Home, Product Detail, Cart, Wishlist, Quiz, and Checkout hydrate current product metadata from the canonical catalog/database instead of trusting stale browser snapshots.
- Cart and Checkout totals share the server quote service, including product prices, stock, promotions, shipping, 8% tax, and final totals.
- Corrected catalog UTF-8 values are enforced by migration and regression tests.

## Verification evidence

All checks below passed on 2026-07-19:

| Gate | Result |
|---|---:|
| PHP syntax lint | 62/62 files passed |
| PHP service/HTTP/contract tests | 16/16 files passed |
| PHP editorial UI contract scripts | 4/4 files passed |
| JavaScript unit/contract tests | 2/2 files passed |
| Puppeteer User UI smoke suite | Passed at desktop 1440×1000 and mobile 390×844 |
| Active products missing primary-image rows | 0 |
| Footer placeholder `href="#"` links | 0 |
| Local browser runtime/page errors | 0 |
| Broken images on the tested User pages | 0 |
| Unexpected horizontal overflow | 0 |

The browser suite rendered 11 public/error pages at both viewports, followed Product and Article links dynamically, completed all five Quiz questions, added the recommended routine using ID-only storage, exercised Cart and Wishlist actions, rendered a canonical Cart quote, and verified authentication boundaries for Checkout, Profile, Profile Setup, Order Detail, and Order Success.

Apache route results:

- Public pages, a valid product slug, and a valid article slug returned HTTP 200.
- The five protected pages returned HTTP 302 to `login.php` for an anonymous session.
- An unknown route returned HTTP 404 and rendered the Lumenora “Page Not Found” body.

## Commands used

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'

Get-ChildItem -Path . -Recurse -Filter *.php |
  Where-Object { $_.FullName -notmatch '\\vendor\\|\\.tmp\\' } |
  ForEach-Object { & $php -l $_.FullName }

Get-ChildItem tests -Filter *.php | ForEach-Object { & $php $_.FullName }
Get-ChildItem scripts -Filter test_*.php | ForEach-Object { & $php $_.FullName }
node tests/storage_sync_test.js
node tests/checkout_js_test.js
node scripts/check_user_ui.js
```

## Intentional limitation

Cart and Wishlist are browser-local. They are stable within the current browser profile but intentionally do not synchronize across devices or browsers. The retained `glowcare_*` storage keys are migration-compatible internal identifiers and are not visible branding.

## Admin compatibility gate

Admin work may begin if it preserves these rules:

1. Products become User-visible only when active and backed by valid media.
2. Admin changes product, promotion, shipping, inventory, or tax records through canonical database fields consumed by the existing services.
3. Admin never introduces a second pricing or order-calculation implementation.
4. All verification gates in this report remain green after each Admin increment.

## Admin release gate — 2026-07-19

The Admin workspace is implemented with one `admin` role and the existing `login.php` entry point. Active Admin users route to `admin/index.php`; Customer accounts cannot enter Admin routes or APIs. The visual system intentionally reuses the User identity: Cormorant Garamond and Manrope, paper/cream surfaces, charcoal navigation, oxblood actions, editorial rules, and responsive spacing.

Implemented modules and data contracts:

- Dashboard metrics and recent-order visibility.
- Products, real-media upload, stock movements, activation/deactivation, and Brands/Categories/Product Types CRUD. Products become User-visible only after a valid primary image exists.
- Orders with immutable item/address/financial snapshots, guarded status transitions, status history, and audit rows.
- Customers with profile/address/order summaries, credential-safe payloads, and soft status changes.
- Blog/editorial posts, related products, validated links, contact-message status, and newsletter status.
- Shipping methods and promotions with money/date/range validation, usage/reference visibility, soft activation, and canonical quote compatibility.

Admin verification evidence:

| Gate | Result |
|---|---:|
| PHP syntax lint | Passed for all project PHP files |
| PHP tests | Passed (User + Admin contracts) |
| Checkout quote/cart quote regression | Passed |
| User JS contracts | Passed |
| User Puppeteer smoke | Passed at desktop 1440×1000 and mobile 390×844 |
| Admin Puppeteer smoke | Passed: auth, module navigation, responsive Sidebar, product/media journey, User visibility, order/customer actions, settings/content, CSRF and API boundaries |
| Active products without primary-image rows | 0 |
| Admin broken images, local runtime errors, placeholder links, horizontal overflow | 0 |

The Admin browser harness creates a uniquely scoped temporary fixture, exercises the journeys above, verifies User rendering of an activated product, and removes the fixture (including generated media and audit rows) on exit. Run it with `node scripts/check_admin_ui.js`; set `UI_BASE_URL`, `CHROME_PATH`, and `PHP_PATH` when local paths differ.
