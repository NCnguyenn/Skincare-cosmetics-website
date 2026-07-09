# Quiet Art Magazine Home Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Upgrade the Lumenora homepage into the approved Quiet Art Magazine experience.

**Architecture:** Keep the PHP ecommerce flow intact while replacing homepage composition and styling. `index.php` owns homepage editorial arrays and markup, `css/custom.css` owns the visual system, existing cart/wishlist JavaScript remains the behavior layer, and generated/editorial images live in `images/Editorial/`.

**Tech Stack:** PHP 8.3 via Laragon, Bootstrap 5 grid utilities, FontAwesome icons, custom CSS, existing local storage cart/wishlist JavaScript, PHP script-level tests.

## Global Constraints

- The page should feel minimal, refined, and artistic while still making products easy to discover and buy.
- Treat the homepage as a digital magazine issue, not a marketing landing page.
- Use fewer, larger visual moments instead of many small decorative cards.
- Keep all visible brand signals aligned with Lumenora.
- Product names, prices, and primary actions must be available as real text, not only baked into images.
- Avoid changing cart, wishlist, checkout, or product detail behavior as part of this homepage redesign.
- No visible homepage image or copy should say `GlowCare`, `GLOW`, `THE FACE SHOP`, or unrelated product-brand text.
- Remove or reduce continuous marquee/runway motion on the homepage because the approved direction is quiet and minimal.
- Do not redesign the entire shop, product page, cart, checkout, or account flow.

---

## File Structure

- Modify `scripts/test_homepage_editorial.php`: assert the homepage has Quiet Art Magazine sections, brand-safe copy, and no old runway/card language in the rendered HTML.
- Modify `index.php`: replace the current homepage section composition with Cover Ritual Hero, Objects of Light, The Ritual Edit, Editor's Selection, and Lumenora Letter.
- Modify `css/custom.css`: add the Quiet Art Magazine visual system and override/remove the loud card/runway homepage styling for the new classes.
- Create or replace project-bound editorial assets under `images/Editorial/`: `quiet-cover.png`, `objects-of-light.png`, and `ritual-edit.png`.

---

### Task 1: Homepage Editorial Contract Test

**Files:**
- Modify: `scripts/test_homepage_editorial.php`

**Interfaces:**
- Consumes: rendered output from `index.php`.
- Produces: a command-line PHP test that exits non-zero if the homepage misses required editorial sections or includes banned visible brand text.

- [ ] **Step 1: Write the failing test**

Replace or extend `scripts/test_homepage_editorial.php` so it renders `index.php` and asserts:

```php
$required = [
    'The Quiet Ritual Issue',
    'Skin, edited with light.',
    'Objects of Light',
    'The Ritual Edit',
    "Editor's Selection",
    'The Lumenora Letter',
    'quiet-cover.png',
    'objects-of-light.png',
    'ritual-edit.png',
];

$banned = [
    'Best Sellers in motion',
    'Rotating edit',
    'runway-marquee',
    'THE FACE SHOP',
    'Papa Recipe',
    'GlowCare Client-Side',
];
```

- [ ] **Step 2: Run test to verify it fails**

Run: `D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_homepage_editorial.php`

Expected: FAIL because the current homepage still includes the old runway language and does not include all Quiet Art Magazine sections/assets.

- [ ] **Step 3: Keep the test as the acceptance contract**

Do not loosen the assertions unless a required string is replaced by an approved equivalent from the design spec.

---

### Task 2: Editorial Asset Set

**Files:**
- Create: `images/Editorial/quiet-cover.png`
- Create: `images/Editorial/objects-of-light.png`
- Create: `images/Editorial/ritual-edit.png`

**Interfaces:**
- Produces: three image paths referenced by `index.php`.

- [ ] **Step 1: Generate or prepare brand-safe assets**

Create three Lumenora-specific editorial images:

```text
quiet-cover.png: a quiet luxury skincare magazine cover scene, model holding a minimal premium Lumenora bottle, warm ivory background, soft natural light, no readable third-party brand text.

objects-of-light.png: still-life arrangement of minimal skincare bottles and jars on ivory stone/glass/fabric, art magazine lighting, no readable third-party brand text.

ritual-edit.png: model applying or holding a minimal skincare product in a calm morning setting, warm light, no readable third-party brand text.
```

