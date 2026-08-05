<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';

function catalogSyncFail(string $message): never
{
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function catalogSyncAssert(bool $condition, string $message): void
{
    if (!$condition) {
        catalogSyncFail($message);
    }
}

$hiddenIds = [
    'COSRX-Advanced-Snail-96-Mucin-Power-Essence',
    'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics',
    'Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam',
    'SKIN1004-Madagascar-Centella-Ampoule',
    'Round-Lab-1025-Dokdo-Toner',
    'Purito-Seoul-Oat-in-Calming-Gel-Cream',
    'Im-From-Mugwort-Mask',
    'Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50',
    'Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige',
    'Coola-Liplux-Classic-Lip-Balm-SPF-30',
];

foreach ($hiddenIds as $legacyId) {
    catalogSyncAssert(getProductById($legacyId) === null, "Inactive product is visible: {$legacyId}");
}

$migrationPath = dirname(__DIR__) . '/database/migrations/011_catalog_backend_sync.sql';
catalogSyncAssert(is_file($migrationPath), 'Catalog backend sync migration is missing.');

$db = getDB();
$broken = [];
foreach ($db->query('SELECT image_path FROM product_images')->fetchAll(PDO::FETCH_COLUMN) as $path) {
    if (catalogImagePath((string) $path) === null) {
        $broken[] = (string) $path;
    }
}

catalogSyncAssert($broken === [], 'Broken catalog media paths: ' . implode(', ', $broken));

echo "PASS catalog backend visibility and media synchronization contract\n";
