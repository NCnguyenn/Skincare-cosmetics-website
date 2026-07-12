# Lumenora Profile and Address Management Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Turn My Profile into a database-backed profile editor and multi-address book with one default address per user and local Vietnam location dropdowns.

**Architecture:** Keep `profile.php` server-rendered and route its POST actions into focused profile, location, and address services. JavaScript only renders dependent selects from a bundled JSON snapshot; PHP resolves the submitted codes against the same snapshot before writing derived names through PDO.

**Tech Stack:** PHP 8.3, PDO MySQL 8.4, native sessions/CSRF, Bootstrap 5, vanilla JavaScript, local JSON data.

## Global Constraints

- Email is read-only and is never accepted by the profile update service.
- Every state-changing request uses `POST` plus `verifyCsrfToken()`.
- Every address query constrains both `addresses.id` and `addresses.user_id`.
- `users.default_address_id` is the only source of default-address state; do not add `addresses.is_default`.
- The first active address becomes default automatically; later addresses are secondary unless explicitly promoted.
- Address deletion is a soft delete through `deleted_at`.
- Province, district, and ward names are derived from `assets/data/vn-locations.json`, never trusted from the browser.
- Checkout, orders, and cart synchronization remain outside this plan.

---

## File Map

- Create `assets/data/vn-locations.json`: complete local three-level Vietnam location snapshot.
- Create `lib/location_service.php`: load/index/resolve province, district, and ward codes.
- Create `lib/profile_service.php`: profile validation and persistence.
- Create `lib/address_service.php`: address CRUD, ownership, default selection, and transactions.
- Create `js/profile-addresses.js`: dependent dropdown behavior and edit-form hydration.
- Modify `lib/auth_service.php`: delegate wizard profile persistence to the shared profile service.
- Replace `profile.php`: POST controller plus profile/address UI.
- Create `tests/location_service_test.php`, `tests/profile_service_test.php`, `tests/address_service_test.php`.
- Modify `tests/auth_service_test.php` and `tests/auth_page_contract_test.php` for regression coverage.

### Task 1: Local Vietnam location resolver

**Files:**
- Create: `assets/data/vn-locations.json`
- Create: `lib/location_service.php`
- Create: `tests/fixtures/vn-locations.json`
- Create: `tests/location_service_test.php`

**Interfaces:**
- Produces `loadVietnamLocations(string $jsonPath): array`.
- Produces `resolveVietnamLocation(string $jsonPath, string $provinceCode, string $districtCode, string $wardCode): ?array` returning `province_code`, `province_name`, `district_code`, `district_name`, `ward_code`, and `ward_name`.
- Browser code later consumes the same nested `code`, `name`, `districts`, and `wards` keys.

- [ ] **Step 1: Add the failing resolver test and a deterministic fixture**

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/location_service.php';

$fixture = __DIR__ . '/fixtures/vn-locations.json';
$resolved = resolveVietnamLocation($fixture, '79', '760', '26740');
if ($resolved !== [
    'province_code' => '79',
    'province_name' => 'Thành phố Hồ Chí Minh',
    'district_code' => '760',
    'district_name' => 'Quận 1',
    'ward_code' => '26740',
    'ward_name' => 'Phường Bến Nghé',
]) {
    fwrite(STDERR, "FAIL: valid location branch was not resolved\n");
    exit(1);
}
if (resolveVietnamLocation($fixture, '79', '001', '26740') !== null) {
    fwrite(STDERR, "FAIL: cross-province district must be rejected\n");
    exit(1);
}
echo "PASS: Vietnam location resolver\n";
```

Fixture content:

```json
[
  {
    "code": "79",
    "name": "Thành phố Hồ Chí Minh",
    "districts": [
      {
        "code": "760",
        "name": "Quận 1",
        "wards": [{"code": "26740", "name": "Phường Bến Nghé"}]
      }
    ]
  }
]
```

- [ ] **Step 2: Run the test and verify RED**

Run: `D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\location_service_test.php`

Expected: FAIL because `lib/location_service.php` does not exist or `resolveVietnamLocation()` is undefined.

- [ ] **Step 3: Implement strict JSON loading and branch resolution**

```php
<?php
declare(strict_types=1);

function loadVietnamLocations(string $jsonPath): array {
    $json = file_get_contents($jsonPath);
    if ($json === false) {
        throw new RuntimeException('Vietnam location data is unavailable.');
    }
    $locations = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($locations)) {
        throw new RuntimeException('Vietnam location data is invalid.');
    }
    return $locations;
}

