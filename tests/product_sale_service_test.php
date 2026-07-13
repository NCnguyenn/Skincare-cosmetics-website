<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

const PRODUCT_SALE_TEST_ID = 'COSRX-Advanced-Snail-96-Mucin-Power-Essence';

function saleFail(string $message): never
{
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function saleSame(mixed $expected, mixed $actual, string $message): void
{
    if ($expected !== $actual) {
        saleFail($message . ' Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
    }
}

function saleTrue(bool $value, string $message): void
{
    if (!$value) {
        saleFail($message);
    }
}

function freshSaleProduct(): array
{
    $code = 'require ' . var_export(realpath(__DIR__ . '/../db.php'), true) . '; '
        . 'echo base64_encode(serialize(getProductById(' . var_export(PRODUCT_SALE_TEST_ID, true) . ')));';
    $command = escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code);
    $process = proc_open($command, [
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ], $pipes);

    if (!is_resource($process)) {
        saleFail('Fresh product process could not start.');
    }

    $output = stream_get_contents($pipes[1]);
    $error = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exitCode = proc_close($process);

    if ($exitCode !== 0) {
        saleFail('Fresh product process failed: ' . trim($error));
    }

    $product = unserialize(base64_decode($output, true), ['allowed_classes' => false]);
    if (!is_array($product)) {
        saleFail('Fresh product process did not return a product.');
    }

    return $product;
}

function upsertSale(PDO $db, int $productId, string $salePrice, string $startsAt, string $endsAt, bool $active): void
{
    $statement = $db->prepare(
        'INSERT INTO product_sales (product_id, sale_price, starts_at, ends_at, is_active)
         VALUES (?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE sale_price = VALUES(sale_price), starts_at = VALUES(starts_at),
             ends_at = VALUES(ends_at), is_active = VALUES(is_active)'
    );
    $statement->execute([$productId, $salePrice, $startsAt, $endsAt, $active ? 1 : 0]);
}

function restoreSale(PDO $db, int $productId, array|false $originalSale): void
{
    if ($originalSale === false) {
        $db->prepare('DELETE FROM product_sales WHERE product_id = ?')->execute([$productId]);
        return;
    }

    $statement = $db->prepare(
        'INSERT INTO product_sales (product_id, sale_price, starts_at, ends_at, is_active, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE sale_price = VALUES(sale_price), starts_at = VALUES(starts_at),
             ends_at = VALUES(ends_at), is_active = VALUES(is_active), created_at = VALUES(created_at),
             updated_at = VALUES(updated_at)'
    );
    $statement->execute([
        $productId,
        $originalSale['sale_price'],
        $originalSale['starts_at'],
        $originalSale['ends_at'],
        $originalSale['is_active'],
        $originalSale['created_at'],
        $originalSale['updated_at'],
    ]);
}

$db = getDB();
$productStatement = $db->prepare('SELECT id, price FROM products WHERE legacy_id = ?');
$productStatement->execute([PRODUCT_SALE_TEST_ID]);
$dbProduct = $productStatement->fetch();
saleTrue(is_array($dbProduct), 'COSRX sale test product must be seeded.');
saleSame('26.00', number_format((float) $dbProduct['price'], 2, '.', ''), 'COSRX regular price must remain 26.00.');

$productId = (int) $dbProduct['id'];
$originalSaleStatement = $db->prepare(
    'SELECT sale_price, starts_at, ends_at, is_active, created_at, updated_at FROM product_sales WHERE product_id = ?'
);
$originalSaleStatement->execute([$productId]);
$originalSale = $originalSaleStatement->fetch();

try {
    upsertSale($db, $productId, '20.00', date('Y-m-d H:i:s', strtotime('-1 day')), date('Y-m-d H:i:s', strtotime('+1 day')), true);
    $product = freshSaleProduct();
    saleSame(20.00, $product['price'], 'Active sale becomes effective price.');
    saleSame(26.00, $product['originalPrice'], 'Regular price remains available.');
    saleSame(20.00, $product['salePrice'], 'Active sale price is exposed.');
    saleTrue($product['onSale'], 'Active sale is marked on sale.');

    upsertSale($db, $productId, '20.00', date('Y-m-d H:i:s', strtotime('-2 days')), date('Y-m-d H:i:s', strtotime('-1 day')), true);
    $product = freshSaleProduct();
    saleSame(26.00, $product['price'], 'Expired sale does not change effective price.');
    saleSame(26.00, $product['originalPrice'], 'Expired sale preserves regular price.');
    saleSame(null, $product['salePrice'], 'Expired sale is not exposed.');
    saleSame(false, $product['onSale'], 'Expired sale is not marked on sale.');

    upsertSale($db, $productId, '20.00', date('Y-m-d H:i:s', strtotime('+1 day')), date('Y-m-d H:i:s', strtotime('+2 days')), true);
    $product = freshSaleProduct();
    saleSame(26.00, $product['price'], 'Future sale does not change effective price.');
    saleSame(26.00, $product['originalPrice'], 'Future sale preserves regular price.');
    saleSame(null, $product['salePrice'], 'Future sale is not exposed.');
    saleSame(false, $product['onSale'], 'Future sale is not marked on sale.');

    upsertSale($db, $productId, '26.00', date('Y-m-d H:i:s', strtotime('-1 day')), date('Y-m-d H:i:s', strtotime('+1 day')), true);
    $product = freshSaleProduct();
    saleSame(26.00, $product['price'], 'Non-discount sale does not change effective price.');
    saleSame(26.00, $product['originalPrice'], 'Non-discount sale preserves regular price.');
    saleSame(null, $product['salePrice'], 'Non-discount sale is not exposed.');
    saleSame(false, $product['onSale'], 'Non-discount sale is not marked on sale.');

    upsertSale($db, $productId, '20.00', date('Y-m-d H:i:s', strtotime('-1 day')), date('Y-m-d H:i:s', strtotime('+1 day')), false);
    $product = freshSaleProduct();
    saleSame(26.00, $product['price'], 'Inactive sale does not change effective price.');
    saleSame(26.00, $product['originalPrice'], 'Inactive sale preserves regular price.');
    saleSame(null, $product['salePrice'], 'Inactive sale is not exposed.');
    saleSame(false, $product['onSale'], 'Inactive sale is not marked on sale.');

    echo "PASS: product sale data projection\n";
} finally {
    restoreSale($db, $productId, $originalSale);
}
