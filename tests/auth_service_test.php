<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function failTest(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function assertTrue(bool $condition, string $message): void {
    if (!$condition) {
        failTest($message);
    }
}

function assertSame(mixed $expected, mixed $actual, string $message): void {
    if ($expected !== $actual) {
        failTest($message . ' Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true) . '.');
    }
}

$servicePath = __DIR__ . '/../lib/auth_service.php';
if (!file_exists($servicePath)) {
    failTest('Expected lib/auth_service.php to define database-backed account services.');
}
require_once $servicePath;

$db = getDB();
$email = 'phase1-' . bin2hex(random_bytes(8)) . '@example.test';
$password = 'Correct horse battery staple';

$db->beginTransaction();
try {
    $registration = registerUser($db, $email, $password, $password, true);
    assertTrue($registration['ok'] === true, 'Registration with valid credentials must succeed.');
    assertTrue(isset($registration['user_id']) && $registration['user_id'] > 0, 'Registration must return the created user ID.');

    $userId = (int) $registration['user_id'];
    $statement = $db->prepare('SELECT email, password_hash, profile_completed, full_name, phone FROM users WHERE id = ?');
    $statement->execute([$userId]);
    $storedUser = $statement->fetch();

    assertSame($email, $storedUser['email'], 'Registered email must be stored.');
    assertTrue($storedUser['password_hash'] !== $password, 'A raw password must never be stored.');
    assertTrue(password_verify($password, $storedUser['password_hash']), 'Stored password must be a valid hash.');
    assertSame(0, (int) $storedUser['profile_completed'], 'New registrations must require profile setup.');

    $duplicate = registerUser($db, $email, $password, $password, true);
    assertTrue($duplicate['ok'] === false, 'Duplicate email registration must be rejected.');

    assertSame(null, authenticateUser($db, $email, 'not the account password'), 'Wrong password must not authenticate.');
    $authenticatedUser = authenticateUser($db, $email, $password);
    assertSame($userId, (int) $authenticatedUser['id'], 'Correct credentials must return the matching user.');

    $invalidProfile = completeUserProfile($db, $userId, '', '1999-01-02', 'female', '0901234567');
    assertTrue($invalidProfile['ok'] === false, 'Incomplete profiles must be rejected.');

    $profile = completeUserProfile($db, $userId, 'Mai Nguyen', '1999-01-02', 'female', '0901234567');
    assertTrue($profile['ok'] === true, 'A valid profile must be accepted.');

    $statement->execute([$userId]);
    $completedUser = $statement->fetch();
    assertSame('Mai Nguyen', $completedUser['full_name'], 'Profile setup must persist the name.');
    assertSame('0901234567', $completedUser['phone'], 'Profile setup must persist the phone number.');
    assertSame(1, (int) $completedUser['profile_completed'], 'Profile setup must mark the user complete.');

    $repeatedProfile = completeUserProfile($db, $userId, 'Mai Nguyen', '1999-01-02', 'female', '0901234567');
    assertTrue($repeatedProfile['ok'] === true, 'Repeating valid profile setup with unchanged data must remain successful.');

    echo "PASS: auth service registration, authentication, and profile completion\n";
} finally {
    $db->rollBack();
}
