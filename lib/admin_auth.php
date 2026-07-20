<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function createAdminAccount(PDO $db, string $email, string $password, string $fullName): array {
    $email = strtolower(trim($email));
    $fullName = trim($fullName);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'code' => 'invalid_email', 'error' => 'Please provide a valid Admin email address.'];
    }
    if (strlen($password) < 12) {
        return ['ok' => false, 'code' => 'weak_password', 'error' => 'Admin password must contain at least 12 characters.'];
    }
    if (mb_strlen($fullName, 'UTF-8') < 2 || mb_strlen($fullName, 'UTF-8') > 120) {
        return ['ok' => false, 'code' => 'invalid_name', 'error' => 'Admin name must contain 2 to 120 characters.'];
    }

    try {
        $statement = $db->prepare(
            "INSERT INTO users (email, password_hash, full_name, role, profile_completed, status, terms_accepted_at)
             VALUES (?, ?, ?, 'admin', 1, 'active', NOW())"
        );
        $statement->execute([$email, password_hash($password, PASSWORD_DEFAULT), $fullName]);
    } catch (PDOException $exception) {
        if ($exception->getCode() === '23000') {
            return ['ok' => false, 'code' => 'duplicate_email', 'error' => 'An account with this email already exists.'];
        }
        throw $exception;
    }

    return ['ok' => true, 'user_id' => (int) $db->lastInsertId()];
}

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
