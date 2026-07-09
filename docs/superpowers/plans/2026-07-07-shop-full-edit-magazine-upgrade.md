# Shop Full Edit Magazine Upgrade Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Nang cap `shop.php` thanh trai nghiem "The Full Edit", mot trang shop co cam giac nhu mo mot cuon tap chi nghe thuat va doc tung san pham theo tung chapter, nhung van giu ro muc tieu mua hang, loc, sort, wishlist, add to cart va xem nhanh.

**Architecture:** Giu server-rendered PHP + GET query state hien tai de filter/sort tiep tuc hoat dong ben vung. `shop.php` se dieu phoi data, chia san pham thanh chapter theo category, render hero, sticky filter, category dividers, mixed editorial grid va quick view shell. `partials/product-card.php` se duoc mo rong de ho tro card thuong va feature card. `css/custom.css` giu toan bo visual layer duoi namespace `.qam-shop`; `js/main.js` chi them progressive enhancement cho filter drawer, quick view modal va scroll behavior.

**Tech Stack:** PHP thuan, `products.json` qua `db.php`, Bootstrap hien co, FontAwesome hien co, CSS custom, vanilla JavaScript, local PHP smoke tests.

## Global Constraints

- Khong doi data source chinh: tiep tuc dung `products.json` va helper trong `db.php`.
- Khong them framework moi.
- Khong lam hong cac URL hien co: `shop.php`, `?category=skincare`, `?categories[]=skincare`, `?type=cleansers`, `?skinType=dry`, `?search=toner`, `?maxPrice=50`, `?sort=price_low`.
- Giu nguyen cart/wishlist hooks: `data-action="add-cart"`, `data-action="toggle-wish"`, `data-wishlist-id`, `data-id`, `data-name`, `data-price`, `data-image`.
- Giu link chi tiet san pham ve `product.php?id=...`.
- Do `header.php` da mo `<main class="flex-grow-1">`, `shop.php` chi dung wrapper `<div class="qam-shop">`, khong tao them `<main>` long nhau.
- CSS Shop phai scope bang `.qam-shop` hoac shared selector an toan nhu `:where(.qam-home, .qam-shop)`.
- Desktop uu tien trai nghiem magazine + shopping ro rang. Mobile uu tien 1 cot, bottom sheet/drawer gon, khong chen qua nhieu text tren card nho.
- Motion phai nhe, khong lam user mat vi tri dang doc.
- Tat ca text tren nut/card phai khong tran container o mobile.

---

## Design Refinements Added To The Antigravity Draft

### 1. Shop phai doc nhu mot cuon tap chi, khong chi la grid dep

Trang Shop nen co nhip doc nhu sau:

1. **Cover** - Hero editorial mo dau nhu bia tap chi.
2. **Table of contents** - Sticky filter bar dong vai tro nhu muc luc: category tabs, sort, nut Filters.
3. **Chapters** - Moi category la mot chapter rieng: Skincare, Bodycare, Suncare.
4. **Product spreads** - Card thuong la cac muc san pham de scan; feature card la "spread" lon co copy, rating, skin type, quick view va add to cart.
5. **Marginal notes** - Badge, rating, reviews, skin type tag, best seller/new duoc trinh bay nhu ghi chu bien trang.
6. **Return to cover** - Back-to-top giup quay lai bia/muc luc nhanh.

### 2. Mixed grid phai co kiem soat

Khong dung masonry tu do vi se kho so sanh san pham. Dung grid 3 cot desktop, 2 cot tablet, 1 cot mobile. Moi chapter chen 1 feature card sau 4-6 san pham dau tien neu chapter co du san pham. Feature card desktop chiem 2 cot; mobile ve 1 cot binh thuong.

### 3. Quick view la "product pagelet", khong phai modal nang

