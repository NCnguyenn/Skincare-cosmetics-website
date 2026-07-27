# Lumenora Home Ivory Clinical Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build the approved Ivory Clinical Home with real Lumenora catalog products and licensed lifestyle imagery.

**Architecture:** Keep PHP server rendering and the shared product card. Add
small catalog selectors in `lib/home_catalog.php`, rebuild Home section markup
in `index.php`, isolate the approved visual system in the existing Home
stylesheet, and add a dependency-free accessible conveyor to `js/main.js`.

**Tech Stack:** PHP 8.3, HTML5, CSS, vanilla JavaScript, MySQL seed/migration, JSON catalog.

## Global Constraints

- Preserve the current header and all add-cart/wishlist hooks.
- Use only real catalog product data and local image files.
- Keep legacy `glowcare_*` browser storage keys for compatibility.
- Preserve unrelated uncommitted work.

---

### Task 1: Brand migration

**Files:**
- Modify: `products.json`
- Modify: `database/seeds/001_catalog.sql`
- Create: `database/migrations/003_lumenora_brand.sql`
- Test: `scripts/test_lumenora_brand.php`

- [ ] Write a test that scans JSON and the SQL migration/seed, requiring
  `Lumenora`, slug `lumenora`, and no catalog brand value `GlowCare`.
- [ ] Run `php scripts/test_lumenora_brand.php` and verify RED.
- [ ] Replace JSON brand values, update the seed, and add an idempotent
  transactional migration that renames `glowcare` when present.
- [ ] Run the brand test and verify GREEN.

### Task 2: Home catalog groups

**Files:**
- Modify: `lib/home_catalog.php`
- Modify: `scripts/test_home_catalog.php`

- [ ] Add failing fixture assertions for eight recommended products and a
  non-duplicate six-to-eight-product New Clinical Edit group.
- [ ] Run `php scripts/test_home_catalog.php` and verify RED.
- [ ] Add `ecHomeRecommendedProducts()` and `ecHomeNewEditProducts()` using
  image-ready, unique catalog products and exclusion IDs.
- [ ] Run the catalog test and verify GREEN.

### Task 3: Approved Home structure and visual system

**Files:**
- Modify: `scripts/test_homepage_editorial.php`
- Modify: `scripts/test_home_editorial_commerce.php`
- Modify: `index.php`
- Modify: `css/home-editorial.css`
- Modify: `footer.php`

- [ ] Change the contract tests to require the approved section order, eight
  Recommended cards, the conveyor, routine, trust, testimonial, and newsletter.
- [ ] Run both Home contract tests and verify RED.
- [ ] Rebuild `index.php` with semantic sections and existing product card
  includes; append a scoped Ivory Clinical CSS layer with exact desktop and
  responsive component sizes.
- [ ] Scope the Home footer to the near-black variant without changing other
  pages.
- [ ] Run the Home contract and responsive tests and verify GREEN.

### Task 4: Licensed hero and accessible conveyor

**Files:**
- Create: `images/home/lumenora-hero-pexels-17150052.jpg`
- Create: `docs/asset-credits.md`
- Modify: `js/main.js`
- Test: `scripts/test_home_interactions.php`

- [ ] Add a failing source contract requiring the local hero, source credit,
  conveyor controls, pause behavior, and reduced-motion guard.
- [ ] Run `php scripts/test_home_interactions.php` and verify RED.
- [ ] Download the Pexels source, record its page/author/license, and add the
  dependency-free conveyor controller.
- [ ] Run all Home tests, PHP syntax checks, and image integrity checks.

