<?php

$cssPath = dirname(__DIR__) . '/css/home-editorial.css';
if (!is_file($cssPath)) {
    fwrite(STDERR, "FAIL: Missing Home stylesheet: {$cssPath}\n");
    exit(1);
}

$css = preg_replace('/\s+/', ' ', file_get_contents($cssPath));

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
    '.editorial-commerce-home .ec-home-concern-card { min-height: 0 !important; aspect-ratio: 1.45 / 1; }',
];

foreach ($sharedFragments as $fragment) {
    assertHomeLayoutFragment($css, $fragment, "Missing shared Home parity fragment: {$fragment}");
}

echo "PASS Home main responsive layout contract\n";
