<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';

function failHomeBestSellerTest(string $message): never
{
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function assertHomeBestSellerTest(bool $condition, string $message): void
{
    if (!$condition) {
        failHomeBestSellerTest($message);
    }
}

$bestSellers = getBestSellers(8);
$bestSellerIds = array_column($bestSellers, 'id');

assertHomeBestSellerTest(
    count($bestSellers) === 8,
    'The expanded demo catalog must expose eight best sellers for the home conveyor.'
);
assertHomeBestSellerTest(
    count(array_unique($bestSellerIds)) === 8,
    'The home best-seller selection must contain eight distinct products before it repeats for the infinite loop.'
);

foreach ([
    'COSRX-Advanced-Snail-96-Mucin-Power-Essence',
    'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics',
    'SKIN1004-Madagascar-Centella-Ampoule',
    'Im-From-Mugwort-Mask',
    'Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50',
] as $expectedBestSellerId) {
    assertHomeBestSellerTest(
        in_array($expectedBestSellerId, $bestSellerIds, true),
        "Expanded demo best seller {$expectedBestSellerId} must be available to Home."
    );
}

$indexContents = file_get_contents(__DIR__ . '/../index.php');
assertHomeBestSellerTest(
    $indexContents !== false && str_contains($indexContents, '$bestProducts = getBestSellers(8);'),
    'Home must select eight best sellers before duplicating the sequence for its seamless conveyor animation.'
);

echo "PASS: home best-seller conveyor selects eight unique products before looping\n";
