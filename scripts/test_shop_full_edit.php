<?php

$root = dirname(__DIR__);
$files = [
    'shop' => $root . '/shop.php',
    'header' => $root . '/header.php',
    'card' => $root . '/partials/product-card.php',
    'css' => $root . '/css/editorial-commerce.css',
    'js' => $root . '/js/main.js',
];

foreach ($files as $label => $path) {
    if (!is_file($path)) {
        fwrite(STDERR, "FAIL missing $label: $path\n");
        exit(1);
    }
}

function mustContain(string $content, string $needle, string $label): void {
    if (strpos($content, $needle) === false) {
        fwrite(STDERR, "FAIL $label missing: $needle\n");
        exit(1);
    }
}

function mustNotContain(string $content, string $needle, string $label): void {
    if (strpos($content, $needle) !== false) {
        fwrite(STDERR, "FAIL $label should not contain: $needle\n");
        exit(1);
    }
}

$header = file_get_contents($files['header']);
$card = file_get_contents($files['card']);
$css = file_get_contents($files['css']);
$shop = file_get_contents($files['shop']);
$js = file_get_contents($files['js']);

mustContain($header, 'css/editorial-commerce.css', 'header.php');
mustContain($header, 'editorial-commerce-page', 'header.php');
foreach (['ec-product-card', "\$product['brand']", 'data-action="add-cart"', 'data-action="toggle-wish"'] as $needle) {
    mustContain($card, $needle, 'product-card.php');
}
mustNotContain($card, 'qam-quick-view-trigger', 'product-card.php');
foreach (['.editorial-commerce-page', '.ec-product-card__media', '.ec-product-card__quick-add'] as $needle) {
    mustContain($css, $needle, 'editorial-commerce.css');
}

foreach (['ec-shop', 'THE COMPLETE SELECTION', 'ec-shop-toolbar', 'ec-shop-grid', 'brands[]', 'brand-filter', '$selected_brands', 'No products match these filters.'] as $needle) {
    mustContain($shop, $needle, 'shop.php');
}
foreach (['qam-shop-hero', 'qam-shop-chapter', 'groupProductsByChapter', 'shop-all-cover.webp', 'The Full Edit'] as $needle) {
    mustNotContain($shop, $needle, 'shop.php');
}
foreach (['.ec-shop-intro', '.ec-shop-toolbar', '.ec-shop-grid', 'grid-template-columns: repeat(4', 'grid-template-columns: repeat(3', 'grid-template-columns: repeat(2'] as $needle) {
    mustContain($css, $needle, 'editorial-commerce.css');
}
foreach (['openBrandFilterFromHash', "window.location.hash !== '#brand-filter'", 'focusTarget'] as $needle) {
    mustContain($js, $needle, 'main.js');
}

echo "PASS editorial commerce Shop All contract\n";
