<?php

$root = dirname(__DIR__);
$files = [
    'index' => $root . '/index.php',
    'header' => $root . '/header.php',
    'card' => $root . '/partials/product-card.php',
    'css' => $root . '/css/editorial-commerce.css',
    'js' => $root . '/js/main.js',
];

foreach ($files as $label => $path) {
    if (!is_file($path)) {
        fwrite(STDERR, "FAIL: Missing required file for $label: $path\n");
        exit(1);
    }
}

function assertContains(string $haystack, string $needle, string $message): void {
    if (strpos($haystack, $needle) === false) {
        fwrite(STDERR, "FAIL: $message\n");
        exit(1);
    }
}

function assertNotContains(string $haystack, string $needle, string $message): void {
    if (strpos($haystack, $needle) !== false) {
        fwrite(STDERR, "FAIL: $message\n");
        exit(1);
    }
}

$header = file_get_contents($files['header']);
$card = file_get_contents($files['card']);
$css = file_get_contents($files['css']);

assertContains($header, "in_array(\$current_page, ['index.php', 'shop.php'], true)", 'Header should scope editorial commerce pages.');
assertContains($header, 'css/editorial-commerce.css', 'Header should load the editorial commerce stylesheet.');
assertContains($header, 'editorial-commerce-page', 'Header should add the editorial page class.');
assertContains($card, 'ec-product-card', 'Product card should use the shared editorial card root.');
assertContains($card, "\$product['brand']", 'Product card should read catalog brand data.');
assertContains($card, 'data-action="add-cart"', 'Product card should retain add-to-cart behavior.');
assertContains($card, 'data-action="toggle-wish"', 'Product card should retain wishlist behavior.');
assertNotContains($card, 'qam-quick-view-trigger', 'Shared product card should not render Quick View.');
foreach (['--ec-paper', '--ec-ink', '--ec-oxblood', '.ec-product-card', '@media (prefers-reduced-motion: reduce)'] as $needle) {
    assertContains($css, $needle, "Editorial stylesheet should contain $needle");
}

echo "PASS editorial commerce foundation contract\n";
