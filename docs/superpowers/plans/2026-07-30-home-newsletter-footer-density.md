# Home Newsletter Removal and Footer Density Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Remove the duplicated Home newsletter panel and reduce the shared Footer desktop height by about one-third.

**Architecture:** Delete the Home-only newsletter markup rather than hiding it. Keep the shared Footer newsletter functional and compact its existing global CSS only, preserving mobile readability with a separate mobile override.

**Tech Stack:** PHP templates, CSS, standalone PHP source-contract test.

## Global Constraints

- Remove `.ec-home-newsletter` only from `index.php`; keep the shared Footer newsletter form and `subscribe.php` endpoint unchanged.
- Reduce desktop Footer top/bottom padding and vertical gaps to roughly two-thirds of the current values.
- Do not modify Header behavior, global navigation, Login/Register exclusions, or unrelated working-tree files.
- Keep mobile Footer content readable; do not force the desktop compact values below 768px.

---

### Task 1: Remove Home newsletter and compact shared Footer

**Files:**
- Create: `tests/home_newsletter_footer_density_contract_test.php`
- Modify: `index.php`
- Modify: `css/global-chrome.css`

**Interfaces:**
- Consumes: Home's `.ec-home-newsletter` markup and shared `.global-chrome-footer` stylesheet.
- Produces: One remaining Newsletter signup point in Footer and a compact desktop Footer.

- [ ] **Step 1: Write the failing contract test**

Create `tests/home_newsletter_footer_density_contract_test.php`:

```php
<?php
declare(strict_types=1);

function densityAssert(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$home = (string) file_get_contents(__DIR__ . '/../index.php');
$footer = (string) file_get_contents(__DIR__ . '/../footer.php');
$css = (string) file_get_contents(__DIR__ . '/../css/global-chrome.css');

densityAssert(!str_contains($home, 'ec-home-newsletter'), 'Home still contains the duplicate newsletter panel.');
densityAssert(str_contains($footer, 'global-chrome-footer__newsletter') && str_contains($footer, 'action="subscribe.php"'), 'Shared Footer newsletter signup is missing.');
densityAssert(str_contains($css, 'padding: clamp(36px, 4.7vw, 64px) 0 20px;'), 'Footer desktop padding was not reduced by one-third.');
densityAssert(str_contains($css, '@media (max-width: 767.98px)'), 'Footer mobile spacing rule is missing.');

echo "PASS Home newsletter and Footer density contract\n";
```

- [ ] **Step 2: Run test to verify RED**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests/home_newsletter_footer_density_contract_test.php
```

Expected: exits with code `1` because Home still contains the panel and the Footer has old padding.

- [ ] **Step 3: Implement the minimal markup and CSS change**

Delete the full `<section class="ec-home-newsletter" ...>` block from `index.php`, including its inner form, status message, and image.

In `css/global-chrome.css`, replace the global Footer padding declaration with:

```css
padding: clamp(36px, 4.7vw, 64px) 0 20px;
```

Add compact desktop-only density rules:

```css
@media (min-width: 768px) {
  .global-chrome-footer .row.g-5 { --bs-gutter-y: 2rem; }
  .global-chrome-footer .mb-5 { margin-bottom: 2rem !important; }
  .global-chrome-footer .footer-bottom { padding-top: 1.25rem !important; }
}
```

Keep the existing mobile breakpoint, with `padding-top: 48px`, so Footer content remains easy to scan and tap on mobile.

- [ ] **Step 4: Run GREEN validation**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests/home_newsletter_footer_density_contract_test.php
& $php -l index.php
& $php -l footer.php
git diff --check
```

Expected: contract prints `PASS Home newsletter and Footer density contract`; both PHP files have no syntax errors; diff check has no output.

- [ ] **Step 5: Run UI smoke coverage**

Run:

```powershell
node scripts/check_user_ui.js
```

Expected: existing responsive user smoke checks pass. If an unrelated pre-existing failure occurs, record it and do not modify unrelated behavior.

- [ ] **Step 6: Commit**

```powershell
git add tests/home_newsletter_footer_density_contract_test.php index.php css/global-chrome.css docs/superpowers/plans/2026-07-30-home-newsletter-footer-density.md
git commit -m "style(home): remove newsletter and compact footer"
```