Quick view nen mo nhu mot editorial pagelet: anh lon, ten, gia, rating, reviews, skin type, type, mo ta ngan, badge, Add to Cart, View Full Details. Dong bang overlay click, nut close, ESC. Khi dong, user van o dung vi tri grid dang doc.

### 4. Filter la muc luc cua tap chi

Desktop:

- Sticky bar nam ngay duoi hero khi scroll.
- Category tabs hien tren thanh ngang.
- Sort dropdown luon hien.
- Nut Filters mo drawer ben phai cho Skin Type, Type, Price, Reset.

Mobile:

- Category tabs scroll ngang.
- Hai nut gon: Sort va Filter.
- Filter mo bottom sheet tu duoi len.

### 5. Hero anh nen dung asset co san

Dung `images/Editorial/quiet-cover.png` lam hero mac dinh vi hop concept cover. Neu can cam giac san pham/ritual hon, dung `images/Editorial/ritual-edit.png`. Khong dung hero gradient/SVG thuan.

---

## File Structure

- Modify: `shop.php`
  - Normalize GET state, build active filter tags, group products by category, render hero, sticky filters, chapters, mixed grid, quick view root.
- Modify: `partials/product-card.php`
  - Support standard card and feature card variants while preserving cart/wishlist attributes.
- Modify: `css/custom.css`
  - Add `.qam-shop` layout, hero, filter bar, drawer/bottom sheet, chapter divider, grid, product card, quick view, responsive states.
- Modify: `js/main.js`
  - Add `initShopMagazine()` for drawer, quick view, sticky states, active category tabs, ESC close, range label sync.
- Create: `scripts/test_shop_full_edit.php`
  - Static/render smoke test for the new Shop contract.
- Optional Create: `partials/shop-filter-controls.php`
  - Only create this if `shop.php` becomes too long. It should render desktop and mobile filter controls with unique IDs.

---

## Task 0: Baseline And Safety Check

**Purpose:** Hieu trang Shop hien tai va tao test gate truoc khi sua UI.

- [ ] Run git status:

```powershell
git status --short
```

Expected: note existing dirty files. Do not revert unrelated user work.

- [ ] Lint current PHP files that will be touched:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l shop.php
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l partials\product-card.php
```

Expected: both report no syntax errors before editing. If they fail before editing, record the failure and do not treat it as a regression from this plan.

- [ ] Confirm current data has required product fields:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -r 'require ''db.php''; foreach (getProducts() as $p) { foreach ([''id'',''name'',''price'',''category'',''type'',''skinType'',''rating'',''reviews'',''description'',''isBestSeller'',''isNewArrival'',''image''] as $k) { if (!array_key_exists($k, $p)) { echo ''Missing ''. $k . '' in '' . $p[''id''] . PHP_EOL; exit(1); } } } echo ''PASS product fields'' . PHP_EOL;'
```

Expected:

```text
PASS product fields
```

---

## Task 1: Create Shop Contract Test

**Purpose:** Tao test that bai truoc, sau do dung no lam checklist cho cac phase sau.

**File:** `scripts/test_shop_full_edit.php`

- [ ] Create `scripts/test_shop_full_edit.php` with checks for these strings:

