# Home Beauty Quiz Copy Readability Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Improve the Beauty Quiz panel's right-hand copy readability and guarantee white text on the dark CTA without changing the image or two-column desktop composition.

**Architecture:** Keep the existing `index.php` markup and add a final, narrowly scoped CSS authority block in `css/home-editorial.css`. Extend the existing homepage contract test to assert the new selector-specific typography and contrast declarations, then run the current responsive render check to catch clipping or overflow.

**Tech Stack:** PHP templates, CSS, PHP contract tests, Node.js/Puppeteer responsive checks.

## Global Constraints

- Preserve the existing `.ec-home-quiz-panel` markup, copy, image asset, CTA destination, and section order.
- Limit production styling changes to `.ec-home-quiz-panel__copy`, its heading/paragraph/list, and its ink CTA.
- Use the existing Cormorant Garamond and Manrope font stack already loaded by `header.php`.
- Do not stage or modify unrelated pre-existing working-tree changes.

---

### Task 1: Add a failing Beauty Quiz readability contract

**Files:**
- Modify: `scripts/test_homepage_editorial.php`
- Test: `scripts/test_homepage_editorial.php`

**Interfaces:**
- Consumes: The existing `$css` string loaded from `css/home-editorial.css`.
- Produces: Selector-scoped assertions for the quiz paragraph, benefit list, ink CTA, and mobile copy sizing.

- [ ] **Step 1: Add a selector-scoped CSS assertion helper**

Add this helper after `assertHomeOrder` so declarations are verified inside the intended CSS rule instead of matching unrelated global rules:

```php
function assertHomeCssRule(string $css, string $selector, array $declarations, string $message): void {
    $selectorPattern = preg_quote($selector, '/');
    $declarationLookaheads = '';
    foreach ($declarations as $declaration) {
        $declarationLookaheads .= '(?=[^}]*' . preg_quote($declaration, '/') . ')';
    }

    if (!preg_match('/' . $selectorPattern . '\\s*(?:,[^{]+)?\\{' . $declarationLookaheads . '[^}]*\\}/s', $css)) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}
```

- [ ] **Step 2: Add assertions for the desired final CSS rules**

Add these assertions after the existing `$css` selector loop:

```php
assertHomeCssRule(
    $css,
    '.editorial-commerce-home .ec-home-quiz-panel__copy > p:not(.ec-home-kicker)',
    [
        'color: var(--home-ink);',
        'font: 500 1rem/1.65 "Manrope", Arial, sans-serif;',
    ],
    'Quiz supporting copy must use readable, high-contrast UI typography.'
);
assertHomeCssRule(
    $css,
    '.editorial-commerce-home .ec-home-quiz-panel__copy ul',
    [
        'color: var(--home-ink);',
        'font: 500 0.9rem/1.55 "Manrope", Arial, sans-serif;',
    ],
    'Quiz benefit list must use readable, high-contrast UI typography.'
);
assertHomeCssRule(
    $css,
    '.editorial-commerce-home .ec-home-quiz-panel__copy .ec-home-button--ink',
    [
        'background: var(--home-ink);',
        'color: var(--home-paper) !important;',
    ],
    'Quiz ink CTA must keep a dark background with white text.'
);
assertHomeCssRule(
    $css,
    '.editorial-commerce-home .ec-home .ec-home-quiz-panel__copy',
    [
        'height: auto !important;',
        'padding: 32px 22px 40px !important;',
    ],
    'Mobile quiz copy must grow with the larger content instead of clipping.'
);
```

- [ ] **Step 3: Run the focused contract and verify the expected failure**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_homepage_editorial.php
```

Expected: `FAIL: Quiz supporting copy must use readable, high-contrast UI typography.` because the production CSS has not been changed yet.

### Task 2: Add the minimal final CSS authority override

**Files:**
- Modify: `css/home-editorial.css`

**Interfaces:**
- Consumes: Existing `.ec-home-quiz-panel` markup and home design tokens.
- Produces: Larger, darker quiz copy and a white-on-ink CTA while preserving desktop layout and preventing mobile clipping.

- [ ] **Step 1: Add the desktop/tablet typography override at the end of the stylesheet**

Append this block after the existing `Editorial block scale authority` rules:

```css
/* Beauty Quiz copy readability authority */
.editorial-commerce-home .ec-home-quiz-panel h2 {
  font-size: clamp(2.5rem, 4.2vw, 4rem);
  line-height: .95;
}

