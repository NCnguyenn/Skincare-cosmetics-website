# Lumenora Shop All V2 Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Implement the approved Balanced Luxury Commerce V2 mockup in the live Shop All PHP/CSS experience without disturbing existing Home, payment, or catalog changes.

**Architecture:** Keep the existing server-side filtering, sorting, and filter drawer intact. Extend `shop.php` with a compact commerce hero, inline catalog search, product-count presentation, and a data-backed Hydration Edit module; extend the shared product card with purchase-relevant metadata and a restrained Quick Add action; finish with scoped editorial-commerce CSS and contract tests.

**Tech Stack:** PHP 8.3, server-rendered HTML, existing `editorial-commerce.css`, existing `main.js` cart/wishlist handlers, PHP contract tests

## Global Constraints

- Preserve the existing Shop All filter, sort, search, wishlist, and cart behavior.
- Preserve all unrelated Home, SePay, database, and catalog changes in the dirty workspace.
- Keep the V2 palette: paper `#F3EEE5`, light paper `#FFF8EF`, ink `#171312`, oxblood `#7D1428`, and sand `#DED4C8`.
- Keep a regular four-column desktop catalog and responsive three-/two-column breakpoints.
- Keep all product branding as Lumenora.
- Use “THE HYDRATION EDIT”, “SHOP THE EDIT”, and “QUICK ADD” as the visible merchandising labels.
- Do not introduce a new framework, dependency, database table, or client-side state system.

---

### Task 1: Add the failing Shop All V2 contract test

**Files:**
- Create: `scripts/test_shop_balanced_luxury.php`

**Interfaces:**
- Consumes: source strings from `shop.php`, `partials/product-card.php`, and `css/editorial-commerce.css`
- Produces: a deterministic CLI contract test that proves the V2 markup and styles exist

- [ ] **Step 1: Write the failing test**

Create a PHP contract test that checks:

```php
<?php

$root = dirname(__DIR__);
$shop = file_get_contents($root . '/shop.php');
$card = file_get_contents($root . '/partials/product-card.php');
$css = file_get_contents($root . '/css/editorial-commerce.css');

function requireText(string $haystack, string $needle, string $label): void {
    if (strpos($haystack, $needle) === false) {
        fwrite(STDERR, "FAIL {$label} missing: {$needle}\n");
        exit(1);
    }
}

foreach ([
    'ec-shop-intro__stats',
    'ec-shop-inline-search',
    'ec-shop-product-count',
    'ec-shop-hydration-edit',
    'THE HYDRATION EDIT',
    'SHOP THE EDIT',
] as $needle) {
    requireText($shop, $needle, 'shop.php');
}

foreach ([
    'ec-product-card__benefit',
    'ec-product-card__size',
    'ec-product-card__quick-add',
    'QUICK ADD',
] as $needle) {
    requireText($card, $needle, 'product-card.php');
}

foreach ([
    '.ec-shop-inline-search',
    '.ec-shop-product-count',
    '.ec-shop-hydration-edit',
    '.ec-product-card__benefit',
    '.ec-product-card__size',
] as $needle) {
    requireText($css, $needle, 'editorial-commerce.css');
}

echo "PASS Balanced Luxury Commerce Shop All contract\n";
```

- [ ] **Step 2: Run the test and verify RED**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_shop_balanced_luxury.php
```

Expected: FAIL because the V2-specific markup and selectors do not yet exist.

### Task 2: Implement the V2 server-rendered markup

**Files:**
- Modify: `shop.php`
- Modify: `partials/product-card.php`

**Interfaces:**
- Consumes: existing `$filtered_products`, `$all_products`, filter state, and cart data attributes
- Produces: V2 markup while retaining all existing GET filter and cart contracts

- [ ] **Step 1: Add a small product-card metadata helper**

In `partials/product-card.php`, derive:

- `$pbenefit`: first non-empty benefit bullet from `benefits`, stripped of its leading dash and label when possible; fallback to `type` plus `skinType`.
- `$psize`: first `Size:` line from `productDetail`; fallback to `volume` if present; fallback to `50 ml`.

Keep the existing image fallback, wishlist data attributes, price formatting, and product links unchanged.

- [ ] **Step 2: Extend product-card copy and Quick Add**

Add inside `.ec-product-card__copy`:

```php
<p class="ec-product-card__benefit"><?php echo $escape($pbenefit); ?></p>
<p class="ec-product-card__size"><?php echo $escape($psize); ?></p>
```

Keep rating and price visible. Change only the visible quick-add label from `ADD TO BAG` to `QUICK ADD`; preserve `data-action="add-cart"` and all existing data attributes.

- [ ] **Step 3: Add the inline catalog search and product count**

In the existing Shop All toolbar:

- Keep category tabs, sort select, and filter drawer trigger.
- Add a compact GET form with `id="ec-shop-inline-search"`, `name="search"`, current `$search_query`, and placeholder `Search products`.
- Add `<span class="ec-shop-product-count"><?php echo count($filtered_products); ?> products</span>`.
- Preserve active filter count and existing filter form behavior.

- [ ] **Step 4: Add the Hydration Edit module without changing filtering**

Before the product loop, create:

```php
<?php
$hydrationProducts = array_slice($filtered_products, 0, 3);
if (count($hydrationProducts) < 3) {
    $hydrationProducts = array_slice($all_products, 0, 3);
}
?>
```

During the existing product loop, after the eighth rendered card (`$cardIndex === 7`), render a full-width `.ec-shop-hydration-edit` module containing:

- `THE HYDRATION EDIT`
- a short hydration description
- `SHOP THE EDIT` linking to `shop.php?categories[]=skincare`
- one editorial image using `images/hero_skincare_studio_4k.jpg`
- three compact product mini-cards using `$hydrationProducts`, each linked to its product page and showing image, name, and price

Do not remove the existing empty-state branch or filter drawer.

- [ ] **Step 5: Run the contract test and verify GREEN**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_shop_balanced_luxury.php
```