```php
<?php
$root = dirname(__DIR__);
$files = [
    'shop' => $root . '/shop.php',
    'card' => $root . '/partials/product-card.php',
    'css' => $root . '/css/custom.css',
    'js' => $root . '/js/main.js',
    'products' => $root . '/products.json',
];

foreach ($files as $label => $path) {
    if (!is_file($path)) {
        fwrite(STDERR, "FAIL missing $label: $path\n");
        exit(1);
    }
}

function mustContain($content, $needle, $label) {
    if (strpos($content, $needle) === false) {
        fwrite(STDERR, "FAIL $label missing: $needle\n");
        exit(1);
    }
}

function mustNotContain($content, $needle, $label) {
    if (strpos($content, $needle) !== false) {
        fwrite(STDERR, "FAIL $label should not contain: $needle\n");
        exit(1);
    }
}

$shop = file_get_contents($files['shop']);
$card = file_get_contents($files['card']);
$css = file_get_contents($files['css']);
$js = file_get_contents($files['js']);
$products = json_decode(file_get_contents($files['products']), true);

if (!is_array($products) || count($products) < 12) {
    fwrite(STDERR, "FAIL products.json should contain a useful catalog\n");
    exit(1);
}

foreach (['Skincare', 'Bodycare', 'Suncare'] as $category) {
    $count = 0;
    foreach ($products as $product) {
        if (($product['category'] ?? '') === $category) {
            $count++;
        }
    }
    if ($count < 1) {
        fwrite(STDERR, "FAIL category has no products: $category\n");
        exit(1);
    }
}

foreach ([
    'qam-shop',
    'qam-shop-hero',
    'The Full Edit',
    'qam-shop-filter-bar',
    'qam-shop-chapter',
    'qam-shop-grid',
    'qam-feature-card',
    'qam-quick-view',
    'buildShopUrl',
    'groupProductsByChapter',
] as $needle) {
    mustContain($shop, $needle, 'shop.php');
}

foreach ([
    'data-action="add-cart"',
    'data-action="toggle-wish"',
    'qam-product-badges',
    'qam-quick-view-trigger',
    '$productCardVariant',
] as $needle) {
    mustContain($card, $needle, 'product-card.php');
}

foreach ([
    '.qam-shop',
    '.qam-shop-hero',
    '.qam-shop-filter-bar',
    '.qam-filter-drawer',
    '.qam-shop-chapter',
    '.qam-feature-card',
    '.qam-quick-view',
    '.back-to-top-btn',
] as $needle) {
    mustContain($css, $needle, 'custom.css');
}

foreach ([
    'initShopMagazine',
    'qam-quick-view-trigger',
    'qam-filter-drawer',
    'Escape',
] as $needle) {
    mustContain($js, $needle, 'main.js');
}

mustNotContain($shop, '<main class="qam-shop"', 'shop.php');

echo "PASS shop full edit contract\n";
```

- [ ] Run the test before implementation:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_shop_full_edit.php
```

Expected: `FAIL` because the current Shop does not yet include the new magazine contract.

---

## Task 2: Rebuild Shop State Without Changing Data Layer

**Purpose:** Clean up `shop.php` state so the new UI can render category chapters and filters without breaking old links.

**File:** `shop.php`

- [ ] Keep:

```php
require_once 'db.php';
require_once 'header.php';
```

- [ ] Define option arrays near the top of `shop.php`:

```php
$categoryOptions = [
    'skincare' => 'Skincare',
    'bodycare' => 'Bodycare',
    'suncare' => 'Suncare',
];

$typeOptions = [
    'cleansers' => 'Cleansers',
    'toners' => 'Toners',
    'serums' => 'Serums',
    'moisturizers' => 'Moisturizers',
    'masks' => 'Masks',
    'sunscreens' => 'Sunscreens',
];

$chapterCopy = [
    'Skincare' => 'Where gentle precision meets daily ritual.',
    'Bodycare' => 'Texture, scent, and skin-softening comfort beyond the face.',
    'Suncare' => 'Light made wearable, polished, and quietly protective.',
];
```

- [ ] Add helper `normalizeShopValues($value, array $allowedKeys): array`.
- [ ] Add helper `buildShopUrl(array $overrides = [], array $remove = []): string`.
- [ ] Add helper `groupProductsByChapter(array $products): array`.
- [ ] Preserve legacy single params by mapping:

```text
category -> categories[]
type -> types[]
skinType -> skinTypes[]
```

- [ ] Filter order:

```text
category -> type -> skinType compatibility -> maxPrice -> search -> sort
```

- [ ] Sorting behavior:

```text
best: existing product order
price_low: ascending price
price_high: descending price
new: isNewArrival first
rating: highest rating first
```

- [ ] Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l shop.php
```

