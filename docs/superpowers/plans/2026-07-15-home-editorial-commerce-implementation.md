# Lumenora Home Editorial Commerce Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build the approved data-driven Editorial Commerce Home page with truthful catalog content, purpose-created campaign imagery, responsive layouts, and preserved commerce behavior.

**Architecture:** `index.php` owns unique catalog subset selection and semantic Home section markup. Existing shared commerce behavior and `partials/product-card.php` remain the source of truth for product cards, while a new Home-only stylesheet overrides the earlier draft without affecting Shop All. Playwright checks exercise page structure, responsiveness, product uniqueness, links, cart/wishlist hooks, newsletter submission shape, and visual output.

**Tech Stack:** PHP 8.3, server-rendered HTML, CSS Grid/Flexbox/Scroll Snap, vanilla JavaScript, Playwright, existing Lumenora catalog helpers.

## Global Constraints

- UI and marketing copy remain in English.
- Product names, brands, prices, descriptions, ratings, reviews, product images, and promotional data come only from the existing catalog.
- No invented publication endorsements, sale claims, product metadata, or readable branding inside campaign imagery.
- Preserve the existing header, footer, Shop All, shared product-card, cart, wishlist, and subscription behavior.
- Use `#F7F5F0`, `#FFFFFF`, `#171717`, hairline rules, flat surfaces, and restrained motion; no decorative gradients, shadows, glass effects, or large rounded corners.
- Do not add a frontend framework, carousel library, animation dependency, database migration, or new API.
- Maintain WCAG AA contrast, visible focus, one page-level `h1`, 44-by-44-pixel primary controls, and `prefers-reduced-motion` support.

---

## File map

- Modify `index.php`: data selection helpers, approved section order, semantic markup, truthful newsletter feedback.
- Modify `header.php`: load the Home-only stylesheet only on `index.php`.
- Create `css/home-editorial.css`: all new Home presentation and responsive rules, scoped beneath `.editorial-commerce-home`/`.ec-home`.
- Modify `scripts/check_home_layout.js`: structural, responsive, truthfulness, interaction-hook, and screenshot checks.
- Replace `images/hero_marble.png`: approved boxed hero campaign image without readable fake labels.
- Replace or retain after visual review `images/cat_skincare.png`, `images/cat_bodycare.png`, `images/cat_suncare.png`: coherent category campaign images without misleading branding.
- Do not modify `shop.php`, Shop filters, the database schema, or `partials/product-card.php` unless a failing regression proves the shared component itself is defective.

### Task 1: Lock the approved Home contract in Playwright

**Files:**
- Modify: `scripts/check_home_layout.js`
- Test: `scripts/check_home_layout.js`

**Interfaces:**
- Consumes: Home URL from `HOME_URL`, defaulting to `http://localhost:8088/`.
- Produces: non-zero exit on structural, responsive, data-integrity, or interaction-hook regression; screenshots in `HOME_SCREENSHOT_DIR`.

- [ ] **Step 1: Replace stale selectors with failing approved-flow assertions**

Add ordered section selectors and required text:

```js
const requiredSections = [
  '.ec-home-hero',
  '.ec-brand-discovery',
  '.ec-new-in-spotlight',
  '.ec-best',
  '.ec-categories',
  '.ec-seasonal-event',
  '.ec-discover-products',
  '.ec-marketplace-benefits',
  '.ec-home-newsletter',
];

const snapshot = await page.evaluate((selectors) => ({
  sectionOffsets: selectors.map((selector) => document.querySelector(selector)?.offsetTop ?? -1),
  h1Count: document.querySelectorAll('main h1').length,
  heroText: document.querySelector('.ec-home-hero')?.textContent || '',
  brands: [...document.querySelectorAll('.ec-brand-discovery__brand')].map((node) => node.textContent.trim()),
  bestIds: [...document.querySelectorAll('.ec-best [data-product-card] [data-action="add-cart"]')].map((node) => node.dataset.id),
  discoverIds: [...document.querySelectorAll('.ec-discover-products [data-product-card] [data-action="add-cart"]')].map((node) => node.dataset.id),
  newsletterAction: document.querySelector('.ec-home-newsletter form')?.getAttribute('action') || '',
}), requiredSections);

if (snapshot.sectionOffsets.some((offset) => offset < 0)) fail(`${viewport.name} missing an approved Home section`);
if (!snapshot.sectionOffsets.every((offset, index, all) => index === 0 || offset > all[index - 1])) fail(`${viewport.name} Home sections are out of order`);
if (snapshot.h1Count !== 1) fail(`${viewport.name} expected one Home h1, found ${snapshot.h1Count}`);
if (!snapshot.heroText.includes('Less routine.') || !snapshot.heroText.includes('More ritual.')) fail(`${viewport.name} missing approved hero copy`);
if (new Set(snapshot.bestIds).size !== snapshot.bestIds.length) fail(`${viewport.name} duplicate Best Seller product ids`);
if (snapshot.discoverIds.some((id) => snapshot.bestIds.includes(id))) fail(`${viewport.name} More to Discover repeats a Best Seller`);
if (snapshot.newsletterAction !== 'subscribe.php') fail(`${viewport.name} newsletter does not use subscribe.php`);
```

