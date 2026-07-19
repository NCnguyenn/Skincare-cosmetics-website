<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/auth_service.php';

function adminAuthFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function adminAuthAssert(bool $condition, string $message): void {
    if (!$condition) adminAuthFail($message);
}

$adminAuthPath = __DIR__ . '/../lib/admin_auth.php';
if (!is_file($adminAuthPath)) adminAuthFail('lib/admin_auth.php must exist.');
require_once $adminAuthPath;

$db = getDB();
$token = bin2hex(random_bytes(8));
$adminEmail = "admin-auth-{$token}@example.test";
$customerEmail = "customer-auth-{$token}@example.test";
$password = 'ValidPassword123';

$db->beginTransaction();
try {
    $created = createAdminAccount($db, "created-admin-{$token}@example.test", $password, 'Created Admin');
    adminAuthAssert(($created['ok'] ?? false) === true, 'Admin bootstrap service must create a valid Admin account.');
    $createdId = (int) ($created['user_id'] ?? 0);
    adminAuthAssert(isAdminUser($db, $createdId), 'Bootstrapped account must have the Admin role.');
    $duplicate = createAdminAccount($db, "created-admin-{$token}@example.test", $password, 'Created Admin');
    adminAuthAssert(($duplicate['ok'] ?? true) === false, 'Admin bootstrap must reject duplicate email addresses.');

    $insert = $db->prepare(
        'INSERT INTO users (email, password_hash, full_name, role, profile_completed, status)
         VALUES (?, ?, ?, ?, 1, \'active\')'
    );
    $insert->execute([$adminEmail, password_hash($password, PASSWORD_DEFAULT), 'Test Admin', 'admin']);
    $adminId = (int) $db->lastInsertId();
    $insert->execute([$customerEmail, password_hash($password, PASSWORD_DEFAULT), 'Test Customer', 'customer']);
    $customerId = (int) $db->lastInsertId();

    $admin = authenticateUser($db, $adminEmail, $password);
    adminAuthAssert(is_array($admin), 'Valid Admin credentials must authenticate.');
    adminAuthAssert(($admin['role'] ?? null) === 'admin', 'Authentication must return the current role.');
    adminAuthAssert(isAdminUser($db, $adminId), 'Active Admin must pass isAdminUser().');
    adminAuthAssert(!isAdminUser($db, $customerId), 'Customer must fail isAdminUser().');

    $activeAdmin = adminFindActiveUser($db, $adminId);
    adminAuthAssert(($activeAdmin['email'] ?? null) === $adminEmail, 'Admin core lookup must return the active account.');
    adminAuthAssert(($activeAdmin['role'] ?? null) === 'admin', 'Admin core lookup must include role.');

    $loginSource = (string) file_get_contents(__DIR__ . '/../login.php');
    adminAuthAssert(str_contains($loginSource, "['role'] ?? ''") && str_contains($loginSource, "=== 'admin'"), 'Login must route Admin before User profile flow.');
    adminAuthAssert(str_contains($loginSource, 'admin/index.php'), 'Login must target the Admin dashboard.');

    echo "PASS Admin authentication and role routing contract\n";
} finally {
    $db->rollBack();
}
