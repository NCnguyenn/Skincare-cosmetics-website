<?php

$root = dirname(__DIR__);
$shop = file_get_contents($root . '/shop.php');
$card = file_get_contents($root . '/partials/product-card.php');
$css = file_get_contents($root . '/css/editorial-commerce.css');

function requireText(string $haystack, string $needle, string $label): void {
    if (strpos($haystack, $needle) === false) {
        fwrite(STDERR, "FAIL {$label} missing: {$needle}\n");
        exit(1);
    }
}

foreach ([
    'ec-shop-intro__stats',
    'ec-shop-product-count',
    'ec-shop-hydration-edit',
    '>FILTERS<',
    'images/editorial-reference/shop-hero.webp',
    'images/editorial-reference/shop-campaign.webp',
    '>FRAGRANCE<',
    'Thoughtful rituals for radiant skin.',
    'EXPLORE THE EDIT',
] as $needle) {
    requireText($shop, $needle, 'shop.php');
}

foreach ([
    'ec-product-card__benefit',
    'ec-product-card__size',
    'ec-product-card__quick-add',
    'ADD TO CART',
    'data-action="add-cart"',
    'data-wishlist-id',
    'data-action="toggle-wish"',
] as $needle) {
    requireText($card, $needle, 'product-card.php');
}

if (strrpos($shop, 'ec-shop-hydration-edit') <= strrpos($shop, "include __DIR__ . '/partials/product-card.php'")) {
    fwrite(STDERR, "FAIL shop.php editorial campaign must follow the complete product grid\n");
    exit(1);
}

foreach ([
    '.ec-shop-product-count',
    '.ec-shop-hydration-edit',
    '.ec-product-card__benefit',
    '.ec-product-card__size',
    'grid-template-columns: repeat(4, minmax(0, 1fr));',
    'aspect-ratio: 1 / 1;',
    'opacity: 1;',
    'min-height: 28rem;',
    'min-height: 22rem;',
    '@media (max-width: 1279.98px)',
] as $needle) {
    requireText($css, $needle, 'editorial-commerce.css');
}

echo "PASS Balanced Luxury Commerce Shop All contract\n";
