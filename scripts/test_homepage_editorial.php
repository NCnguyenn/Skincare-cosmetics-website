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
        fwrite(STDERR, "FAIL: Missing required file for {$label}: {$path}\n");
        exit(1);
    }
}

function assertHomeContains(string $haystack, string $needle, string $message): void {
    if (!str_contains($haystack, $needle)) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

function assertHomeOrder(string $html, array $markers): void {
    $last = -1;
    foreach ($markers as $marker) {
        $position = strpos($html, $marker);
        if ($position === false || $position <= $last) {
            fwrite(STDERR, "FAIL: Home section missing or out of order: {$marker}\n");
            exit(1);
        }
        $last = $position;
    }
}

function assertHomeCssRule(string $css, string $selector, array $declarations, string $message): void {
    $selectorPattern = preg_quote($selector, '/');
    $declarationLookaheads = '';
    foreach ($declarations as $declaration) {
        $declarationLookaheads .= '(?=[^}]*' . preg_quote($declaration, '/') . ')';
    }

    if (!preg_match('/' . $selectorPattern . '\s*(?:,[^{]+)?\{' . $declarationLookaheads . '[^}]*\}/s', $css)) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$index = (string) file_get_contents($files['index']);
$header = (string) file_get_contents($files['header']);
$card = (string) file_get_contents($files['card']);
$css = (string) file_get_contents($files['css']);

assertHomeContains($header, "editorial-commerce-' . (", 'Home must preserve the current editorial header variant.');
assertHomeOrder($index, [
    'class="ec-home-hero"',
    'class="ec-home-brand-rail',
    'class="ec-home-collection-intro',
    'class="ec-home-skin-goals',
    'class="ec-home-trust',
    'class="ec-home-sequence',
    'class="ec-home-compositions',
    'class="ec-home-brand-story',
    'class="ec-home-quiz-panel',
    'class="ec-home-ritual',
    'class="ec-home-new-edit',
    'class="ec-home-journal',
]);

foreach ([
    'Less routine.',
    'THE HOUSES WE CURATE',
    'Four shelves. Many houses.',
    'Morning Sequence',
    'Compositions for the Skin',
    'Many houses.<br>One considered edit.',
    'Take the Beauty Quiz',
    'NEW &amp; MOST LOVED',
    'Cleanse. Treat. Protect.',
    'The Lumenora Journal',
    'ecHomeRecommendedProducts($allProducts, 8',
    'ecHomeNewEditProducts($allProducts, 5',
] as $needle) {
    assertHomeContains($index, $needle, "Home must contain approved content: {$needle}");
}

foreach (['data-action="add-cart"', 'data-action="toggle-wish"', "\$product['brand']"] as $hook) {
    assertHomeContains($card, $hook, "Shared product card must retain {$hook}.");
}

foreach ([
    '--home-ivory: #f7f4ee',
    '--home-oxblood: #7e2731',
    '.ec-home-sequence',
    '.ec-home-compositions',
    '.ec-home-brand-story',
    '.ec-home-quiz-panel',
    '.ec-home-ritual',
    '.ec-home-journal',
    'grid-template-columns: repeat(4',
    '@media (max-width: 767.98px)',
] as $needle) {
    assertHomeContains(strtolower($css), strtolower($needle), "Ivory Clinical CSS must contain {$needle}.");
}

assertHomeCssRule(
    $css,
    '.editorial-commerce-home .ec-home-quiz-panel__copy > p:not(.ec-home-kicker)',
    [
        'color: var(--home-ink);',
        'font: 500 1rem/1.65 "Manrope", Arial, sans-serif;',
    ],
    'Quiz supporting copy must use readable, high-contrast UI typography.'
);
assertHomeCssRule(
    $css,
    '.editorial-commerce-home .ec-home-quiz-panel__copy ul',
    [
        'color: var(--home-ink);',
        'font: 500 0.9rem/1.55 "Manrope", Arial, sans-serif;',
    ],
    'Quiz benefit list must use readable, high-contrast UI typography.'
);
assertHomeCssRule(
    $css,
    '.editorial-commerce-home .ec-home-quiz-panel__copy .ec-home-button--ink',
    [
        'background: var(--home-ink);',
        'color: var(--home-paper) !important;',
    ],
    'Quiz ink CTA must keep a dark background with white text.'
);
assertHomeCssRule(
    $css,
    '.editorial-commerce-home .ec-home .ec-home-quiz-panel__copy',
    [
        'height: auto !important;',
        'padding: 32px 22px 40px !important;',
    ],
    'Mobile quiz copy must grow with the larger content instead of clipping.'
);

echo "PASS Ivory Clinical Home contract\n";
