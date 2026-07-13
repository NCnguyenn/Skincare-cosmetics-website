# Summer Suncare Event Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace Home's generic summer sale with a Vietnamese sunscreen event that promotes the three real sunscreen products using their original product imagery.

**Architecture:** The Home template owns the offer data and accessible event markup. `custom.css` supplies the responsive visual composition: a generated editorial background behind unaltered packshots and HTML copy, so product labels are never generated into a banner image. A focused PHP contract test protects the product selection, promotion wording, and page hooks.

**Tech Stack:** PHP 8, static JSON product catalog, semantic HTML, CSS, PHP CLI contract tests.

## Global Constraints

- Use exactly Beauty of Joseon Relief Sun, Invisible Fluid Sunscreen, and Dr.G Bright Toning Up Tinted Sunscreen.
- Apply a uniform 20% sale to all three event products.
- Keep sales copy and CTA as live HTML, not rasterized text.
- Use original project packshots; do not recreate labels with AI.
- Preserve unrelated working-tree changes.

---

### Task 1: Protect the summer event contract

**Files:**
- Create: `tests/summer_suncare_event_test.php`
- Test: `tests/summer_suncare_event_test.php`

**Interfaces:**
- Consumes: `index.php` source.
- Produces: a zero-exit PHP CLI check asserting the event product IDs, promotion wording, and visual hooks.

- [ ] **Step 1: Write the failing test**

```php
<?php
declare(strict_types=1);

$index = file_get_contents(__DIR__ . '/../index.php');
if ($index === false || !str_contains($index, 'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics')) {
    fwrite(STDERR, "FAIL: Home must promote Beauty of Joseon in the summer event.\n");
    exit(1);
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php tests/summer_suncare_event_test.php`

Expected: `FAIL: Home must promote Beauty of Joseon in the summer event.`

- [ ] **Step 3: Write minimal implementation**

```php
$saleProductIds = [
  'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics',
  'Invisible-Shield-Daily-UV-Sunscreen-SPF-50',
  'Tone-Up-Glow-Sunscreen-SPF-45',
];
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php tests/summer_suncare_event_test.php`

Expected: `PASS: summer suncare event contract is intact`

### Task 2: Build the Home event hero and promotion selection

**Files:**
- Modify: `index.php`
- Test: `tests/summer_suncare_event_test.php`

**Interfaces:**
- Consumes: `$saleProducts`, `qamSaleDetail()`, original image paths stored in products.
- Produces: `.qam-suncare-event`, `.qam-suncare-stage`, and three `.qam-suncare-product` packshot elements.

- [ ] **Step 1: Write the failing source-contract assertions**

```php
assertSummerEvent(
    str_contains($index, 'Chống nắng mỗi ngày')
        && str_contains($index, 'Giảm 20% kem chống nắng')
        && str_contains($index, 'qam-suncare-event'),
    'Home must expose the Vietnamese sunscreen event copy and event hook.'
);
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php tests/summer_suncare_event_test.php`

Expected: FAIL citing the missing event copy or hook.

- [ ] **Step 3: Implement the event section**

```php
<section class="qam-suncare-event reveal" aria-labelledby="qam-suncare-event-title">
  <div class="qam-suncare-event-copy">
    <p class="qam-suncare-event-kicker">Summer Suncare Event</p>
    <h2 id="qam-suncare-event-title">Chống nắng mỗi ngày</h2>
    <p>Giảm 20% kem chống nắng cho một mùa hè nhẹ tênh trên da.</p>
    <a href="shop.php?category=suncare" class="qam-suncare-event-cta">Khám phá ngay</a>
  </div>
</section>
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php tests/summer_suncare_event_test.php`

Expected: `PASS: summer suncare event contract is intact`

### Task 3: Add responsive editorial presentation styles

**Files:**
- Modify: `css/custom.css`
- Test: `tests/summer_suncare_event_test.php`

**Interfaces:**
- Consumes: the event classes from Task 2 and the background image `images/Editorial/summer-suncare-event-background.png`.
- Produces: a desktop composition with copy on the left and three genuine packshots on the right; a stacked mobile composition.

- [ ] **Step 1: Write the failing CSS-hook assertion**

```php
$css = file_get_contents(__DIR__ . '/../css/custom.css');
assertSummerEvent(
    $css !== false && str_contains($css, '.qam-suncare-event'),
    'Summer event requires dedicated responsive styles.'
);
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php tests/summer_suncare_event_test.php`

Expected: FAIL citing missing responsive styles.

- [ ] **Step 3: Implement the CSS layout**

```css
.qam-suncare-event { background: url('../images/Editorial/summer-suncare-event-background.png') center / cover no-repeat; }
.qam-suncare-event-products { position: relative; }
@media (max-width: 720px) { .qam-suncare-event { grid-template-columns: 1fr; } }
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php tests/summer_suncare_event_test.php`

Expected: `PASS: summer suncare event contract is intact`

### Task 4: Validate the rendered page and regression suite

**Files:**
- Test: `tests/summer_suncare_event_test.php`, existing `tests/*.php`

**Interfaces:**
- Consumes: complete Home template and stylesheet.
- Produces: verified PHP syntax, focused contract coverage, and project regression evidence.

- [ ] **Step 1: Run syntax and focused contract tests**

Run: `php -l index.php; php tests/summer_suncare_event_test.php`

Expected: no PHP syntax errors and `PASS: summer suncare event contract is intact`.

- [ ] **Step 2: Run all PHP tests**

Run: `Get-ChildItem tests -Filter '*_test.php' | ForEach-Object { php $_.FullName; if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE } }`

Expected: every test emits `PASS` and the command exits `0`.

- [ ] **Step 3: Inspect the Home page at desktop and mobile widths**

Run: use the existing local PHP server and browser screenshots at desktop and 390px wide.

Expected: the event copy is readable, genuine product labels are not cropped, and the mobile layout retains a tappable CTA.
