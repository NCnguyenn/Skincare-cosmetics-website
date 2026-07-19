<?php
declare(strict_types=1);

function navigationAssert(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$footer = (string) file_get_contents(__DIR__ . '/../footer.php');
$htaccess = (string) file_get_contents(__DIR__ . '/../.htaccess');
$footerPlaceholderCount = preg_match_all('/href\s*=\s*["\']#["\']/', $footer);
navigationAssert($footerPlaceholderCount === 0, 'Footer contains placeholder href="#" links.');
navigationAssert(str_contains($htaccess, 'ErrorDocument 404 /Lumenora/404.php'), 'Apache ErrorDocument does not target Lumenora 404.');

foreach (['about.php', 'contact.php', 'footer.php', 'wishlist.php'] as $file) {
    $source = (string) file_get_contents(__DIR__ . '/../' . $file);
    $visibleSource = preg_replace('/glowcare_[a-z_]+/i', '', $source) ?? $source;
    navigationAssert(!preg_match('/GlowCare|Glow Care/', $visibleSource), "Legacy visible branding remains in {$file}.");
}

$seed = (string) file_get_contents(__DIR__ . '/../database/seeds/001_catalog.sql');
navigationAssert(str_contains($seed, 'Gentle Genius™'), 'Catalog seed is missing clean trademark UTF-8.');

echo "PASS User navigation and branding contract\n";
