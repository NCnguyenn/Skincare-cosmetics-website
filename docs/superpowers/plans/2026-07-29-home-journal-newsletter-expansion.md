# Home Journal and Newsletter Expansion Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Enlarge and visually fill the Home Journal and Newsletter blocks while preserving copy, interactions, responsive gutters, and full-width editorial backgrounds.

**Architecture:** Extend the existing Puppeteer geometry contract before changing production files. Add one decorative Newsletter media element in `index.php`, then update the final authoritative Home CSS rules so Journal content scales together and Newsletter becomes a three-zone desktop composition with stacked responsive fallbacks.

**Tech Stack:** PHP templates, CSS Grid, responsive CSS, Node.js, Puppeteer Core.

## Global Constraints

- Preserve Home gutters: 32px desktop, 20px tablet, 16px mobile.
- Preserve all existing copy, links, subscription behavior, section order, Header, Footer, Shop All, product data, and interactions.
- No horizontal overflow, clipped text, broken images, or Journal title/list overlap.
- Reuse `images/blog/blog_hydration_1783691982659.png` as a decorative image with `alt=""`.

---

### Task 1: Add the closing-block geometry regression

**Files:**
- Modify: `scripts/check_home_container_alignment.js`
- Test: `scripts/check_home_container_alignment.js`

**Interfaces:**
- Consumes: `.ec-home-journal`, `.ec-home-journal__feature img`, `.ec-home-journal__list img`, `.ec-home-newsletter`, and `.ec-home-newsletter__media img` DOM elements.
- Produces: `editorialBlocks` metrics used by desktop size assertions and the existing image/overflow checks.

- [ ] **Step 1: Write the failing browser assertions**

Collect bounding rectangles for the Journal section, featured image, first supporting image, Newsletter section, and decorative Newsletter image. At the 1440px desktop viewport assert Journal height is at least 500px, featured image height is at least 330px, supporting image width is at least 160px, Newsletter height is at least 220px, and the decorative image exists.

- [ ] **Step 2: Run the test to verify it fails**

Run: `node scripts/check_home_container_alignment.js`

Expected: FAIL because the current Journal is about 421px high, the Newsletter about 103px high, and `.ec-home-newsletter__media img` does not exist.

- [ ] **Step 3: Keep the existing responsive guards**

Retain the 1920, 1440, 1280, 1024, 768, and 390 viewport loop, container-edge checks, broken-image check, horizontal-overflow check, full-bleed check, and mobile Journal overlap assertion.

### Task 2: Add Newsletter editorial media

**Files:**
- Modify: `index.php:277-293`
- Test: `scripts/test_homepage_editorial.php`

**Interfaces:**
- Consumes: existing `images/blog/blog_hydration_1783691982659.png` asset.
- Produces: `.ec-home-newsletter__media` containing a lazy-loaded decorative image.

- [ ] **Step 1: Extend the Newsletter markup**

After the existing form/status wrapper, add:

```html
<div class="ec-home-newsletter__media" aria-hidden="true">
  <img src="images/blog/blog_hydration_1783691982659.png" alt="" width="1024" height="1024" loading="lazy" decoding="async">
</div>
```

- [ ] **Step 2: Preserve semantics and behavior**

Do not change the heading id, visible copy, label, input attributes, form action/method, button text, or status region.

### Task 3: Scale and fill Journal and Newsletter

**Files:**
- Modify: `css/home-editorial.css:4366-4418`
- Modify: `css/home-editorial.css:5745-5873`
- Modify: `css/home-editorial.css:5954-6021`
- Modify: `css/home-editorial.css:6110-6116`
- Test: `scripts/check_home_container_alignment.js`

**Interfaces:**
- Consumes: the existing `.ec-home-shell` width tokens and new `.ec-home-newsletter__media` markup.
- Produces: enlarged Journal geometry and a desktop three-zone Newsletter with tablet/mobile stacking.

- [ ] **Step 1: Enlarge the Journal composition**

Increase desktop Journal padding to roughly 64px/72px, use a taller featured-image ratio around `16 / 8.2`, increase the side thumbnail column from 130px to about 180px, increase supporting title text to about 17px, and distribute the two side articles vertically. Keep the existing single-column breakpoint and use smaller mobile image ratios.

- [ ] **Step 2: Build the Newsletter three-zone layout**

Increase Newsletter desktop padding to about 48–56px and define three columns for copy, form, and media. Size the portrait panel to at least 200px high, crop with `object-fit: cover`, and apply an oxblood overlay/blend treatment. Increase the heading, description, form, input, and button proportionally.

- [ ] **Step 3: Add tablet and mobile fallbacks**

Below 992px, stack copy and form and render media as a wide 160–180px strip. Below 768px, retain the 16px shell gutter, keep the form controls within the viewport, and use a shorter 130–150px image strip.

- [ ] **Step 4: Run browser checks to verify green**

Run: `node scripts/check_home_container_alignment.js`

Expected: PASS for all six viewports with the new desktop size thresholds, no overflow, no broken images, and no Journal overlap.

### Task 4: Full verification and visual review

**Files:**
- Verify: `css/home-editorial.css`
- Verify: `index.php`
- Verify: `scripts/check_home_container_alignment.js`

- [ ] **Step 1: Run PHP contracts**

Run all `scripts/test_home*.php` plus `scripts/test_shop_full_edit.php` using Laragon PHP 8.3. Expected: every contract prints `PASS`.

- [ ] **Step 2: Run browser regression suite**

Run `scripts/check_home_container_alignment.js`, `scripts/check_header_unchanged.js`, and `scripts/check_home_responsive_parity.js`. Expected: all print `PASS`.

- [ ] **Step 3: Capture screenshots**

Set `UI_OUTPUT_DIR=C:\tmp\lumenora-home-editorial-expanded` and capture 1440px desktop and 390px mobile Home screenshots.

- [ ] **Step 4: Inspect and lint the change**

Visually verify the two blocks have balanced density and readable text. Run `git diff --check`; expected exit code 0.
