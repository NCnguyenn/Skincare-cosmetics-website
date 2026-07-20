# Home Main Responsive Layout Parity Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Align every section inside the Home `<main>` with the supplied mockup’s proportions, grid, and responsive rhythm without changing images, copy, behavior, header, or footer.

**Architecture:** Add one final, Home-scoped parity layer at the end of `css/home-editorial.css`, allowing it to override older duplicated declarations without restructuring the existing stylesheet. Protect the layout with a PHP CSS-contract test and a focused Puppeteer render/overflow harness at desktop, tablet, and mobile widths.

**Tech Stack:** PHP 8.3 contract tests, CSS Grid/Flexbox/custom properties/`clamp()`, Puppeteer Core with local Chrome, existing PHP built-in server.

## Global Constraints

- Change only layout and sizing rules for content inside the Home page `<main>`.
- Keep the header and footer unchanged.
- Keep all existing image files, image sources, picture sources, copy, product data, icons, links, controls, and behavior unchanged.
- Do not add, remove, reorder, or replace Home sections or UI components.
- Do not change image focal positions, cropping rules, or visual treatments; only their containing layout boxes may change size.
- Prefer targeted edits in `css/home-editorial.css`; do not modify `index.php` unless a layout hook is strictly required.
- Preserve the pre-existing uncommitted changes in `index.php`, `css/home-editorial.css`, and `images/hero_skincare_4k.jpg`.
- Before every implementation commit, inspect `git diff --cached` and do not stage the pre-existing `index.php`, hero image, or earlier CSS hunks unrelated to the appended parity layer.

## File Structure

- Create `scripts/test_home_main_responsive_layout.php`: normalized CSS contract for the parity layer and its breakpoints.
- Create `scripts/check_home_responsive_parity.js`: focused Home renderer, section metrics collector, screenshot writer, and horizontal-overflow check.
- Modify `scripts/test_homepage_editorial.php`: update the stale hero assertion to preserve the already-current hero asset without changing the page.
- Modify `scripts/test_home_editorial_commerce.php`: update the same stale hero assertion.
- Modify `css/home-editorial.css`: append the scoped responsive parity layer; do not rewrite earlier rules.

---

### Task 1: Lock the current asset and establish the shared Home sizing system

**Files:**
- Create: `scripts/test_home_main_responsive_layout.php`
- Modify: `scripts/test_homepage_editorial.php:80`
- Modify: `scripts/test_home_editorial_commerce.php:43`
- Modify: `css/home-editorial.css:3178`

**Interfaces:**
- Consumes: existing `.editorial-commerce-home .ec-home*` selectors and the current `images/hero_skincare_4k.jpg` source.
- Produces: Home-scoped custom properties `--home-content-max`, `--home-gutter`, `--home-section-space`, and `--home-heading-gap`; the CSS contract helper used by later tasks.

- [ ] **Step 1: Replace only the two stale test expectations for the already-current hero asset**

In both existing Home contract tests, replace the old asset needle with the current one:

```php
assertContains($index, 'images/hero_skincare_4k.jpg', 'Home should preserve the current hero asset.');
```

and:

```php
assertHomeEditorialContains($index, 'hero_skincare_4k.jpg', 'Hero must preserve the current responsive source.');
```

Do not edit `index.php` or any image file.

- [ ] **Step 2: Run the existing Home contracts to verify the stale assertion is resolved**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' 'scripts\test_homepage_editorial.php'
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' 'scripts\test_home_editorial_commerce.php'
```

Expected: both commands print `PASS` and exit `0`.

- [ ] **Step 3: Create the first failing parity contract**

Create `scripts/test_home_main_responsive_layout.php` with:

```php
<?php

$cssPath = dirname(__DIR__) . '/css/home-editorial.css';
if (!is_file($cssPath)) {
    fwrite(STDERR, "FAIL: Missing Home stylesheet: {$cssPath}\n");
    exit(1);
}

$css = preg_replace('/\s+/', ' ', file_get_contents($cssPath));

