# My Profile UI — Test Plan for Anti

## Objective

Validate the rebuilt My Profile interface visually and responsively without expanding its existing business scope. The account must contain only Overview, Personal Info, Addresses, and Order History; it must not show delivery tracking, ETA, loyalty, filters, notifications, or other unsupported features.

## Reference mockups

- Overview: `docs/mockups/my-profile/overview-practical-v2.png`
- Personal Info: `docs/mockups/my-profile/personal-info-practical-v2.png`
- Addresses: `docs/mockups/my-profile/addresses-practical-v2.png`
- Order History: `docs/mockups/my-profile/order-history-practical-v2.png`

Compare hierarchy, block density, palette and responsive behavior. Runtime product/banner imagery may differ from the reference; the account content and layout must still meet the checks below.

## Required test data

Use an authenticated non-admin account with:

1. Completed profile fields: full name, email, phone, date of birth and gender.
2. A visible avatar, or the built-in avatar fallback.
3. Two saved Vietnamese addresses; exactly one is default.
4. At least three orders with an order number, date, item count, payment method/status, order status, currency and total.
5. At least two pages of orders when pagination is being checked.

Do not create a test case for delivery-tracking events or delivery estimates: Lumenora does not expose that feature in My Profile.

## Environment

From the repository worktree, ensure local MySQL is running and `.env` is configured for the Lumenora database. Start the local server:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
New-Item -ItemType Directory -Force '.tmp\sessions' | Out-Null
& $php -d 'session.save_path=.tmp\sessions' -S 127.0.0.1:8088 -t .
```

Open `http://127.0.0.1:8088/login.php`, sign in with the prepared account, then open `profile.php?tab=overview`.

Test at these viewports:

| Name | Viewport |
|---|---|
| Desktop | 1440 × 1000 |
| Tablet | 768 × 1024 |
| Mobile | 390 × 844 |

## Automated regression commands

Run these before manual visual review. All commands must exit `0`.

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests\profile_ui_contract_test.php
& $php tests\profile_service_test.php
& $php tests\address_service_test.php
& $php tests\order_service_test.php
& $php tests\user_navigation_contract_test.php
$env:UI_BASE_URL = 'http://127.0.0.1:8088/'
node scripts\check_user_ui.js
```

Record the terminal output. If `check_user_ui.js` fails because Chrome or `puppeteer-core` is unavailable, record the exact environment error separately; do not mark the UI test as passed.

## Visual and interaction checklist

### 1. Shared account shell

- [ ] Header, breadcrumb, avatar/name/email hero and account navigation render with no broken images.
- [ ] The sidebar has exactly four choices: Overview, Personal Info, Addresses, Order History.
- [ ] The current tab has an oxblood `#7D1428` active marker; inactive tabs retain ink text `#171312`.
- [ ] The page paper background reads as `#F3EEE5`, content blocks use warm white and rules are subtle.
- [ ] Sign Out submits successfully and uses the existing CSRF-protected form.
- [ ] No component references tracking, ETA, loyalty, notifications, filters or reward points.

### 2. Overview (`profile.php?tab=overview`)

- [ ] Personal Information block shows only the current account name, email, phone, date of birth, gender, avatar and Edit information link.
- [ ] Default Address block shows the default address when present, otherwise a clear saved-address empty state and Manage addresses link.
- [ ] Recent Orders contains up to three current user orders with order number, placed date, item count, payment method/status, total and View details link.
- [ ] Each View details link opens the matching `order-detail.php?order=<order-number>` page.
- [ ] View all orders opens `profile.php?tab=orders`.
- [ ] Continue shopping opens `shop.php`.

### 3. Personal Info (`profile.php?tab=profile`)

- [ ] Avatar, read-only email, full name, phone, date of birth and gender inputs are visible and labelled.
- [ ] Email has no submitted editable `name` field and remains read-only.
- [ ] Upload accepts the existing JPEG, PNG, GIF and WebP types; the helper remains visible.
- [ ] Saving valid profile edits keeps the user on the Personal Info tab with the existing success message.
- [ ] Invalid phone/date/gender input preserves the existing validation/error behavior.

### 4. Addresses (`profile.php?tab=addresses`)

- [ ] Address cards display recipient, phone, street address, ward, district, province and optional postal code.
- [ ] Exactly one card is visually labelled Default when data has a default address.
- [ ] Edit, Delete and Make default actions remain visible only in their valid states and preserve CSRF fields.
- [ ] Add address scrolls to the form and all seven current address fields remain accessible.
- [ ] Province, district and ward dependent selects still load and change correctly.
- [ ] Create, edit, default change and delete retain their current redirect/success behavior.

### 5. Order History (`profile.php?tab=orders`)

- [ ] Every row shows existing data only: order number, placed date, item count, payment method/status, order status, currency/total and View details.
- [ ] Empty history shows the existing Shop now call to action.
- [ ] Pagination appears only for more than one page and Previous/Next links preserve `tab=orders`.
- [ ] Verify at least one order detail link and one pagination link.

### 6. Responsive and accessibility review

- [ ] At each viewport, `document.documentElement.scrollWidth <= document.documentElement.clientWidth`.
- [ ] Desktop preserves sidebar + content hierarchy and cards are readable without excessive empty gaps.
- [ ] Tablet moves navigation above content when needed without hiding a tab.
- [ ] Mobile account navigation is horizontally scrollable, has visible focus, and all four choices are reachable.
- [ ] Mobile Overview summary cards stack vertically; order metadata stacks with labels instead of being clipped.
- [ ] Mobile Personal Info fields and the address form are one column; Save/Add buttons are full width and reachable.
- [ ] Tap targets for nav controls, buttons and action links are at least roughly 44px high or have adequate surrounding spacing.
- [ ] Keyboard focus order reaches header controls, account tabs, form fields, address actions, order links and pagination. Focus is visible.
- [ ] No text overlaps, clipped controls, hidden labels or horizontal scrolling are present.

## Evidence to attach

Save eight screenshots: Overview, Personal Info, Addresses and Order History at desktop and mobile. Add a ninth tablet screenshot for the longest address form or an order row. Attach:

- browser/version and viewport used;
- authenticated account identifier (non-secret); 
- automated command output;
- browser console/network errors, if any;
- a pass/fail matrix with the failed checklist item, screenshot filename and reproduction steps for every failure.

## Pass criteria

The work passes only when all automated commands pass, all required tabs/actions render using existing data, every responsive check passes at the three viewports, and the evidence package contains the required screenshots and pass/fail matrix.