Expected: no syntax errors.

---

## Task 3: Build The Editorial Shop Markup

**Purpose:** Replace the old sidebar + basic grid layout with the magazine reading structure.

**File:** `shop.php`

- [ ] Add outer wrapper:

```html
<div class="qam-shop" data-shop-magazine>
```

- [ ] Add breadcrumb above hero:

```text
Home / Shop
Home / Shop / Skincare
```

When a single category is active, show that category in breadcrumb.

- [ ] Add hero section:

```html
<section class="qam-shop-hero" aria-labelledby="qam-shop-title">
```

Hero content:

```text
Kicker: Lumenora / The Full Edit
H1: The Full Edit
Lead: Every formula, every texture, arranged like a quiet magazine shelf.
Metadata: Collection / Full Shelf / {product_count} Products
Image: images/Editorial/quiet-cover.png
```

- [ ] Add sticky filter bar after hero:

```html
<section class="qam-shop-filter-bar" aria-label="Shop filters">
```

Desktop controls:

```text
Category tabs: All, Skincare, Bodycare, Suncare
Sort select: Best Sellers, Price Low, Price High, New Arrivals, Top Rated
Filters button: opens drawer
```

Mobile controls:

```text
Category tabs horizontal scroll
Sort button or select
Filter button opens bottom sheet
```

- [ ] Add active filter tags below sticky bar:

```text
Category: Skincare
Formula: Toners
Under: $50
Search: toner
```

Each tag links to the same Shop URL with that filter removed.

- [ ] Render chapters:

```php
foreach ($chapteredProducts as $chapterName => $chapterProducts) {
    // render divider, grid, cards
}
```

Each chapter has:

```text
Kicker: Chapter 01 / Skincare
Heading: Skincare
Copy: Where gentle precision meets daily ritual.
Count: {n} formulas
```

- [ ] Empty state:

```text
No formulas matched this edit.
Try clearing one filter or returning to The Full Edit.
```

CTA: `Reset Filters`

---

## Task 4: Upgrade Product Cards

**Purpose:** Make each product feel like a magazine object while still being easy to compare and buy.

**File:** `partials/product-card.php`

- [ ] Support variant input:

```php
$productCardVariant = $productCardVariant ?? 'standard';
$cardIndex = $cardIndex ?? 0;
```

- [ ] Standard card content:

```text
Image
Badges: Best Seller, New, rating
Wishlist heart
Quick view icon
Product category/type kicker
Product name
Price
Add to Cart slide-up button
```

- [ ] Feature card content:

```text
Large image
Badges
Editorial note from shop notes or product description
Rating + reviews
Skin type tag
Type tag
Price
Add to Cart
Quick View
View Full Details
```

- [ ] Feature card placement rule in `shop.php`:

```text
For each chapter, set feature card for index 0 if chapter has 3 or fewer products.
For each chapter with more than 3 products, set feature card at index 3.
Do not make more than one feature card per chapter in first implementation.
```

- [ ] Preserve action attributes exactly:

```html
data-action="add-cart"
data-action="toggle-wish"
```

- [ ] Add quick view trigger attributes:

```html
data-quick-view-product
data-product-id
data-product-name
data-product-price
data-product-image
data-product-description
data-product-rating
data-product-reviews
data-product-type
data-product-skin-type
```

---

## Task 5: Add Quick View Modal

**Purpose:** Let users inspect a product without leaving the magazine flow.

**Files:** `shop.php`, `js/main.js`, `css/custom.css`

- [ ] Add modal root near the end of `shop.php`, before `footer.php`:

```html
<div class="qam-quick-view" id="shopQuickView" aria-hidden="true">
  <div class="qam-quick-view-backdrop" data-quick-view-close></div>
  <section class="qam-quick-view-panel" role="dialog" aria-modal="true" aria-labelledby="shopQuickViewTitle">
    <button type="button" class="qam-quick-view-close" data-quick-view-close aria-label="Close quick view">
      <i class="fa-solid fa-xmark"></i>
    </button>
    <div class="qam-quick-view-media"></div>
    <div class="qam-quick-view-copy"></div>
  </section>
</div>
```

