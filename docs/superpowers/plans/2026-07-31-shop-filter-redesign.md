# Shop Filter Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Implement the approved Editorial Minimal Shop toolbar with Home-aligned colors while preserving all existing filter behavior.

**Architecture:** Keep PHP GET filtering and the existing drawer JavaScript intact. Change only the server-rendered control semantics in `shop.php` and scoped Shop/drawer presentation rules in `css/editorial-commerce.css` and `css/custom.css`, protected by a source-level PHP contract test.

**Tech Stack:** PHP 8.3 templates, HTML, CSS, existing vanilla JavaScript hooks, standalone PHP contract tests.

## Global Constraints

- Reuse `#f7f4ee`, `#fffdf8`, `#171717`, `rgba(23, 23, 23, 0.66)`, `rgba(23, 23, 23, 0.18)`, and `#7e2731` from Home.
- Do not change filter normalization, product matching, sorting, URL generation, drawer focus handling, auto-submit behavior, or available facets.
- Keep category links and active-filter chips functional without JavaScript.
- Prevent horizontal page overflow at desktop, tablet, and mobile widths.

---

### Task 1: Lock the approved toolbar contract

**Files:**
- Create: `tests/shop_filter_ui_contract_test.php`
- Inspect: `shop.php`
- Inspect: `css/editorial-commerce.css`
- Inspect: `css/custom.css`

**Interfaces:**
- Consumes: static Shop template markup and scoped CSS selectors.
- Produces: a standalone contract executable with the repository PHP binary.

- [ ] **Step 1: Write the failing contract test**

Create `tests/shop_filter_ui_contract_test.php` with assertions for:

```php
<?php
declare(strict_types=1);

function shopFilterAssert(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$shop = (string) file_get_contents(__DIR__ . '/../shop.php');
$shopCss = (string) file_get_contents(__DIR__ . '/../css/editorial-commerce.css');
$drawerCss = (string) file_get_contents(__DIR__ . '/../css/custom.css');

shopFilterAssert(str_contains($shop, 'ec-active-filters__label'), 'Active filters need a visible group label.');
shopFilterAssert(str_contains($shop, 'aria-current="page"'), 'The active category needs aria-current.');
shopFilterAssert(str_contains($shop, 'ec-filter-tag__remove'), 'Filter chips need a dedicated remove affordance.');
shopFilterAssert(str_contains($shop, 'visually-hidden">Remove'), 'Filter removal needs screen-reader text.');
shopFilterAssert(str_contains($shop, 'id="filterDrawerTrigger"') && str_contains($shop, 'id="filterForm"'), 'Existing drawer/form hooks changed.');
shopFilterAssert(str_contains($shop, 'data-shop-filter-auto-submit'), 'Auto-submit hooks changed.');

foreach (['#f7f4ee', '#fffdf8', '#171717', '#7e2731'] as $token) {
    shopFilterAssert(str_contains(strtolower($shopCss), $token), "Shop toolbar is missing Home token {$token}.");
}
shopFilterAssert(str_contains($shopCss, '.editorial-commerce-shop .ec-active-filters__label'), 'Active-filter label styling is missing.');
shopFilterAssert(str_contains($shopCss, '.editorial-commerce-shop .ec-filter-tag__remove'), 'Chip remove styling is missing.');
shopFilterAssert(str_contains($shopCss, 'overflow-x: auto'), 'Responsive horizontal scrolling is missing.');
shopFilterAssert(str_contains($drawerCss, '.qam-filter-drawer'), 'Filter drawer styling is missing.');
shopFilterAssert(str_contains(strtolower($drawerCss), '#7e2731'), 'Filter drawer is not aligned with the Home oxblood accent.');

echo "PASS shop filter UI contract\n";
```

- [ ] **Step 2: Run the contract and verify RED**

Run: `& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\shop_filter_ui_contract_test.php`

Expected: `FAIL: Active filters need a visible group label.`

---

### Task 2: Implement semantic toolbar and active-filter markup

**Files:**
- Modify: `shop.php:298-331`
- Test: `tests/shop_filter_ui_contract_test.php`

**Interfaces:**
- Consumes: `$isAllActive`, `$categoryTabState`, `$activeFilterTags`, `buildShopUrl()`, and `shopEsc()`.
- Produces: `.ec-shop-toolbar`, `.ec-active-filters__label`, `.ec-filter-tag__remove`, and unchanged drawer/form IDs for CSS and JavaScript.

