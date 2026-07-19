<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function adminMigrationFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function adminMigrationAssert(bool $condition, string $message): void {
    if (!$condition) adminMigrationFail($message);
}

$db = getDB();
$migration = (string) file_get_contents(__DIR__ . '/../database/migrations/007_admin_foundation.sql');
adminMigrationAssert(str_contains($migration, 'admin_audit_logs'), 'Migration must define admin_audit_logs.');
adminMigrationAssert(str_contains($migration, 'product_sales'), 'Migration must reconcile product_sales schema drift.');

$tables = $db->query(
    "SELECT TABLE_NAME FROM information_schema.TABLES
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN ('admin_audit_logs', 'product_sales')"
)->fetchAll(PDO::FETCH_COLUMN);
adminMigrationAssert(in_array('admin_audit_logs', $tables, true), 'admin_audit_logs table must exist after migration.');
adminMigrationAssert(in_array('product_sales', $tables, true), 'product_sales table must exist after migration.');

$auditColumns = $db->query('SHOW COLUMNS FROM admin_audit_logs')->fetchAll(PDO::FETCH_COLUMN);
foreach (['actor_user_id', 'action', 'entity_type', 'before_json', 'after_json', 'created_at'] as $column) {
    adminMigrationAssert(in_array($column, $auditColumns, true), "admin_audit_logs is missing {$column}.");
}

$indexExists = $db->prepare(
    "SELECT COUNT(*) FROM information_schema.statistics
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users'
       AND INDEX_NAME = 'idx_users_role_status_created_at'"
);
$indexExists->execute();
adminMigrationAssert((int) $indexExists->fetchColumn() > 0, 'Users role/status index must exist after migration.');

echo "PASS Admin foundation migration contract\n";
