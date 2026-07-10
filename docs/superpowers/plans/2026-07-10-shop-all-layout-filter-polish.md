# Shop All Layout and Filter Polish Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Deliver a distinct, stable Shop All page with an AI-created hero, readable product cards, always-visible purchase actions, and a compact auto-applying filter panel.

**Architecture:** Keep server-side filtering in `shop.php` and use URL query parameters as the single source of truth. Replace the Shop All-only feature-card presentation with one standard card composition, while CSS owns the responsive hero/grid/drawer layout and `main.js` only coordinates drawer focus, accordion state, and debounced GET-form submissions.

**Tech Stack:** PHP 8, static HTML/CSS, vanilla JavaScript, Font Awesome, ImageGen, PHP contract test, Playwright/Chromium layout test.

## Global Constraints

- Generate a new, Shop All-only image at `images/Editorial/shop-all-cover.webp`; do not reuse `quiet-cover.*` from Home.
- Do not use absolute positioning for Shop All hero copy or hero media.
- Shop All must render only standard product cards; no feature-card spread is selected from `shop.php`.
- The eye / Shop All Quick View trigger and modal must not be present.
- The Add to Cart button must be visible beneath every product media frame without hover.
- The filter panel is 440px max width on desktop, full-width on mobile, uses an opaque panel, and has no backdrop blur.
- Filter and sort changes submit immediately through the existing GET parameters; search and range inputs are debounced.
- Preserve keyboard access, Escape/backdrop close, focus restoration, active-filter links, and no horizontal overflow at 1440px, 900px, and 390px widths.

---

## File Structure

| File | Responsibility |
| --- | --- |
| `images/Editorial/shop-all-cover.webp` | New generated visual used only by the Shop All hero. |
| `shop.php` | Server-rendered hero, standard card selection, compact drawer/form markup, result count, and Quick View shell removal. |
| `partials/product-card.php` | Standard Shop All card DOM: contained media, badges/wishlist, persistent cart action, and metadata. |
| `css/custom.css` | Responsive Shop All hero, cards, toolbar, drawer, accordion, and mobile layout styles. |
| `js/main.js` | Shop drawer focus handling, accordions, immediate/debounced GET submissions; no Shop Quick View initializer. |
| `scripts/test_shop_full_edit.php` | Static contract checks for the new DOM, styles, and JS hooks. |
| `scripts/check_shop_layout.js` | Browser assertions for visual bounds and interactive filtering/drawer behavior. |

### Task 1: Define the updated Shop All acceptance tests

**Files:**
- Modify: `scripts/test_shop_full_edit.php`
- Create: `scripts/check_shop_layout.js`

**Interfaces:**
- Consumes: final class and data-hook names from Tasks 2–5.
- Produces: `php scripts/test_shop_full_edit.php` and `node scripts/check_shop_layout.js` as the regression gates used by later tasks.

- [ ] **Step 1: Replace obsolete static expectations with failing checks for the approved behavior**

  In `scripts/test_shop_full_edit.php`, remove assertions that require `qam-feature-card`, `qam-quick-view`, and `qam-quick-view-trigger`. Add the following positive/negative assertions after files are read:

  ```php
  foreach ([
      'images/Editorial/shop-all-cover.webp',
      'qam-shop-hero-container',
      'qam-filter-result-count',
      'data-shop-filter-form',
      'data-shop-filter-auto-submit',
      'data-filter-accordion',
      "\$productCardVariant = 'standard';",
  ] as $needle) {
      mustContain($shop, $needle, 'shop.php');
  }

  foreach ([
      'product-card-cart-action',
      'data-action="add-cart"',
      'data-action="toggle-wish"',
  ] as $needle) {
      mustContain($card, $needle, 'product-card.php');
  }

  foreach ([
      '.qam-shop-hero-container',
      'grid-template-columns: minmax(0, 1fr) minmax(360px, 0.92fr)',
      '.qam-standard-card .product-card-cart-action',
      '.qam-filter-drawer-panel',
      'backdrop-filter: none',
      '.qam-filter-accordion',
  ] as $needle) {
      mustContain($css, $needle, 'custom.css');
  }

  foreach ([
      'initShopFilterAutoSubmit',
      'data-shop-filter-form',
      'data-filter-accordion',
      'Escape',
  ] as $needle) {
      mustContain($js, $needle, 'main.js');
  }

  foreach ([
      'qam-quick-view',
      'qam-quick-view-trigger',
      'qam-feature-card',
  ] as $needle) {
      mustNotContain($shop . $card, $needle, 'Shop All markup');
  }
  ```