function resolveVietnamLocation(string $jsonPath, string $provinceCode, string $districtCode, string $wardCode): ?array {
    foreach (loadVietnamLocations($jsonPath) as $province) {
        if ((string) ($province['code'] ?? '') !== $provinceCode) continue;
        foreach (($province['districts'] ?? []) as $district) {
            if ((string) ($district['code'] ?? '') !== $districtCode) continue;
            foreach (($district['wards'] ?? []) as $ward) {
                if ((string) ($ward['code'] ?? '') !== $wardCode) continue;
                return [
                    'province_code' => $provinceCode,
                    'province_name' => (string) $province['name'],
                    'district_code' => $districtCode,
                    'district_name' => (string) $district['name'],
                    'ward_code' => $wardCode,
                    'ward_name' => (string) $ward['name'],
                ];
            }
        }
    }
    return null;
}
```

Populate `assets/data/vn-locations.json` with the complete project snapshot using exactly the fixture schema; preserve codes as strings so leading zeroes are not lost.

- [ ] **Step 4: Run resolver tests and JSON syntax verification**

Run: `D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\location_service_test.php`

Expected: `PASS: Vietnam location resolver`.

- [ ] **Step 5: Commit the resolver and dataset**

```powershell
git add assets/data/vn-locations.json lib/location_service.php tests/fixtures/vn-locations.json tests/location_service_test.php
git commit -m "feat: add local Vietnam location resolver"
```

### Task 2: Shared profile update service

**Files:**
- Create: `lib/profile_service.php`
- Modify: `lib/auth_service.php`
- Create: `tests/profile_service_test.php`
- Modify: `tests/auth_service_test.php`

**Interfaces:**
- Produces `validateProfileData(string $fullName, string $dateOfBirth, string $gender, string $phone): array` with `ok`, normalized `data`, or `error`.
- Produces `updateUserProfile(PDO $db, int $userId, string $fullName, string $dateOfBirth, string $gender, string $phone, bool $markCompleted = false): array`.
- `completeUserProfile()` remains backward compatible and delegates with `$markCompleted = true`.

- [ ] **Step 1: Write failing tests for editable fields and immutable email**

```php
$result = updateUserProfile($db, $userId, 'Nguyen An', '1995-03-20', 'male', '0912345678');
assertTrue($result['ok'], 'Valid profile update must succeed.');
$row = $db->query("SELECT email, full_name, phone FROM users WHERE id = {$userId}")->fetch();
assertSame($email, $row['email'], 'Profile update must not change email.');
assertSame('Nguyen An', $row['full_name'], 'Profile name must be updated.');
assertTrue(!updateUserProfile($db, $userId, 'Nguyen An', '2999-01-01', 'male', '0912345678')['ok'], 'Future DOB must fail.');
```

- [ ] **Step 2: Run the profile test and verify RED**

Run: `D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\profile_service_test.php`

Expected: FAIL because `updateUserProfile()` is undefined.

- [ ] **Step 3: Extract exact validation and prepared update**

```php
function updateUserProfile(PDO $db, int $userId, string $fullName, string $dateOfBirth, string $gender, string $phone, bool $markCompleted = false): array {
    $validated = validateProfileData($fullName, $dateOfBirth, $gender, $phone);
    if (!$validated['ok']) return $validated;
    $data = $validated['data'];
    $sql = $markCompleted
        ? "UPDATE users SET full_name=?, date_of_birth=?, gender=?, phone=?, profile_completed=1 WHERE id=? AND status='active'"
        : "UPDATE users SET full_name=?, date_of_birth=?, gender=?, phone=? WHERE id=? AND status='active'";
    $statement = $db->prepare($sql);
    $statement->execute([$data['full_name'], $data['date_of_birth'], $data['gender'], $data['phone'], $userId]);
    return findUserByIdForProfileUpdate($db, $userId) ? ['ok' => true] : ['ok' => false, 'error' => 'Your account is not available.'];
}
```

Implement the validation and existence check in the same service so it does not depend on `auth_service.php`:

```php
function validateProfileData(string $fullName, string $dateOfBirth, string $gender, string $phone): array {
    $fullName = trim($fullName);
    $dateOfBirth = trim($dateOfBirth);
    $gender = trim($gender);
    $phone = trim($phone);
    if ($fullName === '' || strlen($fullName) > 120) return ['ok' => false, 'error' => 'Please enter your full name.'];
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $dateOfBirth);
    $errors = DateTimeImmutable::getLastErrors();
    if (!$date || ($errors !== false && ($errors['warning_count'] || $errors['error_count'])) || $date->format('Y-m-d') !== $dateOfBirth || $date > new DateTimeImmutable('today')) {
        return ['ok' => false, 'error' => 'Please enter a valid date of birth.'];
    }
    if (!in_array($gender, ['female', 'male', 'non_binary', 'other', 'prefer_not_to_say'], true)) {
        return ['ok' => false, 'error' => 'Please select a gender option.'];
    }
    if (!preg_match('/^\+?[0-9][0-9 .-]{7,28}$/', $phone)) return ['ok' => false, 'error' => 'Please enter a valid phone number.'];
    return ['ok' => true, 'data' => [
        'full_name' => $fullName,
        'date_of_birth' => $dateOfBirth,
        'gender' => $gender,
        'phone' => $phone,
    ]];
}

