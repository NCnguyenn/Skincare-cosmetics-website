<?php
declare(strict_types=1);

function productTagCatalogFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function productTagCatalogAssert(bool $condition, string $message): void {
    if (!$condition) productTagCatalogFail($message);
}

try {
    require_once __DIR__ . '/../db.php';
} catch (Throwable $exception) {
    productTagCatalogFail('User catalog must load against the canonical tag schema: ' . $exception->getMessage());
}

$products = getProducts();
productTagCatalogAssert($products !== [], 'Catalog needs at least one visible product fixture.');

foreach ($products as $product) {
    productTagCatalogAssert(array_key_exists('tag', $product), 'Every normalized product must expose a nullable tag.');
    productTagCatalogAssert(!array_key_exists('isNewArrival', $product), 'Legacy isNewArrival must leave the User contract.');
    productTagCatalogAssert(!array_key_exists('isBestSeller', $product), 'Legacy isBestSeller must leave the User contract.');
    if ($product['tag'] !== null) {
        productTagCatalogAssert(
            array_keys($product['tag']) === ['code', 'label'],
            'Assigned tags must expose exactly code and label.'
        );
    }
}

$newProducts = getNewArrivals(100);
foreach ($newProducts as $product) {
    productTagCatalogAssert(($product['tag']['code'] ?? null) === 'NEW', 'New Arrivals must derive from tag.code.');
}

$bestProducts = getBestSellers(100);
$taggedBest = array_values(array_filter(
    $products,
    static fn (array $product): bool => ($product['tag']['code'] ?? null) === 'BEST_SELLER'
));
if ($taggedBest !== []) {
    foreach ($bestProducts as $product) {
        productTagCatalogAssert(($product['tag']['code'] ?? null) === 'BEST_SELLER', 'Best Sellers must derive from tag.code.');
    }
}

echo "PASS canonical User product tag contract\n";