- [ ] **Step 2: Add the browser regression test with exact checks**

  Create `scripts/check_shop_layout.js`. It must launch the same local Chromium discovery used by `scripts/check_home_layout.js`, use `SHOP_URL || 'http://127.0.0.1:8088/shop.php'`, and test these viewports:

  ```js
  const viewports = [
    { name: 'desktop', width: 1440, height: 1100 },
    { name: 'tablet', width: 900, height: 1100 },
    { name: 'mobile', width: 390, height: 844 },
  ];
  ```

  For every viewport, assert `document.documentElement.scrollWidth <= clientWidth + 2`, every `.qam-standard-card` has one `.product-art-core` and one visible `.product-card-cart-action`, and the cart button rect begins at or below the media rect (`cart.top >= media.bottom - 1`). Assert no `.qam-qv-eye`, `.qam-quick-view-trigger`, `#shopQuickView`, or `.qam-feature-card` exists. On desktop, assert hero copy and media rects do not intersect and that the hero image source includes `shop-all-cover.webp`; on mobile assert the copy rect ends before the media rect begins.

  Exercise the Filter button: click `#filterDrawerTrigger`, assert `#filterDrawer[aria-hidden="false"]`, that the drawer width is at most 440px on desktop and equals viewport width on mobile, and `getComputedStyle(backdrop).backdropFilter === 'none'`. Click a checkbox and assert the next navigation URL includes the checked parameter. Open the drawer again, type `serum` in `[name="search"]`, and assert the next navigation URL includes `search=serum` after the debounce. Press Escape and assert `aria-hidden="true"` and focus returns to the trigger.

- [ ] **Step 3: Run the tests to demonstrate the current implementation fails the new contract**

  Run:

  ```powershell
  php scripts/test_shop_full_edit.php
  node scripts/check_shop_layout.js
  ```

  Expected: the PHP script fails because the Shop All image, standard-only markup, and new hooks are absent; the browser script fails because the current feature cards/Quick View or hero/filter geometry violate the new checks.

- [ ] **Step 4: Commit the test-first change**

  ```powershell
  git add scripts/test_shop_full_edit.php scripts/check_shop_layout.js
  git commit -m "test(shop): define layout polish expectations"
  ```

### Task 2: Create the Shop All-only hero asset

**Files:**
- Create: `images/Editorial/shop-all-cover.webp`
- Modify: `shop.php`

**Interfaces:**
- Consumes: the `qam-shop-hero-image` class already rendered by `shop.php`.
- Produces: `images/Editorial/shop-all-cover.webp`, referenced only by the Shop All `<img>` element.

- [ ] **Step 1: Generate the editorial image with ImageGen**

  Use the `imagegen` skill and generate one 16:10 landscape image with this prompt:

  ```text
  Premium editorial still life for a Korean-inspired skincare shop collection page: three unbranded frosted glass skincare vessels and one matte ivory cream jar arranged on a sculptural travertine plinth, soft botanical leaf shadows, warm ivory background with muted sage and pale clay accents, quiet gallery lighting, refined natural texture, high-end beauty magazine art direction, no people, no faces, no logos, no readable packaging text, no typography, clean negative space around the arrangement, photorealistic.
  ```

  Save the generated output as `images/Editorial/shop-all-cover.webp`. Do not overwrite `quiet-cover.png` or `quiet-cover.webp`, since those remain Home assets.

