<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth_service.php';

function failAddressServiceTest(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function assertAddressServiceTrue(bool $condition, string $message): void {
    if (!$condition) {
        failAddressServiceTest($message);
    }
}

function assertAddressServiceSame(mixed $expected, mixed $actual, string $message): void {
    if ($expected !== $actual) {
        failAddressServiceTest($message . ' Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true) . '.');
    }
}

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
    $statement = $db->prepare('SELECT default_address_id FROM users WHERE id = ?');
    $statement->execute([$userId]);
    $value = $statement->fetchColumn();

    return $value === null ? null : (int) $value;
}

function defaultAddressCount(array $addresses): int {
    return count(array_filter(
        $addresses,
        static fn (array $address): bool => (bool) ($address['is_default'] ?? false)
    ));
}

$servicePath = __DIR__ . '/../lib/address_service.php';
if (!file_exists($servicePath)) {
    failAddressServiceTest('Expected lib/address_service.php to define address services.');
}
require_once $servicePath;

$db = getDB();
$fixture = __DIR__ . '/fixtures/vn-locations.json';
$password = 'Correct horse battery staple';

$db->beginTransaction();
try {
    $registrationA = registerUser(
        $db,
        'phase2-address-a-' . bin2hex(random_bytes(8)) . '@example.test',
        $password,
        $password,
        true
    );
    $registrationB = registerUser(
        $db,
        'phase2-address-b-' . bin2hex(random_bytes(8)) . '@example.test',
        $password,
        $password,
        true
    );
    assertAddressServiceTrue($registrationA['ok'], 'First address test account registration must succeed.');
    assertAddressServiceTrue($registrationB['ok'], 'Second address test account registration must succeed.');
    $userA = (int) $registrationA['user_id'];
    $userB = (int) $registrationB['user_id'];

    $first = createUserAddress($db, $userA, addressInput('Home'), $fixture);
    assertAddressServiceTrue($first['ok'], 'First address must be created.');
    assertAddressServiceSame($first['address_id'], currentDefaultId($db, $userA), 'First address must become default.');
    $afterFirstCreate = listUserAddresses($db, $userA);
    assertAddressServiceTrue($afterFirstCreate['ok'], 'First address must be listable.');
    assertAddressServiceSame(1, defaultAddressCount($afterFirstCreate['addresses']), 'The initial list must identify exactly one default address.');

    $second = createUserAddress($db, $userA, addressInput('Office'), $fixture);
    assertAddressServiceTrue($second['ok'], 'Second address must be created.');
    assertAddressServiceSame($first['address_id'], currentDefaultId($db, $userA), 'Second address must remain secondary.');

    $listed = listUserAddresses($db, $userA);
    assertAddressServiceTrue($listed['ok'], 'Owned addresses must be listed.');
    assertAddressServiceSame(2, count($listed['addresses']), 'Both active addresses must be listed.');

    assertAddressServiceTrue(setDefaultAddress($db, $userA, $second['address_id'])['ok'], 'Owned secondary address must become default.');
    assertAddressServiceSame($second['address_id'], currentDefaultId($db, $userA), 'Selected owned address must be stored as default.');
    $afterPromotion = listUserAddresses($db, $userA);
    assertAddressServiceTrue($afterPromotion['ok'], 'Addresses must be listable after default promotion.');
    assertAddressServiceSame(1, defaultAddressCount($afterPromotion['addresses']), 'The promoted list must identify exactly one default address.');
    $promotedDefault = array_values(array_filter(
        $afterPromotion['addresses'],
        static fn (array $address): bool => (bool) ($address['is_default'] ?? false)
    ));
    assertAddressServiceSame($second['address_id'], (int) $promotedDefault[0]['id'], 'The promoted address must be returned as default.');
    assertAddressServiceTrue(!setDefaultAddress($db, $userB, $second['address_id'])['ok'], 'Cross-user default selection must fail.');
    assertAddressServiceTrue(!updateUserAddress($db, $userB, $second['address_id'], addressInput('Stolen'), $fixture)['ok'], 'Cross-user update must fail.');
    assertAddressServiceTrue(!deleteUserAddress($db, $userB, $second['address_id'])['ok'], 'Cross-user deletion must fail.');

    $updated = updateUserAddress($db, $userA, $first['address_id'], addressInput('Parents'), $fixture);
    assertAddressServiceTrue($updated['ok'], 'Owned address update must succeed.');

    assertAddressServiceTrue(deleteUserAddress($db, $userA, $second['address_id'])['ok'], 'Default address deletion must succeed.');
    assertAddressServiceSame($first['address_id'], currentDefaultId($db, $userA), 'Most recently updated remaining address must become default.');

    $remaining = listUserAddresses($db, $userA);
    assertAddressServiceTrue($remaining['ok'], 'Remaining addresses must be listed after deletion.');
    assertAddressServiceSame(1, count($remaining['addresses']), 'Soft-deleted addresses must not be listed.');
    assertAddressServiceSame($first['address_id'], (int) $remaining['addresses'][0]['id'], 'Only the remaining owned address must be listed.');

    echo "PASS: address service lifecycle, ownership, and default invariants\n";
} finally {
    $db->rollBack();
}
