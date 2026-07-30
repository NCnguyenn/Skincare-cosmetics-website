<?php

$root = dirname(__DIR__);
$index = (string) file_get_contents($root . '/index.php');
$shop = (string) file_get_contents($root . '/shop.php');
$css = (string) file_get_contents($root . '/css/home-editorial.css');

function assertIvoryHome(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

assertIvoryHome(substr_count($index, "include __DIR__ . '/partials/product-card.php'") >= 1, 'Home product cards must reuse the real shared product card.');
assertIvoryHome(str_contains($index, 'ec-home-brand-rail'), 'Home must render the catalog-backed brand rail.');
assertIvoryHome(str_contains($index, 'THE HOUSES WE CURATE'), 'Brand rail needs its approved label.');
$heroPosition = strpos($index, 'ec-home-hero');
$brandPosition = strpos($index, 'ec-home-brand-rail');
$goalsPosition = strpos($index, 'ec-home-skin-goals');
assertIvoryHome($heroPosition !== false && $brandPosition !== false && $goalsPosition !== false, 'Home must expose hero, brand rail, and collection anchors.');
assertIvoryHome($heroPosition < $brandPosition && $brandPosition < $goalsPosition, 'Brand rail must sit between the hero and collections.');
assertIvoryHome(str_contains($index, 'http_build_query') && str_contains($index, 'brands'), 'Brand rail links must target the Shop All brand filter.');
assertIvoryHome(str_contains($index, 'ec-home-sequence'), 'Home must include the reference Morning Sequence module.');
assertIvoryHome(str_contains($index, 'ec-home-compositions'), 'Home must include the asymmetric Compositions module.');
assertIvoryHome(str_contains($index, 'ec-home-brand-story'), 'Home must include the oxblood brand story module.');
assertIvoryHome(str_contains($index, 'ec-home-quiz-panel'), 'Home must include the reference Beauty Quiz panel.');
assertIvoryHome(str_contains($index, 'ec-home-ritual'), 'Home must include the three-tile ritual module.');
assertIvoryHome(str_contains($index, 'ec-home-journal'), 'Home must include a catalog-backed Journal module.');
foreach ([
    'home-hero.webp',
    'collection-skincare.webp',
    'collection-bodycare.webp',
    'collection-suncare.webp',
    'collection-fragrance.webp',
    'morning-sequence.webp',
    'compositions-feature.webp',
    'compositions-product-a.webp',
    'compositions-product-b.webp',
    'campaign-oxblood.webp',
    'beauty-quiz.webp',
    'ritual-cleanse.webp',
    'ritual-treat.webp',
    'ritual-protect.webp',
    'shop-hero.webp',
    'shop-campaign.webp',
] as $asset) {
    assertIvoryHome(
        is_file($root . '/images/editorial-reference/' . $asset),
        "Missing editorial asset: {$asset}"
    );
}
assertIvoryHome(!str_contains($index, '98%'), 'Home must not publish unsupported clinical percentages.');

foreach ([
    '.ec-home-skin-goals__grid',
    '.ec-home-compositions',
    '.ec-home-ritual__grid',
    '.ec-home-trust__grid',
    '.ec-home-journal__grid',
    'prefers-reduced-motion: reduce',
] as $selector) {
    assertIvoryHome(str_contains($css, $selector), "Missing Ivory Clinical selector: {$selector}");
}

echo "PASS Ivory Clinical commerce structure\n";