function findUserByIdForProfileUpdate(PDO $db, int $userId): ?array {
    $statement = $db->prepare("SELECT id FROM users WHERE id=? AND status='active' LIMIT 1");
    $statement->execute([$userId]);
    return $statement->fetch() ?: null;
}
```

- [ ] **Step 4: Delegate onboarding and run both test suites**

Modify `completeUserProfile()` to return `updateUserProfile($db, $userId, $fullName, $dateOfBirth, $gender, $phone, true)` after requiring `profile_service.php`.

Run: `D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\profile_service_test.php; D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\auth_service_test.php`

Expected: both suites print PASS.

- [ ] **Step 5: Commit profile persistence**

```powershell
git add lib/profile_service.php lib/auth_service.php tests/profile_service_test.php tests/auth_service_test.php
git commit -m "feat: persist editable profile details"
```

### Task 3: Address service and default-address invariants

**Files:**
- Create: `lib/address_service.php`
- Create: `tests/address_service_test.php`

**Interfaces:**
- Produces `listUserAddresses(PDO $db, int $userId): array`.
- Produces `createUserAddress(PDO $db, int $userId, array $input, string $locationsPath): array`.
- Produces `updateUserAddress(PDO $db, int $userId, int $addressId, array $input, string $locationsPath): array`.
- Produces `setDefaultAddress(PDO $db, int $userId, int $addressId): array`.
- Produces `deleteUserAddress(PDO $db, int $userId, int $addressId): array`.
- Every result is `['ok' => true, ...]` or `['ok' => false, 'error' => string]`.

- [ ] **Step 1: Write failing lifecycle and ownership tests**

```php
function addressInput(string $label): array {
    return [
        'recipient_name' => $label . ' Recipient',
        'phone' => '0912345678',
        'province_code' => '79',
        'district_code' => '760',
        'ward_code' => '26740',
        'address_line' => $label . ' Street',
        'postal_code' => '700000',
    ];
}

function currentDefaultId(PDO $db, int $userId): ?int {
    $statement = $db->prepare('SELECT default_address_id FROM users WHERE id=?');
    $statement->execute([$userId]);
    $value = $statement->fetchColumn();
    return $value === null ? null : (int) $value;
}

$first = createUserAddress($db, $userA, addressInput('Home'), $fixture);
assertTrue($first['ok'], 'First address must be created.');
assertSame($first['address_id'], currentDefaultId($db, $userA), 'First address must become default.');

