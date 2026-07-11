<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function apiFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function apiRequest(int $port, string $body, ?string $sessionId = null): array {
    $headers = "Content-Type: application/json\r\nAccept: application/json\r\n";
    if ($sessionId !== null) {
        $headers .= 'Cookie: PHPSESSID=' . $sessionId . "\r\n";
    }
    $context = stream_context_create(['http' => [
        'method' => 'POST', 'header' => $headers, 'content' => $body,
        'ignore_errors' => true, 'timeout' => 5,
    ]]);
    $responseBody = file_get_contents("http://127.0.0.1:{$port}/checkout-api.php", false, $context);
    $responseHeaders = $http_response_header ?? [];
    preg_match('/\s(\d{3})\s/', $responseHeaders[0] ?? '', $match);
    $contentType = '';
    foreach ($responseHeaders as $header) {
        if (stripos($header, 'Content-Type:') === 0) $contentType = trim(substr($header, 13));
    }
    return [(int) ($match[1] ?? 0), $contentType, $responseBody === false ? '' : $responseBody];
}

function apiAssertResponse(array $response, int $status, string $label): array {
    [$actualStatus, $contentType, $body] = $response;
    if ($actualStatus !== $status) apiFail("{$label}: expected HTTP {$status}, got {$actualStatus}. Body: {$body}");
    if (stripos($contentType, 'application/json') !== 0) apiFail("{$label}: response must be JSON, got {$contentType}.");
    if (preg_match('/warning|exception|stack trace|sqlstate|syntax error|\/www\/|\\\\www\\\\/i', $body)) {
        apiFail("{$label}: response leaked diagnostic detail: {$body}");
    }
    $decoded = json_decode($body, true);
    if (!is_array($decoded)) apiFail("{$label}: body is not a JSON object: {$body}");
    return $decoded;
}

$root = dirname(__DIR__);
$php = 'D:\\laragon\\bin\\php\\php-8.3.30-Win32-vs16-x64\\php.exe';
$sessionPath = $root . '/.tmp/sessions';
if (!is_dir($sessionPath) && !mkdir($sessionPath, 0777, true) && !is_dir($sessionPath)) apiFail('Could not create session sandbox.');
$socket = stream_socket_server('tcp://127.0.0.1:0', $errno, $error);
if ($socket === false) apiFail("Could not reserve local port: {$error}");
$address = stream_socket_get_name($socket, false);
$port = (int) substr(strrchr((string) $address, ':'), 1);
fclose($socket);
$log = $root . '/.tmp/checkout-api-server-' . $port . '.log';
$process = null;
$userIds = [];
$sessionFiles = [];

try {
    $db = getDB();
    $token = bin2hex(random_bytes(8));
    $insert = $db->prepare('INSERT INTO users (email, password_hash, full_name, phone, date_of_birth, gender, profile_completed, status, terms_accepted_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())');
    foreach ([[0, 'active'], [1, 'inactive'], [1, 'active']] as $index => [$complete, $status]) {
        $insert->execute(["checkout-api-{$token}-{$index}@example.test", password_hash('ApiTestPassword!', PASSWORD_DEFAULT), 'API Test', '0900000000', '1990-01-01', 'other', $complete, $status]);
        $userIds[] = (int) $db->lastInsertId();
    }
    $csrf = str_repeat('a', 64);
    foreach ([['incomplete', $userIds[0]], ['inactive', $userIds[1]], ['valid', $userIds[2]]] as [$sid, $uid]) {
        $id = 'apitest' . $token . $sid;
        $file = $sessionPath . '/sess_' . $id;
        file_put_contents($file, 'user_id|i:' . $uid . ';csrf_token|s:64:"' . $csrf . '";');
        $sessionFiles[$sid] = [$id, $file];
    }

    $descriptors = [0 => ['pipe', 'r'], 1 => ['file', $log, 'a'], 2 => ['file', $log, 'a']];
    $process = proc_open([$php, '-d', 'session.save_path=' . $sessionPath, '-S', "127.0.0.1:{$port}", '-t', $root], $descriptors, $pipes, $root);
    if (!is_resource($process)) apiFail('Could not start PHP test server.');
    fclose($pipes[0]);
    $ready = false;
    for ($attempt = 0; $attempt < 50; $attempt++) {
        $probe = @fsockopen('127.0.0.1', $port, $errno, $error, 0.1);
        if ($probe !== false) { fclose($probe); $ready = true; break; }
        usleep(100000);
    }
    if (!$ready) apiFail('PHP test server did not become ready.');

    apiAssertResponse(apiRequest($port, '{'), 400, 'malformed JSON');
    apiAssertResponse(apiRequest($port, '[]'), 400, 'non-object JSON');
    apiAssertResponse(apiRequest($port, json_encode(['action' => 'quote'])), 403, 'unauthenticated');
    apiAssertResponse(apiRequest($port, json_encode(['action' => 'quote']), $sessionFiles['incomplete'][0]), 403, 'incomplete account');
    apiAssertResponse(apiRequest($port, json_encode(['action' => 'quote']), $sessionFiles['inactive'][0]), 403, 'inactive account');
    apiAssertResponse(apiRequest($port, json_encode(['action' => 'quote', 'csrf_token' => 'bad']), $sessionFiles['valid'][0]), 403, 'bad CSRF');
    apiAssertResponse(apiRequest($port, json_encode(['action' => 'quote', 'csrf_token' => $csrf, 'items' => [], 'shipping_code' => 'standard']), $sessionFiles['valid'][0]), 422, 'empty cart');
    $product = $db->query("SELECT legacy_id FROM products WHERE status = 'active' ORDER BY id LIMIT 1")->fetchColumn();
    if (!is_string($product) || $product === '') apiFail('Valid quote fixture product is missing.');
    $valid = apiAssertResponse(apiRequest($port, json_encode(['action' => 'quote', 'csrf_token' => $csrf, 'items' => [['id' => $product, 'quantity' => 1]], 'shipping_code' => 'standard']), $sessionFiles['valid'][0]), 200, 'valid quote');
    if (($valid['ok'] ?? false) !== true || !isset($valid['items'][0]['unit_price'], $valid['totals']['total'])) apiFail('Valid quote was not canonical.');

    echo "PASS: checkout API HTTP contract\n";
} finally {
    if (is_resource($process)) { proc_terminate($process); proc_close($process); }
    if (isset($db) && $userIds !== []) {
        $delete = $db->prepare('DELETE FROM users WHERE id = ?');
        foreach (array_reverse($userIds) as $userId) $delete->execute([$userId]);
    }
    foreach ($sessionFiles as [, $file]) if (is_file($file)) unlink($file);
    if (is_file($log)) unlink($log);
}
