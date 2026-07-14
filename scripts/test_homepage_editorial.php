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
$index = file_get_contents($files['index']);
$js = file_get_contents($files['js']);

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

$homeSections = [
    'class="ec-home-hero"',
    'class="ec-standard"',
    'class="ec-new',
    'class="ec-feature"',
    'class="ec-best',
    'class="ec-categories',
    'class="ec-newsletter"',
];
$lastPosition = -1;
foreach ($homeSections as $marker) {
    $position = strpos($index, $marker);
    if ($position === false || $position <= $lastPosition) {
        fwrite(STDERR, "FAIL: Home section is missing or out of order: $marker\n");
        exit(1);
    }
    $lastPosition = $position;
}

foreach (['Beauty worth knowing.', 'THE LUMENORA SELECTION', 'SHOP THE SELECTION', 'EXPLORE BRANDS', 'AUTHENTIC PRODUCTS', 'New &amp; Noted', 'The Feature', 'Best Sellers', 'Shop by Category'] as $needle) {
    assertContains($index, $needle, "Home should include approved content: $needle");
}

foreach (['qam-folio', 'qam-pull-quote', 'qam-best-conveyor', 'quickViewModal', 'The Quiet Ritual Issue', 'Customer Reviews', 'quiet-cover.webp'] as $needle) {
    assertNotContains($index, $needle, "Home should remove legacy motif: $needle");
}

foreach (['initEditorialConveyor();', 'initHomeQuickView();', 'initHomeConveyorToggle();', 'initHomeHeroParallax();'] as $needle) {
    assertNotContains($js, $needle, "JavaScript should stop initializing removed Home behavior: $needle");
}

foreach (['.ec-home-hero', 'grid-template-columns: 41% 59%', '.ec-standard', '.ec-feature', '.ec-category-grid', '.ec-product-grid'] as $needle) {
    assertContains($css, $needle, "Editorial stylesheet should include Home rule: $needle");
}

echo "PASS editorial commerce Home contract\n";