- [ ] **Step 2: Add responsive behavior checks**

For the mobile viewport, assert that Best Sellers scrolls horizontally with snap and the hero has a taller crop. For desktop, assert up to six Best Seller cards occupy one row when six exist:

```js
const responsive = await page.evaluate(() => {
  const best = document.querySelector('.ec-best .ec-product-grid');
  const hero = document.querySelector('.ec-home-hero');
  return {
    bestOverflowX: best ? getComputedStyle(best).overflowX : '',
    bestSnap: best ? getComputedStyle(best).scrollSnapType : '',
    heroRatio: hero ? hero.getBoundingClientRect().width / hero.getBoundingClientRect().height : 0,
    bestCount: document.querySelectorAll('.ec-best .ec-product-card').length,
  };
});

if (viewport.name === 'mobile' && responsive.bestOverflowX !== 'auto') fail('mobile Best Sellers must scroll horizontally');
if (viewport.name === 'mobile' && !responsive.bestSnap.includes('x')) fail('mobile Best Sellers must use x scroll snap');
if (viewport.name === 'desktop' && responsive.bestCount > 6) fail('desktop Best Sellers must render at most six products');
```

- [ ] **Step 3: Run the check and confirm it fails on stale draft markup**

Run:

```powershell
node scripts/check_home_layout.js
```

Expected: `FAIL` for missing `.ec-brand-discovery`, `.ec-seasonal-event`, `.ec-discover-products`, `.ec-marketplace-benefits`, and `.ec-home-newsletter`.

- [ ] **Step 4: Commit the failing contract when repository state permits an isolated commit**

```powershell
git add scripts/check_home_layout.js
git commit -m "test(home): define editorial commerce contract"
```

If the file already contains uncommitted work from the same Home redesign, preserve it and defer the commit until the complete Home change can be staged without including unrelated Shop work.

### Task 2: Implement truthful catalog selection and semantic Home markup

**Files:**
- Modify: `index.php`
- Test: `scripts/check_home_layout.js`

**Interfaces:**
- Consumes: `getProducts(): array`, `getNewArrivals(int $limit): array`, `getBestSellers(int $limit): array`, and catalog keys `id`, `name`, `brand`, `price`, `description`, `rating`, `reviews`, `category`, `type`, `image`.
- Produces: `ecUniqueProducts(array $products, int $limit, array $excludedIds = []): array`, `ecProductHasRenderableImage(array $product): bool`, `ecCatalogBrands(array $products): array`, `ecSeasonalProducts(array $products, int $limit, array $excludedIds = []): array`, and the nine approved Home sections.

- [ ] **Step 1: Add pure selection helpers**

Implement helpers with stable catalog order and ID-based exclusion:

```php
function ecUniqueProducts(array $products, int $limit, array $excludedIds = []): array {
    $selected = [];
    $seen = array_fill_keys(array_map('strval', $excludedIds), true);
    foreach ($products as $product) {
        $id = trim((string) ($product['id'] ?? ''));
        if ($id === '' || isset($seen[$id])) {
            continue;
        }
        $seen[$id] = true;
        $selected[] = $product;
        if (count($selected) >= $limit) {
            break;
        }
    }
    return $selected;
}

function ecCatalogBrands(array $products): array {
    $brands = [];
    foreach ($products as $product) {
        $brand = trim((string) ($product['brand'] ?? ''));
        if ($brand !== '') {
            $brands[mb_strtolower($brand)] = $brand;
        }
    }
    natcasesort($brands);
    return array_values($brands);
}

function ecSeasonalProducts(array $products, int $limit, array $excludedIds = []): array {
    $eligible = array_values(array_filter($products, static function (array $product): bool {
        $haystack = strtolower(implode(' ', [
            (string) ($product['category'] ?? ''),
            (string) ($product['type'] ?? ''),
            (string) ($product['name'] ?? ''),
            (string) ($product['description'] ?? ''),
        ]));
        return str_contains($haystack, 'sun') || str_contains($haystack, 'spf') || str_contains($haystack, 'hydrat');
    }));
    return ecUniqueProducts($eligible, $limit, $excludedIds);
}
```

