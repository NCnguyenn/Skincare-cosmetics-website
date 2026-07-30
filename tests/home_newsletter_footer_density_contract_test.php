<?php
declare(strict_types=1);

function densityAssert(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$home = (string) file_get_contents(__DIR__ . '/../index.php');
$footer = (string) file_get_contents(__DIR__ . '/../footer.php');
$css = (string) file_get_contents(__DIR__ . '/../css/global-chrome.css');

densityAssert(!str_contains($home, 'ec-home-newsletter'), 'Home still contains the duplicate newsletter panel.');
densityAssert(!str_contains($home, '$newsletterStatus'), 'Home still contains stale newsletter status state.');
densityAssert(!str_contains($home, "\$_GET['subscribed']"), 'Home still contains stale newsletter query handling.');
densityAssert(str_contains($footer, 'global-chrome-footer__newsletter') && str_contains($footer, 'action="subscribe.php"'), 'Shared Footer newsletter signup is missing.');
densityAssert(str_contains($css, 'padding: clamp(36px, 4.7vw, 64px) 0 20px;'), 'Footer desktop padding was not reduced by one-third.');
densityAssert(str_contains($css, '@media (max-width: 767.98px)'), 'Footer mobile spacing rule is missing.');

echo "PASS Home newsletter and Footer density contract\n";