- [ ] **Step 2: Inspect the assets**

Use `view_image` for each asset. Confirm the image does not visibly contain `GLOW`, `THE FACE SHOP`, `Papa Recipe`, or `GlowCare`.

---

### Task 3: Quiet Art Magazine Markup

**Files:**
- Modify: `index.php`

**Interfaces:**
- Consumes: `$bestSellers`, `$newArrivals`, existing product data, and editorial asset paths.
- Produces: homepage markup using classes consumed by Task 4 CSS and preserving `data-action="add-cart"` / `data-action="toggle-wish"` for homepage product actions.

- [ ] **Step 1: Implement the section arrays**

At the top of `index.php`, define arrays for:

```php
$ritualSteps = [
  ['step' => '01', 'name' => 'Cleanse', 'copy' => 'Begin with a soft reset.', 'href' => 'shop.php?type=cleansers'],
  ['step' => '02', 'name' => 'Treat', 'copy' => 'Layer quiet actives with restraint.', 'href' => 'shop.php?type=serums'],
  ['step' => '03', 'name' => 'Seal', 'copy' => 'Hold moisture with a polished finish.', 'href' => 'shop.php?type=moisturizers'],
  ['step' => '04', 'name' => 'Protect', 'copy' => 'Finish with light made wearable.', 'href' => 'shop.php?type=sunscreens'],
];
```

- [ ] **Step 2: Replace old homepage sections**

Replace the current hero, category cards, bestseller runway, ritual atelier, philosophy, spotlight, arrivals, and newsletter blocks with:

```html
<section class="qam-hero">...</section>
<section class="qam-objects">...</section>
<section class="qam-ritual">...</section>
<section class="qam-selection">...</section>
<section class="qam-letter">...</section>
```

- [ ] **Step 3: Preserve commerce controls**

For featured products, keep buttons with:

```html
data-action="add-cart"
data-action="toggle-wish"
data-id="..."
data-name="..."
data-price="..."
data-image="..."
```

- [ ] **Step 4: Run the homepage contract test**

Run: `D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_homepage_editorial.php`

Expected after Task 3 and Task 4: PASS.

---

### Task 4: Quiet Art Magazine CSS

**Files:**
- Modify: `css/custom.css`

**Interfaces:**
- Consumes: `.qam-*` classes from Task 3.
- Produces: desktop and mobile styling that reads as Quiet Art Magazine.

- [ ] **Step 1: Add Quiet Art Magazine styles**

Add styles for:

```css
.qam-home
.qam-hero
.qam-cover
.qam-hero-copy
.qam-objects
.qam-object-grid
.qam-product-frame
.qam-ritual
.qam-ritual-grid
.qam-selection
.qam-letter
```

- [ ] **Step 2: Remove loud homepage motion**

Ensure the new homepage does not use `.bestseller-runway`, `.runway-marquee`, or continuous product marquee markup.

- [ ] **Step 3: Add responsive rules**

At mobile widths, stack hero text and image, preserve image aspect ratios, and ensure buttons/captions fit.

---

### Task 5: Verification

**Files:**
- Verify: `index.php`
- Verify: `css/custom.css`
- Verify: `scripts/test_homepage_editorial.php`

**Interfaces:**
- Consumes: completed homepage implementation.
- Produces: evidence that the homepage renders and satisfies the design contract.

- [ ] **Step 1: Run PHP syntax checks**

Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l index.php
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l scripts\test_homepage_editorial.php
```

Expected: `No syntax errors detected`.

- [ ] **Step 2: Run homepage contract test**

Run: `D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_homepage_editorial.php`

Expected: PASS.

- [ ] **Step 3: Start local server and check HTTP 200**

Run the approved PHP server command on port `8088`, then:

```powershell
Invoke-WebRequest -UseBasicParsing -Uri 'http://127.0.0.1:8088/index.php' | Select-Object -ExpandProperty StatusCode
```

Expected: `200`.

- [ ] **Step 4: Inspect rendered visual output**

Open or screenshot the homepage. Confirm:

```text
First viewport reads as Lumenora.
Hero is quiet and editorial, not a heavy card.
Products remain discoverable with names, prices, and actions.
No obvious third-party brand labels are visible in the homepage composition.
Mobile layout does not overlap text and images.
```
