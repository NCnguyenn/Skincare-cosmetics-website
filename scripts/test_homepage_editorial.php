<?php

$root = dirname(__DIR__);
$files = [
    'index' => $root . '/index.php',
    'header' => $root . '/header.php',
    'card' => $root . '/partials/product-card.php',
    'css' => $root . '/css/editorial-commerce.css',
    'homeCss' => $root . '/css/home-editorial.css',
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
$homeCss = file_get_contents($files['homeCss']);
$index = file_get_contents($files['index']);
$js = file_get_contents($files['js']);

assertContains($header, "in_array(\$current_page, ['index.php', 'shop.php'], true)", 'Header should scope editorial commerce pages.');
assertContains($header, 'css/editorial-commerce.css', 'Header should load the editorial commerce stylesheet.');
assertContains($header, 'editorial-commerce-page', 'Header should add the editorial page class.');
assertContains($header, "editorial-commerce-' . (", 'Header should expose a distinct Home/Shop editorial variant.');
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
    'class="ec-home-brand-rail"',
    'class="ec-home-concern-grid"',
    'class="ec-best',
    'class="ec-home-cover-story',
    'class="ec-home-ritual ',
    'class="ec-home-ritual-guide',
    'class="ec-home-community',
    'class="ec-home-newsletter',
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

foreach (['SKIN, EDITED', 'WITH LIGHT.', 'SHOP THE EDIT', 'TAKE THE QUIZ', 'DISCOVER THE BRANDS', 'SHOP BY CONCERN', 'BEST SELLERS', 'THE RITUAL EDIT', 'YOUR RITUAL, MADE SIMPLE', 'THE EDIT'] as $needle) {
    assertContains($index, $needle, "Home should include approved content: $needle");
}
assertContains($index, 'images/hero_editorial_model_new.jpg', 'Home should use the generated editorial hero asset.');

foreach (['qam-folio', 'qam-pull-quote', 'qam-best-conveyor', 'quickViewModal', 'The Quiet Ritual Issue', 'Customer Reviews', 'quiet-cover.webp'] as $needle) {
    assertNotContains($index, $needle, "Home should remove legacy motif: $needle");
}

foreach (['initEditorialConveyor();', 'initHomeQuickView();', 'initHomeConveyorToggle();', 'initHomeHeroParallax();'] as $needle) {
    assertNotContains($js, $needle, "JavaScript should stop initializing removed Home behavior: $needle");
}

foreach (['.ec-home-hero', '.ec-home-concern-grid', '.ec-home-cover-story', '.ec-home-ritual', '.ec-home-ritual-guide', '.ec-home-community', '.ec-product-grid'] as $needle) {
    assertContains($homeCss, $needle, "Home editorial stylesheet should include Home rule: $needle");
}

echo "PASS editorial commerce Home contract\n";
