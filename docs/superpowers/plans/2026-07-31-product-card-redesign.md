# Product Card Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Redesign the shared Lumenora product card so it has a premium editorial hierarchy, intentional hover/focus motion, visible add-to-cart action, and responsive behavior without changing commerce hooks.

**Architecture:** Keep product data and action hooks in `partials/product-card.php`. Put the new component styling in a focused `css/product-card.css` loaded after the existing storefront styles so both Shop All and homepage cards share one final visual contract. Protect the markup and CSS contract with a lightweight PHP test.

**Tech Stack:** PHP 8.3, semantic HTML, CSS custom properties/transitions, existing Font Awesome icons, PHP contract tests, Puppeteer smoke checks.

## Global Constraints

- Preserve `data-action="quick-view"`, `data-action="toggle-wish"`, and `data-action="add-cart"` hooks and their existing data attributes.
- Keep product links, image fallback behavior, escaped output, price formatting, tag rendering, and responsive no-overflow behavior intact.
- Use the existing Lumenora palette: warm ivory, charcoal ink, muted sand, oxblood, and antique-gold rating accents.
- Respect `prefers-reduced-motion: reduce` and keep touch layouts usable without hover.

---

### Task 1: Add the failing product-card UI contract test

**Files:**
- Create: `tests/product_card_ui_contract_test.php`

**Interfaces:**
- Consumes: `partials/product-card.php`, `css/product-card.css`, `header.php`.
- Produces: a deterministic `PASS`/`FAIL` contract covering the new component structure and final stylesheet loading order.

- [ ] **Step 1: Write the failing test**

Create a PHP test that reads the three source files and asserts:

```php
<?php

$root = dirname(__DIR__);
$card = (string) file_get_contents($root . '/partials/product-card.php');
$styles = $root . '/css/product-card.css';
$header = (string) file_get_contents($root . '/header.php');

function productCardContractFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function productCardContractAssert(bool $condition, string $message): void {
    if (!$condition) productCardContractFail($message);
}

productCardContractAssert(str_contains($card, 'ec-product-card__badges'), 'Card needs a dedicated badge wrapper');
productCardContractAssert(str_contains($card, 'ec-product-card__actions-top'), 'Card needs the action cluster hook');
productCardContractAssert(str_contains($card, 'ec-product-card__details'), 'Card needs a compact size/details row');
productCardContractAssert(str_contains($card, 'data-action="add-cart"'), 'Add-to-cart action hook must remain intact');
productCardContractAssert(is_file($styles), 'Focused product-card stylesheet must exist');

$css = is_file($styles) ? (string) file_get_contents($styles) : '';
productCardContractAssert(str_contains($css, '.ec-product-card:hover .ec-product-card__media img'), 'Image hover motion contract is missing');
productCardContractAssert(str_contains($css, '.ec-product-card:focus-within .ec-product-card__quick-add'), 'Keyboard focus action contract is missing');
productCardContractAssert(str_contains($css, '@media (prefers-reduced-motion: reduce)'), 'Reduced-motion contract is missing');
productCardContractAssert(str_contains($css, '@media (max-width: 700px)'), 'Mobile card contract is missing');
productCardContractAssert(str_contains($header, 'css/product-card.css'), 'Product-card stylesheet must be loaded by the shared header');

echo "PASS product card UI contract\n";
```

- [ ] **Step 2: Run the test to verify it fails**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests\product_card_ui_contract_test.php
```

Expected: `FAIL: Card needs a dedicated badge wrapper` or `FAIL: Focused product-card stylesheet must exist`, because the redesign has not been implemented yet.

### Task 2: Implement the shared markup and visual system

**Files:**
- Modify: `partials/product-card.php`
- Create: `css/product-card.css`
- Modify: `header.php:64-72`

**Interfaces:**
- Consumes: the existing normalized `$product` variables and commerce data attributes.
- Produces: `.ec-product-card__badges`, `.ec-product-card__actions-top`, `.ec-product-card__details`, responsive card styling, hover/focus states, and a stylesheet link loaded after `global-chrome.css`.

- [ ] **Step 1: Update the PHP structure without changing data behavior**

Wrap the existing tag include in `.ec-product-card__badges`, keep the `NEW` branch and product-tag include, preserve both icon buttons and all existing `data-*` attributes, and group size plus rating metadata in `.ec-product-card__details`.

- [ ] **Step 2: Add the focused stylesheet**

Implement the approved visual system: ivory card surfaces, soft sand media frames, image scale/translate hover, badge pills, circular icon controls, serif product name, uppercase metadata, gold stars, a visible ink add-to-cart button with oxblood hover, focus-visible states, two-column mobile layout, and reduced-motion overrides.

- [ ] **Step 3: Load the stylesheet last**

Add the cache-busted link after `css/global-chrome.css` in `header.php`:

```php
<link rel="stylesheet" href="css/product-card.css?v=<?php echo filemtime(__DIR__ . '/css/product-card.css'); ?>">
```

### Task 3: Verify the component and storefront regression surface

**Files:**
- Test: `tests/product_card_ui_contract_test.php`
- Verify: `partials/product-card.php`, `css/product-card.css`, `header.php`

**Interfaces:**
- Consumes: the implemented shared card and existing UI smoke suite.
- Produces: fresh PHP syntax, UI contract, user navigation, and responsive runtime evidence.

- [ ] **Step 1: Run focused syntax and contract checks**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php -l partials\product-card.php
& $php -l header.php
& $php tests\product_card_ui_contract_test.php
```

Expected: all commands exit 0 and the contract prints `PASS product card UI contract`.

- [ ] **Step 2: Run the existing product/home/shop contracts**

Run:

```powershell
& $php tests\home_product_contract_test.php
& $php tests\home_newsletter_footer_density_contract_test.php
& $php scripts\test_home_catalog.php
& $php scripts\test_shop_balanced_luxury.php
```

Expected: all commands print `PASS` and exit 0.

- [ ] **Step 3: Run the browser smoke suite at desktop and mobile sizes**

Run:

```powershell
$env:UI_BASE_URL = 'http://Lumenora.test/'
node scripts\check_user_ui.js
```

Expected: the suite completes without broken images, horizontal overflow, runtime errors, or broken cart/wishlist action contracts.

- [ ] **Step 4: Inspect the final diff**

Run:

```powershell
git diff --check
git status --short
```

Expected: no whitespace errors and only the planned product-card files are changed.