- [ ] **Step 2: Point the Shop All hero at the new image and correct its alternative text**

  In the hero image element in `shop.php`, replace:

  ```php
  <img src="images/Editorial/quiet-cover.png" alt="Lumenora The Full Edit Editorial Cover" class="qam-shop-hero-image" />
  ```

  with:

  ```php
  <img src="images/Editorial/shop-all-cover.webp" alt="Editorial skincare vessels arranged for the Lumenora Shop All collection" class="qam-shop-hero-image" />
  ```

- [ ] **Step 3: Run the static contract to verify the distinct asset is wired correctly**

  Run:

  ```powershell
  php scripts/test_shop_full_edit.php
  ```

  Expected: this asset-reference portion passes; the remaining layout and interaction checks still fail until Tasks 3–5 are completed.

- [ ] **Step 4: Commit the dedicated Shop All visual**

  ```powershell
  git add images/Editorial/shop-all-cover.webp shop.php
  git commit -m "feat(shop): add dedicated editorial hero image"
  ```

### Task 3: Simplify Shop All cards into contained, purchase-ready units

**Files:**
- Modify: `shop.php`
- Modify: `partials/product-card.php`

**Interfaces:**
- Consumes: existing product data attributes used by the global cart and wishlist handlers.
- Produces: only `.qam-standard-card` elements in Shop All, each with `.product-art-core`, `.product-card-cart-action`, and `.product-copy-block`.

- [ ] **Step 1: Remove the Shop All feature-card selection logic**

  In the product loop in `shop.php`, replace the `$isFeature` conditional and its assignment with:

  ```php
  $productCardVariant = 'standard';
  $cardIndex = $index;
  ```

  This preserves the partial interface but makes all collection items use one predictable grid cell.

- [ ] **Step 2: Remove Quick View data and controls from the product partial**

  Delete the `$qvAttrs` heredoc and delete both `.qam-quick-view-trigger` buttons: the eye-only standard-card button and the feature-card “Quick View” action. Then remove the entire `if ($isFeature) ... else ... endif` branch and retain one standard-card implementation. Keep the existing add-cart `data-*` attributes and wishlist button exactly as global cart/wishlist handlers consume them.

- [ ] **Step 3: Move the cart action outside the media frame**

  Replace the existing `.cart-hover-btn` block with this sibling immediately after `</div><!-- .product-art-core -->` and before `.product-copy-block`:

  ```php
  <button
    data-action="add-cart"
    data-id="<?php echo $pid; ?>"
    data-name="<?php echo $pname; ?>"
    data-price="<?php echo $pprice; ?>"
    data-image="<?php echo $pimage; ?>"
    class="btn-premium product-cart-btn product-card-cart-action w-100"
  >
    Add to Cart
  </button>
  ```

  Keep the metadata/name/price block after this button so the product image, purchase action, and text are separate document-flow regions.

- [ ] **Step 4: Run the card contract**

  Run:

  ```powershell
  php scripts/test_shop_full_edit.php
  ```

  Expected: the standard-card, cart-action, and no-Quick-View assertions pass; CSS/JS-specific checks remain until Tasks 4–5 finish.

- [ ] **Step 5: Commit the simplified card markup**

  ```powershell
  git add shop.php partials/product-card.php
  git commit -m "refactor(shop): simplify product cards and actions"
  ```

### Task 4: Implement the stable hero, grid, card, and control layout

**Files:**
- Modify: `css/custom.css`

**Interfaces:**
- Consumes: `qam-shop-hero-*`, `qam-standard-card`, `product-card-cart-action`, `qam-sort-select`, and `qam-filter-*` hooks from `shop.php` and the partial.
- Produces: non-overlapping visual regions at desktop, tablet, and mobile breakpoints.

