# Global Header and Footer Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Deliver one polished, consistent global Header and Footer on every public page except Login and Register.

**Architecture:** Keep `header.php` and `footer.php` as the only shared markup sources, while always retaining the HTML document shell and page scripts. Add a new final stylesheet loaded after page-specific CSS so its global chrome rules take precedence over legacy Home/Shop styling without rewriting individual pages.

**Tech Stack:** PHP partials, Bootstrap 5 utility classes, Font Awesome 6, CSS custom properties and media queries, standalone PHP contract tests.

## Global Constraints

- Keep the document shell, `main` wrapper, storage scripts, search behavior, counters, and authentication-aware account link working on every page.
- Do not render the shared Header, search overlay, or Footer on `login.php` and `register.php`; they must still receive valid closing HTML and scripts.
- Desktop primary navigation labels and targets are exactly: `HOME` → `index.php`, `SHOP ALL` → `shop.php`, `QUIZ` → `quiz.php`, `BLOG` → `blog.php`.
- Remove the Vietnam/English language selector from all breakpoints.
- Keep Search, Wishlist, Cart, and My Profile/Login actions; do not change their IDs, accessible labels, link targets, counter IDs, or existing auth behavior.
- The shared Header is one sticky warm-ivory row with active and hover burgundy underline effects; the Footer is a deep-oxblood editorial panel with Shop, Discover, Support, and Newsletter sections.
- Make the new global stylesheet responsive and load it after all existing page stylesheets so its shared visual system applies to Home and Shop as well.
- Preserve unrelated working-tree changes.

---

### Task 1: Add global-chrome contract coverage and shared header structure

**Files:**
- Create: `tests/global_chrome_contract_test.php`
- Modify: `header.php`
- Create: `css/global-chrome.css`

**Interfaces:**
- Consumes: `$current_page`, `$headerUserId`, `$navAvatarUrl`, existing `#searchModalTrigger`, `#wishlistCount`, and `#cartCount` declared by `header.php`.
- Produces: `$showGlobalChrome` for `footer.php`, the shared one-row `.global-chrome-header`, and final `css/global-chrome.css` loaded by every page.

- [ ] **Step 1: Write the failing contract test**

Create `tests/global_chrome_contract_test.php` with this complete test:

```php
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
chromeAssert(str_contains($css, '@media (max-width: 991.98px)') && str_contains($css, '.global-chrome-nav { display: none; }'), 'Mobile navigation fallback is missing.');
chromeAssert(str_contains($header, 'mobileMenu') && str_contains($header, '>SHOP ALL<'), 'Mobile menu does not reuse the shared navigation.');

echo "PASS global chrome contract\n";
```

