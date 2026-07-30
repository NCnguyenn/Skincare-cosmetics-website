# My Profile UI Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Rebuild the authenticated My Profile area as a practical, responsive Lumenora account experience with Overview, Personal Info, Addresses, and Order History views.

**Architecture:** Keep `profile.php` as the server-rendered controller and preserve all existing POST actions, CSRF handling, services, and URLs. Add an Overview tab that reads existing profile, address, and order data; use `css/custom.css` for presentation-only changes scoped under `.profile-page`; add a source-level UI contract test that does not require a browser or database.

**Tech Stack:** PHP 8.3, Bootstrap 5 utilities, Font Awesome, existing `css/custom.css`, MySQL-backed existing services, PHP CLI contract tests.

## Global Constraints

- Use only existing functionality: profile editing, avatar upload, address CRUD/default selection, order list/pagination/detail, and sign out.
- Do not add delivery tracking, ETA, filters, loyalty, notification preferences, or new backend tables/services.
- Preserve all existing `action` values, POST forms, CSRF tokens, query parameters, and order-detail links.
- Match the approved visual system: `#F3EEE5` paper background, `#171312` ink, `#7D1428` oxblood emphasis, serif display headings, thin warm rules.
- Desktop and mobile must not horizontally overflow; mobile navigation remains keyboard-accessible and scrollable where appropriate.

---

### Task 1: Add a red UI contract for the new account information architecture

**Files:**
- Create: `tests/profile_ui_contract_test.php`
- Test: `tests/profile_ui_contract_test.php`

**Interfaces:**
- Consumes: source text in `profile.php` and `css/custom.css`.
- Produces: a PHP CLI test that exits non-zero until Overview markup and responsive profile selectors exist.

- [ ] **Step 1: Write the failing test**

```php
$profile = (string) file_get_contents(__DIR__ . '/../profile.php');
$css = (string) file_get_contents(__DIR__ . '/../css/custom.css');
assertProfileUi(str_contains($profile, "['overview', 'profile', 'addresses', 'orders']"), 'Profile must expose the Overview tab.');
assertProfileUi(str_contains($profile, 'Account overview'), 'Profile must render the Overview heading.');
assertProfileUi(str_contains($profile, 'profile-order-row'), 'Order history must expose responsive order rows.');
assertProfileUi(str_contains($css, '.profile-page .profile-layout'), 'Profile layout styles are missing.');
assertProfileUi(str_contains($css, '@media (max-width: 767.98px)'), 'Profile mobile rules are missing.');
```

- [ ] **Step 2: Run the test to verify it fails**

Run: `& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\profile_ui_contract_test.php`

Expected: `FAIL: Profile must expose the Overview tab.`

- [ ] **Step 3: Keep the test focused on visible structure**

Use a local `assertProfileUi(bool $condition, string $message): void` helper that writes `FAIL: <message>` to STDERR and exits `1`; finish by writing `PASS My Profile UI contract`.

- [ ] **Step 4: Commit after the later implementation task passes**

The test is committed together with its matching production UI changes, never independently while red.

### Task 2: Add the Overview and restructure the shared account shell

**Files:**
- Modify: `profile.php:22-33`
- Modify: `profile.php:174-227`
- Modify: `profile.php:368-401`
- Test: `tests/profile_ui_contract_test.php`

**Interfaces:**
- Consumes: `$user`, `$addresses`, `$ordersResult`, `$activeTab`, `$csrf`, `$avatarUrl` and existing `listUserOrders()`.
- Produces: `?tab=overview` as the default account view, with profile summary, default address, and up to three existing order records.

- [ ] **Step 1: Make the red test fail for the Overview contract**

Run the Task 1 command and confirm the first missing Overview assertion fails before changing `profile.php`.

- [ ] **Step 2: Implement the smallest compatible controller change**

```php
$requestedTab = (string) ($_GET['tab'] ?? 'overview');
$activeTab = in_array($requestedTab, ['overview', 'profile', 'addresses', 'orders'], true) ? $requestedTab : 'overview';
$ordersPerPage = $activeTab === 'overview' ? 3 : 10;
$ordersResult = in_array($activeTab, ['overview', 'orders'], true)
    ? listUserOrders($db, $userId, max(1, (int) ($_GET['page'] ?? 1)), $ordersPerPage)
    : ['ok' => true, 'orders' => [], 'pagination' => null];
$defaultAddress = null;
foreach ($addresses as $address) {
    if (!empty($address['is_default'])) { $defaultAddress = $address; break; }
}
```

