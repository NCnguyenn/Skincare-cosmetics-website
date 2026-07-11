<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth_service.php';

function failProfileServiceTest(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function assertProfileServiceTrue(bool $condition, string $message): void {
    if (!$condition) {
        failProfileServiceTest($message);
    }
}

function assertProfileServiceSame(mixed $expected, mixed $actual, string $message): void {
    if ($expected !== $actual) {
        failProfileServiceTest($message . ' Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true) . '.');
    }
}

$servicePath = __DIR__ . '/../lib/profile_service.php';
if (file_exists($servicePath)) {
    require_once $servicePath;
}

$brokenDb = new PDO('sqlite::memory:');
$brokenDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$databaseFailure = updateUserProfile($brokenDb, 1, 'Nguyen An', '1995-03-20', 'male', '0912345678');
assertProfileServiceSame(false, $databaseFailure['ok'] ?? null, 'Database update failures must return a structured error.');
assertProfileServiceSame(
    'The profile could not be saved. Please try again.',
    $databaseFailure['error'] ?? null,
    'Database update failures must return a generic retry error.'
);

$vietnameseName = str_repeat('Đ', 120);
assertProfileServiceTrue(
    validateProfileData($vietnameseName, '1995-03-20', 'male', '0912345678')['ok'],
    'A 120-character Vietnamese profile name must be accepted.'
);
assertProfileServiceTrue(
    !validateProfileData($vietnameseName . 'Đ', '1995-03-20', 'male', '0912345678')['ok'],
    'A 121-character Vietnamese profile name must be rejected.'
);
assertProfileServiceSame('ĐÁ', profileInitials('đặng ánh'), 'Profile initials must preserve whole UTF-8 characters and uppercase them.');

$db = getDB();
$email = 'phase2-profile-' . bin2hex(random_bytes(8)) . '@example.test';
$password = 'Correct horse battery staple';

$db->beginTransaction();
try {
    $registration = registerUser($db, $email, $password, $password, true);
    assertProfileServiceTrue($registration['ok'] === true, 'Profile test account registration must succeed.');
    $userId = (int) $registration['user_id'];

    $result = updateUserProfile($db, $userId, 'Nguyen An', '1995-03-20', 'male', '0912345678');
    assertProfileServiceTrue($result['ok'], 'Valid profile update must succeed.');

    $statement = $db->prepare('SELECT email, full_name, phone, date_of_birth, gender, profile_completed FROM users WHERE id = ?');
    $statement->execute([$userId]);
    $row = $statement->fetch();
    assertProfileServiceSame($email, $row['email'], 'Profile update must not change email.');
    assertProfileServiceSame('Nguyen An', $row['full_name'], 'Profile name must be updated.');
    assertProfileServiceSame('0912345678', $row['phone'], 'Profile phone must be updated.');
    assertProfileServiceSame('1995-03-20', $row['date_of_birth'], 'Profile date of birth must be persisted.');
    assertProfileServiceSame('male', $row['gender'], 'Profile gender must be persisted.');
    assertProfileServiceSame(0, (int) $row['profile_completed'], 'An ordinary profile edit must not complete onboarding.');

    $completed = updateUserProfile($db, $userId, 'Nguyen An', '1995-03-20', 'male', '0912345678', true);
    assertProfileServiceTrue($completed['ok'], 'Onboarding profile update must complete the profile.');
    $ordinaryEdit = updateUserProfile($db, $userId, 'Nguyen Anh', '1994-04-21', 'other', '0987654321');
    assertProfileServiceTrue($ordinaryEdit['ok'], 'An ordinary edit of a completed profile must succeed.');
    $statement->execute([$userId]);
    $completedRow = $statement->fetch();
    assertProfileServiceSame(1, (int) $completedRow['profile_completed'], 'An ordinary profile edit must preserve profile_completed=1.');
    assertProfileServiceSame('1994-04-21', $completedRow['date_of_birth'], 'Ordinary edits must persist the updated date of birth.');
    assertProfileServiceSame('other', $completedRow['gender'], 'Ordinary edits must persist the updated gender.');

    $futureDob = updateUserProfile($db, $userId, 'Nguyen An', '2999-01-01', 'male', '0912345678');
    assertProfileServiceTrue($futureDob['ok'] === false, 'Future DOB must fail.');

    echo "PASS: profile service editable fields and immutable email\n";
} finally {
    $db->rollBack();
}
