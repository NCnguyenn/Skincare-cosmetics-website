<?php

$root = dirname(__DIR__);
$index = (string) file_get_contents($root . '/index.php');
$card = (string) file_get_contents($root . '/partials/product-card.php');
$creditsPath = $root . '/docs/asset-credits.md';
$legacyHeroPath = $root . '/images/home/lumenora-hero-pexels-7690307.jpg';

function assertHomeInteraction(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

assertHomeInteraction(is_file($legacyHeroPath) && filesize($legacyHeroPath) > 100000, 'Licensed legacy hero image must remain stored locally.');
assertHomeInteraction(is_file($creditsPath), 'Asset credits must be recorded.');
$credits = (string) file_get_contents($creditsPath);
assertHomeInteraction(str_contains($credits, '7690307'), 'Legacy Pexels source credit must remain traceable.');
assertHomeInteraction(str_contains($credits, 'Codex ImageGen'), 'Reference rebuild imagery must identify its source.');

foreach ([
    'home-hero.webp',
    'morning-sequence.webp',
    'campaign-oxblood.webp',
    'beauty-quiz.webp',
    'shop-hero.webp',
    'shop-campaign.webp',
] as $asset) {
    assertHomeInteraction(is_file($root . '/images/editorial-reference/' . $asset), "Missing editorial asset: {$asset}");
}

foreach ([
    'ec-home-new-edit__grid',
    'ec-home-ritual__grid',
    "include __DIR__ . '/partials/product-card.php'",
] as $hook) {
    assertHomeInteraction(str_contains($index, $hook), "Home markup must expose {$hook}.");
}

assertHomeInteraction(!str_contains($index, 'data-home-conveyor'), 'Reference rebuild must use the static five-card shelf rather than the old product conveyor.');

foreach ([
    'data-action="add-cart"',
    'data-action="toggle-wish"',
    'data-wishlist-id',
] as $hook) {
    assertHomeInteraction(str_contains($card, $hook), "Shared product card must retain {$hook}.");
}

echo "PASS Home reference asset and product interaction contract\n";