$second = createUserAddress($db, $userA, addressInput('Office'), $fixture);
assertSame($first['address_id'], currentDefaultId($db, $userA), 'Second address must remain secondary.');
assertTrue(setDefaultAddress($db, $userA, $second['address_id'])['ok'], 'Owned secondary address must become default.');
assertTrue(!updateUserAddress($db, $userB, $second['address_id'], addressInput('Stolen'), $fixture)['ok'], 'Cross-user update must fail.');
assertTrue(deleteUserAddress($db, $userA, $second['address_id'])['ok'], 'Default address deletion must succeed.');
assertSame($first['address_id'], currentDefaultId($db, $userA), 'Most recently updated remaining address must become default.');
```

Create two active test users inside an outer PDO transaction and rollback in `finally`, matching the existing auth tests.

- [ ] **Step 2: Run the address test and verify RED**

Run: `D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\address_service_test.php`

Expected: FAIL because `lib/address_service.php` does not exist.

- [ ] **Step 3: Implement input normalization and ownership-scoped queries**

```php
function normalizeAddressInput(array $input, string $locationsPath): array {
    $location = resolveVietnamLocation(
        $locationsPath,
        trim((string) ($input['province_code'] ?? '')),
        trim((string) ($input['district_code'] ?? '')),
        trim((string) ($input['ward_code'] ?? ''))
    );
    if ($location === null) return ['ok' => false, 'error' => 'Please select a valid Vietnam address.'];
    $recipient = trim((string) ($input['recipient_name'] ?? ''));
    $phone = trim((string) ($input['phone'] ?? ''));
    $line = trim((string) ($input['address_line'] ?? ''));
    if ($recipient === '' || strlen($recipient) > 120) return ['ok' => false, 'error' => 'Please enter the recipient name.'];
    if (!preg_match('/^\+?[0-9][0-9 .-]{7,28}$/', $phone)) return ['ok' => false, 'error' => 'Please enter a valid phone number.'];
    if ($line === '' || strlen($line) > 255) return ['ok' => false, 'error' => 'Please enter the street address.'];
    return ['ok' => true, 'data' => $location + [
        'recipient_name' => $recipient,
        'phone' => $phone,
        'address_line' => $line,
        'postal_code' => trim((string) ($input['postal_code'] ?? '')) ?: null,
    ]];
}
```

All select/update statements for an existing address use `WHERE id = ? AND user_id = ? AND deleted_at IS NULL`.

- [ ] **Step 4: Implement transaction ownership and default rules**

Use this transaction pattern in create/default/delete functions so tests can wrap them in an outer transaction:

```php
$ownsTransaction = !$db->inTransaction();
if ($ownsTransaction) $db->beginTransaction();
try {
    $lock = $db->prepare("SELECT default_address_id FROM users WHERE id=? AND status='active' FOR UPDATE");
    $lock->execute([$userId]);
    $user = $lock->fetch();
    if (!$user) throw new RuntimeException('Account unavailable.');
    // scoped insert/update/delete and default selection
    if ($ownsTransaction) $db->commit();
} catch (Throwable $exception) {
    if ($ownsTransaction && $db->inTransaction()) $db->rollBack();
    return ['ok' => false, 'error' => 'The address could not be saved.'];
}
```

For default deletion, soft-delete the target, then select replacement with:

```sql
SELECT id FROM addresses
WHERE user_id = ? AND deleted_at IS NULL
ORDER BY updated_at DESC, id DESC
LIMIT 1
```

- [ ] **Step 5: Run address and auth regression tests**

Run: `D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\address_service_test.php; D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\auth_service_test.php`

Expected: both suites print PASS and leave no committed test rows.

- [ ] **Step 6: Commit address services**

```powershell
git add lib/address_service.php tests/address_service_test.php
git commit -m "feat: add multi-address account service"
```

### Task 4: Profile controller and responsive account UI

**Files:**
- Modify: `profile.php`
- Create: `js/profile-addresses.js`
- Modify: `tests/auth_page_contract_test.php`

**Interfaces:**
- Consumes all Task 2 and Task 3 service functions.
- POST actions are exactly `update_profile`, `create_address`, `update_address`, `delete_address`, and `set_default_address`.
- JavaScript consumes `window.LUMENORA_PROFILE` with `locationsUrl` and optional `editingAddress` codes.

- [ ] **Step 1: Extend the contract test and verify RED**

```php
assertPageContains($root . '/profile.php', "value=\"update_profile\"");
assertPageContains($root . '/profile.php', "value=\"create_address\"");
assertPageContains($root . '/profile.php', "value=\"set_default_address\"");
assertPageContains($root . '/profile.php', 'js/profile-addresses.js');
assertPageContains($root . '/profile.php', 'readonly');
if (str_contains(file_get_contents($root . '/profile.php'), 'under development')) failPageTest('Address UI must be implemented.');
```

Run: `D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\auth_page_contract_test.php`

Expected: FAIL because the current page has no address actions.

- [ ] **Step 2: Implement POST/Redirect/Get routing**

At the top of `profile.php`, load the three services, verify CSRF, switch on `$_POST['action']`, and call only the matching function. Successful actions redirect to:

```php
$tab = $action === 'update_profile' ? 'profile' : 'addresses';
redirectTo("profile.php?tab={$tab}&saved=1");
```

Unknown actions return `['ok' => false, 'error' => 'Unsupported profile action.']`. Validation errors stay on the same request and repopulate the relevant form.

- [ ] **Step 3: Build the two-tab server-rendered UI**

Render:

- Personal form with CSRF, `action=update_profile`, readonly email without `name`, and editable profile fields.
- Address list from `listUserAddresses()`, with badges determined by returned `is_default`.
- Per-card POST forms for `set_default_address` and `delete_address`, each containing CSRF and `address_id`.
- Shared add/edit form containing codes only; names are display text and are never accepted by PHP.
- Empty state with an “Add your first address” action.

Escape every database value with `htmlspecialchars()`.

- [ ] **Step 4: Implement dependent dropdowns and edit hydration**

```javascript
document.addEventListener('DOMContentLoaded', async () => {
  try {
    const config = window.LUMENORA_PROFILE;
    const provinces = await fetch(config.locationsUrl, { credentials: 'same-origin' }).then(response => {
      if (!response.ok) throw new Error('Location data unavailable');
      return response.json();
    });
    const province = document.querySelector('[name="province_code"]');
    const district = document.querySelector('[name="district_code"]');
    const ward = document.querySelector('[name="ward_code"]');

  const replaceOptions = (select, rows, placeholder) => {
    select.replaceChildren(new Option(placeholder, ''));
    rows.forEach(row => select.add(new Option(row.name, String(row.code))));
  };
  const selectedProvince = () => provinces.find(row => String(row.code) === province.value);
  const selectedDistrict = () => (selectedProvince()?.districts || []).find(row => String(row.code) === district.value);

  replaceOptions(province, provinces, 'Chọn Tỉnh/Thành');
  province.addEventListener('change', () => {
    replaceOptions(district, selectedProvince()?.districts || [], 'Chọn Quận/Huyện');
    replaceOptions(ward, [], 'Chọn Phường/Xã');
  });
  district.addEventListener('change', () => {
    replaceOptions(ward, selectedDistrict()?.wards || [], 'Chọn Phường/Xã');
  });

    if (config.editingAddress) {
      province.value = String(config.editingAddress.province_code);
      province.dispatchEvent(new Event('change'));
      district.value = String(config.editingAddress.district_code);
      district.dispatchEvent(new Event('change'));
      ward.value = String(config.editingAddress.ward_code);
    }
  } catch (error) {
    document.querySelectorAll('[data-location-select]').forEach(control => control.disabled = true);
    document.querySelector('[data-location-error]').hidden = false;
  }
});
```

Add `data-location-select` to all three selects and render `<p data-location-error hidden>Không thể tải dữ liệu địa chỉ. Vui lòng tải lại trang.</p>` below them.

- [ ] **Step 5: Run contract, service, and lint verification**

Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\auth_page_contract_test.php
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\profile_service_test.php
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\address_service_test.php
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l profile.php
```