- [ ] **Step 2: Build non-overlapping Home subsets**

```php
$allProducts = getProducts();
$newCandidates = array_values(array_filter(getNewArrivals(12), 'ecProductHasRenderableImage'));
$newSpotlight = ecUniqueProducts($newCandidates, 1)[0] ?? ecUniqueProducts(array_values(array_filter($allProducts, 'ecProductHasRenderableImage')), 1)[0] ?? null;
$usedIds = $newSpotlight ? [(string) $newSpotlight['id']] : [];
$bestProducts = ecUniqueProducts(getBestSellers(6), 6, $usedIds);
$usedIds = array_merge($usedIds, array_column($bestProducts, 'id'));
$seasonalProducts = ecSeasonalProducts($allProducts, 3, $usedIds);
$usedIds = array_merge($usedIds, array_column($seasonalProducts, 'id'));
$discoverProducts = ecUniqueProducts($allProducts, 8, $usedIds);
$catalogBrands = ecCatalogBrands($allProducts);
```

- [ ] **Step 3: Replace draft Home markup in the approved order**

Use semantic sections with these stable selectors:

```php
<main class="ec-home">
  <section class="ec-home-hero" aria-labelledby="ec-home-title">...</section>
  <?php if (count($catalogBrands) >= 2): ?><section class="ec-brand-discovery" aria-labelledby="ec-brands-title">...</section><?php endif; ?>
  <?php if ($newSpotlight): ?><section class="ec-new-in-spotlight" aria-labelledby="ec-new-title">...</section><?php endif; ?>
  <?php if ($bestProducts): ?><section class="ec-best ec-home-section" aria-labelledby="ec-best-title">...</section><?php endif; ?>
  <section class="ec-categories ec-home-section" aria-labelledby="ec-categories-title">...</section>
  <section class="ec-seasonal-event" aria-labelledby="ec-seasonal-title">...</section>
  <?php if ($discoverProducts): ?><section class="ec-discover-products ec-home-section" aria-labelledby="ec-discover-title">...</section><?php endif; ?>
  <section class="ec-marketplace-benefits" aria-labelledby="ec-benefits-title">...</section>
  <section class="ec-home-newsletter" aria-labelledby="ec-newsletter-title">...</section>
</main>
```

In New In Spotlight, render catalog values conditionally and use an actual delegated cart button:

```php
<button type="button"
  class="ec-button ec-button--ink"
  data-action="add-cart"
  data-id="<?php echo ecHomeEsc($newSpotlight['id']); ?>"
  data-name="<?php echo ecHomeEsc($newSpotlight['name']); ?>"
  data-price="<?php echo ecHomeEsc((float) $newSpotlight['price']); ?>"
  data-image="<?php echo ecHomeEsc($newSpotlight['image']); ?>">
  ADD TO BAG
</button>
```

Use `partials/product-card.php` for every Best Sellers and More to Discover card. The Home newsletter form must be:

```php
<form action="subscribe.php" method="post" class="ec-home-newsletter__form">
  <label class="visually-hidden" for="ec-home-email">Email address</label>
  <input id="ec-home-email" name="email" type="email" autocomplete="email" placeholder="Email address" required>
  <button type="submit">SUBSCRIBE</button>
</form>
<p class="ec-home-newsletter__status" role="status" aria-live="polite">
  <?php echo isset($_GET['subscribed']) ? ($_GET['subscribed'] === '1' ? 'Thank you for subscribing.' : 'Please enter a valid email address.') : ''; ?>
</p>
```

