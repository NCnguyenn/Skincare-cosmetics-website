<?php
declare(strict_types=1);

function startSecureSession(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function currentUserId(): ?int {
    startSecureSession();
    $userId = $_SESSION['user_id'] ?? null;

    return is_int($userId) && $userId > 0 ? $userId : null;
}

function loginUser(int $userId): void {
    startSecureSession();
    session_regenerate_id(true);
    $_SESSION = ['user_id' => $userId];
}

function logoutUser(): void {
    startSecureSession();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $parameters = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $parameters['path'],
            'domain' => $parameters['domain'],
            'secure' => $parameters['secure'],
            'httponly' => $parameters['httponly'],
            'samesite' => $parameters['samesite'] ?? 'Lax',
        ]);
    }

    session_destroy();
}

function csrfToken(): string {
    startSecureSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool {
    startSecureSession();
    $storedToken = $_SESSION['csrf_token'] ?? '';

    return is_string($token) && $storedToken !== '' && hash_equals($storedToken, $token);
}

function redirectTo(string $location): never {
    header('Location: ' . $location);
    exit;
}

function requireAuthenticatedUser(): int {
    $userId = currentUserId();
    if ($userId === null) {
        redirectTo('login.php');
    }

    return $userId;
}

function requireGuest(): void {
    if (currentUserId() !== null) {
        redirectTo('profile-setup.php');
    }
}
