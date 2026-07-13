<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function shopFail(string $message): never
{
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function shopAssert(bool $condition, string $message): void
{
    if (!$condition) {
        shopFail($message);
    }
}

function shopFetch(string $url): string
{
    $body = file_get_contents($url);
    if ($body === false) {
        shopFail("Could not fetch {$url}.");
    }
    return $body;
}

function shopCardIds(string $html): array
{
    preg_match_all('/<a href="product\\.php\\?id=([^"&]+)" class="product-media-link">/', $html, $matches);
    $ids = array_values(array_unique(array_map('urldecode', $matches[1] ?? [])));
    sort($ids);
    return $ids;
}

function shopExpectedIds(PDO $db, string $collection, ?string $category = null): array
{
    $where = ["p.status = 'active'"];
    if ($collection === 'best') {
        $where[] = 'p.is_best_seller = 1';
    }
    if ($collection === 'new') {
        $where[] = 'p.is_new_arrival = 1';
    }
    if ($collection === 'sale') {
        $where[] = 'ps.product_id IS NOT NULL';
    }
    if ($category !== null) {
        $where[] = 'LOWER(pc.name) = ?';
    }

    $sql = "SELECT p.legacy_id FROM products p
            JOIN product_categories pc ON pc.id = p.category_id
            LEFT JOIN product_sales ps ON ps.product_id = p.id
                AND ps.is_active = 1
                AND ps.sale_price < p.price
                AND (ps.starts_at IS NULL OR ps.starts_at <= NOW())
                AND (ps.ends_at IS NULL OR ps.ends_at >= NOW())
            WHERE " . implode(' AND ', $where) . ' ORDER BY p.id ASC';
    $statement = $db->prepare($sql);
    $statement->execute($category === null ? [] : [strtolower($category)]);
    $ids = array_map('strval', $statement->fetchAll(PDO::FETCH_COLUMN));
    sort($ids);
    return $ids;
}

function shopWaitForServer(int $port): void
{
    for ($attempt = 0; $attempt < 40; $attempt++) {
        $socket = @fsockopen('127.0.0.1', $port, $errorCode, $errorMessage, 0.1);
        if (is_resource($socket)) {
            fclose($socket);
            return;
        }
        usleep(100000);
    }
    shopFail('PHP Shop test server did not become ready.');
}

$root = realpath(__DIR__ . '/..');
if ($root === false) {
    shopFail('Could not resolve project root.');
}

$db = getDB();
$port = random_int(21000, 29000);
$sessionPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'lumenora-shop-test-' . bin2hex(random_bytes(6));
$sessionCreated = mkdir($sessionPath, 0700, true);
$process = null;

try {
    shopAssert($sessionCreated, 'Could not create isolated Shop test session directory.');
    $process = proc_open([PHP_BINARY, '-d', 'session.save_path=' . $sessionPath, '-S', "127.0.0.1:{$port}", '-t', $root], [
        0 => ['pipe', 'r'],
        1 => ['file', 'NUL', 'a'],
        2 => ['file', 'NUL', 'a'],
    ], $pipes, $root);
    shopAssert(is_resource($process), 'Could not start PHP Shop test server.');
    fclose($pipes[0]);
    shopWaitForServer($port);

    $baseUrl = "http://127.0.0.1:{$port}/shop.php";
    foreach (['all', 'best', 'sale', 'new'] as $collection) {
        $html = shopFetch($baseUrl . '?collection=' . $collection);
        shopAssert(
            shopCardIds($html) === shopExpectedIds($db, $collection),
            "{$collection} collection must render exactly its data-backed product set."
        );
    }

    $defaultHtml = shopFetch($baseUrl);
    $invalidHtml = shopFetch($baseUrl . '?collection=not-a-collection');
    shopAssert(shopCardIds($defaultHtml) === shopExpectedIds($db, 'all'), 'Default collection must be All.');
    shopAssert(shopCardIds($invalidHtml) === shopCardIds($defaultHtml), 'Invalid collection must normalize to All.');
    shopAssert(str_contains($defaultHtml, 'data-breadcrumb-bar'), 'Shop must retain its site breadcrumb navigation.');
    shopAssert(str_contains($defaultHtml, 'Home') && str_contains($defaultHtml, 'Shop All'), 'Shop breadcrumb must include Home and Shop All.');

    $bestSuncareHtml = shopFetch($baseUrl . '?collection=best&categories[]=suncare');
    shopAssert(
        shopCardIds($bestSuncareHtml) === shopExpectedIds($db, 'best', 'Suncare'),
        'Best Sellers and Suncare must combine by intersection.'
    );

    shopAssert(str_contains($defaultHtml, 'All Categories'), 'Category row must include All Categories.');
    shopAssert(str_contains($defaultHtml, 'Best Sellers'), 'Collection row must include Best Sellers.');
    shopAssert(str_contains($defaultHtml, 'On Sale'), 'Collection row must include On Sale.');
    shopAssert(str_contains($defaultHtml, 'New Arrivals'), 'Collection row must include New Arrivals.');
    shopAssert((bool) preg_match('/<option value="featured" selected>Featured<\\/option>/', shopFetch($baseUrl . '?sort=best')), 'Legacy sort=best must normalize to Featured.');
    shopAssert(str_contains($defaultHtml, '<option value="featured"'), 'Sort control must provide Featured.');
    shopAssert(!str_contains($defaultHtml, '<option value="best"'), 'Best Sellers must not remain a sort option.');
    shopAssert(!str_contains($defaultHtml, '<option value="new"'), 'New Arrivals must not remain a sort option.');

    $saleProducts = shopExpectedIds($db, 'sale');
    shopAssert($saleProducts !== [], 'Sale fixture must contain at least one active sale product.');
    $saleProductHtml = shopFetch("http://127.0.0.1:{$port}/product.php?id=" . rawurlencode($saleProducts[0]));
    shopAssert(str_contains($saleProductHtml, 'On Sale'), 'Sale product detail must have an On Sale badge.');
    shopAssert(str_contains($saleProductHtml, 'Regular price'), 'Sale product detail must expose a screen-reader regular-price label.');
} finally {
    if (is_resource($process)) {
        proc_terminate($process);
        proc_close($process);
    }
    foreach (glob($sessionPath . DIRECTORY_SEPARATOR . 'sess_*') ?: [] as $sessionFile) {
        @unlink($sessionFile);
    }
    @rmdir($sessionPath);
}

echo "PASS: Shop collections filter data-backed product sets and sale presentation\n";
