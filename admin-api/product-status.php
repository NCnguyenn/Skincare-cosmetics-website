<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/admin_auth.php';
require_once __DIR__ . '/../lib/admin_catalog_service.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') adminJsonError(405, 'method_not_allowed');
$admin = requireAdminApiUser(getDB());
if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) adminJsonError(403, 'invalid_csrf');
$result = adminSetProductStatus(getDB(), (string) ($_POST['id'] ?? ''), (string) ($_POST['status'] ?? ''), (int) $admin['id']);
http_response_code(($result['ok'] ?? false) ? 200 : (($result['code'] ?? '') === 'not_found' ? 404 : 422));
header('Content-Type: application/json; charset=utf-8');
echo json_encode($result, JSON_THROW_ON_ERROR);
