<?php

$root = dirname(__DIR__);
$card = (string) file_get_contents($root . '/partials/product-card.php');
$styles = $root . '/css/product-card.css';
$header = (string) file_get_contents($root . '/header.php');

function productCardContractFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function productCardContractAssert(bool $condition, string $message): void {
    if (!$condition) {
        productCardContractFail($message);
    }
}

function productCardCssRuleContains(string $css, string $selector, string $declaration): bool {
    preg_match_all('/([^{}]+)\{([^{}]*)\}/s', $css, $rules, PREG_SET_ORDER);
    foreach ($rules as $rule) {
        if (str_contains(trim($rule[1]), $selector) && str_contains($rule[2], $declaration)) {
            return true;
        }
    }
    return false;
}

productCardContractAssert(str_contains($card, 'ec-product-card__badges'), 'Card needs a dedicated badge wrapper');
productCardContractAssert(str_contains($card, 'ec-product-card__actions-top'), 'Card needs the action cluster hook');
productCardContractAssert(str_contains($card, 'ec-product-card__details'), 'Card needs a compact size/details row');
productCardContractAssert(str_contains($card, 'data-action="add-cart"'), 'Add-to-cart action hook must remain intact');
productCardContractAssert(is_file($styles), 'Focused product-card stylesheet must exist');

$css = is_file($styles) ? (string) file_get_contents($styles) : '';
productCardContractAssert(str_contains($css, '.ec-product-card:hover .ec-product-card__media img'), 'Image hover motion contract is missing');
productCardContractAssert(str_contains($css, '.ec-product-card:focus-within .ec-product-card__quick-add'), 'Keyboard focus action contract is missing');
productCardContractAssert(str_contains($css, 'body.editorial-commerce-shop .ec-shop-grid .ec-product-card__media'), 'Shop scope must override legacy card media rules');
productCardContractAssert(str_contains($css, 'body.editorial-commerce-home .ec-home .ec-product-card__media'), 'Home scope must override legacy card media rules');
productCardContractAssert(productCardCssRuleContains($css, 'body.editorial-commerce-shop .ec-shop-grid', 'width: min(100% - 6.5rem, 100rem);'), 'Shop grid must use the mockup full-width rhythm');
productCardContractAssert(productCardCssRuleContains($css, 'body.editorial-commerce-shop .ec-shop-grid .ec-product-card', 'border: 1px solid var(--pc-rule);'), 'Mockup card needs a visible outer border');
productCardContractAssert(productCardCssRuleContains($css, 'body.editorial-commerce-shop .ec-shop-grid .ec-product-card', 'background: var(--pc-paper);'), 'Mockup card needs an ivory paper surface');
productCardContractAssert(productCardCssRuleContains($css, 'body.editorial-commerce-shop .ec-shop-grid .ec-product-card__media', 'aspect-ratio: 1 / 1;'), 'Mockup product media must be square');
productCardContractAssert(productCardCssRuleContains($css, 'body.editorial-commerce-shop .ec-shop-grid .ec-product-card__actions-top', 'opacity: 1;'), 'Mockup quick actions must always be visible');
productCardContractAssert(productCardCssRuleContains($css, 'body.editorial-commerce-shop .ec-shop-grid .ec-product-card__badges .product-tag', 'border-radius: 0;'), 'Mockup badges must be rectangular');
productCardContractAssert(productCardCssRuleContains($css, 'body.editorial-commerce-shop .ec-shop-grid .ec-product-card__type', 'display: none;'), 'Mockup card must omit the category line');
productCardContractAssert(productCardCssRuleContains($css, 'body.editorial-commerce-shop .ec-shop-grid .ec-product-card__details', 'display: block;'), 'Mockup metadata must stack vertically');
productCardContractAssert(str_contains($css, 'grid-template-columns: repeat(2, minmax(0, 1fr));'), 'Mobile mockup parity requires a two-column product grid');
productCardContractAssert(productCardCssRuleContains($css, 'body.editorial-commerce-shop .ec-shop-grid .ec-product-card:hover .ec-product-card__quick-add', 'background: var(--pc-oxblood);'), 'Hovering a mockup card must highlight its add-to-cart action');
productCardContractAssert(str_contains($css, '@media (prefers-reduced-motion: reduce)'), 'Reduced-motion contract is missing');
productCardContractAssert(str_contains($css, '@media (max-width: 700px)'), 'Mobile card contract is missing');
productCardContractAssert(str_contains($header, 'css/product-card.css'), 'Product-card stylesheet must be loaded by the shared header');

productCardContractAssert(str_contains($css, '/* Home / Shop card parity authority */'), 'Home/Shop parity authority marker is missing');
productCardContractAssert(
    productCardCssRuleContains(
        $css,
        'body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__benefit',
        'display: -webkit-box !important;'
    ),
    'Home composition benefits must remain visible like Shop All.'
);
productCardContractAssert(
    productCardCssRuleContains(
        $css,
        'body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__size',
        'display: block !important;'
    ),
    'Home new-edit sizes must remain visible like Shop All.'
);
productCardContractAssert(
    productCardCssRuleContains(
        $css,
        'body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__rating',
        'display: inline-flex !important;'
    ),
    'Home ratings must use the same inline alignment as Shop All.'
);
productCardContractAssert(
    productCardCssRuleContains(
        $css,
        'body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__rating',
        'color: var(--pc-muted) !important;'
    ),
    'Home ratings must use the shared muted color.'
);
productCardContractAssert(
    productCardCssRuleContains(
        $css,
        'body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__price',
        'color: var(--pc-ink) !important;'
    ),
    'Home prices must use the shared ink color.'
);
productCardContractAssert(
    productCardCssRuleContains(
        $css,
        'body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__quick-add',
        'background: var(--pc-ink) !important;'
    ),
    'Home add-to-cart buttons must use the shared ink treatment.'
);
productCardContractAssert(
    productCardCssRuleContains(
        $css,
        'body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__quick-add',
        'display: inline-flex !important;'
    ),
    'Home composition add-to-cart buttons must remain visible like Shop All.'
);

echo "PASS product card UI contract\n";
