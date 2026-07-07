<?php

$root = dirname(__DIR__);
$files = [
    'index' => $root . '/index.php',
    'css' => $root . '/css/custom.css',
    'js' => $root . '/js/main.js',
    'header' => $root . '/header.php',
    'products' => $root . '/products.json',
];

foreach ($files as $label => $path) {
    if (!is_file($path)) {
        fwrite(STDERR, "FAIL: Missing required file for $label: $path\n");
        exit(1);
    }
}

$index = file_get_contents($files['index']);
$css = file_get_contents($files['css']);
$js = file_get_contents($files['js']);
$header = file_get_contents($files['header']);
$products = json_decode(file_get_contents($files['products']), true);

function assertContains($haystack, $needle, $message) {
    if (strpos($haystack, $needle) === false) {
        fwrite(STDERR, "FAIL: $message\n");
        exit(1);
    }
}

function assertNotContains($haystack, $needle, $message) {
    if (strpos($haystack, $needle) !== false) {
        fwrite(STDERR, "FAIL: $message\n");
        exit(1);
    }
}

function assertFileExistsAt($path, $message) {
    if (!is_file($path)) {
        fwrite(STDERR, "FAIL: $message\n");
        exit(1);
    }
}

$requiredIndexStrings = [
    'qam-home',
    'qam-hero',
    'qam-why',
    'The Quiet Ritual Issue',
    'Skin, edited with light.',
    'Why Choose Lumenora',
    'Objects of Light',
    'Summer Skin Event',
    'qam-unified-card',
    'Best Sellers',
    'The Proven Edit',
    'qam-products',
    'Lumenora Products',
    'Show More',
    'The Ritual Edit',
    'qam-reviews',
    'Customer Reviews',
    'qam-best',
    'qam-best-conveyor',
    'getBestSellers(3)',
    'The Lumenora Letter',
    'quiet-cover.png',
    'summer-sale-banner.png',
    'ritual-edit.png',
    'data-action="add-cart"',
    'data-action="toggle-wish"',
];

foreach ($requiredIndexStrings as $needle) {
    assertContains($index, $needle, "Homepage should include Quiet Art Magazine contract string: $needle");
}

$sectionOrder = [
    'class="qam-hero"',
    'class="qam-why"',
    'class="qam-objects"',
    'class="qam-best"',
    'class="qam-products"',
    'class="qam-ritual"',
    'class="qam-reviews"',
    'class="qam-letter"',
];

$lastPosition = -1;
foreach ($sectionOrder as $needle) {
    $position = strpos($index, $needle);
    if ($position === false) {
        fwrite(STDERR, "FAIL: Missing ordered homepage section marker: $needle\n");
        exit(1);
    }
    if ($position <= $lastPosition) {
        fwrite(STDERR, "FAIL: Homepage section order is wrong at marker: $needle\n");
        exit(1);
    }
    $lastPosition = $position;
}

$requiredCssStrings = [
    '.qam-home',
    '.qam-hero',
    '.qam-why',
    '.qam-cover',
    '.qam-object-grid',
    '.qam-sale-card',
    '.qam-sale-price',
    'object-position: 50% 50%;',
    '.qam-product-frame',
    '.qam-best',
    '.qam-best-conveyor',
    '.qam-conveyor-card',
    '.qam-products',
    '.qam-product-gallery',
    '.qam-ritual-grid',
    '.qam-reviews',
    '.qam-review-grid',
    '.qam-letter',
    '@media (max-width: 767.98px)',
];

foreach ($requiredCssStrings as $needle) {
    assertContains($css, $needle, "CSS should include Quiet Art Magazine styling hook: $needle");
}

$bannedIndexStrings = [
    'Best Sellers in motion',
    'Rotating edit',
    'runway-marquee',
    'data-kinetic-runway',
    'THE FACE SHOP',
    'Papa Recipe',
    'GlowCare',
    "Editor's Selection",
    'Chosen for texture, finish, and restraint.',
];

foreach ($bannedIndexStrings as $needle) {
    assertNotContains($index, $needle, "Homepage source should not include old or third-party visible brand string: $needle");
}

assertContains($header, 'Cormorant+Garamond', 'Header should load the editorial display font.');
assertContains($header, 'Manrope', 'Header should load the refined body font.');
assertContains($js, 'IntersectionObserver', 'Scroll reveal should use IntersectionObserver.');
assertNotContains($js, 'runwayDrift', 'Homepage JavaScript should not depend on runway animation internals.');

$bestSellerCount = 0;
foreach ($products as $product) {
    if (!empty($product['isBestSeller'])) {
        $bestSellerCount++;
    }
}
if ($bestSellerCount < 3) {
    fwrite(STDERR, "FAIL: Product data should include at least 3 real best sellers.\n");
    exit(1);
}

assertFileExistsAt($root . '/images/Editorial/quiet-cover.png', 'Quiet cover image should exist.');
assertFileExistsAt($root . '/images/Editorial/summer-sale-banner.png', 'Summer sale banner image should exist.');
assertFileExistsAt($root . '/images/Editorial/ritual-edit.png', 'Ritual Edit image should exist.');

echo "Quiet Art Magazine homepage checks passed.\n";
