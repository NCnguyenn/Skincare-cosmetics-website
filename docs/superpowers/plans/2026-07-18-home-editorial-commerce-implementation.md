# Home Editorial Commerce Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Rebuild the Lumenora Home page to match the approved Editorial Commerce mockup on desktop and mobile while preserving catalog, cart, wishlist, newsletter, and accessibility behavior.

**Architecture:** Keep PHP server-rendered sections and the existing shared product-card partial. Add a Home-specific header variant and replace the Home section markup/styles with a compact editorial commerce system. Use existing catalog data and local image assets; no new runtime dependency is required.

**Tech Stack:** PHP templates, existing catalog helpers, CSS media queries, existing `main.js` action hooks, shell/PHP contract tests, and the repository's browser layout checker when its Playwright dependency is available.

## Global Constraints

- Preserve `data-action="add-cart"` and `data-action="toggle-wish"` hooks.
- Keep the hero image local, high-resolution, eager-loaded, and visually dominant.
- Product cards must show product image, brand, name, price, rating, wishlist, and Add to Bag without hover-only access.
- Mobile must use touch-friendly controls and never require horizontal page overflow.
- Keep all generated mockup assets and design references under `docs/`.
- Do not overwrite unrelated dirty working-tree changes.

---

### Task 1: Add a failing Home UI contract test

**Files:**
- Create: `scripts/test_home_editorial_commerce.php`
- Test: `index.php`, `header.php`, `css/home-editorial.css`, `partials/product-card.php`

**Interfaces:**
- Consumes: source text from the Home implementation files.
- Produces: a repeatable PHP contract command that fails until the new Home structure exists.

- [x] **Step 1: Write the failing test**

Assert that the Home contains the new header class, hero copy, concern cards, Best Sellers, Ritual Edit, ritual steps, reviews, newsletter, and mobile-safe CSS markers; assert shared cart and wishlist hooks remain present.

- [x] **Step 2: Run the test to verify it fails**

Run: `php scripts/test_home_editorial_commerce.php`

Expected: `FAIL` identifying at least one missing approved mockup marker in the current Home.

### Task 2: Implement the Home structure and component data

**Files:**
- Modify: `index.php`
- Modify: `header.php`
- Modify: `partials/product-card.php` only if the contract exposes a missing visible action

**Interfaces:**
- Consumes: `getProducts()`, `ecHomeCatalogBrands()`, `ecHomeSeasonalProducts()`, and existing product action hooks.
- Produces: ordered Home sections matching the mockup and a compact Home header variant.

- [x] **Step 1: Add the Home-only header markup**

Render a `home-editorial-header` variant for `index.php` with centered wordmark, compact desktop links, search/account/wishlist/bag actions, and mobile menu trigger. Keep the existing header path for non-Home pages.

- [x] **Step 2: Replace Home section markup**

Use the approved order: hero, brand rail, four concern cards, Best Sellers, editorial cover story, Ritual Edit product strip, three-step ritual guide, reviews/trust strip, newsletter, and existing footer. Keep product cards server-rendered through the shared partial and leave `data-action` attributes intact.

- [x] **Step 3: Run the contract test**

Run: `php scripts/test_home_editorial_commerce.php`

Expected: the test may still fail only on missing CSS markers; no PHP parse error and no missing section marker.

### Task 3: Replace Home visual system and responsive rules

**Files:**
- Modify: `css/home-editorial.css`
- Modify: `css/editorial-commerce.css` only for shared card defaults that conflict with Home

**Interfaces:**
- Consumes: new Home class names from Task 2.
- Produces: ivory/charcoal/oxblood visual system, 4-column desktop cards, two-column mobile cards, persistent actions, responsive hero crops, and compact footer/newsletter spacing.

- [x] **Step 1: Add the failing CSS assertions**

The contract test must look for `home-editorial-header`, `home-hero`, `home-concern-grid`, `home-ritual`, `home-reviews`, `grid-template-columns: repeat(4`, and a mobile breakpoint that sets product cards to two columns.

- [x] **Step 2: Implement minimal CSS**

Scope every rule to `.editorial-commerce-home`, use CSS variables for ivory/charcoal/oxblood, define 44px minimum controls, and expose `.ec-product-card__quick-add` on touch devices and in the Home grid.

- [x] **Step 3: Run the contract test**

Run: `php scripts/test_home_editorial_commerce.php`

Expected: `PASS Home editorial commerce contract`.

### Task 4: Verify runtime interactions and responsive layout

**Files:**
- Test: `scripts/test_home_editorial_commerce.php`
- Test: `scripts/check_home_layout.js`

- [x] **Step 1: Run PHP syntax and contract checks**

Run: `php -l index.php; php -l header.php; php -l partials/product-card.php; php scripts/test_home_editorial_commerce.php`

Expected: all commands exit 0 and the contract prints `PASS`.

- [x] **Step 2: Run the browser layout checker if available**

Run: `$env:HOME_VIEWPORT='desktop'; node scripts/check_home_layout.js` and repeat with `$env:HOME_VIEWPORT='mobile'`.

Expected: no horizontal overflow, one Home H1, unique product IDs, and cart/wishlist hooks remain functional. If `playwright` is unavailable, record that limitation and use the PHP/static checks plus local render inspection.

- [x] **Step 3: Inspect generated desktop and mobile screenshots**

Capture current Home at 1280px and 390px, confirm the hero image is dominant, CTA labels are readable, product actions are visible without hover, and the footer does not overwhelm the page.

- [ ] **Step 4: Commit only implementation files for this feature**

> Not committed in this session because the checkout already contained overlapping user edits in the implementation files; staging them would also stage unrelated work.

Run: `git add index.php header.php css/home-editorial.css css/editorial-commerce.css partials/product-card.php scripts/test_home_editorial_commerce.php` followed by `git commit -m "feat: rebuild home editorial commerce UI"`. Leave unrelated existing changes unstaged.
