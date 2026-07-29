<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';

$testSessionPath = dirname(__DIR__) . '/sessions/php-tests';
ini_set('session.save_path', $testSessionPath);
if (!is_dir($testSessionPath)) {
    mkdir($testSessionPath, 0777, true);
}

function homeAssert(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$_SERVER['REQUEST_METHOD'] = 'GET';
$_GET = [];
ob_start();
include __DIR__ . '/../index.php';
$html = (string) ob_get_clean();

preg_match_all(
    '/<button\s+[^>]*data-action="add-cart"[^>]*data-id="([^"]+)"[^>]*data-name="([^"]+)"[^>]*data-price="([^"]+)"/s',
    $html,
    $matches,
    PREG_SET_ORDER
);

homeAssert($matches !== [], 'Home has no add-to-cart product controls.');
homeAssert(str_contains($html, 'product-tag'), 'Home product cards must render canonical product tags.');
homeAssert(!str_contains((string) file_get_contents(__DIR__ . '/../index.php'), 'suppressProductBadge'), 'Home must not suppress product tags.');
foreach ($matches as $match) {
    $id = html_entity_decode($match[1], ENT_QUOTES, 'UTF-8');
    $product = getProductById($id);
    homeAssert($product !== null, "Home CTA references unavailable product: {$id}");
    homeAssert(
        html_entity_decode($match[2], ENT_QUOTES, 'UTF-8') === $product['name'],
        "Home CTA name is not canonical for {$id}"
    );
    homeAssert(
        abs((float) $match[3] - (float) $product['price']) < 0.001,
        "Home CTA price is not canonical for {$id}"
    );
}

homeAssert(
    getProductById('COSRX-Advanced-Snail-96-Mucin-Power-Essence') === null,
    'Unavailable Product Detail ID still resolves to a User product.'
);
homeAssert(
    catalogImagePath('images/not-present/product.png') === null,
    'Missing Product Detail image path is considered valid.'
);

echo "PASS Home canonical product contract\n";
