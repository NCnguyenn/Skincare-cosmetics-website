<?php

$root = dirname(__DIR__);
$files = [
    'index' => $root . '/index.php',
    'header' => $root . '/header.php',
    'card' => $root . '/partials/product-card.php',
    'css' => $root . '/css/home-editorial.css',
];

foreach ($files as $label => $path) {
    if (!is_file($path)) {
        fwrite(STDERR, "FAIL: Missing required Home file for {$label}: {$path}\n");
        exit(1);
    }
}

function assertHomeEditorialContains(string $haystack, string $needle, string $message): void {
    if (strpos($haystack, $needle) === false) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

function assertHomeEditorialOrder(string $haystack, array $markers): void {
    $lastPosition = -1;
    foreach ($markers as $marker) {
        $position = strpos($haystack, $marker);
        if ($position === false || $position <= $lastPosition) {
            fwrite(STDERR, "FAIL: Home section is missing or out of order: {$marker}\n");
            exit(1);
        }
        $lastPosition = $position;
    }
}

$index = file_get_contents($files['index']);
$header = file_get_contents($files['header']);
$card = file_get_contents($files['card']);
$css = file_get_contents($files['css']);

assertHomeEditorialContains($header, 'site-header--editorial-home', 'Home needs a dedicated editorial header variant.');
assertHomeEditorialContains($index, 'SKIN, EDITED WITH LIGHT.', 'Hero must use the approved mockup headline.');
assertHomeEditorialContains($index, 'SHOP THE EDIT', 'Hero must expose the primary shopping CTA.');
assertHomeEditorialContains($index, 'TAKE THE QUIZ', 'Hero must expose the discovery CTA.');
assertHomeEditorialContains($index, 'fetchpriority="high"', 'Hero image must be prioritized.');
assertHomeEditorialContains($index, 'hero_editorial_model_4k.webp', 'Hero must expose the high-resolution desktop source.');
assertHomeEditorialContains($index, 'hero_editorial_model_mobile.webp', 'Hero must expose a mobile-optimized source.');

assertHomeEditorialOrder($index, [
    'class="ec-home-hero"',
    'class="ec-home-brand-rail"',
    'class="ec-home-concern-grid"',
    'class="ec-best',
    'class="ec-home-cover-story',
    'class="ec-home-ritual ',
    'class="ec-home-ritual-guide',
    'class="ec-home-reviews',
    'class="ec-home-newsletter"',
]);

foreach (['data-action="add-cart"', 'data-action="toggle-wish"'] as $hook) {
    assertHomeEditorialContains($card, $hook, "Shared product card must retain {$hook}.");
}

foreach ([
    '.site-header--editorial-home',
    '.ec-home-concern-grid',
    '.ec-home-cover-story',
    '.ec-home-ritual',
    '.ec-home-reviews',
    '.ec-home .ec-product-card__quick-add',
    'grid-template-columns: repeat(4',
    '@media (max-width: 767.98px)',
] as $needle) {
    assertHomeEditorialContains($css, $needle, "Home stylesheet must contain {$needle}.");
}

echo "PASS Home editorial commerce contract\n";