Expected: PASS.

### Task 3: Style the V2 commerce hierarchy

**Files:**
- Modify: `css/editorial-commerce.css`

**Interfaces:**
- Consumes: new V2 classes from `shop.php` and `product-card.php`
- Produces: scoped responsive styling with no impact on non-editorial pages

- [ ] **Step 1: Compact and enrich the Shop All hero**

Scope selectors under `.editorial-commerce-page .ec-shop` or existing `.ec-shop` rules:

- Change desktop intro to a compact asymmetric split with a smaller minimum height.
- Keep the left content primary and the still-life image on the right.
- Add a subtle vertical divider or tonal surface rather than a large empty field.
- Keep mobile one-column behavior with the image above or beside the copy as the existing breakpoint dictates.

- [ ] **Step 2: Style inline search and product count**

Add:

- `.ec-shop-inline-search` with an ivory paper input, ink border, magnifier affordance, and compact width.
- `.ec-shop-product-count` with uppercase sans-serif microcopy and muted color.
- Toolbar layout rules that keep tabs left and count/search/actions aligned on desktop, then stack cleanly on mobile.

- [ ] **Step 3: Upgrade product cards without button clutter**

Add:

- `.ec-product-card__benefit` as one muted, clamped line.
- `.ec-product-card__size` as small uppercase metadata.
- Existing `.ec-product-card__quick-add` with oxblood hover/focus treatment.
- Desktop hover treatment that reveals or emphasizes Quick Add without hiding keyboard focus.
- Mobile rules that keep Quick Add usable without forcing a large persistent button on every card.

- [ ] **Step 4: Add the Hydration Edit module**

Style `.ec-shop-hydration-edit` as a full-width shallow grid:

- warm sand/ivory background
- editorial image and copy block
- three mini product cards
- oxblood CTA
- thin ink rules
- responsive collapse to one column on small screens

- [ ] **Step 5: Run existing Shop All and brand contracts**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_shop_balanced_luxury.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_shop_full_edit.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_lumenora_brand.php
```

Expected: all three PASS.

### Task 4: Render and verify the live Shop All page

**Files:**
- Verify: `shop.php`
- Verify: `partials/product-card.php`
- Verify: `css/editorial-commerce.css`
- Create if needed: `.tmp/shop-balanced-luxury-desktop.png`, `.tmp/shop-balanced-luxury-mobile.png`

**Interfaces:**
- Consumes: completed V2 markup and CSS
- Produces: visual evidence that desktop and mobile layouts remain usable

- [ ] **Step 1: Start or reuse the local PHP server**

Use the existing project server conventions from `.tmp/server.out.log` and `.tmp/server.err.log`; do not modify server configuration files.

- [ ] **Step 2: Capture desktop and mobile screenshots**

Render `shop.php` at a desktop width and a mobile width using the existing local browser/screenshot workflow if available.

- [ ] **Step 3: Inspect visual acceptance criteria**

Confirm:

- compact hero with still-life image and counts
- toolbar includes search, count, sort, and filter
- four-column desktop cards show benefit, size, rating, price, and wishlist
- Quick Add uses the existing cart handler
- Hydration Edit appears after approximately two rows and resumes the grid
- filter drawer and active filter chips still work
- mobile layout stacks without horizontal clipping

- [ ] **Step 4: Run final verification**

Run all three PHP contracts again and `git diff --check` only for `shop.php`, `partials/product-card.php`, `css/editorial-commerce.css`, and the new test file.

Expected: all tests PASS and no whitespace errors.