.editorial-commerce-home .ec-home-quiz-panel__copy > p:not(.ec-home-kicker) {
  max-width: 34rem;
  margin: 1rem 0 1.75rem;
  color: var(--home-ink);
  font: 500 1rem/1.65 "Manrope", Arial, sans-serif;
}

.editorial-commerce-home .ec-home-quiz-panel__copy ul {
  gap: .75rem;
  margin-bottom: 1.75rem;
  color: var(--home-ink);
  font: 500 .9rem/1.55 "Manrope", Arial, sans-serif;
}

.editorial-commerce-home .ec-home-quiz-panel__copy li::before {
  margin-right: .65rem;
  color: var(--home-oxblood);
}

.editorial-commerce-home .ec-home-quiz-panel__copy .ec-home-button--ink,
.editorial-commerce-home .ec-home-quiz-panel__copy .ec-home-button--ink:hover,
.editorial-commerce-home .ec-home-quiz-panel__copy .ec-home-button--ink:focus-visible {
  border-color: var(--home-ink);
  background: var(--home-ink);
  color: var(--home-paper) !important;
}
```

- [ ] **Step 2: Add the mobile overflow-safe override**

Append this media query after the block above:

```css
@media (max-width: 767.98px) {
  .editorial-commerce-home .ec-home .ec-home-quiz-panel {
    height: auto !important;
    min-height: 0 !important;
  }

  .editorial-commerce-home .ec-home .ec-home-quiz-panel__media {
    height: 250px !important;
    min-height: 250px !important;
  }

  .editorial-commerce-home .ec-home .ec-home-quiz-panel__copy {
    height: auto !important;
    min-height: 0 !important;
    padding: 32px 22px 40px !important;
  }
}
```

- [ ] **Step 3: Run the focused contract and verify it passes**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_homepage_editorial.php
```

Expected: `PASS Ivory Clinical Home contract`.

### Task 3: Run responsive verification and inspect the scoped diff

**Files:**
- Verify: `scripts/check_home_responsive_parity.js`
- Verify: `index.php`
- Verify: `scripts/test_homepage_editorial.php`
- Verify: `css/home-editorial.css`

**Interfaces:**
- Consumes: The updated CSS and existing local Laragon HTTP runtime.
- Produces: Fresh responsive metrics and screenshots for desktop, tablet, and mobile.

- [ ] **Step 1: Locate the available Node and Chrome runtimes**

Run:

```powershell
Get-Command node -ErrorAction SilentlyContinue
Get-ChildItem -LiteralPath 'C:\Program Files\Google\Chrome\Application\chrome.exe' -ErrorAction SilentlyContinue
```

- [ ] **Step 2: Run the existing responsive parity check**

If the runtimes are available and the local site responds at the script default URL, run:

```powershell
node scripts/check_home_responsive_parity.js
```

Expected: desktop, tablet, and mobile metrics print with no missing sections, no unloaded images, no horizontal overflow, and `PASS Home responsive parity render checks`.

If the default URL is unavailable, start/use the existing Laragon site URL without changing application code, then rerun with `UI_BASE_URL` set to that URL.

- [ ] **Step 3: Inspect the final diff and status**

Run:

```powershell
git diff --check -- css/home-editorial.css scripts/test_homepage_editorial.php
git diff -- css/home-editorial.css scripts/test_homepage_editorial.php
git status --short
```

Expected: only the focused CSS/test changes are introduced by this task; unrelated pre-existing files remain untouched and unstaged.

- [ ] **Step 4: Run the focused contract one final time before handoff**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_homepage_editorial.php
```

Expected: `PASS Ivory Clinical Home contract`.