function assertHomeLayoutFragment(string $css, string $fragment, string $message): void {
    $normalized = preg_replace('/\s+/', ' ', trim($fragment));
    if (strpos($css, $normalized) === false) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$sharedFragments = [
    'Home main responsive parity system',
    '--home-content-max: 1440px',
    '--home-gutter: clamp(1rem, 2.2vw, 1.5rem)',
    '--home-section-space: clamp(2.75rem, 4.8vw, 4.5rem)',
    '--home-heading-gap: clamp(1.1rem, 1.8vw, 1.5rem)',
    '.editorial-commerce-home .ec-home-concern-card { min-height: 0 !important; aspect-ratio: 1.45 / 1; }',
];

foreach ($sharedFragments as $fragment) {
    assertHomeLayoutFragment($css, $fragment, "Missing shared Home parity fragment: {$fragment}");
}

echo "PASS Home main responsive layout contract\n";
```

- [ ] **Step 4: Run the new contract and confirm it fails before CSS implementation**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' 'scripts\test_home_main_responsive_layout.php'
```

Expected: `FAIL: Missing shared Home parity fragment: Home main responsive parity system`.

- [ ] **Step 5: Append the minimal shared, hero, brand-rail, and concern sizing layer**

Append this block to `css/home-editorial.css`:

```css
/* ==========================================================================
   Home main responsive parity system
   ========================================================================== */
.editorial-commerce-home .ec-home {
  --home-content-max: 1440px;
  --home-gutter: clamp(1rem, 2.2vw, 1.5rem);
  --home-section-space: clamp(2.75rem, 4.8vw, 4.5rem);
  --home-heading-gap: clamp(1.1rem, 1.8vw, 1.5rem);
}

.editorial-commerce-home .ec-home .ec-home-shell {
  width: min(calc(100% - (var(--home-gutter) * 2)), var(--home-content-max)) !important;
}

.editorial-commerce-home .ec-home-concerns,
.editorial-commerce-home .ec-best,
.editorial-commerce-home .ec-home-ritual,
.editorial-commerce-home .ec-home-ritual-guide,
.editorial-commerce-home .ec-home-community {
  padding-block: var(--home-section-space) !important;
}

.editorial-commerce-home .ec-home .ec-home-heading {
  margin-bottom: var(--home-heading-gap) !important;
}

.editorial-commerce-home .ec-home .ec-home-heading h2 {
  font-size: clamp(1.85rem, 2.8vw, 2.5rem) !important;
}

.editorial-commerce-home .ec-home-hero {
  min-height: clamp(32rem, 45vw, 43rem) !important;
  height: clamp(32rem, 45vw, 43rem) !important;
}

.editorial-commerce-home .ec-home-hero__copy {
  width: min(46%, 34rem) !important;
  padding: clamp(2.25rem, 4.5vw, 4.5rem) !important;
}

.editorial-commerce-home .ec-home-hero h1 {
  font-size: clamp(3.35rem, 5.3vw, 5.7rem) !important;
}

.editorial-commerce-home .ec-home-actions {
  margin-top: clamp(1.1rem, 2vw, 1.6rem) !important;
}

.editorial-commerce-home .ec-home-brand-rail {
  width: min(calc(100% - (var(--home-gutter) * 2)), var(--home-content-max)) !important;
  padding-block: clamp(0.8rem, 1.4vw, 1.1rem) !important;
}

.editorial-commerce-home .ec-home-concern-grid {
  gap: clamp(0.65rem, 1.1vw, 0.95rem) !important;
}

.editorial-commerce-home .ec-home-concern-card {
  min-height: 0 !important;
  aspect-ratio: 1.45 / 1;
}
```

Do not add or change any rule for image `src`, `object-fit`, `object-position`, overlays, or filters.

- [ ] **Step 6: Run Task 1 contracts**

Run all three PHP commands from Steps 2 and 4.

Expected: all print `PASS` and exit `0`.

- [ ] **Step 7: Commit only Task 1 changes**

Stage the two test expectation hunks, the new contract, and only the appended CSS parity hunk. Verify `git diff --cached` contains no `index.php`, image, or unrelated earlier CSS hunk, then commit:

```powershell
git commit -m "test: establish Home layout parity contract"
```

### Task 2: Match Best Sellers and Cover Story proportions

**Files:**
- Modify: `scripts/test_home_main_responsive_layout.php`
- Modify: `css/home-editorial.css`

**Interfaces:**
- Consumes: shared spacing properties from Task 1 and existing product/cover selectors.
- Produces: landscape product media proportions and a shell-aligned, bounded Cover Story panel.

- [ ] **Step 1: Extend the contract with Best Sellers and Cover Story requirements**

Insert before the final success output:

```php
$editorialFragments = [
    '.editorial-commerce-home .ec-best .ec-product-grid { gap: clamp(0.75rem, 1.2vw, 1.1rem) !important; }',
    'aspect-ratio: 1.18 / 1 !important',
    '.editorial-commerce-home .ec-home-cover-story { width: min(calc(100% - (var(--home-gutter) * 2)), var(--home-content-max)) !important;',
    'grid-template-columns: minmax(0, 0.78fr) minmax(0, 1.22fr) !important',
    'min-height: clamp(24rem, 36vw, 32rem) !important',
];

foreach ($editorialFragments as $fragment) {
    assertHomeLayoutFragment($css, $fragment, "Missing product/Cover Story parity fragment: {$fragment}");
}
```

- [ ] **Step 2: Run the contract and verify it fails**

Run the parity contract.

Expected: failure naming the missing Best Sellers gap fragment.

- [ ] **Step 3: Append the Best Sellers and Cover Story sizing rules**

Append:

```css
.editorial-commerce-home .ec-best .ec-product-grid {
  gap: clamp(0.75rem, 1.2vw, 1.1rem) !important;
}

.editorial-commerce-home .ec-home .ec-product-card__media {
  aspect-ratio: 1.18 / 1 !important;
}

.editorial-commerce-home .ec-home .ec-product-card__copy {
  padding-top: clamp(0.6rem, 1vw, 0.85rem) !important;
}

.editorial-commerce-home .ec-home .ec-product-card__quick-add {
  min-height: 44px !important;
  margin-top: clamp(0.65rem, 1vw, 0.9rem) !important;
}

.editorial-commerce-home .ec-home-cover-story {
  width: min(calc(100% - (var(--home-gutter) * 2)), var(--home-content-max)) !important;
  grid-template-columns: minmax(0, 0.78fr) minmax(0, 1.22fr) !important;
  min-height: clamp(24rem, 36vw, 32rem) !important;
  max-height: 32rem !important;
  margin: clamp(1rem, 2.5vw, 2rem) auto 0 !important;
}

.editorial-commerce-home .ec-home-cover-story__copy {
  padding: clamp(2rem, 4vw, 3.75rem) !important;
}

.editorial-commerce-home .ec-home-cover-story h2 {
  font-size: clamp(2.25rem, 3.8vw, 3.5rem) !important;
}

.editorial-commerce-home .ec-home-cover-story__media {
  min-height: clamp(24rem, 36vw, 32rem) !important;
  max-height: 32rem !important;
}
```

- [ ] **Step 4: Run Task 2 contract and existing Home contracts**

Expected: all three PHP scripts print `PASS`.

- [ ] **Step 5: Commit only Task 2 test and appended CSS hunks**

Verify the staged diff, then commit:

```powershell
git commit -m "style: align Home products and cover proportions"
```

### Task 3: Balance Ritual, Community, and Newsletter sections

**Files:**
- Modify: `scripts/test_home_main_responsive_layout.php`
- Modify: `css/home-editorial.css`

**Interfaces:**
- Consumes: shared section rhythm from Task 1 and existing three-card/three-step/testimonial markup.
- Produces: bounded lower-section proportions matching the supplied mockup without changing content count.

- [ ] **Step 1: Extend the parity contract for lower sections**

Add:

```php
$lowerFragments = [
    'min-height: clamp(13.5rem, 18vw, 16rem)',
    'flex-basis: clamp(38%, 41%, 42%)',
    'min-height: clamp(11.5rem, 15.5vw, 14rem) !important',
    'grid-template-columns: repeat(4, minmax(0, 1fr)) !important',
    'padding: clamp(2rem, 3vw, 3rem) clamp(1.5rem, 2.5vw, 2.5rem) !important',
    '.editorial-commerce-home .ec-home-newsletter { padding: clamp(1.75rem, 3vw, 2.75rem) 0 !important; }',
];

foreach ($lowerFragments as $fragment) {
    assertHomeLayoutFragment($css, $fragment, "Missing lower Home parity fragment: {$fragment}");
}
```

- [ ] **Step 2: Run the contract and verify it fails on the first lower-section fragment**

Expected: failure naming `min-height: clamp(13.5rem, 18vw, 16rem)`.

- [ ] **Step 3: Append lower-section sizing rules**

Append:

```css
.editorial-commerce-home .ec-ritual-card {
  min-height: clamp(13.5rem, 18vw, 16rem);
}

.editorial-commerce-home .ec-ritual-card__image-wrapper {
  flex-basis: clamp(38%, 41%, 42%);
}

.editorial-commerce-home .ec-ritual-card__content {
  padding: clamp(1.25rem, 2vw, 1.75rem) !important;
}

.editorial-commerce-home .ec-ritual-card__content h3 {
  font-size: clamp(0.72rem, 1vw, 0.95rem) !important;
}

.editorial-commerce-home .ec-ritual-card__desc {
  font-size: clamp(0.78rem, 1vw, 0.95rem) !important;
}

.editorial-commerce-home .ec-home-ritual-guide__grid.ec-ritual-three-cols {
  grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
}

.editorial-commerce-home .ec-ritual-step {
  min-height: clamp(11.5rem, 15.5vw, 14rem) !important;
  gap: clamp(1.25rem, 2vw, 2rem);
  padding: clamp(2rem, 3vw, 3rem) clamp(1.5rem, 2.5vw, 2.5rem) !important;
}

.editorial-commerce-home .ec-ritual-step__media {
  flex-basis: clamp(4.25rem, 6vw, 5.3rem);
  width: clamp(4.25rem, 6vw, 5.3rem);
  height: clamp(5rem, 7vw, 6.25rem);
}

.editorial-commerce-home .ec-ritual-step__num {
  font-size: clamp(1.9rem, 2.7vw, 2.5rem) !important;
}

.editorial-commerce-home .ec-ritual-step__title {
  font-size: clamp(0.82rem, 1.15vw, 1.1rem) !important;
}

.editorial-commerce-home .ec-ritual-step__desc {
  font-size: clamp(0.82rem, 1.05vw, 1rem) !important;
}

.editorial-commerce-home .ec-home-community__grid {
  grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
}

.editorial-commerce-home .ec-home-community__grid article {
  padding: clamp(2rem, 3vw, 3rem) clamp(1.5rem, 2.5vw, 2.5rem) !important;
}

.editorial-commerce-home .ec-home-community__grid blockquote {
  font-size: clamp(0.95rem, 1.35vw, 1.2rem) !important;
}

.editorial-commerce-home .ec-home-community__badges-col {
  padding: clamp(1.25rem, 2.2vw, 2rem) clamp(0.6rem, 1vw, 1rem) !important;
}

.editorial-commerce-home .ec-home-newsletter {
  padding: clamp(1.75rem, 3vw, 2.75rem) 0 !important;
}
```

- [ ] **Step 4: Run all PHP contracts**

Expected: all pass.

- [ ] **Step 5: Commit only Task 3 hunks**

```powershell
git commit -m "style: balance Home ritual and community sections"
```

### Task 4: Add explicit tablet/mobile protection and focused visual QA

**Files:**
- Modify: `scripts/test_home_main_responsive_layout.php`
- Create: `scripts/check_home_responsive_parity.js`
- Modify: `css/home-editorial.css`

**Interfaces:**
- Consumes: desktop parity rules from Tasks 1–3 and local `puppeteer-core`/Chrome.
- Produces: explicit `1200px`, `768–1199.98px`, and `max-width: 767.98px` behavior plus `.tmp/home-parity-*.png` evidence.

- [ ] **Step 1: Extend the contract with breakpoint requirements**

Add:

```php
$responsiveFragments = [
    '@media (min-width: 1200px)',
    '@media (min-width: 768px) and (max-width: 1199.98px)',
    '@media (max-width: 767.98px)',
    '--home-section-space: clamp(2.5rem, 4.2vw, 3.75rem)',
    '--home-section-space: 2.35rem',
    'aspect-ratio: 1.32 / 1',
];

foreach ($responsiveFragments as $fragment) {
    assertHomeLayoutFragment($css, $fragment, "Missing responsive Home parity fragment: {$fragment}");
}
```

- [ ] **Step 2: Run the contract and verify it fails on the new desktop breakpoint**

Expected: failure naming `@media (min-width: 1200px)`.

- [ ] **Step 3: Append the responsive rules**

Append:

```css
@media (min-width: 1200px) {
  .editorial-commerce-home .ec-home-concern-grid,
  .editorial-commerce-home .ec-best .ec-product-grid,
  .editorial-commerce-home .ec-best .ec-product-grid--3,
  .editorial-commerce-home .ec-best .ec-product-grid--4 {
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
  }
}

@media (min-width: 768px) and (max-width: 1199.98px) {
  .editorial-commerce-home .ec-home {
    --home-section-space: clamp(2.5rem, 4.2vw, 3.75rem);
  }

  .editorial-commerce-home .ec-home-concern-grid,
  .editorial-commerce-home .ec-best .ec-product-grid,
  .editorial-commerce-home .ec-best .ec-product-grid--3,
  .editorial-commerce-home .ec-best .ec-product-grid--4 {
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
  }

  .editorial-commerce-home .ec-home-concern-card {
    aspect-ratio: 1.32 / 1;
  }

  .editorial-commerce-home .ec-home-cover-story {
    max-height: none !important;
  }

  .editorial-commerce-home .ec-ritual-card {
    min-height: clamp(12.5rem, 24vw, 14.5rem);
  }
}

@media (max-width: 767.98px) {
  .editorial-commerce-home .ec-home {
    --home-gutter: 1rem;
    --home-section-space: 2.35rem;
    --home-heading-gap: 1rem;
  }

  .editorial-commerce-home .ec-home-hero {
    min-height: 34rem !important;
    height: 34rem !important;
  }

  .editorial-commerce-home .ec-home-hero__copy {
    width: 100% !important;
    padding: 2rem 1.15rem 2.25rem !important;
  }

  .editorial-commerce-home .ec-home-hero h1 {
    font-size: clamp(2.75rem, 14vw, 4rem) !important;
  }

  .editorial-commerce-home .ec-home-concern-card {
    aspect-ratio: 1.2 / 1;
  }

  .editorial-commerce-home .ec-home .ec-product-card__media {
    aspect-ratio: 1 / 1.08 !important;
  }

  .editorial-commerce-home .ec-home-cover-story {
    width: calc(100% - 2rem) !important;
    min-height: 0 !important;
    max-height: none !important;
  }

  .editorial-commerce-home .ec-home-cover-story__media {
    min-height: 18rem !important;
    max-height: none !important;
  }

  .editorial-commerce-home .ec-ritual-card {
    min-height: 11.5rem;
  }

  .editorial-commerce-home .ec-ritual-card__content {
    padding: 1.05rem !important;
  }

  .editorial-commerce-home .ec-ritual-card__content h3 {
    font-size: 0.68rem !important;
  }

  .editorial-commerce-home .ec-ritual-card__desc {
    font-size: 0.74rem !important;
  }

  .editorial-commerce-home .ec-ritual-card__btn {
    min-height: 44px;
    padding: 0.65rem 0.75rem !important;
    font-size: 0.6rem !important;
  }

  .editorial-commerce-home .ec-home-ritual-guide__grid.ec-ritual-three-cols,
  .editorial-commerce-home .ec-home-community__grid {
    grid-template-columns: 1fr !important;
  }

  .editorial-commerce-home .ec-ritual-step {
    min-height: 0 !important;
    gap: 1.15rem;
    padding: 1.4rem 1.15rem !important;
  }

  .editorial-commerce-home .ec-ritual-step__media {
    flex-basis: 3.75rem;
    width: 3.75rem;
    height: 4.5rem;
  }

  .editorial-commerce-home .ec-home-community__grid article {
    padding: 1.5rem 1.15rem !important;
  }

  .editorial-commerce-home .ec-home-community__grid blockquote {
    font-size: 0.95rem !important;
  }

  .editorial-commerce-home .ec-home-newsletter {
    padding: 1.75rem 0 !important;
  }
}
```

- [ ] **Step 4: Create the focused render/overflow harness**

Create `scripts/check_home_responsive_parity.js`:

```js
const puppeteer = require('puppeteer-core');
const fs = require('fs');
const path = require('path');

const baseUrl = process.env.UI_BASE_URL || 'http://127.0.0.1:8088/';
const chromePath = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const outputDir = path.join(__dirname, '..', '.tmp');
const viewports = [
  { name: 'desktop', width: 1440, height: 1000 },
  { name: 'tablet', width: 1024, height: 900 },
  { name: 'mobile', width: 390, height: 844 },
];
const selectors = [
  '.ec-home-hero',
  '.ec-home-brand-rail',
  '.ec-home-concerns',
  '.ec-best',
  '.ec-home-cover-story',
  '.ec-home-ritual',
  '.ec-home-ritual-guide',
  '.ec-home-community',
  '.ec-home-newsletter',
];

async function main() {
  fs.mkdirSync(outputDir, { recursive: true });
  const browser = await puppeteer.launch({ executablePath: chromePath, headless: true, args: ['--no-sandbox'] });
  try {
    for (const viewport of viewports) {
      const page = await browser.newPage();
      await page.setViewport({ width: viewport.width, height: viewport.height, deviceScaleFactor: 1 });
      const response = await page.goto(new URL('index.php', baseUrl).href, { waitUntil: 'networkidle0', timeout: 30000 });
      if (!response || response.status() >= 400) throw new Error(`${viewport.name}: Home returned ${response?.status()}`);
      const metrics = await page.evaluate((sectionSelectors) => {
        const missing = sectionSelectors.filter(selector => !document.querySelector(selector));
        const sections = Object.fromEntries(sectionSelectors.map((selector) => {
          const rect = document.querySelector(selector)?.getBoundingClientRect();
          return [selector, rect ? { width: Math.round(rect.width), height: Math.round(rect.height) } : null];
        }));
        return {
          missing,
          overflow: document.documentElement.scrollWidth - document.documentElement.clientWidth,
          sections,
        };
      }, selectors);
      if (metrics.missing.length) throw new Error(`${viewport.name}: missing ${metrics.missing.join(', ')}`);
      if (metrics.overflow > 2) throw new Error(`${viewport.name}: horizontal overflow ${metrics.overflow}px`);
      await page.screenshot({ path: path.join(outputDir, `home-parity-${viewport.name}.png`), fullPage: true });
      console.log(`${viewport.name}: ${JSON.stringify(metrics.sections)}`);
      await page.close();
    }
  } finally {
    await browser.close();
  }
  console.log('PASS Home responsive parity render checks');
}

main().catch((error) => {
  console.error(`FAIL: ${error.message}`);
  process.exit(1);
});
```

- [ ] **Step 5: Run all PHP contracts**

Expected: all pass.

- [ ] **Step 6: Start the approved local PHP server if it is not already running**

Use the project’s approved PHP 8.3 server command on `127.0.0.1:8088`, with session files under `D:\laragon\www\Lumenora\.tmp\sessions`.

- [ ] **Step 7: Run the focused renderer**

Run:

```powershell
$env:UI_BASE_URL='http://127.0.0.1:8088/'
$env:NODE_PATH='C:\Users\CHI NGUYEN\.cache\codex-runtimes\codex-primary-runtime\dependencies\node\node_modules'
& 'C:\Users\CHI NGUYEN\.cache\codex-runtimes\codex-primary-runtime\dependencies\node\bin\node.exe' 'scripts\check_home_responsive_parity.js'
```

Expected: metrics for `desktop`, `tablet`, and `mobile`, followed by `PASS Home responsive parity render checks`; screenshots exist at `.tmp/home-parity-desktop.png`, `.tmp/home-parity-tablet.png`, and `.tmp/home-parity-mobile.png`.

- [ ] **Step 8: Commit only responsive/test harness changes**

```powershell
git commit -m "test: verify Home responsive layout parity"
```

### Task 5: Visual comparison and final regression verification

**Files:**
- Test: `scripts/test_home_main_responsive_layout.php`
- Test: `scripts/test_homepage_editorial.php`
- Test: `scripts/test_home_editorial_commerce.php`
- Test: `scripts/check_home_responsive_parity.js`

**Interfaces:**
- Consumes: screenshots and metrics produced by Task 4.
- Produces: verified final Home layout at desktop/tablet/mobile with unchanged assets/content/functionality; any failed visual criterion returns the plan to the owning implementation task instead of introducing unreviewed ad-hoc CSS.

- [ ] **Step 1: Inspect all three screenshots**

Open `.tmp/home-parity-desktop.png`, `.tmp/home-parity-tablet.png`, and `.tmp/home-parity-mobile.png` with the image viewer. Compare the desktop image section-by-section with the supplied mockup: shell gutters, hero-to-brand proportion, concern-card landscape ratio, four-up product grid, Cover Story column ratio, Ritual card height, three-step strip, Community cell height, newsletter boundary, and overall vertical rhythm.

- [ ] **Step 2: Enforce the visual acceptance checklist**

The desktop render passes only when: all contained sections share the same left/right shell edges; concern cards are visibly landscape and equal-height; Best Sellers is four columns; Cover Story is two columns with the image panel wider than copy; The Ritual Edit is three equal horizontal split cards; The Ritual is three equal bordered steps; Community is three equal testimonial cells plus one badge cell; and no blank gap between adjacent sections exceeds either neighboring section’s content height. Tablet passes only when product/concern grids are two columns and no card copy overlaps. Mobile passes only when all content stays inside the viewport, controls remain at least 44px high, and lower sections use the compact single-column flow specified in Task 4.

If any item fails, stop Task 5 and return to the task that owns that selector: Task 1 for shell/hero/concerns, Task 2 for products/Cover Story, Task 3 for lower sections/newsletter, or Task 4 for breakpoint behavior. Add a failing fragment or metric assertion to that task’s test, change only the corresponding numeric sizing/layout declaration, rerun that task’s tests, and regenerate all three screenshots before resuming Task 5.

- [ ] **Step 3: Re-run the focused renderer after any returned task**

Expected: all three viewport runs pass with no horizontal overflow and updated screenshots replace the previous evidence.

- [ ] **Step 4: Run the complete verification set**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' 'scripts\test_home_main_responsive_layout.php'
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' 'scripts\test_homepage_editorial.php'
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' 'scripts\test_home_editorial_commerce.php'
$env:UI_BASE_URL='http://127.0.0.1:8088/'
$env:NODE_PATH='C:\Users\CHI NGUYEN\.cache\codex-runtimes\codex-primary-runtime\dependencies\node\node_modules'
& 'C:\Users\CHI NGUYEN\.cache\codex-runtimes\codex-primary-runtime\dependencies\node\bin\node.exe' 'scripts\check_home_responsive_parity.js'
```

Expected: every command prints `PASS` and exits `0`.

- [ ] **Step 5: Prove protected files/content were not changed by this implementation**

Run:

```powershell
git diff -- index.php header.php footer.php images
git diff --check
git status --short
```

Expected: the first command shows only the pre-existing `index.php` hero-source diff and pre-existing untracked hero asset, with no new implementation changes to `index.php`, `header.php`, `footer.php`, or image files; `git diff --check` is clean.

- [ ] **Step 6: Request code review before declaring completion**

Use the `requesting-code-review` skill with the spec, plan, final diff, test output, and the three screenshots. Address only valid in-scope findings, rerun the complete verification set, then use `verification-before-completion` before reporting success.
