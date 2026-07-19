<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/admin_auth.php';
require_once __DIR__ . '/../lib/admin_order_service.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') adminJsonError(405, 'method_not_allowed');
$db = getDB();
$admin = requireAdminApiUser($db);
if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) adminJsonError(403, 'invalid_csrf');
$result = adminTransitionOrder($db, (string) ($_POST['order'] ?? ''), (string) ($_POST['status'] ?? ''), (string) ($_POST['note'] ?? ''), (int) $admin['id']);
http_response_code(($result['ok'] ?? false) ? 200 : (($result['code'] ?? '') === 'not_found' ? 404 : 422));
header('Content-Type: application/json; charset=utf-8');
echo json_encode($result, JSON_THROW_ON_ERROR);
