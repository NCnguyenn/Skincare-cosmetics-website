<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function adminFindActiveUser(PDO $db, int $userId): ?array {
    $statement = $db->prepare(
        "SELECT id, email, full_name, role, profile_completed
         FROM users
         WHERE id = ? AND status = 'active'
         LIMIT 1"
    );
    $statement->execute([$userId]);
    $user = $statement->fetch();

    return $user ?: null;
}

function isAdminUser(PDO $db, int $userId): bool {
    $user = adminFindActiveUser($db, $userId);
    return $user !== null && (string) $user['role'] === 'admin';
}

function adminJsonError(int $status, string $code): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'code' => $code], JSON_THROW_ON_ERROR);
    exit;
}

function requireAdminUser(PDO $db): array {
    $userId = currentUserId();
    if ($userId === null) {
        redirectTo('../login.php');
    }

    $user = adminFindActiveUser($db, $userId);
    if ($user === null || (string) $user['role'] !== 'admin') {
        redirectTo('../login.php');
    }

    return $user;
}

function requireAdminApiUser(PDO $db): array {
    $userId = currentUserId();
    if ($userId === null) {
        adminJsonError(401, 'authentication_required');
    }

    $user = adminFindActiveUser($db, $userId);
    if ($user === null || (string) $user['role'] !== 'admin') {
        adminJsonError(403, 'admin_access_required');
    }

    return $user;
}
