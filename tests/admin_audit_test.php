<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function adminAuditFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function adminAuditAssert(bool $condition, string $message): void {
    if (!$condition) adminAuditFail($message);
}

$servicePath = __DIR__ . '/../lib/admin_audit_service.php';
if (!is_file($servicePath)) adminAuditFail('lib/admin_audit_service.php must exist.');
require_once $servicePath;

$db = getDB();
$token = bin2hex(random_bytes(8));
$insertUser = $db->prepare(
    "INSERT INTO users (email, password_hash, full_name, role, profile_completed, status)
     VALUES (?, ?, 'Audit Admin', 'admin', 1, 'active')"
);

$db->beginTransaction();
try {
    $insertUser->execute(["audit-{$token}@example.test", password_hash('ValidPassword123', PASSWORD_DEFAULT)]);
    $actorId = (int) $db->lastInsertId();

    recordAdminAudit(
        $db,
        $actorId,
        'product.updated',
        'product',
        'sku-audit',
        ['name' => 'Old', 'password_hash' => 'must-not-log'],
        ['name' => 'New', 'token' => 'must-not-log']
    );

    $row = $db->query('SELECT * FROM admin_audit_logs ORDER BY id DESC LIMIT 1')->fetch();
    adminAuditAssert((int) $row['actor_user_id'] === $actorId, 'Audit must record the Admin actor.');
    adminAuditAssert($row['action'] === 'product.updated', 'Audit must record the action.');
    adminAuditAssert($row['entity_type'] === 'product' && $row['entity_id'] === 'sku-audit', 'Audit must record entity identity.');
    adminAuditAssert(str_contains((string) $row['before_json'], 'Old'), 'Audit must store before JSON.');
    adminAuditAssert(str_contains((string) $row['after_json'], 'New'), 'Audit must store after JSON.');
    adminAuditAssert(!str_contains((string) $row['before_json'], 'must-not-log'), 'Audit must omit sensitive before fields.');
    adminAuditAssert(!str_contains((string) $row['after_json'], 'must-not-log'), 'Audit must omit sensitive after fields.');

    echo "PASS Admin audit logging contract\n";
} finally {
    $db->rollBack();
}
