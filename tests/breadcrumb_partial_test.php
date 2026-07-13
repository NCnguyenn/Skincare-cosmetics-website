<?php
declare(strict_types=1);

function assertContains(string $needle, string $haystack, string $message): void
{
    if (strpos($haystack, $needle) === false) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

function assertNotContains(string $needle, string $haystack, string $message): void
{
    if (strpos($haystack, $needle) !== false) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Shop All', 'url' => 'shop.php'],
    ['label' => 'Daily Cleanser'],
];

ob_start();
require __DIR__ . '/../partials/breadcrumb.php';
$html = (string) ob_get_clean();

assertContains('data-breadcrumb-bar', $html, 'breadcrumb has a stable visual hook');
assertNotContains('YOU ARE HERE', $html, 'breadcrumb omits decorative context labels');
assertNotContains('breadcrumb-current', $html, 'current page is plain text instead of a chip');
assertContains('color: #1C1A17', $html, 'breadcrumb uses clear black text');
assertContains('z-index: 1040', $html, 'breadcrumb is layered above the sticky header');
assertContains('aria-current="page"', $html, 'current page remains accessible');

echo "PASS: breadcrumb partial renders the visible navigation treatment\n";