- [ ] **Step 1: Replace absolute hero positioning with a responsive grid**

  Replace the current `.qam-shop-hero`, `.qam-shop-hero-container`, `.qam-shop-hero-content`, and `.qam-shop-hero-image-wrap` declarations with rules that keep both children in flow:

  ```css
  .qam-shop-hero { background: #f5efe6; border-bottom: 1px solid var(--shop-rule); }
  .qam-shop-hero-container {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(360px, 0.92fr);
    max-width: 1320px;
    margin: 0 auto;
    min-height: 420px;
  }
  .qam-shop-hero-content {
    align-self: center;
    max-width: 560px;
    padding: clamp(3rem, 7vw, 6.25rem) clamp(1.5rem, 5vw, 5rem);
  }
  .qam-shop-hero-image-wrap {
    display: block;
    min-width: 0;
    min-height: 420px;
    overflow: hidden;
    border-left: 1px solid var(--shop-rule);
  }
  .qam-shop-hero-image { display: block; width: 100%; height: 100%; object-fit: cover; object-position: center; }
  @media (max-width: 767.98px) {
    .qam-shop-hero-container { grid-template-columns: 1fr; min-height: 0; }
    .qam-shop-hero-content { padding: 3.25rem 1.5rem 2.5rem; }
    .qam-shop-hero-image-wrap { min-height: 260px; border-top: 1px solid var(--shop-rule); border-left: 0; }
  }
  ```

- [ ] **Step 2: Make all product cards calm, contained, and equal in flow**

  Remove the hover zoom/slide-up rules and the `qam-feature-card` styling from the Shop All section. Add these rules:

  ```css
  .qam-shop-grid { align-items: start; gap: 2.5rem 1.5rem; }
  .qam-standard-card .product-card { display: flex; flex-direction: column; height: 100%; }
  .qam-standard-card .product-art-core { aspect-ratio: 4 / 5; overflow: hidden; position: relative; }
  .qam-standard-card .product-art-core img { display: block; width: 100%; height: 100%; object-fit: cover; transform: none; }
  .qam-standard-card:hover .product-art-core img { transform: none; }
  .qam-standard-card .product-card-cart-action { margin-top: 0.75rem; min-height: 48px; }
  .qam-standard-card .product-copy-block { padding: 1rem 0 0 !important; }
  .qam-standard-card .wishlist-btn { opacity: 1; width: 40px; height: 40px; top: 0.75rem; right: 0.75rem; }
  ```

  Keep badges inside `.product-art-core`. Delete the `.qam-qv-eye`, `.cart-hover-btn`, and `:hover .product-icon-btn` rules because only the wish button remains and must work on touch screens.

- [ ] **Step 3: Strengthen the toolbar hierarchy without adding visual noise**

  Make the sticky bar opaque enough to read, avoid filter blur, and make both controls 44px high:

  ```css
  .qam-shop-filter-bar { background: rgba(251, 247, 239, 0.97); backdrop-filter: none; -webkit-backdrop-filter: none; }
  .qam-sort-select, .qam-filter-toggle-btn { min-height: 44px; color: var(--shop-ink); font-weight: 600; }
  .qam-sort-select { border: 1px solid var(--shop-rule); padding: 0.5rem 2.25rem 0.5rem 0.9rem; }
  .qam-filter-toggle-btn { background: var(--shop-ink); color: var(--shop-paper); border-color: var(--shop-ink); }
  .qam-filter-toggle-btn:hover, .qam-filter-toggle-btn:focus-visible { background: var(--shop-clay); border-color: var(--shop-clay); }
  ```

- [ ] **Step 4: Replace the drawer visual treatment with the compact, opaque panel**

  Update the drawer rules so `.qam-filter-drawer-backdrop` uses `background: rgba(23, 20, 17, 0.22); backdrop-filter: none; -webkit-backdrop-filter: none;`, and set `.qam-filter-drawer-panel` to `width: min(440px, 100vw); height: 100dvh; padding: 0; overflow: hidden;`. Add a scrollable `.qam-filter-drawer-body` and fixed `.qam-filter-drawer-footer`; at `max-width: 767.98px`, use `width: 100vw`, `height: 100dvh`, and the same right-to-left transform rather than the existing 80%-height bottom sheet.

