<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/checkout_service.php';

header('Content-Type: application/json; charset=utf-8');

function cartQuoteJson(array $body, int $status): never {
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    cartQuoteJson(['ok' => false, 'code' => 'method_not_allowed', 'error' => 'Only POST requests are accepted.'], 405);
}

try {
    $rawBody = file_get_contents('php://input');
    $input = json_decode($rawBody === false ? '' : $rawBody, true, 32, JSON_THROW_ON_ERROR);
    if (!is_array($input) || array_is_list($input)) {
        cartQuoteJson(['ok' => false, 'code' => 'invalid_json', 'error' => 'The request body must be a JSON object.'], 400);
    }

    $result = quoteCheckout(
        getDB(),
        is_array($input['items'] ?? null) ? $input['items'] : [],
        is_string($input['shipping_code'] ?? null) ? $input['shipping_code'] : 'standard',
        is_string($input['promotion_code'] ?? null) ? $input['promotion_code'] : null
    );
    if (!$result['ok']) {
        cartQuoteJson($result, ($result['code'] ?? '') === 'quote_failed' ? 500 : 422);
    }
    cartQuoteJson($result, 200);
} catch (JsonException) {
    cartQuoteJson(['ok' => false, 'code' => 'invalid_json', 'error' => 'The request body must be valid JSON.'], 400);
} catch (Throwable) {
    cartQuoteJson(['ok' => false, 'code' => 'quote_failed', 'error' => 'The cart quote is temporarily unavailable.'], 500);
}
