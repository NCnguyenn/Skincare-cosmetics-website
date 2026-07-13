<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

const LIP_CARE_PRODUCT_IDS = [
    'Laneige-Lip-Sleeping-Mask-Berry',
    'Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige',
    'Coola-Liplux-Classic-Lip-Balm-SPF-30',
];

const LIP_CARE_EXPECTED_PRODUCTS = [
    'Laneige-Lip-Sleeping-Mask-Berry' => [
        'sku' => 'DEMO-LIP-001',
        'type' => 'Lip Masks',
        'price' => 24.00,
        'stock' => 38,
        'rating' => 4.8,
        'reviews' => 412,
        'isBestSeller' => true,
        'isNewArrival' => true,
    ],
    'Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige' => [
        'sku' => 'DEMO-LIP-002',
        'type' => 'Lip Balms',
        'price' => 25.00,
        'stock' => 31,
        'rating' => 4.7,
        'reviews' => 286,
        'isBestSeller' => true,
        'isNewArrival' => true,
    ],
    'Coola-Liplux-Classic-Lip-Balm-SPF-30' => [
        'sku' => 'DEMO-LIP-003',
        'type' => 'Lip SPF',
        'price' => 12.00,
        'stock' => 46,
        'rating' => 4.6,
        'reviews' => 198,
        'isBestSeller' => false,
        'isNewArrival' => true,
    ],
];

function lipCareFail(string $message): never
{
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function lipCareAssert(bool $condition, string $message): void
{
    if (!$condition) {
        lipCareFail($message);
    }
}

function freshLipCareProducts(): array
{
    $code = 'require ' . var_export(realpath(__DIR__ . '/../db.php'), true) . '; '
        . 'echo base64_encode(serialize(getProducts()));';
    $command = escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code);
    $process = proc_open($command, [
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ], $pipes);

    if (!is_resource($process)) {
        lipCareFail('Fresh catalog process could not start.');
    }

    $output = stream_get_contents($pipes[1]);
    $error = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exitCode = proc_close($process);
    if ($exitCode !== 0) {
        lipCareFail('Fresh catalog process failed: ' . trim($error));
    }

    $products = unserialize(base64_decode($output, true), ['allowed_classes' => false]);
    if (!is_array($products)) {
        lipCareFail('Fresh catalog process did not return products.');
    }

    return $products;
}

function lipCareWaitForServer(int $port): void
{
    for ($attempt = 0; $attempt < 40; $attempt++) {
        $socket = @fsockopen('127.0.0.1', $port, $errorCode, $errorMessage, 0.1);
        if (is_resource($socket)) {
            fclose($socket);
            return;
        }
        usleep(100000);
    }
    lipCareFail('PHP Lip Care test server did not become ready.');
}

function lipCareFetchShop(string $root, int $port): string
{
    $body = file_get_contents("http://127.0.0.1:{$port}/shop.php");
    if ($body === false) {
        lipCareFail('Could not fetch Shop page.');
    }
    return $body;
}

$db = getDB();
$catalogById = [];
foreach (freshLipCareProducts() as $product) {
    $catalogById[(string) $product['id']] = $product;
}

foreach (LIP_CARE_PRODUCT_IDS as $legacyId) {
    lipCareAssert(isset($catalogById[$legacyId]), "{$legacyId} must be an active catalog product.");
    $product = $catalogById[$legacyId];
    $expected = LIP_CARE_EXPECTED_PRODUCTS[$legacyId];
    lipCareAssert($product['category'] === 'Lip Care', "{$legacyId} must belong to Lip Care.");
    lipCareAssert($product['type'] === $expected['type'], "{$legacyId} must retain its approved product type.");
    lipCareAssert(abs((float) $product['price'] - $expected['price']) < 0.0001, "{$legacyId} must retain its approved price.");
    lipCareAssert((int) $product['stock'] === $expected['stock'], "{$legacyId} must retain its approved stock quantity.");
    lipCareAssert(abs((float) $product['rating'] - $expected['rating']) < 0.0001, "{$legacyId} must retain its approved rating.");
    lipCareAssert((int) $product['reviews'] === $expected['reviews'], "{$legacyId} must retain its approved review count.");
    lipCareAssert((bool) $product['isBestSeller'] === $expected['isBestSeller'], "{$legacyId} must retain its approved Best Seller flag.");
    lipCareAssert((bool) $product['isNewArrival'] === $expected['isNewArrival'], "{$legacyId} must retain its approved New Arrival flag.");
    lipCareAssert(trim((string) $product['description']) !== '', "{$legacyId} needs a short description.");
    lipCareAssert(trim((string) $product['productDetail']) !== '', "{$legacyId} needs specifications.");
    lipCareAssert(trim((string) $product['benefits']) !== '', "{$legacyId} needs benefits.");
    lipCareAssert(trim((string) $product['howToUse']) !== '', "{$legacyId} needs directions.");
    lipCareAssert((int) $product['stock'] > 0, "{$legacyId} needs positive stock.");
    lipCareAssert((float) $product['price'] > 0, "{$legacyId} needs a positive price.");

    $galleryPaths = array_merge([(string) $product['image']], $product['gallery']);
    lipCareAssert(count($galleryPaths) === 3, "{$legacyId} must have exactly three gallery images.");
    lipCareAssert(count(array_unique($galleryPaths)) === 3, "{$legacyId} gallery paths must be unique.");
    foreach ($galleryPaths as $imagePath) {
        lipCareAssert($imagePath !== '' && is_file(__DIR__ . '/../' . $imagePath), "{$legacyId} image must exist locally: {$imagePath}");
    }
}

