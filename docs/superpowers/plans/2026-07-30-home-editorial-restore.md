# Home Editorial Restore Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Restore the previously approved responsive Home editorial implementation from `stash@{0}` without changing Header, Shop All, images, or Profile work.

**Architecture:** Restore the saved Home markup and cascade together so the Brand rail, marquee, container system, and Compositions grid remain compatible. Restore the matching contract and browser checks first to provide a red-to-green safety net, then restore the two production files from the same saved revision.

**Tech Stack:** PHP templates, CSS media queries, Puppeteer Core browser checks, PHP contract scripts, Git stash.

## Global Constraints

- Restore only `index.php`, `css/home-editorial.css`, and the five specified Home/QA scripts from `stash@{0}`.
- Never restore `images/Bodycare/Body-Lotion-Lavender-Patchouli/Body-Lotion-Lavender-Patchouli-3.png` from the stash.
- Keep Header, Shop All, product data, all product images, and Profile work unchanged.
- Maintain responsive gutters of 32px desktop, 20px tablet, and 16px mobile.

---

### Task 1: Restore regression contracts before production files

**Files:**

- Modify: `scripts/check_home_container_alignment.js`
- Modify: `scripts/check_home_responsive_parity.js`
- Modify: `scripts/check_user_ui.js`
- Modify: `scripts/test_home_editorial_commerce.php`
- Modify: `scripts/test_homepage_editorial.php`

**Interfaces:**

- Consumes: saved versions of these files from `refs/stash@{0}`.
- Produces: checks for Hero → Brand → Categories order, marquee accessibility, Compositions geometry, image-load stability, and PHP section order.

- [ ] **Step 1: Restore the failing Home contracts from the saved revision**

```powershell
git restore --source='refs/stash@{0}' -- scripts/check_home_container_alignment.js scripts/check_home_responsive_parity.js scripts/check_user_ui.js scripts/test_home_editorial_commerce.php scripts/test_homepage_editorial.php
```

- [ ] **Step 2: Verify the contracts fail against the current Home implementation**

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php scripts/test_homepage_editorial.php
$env:UI_BASE_URL = 'http://Lumenora.test/'
node scripts/check_home_container_alignment.js
```

Expected: at least one command fails because the current Home does not have the saved Hero → Brand → Categories structure and brand marquee.

### Task 2: Restore Home markup and responsive cascade

**Files:**

- Modify: `index.php`
- Modify: `css/home-editorial.css`

**Interfaces:**

- Consumes: restored checks from Task 1.
- Produces: Home markup and CSS that satisfy the restored contracts at desktop, tablet, and mobile widths.

- [ ] **Step 1: Restore the two production files from the same saved revision**

```powershell
git restore --source='refs/stash@{0}' -- index.php css/home-editorial.css
```

- [ ] **Step 2: Verify the restored Home contracts pass**

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php scripts/test_homepage_editorial.php
& $php scripts/test_home_editorial_commerce.php
$env:UI_BASE_URL = 'http://Lumenora.test/'
node scripts/check_home_container_alignment.js
```

Expected: all commands pass; the browser check reports no horizontal overflow and validates the brand sequence and Compositions bounds.

### Task 3: Run protected-area regression checks and create evidence

**Files:**

- Verify: `index.php`
- Verify: `css/home-editorial.css`
- Verify: `shop.php`
- Verify: `partials/header.php`

**Interfaces:**

- Consumes: restored production files and QA checks.
- Produces: passing PHP/browser evidence and desktop/mobile screenshots for handoff.

- [ ] **Step 1: Run PHP contracts including Shop All**

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
$tests = @('scripts/test_homepage_editorial.php','scripts/test_home_catalog.php','scripts/test_home_editorial_commerce.php','scripts/test_home_interactions.php','scripts/test_home_main_responsive_layout.php','scripts/test_shop_full_edit.php')
foreach ($test in $tests) { & $php $test; if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE } }
```

Expected: six PASS lines.

- [ ] **Step 2: Run browser checks and capture screenshots**

```powershell
$env:UI_BASE_URL = 'http://Lumenora.test/'
$env:UI_OUTPUT_DIR = 'C:\tmp\lumenora-home-editorial-restore'
node scripts/check_home_container_alignment.js
node scripts/check_home_responsive_parity.js
node scripts/check_header_unchanged.js
node scripts/check_home_layout.js
```

Expected: all checks pass. The output directory contains desktop and mobile Home screenshots.

- [ ] **Step 3: Confirm only the allowed source files differ from HEAD**

```powershell
git diff --check
git status --short
```

Expected: no whitespace errors; unrelated Profile files and product images are untouched.

- [ ] **Step 4: Commit only the restored Home files**

```powershell
git add -- index.php css/home-editorial.css scripts/check_home_container_alignment.js scripts/check_home_responsive_parity.js scripts/check_user_ui.js scripts/test_home_editorial_commerce.php scripts/test_homepage_editorial.php
git commit -m "fix(home): restore responsive editorial layout"
```

