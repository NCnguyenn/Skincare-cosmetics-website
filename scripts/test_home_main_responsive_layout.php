<?php

$cssPath = dirname(__DIR__) . '/css/home-editorial.css';
if (!is_file($cssPath)) {
    fwrite(STDERR, "FAIL: Missing Home stylesheet: {$cssPath}\n");
    exit(1);
}

$css = (string) file_get_contents($cssPath);

function assertHomeLayoutFragment(string $css, string $fragment, string $message): void {
    if (!str_contains($css, $fragment)) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

foreach ([
    'Lumenora strict reference rebuild',
    '.ec-home-collection-intro',
    '.ec-home-skin-goals__grid',
    'grid-template-columns: repeat(4, minmax(0, 1fr));',
    '.ec-home-trust__grid',
    '.ec-home-sequence',
    'grid-template-columns: 52.5% 47.5%;',
    '.ec-home-compositions',
    '.ec-home-ritual__grid',
    '.ec-home-new-edit__grid',
    'grid-template-columns: repeat(5, minmax(0, 1fr));',
    '.ec-home-journal__grid',
    '@media (max-width: 991.98px)',
    '@media (max-width: 767.98px)',
    '@media (prefers-reduced-motion: reduce)',
] as $fragment) {
    assertHomeLayoutFragment($css, $fragment, "Missing strict Home responsive fragment: {$fragment}");
}

echo "PASS Home strict reference responsive layout contract\n";
