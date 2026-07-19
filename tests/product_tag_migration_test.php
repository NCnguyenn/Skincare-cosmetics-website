<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function productTagMigrationFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function productTagMigrationAssert(bool $condition, string $message): void {
    if (!$condition) productTagMigrationFail($message);
}

$migrationPath = __DIR__ . '/../database/migrations/008_product_tags.sql';
productTagMigrationAssert(is_file($migrationPath), 'Migration 008_product_tags.sql must exist.');
$migrationSource = (string) file_get_contents($migrationPath);
productTagMigrationAssert(
    str_contains($migrationSource, 'SET @curate_bundled_tags = IF('),
    'Bundled tag curation must be guarded so migration reruns do not overwrite Admin changes.'
);

$db = getDB();
$tables = $db->query(
    "SELECT TABLE_NAME FROM information_schema.TABLES
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'product_tags'"
)->fetchAll(PDO::FETCH_COLUMN);
productTagMigrationAssert(in_array('product_tags', $tables, true), 'product_tags table must exist.');

$productColumns = $db->query('SHOW COLUMNS FROM products')->fetchAll(PDO::FETCH_COLUMN);
productTagMigrationAssert(in_array('display_tag_code', $productColumns, true), 'products must expose display_tag_code.');
productTagMigrationAssert(!in_array('is_new_arrival', $productColumns, true), 'Legacy is_new_arrival must be removed.');
productTagMigrationAssert(!in_array('is_best_seller', $productColumns, true), 'Legacy is_best_seller must be removed.');

$tags = $db->query('SELECT code, label FROM product_tags ORDER BY sort_order, code')->fetchAll();
productTagMigrationAssert(
    array_column($tags, 'code') === ['NEW', 'SALE', 'BEST_SELLER'],
    'Canonical product tag codes must be seeded in display order.'
);

$foreignKey = $db->query(
    "SELECT REFERENCED_TABLE_NAME
     FROM information_schema.KEY_COLUMN_USAGE
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products'
       AND COLUMN_NAME = 'display_tag_code' AND REFERENCED_TABLE_NAME IS NOT NULL"
)->fetchColumn();
productTagMigrationAssert($foreignKey === 'product_tags', 'display_tag_code must reference product_tags.');

$seedCoverage = $db->query(
    "SELECT COUNT(*) AS total_count,
            SUM(CASE WHEN display_tag_code IS NOT NULL THEN 1 ELSE 0 END) AS tagged_count
     FROM products WHERE sku REGEXP '^GC-[0-9]{3}$'"
)->fetch();
productTagMigrationAssert((int) $seedCoverage['total_count'] > 0, 'Default catalog products must exist.');
productTagMigrationAssert(
    (int) $seedCoverage['tagged_count'] < ((int) $seedCoverage['total_count'] / 2),
    'Most default catalog products must remain untagged.'
);

echo "PASS canonical product tag migration contract\n";
