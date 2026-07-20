<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/admin_auth.php';

$email = (string) getenv('LUMENORA_ADMIN_EMAIL');
$password = (string) getenv('LUMENORA_ADMIN_PASSWORD');
$name = trim((string) getenv('LUMENORA_ADMIN_NAME')) ?: 'Lumenora Admin';

$result = createAdminAccount(getDB(), $email, $password, $name);
if (!($result['ok'] ?? false)) {
    fwrite(STDERR, 'FAIL: ' . ($result['error'] ?? 'Admin account could not be created.') . PHP_EOL);
    exit(1);
}

fwrite(STDOUT, 'PASS: Admin account created for ' . strtolower(trim($email)) . PHP_EOL);