- [ ] **Step 4: Run PHP lint and the structural check**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l index.php
node scripts/check_home_layout.js
```

Expected: PHP reports `No syntax errors detected`; structural selectors pass while visual/responsive checks may still fail until Task 3.

- [ ] **Step 5: Commit the data and markup slice when it can be isolated**

```powershell
git add index.php scripts/check_home_layout.js
git commit -m "feat(home): build truthful editorial commerce flow"
```

### Task 3: Add the scoped responsive visual system

**Files:**
- Create: `css/home-editorial.css`
- Modify: `header.php`
- Test: `scripts/check_home_layout.js`

**Interfaces:**
- Consumes: stable `.ec-*` section selectors from Task 2 and existing Cormorant Garamond/Manrope font variables.
- Produces: boxed `16:7` desktop hero, six-column Best Sellers, three category columns, four/three/two discovery grid, mobile snap scroller, and Home-only header refinements.

- [ ] **Step 1: Load the Home stylesheet conditionally**

After `css/editorial-commerce.css` in `header.php`, add:

```php
<?php if ($current_page === 'index.php'): ?>
  <link rel="stylesheet" href="css/home-editorial.css?v=<?php echo filemtime(__DIR__ . '/css/home-editorial.css'); ?>">
<?php endif; ?>
```

- [ ] **Step 2: Create scoped desktop styles**

Define Home tokens and major layouts:

```css
.editorial-commerce-home {
  --home-paper: #f7f5f0;
  --home-white: #fff;
  --home-ink: #171717;
  --home-muted: rgba(23, 23, 23, 0.64);
  --home-rule: rgba(23, 23, 23, 0.18);
  background: var(--home-paper);
  color: var(--home-ink);
}

.editorial-commerce-home .ec-home-hero {
  position: relative;
  aspect-ratio: 16 / 7;
  max-width: 1380px;
  margin: clamp(1rem, 2.6vw, 2.5rem) auto 0;
  background: #27231f url('../images/hero_marble.png') center / cover no-repeat;
  overflow: hidden;
}

.editorial-commerce-home .ec-best .ec-product-grid {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: clamp(0.75rem, 1.35vw, 1.5rem);
}

.editorial-commerce-home .ec-category-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 1px;
}

.editorial-commerce-home .ec-discover-products .ec-product-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
}
```

Implement complete styles for typography, section rules, focus states, New In split, seasonal campaign, marketplace strip, newsletter, product-card overrides, image aspect ratios, and hover/reveal behavior. Keep all selectors under `.editorial-commerce-home`.

- [ ] **Step 3: Add tablet and mobile behavior**

```css
@media (max-width: 1023.98px) {
  .editorial-commerce-home .ec-best .ec-product-grid,
  .editorial-commerce-home .ec-discover-products .ec-product-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}

