# Home Editorial Polish Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Apply the approved editorial polish to the Lumenora home page without changing the existing content flow, then verify product card sizing and layout stability.

**Architecture:** Keep the current PHP-rendered home page structure and add small reusable helper markup for editorial dividers, ratings, quick view triggers, and optimized image elements. Extend the existing `qam-*` CSS system and vanilla JavaScript initializers rather than introducing new dependencies.

**Tech Stack:** PHP 8.3, Bootstrap 5, Vanilla CSS, Vanilla JS, FontAwesome, Playwright via the bundled Node runtime for visual layout checks.

## Global Constraints

- Header and footer stay unchanged.
- Content flow stays unchanged: hero, why, sale, best sellers, products, ritual, reviews, newsletter.
- Product data already includes `rating` and `reviews`; implementation renders those fields instead of inventing new catalog data.
- Quick view must close via backdrop click, close button, and Escape, and must lock body scroll while open.
- Motion effects must respect `prefers-reduced-motion: reduce`.
- Product cards must keep equal width within each grid/conveyor context at desktop, tablet, and mobile viewports.

---

### Task 1: Update Contract Tests First

**Files:**
- Modify: `scripts/test_homepage_editorial.php`
- Create: `scripts/check_home_layout.js`

**Interfaces:**
- Consumes: `index.php`, `css/custom.css`, `js/main.js`, `products.json`
- Produces: contract checks for editorial markup plus a browser layout checker for product card dimensions and overflow.

- [ ] Add assertions for folio strips, pull quote, `<picture>` WebP sources, rating markup, quick view markup, conveyor toggle, and no old emoji sale tags.
- [ ] Add a Playwright script that visits the local PHP server, checks desktop/tablet/mobile viewport widths, verifies no horizontal overflow, and confirms card widths/heights are consistent within visible product groups.
- [ ] Run the contract test and confirm it fails because the new editorial hooks are not implemented yet.

### Task 2: Polish Home Markup

**Files:**
- Modify: `index.php`

**Interfaces:**
- Consumes: product arrays already loaded from `products.json`
- Produces: home page markup with editorial separators, rating rows, quick view triggers, optimized images, and conveyor controls.

- [ ] Add lightweight helper functions for rating text and quick view data attributes.
- [ ] Wrap hero, sale, and ritual editorial images in `<picture>` with WebP sources and correct loading priority.
- [ ] Replace sale banner emoji tags with text chips and update the banner CTA copy.
- [ ] Insert a restrained set of folio strips and the pull quote without reordering sections.
- [ ] Render rating rows and quick view buttons on sale, best seller, and preview product cards.
- [ ] Add a single quick view modal shell near the end of the home main content.

### Task 3: Add CSS Polish

**Files:**
- Modify: `css/custom.css`

**Interfaces:**
- Consumes: new `qam-*` classes from `index.php`
- Produces: editorial strip, pull quote, card rating, quick view overlay/modal, conveyor toggle, mobile refinements, and reduced-motion behavior.

- [ ] Add styles for folio strips, pull quote, sale chips, card ratings, quick view overlay/modal, conveyor toggle, and equal-height product cards.
- [ ] Move the late `.qam-hero` background override into the original hero rule and remove the redundant `!important` override.
- [ ] Tighten mobile card grids so product cards become full-width within their container instead of being constrained to `280px`.

### Task 4: Add JavaScript Behavior

**Files:**
- Modify: `js/main.js`

**Interfaces:**
- Consumes: `data-qv-*` attributes, `.qam-qv-modal`, `.qam-conveyor-toggle`, `.qam-hero-media`
- Produces: quick view modal behavior, conveyor pause/play toggle, and reduced-motion-aware hero parallax.

- [ ] Initialize quick view buttons with modal rendering, cart handoff, focus restoration, Escape close, backdrop close, and scroll lock.
- [ ] Initialize the conveyor toggle and persist its paused state during user interaction.
- [ ] Initialize lightweight hero parallax only when the hero media is visible and reduced motion is not requested.

### Task 5: Optimize Editorial Images

**Files:**
- Create: `images/Editorial/quiet-cover.webp`
- Create: `images/Editorial/ritual-edit.webp`
- Create: `images/Editorial/summer-sale-banner.webp`

**Interfaces:**
- Consumes: existing PNG editorial images
- Produces: WebP alternatives referenced by home `<picture>` elements.

- [ ] Convert the three editorial PNG files to WebP using the best available local imaging tool.
- [ ] Confirm generated files exist and are smaller than the original PNGs.

### Task 6: Verify And Fix

**Files:**
- Test: `scripts/test_homepage_editorial.php`
- Test: `scripts/check_home_layout.js`

**Interfaces:**
- Consumes: local PHP server at `http://127.0.0.1:8088`
- Produces: pass/fail evidence for source contract, PHP syntax, and layout stability.

- [ ] Run PHP syntax checks for `index.php`, `header.php`, `footer.php`, and changed scripts.
- [ ] Run `scripts/test_homepage_editorial.php` and ensure it passes.
- [ ] Start or reuse the local PHP server and run `scripts/check_home_layout.js`.
- [ ] Fix any broken layout, uneven visible card sizes, JS console errors, or horizontal overflow found by the checker.
