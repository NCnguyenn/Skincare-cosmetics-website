<?php

$root = dirname(__DIR__);
$jsonPath = $root . '/products.json';
$seedPath = $root . '/database/seeds/001_catalog.sql';
$migrationPath = $root . '/database/migrations/010_lumenora_brand.sql';

function assertBrandContract(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$products = json_decode((string) file_get_contents($jsonPath), true);
assertBrandContract(is_array($products) && count($products) >= 12, 'Catalog JSON must contain the real product set.');

foreach ($products as $product) {
    assertBrandContract(($product['brand'] ?? '') === 'Lumenora', 'Every catalog product must use the Lumenora brand.');
}

$seed = (string) file_get_contents($seedPath);
assertBrandContract(str_contains($seed, "('Lumenora', 'lumenora', 1)"), 'Catalog seed must create the Lumenora brand.');
assertBrandContract(str_contains($seed, "WHERE slug = 'lumenora'"), 'Catalog seed products must resolve the Lumenora brand.');

assertBrandContract(is_file($migrationPath), 'Existing databases need an idempotent Lumenora brand migration.');
$migration = (string) file_get_contents($migrationPath);
assertBrandContract(str_contains($migration, "name = 'Lumenora'"), 'Migration must rename the brand to Lumenora.');
assertBrandContract(str_contains($migration, "slug = 'lumenora'"), 'Migration must update the brand slug.');

echo "PASS Lumenora catalog brand contract\n";
