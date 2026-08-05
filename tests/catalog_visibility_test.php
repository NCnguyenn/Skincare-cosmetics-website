<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';

function catalogAssert(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$hidden = [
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

$visibleIds = array_column(getProducts(), 'id');
foreach ($hidden as $id) {
    catalogAssert(!in_array($id, $visibleIds, true), "Incomplete product remains visible: {$id}");
}

catalogAssert(
    in_array('Snail-Mucin-96%-Repair-Essence', $visibleIds, true),
    'Encoded percent path product was incorrectly hidden.'
);

foreach (getProducts() as $product) {
    $path = rawurldecode((string) (parse_url((string) $product['image'], PHP_URL_PATH) ?? ''));
    catalogAssert(
        is_file(dirname(__DIR__) . '/' . ltrim($path, '/')),
        "Missing image for {$product['id']}"
    );
}

$name = getProductById('Ceramides-Restore-Hand-Cream')['name'] ?? '';
catalogAssert(str_contains($name, "\u{2122}"), 'Product trademark encoding is not corrected.');

$anua = getProductById('Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam');
catalogAssert(
    $anua === null || str_contains((string) ($anua['description'] ?? ''), "\u{2014}"),
    'Product em-dash encoding is not corrected.'
);

echo "PASS catalog visibility and data quality\n";