- [ ] In `js/main.js`, add `initShopMagazine()` and call it from app init.
- [ ] Quick view open behavior:

```text
Read data attributes from clicked trigger.
Fill image, title, price, description, rating, reviews, type, skin type.
Inject Add to Cart button with same data-action and product attrs.
Inject View Full Details link to product.php?id={id}.
Set aria-hidden false and lock body scroll.
```

- [ ] Quick view close behavior:

```text
Close on backdrop click.
Close on X button.
Close on Escape.
Restore body scroll.
Return focus to the trigger that opened the panel.
```

---

## Task 6: Build Filter Drawer And Mobile Bottom Sheet

**Purpose:** Replace left sidebar with a cleaner editorial filter system.

**Files:** `shop.php`, `js/main.js`, `css/custom.css`

- [ ] Desktop drawer content:

```text
Heading: Refine The Edit
Category checkboxes
Formula Type checkboxes
Skin Type compatibility checkboxes
Max Price range
Apply Filters
Reset
```

- [ ] Mobile bottom sheet content should use the same form fields with unique IDs:

```text
mobile-cat-skincare
mobile-type-cleansers
mobile-skin-dry
mobile-max-price
```

- [ ] Desktop IDs should be unique:

```text
desktop-cat-skincare
desktop-type-cleansers
desktop-skin-dry
desktop-max-price
```

- [ ] Drawer JS behavior:

```text
Open from Filters button.
Close from overlay, close icon, Escape.
Lock body scroll while open.
Sync range label on input.
Submit as GET form.
```

---

## Task 7: CSS Art Direction

**Purpose:** Give Shop a coherent quiet art magazine look without becoming hard to use.

**File:** `css/custom.css`

- [ ] Add section comment:

```css
/* ==========================================================================
   SHOP FULL EDIT MAGAZINE
   ========================================================================== */
```

- [ ] Define `.qam-shop` tokens:

```css
.qam-shop {
  --shop-paper: #fbf7ef;
  --shop-ink: #171411;
  --shop-muted: rgba(23, 20, 17, 0.62);
  --shop-rule: rgba(23, 20, 17, 0.14);
  --shop-sage: #7b856d;
  --shop-clay: #9f6759;
  --shop-gold: #b79a63;
}
```

- [ ] Hero rules:

```text
Full-width band.
Real image background or split overlay using quiet-cover.png.
Height about 40vh desktop, min 360px, not full-screen.
Show hint of filter/content below fold.
```

- [ ] Filter bar rules:

```text
position: sticky
top: header height
backdrop-filter blur
high z-index below nav/modal
horizontal overflow safe on mobile
```

- [ ] Grid rules:

```text
Desktop: 3 columns
Tablet: 2 columns
Mobile: 1 column
Feature card desktop: span 2 columns
Feature card mobile: span 1 column
Stable image aspect ratios: standard 4/5, feature 5/4 or split
```

- [ ] Badges:

```text
Best Seller: sage
New: gold
Rating: charcoal/paper
Small pills, not oversized labels
```

- [ ] Quick view:

```text
Glass/backdrop blur
Panel max width about 980px desktop
Mobile full bottom sheet
Close button visible and reachable
```

- [ ] Accessibility/motion:

```text
Support prefers-reduced-motion
Visible focus states
No hover-only critical action on touch
```

---

## Task 8: JavaScript Interactions

**Purpose:** Add behavior without taking ownership away from server-rendered URLs.

**File:** `js/main.js`

- [ ] Add function:

```js
function initShopMagazine() {
    initShopFilterDrawer();
    initShopQuickView();
    initShopPriceRanges();
}
```