Expected: all three suites PASS and `profile.php` reports no syntax errors.

- [ ] **Step 6: Commit the Profile experience**

```powershell
git add profile.php js/profile-addresses.js tests/auth_page_contract_test.php
git commit -m "feat: build real profile and address book"
```

### Task 5: End-to-end verification and handoff

**Files:**
- Modify: `docs/database-implementation-report.md`

**Interfaces:**
- Documents the completed Phase 2 behavior and leaves Phase 3 checkout explicitly pending.

- [ ] **Step 1: Start the approved local PHP server**

Run the existing PHP 8.3 server at `http://127.0.0.1:8088` with `session.save_path=D:\laragon\www\Lumenora\.tmp\sessions`.

- [ ] **Step 2: Run the complete HTTP lifecycle**

Use one authenticated web session to submit real CSRF-protected forms in this order:

1. Update profile and verify email is unchanged.
2. Create the first address and verify its `Mặc định` badge.
3. Create a second address and verify its `Địa chỉ phụ` badge.
4. Promote the second address and verify badges swap.
5. Edit the second address and verify persisted values after reload.
6. Delete the default address and verify the remaining address becomes default.

Expected: every POST redirects back to the correct tab with `saved=1`, and every reload matches database state.

- [ ] **Step 3: Run the final automated suite**

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\auth_service_test.php
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\auth_session_test.php
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\auth_page_contract_test.php
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\location_service_test.php
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\profile_service_test.php
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe tests\address_service_test.php
```

Expected: six PASS results, no warnings, and no remaining test transaction rows.

- [ ] **Step 4: Update the implementation report**

Add a Phase 2 section stating that profile edits and multi-address CRUD are live, email remains immutable, locations are validated from the bundled JSON, and Checkout/order history remain Phase 3.

- [ ] **Step 5: Commit documentation**

```powershell
git add docs/database-implementation-report.md
git commit -m "docs: report profile address completion"
```
