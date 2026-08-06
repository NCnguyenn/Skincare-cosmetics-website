<?php
declare(strict_types=1);

function chromeAssert(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$header = (string) file_get_contents(__DIR__ . '/../header.php');
$footer = (string) file_get_contents(__DIR__ . '/../footer.php');
$chromeCss = __DIR__ . '/../css/global-chrome.css';

chromeAssert(is_file($chromeCss), 'Global chrome stylesheet is missing.');
chromeAssert(str_contains($header, "['login.php', 'register.php']"), 'Header does not exclude Login and Register.');
chromeAssert(str_contains($header, '$showGlobalChrome'), 'Header does not expose global-chrome visibility.');
chromeAssert(str_contains($header, 'global-chrome-header'), 'Shared one-row header markup is missing.');
chromeAssert(str_contains($header, '>HOME<') && str_contains($header, '>SHOP ALL<') && str_contains($header, '>QUIZ<') && str_contains($header, '>BLOG<'), 'Desktop primary navigation labels are incomplete.');
chromeAssert(!str_contains($header, 'Vietnam | English'), 'Legacy language selector remains.');
chromeAssert(str_contains($header, 'id="searchModalTrigger"'), 'Search trigger ID changed.');
chromeAssert(str_contains($header, 'id="wishlistCount"') && str_contains($header, 'id="cartCount"'), 'Wishlist or cart counter ID changed.');
chromeAssert(str_contains($header, 'css/global-chrome.css'), 'Global chrome stylesheet is not loaded.');
$css = is_file($chromeCss) ? (string) file_get_contents($chromeCss) : '';
chromeAssert(
    preg_match('/\.global-chrome-header\s*\{[^}]*background\s*:[^;]+!important;/s', $css) === 1,
    'Global header surface must override legacy transparent header rules.'
);
chromeAssert(str_contains($css, '@media (max-width: 991.98px)') && str_contains($css, '.global-chrome-nav { display: none; }'), 'Mobile navigation fallback is missing.');
chromeAssert(!str_contains($css, '@media (prefers-color-scheme: dark)'), 'Global chrome must use the app data-theme source instead of OS color preference.');
chromeAssert(str_contains($css, '[data-theme="dark"] .global-chrome-header') && str_contains($css, '[data-theme="dark"] .global-chrome-header .brand-mark') && str_contains($css, '[data-theme="dark"] .global-chrome-actions'), 'Dark-mode header controls do not explicitly override legacy colors.');
chromeAssert(str_contains($header, 'mobileMenu') && str_contains($header, '>SHOP ALL<'), 'Mobile menu does not reuse the shared navigation.');
chromeAssert(str_contains($footer, 'global-chrome-footer'), 'Shared editorial footer markup is missing.');
chromeAssert(str_contains($footer, '$showGlobalChrome'), 'Footer does not honor global-chrome visibility.');
chromeAssert(str_contains($footer, '>SHOP<') && str_contains($footer, '>DISCOVER<') && str_contains($footer, '>SUPPORT<') && str_contains($footer, '>NEWSLETTER<'), 'Footer column headings are incomplete.');
chromeAssert(str_contains($footer, 'action="subscribe.php"') && str_contains($footer, 'type="email"'), 'Footer newsletter form is missing.');
chromeAssert(str_contains($footer, 'id="backToTop"'), 'Back-to-top control changed.');
$css = (string) file_get_contents($chromeCss);
chromeAssert(str_contains($css, '.global-chrome-footer__newsletter'), 'Responsive newsletter styling is missing.');
chromeAssert(str_contains($css, '.global-chrome-footer__newsletter input:focus-visible') && (str_contains($css, 'outline:') || str_contains($css, 'box-shadow:')), 'Newsletter input lacks a visible keyboard focus indicator.');
chromeAssert(!str_contains($footer, 'href="#"'), 'Footer contains placeholder links.');
chromeAssert(!str_contains($footer, 'about.php#sustainability'), 'Footer links to a missing Sustainability anchor.');
chromeAssert(str_contains($header, 'site-header') && str_contains($header, 'global-chrome-header'), 'Shared header no longer retains the scroll initializer hook.');
chromeAssert(str_contains($css, '.global-chrome-header.header-scrolled'), 'Scrolled global-header treatment is missing.');
chromeAssert(str_contains($css, '.global-chrome-actions { grid-column: 3; justify-content: flex-end; gap: 12px !important; }') && str_contains($css, '.global-chrome-actions > * > i { font-size: 1rem !important; }'), 'Mobile action placement and compact sizing are missing.');
chromeAssert(str_contains($css, 'grid-template-columns: minmax(0, 1fr) auto;'), 'Narrow header must collapse to content and actions columns.');
chromeAssert(preg_match('/\.global-chrome-header__inner\s*> div:first-child\s*\{[^}]*min-width:\s*0;/s', $css) === 1, 'Narrow header logo group must be shrinkable.');
chromeAssert(str_contains($css, 'font-size: clamp(1.5rem, 6.5vw, 2.3rem) !important;') && str_contains($css, 'letter-spacing: clamp(0.04em, 1vw, 0.12em) !important;'), 'Narrow header logo must scale down without excessive tracking.');
chromeAssert(preg_match('/\.global-chrome-actions\s*\{[^}]*grid-column:\s*2;/s', $css) === 1 && preg_match('/\.global-chrome-actions\s*> \*\s*\{[^}]*flex:\s*0 0 auto;/s', $css) === 1, 'Narrow header actions must stay visible and contained.');
chromeAssert(str_contains($css, '[data-theme="dark"] .global-chrome-header #mobileMenuBtn') && str_contains($css, '[data-theme="dark"] .global-chrome-header .mobile-menu') && str_contains($css, '[data-theme="dark"] .global-chrome-header .mobile-menu a'), 'Dark-mode mobile menu contrast overrides are missing.');
chromeAssert(str_contains($css, 'body .global-chrome-footer.footer-editorial') && str_contains($css, 'background: var(--chrome-oxblood) !important;'), 'Footer background cannot override legacy page styles.');
chromeAssert(str_contains($footer, 'Terms of Service') && str_contains($footer, 'Privacy Policy'), 'Footer legal links are missing.');

echo "PASS global chrome contract\n";
