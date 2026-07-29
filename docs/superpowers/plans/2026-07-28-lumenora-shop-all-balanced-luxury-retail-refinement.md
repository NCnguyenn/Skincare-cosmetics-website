# Lumenora Shop All Balanced Luxury Retail Refinement Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Rebalance Shop All V2 with smaller product cards, a stronger hero, a larger Hydration Edit, and deliberately responsive commerce controls.

**Architecture:** Preserve the current PHP structure and behavior. Extend the existing string-based PHP contract to lock the approved layout tokens, then implement the refinement in `css/editorial-commerce.css`; use the existing browser QA script only for render verification.

**Tech Stack:** PHP 8.3, CSS Grid/Flexbox, existing vanilla JavaScript commerce handlers, Puppeteer Core with local Chrome.

## Global Constraints

- Preserve the ivory, ink, oxblood, and sand V2 palette.
- Preserve product data, filtering, sorting, search, wishlist, product links, and `data-action="add-cart"`.
- Keep the Hydration Edit in the DOM after exactly eight product cards when at least nine products are available.
- Do not modify unrelated Home, SePay, catalog seed, or product-data work.
- Do not stage or commit implementation files from the dirty workspace unless the user explicitly requests it.

---

### Task 1: Lock the approved proportion contract

**Files:**
- Modify: `scripts/test_shop_balanced_luxury.php`
- Test: `scripts/test_shop_balanced_luxury.php`

**Interfaces:**
- Consumes: the current `css/editorial-commerce.css` source string.
- Produces: contract assertions for the five-column grid, square media, larger hero, larger Hydration Edit, and 1279px tablet breakpoint.

- [ ] **Step 1: Add failing CSS token checks**

Add the following required snippets to the CSS contract list:

```php
'grid-template-columns: repeat(5, minmax(0, 1fr));',
'aspect-ratio: 1 / 1;',
'min-height: 28rem;',
'min-height: 22rem;',
'@media (max-width: 1279.98px)',
```

- [ ] **Step 2: Run the contract and verify RED**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_shop_balanced_luxury.php
```

Expected: `FAIL editorial-commerce.css missing: grid-template-columns: repeat(5, minmax(0, 1fr));`

- [ ] **Step 3: Keep the test focused**

Confirm the test still checks the V2 PHP structure, benefit/size metadata, Quick Add, and Hydration Edit copy. Do not add screenshot pixel assertions to the PHP contract.

---

### Task 2: Rebalance desktop and tablet proportions

**Files:**
- Modify: `css/editorial-commerce.css`
- Test: `scripts/test_shop_balanced_luxury.php`

**Interfaces:**
- Consumes: existing `.ec-shop-*` and `.ec-product-card__*` class names.
- Produces: five-column wide desktop grid, three-column tablet grid, larger hero/editorial block, and wrapped tablet toolbar.

- [ ] **Step 1: Compact product media and grid**

Update the existing selectors to:

```css
.ec-product-card__media {
  aspect-ratio: 1 / 1;
}

.ec-shop-grid {
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: clamp(2rem, 3.5vw, 3.75rem) clamp(0.9rem, 1.4vw, 1.5rem);
  padding: clamp(2.5rem, 4vw, 4.5rem) clamp(1rem, 4vw, 4.5rem) clamp(5rem, 9vw, 10rem);
}
```

- [ ] **Step 2: Strengthen the hero**

Use:

```css
.ec-shop-intro {
  min-height: 28rem;
}

.ec-shop-intro h1 {
  font: 500 clamp(4.25rem, 6.75vw, 7.25rem) / 0.88 var(--font-display);
}

.ec-shop-intro__image {
  height: clamp(22rem, 34vw, 30rem);
}
```

- [ ] **Step 3: Enlarge Hydration Edit**

Use:

```css
.ec-shop-hydration-edit {
  grid-template-columns: minmax(16rem, 0.8fr) minmax(21rem, 1.35fr) minmax(20rem, 1.15fr);
  min-height: 22rem;
  margin-block: clamp(1rem, 2vw, 2rem);
}

.ec-shop-hydration-edit__image {
  min-height: 22rem;
}
```

- [ ] **Step 4: Make tablet wrapping deliberate**

Replace the 1199px breakpoint with:

```css
@media (max-width: 1279.98px) {
  .ec-shop-toolbar {
    flex-wrap: wrap;
  }

  .ec-shop-tabs {
    flex: 1 1 auto;
  }

  .ec-shop-inline-search {
    order: 3;
    width: auto;
    flex: 1 1 100%;
    margin: 0 clamp(1rem, 4vw, 4.5rem) 0.8rem;
  }

  .ec-shop-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }

  .ec-shop-hydration-edit {
    grid-template-columns: minmax(17rem, 0.85fr) minmax(22rem, 1.15fr);
  }

  .ec-shop-hydration-edit__products {
    grid-column: 1 / -1;
  }
}
```

- [ ] **Step 5: Preserve the mobile two-column layout**

Within the existing 767px breakpoint, retain:

```css
.ec-shop-grid {
  grid-template-columns: repeat(2, minmax(0, 1fr));
}

.ec-shop-hydration-edit {
  grid-template-columns: 1fr;
}

.ec-shop-hydration-edit__products {
  grid-column: auto;
}
```

- [ ] **Step 6: Run the focused contract and verify GREEN**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_shop_balanced_luxury.php
```

Expected: `PASS Balanced Luxury Commerce Shop All contract`

---

### Task 3: Verify functionality and responsive rendering

**Files:**
- Verify: `shop.php`
- Verify: `partials/product-card.php`
- Verify: `css/editorial-commerce.css`
- Verify: `.tmp/capture_shop_v2.js`

**Interfaces:**
- Consumes: the locally rendered Shop All page at `http://127.0.0.1:8088/shop.php`.
- Produces: passing PHP contracts and desktop/tablet/mobile screenshots with zero horizontal overflow.

- [ ] **Step 1: Lint all in-scope PHP**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l shop.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l partials\product-card.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l scripts\test_shop_balanced_luxury.php
```

Expected: `No syntax errors detected` for all three files.

- [ ] **Step 2: Run all Shop All and brand contracts**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_shop_balanced_luxury.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_shop_full_edit.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_lumenora_brand.php
```

Expected: all three scripts print `PASS`.

- [ ] **Step 3: Start the QA server with a writable session path**

Create `.tmp/session-data`, then run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -d 'session.save_path=.tmp/session-data' -S 127.0.0.1:8088 -t .
```

Expected: PHP development server starts without session permission warnings.

- [ ] **Step 4: Run responsive browser verification**

Run:

```powershell
node .tmp\capture_shop_v2.js
```

Expected: desktop 1440px, tablet 1024px, and mobile 390px each report `overflow: 0`, required V2 components, product metadata, and `PASS Shop Balanced Luxury responsive render checks`.

- [ ] **Step 5: Inspect screenshots**

Inspect:

```text
.tmp/shop-balanced-luxury-desktop-verified.png
.tmp/shop-balanced-luxury-tablet-verified.png
.tmp/shop-balanced-luxury-mobile-verified.png
```

Confirm:

- the hero and Hydration Edit are visually stronger than individual cards;
- desktop cards read as a five-column luxury retail grid;
- tablet toolbar wraps into deliberate groups;
- mobile remains a usable two-column storefront;
- no PHP warning text appears above the header.

- [ ] **Step 6: Review the scoped diff**

Run:

```powershell
git diff --check -- shop.php partials/product-card.php css/editorial-commerce.css scripts/test_shop_balanced_luxury.php
git status --short
```

Expected: no whitespace errors; unrelated dirty files remain untouched.

