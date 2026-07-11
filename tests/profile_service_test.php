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

    $statement = $db->prepare('SELECT email, full_name, phone, profile_completed FROM users WHERE id = ?');
    $statement->execute([$userId]);
    $row = $statement->fetch();
    assertProfileServiceSame($email, $row['email'], 'Profile update must not change email.');
    assertProfileServiceSame('Nguyen An', $row['full_name'], 'Profile name must be updated.');
    assertProfileServiceSame('0912345678', $row['phone'], 'Profile phone must be updated.');
    assertProfileServiceSame(0, (int) $row['profile_completed'], 'An ordinary profile edit must not complete onboarding.');

    $futureDob = updateUserProfile($db, $userId, 'Nguyen An', '2999-01-01', 'male', '0912345678');
    assertProfileServiceTrue($futureDob['ok'] === false, 'Future DOB must fail.');

    echo "PASS: profile service editable fields and immutable email\n";
} finally {
    $db->rollBack();
}
