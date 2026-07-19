<?php
require_once __DIR__ . '/../lib/home_catalog.php';

function assertHomeContract(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$fixture = [
    [
        'id' => 'best-valid',
        'name' => 'Best Valid',
        'tag' => ['code' => 'BEST_SELLER', 'label' => 'BEST SELLER'],
        'image' => 'images/product-placeholder.svg',
    ],
    [
        'id' => 'ordinary-valid',
        'name' => 'Ordinary Valid',
        'tag' => null,
        'image' => 'images/product-placeholder.svg',
    ],
    [
        'id' => 'best-missing-image',
        'name' => 'Best Missing Image',
        'tag' => ['code' => 'BEST_SELLER', 'label' => 'BEST SELLER'],
        'image' => 'images/does-not-exist.png',
    ],
];

$selected = ecHomeSelectBestSellers($fixture, 6, [], dirname(__DIR__));
assertHomeContract(array_column($selected, 'id') === ['best-valid', 'ordinary-valid'], 'Best Sellers must fill the editorial grid with image-ready products.');

$excluded = ecHomeSelectBestSellers($fixture, 6, ['best-valid'], dirname(__DIR__));
assertHomeContract(array_column($excluded, 'id') === ['ordinary-valid'], 'Best Sellers must honor exclusions while padding with image-ready products.');

$ritualFixture = [
    ['id' => 'body-lotion', 'name' => 'Botanical Body Lotion', 'type' => 'Body Lotion', 'category' => 'Bodycare', 'image' => 'images/product-placeholder.svg'],
    ['id' => 'ritual-serum', 'name' => 'Radiance Serum', 'type' => 'Serum', 'category' => 'Skincare', 'image' => 'images/product-placeholder.svg'],
    ['id' => 'ritual-cream', 'name' => 'Barrier Cream', 'type' => 'Face Cream', 'category' => 'Skincare', 'image' => 'images/product-placeholder.svg'],
];
$ritual = ecHomeRitualProducts($ritualFixture, 4, [], dirname(__DIR__));
assertHomeContract(array_column($ritual, 'id') === ['ritual-serum', 'ritual-cream'], 'Ritual Edit must prioritize skincare treatment products over bodycare items.');

$utf8Copy = str_repeat('Dưỡng ẩm dịu nhẹ cho làn da. ', 20);
$excerpt = ecHomeExcerpt($utf8Copy, 80);
assertHomeContract(mb_check_encoding($excerpt, 'UTF-8'), 'Excerpt must remain valid UTF-8.');
assertHomeContract(mb_strlen($excerpt, 'UTF-8') <= 83, 'Excerpt must respect the character limit plus ellipsis.');

echo "PASS Home catalog selection contract\n";
