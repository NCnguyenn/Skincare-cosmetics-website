<?php

$root = dirname(__DIR__);
$files = [
    'index' => $root . '/index.php',
    'css' => $root . '/css/custom.css',
    'js' => $root . '/js/main.js',
    'header' => $root . '/header.php',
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
    'The Quiet Ritual Issue',
    'Skin, edited with light.',
    'Objects of Light',
    'The Ritual Edit',
    "Editor's Selection",
    'The Lumenora Letter',
    'quiet-cover.png',
    'objects-of-light.png',
    'ritual-edit.png',
    'data-action="add-cart"',
    'data-action="toggle-wish"',
];

foreach ($requiredIndexStrings as $needle) {
    assertContains($index, $needle, "Homepage should include Quiet Art Magazine contract string: $needle");
}

$requiredCssStrings = [
    '.qam-home',
    '.qam-hero',
    '.qam-cover',
    '.qam-object-grid',
    '.qam-product-frame',
    '.qam-ritual-grid',
    '.qam-selection',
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
];

foreach ($bannedIndexStrings as $needle) {
    assertNotContains($index, $needle, "Homepage source should not include old or third-party visible brand string: $needle");
}

assertContains($header, 'Cormorant+Garamond', 'Header should load the editorial display font.');
assertContains($header, 'Manrope', 'Header should load the refined body font.');
assertContains($js, 'IntersectionObserver', 'Scroll reveal should use IntersectionObserver.');
assertNotContains($js, 'runwayDrift', 'Homepage JavaScript should not depend on runway animation internals.');

assertFileExistsAt($root . '/images/Editorial/quiet-cover.png', 'Quiet cover image should exist.');
assertFileExistsAt($root . '/images/Editorial/objects-of-light.png', 'Objects of Light image should exist.');
assertFileExistsAt($root . '/images/Editorial/ritual-edit.png', 'Ritual Edit image should exist.');

echo "Quiet Art Magazine homepage checks passed.\n";
