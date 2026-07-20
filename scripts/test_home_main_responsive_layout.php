<?php

$cssPath = dirname(__DIR__) . '/css/home-editorial.css';
if (!is_file($cssPath)) {
    fwrite(STDERR, "FAIL: Missing Home stylesheet: {$cssPath}\n");
    exit(1);
}

$css = preg_replace('/\s+/', ' ', file_get_contents($cssPath));
$parityMarker = 'Home main responsive parity system';
$parityPosition = strpos($css, $parityMarker);
if ($parityPosition === false) {
    fwrite(STDERR, "FAIL: Missing Home main responsive parity system\n");
    exit(1);
}
$parityCss = substr($css, $parityPosition);

function assertHomeLayoutFragment(string $css, string $fragment, string $message): void {
    $normalized = preg_replace('/\s+/', ' ', trim($fragment));
    if (strpos($css, $normalized) === false) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$sharedFragments = [
    'Home main responsive parity system',
    '--home-content-max: 1440px',
    '--home-gutter: clamp(1rem, 2.2vw, 1.5rem)',
    '--home-section-space: clamp(2.75rem, 4.8vw, 4.5rem)',
    '--home-heading-gap: clamp(1.1rem, 1.8vw, 1.5rem)',
    '.editorial-commerce-home .ec-home-concern-card { min-height: 0 !important; aspect-ratio: 1.45 / 1 !important; }',
];

foreach ($sharedFragments as $fragment) {
    assertHomeLayoutFragment($parityCss, $fragment, "Missing shared Home parity fragment: {$fragment}");
}

$editorialFragments = [
    '.editorial-commerce-home .ec-best .ec-product-grid { gap: clamp(0.75rem, 1.2vw, 1.1rem) !important; }',
    'aspect-ratio: 1.18 / 1 !important',
    '.editorial-commerce-home .ec-home-cover-story { width: min(calc(100% - (var(--home-gutter) * 2)), var(--home-content-max)) !important;',
    'grid-template-columns: minmax(0, 0.78fr) minmax(0, 1.22fr) !important',
    'min-height: clamp(24rem, 36vw, 32rem) !important',
];

foreach ($editorialFragments as $fragment) {
    assertHomeLayoutFragment($parityCss, $fragment, "Missing product/Cover Story parity fragment: {$fragment}");
}

$lowerFragments = [
    'min-height: clamp(13.5rem, 18vw, 16rem)',
    'flex-basis: clamp(38%, 41%, 42%)',
    'min-height: clamp(11.5rem, 15.5vw, 14rem) !important',
    'grid-template-columns: repeat(4, minmax(0, 1fr)) !important',
    'padding: clamp(2rem, 3vw, 3rem) clamp(1.5rem, 2.5vw, 2.5rem) !important',
    '.editorial-commerce-home .ec-home-newsletter { padding: clamp(1.75rem, 3vw, 2.75rem) 0 !important; }',
];

foreach ($lowerFragments as $fragment) {
    assertHomeLayoutFragment($parityCss, $fragment, "Missing lower Home parity fragment: {$fragment}");
}

$responsiveFragments = [
    '@media (min-width: 1200px)',
    '@media (min-width: 768px) and (max-width: 1199.98px)',
    '@media (max-width: 767.98px)',
    '--home-section-space: clamp(2.5rem, 4.2vw, 3.75rem)',
    '--home-section-space: 2.35rem',
    'aspect-ratio: 1.32 / 1 !important',
    'aspect-ratio: 1.2 / 1 !important',
    '.editorial-commerce-home .ec-ritual-card__btn { white-space: nowrap; }',
    '.editorial-commerce-home .ec-home-cover-story { width: calc(100% - 2rem) !important; grid-template-columns: 1fr !important; min-height: 0 !important;',
    '.editorial-commerce-home .ec-home-cover-story__media { height: 18rem !important; min-height: 18rem !important;',
    '.editorial-commerce-home .ec-home-newsletter { min-height: 0 !important; padding: 1.75rem 0 !important; }',
];

foreach ($responsiveFragments as $fragment) {
    assertHomeLayoutFragment($parityCss, $fragment, "Missing responsive Home parity fragment: {$fragment}");
}

echo "PASS Home main responsive layout contract\n";