Render the same shared profile header and an icon-labelled sidebar with Overview first. Render Overview summaries only from `$user`, `$defaultAddress`, and `$ordersResult['orders']`; link to existing `profile.php?tab=...` and `order-detail.php?order=...` destinations.

- [ ] **Step 3: Preserve all existing mutation form contracts**

Keep `update_profile`, `create_address`, `update_address`, `delete_address`, and `set_default_address` hidden fields, CSRF fields, form actions, and the edit anchor unchanged.

- [ ] **Step 4: Run the contract test**

Run: `& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\profile_ui_contract_test.php`

Expected: it may still fail only on responsive CSS selectors; no PHP parse errors.

### Task 3: Implement the desktop and mobile visual system

**Files:**
- Modify: `profile.php:230-401`
- Modify: `css/custom.css:8221-8318`
- Test: `tests/profile_ui_contract_test.php`

**Interfaces:**
- Consumes: semantic classes emitted by `profile.php` such as `.profile-layout`, `.profile-sidebar`, `.profile-overview-grid`, `.profile-summary-card`, `.profile-order-row`, and `.profile-form-panel`.
- Produces: a desktop two-column account layout and a mobile single-column layout with no markup behavior changes.

- [ ] **Step 1: Extend the red contract before styling**

Add assertions for `.profile-layout`, `.profile-overview-grid`, `.profile-order-row`, `.profile-address-card`, and mobile breakpoint rules. Run the test and confirm it fails for the first selector not yet in `custom.css`.

- [ ] **Step 2: Replace only the existing PROFILE CSS block**

Implement scoped rules with this structure:

```css
.profile-page { background: #F3EEE5; color: #171312; }
.profile-page .profile-layout { display: grid; grid-template-columns: minmax(13rem, 0.28fr) minmax(0, 1fr); }
.profile-page .profile-overview-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.25rem; }
.profile-page .profile-order-row { display: grid; grid-template-columns: 1.2fr .9fr .7fr .9fr .7fr auto; gap: 1rem; }
@media (max-width: 991.98px) { .profile-page .profile-layout { grid-template-columns: 1fr; } }
@media (max-width: 767.98px) { .profile-page .profile-overview-grid, .profile-page .profile-order-row { grid-template-columns: 1fr; } }
```

Use `#7D1428` only for active navigation, summary links, status emphasis, and default address label. Keep form controls and buttons rectangular/softly rounded in line with the current site.

- [ ] **Step 3: Make each information block self-explanatory**

Use small uppercase labels, visible field labels, labelled order metadata, an empty state for no default address, and no decorative element that obscures form or order content. Use the existing `images/profile_banner.png` only as a non-essential desktop context image.

- [ ] **Step 4: Run the contract and service tests**

Run:

```powershell
$envFile = 'D:\laragon\www\Lumenora\.env'
Get-Content $envFile | ForEach-Object { if ($_ -match '^\s*([^#=\s]+)\s*=\s*(.*)\s*$') { [Environment]::SetEnvironmentVariable($matches[1], $matches[2].Trim('"').Trim("'"), 'Process') } }
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests\profile_ui_contract_test.php
& $php tests\profile_service_test.php
```

Expected: both print `PASS` and exit `0`.

- [ ] **Step 5: Commit the complete UI change**

```powershell
git add profile.php css/custom.css tests/profile_ui_contract_test.php
git commit -m "feat: redesign my profile experience"
```

### Task 4: Prepare the independent responsive test handoff for Anti

**Files:**
- Create: `docs/test-plans/2026-07-30-my-profile-ui.md`

**Interfaces:**
- Consumes: the completed Profile UI, `tests/profile_ui_contract_test.php`, existing `scripts/check_user_ui.js`, and `docs/mockups/my-profile/*-practical-v2.png`.
- Produces: an executable test checklist for Anti without changing application behavior.

- [ ] **Step 1: Write exact environment/setup instructions**

Document the PHP server command, database prerequisites, authenticated test account prerequisite, desktop `1440×1000` and mobile `390×844` viewports, and the mockup reference file for each tab.

- [ ] **Step 2: Write visual and responsive acceptance cases**

Cover Overview, Personal Info, Addresses, and Order History at both viewports; tab navigation; action/link destinations; no horizontal overflow; keyboard focus; address-form field wrapping; order metadata wrapping; existing success/error notices; and empty states.

- [ ] **Step 3: Write regression commands and evidence requirements**

Require `tests/profile_ui_contract_test.php`, `tests/profile_service_test.php`, `tests/address_service_test.php`, `tests/order_service_test.php`, and `scripts/check_user_ui.js`. Require screenshots for every tab/viewport, test account data used, browser console/network errors, and a concise pass/fail matrix.

