<?php
declare(strict_types=1);

require_once __DIR__ . '/profile_service.php';

function registerUser(PDO $db, string $email, string $password, string $confirmation, bool $acceptedTerms): array {
    $email = strtolower(trim($email));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'error' => 'Please enter a valid email address.'];
    }
    if (strlen($password) < 8) {
        return ['ok' => false, 'error' => 'Password must be at least 8 characters.'];
    }
    if (!hash_equals($password, $confirmation)) {
        return ['ok' => false, 'error' => 'Passwords do not match.'];
    }
    if (!$acceptedTerms) {
        return ['ok' => false, 'error' => 'You must accept the Terms and Conditions.'];
    }

    $existing = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $existing->execute([$email]);
    if ($existing->fetch()) {
        return ['ok' => false, 'error' => 'An account with this email already exists.'];
    }

    try {
        $statement = $db->prepare(
            'INSERT INTO users (email, password_hash, profile_completed, terms_accepted_at)
             VALUES (?, ?, 0, NOW())'
        );
        $statement->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
    } catch (PDOException $exception) {
        if ($exception->getCode() === '23000') {
            return ['ok' => false, 'error' => 'An account with this email already exists.'];
        }
        throw $exception;
    }

    return ['ok' => true, 'user_id' => (int) $db->lastInsertId()];
}

function authenticateUser(PDO $db, string $email, string $password): ?array {
    $email = strtolower(trim($email));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        return null;
    }

    $statement = $db->prepare(
        "SELECT id, email, password_hash, full_name, phone, date_of_birth, gender, role, profile_completed
         FROM users
         WHERE email = ? AND status = 'active'
         LIMIT 1"
    );
    $statement->execute([$email]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return null;
    }

    if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
        $rehash = $db->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $rehash->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
    }

    unset($user['password_hash']);
    return $user;
}

function findUserById(PDO $db, int $userId): ?array {
    $statement = $db->prepare(
        "SELECT id, email, full_name, phone, date_of_birth, gender, role, profile_completed
         FROM users
         WHERE id = ? AND status = 'active'
         LIMIT 1"
    );
    $statement->execute([$userId]);
    $user = $statement->fetch();

    return $user ?: null;
}

function completeUserProfile(PDO $db, int $userId, string $fullName, string $dateOfBirth, string $gender, string $phone): array {
    return updateUserProfile($db, $userId, $fullName, $dateOfBirth, $gender, $phone, true);
}
