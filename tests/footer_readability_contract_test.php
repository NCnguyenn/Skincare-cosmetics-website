<?php
declare(strict_types=1);

function footerReadabilityAssert(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$footer = (string) file_get_contents(__DIR__ . '/../footer.php');
$css = (string) file_get_contents(__DIR__ . '/../css/global-chrome.css');

footerReadabilityAssert(str_contains($footer, 'global-chrome-footer__grid'), 'Footer does not use an independent shared grid.');
footerReadabilityAssert(str_contains($css, '.global-chrome-footer__grid'), 'Shared Footer grid styling is missing.');
footerReadabilityAssert(str_contains($css, 'grid-template-columns: minmax(220px, 1.7fr) repeat(3, minmax(150px, 1fr)) minmax(230px, 1.25fr);'), 'Desktop Footer columns do not reserve readable widths.');
footerReadabilityAssert(str_contains($css, 'font-size: clamp(15px, 1.05vw, 17px) !important;'), 'Footer tagline is still too small.');
footerReadabilityAssert(str_contains($css, 'font-style: normal !important;'), 'Footer tagline remains italic.');
footerReadabilityAssert(str_contains($css, 'white-space: nowrap;'), 'Footer links can still wrap word-by-word.');
footerReadabilityAssert(str_contains($css, 'grid-template-columns: minmax(220px, 1.3fr) repeat(2, minmax(150px, 1fr));'), 'Footer lacks a compact three-column tablet layout.');
footerReadabilityAssert(str_contains($css, '@media (max-width: 479.98px)') && str_contains($css, 'grid-template-columns: 1fr;'), 'Footer does not switch to one readable column on narrow phones.');

echo "PASS Footer readability contract\n";
