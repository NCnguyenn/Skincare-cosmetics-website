<?php
declare(strict_types=1);

function shopFilterAssert(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$shop = (string) file_get_contents(__DIR__ . '/../shop.php');
$shopCss = (string) file_get_contents(__DIR__ . '/../css/editorial-commerce.css');
$drawerCss = (string) file_get_contents(__DIR__ . '/../css/custom.css');

shopFilterAssert(str_contains($shop, 'ec-active-filters__label'), 'Active filters need a visible group label.');
shopFilterAssert(str_contains($shop, 'aria-current="page"'), 'The active category needs aria-current.');
shopFilterAssert(str_contains($shop, 'ec-filter-tag__remove'), 'Filter chips need a dedicated remove affordance.');
shopFilterAssert(str_contains($shop, 'visually-hidden">Remove'), 'Filter removal needs screen-reader text.');
shopFilterAssert(str_contains($shop, 'id="filterDrawerTrigger"') && str_contains($shop, 'id="filterForm"'), 'Existing drawer/form hooks changed.');
shopFilterAssert(str_contains($shop, 'data-shop-filter-auto-submit'), 'Auto-submit hooks changed.');

foreach (['#f7f4ee', '#fffdf8', '#171717', '#7e2731'] as $token) {
    shopFilterAssert(str_contains(strtolower($shopCss), $token), "Shop toolbar is missing Home token {$token}.");
}
shopFilterAssert(str_contains($shopCss, '.editorial-commerce-shop .ec-active-filters__label'), 'Active-filter label styling is missing.');
shopFilterAssert(str_contains($shopCss, '.editorial-commerce-shop .ec-filter-tag__remove'), 'Chip remove styling is missing.');
shopFilterAssert(str_contains($shopCss, 'overflow-x: auto'), 'Responsive horizontal scrolling is missing.');
shopFilterAssert(str_contains($drawerCss, '.qam-filter-drawer'), 'Filter drawer styling is missing.');
shopFilterAssert(str_contains(strtolower($drawerCss), '#7e2731'), 'Filter drawer is not aligned with the Home oxblood accent.');

echo "PASS shop filter UI contract\n";
