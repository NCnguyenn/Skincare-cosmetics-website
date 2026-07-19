<?php
declare(strict_types=1);

function adminCatalogHttpFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

$root = dirname(__DIR__);
$files = [
    'products' => $root . '/admin/products.php',
    'editor' => $root . '/admin/product-edit.php',
    'status_api' => $root . '/admin-api/product-status.php',
    'upload_api' => $root . '/admin-api/media-upload.php',
    'brands' => $root . '/admin/brands.php',
    'categories' => $root . '/admin/categories.php',
    'types' => $root . '/admin/types.php',
];

foreach ($files as $label => $path) {
    if (!is_file($path)) adminCatalogHttpFail("Missing Admin catalog {$label} route.");
    $source = (string) file_get_contents($path);
    if (!str_contains($source, 'admin_catalog_service.php')) adminCatalogHttpFail("{$label} route must use the Admin catalog service.");
    if (!str_contains($source, 'requireAdmin')) adminCatalogHttpFail("{$label} route must require Admin access.");
}

$writeSources = implode("\n", array_map(static fn (string $path): string => (string) file_get_contents($path), [
    $files['editor'], $files['status_api'], $files['upload_api'], $files['brands'], $files['categories'], $files['types'],
]));
if (!str_contains($writeSources, 'verifyCsrfToken')) adminCatalogHttpFail('Admin catalog write routes must verify CSRF.');
if (preg_match('/DELETE\s+FROM\s+products/i', $writeSources)) adminCatalogHttpFail('Admin catalog routes must never hard-delete products.');
if (!str_contains((string) file_get_contents($files['editor']), 'display_tag_code')) adminCatalogHttpFail('Admin product editor must expose the canonical display tag field.');
if (!str_contains((string) file_get_contents($files['products']), 'display_tag_label')) adminCatalogHttpFail('Admin product list must render the canonical display tag.');

echo "PASS Admin catalog route and security contract\n";
