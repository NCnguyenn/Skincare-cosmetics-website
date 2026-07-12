<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/auth_service.php';
require_once __DIR__ . '/lib/checkout_service.php';

header('Content-Type: application/json; charset=utf-8');

function checkoutJson(array $body, int $status): never {
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    checkoutJson(['ok' => false, 'code' => 'method_not_allowed', 'error' => 'Only POST requests are accepted.'], 405);
}

$rawBody = file_get_contents('php://input');
try {
    $input = json_decode($rawBody === false ? '' : $rawBody, true, 32, JSON_THROW_ON_ERROR);
} catch (JsonException) {
    checkoutJson(['ok' => false, 'code' => 'invalid_json', 'error' => 'The request body must be valid JSON.'], 400);
}
if (!is_array($input) || array_is_list($input)) {
    checkoutJson(['ok' => false, 'code' => 'invalid_json', 'error' => 'The request body must be a JSON object.'], 400);
}

$userId = currentUserId();
if ($userId === null) {
    checkoutJson(['ok' => false, 'code' => 'authentication_required', 'error' => 'Please sign in to continue.'], 403);
}

try {
    $db = getDB();
    $user = findUserById($db, $userId);
} catch (Throwable) {
    checkoutJson(['ok' => false, 'code' => 'server_error', 'error' => 'Checkout is temporarily unavailable.'], 500);
}
if ($user === null || (int) $user['profile_completed'] !== 1) {
    checkoutJson(['ok' => false, 'code' => 'account_unavailable', 'error' => 'Complete your active account profile before checkout.'], 403);
}
if (!verifyCsrfToken(isset($input['csrf_token']) && is_string($input['csrf_token']) ? $input['csrf_token'] : null)) {
    checkoutJson(['ok' => false, 'code' => 'invalid_csrf', 'error' => 'Your session could not be verified. Please refresh and try again.'], 403);
}
if (($input['action'] ?? '') !== 'quote') {
    checkoutJson(['ok' => false, 'code' => 'invalid_action', 'error' => 'The requested checkout action is not valid.'], 422);
}

$result = quoteCheckout(
    $db,
    is_array($input['items'] ?? null) ? $input['items'] : [],
    is_string($input['shipping_code'] ?? null) ? $input['shipping_code'] : '',
    is_string($input['promotion_code'] ?? null) ? $input['promotion_code'] : null
);
if (!$result['ok']) {
    $status = ($result['code'] ?? '') === 'quote_failed' ? 500 : 422;
    checkoutJson($result, $status);
}
checkoutJson($result, 200);
