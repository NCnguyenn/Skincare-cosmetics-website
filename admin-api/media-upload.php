<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/admin_auth.php';
require_once __DIR__ . '/../lib/admin_catalog_service.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') adminJsonError(405, 'method_not_allowed');
$admin = requireAdminApiUser(getDB());
if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) adminJsonError(403, 'invalid_csrf');
$productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
if ($productId === false || $productId < 1) adminJsonError(422, 'invalid_product');
$result = adminUploadProductImage(getDB(), (int) $productId, $_FILES['image'] ?? [], (string) ($_POST['alt_text'] ?? ''), (int) $admin['id']);
http_response_code(($result['ok'] ?? false) ? 201 : (($result['code'] ?? '') === 'not_found' ? 404 : 422));
header('Content-Type: application/json; charset=utf-8');
echo json_encode($result, JSON_THROW_ON_ERROR);
