<?php
declare(strict_types=1);

function productTagRenderFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function productTagRenderAssert(bool $condition, string $message): void {
    if (!$condition) productTagRenderFail($message);
}

$partial = __DIR__ . '/../partials/product-tag.php';
productTagRenderAssert(is_file($partial), 'Shared product tag partial must exist.');

$render = static function ($tag) use ($partial): string {
    $product = ['tag' => $tag];
    ob_start();
    include $partial;
    return (string) ob_get_clean();
};

$sale = $render(['code' => 'SALE', 'label' => 'SALE']);
productTagRenderAssert(str_contains($sale, 'product-tag product-tag--sale'), 'SALE must use the shared class and safe modifier.');
productTagRenderAssert(str_contains($sale, '>SALE<'), 'SALE label must render visibly.');

productTagRenderAssert($render(null) === '', 'Null tags must emit no markup.');
productTagRenderAssert($render(['code' => 'BAD CODE', 'label' => 'BAD']) === '', 'Malformed tag codes must emit no markup.');

$escaped = $render(['code' => 'NEW', 'label' => '<b>NEW</b>']);
productTagRenderAssert(!str_contains($escaped, '<b>'), 'Tag labels must be escaped.');
productTagRenderAssert(str_contains($escaped, '&lt;b&gt;NEW&lt;/b&gt;'), 'Escaped tag text must remain visible.');

$product = ['id' => 'current', 'tag' => null];
$productTagSource = ['id' => 'related', 'tag' => ['code' => 'SALE', 'label' => 'SALE']];
ob_start();
include $partial;
$explicitSource = (string) ob_get_clean();
productTagRenderAssert(str_contains($explicitSource, 'product-tag--sale'), 'Renderer must accept an explicit source for nested cards.');
productTagRenderAssert($product['id'] === 'current', 'Nested tag rendering must not overwrite the page product.');

foreach (['partials/product-card.php', 'product.php', 'article.php'] as $relativePath) {
    $source = (string) file_get_contents(__DIR__ . '/../' . $relativePath);
    productTagRenderAssert(str_contains($source, 'product-tag.php'), "{$relativePath} must use the shared tag partial.");
}

echo "PASS shared PHP product tag rendering contract\n";