- [ ] **Step 5: Run static and visual checks**

  Run:

  ```powershell
  php scripts/test_shop_full_edit.php
  node scripts/check_shop_layout.js
  ```

  Expected: static checks pass. The browser test may still fail the immediate filter submission and accordion checks before Task 5.

- [ ] **Step 6: Commit the presentation change**

  ```powershell
  git add css/custom.css
  git commit -m "style(shop): stabilize hero and product grid"
  ```

### Task 5: Build the compact auto-applying filter drawer and remove Quick View behavior

**Files:**
- Modify: `shop.php`
- Modify: `js/main.js`
- Modify: `css/custom.css`

**Interfaces:**
- Consumes: existing GET parameter names `categories[]`, `types[]`, `skinTypes[]`, `maxPrice`, `search`, and `sort`.
- Produces: one `#filterForm[data-shop-filter-form]`, close controls with `data-filter-close`, accordion panels with `data-filter-accordion`, and immediate submission behaviour.

- [ ] **Step 1: Replace the duplicated desktop/mobile forms with one semantic filter form**

  In `shop.php`, delete `mobileFilterForm` and make both sort selects reference `form="filterForm"`. Change `filterForm` to:

  ```php
  <form action="shop.php" method="GET" id="filterForm" class="qam-filter-form" data-shop-filter-form>
    <header class="qam-filter-drawer-header">
      <h2 class="qam-filter-drawer-title" id="filterDrawerTitle">Filter products</h2>
      <button type="button" class="qam-filter-drawer-close" data-filter-close aria-label="Close filters"><i class="fa-solid fa-xmark"></i></button>
    </header>
    <div class="qam-filter-drawer-body">
      <!-- search and accordion sections -->
    </div>
    <footer class="qam-filter-drawer-footer">
      <span class="qam-filter-result-count"><?php echo count($filtered_products); ?> results</span>
      <a href="shop.php" class="qam-btn-reset">Clear filters</a>
    </footer>
  </form>
  ```

  Place the search input first in the body with `data-shop-filter-auto-submit`. Convert Categories, Formula Types, Skin Compatibility, and Max Price into `<details class="qam-filter-accordion" data-filter-accordion>` elements. Put the selected/first group in the `open` state, checkbox inputs in the `<div class="qam-filter-options">`, and add `data-shop-filter-auto-submit` to each checkbox and the range input. Delete the Apply submit buttons entirely.

- [ ] **Step 2: Make the JavaScript manage focus, accordions, and debounced GET submissions**

  In `initShopMagazine()`, replace `initShopQuickView(); initShopPriceRanges();` with `initShopFilterAutoSubmit();`. Delete the complete `initShopQuickView()` function. Extend `initShopFilterDrawer()` so it records `lastActiveTrigger`, gives the panel `role="dialog" aria-modal="true" aria-labelledby="filterDrawerTitle"`, focuses `.qam-filter-drawer-close` after opening, and returns focus to `lastActiveTrigger` after every close.

  Add this implementation below `initShopFilterDrawer()`:

  ```js
  function initShopFilterAutoSubmit() {
      const form = document.querySelector('[data-shop-filter-form]');
      if (!form) return;

      let searchTimer;
      let rangeTimer;
      const submit = () => form.requestSubmit();

      form.querySelectorAll('input[type="checkbox"][data-shop-filter-auto-submit]').forEach((input) => {
          input.addEventListener('change', submit);
      });

      const search = form.querySelector('input[type="search"][data-shop-filter-auto-submit]');
      if (search) {
          search.addEventListener('input', () => {
              window.clearTimeout(searchTimer);
              searchTimer = window.setTimeout(submit, 350);
          });
      }

      const range = form.querySelector('input[type="range"][data-shop-filter-auto-submit]');
      if (range) {
          const output = form.querySelector('[data-price-output]');
          range.addEventListener('input', () => {
              if (output) output.textContent = `$${range.value}`;
              window.clearTimeout(rangeTimer);
              rangeTimer = window.setTimeout(submit, 250);
          });
      }
  }
  ```

  Keep the existing Escape and backdrop close listeners. The explicit `requestSubmit()` keeps native GET serialization, preserving shareable URL state without adding an AJAX data layer.