- [ ] Call it in the existing app startup sequence after current shared initializers.
- [ ] `initShopFilterDrawer()` handles drawer/bottom sheet open and close.
- [ ] `initShopQuickView()` handles quick view open, content fill, close, focus return.
- [ ] `initShopPriceRanges()` updates visible price text while range slides.
- [ ] Do not rewrite existing cart/wishlist delegated listener. New Add to Cart buttons should work because they keep `data-action="add-cart"`.

---

## Task 9: Verification

**Purpose:** Confirm the new Shop is beautiful, usable, responsive, and not broken.

- [ ] Run PHP lint:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l shop.php
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l partials\product-card.php
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l scripts\test_shop_full_edit.php
```

Expected:

```text
No syntax errors detected
```

- [ ] Run contract test:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_shop_full_edit.php
```

Expected:

```text
PASS shop full edit contract
```

- [ ] Start local server if needed:

```powershell
C:\WINDOWS\System32\WindowsPowerShell\v1.0\powershell.exe -Command "Start-Process -FilePath 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -ArgumentList @('-d','session.save_path=D:\laragon\www\Lumenora\.tmp\sessions','-S','127.0.0.1:8088','-t','D:\laragon\www\Lumenora') -WorkingDirectory 'D:\laragon\www\Lumenora' -WindowStyle Hidden"
```

- [ ] Verify URLs:

```text
http://127.0.0.1:8088/shop.php
http://127.0.0.1:8088/shop.php?category=skincare
http://127.0.0.1:8088/shop.php?category=bodycare
http://127.0.0.1:8088/shop.php?category=suncare
http://127.0.0.1:8088/shop.php?type=cleansers
http://127.0.0.1:8088/shop.php?search=toner
http://127.0.0.1:8088/shop.php?sort=price_low
http://127.0.0.1:8088/shop.php?maxPrice=50
http://127.0.0.1:8088/shop.php?skinType=dry
```

- [ ] Manual UX checks desktop:

```text
Hero looks like magazine cover, not marketing split card.
Sticky filter remains usable after scroll.
Each category reads as a chapter.
Feature card appears once per chapter.
Standard cards remain easy to compare.
Quick view opens and closes without losing scroll position.
Add to Cart still updates cart.
Wishlist still toggles heart state.
Back-to-top appears after scroll.
```

- [ ] Manual UX checks mobile:

```text
Hero does not consume entire first viewport.
Category tabs scroll horizontally.
Filter bottom sheet fits screen.
Product cards are 1 column and text does not overflow.
Feature card does not feel oversized.
Quick view is reachable and closable.
No overlapping header/filter/modal layers.
```

---

## Suggested Implementation Order

1. Phase 0 and Phase 1 first, because they protect current behavior.
2. Phase 2 next, because UI depends on clean state and chapter data.
3. Phase 3 and Phase 4 together, because grid and card variants must agree.
4. Phase 7 before heavy JS polish, because layout problems are easier to see once CSS exists.
5. Phase 5, Phase 6, and Phase 8 for interactions.
6. Phase 9 as the completion gate.

---

## Acceptance Criteria

- `shop.php` feels like "The Full Edit", a quiet art magazine catalog.
- User can browse product chapters without feeling lost.
- User can still compare names, prices, badges, ratings and product type quickly.
- Filters are easier and lighter than the old left sidebar.
- Quick view works without leaving the page.
- Cart and wishlist continue to work.
- Old URLs continue to work.
- Desktop, tablet and mobile layouts have no incoherent overlap.
- New Shop contract test passes.

---

## Notes For Future Enhancements

- Add generated editorial hero image only if current `images/Editorial/quiet-cover.png` does not feel product-specific enough.
- Add "issue number" or seasonal capsule later, for example `Issue 02 / Summer Shelf`, after the first redesign is stable.
- Add animated page progress/reading index later only if it does not distract from shopping.
- Add richer product copy later through a separate content pass, not inside the first UI implementation.