- [ ] **Step 1: Add active-category semantics and structured chip markup**

Add `aria-current="page"` to the active category link, retain every existing URL expression, replace the filter glyph with the existing Font Awesome sliders icon, and structure the active row as:

```php
<div class="ec-active-filters" aria-label="Active filters">
  <span class="ec-active-filters__label">Active filters</span>
  <div class="ec-active-filters__chips">
    <?php foreach ($activeFilterTags as $tag): ?>
      <a href="<?php echo shopEsc($tag['href']); ?>" class="ec-filter-tag">
        <span><?php echo shopEsc($tag['label']); ?></span>
        <span class="ec-filter-tag__remove" aria-hidden="true">&times;</span>
        <span class="visually-hidden">Remove <?php echo shopEsc($tag['label']); ?></span>
      </a>
    <?php endforeach; ?>
  </div>
  <a href="shop.php" class="ec-filter-clear">Clear all</a>
</div>
```

- [ ] **Step 2: Verify PHP syntax**

Run: `& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l shop.php`

Expected: `No syntax errors detected in shop.php`.

---

### Task 3: Apply the approved Home-aligned presentation

**Files:**
- Modify: `css/editorial-commerce.css:1508-1640`
- Modify: `css/editorial-commerce.css:1813-1870`
- Modify: `css/custom.css:7750-7950`
- Test: `tests/shop_filter_ui_contract_test.php`

**Interfaces:**
- Consumes: markup classes from Task 2 and existing drawer classes.
- Produces: scoped desktop/mobile Shop toolbar and drawer presentation; no JavaScript API.

- [ ] **Step 1: Define and apply Home palette tokens**

Add scoped custom properties:

```css
.editorial-commerce-shop {
  --shop-filter-ivory: #f7f4ee;
  --shop-filter-paper: #fffdf8;
  --shop-filter-ink: #171717;
  --shop-filter-muted: rgba(23, 23, 23, 0.66);
  --shop-filter-rule: rgba(23, 23, 23, 0.18);
  --shop-filter-oxblood: #7e2731;
}
```

Use paper/ivory surfaces, charcoal text, Home rules, an oxblood active underline, and a charcoal Filters button with visible `:hover` and `:focus-visible` states.

- [ ] **Step 2: Style active filters**

Implement `.ec-active-filters__label`, `.ec-active-filters__chips`, `.ec-filter-tag__remove`, and `.ec-filter-clear` so chips remain compact, readable, and individually removable.

- [ ] **Step 3: Implement responsive controls**

At `max-width: 991.98px`, retain horizontally scrolling category tabs and place actions on their own row. At `max-width: 767.98px`, hide product count, give Filters and Sort equal-width touch targets, and make the chip list horizontally scrollable without page overflow.

- [ ] **Step 4: Align the drawer palette**

Update drawer surfaces, rules, checked option background/border, close button, reset action, focus rings, and selected controls to charcoal and `#7e2731`. Preserve dimensions, transitions, and interaction selectors.

- [ ] **Step 5: Run the contract and verify GREEN**

Run: `& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\shop_filter_ui_contract_test.php`

Expected: `PASS shop filter UI contract`.

---

### Task 4: Regression and visual verification

**Files:**
- Verify: `shop.php`
- Verify: `css/editorial-commerce.css`
- Verify: `css/custom.css`
- Verify: `tests/shop_filter_ui_contract_test.php`

**Interfaces:**
- Consumes: completed Shop filter implementation.
- Produces: verification evidence only.

- [ ] **Step 1: Run relevant PHP contracts**

Run `tests/shop_filter_ui_contract_test.php`, `tests/global_chrome_contract_test.php`, and `tests/product_card_ui_contract_test.php` with the PHP 8.3 binary.

Expected: all three commands print `PASS` and exit `0`.

- [ ] **Step 2: Run the storefront browser harness**

Run: `node scripts\check_user_ui.js`

Expected: browser checks complete without runtime errors, broken images, or horizontal overflow.

- [ ] **Step 3: Inspect the diff**

Run:

```powershell
git diff --check
git diff -- shop.php css/editorial-commerce.css css/custom.css tests/shop_filter_ui_contract_test.php
```

Expected: no whitespace errors; no filter-logic or JavaScript changes.
