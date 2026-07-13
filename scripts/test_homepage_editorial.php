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

function assertArrayItemCount($source, $arrayName, $expectedCount, $message) {
    if (!preg_match('/\\$' . preg_quote($arrayName, '/') . '\\s*=\\s*\\[(.*?)\\];/s', $source, $matches)) {
        fwrite(STDERR, "FAIL: Could not find array: $arrayName\n");
        exit(1);
    }

    preg_match_all("/'[^']+'/", $matches[1], $items);
    $actualCount = count($items[0]);
    if ($actualCount !== $expectedCount) {
        fwrite(STDERR, "FAIL: $message Expected $expectedCount, found $actualCount.\n");
        exit(1);
    }
}

$requiredIndexStrings = [
    'qam-home',
    'qam-hero',
    'qam-why',
    'Quiet Ritual',
    'qam-folio',
    'qam-pull-quote',
    'Skincare is not correction. It is composition.',
    'Skin, edited with light.',
    'Why Choose Lumenora',
    'qam-suncare-event',
    'qam-unified-card',
    'Best Sellers',
    'The Proven Edit',
    'qam-products',
    'Lumenora Products',
    'Show More',
    'Eight essentials from the Lumenora catalog',
    'The Ritual Edit',
    'qam-reviews',
    'Customer Reviews',
    'qam-best',
    'qam-best-conveyor',
    'getBestSellers(8)',
    'The Lumenora Letter',
    'quiet-cover.png',
    'quiet-cover.webp',
    'summer-sale-hero.png',
    'ritual-edit.png',
    'ritual-edit.webp',
    'fetchpriority="high"',
    'decoding="async"',
    'data-action="add-cart"',
    'data-action="toggle-wish"',
    'qam-conveyor-toggle',
    'Shop the Edit',
    'Find your routine',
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
    '.qam-suncare-event',
    '.qam-best',
    '.qam-best-conveyor',
    '.qam-conveyor-toggle',
    '.qam-conveyor-card',
    '.qam-products',
    '.qam-product-gallery',
    '.qam-ritual-grid',
    '.qam-reviews',
    '.qam-review-grid',
    '.qam-letter',
    '.qam-folio',
    '.qam-pull-quote',
    '.qam-card-rating',
    '.qam-qv-modal',
    '--radius-none: 0',
    'backdrop-filter: none !important',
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
    'Six essentials from the Lumenora catalog',
    '☀️ Sunscreen SPF 50',
    '🍃 Deep Cleansing',
    '💧 Moisturizing Gel',
    'Shop The Event →',
];

foreach ($bannedIndexStrings as $needle) {
    assertNotContains($index, $needle, "Homepage source should not include old or third-party visible brand string: $needle");
}

assertContains($header, 'Cormorant+Garamond', 'Header should load the editorial display font.');
assertContains($header, 'Manrope', 'Header should load the refined body font.');
assertContains($js, 'IntersectionObserver', 'Scroll reveal should use IntersectionObserver.');
assertContains($js, 'initHomeQuickView', 'Homepage JavaScript keeps a safe quick-view stub after Quiet Issue removal.');
assertContains($js, 'initHomeConveyorToggle', 'Homepage JavaScript should initialize conveyor pause controls.');
assertContains($js, 'initHomeHeroParallax', 'Homepage JavaScript keeps parallax entry point (no-op under Quiet Issue).');
assertNotContains($js, 'runwayDrift', 'Homepage JavaScript should not depend on runway animation internals.');
assertNotContains($index, 'quickViewModal', 'Homepage markup should not include the removed quick view modal.');
assertNotContains($index, 'qam-quick-view-btn', 'Homepage markup should not include quick view triggers.');

assertArrayItemCount($index, 'previewProductIds', 8, 'Homepage Lumenora Products section should render 8 preview products.');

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
assertFileExistsAt($root . '/images/Editorial/quiet-cover.webp', 'Quiet cover WebP image should exist.');
assertFileExistsAt($root . '/images/Editorial/summer-sale-banner.png', 'Summer sale banner image should exist.');
assertFileExistsAt($root . '/images/Editorial/summer-sale-banner.webp', 'Summer sale banner WebP image should exist.');
assertFileExistsAt($root . '/images/Editorial/ritual-edit.png', 'Ritual Edit image should exist.');
assertFileExistsAt($root . '/images/Editorial/ritual-edit.webp', 'Ritual Edit WebP image should exist.');

echo "Quiet Art Magazine homepage checks passed.\n";