- [ ] **Step 2: Run the test and verify it fails**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests/global_chrome_contract_test.php
```

Expected: exits with code `1` because the stylesheet and one-row header do not exist.

- [ ] **Step 3: Implement the shared header and base stylesheet**

In `header.php`:

```php
$showGlobalChrome = !in_array($current_page, ['login.php', 'register.php'], true);
```

Load `css/global-chrome.css` after all existing conditional page stylesheets. Wrap only the visual `<header>` markup and the search modal in `if ($showGlobalChrome): ... endif;`; keep the document `<body>`, `<main>`, scripts, and all session/auth checks outside the conditional. Replace the desktop two-row structure with `.global-chrome-header`: Lumenora wordmark left; a desktop `.global-chrome-nav` with the four exact links centered; and the existing search/wishlist/cart/profile action markup right. Retain every existing action ID, aria-label, conditional profile branch, counter badge ID, and search-modal markup. Remove the language selector and legacy `site-nav-row` markup. Update mobile-menu primary links to the exact four labels and destinations; retain account/login and logout controls.

Create `css/global-chrome.css` with the following functional rules, completing matching dark-mode and mobile declarations without changing page content:

```css
body { --chrome-ink: #1d1b19; --chrome-paper: #fbf8f2; --chrome-oxblood: #631b29; --chrome-rule: rgba(29, 27, 25, .16); }
.global-chrome-header { position: sticky; top: 0; z-index: 1030; background: color-mix(in srgb, var(--chrome-paper) 94%, transparent); border-bottom: 1px solid var(--chrome-rule); backdrop-filter: blur(14px); }
.global-chrome-header__inner { min-height: 76px; display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 24px; }
.global-chrome-nav { display: flex; align-items: center; gap: clamp(22px, 3vw, 46px); }
.global-chrome-nav a { position: relative; padding: 10px 0; color: var(--chrome-ink); font: 700 10px/1 "Manrope", sans-serif; letter-spacing: .16em; text-decoration: none; }
.global-chrome-nav a::after { content: ""; position: absolute; right: 50%; bottom: 3px; left: 50%; height: 1px; background: var(--chrome-oxblood); transition: right .25s ease, left .25s ease; }
.global-chrome-nav a:hover::after, .global-chrome-nav a.active::after { right: 0; left: 0; }
.global-chrome-actions > * { transition: transform .2s ease, color .2s ease; }
.global-chrome-actions > *:hover { color: var(--chrome-oxblood) !important; transform: translateY(-2px); }
@media (max-width: 991.98px) { .global-chrome-header__inner { min-height: 64px; grid-template-columns: 1fr auto 1fr; } .global-chrome-nav { display: none; } }
```

- [ ] **Step 4: Run the contract test and PHP syntax check**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests/global_chrome_contract_test.php
& $php -l header.php
```

Expected: `PASS global chrome contract` and `No syntax errors detected in header.php`.

- [ ] **Step 5: Commit Task 1**

```powershell
git add tests/global_chrome_contract_test.php header.php css/global-chrome.css docs/superpowers/plans/2026-07-30-global-header-footer.md
git commit -m "feat(chrome): unify global header navigation"
```

### Task 2: Implement the shared editorial footer and exclusion behavior

**Files:**
- Modify: `tests/global_chrome_contract_test.php`
- Modify: `footer.php`
- Modify: `css/global-chrome.css`

**Interfaces:**
- Consumes: `$showGlobalChrome` emitted by `header.php`, existing `subscribe.php` email submission endpoint, and existing global scripts after the footer markup.
- Produces: An opt-out-aware `.global-chrome-footer` that leaves scripts and closing markup intact for Login and Register.

- [ ] **Step 1: Extend the failing contract test**

Add these assertions before the final `echo` in `tests/global_chrome_contract_test.php`:

```php
chromeAssert(str_contains($footer, 'global-chrome-footer'), 'Shared editorial footer markup is missing.');
chromeAssert(str_contains($footer, '$showGlobalChrome'), 'Footer does not honor global-chrome visibility.');
chromeAssert(str_contains($footer, '>SHOP<') && str_contains($footer, '>DISCOVER<') && str_contains($footer, '>SUPPORT<') && str_contains($footer, '>NEWSLETTER<'), 'Footer column headings are incomplete.');
chromeAssert(str_contains($footer, 'action="subscribe.php"') && str_contains($footer, 'type="email"'), 'Footer newsletter form is missing.');
chromeAssert(str_contains($footer, 'id="backToTop"'), 'Back-to-top control changed.');
$css = (string) file_get_contents($chromeCss);
chromeAssert(str_contains($css, '.global-chrome-footer__newsletter'), 'Responsive newsletter styling is missing.');
```

- [ ] **Step 2: Run the test and verify it fails**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests/global_chrome_contract_test.php
```

Expected: exits with code `1` because the existing footer does not contain `.global-chrome-footer` or the newsletter form.

- [ ] **Step 3: Implement the footer and final responsive styling**

In `footer.php`, wrap only the visual footer and back-to-top button in `if ($showGlobalChrome): ... endif;`, leaving Bootstrap, storage, page JavaScript, `</body>`, and `</html>` outside the conditional. Replace the visual footer markup with `<footer class="footer-editorial global-chrome-footer">`, retaining existing valid Shop, About/Discover, Support, social, and back-to-top links. Use headings `SHOP`, `DISCOVER`, `SUPPORT`, and `NEWSLETTER`. Add a newsletter form that posts `email` to `subscribe.php`, has an accessible email label, placeholder `Your email address`, and `JOIN` submit button. Do not add a new external dependency or modify any page-specific footer.

Append the following rules to `css/global-chrome.css`:

```css
.global-chrome-footer { margin-top: auto; padding: clamp(54px, 7vw, 96px) 0 28px; background: var(--chrome-oxblood); color: #fff7ee; }
.global-chrome-footer .footer-logo, .global-chrome-footer .footer-heading { color: #fff7ee; }
.global-chrome-footer .footer-heading { margin-bottom: 20px; font: 600 11px/1 "Manrope", sans-serif; letter-spacing: .16em; }
.global-chrome-footer .footer-link, .global-chrome-footer .social-link { color: rgba(255, 247, 238, .76); transition: color .2s ease, transform .2s ease; }
.global-chrome-footer .footer-link:hover, .global-chrome-footer .social-link:hover { color: #fff7ee; transform: translateX(3px); }
.global-chrome-footer__newsletter { display: flex; border-bottom: 1px solid rgba(255, 247, 238, .58); }
.global-chrome-footer__newsletter input { min-width: 0; flex: 1; padding: 12px 0; border: 0; outline: 0; background: transparent; color: #fff7ee; }
.global-chrome-footer__newsletter button { border: 0; background: transparent; color: #fff7ee; font: 700 10px/1 "Manrope", sans-serif; letter-spacing: .16em; }
@media (max-width: 767.98px) { .global-chrome-footer { padding-top: 48px; } .global-chrome-footer__newsletter { max-width: 360px; } }
```

- [ ] **Step 4: Run the contract test and syntax checks**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests/global_chrome_contract_test.php
& $php -l footer.php
& $php -l login.php
& $php -l register.php
```

Expected: `PASS global chrome contract` and no syntax errors in every checked PHP file.

- [ ] **Step 5: Run responsive validation and page syntax checks**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests/global_chrome_contract_test.php
& $php -l header.php
& $php -l footer.php
& $php -l index.php
& $php -l shop.php
```

Expected: the contract prints `PASS global chrome contract`; all PHP lint commands report no syntax errors.

- [ ] **Step 6: Run browser smoke checks**

Run:

```powershell
node scripts/check_user_ui.js
```

Expected: the user UI harness verifies desktop/mobile rendering, global navigation, search, counters, and no horizontal overflow. If it fails because of an unrelated external image or pre-existing product data failure, record the exact failure and do not alter unrelated functionality.

- [ ] **Step 7: Commit Task 2**

```powershell
git add tests/global_chrome_contract_test.php footer.php css/global-chrome.css
git commit -m "feat(chrome): add unified editorial footer"
```