- [ ] **Step 3: Add compact accordion/form styling**

  Add styles which make `.qam-filter-drawer-header` a 64px flex row, `.qam-filter-drawer-body` `overflow-y: auto; padding: 0 1.5rem 1.5rem;`, and `.qam-filter-drawer-footer` a sticky lower row with `border-top`, `min-height: 64px`, and `padding: 0.75rem 1.5rem`. Style `.qam-filter-accordion > summary` as a 48px click target with a chevron pseudo-element, rotate it when `[open]`, and apply `padding: 0.75rem 0 1.25rem` to the option area. Remove the former separate desktop/mobile form visibility styles and `.qam-filter-actions-group` rules.

- [ ] **Step 4: Run the complete verification suite**

  Start the local PHP server if it is not already running, then run:

  ```powershell
  php -l shop.php
  php -l partials/product-card.php
  php scripts/test_shop_full_edit.php
  node scripts/check_shop_layout.js
  ```

  Expected: both PHP lint commands report `No syntax errors detected`; the contract prints `PASS shop full edit contract`; the browser script reports `Shop layout checks passed.` and creates desktop/tablet/mobile screenshots in `.tmp`.

- [ ] **Step 5: Review screenshots and commit the interaction layer**

  Inspect the three `shop-layout-*.png` screenshots. Confirm the hero has unique Shop All art, no image intersects copy, the media/cart/copy regions read in order, desktop drawer is compact, mobile drawer fills the viewport, and no overflow occurs. Then run:

  ```powershell
  git add shop.php js/main.js css/custom.css scripts/test_shop_full_edit.php scripts/check_shop_layout.js
  git commit -m "feat(shop): add compact auto-applying filters"
  ```

### Task 6: Final regression and handoff

**Files:**
- Modify: none expected; only correct a discovered regression in the owning Task 2–5 file before this task passes.

**Interfaces:**
- Consumes: the complete Shop All implementation from Tasks 1–5.
- Produces: verified deliverable with no Quick View remnants and stable responsive layout.

- [ ] **Step 1: Verify functional filter URL combinations**

  Run the following requests against the local server and confirm each responds with HTTP 200 and a non-empty Shop All page:

  ```powershell
  Invoke-WebRequest 'http://127.0.0.1:8088/shop.php?categories%5B0%5D=skincare&sort=price_low' -UseBasicParsing
  Invoke-WebRequest 'http://127.0.0.1:8088/shop.php?types%5B0%5D=serums&maxPrice=75&search=serum' -UseBasicParsing
  ```

- [ ] **Step 2: Run the final evidence commands**

  ```powershell
  git diff --check HEAD~5..HEAD
  php scripts/test_shop_full_edit.php
  node scripts/check_shop_layout.js
  git status --short
  ```

  Expected: `git diff --check` has no output, the two tests pass, and `git status --short` only lists unrelated pre-existing worktree changes (if any).

- [ ] **Step 3: Commit only a necessary final correction**

  If Step 2 identifies a regression, repair it in its owning file, rerun all Step 2 commands, then commit only the correction:

  ```powershell
  git add shop.php partials/product-card.php css/custom.css js/main.js scripts/test_shop_full_edit.php scripts/check_shop_layout.js
  git commit -m "fix(shop): resolve layout regression"
  ```

