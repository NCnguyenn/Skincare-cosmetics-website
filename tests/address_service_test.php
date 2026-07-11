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

$fixture = __DIR__ . '/fixtures/vn-locations.json';
$password = 'Correct horse battery staple';

class FailingBeginTransactionPdo extends PDO {
    public function __construct() {}

    public function inTransaction(): bool {
        return false;
    }

    public function beginTransaction(): bool {
        throw new RuntimeException('sensitive transaction failure');
    }
}

$failingTransactionDb = new FailingBeginTransactionPdo();
foreach ([
    createUserAddress($failingTransactionDb, 1, addressInput('Failure'), $fixture),
    setDefaultAddress($failingTransactionDb, 1, 1),
    deleteUserAddress($failingTransactionDb, 1, 1),
] as $transactionFailure) {
    assertAddressServiceSame(false, $transactionFailure['ok'] ?? null, 'Transaction acquisition failures must return a structured error.');
    assertAddressServiceSame(
        'The address could not be saved.',
        $transactionFailure['error'] ?? null,
        'Transaction acquisition failures must return the generic address error.'
    );
}

$vietnameseInput = addressInput('Vietnamese');
$vietnameseInput['recipient_name'] = str_repeat('Đ', 120);
$vietnameseInput['address_line'] = str_repeat('ộ', 255);
assertAddressServiceTrue(
    normalizeAddressInput($vietnameseInput, $fixture)['ok'],
    'Vietnamese recipient and street values at their character limits must be accepted.'
);
$vietnameseInput['recipient_name'] .= 'Đ';
assertAddressServiceTrue(
    !normalizeAddressInput($vietnameseInput, $fixture)['ok'],
    'Vietnamese recipient names above 120 characters must be rejected.'
);
$vietnameseInput = addressInput('Vietnamese');
$vietnameseInput['address_line'] = str_repeat('ộ', 256);
assertAddressServiceTrue(
    !normalizeAddressInput($vietnameseInput, $fixture)['ok'],
    'Vietnamese street addresses above 255 characters must be rejected.'
);
$longPostalInput = addressInput('Postal');
$longPostalInput['postal_code'] = str_repeat('1', 21);
assertAddressServiceTrue(
    !normalizeAddressInput($longPostalInput, $fixture)['ok'],
    'Postal codes above the schema maximum of 20 characters must be rejected.'
);

$db = getDB();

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

    $third = createUserAddress($db, $userA, addressInput('Studio'), $fixture);
    assertAddressServiceTrue($third['ok'], 'Third address must be created.');
    assertAddressServiceSame($first['address_id'], currentDefaultId($db, $userA), 'Third address must remain secondary.');

    $fourth = createUserAddress($db, $userA, addressInput('Warehouse'), $fixture);
    assertAddressServiceTrue($fourth['ok'], 'Fourth address must be created.');
    assertAddressServiceSame($first['address_id'], currentDefaultId($db, $userA), 'Fourth address must remain secondary.');

    $listed = listUserAddresses($db, $userA);
    assertAddressServiceTrue($listed['ok'], 'Owned addresses must be listed.');
    assertAddressServiceSame(4, count($listed['addresses']), 'All active addresses must be listed.');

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

    $tieCompetitors = $db->prepare('UPDATE addresses SET updated_at = ? WHERE user_id = ? AND id IN (?, ?)');
    $tieCompetitors->execute(['2026-01-01 00:00:00', $userA, $first['address_id'], $third['address_id']]);
    $olderHigherId = $db->prepare('UPDATE addresses SET updated_at = ? WHERE user_id = ? AND id = ?');
    $olderHigherId->execute(['2025-01-01 00:00:00', $userA, $fourth['address_id']]);

    assertAddressServiceTrue(deleteUserAddress($db, $userA, $second['address_id'])['ok'], 'Default address deletion must succeed.');
    assertAddressServiceSame($third['address_id'], currentDefaultId($db, $userA), 'The greatest id must win when replacement timestamps tie.');

    $remaining = listUserAddresses($db, $userA);
    assertAddressServiceTrue($remaining['ok'], 'Remaining addresses must be listed after deletion.');
    assertAddressServiceSame(3, count($remaining['addresses']), 'Soft-deleted addresses must not be listed.');

    assertAddressServiceTrue(deleteUserAddress($db, $userA, $third['address_id'])['ok'], 'Replacement default deletion must succeed.');
    assertAddressServiceSame($first['address_id'], currentDefaultId($db, $userA), 'A newer timestamp must outrank a greater id.');
    assertAddressServiceTrue(deleteUserAddress($db, $userA, $first['address_id'])['ok'], 'Next replacement deletion must succeed.');
    assertAddressServiceSame($fourth['address_id'], currentDefaultId($db, $userA), 'The last remaining address must become default.');
    assertAddressServiceTrue(deleteUserAddress($db, $userA, $fourth['address_id'])['ok'], 'Final address deletion must succeed.');
    assertAddressServiceSame(null, currentDefaultId($db, $userA), 'Deleting the final address must clear the default address id.');
    $afterFinalDelete = listUserAddresses($db, $userA);
    assertAddressServiceSame(0, count($afterFinalDelete['addresses']), 'No active addresses may remain after final deletion.');

    echo "PASS: address service lifecycle, ownership, and default invariants\n";
} finally {
    $db->rollBack();
}
