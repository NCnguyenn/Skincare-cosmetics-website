<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/admin_auth.php';
require_once __DIR__ . '/../lib/admin_dashboard_service.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    adminJsonError(405, 'method_not_allowed');
}

requireAdminApiUser(getDB());
$fromInput = trim((string) ($_GET['from'] ?? date('Y-m-01')));
$toInput = trim((string) ($_GET['to'] ?? date('Y-m-d', strtotime('+1 day'))));
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromInput) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $toInput)) {
    adminJsonError(422, 'invalid_date_range');
}

$from = DateTimeImmutable::createFromFormat('!Y-m-d', $fromInput);
$to = DateTimeImmutable::createFromFormat('!Y-m-d', $toInput);
if (!$from || !$to) adminJsonError(422, 'invalid_date_range');
$summary = adminDashboardSummary(getDB(), $from, $to);
if (!($summary['ok'] ?? false)) adminJsonError(422, (string) ($summary['code'] ?? 'invalid_date_range'));

header('Content-Type: application/json; charset=utf-8');
echo json_encode($summary, JSON_THROW_ON_ERROR);
