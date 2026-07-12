<?php
declare(strict_types=1);

session_save_path(__DIR__ . '/../.tmp/sessions');

function failSessionTest(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function assertSessionTrue(bool $condition, string $message): void {
    if (!$condition) {
        failSessionTest($message);
    }
}

function assertSessionSame(mixed $expected, mixed $actual, string $message): void {
    if ($expected !== $actual) {
        failSessionTest($message);
    }
}

$authPath = __DIR__ . '/../lib/auth.php';
if (!file_exists($authPath)) {
    failSessionTest('Expected lib/auth.php to define secure session helpers.');
}
require_once $authPath;

startSecureSession();
$_SESSION = [];

$token = csrfToken();
assertSessionTrue(strlen($token) >= 32, 'CSRF tokens must have sufficient entropy.');
assertSessionTrue(verifyCsrfToken($token), 'The current CSRF token must verify.');
assertSessionTrue(!verifyCsrfToken('invalid-token'), 'An invalid CSRF token must be rejected.');

$sessionIdBeforeLogin = session_id();
loginUser(12345);
assertSessionSame(12345, currentUserId(), 'Login must persist only the authenticated user ID.');
assertSessionTrue(session_id() !== $sessionIdBeforeLogin, 'Login must regenerate the session ID.');

logoutUser();
assertSessionSame(null, currentUserId(), 'Logout must remove the authenticated user ID.');

echo "PASS: auth session and CSRF helpers\n";