$statusStatement = $db->prepare(
    'SELECT id, legacy_id, sku, status FROM products WHERE legacy_id IN (?, ?, ?) ORDER BY id'
);
$statusStatement->execute(LIP_CARE_PRODUCT_IDS);
$statusRows = $statusStatement->fetchAll();
lipCareAssert(count($statusRows) === 3, 'All three Lip Care database records must exist.');
foreach ($statusRows as $statusRow) {
    $legacyId = (string) $statusRow['legacy_id'];
    lipCareAssert(isset(LIP_CARE_EXPECTED_PRODUCTS[$legacyId]), "{$legacyId} must be an approved Lip Care record.");
    lipCareAssert($statusRow['sku'] === LIP_CARE_EXPECTED_PRODUCTS[$legacyId]['sku'], "{$legacyId} must retain its approved SKU.");
}

$root = realpath(__DIR__ . '/..');
lipCareAssert($root !== false, 'Could not resolve project root.');
$port = random_int(29001, 32000);
$sessionPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'lumenora-lip-care-' . bin2hex(random_bytes(6));
$sessionCreated = mkdir($sessionPath, 0700, true);
$process = null;

try {
    lipCareAssert($sessionCreated, 'Could not create isolated Lip Care test session directory.');
    $process = proc_open([PHP_BINARY, '-d', 'session.save_path=' . $sessionPath, '-S', "127.0.0.1:{$port}", '-t', $root], [
        0 => ['pipe', 'r'],
        1 => ['file', 'NUL', 'a'],
        2 => ['file', 'NUL', 'a'],
    ], $pipes, $root);
    lipCareAssert(is_resource($process), 'Could not start PHP Lip Care test server.');
    fclose($pipes[0]);
    lipCareWaitForServer($port);

    lipCareAssert(str_contains(lipCareFetchShop($root, $port), '>Lip Care</a>'), 'Shop must render the populated Lip Care tab.');

    $setProductStatus = $db->prepare('UPDATE products SET status = ? WHERE legacy_id = ?');

    $setProductStatus->execute(['inactive', 'Laneige-Lip-Sleeping-Mask-Berry']);
    lipCareAssert(
        !str_contains(lipCareFetchShop($root, $port), '>Lip Care</a>'),
        'Shop must hide Lip Care until all three approved products are active (two active products).'
    );

    $setProductStatus->execute(['inactive', 'Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige']);
    lipCareAssert(
        !str_contains(lipCareFetchShop($root, $port), '>Lip Care</a>'),
        'Shop must hide Lip Care until all three approved products are active (one active product).'
    );

    $setProductStatus->execute(['active', 'Laneige-Lip-Sleeping-Mask-Berry']);
    $setProductStatus->execute(['active', 'Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige']);
    lipCareAssert(
        str_contains(lipCareFetchShop($root, $port), '>Lip Care</a>'),
        'Shop must render Lip Care again when all three approved products are active.'
    );
} finally {
    foreach ($statusRows as $statusRow) {
        $db->prepare('UPDATE products SET status = ? WHERE id = ?')->execute([$statusRow['status'], $statusRow['id']]);
    }
    if (is_resource($process)) {
        proc_terminate($process);
        proc_close($process);
    }
    foreach (glob($sessionPath . DIRECTORY_SEPARATOR . 'sess_*') ?: [] as $sessionFile) {
        @unlink($sessionFile);
    }
    @rmdir($sessionPath);
}

echo "PASS: Lip Care catalog records, galleries, and Shop visibility\n";