@media (max-width: 767.98px) {
  .editorial-commerce-home .ec-home-hero {
    min-height: 36rem;
    aspect-ratio: auto;
    margin-inline: 1rem;
    background-position: 58% center;
  }

  .editorial-commerce-home .ec-best .ec-product-grid {
    display: flex;
    gap: 0.8rem;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scrollbar-width: none;
  }

  .editorial-commerce-home .ec-best .ec-product-card-cell {
    flex: 0 0 min(72vw, 17rem);
    scroll-snap-align: start;
  }

  .editorial-commerce-home .ec-category-grid,
  .editorial-commerce-home .ec-marketplace-benefits__grid {
    grid-template-columns: 1fr;
  }

  .editorial-commerce-home .ec-discover-products .ec-product-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (prefers-reduced-motion: reduce) {
  .editorial-commerce-home *,
  .editorial-commerce-home *::before,
  .editorial-commerce-home *::after {
    scroll-behavior: auto !important;
    transition-duration: 0.01ms !important;
    animation-duration: 0.01ms !important;
  }
}
```

- [ ] **Step 4: Run layout checks at all viewports**

Run:

```powershell
node scripts/check_home_layout.js
```

Expected: `Home layout checks passed.` and fresh desktop/tablet/mobile screenshots.

- [ ] **Step 5: Commit the visual-system slice**

```powershell
git add header.php css/home-editorial.css
git commit -m "feat(home): add responsive editorial visual system"
```

### Task 4: Create and verify campaign imagery

**Files:**
- Replace: `images/hero_marble.png`
- Replace if needed: `images/cat_skincare.png`
- Replace if needed: `images/cat_bodycare.png`
- Replace if needed: `images/cat_suncare.png`
- Test: `scripts/check_home_layout.js`

**Interfaces:**
- Consumes: image slots and focal positions defined in Task 3.
- Produces: locally stored campaign assets with no legible invented brand labels.

- [ ] **Step 1: Generate the hero image with the image-generation workflow**

Use this art direction:

```text
Wide 16:7 premium editorial beauty still life for a multi-brand retailer, pale ivory marble slab on a warm dark-brown tabletop, angled late-afternoon sunlight and long architectural shadows, several elegant unbranded cosmetic vessels in amber glass, frosted glass and brushed gold, one restrained eucalyptus branch, sophisticated magazine photography, realistic materials, generous dark negative space on the left for white headline typography, products concentrated on the center-right, no people, no logos, no labels, no readable text, no watermark, no border, photorealistic.
```

- [ ] **Step 2: Visually inspect category assets**

Accept an asset only if it clearly communicates its category, has no misleading readable branding, crops cleanly to the designed frame, and maintains overlay-title contrast. Regenerate only the assets that fail those checks.

- [ ] **Step 3: Re-run screenshots and inspect crops**

Run:

```powershell
node scripts/check_home_layout.js
```

Expected: passing checks and coherent hero/category crops at 1440, 900, and 390 pixels.

- [ ] **Step 4: Commit approved assets**

```powershell
git add images/hero_marble.png images/cat_skincare.png images/cat_bodycare.png images/cat_suncare.png
git commit -m "feat(home): add editorial campaign imagery"
```

### Task 5: Verify commerce behavior and regression safety

**Files:**
- Modify only if a failing check requires it: `scripts/check_home_layout.js`, `index.php`, `css/home-editorial.css`, `header.php`
- Test: `scripts/check_home_layout.js`, existing PHP test scripts

**Interfaces:**
- Consumes: completed Home DOM and existing delegated `[data-action="add-cart"]` / `[data-action="toggle-wish"]` behavior.
- Produces: verified Home page and evidence screenshots.

- [ ] **Step 1: Add a functional Playwright interaction assertion**

On desktop, clear local storage, click the New In `ADD TO BAG`, and assert the stored cart contains the clicked catalog ID; then toggle the first Best Seller wishlist button and assert the stored wishlist contains its ID:

```js
await page.evaluate(() => {
  localStorage.setItem('glowcare_cart', '[]');
  localStorage.setItem('glowcare_wishlist', '[]');
});
const spotlightButton = page.locator('.ec-new-in-spotlight [data-action="add-cart"]');
const spotlightId = await spotlightButton.getAttribute('data-id');
await spotlightButton.click();
const cartIds = await page.evaluate(() => JSON.parse(localStorage.getItem('glowcare_cart') || '[]').map((item) => item.id));
if (!cartIds.includes(spotlightId)) fail('New In add-to-cart hook did not update the cart');

const wishButton = page.locator('.ec-best [data-action="toggle-wish"]').first();
const wishId = await wishButton.getAttribute('data-id');
await wishButton.click();
const wishIds = await page.evaluate(() => JSON.parse(localStorage.getItem('glowcare_wishlist') || '[]').map((item) => item.id));
if (!wishIds.includes(wishId)) fail('Best Seller wishlist hook did not update the wishlist');
```

- [ ] **Step 2: Run lint and project checks**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l index.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l header.php
node scripts/check_home_layout.js
node scripts/check_shop_layout.js
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_shop_full_edit.php
```

Expected: both PHP files report no syntax errors; Home and Shop layout checks pass; the Shop edit regression script passes.

- [ ] **Step 3: Inspect final screenshots**

Review the generated mobile, tablet, and desktop screenshots for text contrast, crop, visual rhythm, card alignment, footer transition, and any horizontal overflow. Fix only evidence-backed defects and rerun the complete check set.

- [ ] **Step 4: Review the final diff and commit the completed implementation if cleanly separable**

```powershell
git diff --check
git status --short
git diff -- index.php header.php css/home-editorial.css scripts/check_home_layout.js
```

Stage only Home implementation files and approved campaign assets. Do not stage unrelated Shop work. Use:

```powershell
git commit -m "feat(home): deliver editorial commerce experience"
```

Only commit when the staged diff contains the intended Home implementation and no unrelated user changes.
