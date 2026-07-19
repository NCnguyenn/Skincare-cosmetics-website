# Home Mockup Exact Integration Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Rebuild Lumenora Home to closely match the approved desktop and mobile mockups while integrating every visible mockup brand and product into the real Shop, Product, Wishlist, Cart, and Checkout flows.

**Architecture:** Extend the canonical JSON catalog and re-runnable SQL seed with a focused mockup collection, then select those records through `lib/home_catalog.php`. Render dedicated desktop and mobile Home compositions with shared commerce hooks, Home-specific header/footer variants, and one fully scoped responsive stylesheet. Validate source contracts, catalog consistency, browser behavior, and fresh full-page screenshots.

**Tech Stack:** PHP 8.3 server-rendered templates, JSON and MySQL seed data, CSS media queries, existing delegated JavaScript commerce actions, PHP contract tests, Playwright browser checks, and local WebP/PNG assets.

## Global Constraints

- Preserve all unrelated dirty worktree changes and never reset or overwrite them.
- Keep `data-action="add-cart"` and `data-action="toggle-wish"` as the shared interaction contract.
- Keep canonical product ID, brand, name, USD price, rating, review count, and image consistent across Home, Shop, Product, Wishlist, Cart, and Checkout.
- Use real HTML/CSS components; never use either flattened mockup as a full-page background.
- Desktop and mobile may use different curated records, but hidden variants must not remain keyboard- or screen-reader-accessible.
- No horizontal overflow at 390, 768, 1024, 1280, or 1440 CSS pixels.
- All touch actions must be at least 44 CSS pixels high and visible without hover.

---

### Task 1: Lock the mockup catalog contract and add canonical records

**Files:**
- Modify: `scripts/test_home_catalog.php`
- Modify: `products.json`
- Modify: `database/seeds/001_catalog.sql`
- Modify: `lib/home_catalog.php`

**Interfaces:**
- Consumes: `getProducts()`, JSON product fields, SQL `brands`, `products`, and `product_images` tables.
- Produces: `ecHomeMockupProductIds(): array`, `ecHomeMockupBrands(): array`, and canonical catalog records addressable by `getProductById()`.

- [ ] **Step 1: Write the failing catalog assertions**

Extend `scripts/test_home_catalog.php` with exact required records:

```php
$requiredBrands = [
    'Aurelis', 'Flora Vita', 'Vetiver', 'Solis', 'Neroli Lab', 'Atmos',
    'Alder Botanicals', 'Azure Botanica', 'Florena Naturals',
    'Maree Skincare', 'Verdant Apothecary', 'Lumenora',
];

$requiredProducts = [
    'lumenora-botanical-renewal-serum' => ['Lumenora', 'Botanical Renewal Serum', 78.00, 128],
    'lumenora-replenish-barrier-cream' => ['Lumenora', 'Replenish Barrier Cream', 68.00, 96],
    'lumenora-probiotic-treatment-essence' => ['Lumenora', 'Probiotic Treatment Essence', 62.00, 74],
    'lumenora-daily-radiance-spf-50' => ['Lumenora', 'Daily Radiance SPF 50', 48.00, 112],
    'aurelis-nourish-renew-ritual' => ['Aurelis', 'Nourish & Renew Ritual', 92.00, 84],
    'flora-vita-calm-balance-ritual' => ['Flora Vita', 'Calm & Balance Ritual', 86.00, 72],
    'solis-protect-glow-ritual' => ['Solis', 'Protect & Glow Ritual', 88.00, 91],
    'alder-radiance-botanical-serum' => ['Alder Botanicals', 'Radiance Botanical Serum', 68.00, 120],
    'florena-nourish-restore-cream' => ['Florena Naturals', 'Nourish Restore Cream', 78.00, 98],
    'azure-purify-cleansing-oil' => ['Azure Botanica', 'Purify Cleansing Oil', 42.00, 64],
    'maree-radiance-serum' => ['Maree Skincare', 'Radiance Serum', 68.00, 120],
    'verdant-nourish-cream' => ['Verdant Apothecary', 'Nourish Cream', 78.00, 98],
    'solis-daily-mineral-spf-30' => ['Solis', 'Daily Mineral SPF 30', 36.00, 76],
];
```

Parse `products.json`, assert each ID exists once, compare brand/name/price/reviews exactly, assert positive stock and non-empty image, and assert the SQL seed contains each ID, brand, and canonical price.

- [ ] **Step 2: Run the catalog test and verify RED**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_home_catalog.php
```

Expected: `FAIL` on the first missing mockup brand or product.

- [ ] **Step 3: Add focused catalog constants and selectors**

Implement these exact helper signatures in `lib/home_catalog.php`:

```php
function ecHomeMockupBrands(): array;
function ecHomeMockupProductIds(string $viewport): array;
function ecHomeProductsByIds(array $products, array $ids): array;
```

`ecHomeMockupProductIds('desktop-best')`, `desktop-ritual`, `mobile-best`, and `mobile-ritual` must return IDs in mockup order and `ecHomeProductsByIds()` must preserve that order while rejecting duplicates.

- [ ] **Step 4: Add JSON and SQL catalog records**

Add the twelve named brands and thirteen products above to `products.json` and `database/seeds/001_catalog.sql`. Use SKU prefix `LM-MOCK-`, stable legacy IDs equal to the required keys, active status, positive stock, suitable Skincare/Suncare types, the exact canonical prices, and re-runnable `ON DUPLICATE KEY UPDATE` statements. Add primary `product_images` records using the local paths delivered in Task 2.

- [ ] **Step 5: Run the catalog test and verify GREEN**

Run the same PHP command. Expected: `PASS Home catalog selection contract` with all exact integration assertions succeeding.

- [ ] **Step 6: Commit the catalog unit if requested**

```powershell
git add scripts/test_home_catalog.php products.json database/seeds/001_catalog.sql lib/home_catalog.php
git commit -m "feat: integrate home mockup catalog"
```

---

### Task 2: Create and validate the mockup image asset set

**Files:**
- Create: `images/home-mockup/hero-desktop.webp`
- Create: `images/home-mockup/hero-mobile.webp`
- Create: `images/home-mockup/cover-story.webp`
- Create: `images/home-mockup/concern-hydration.webp`
- Create: `images/home-mockup/concern-brightening.webp`
- Create: `images/home-mockup/concern-sensitivity.webp`
- Create: `images/home-mockup/concern-anti-aging.webp`
- Create: `images/home-mockup/products/*.webp`
- Create: `scripts/test_home_mockup_assets.php`

**Interfaces:**
- Consumes: the approved flattened mockups and the required image paths from Task 1.
- Produces: local optimized assets with deterministic dimensions and valid paths for the catalog and Home templates.

- [ ] **Step 1: Write the failing asset test**

Create `scripts/test_home_mockup_assets.php` to assert every required path exists, is a decodable image, and meets these minimums: desktop hero 1600×700, mobile hero 720×800, cover story 1200×500, concern images 500×300, product images 480×600.

- [ ] **Step 2: Run the asset test and verify RED**

Run the PHP asset test. Expected: `FAIL: missing images/home-mockup/hero-desktop.webp`.

- [ ] **Step 3: Generate or derive the local assets**

Use the approved mockups as composition references. Produce warm directional-light skincare editorial images with no embedded UI text, logos, watermarks, or fake publication marks. Product files use their catalog IDs as filenames so the JSON and SQL paths remain obvious.

- [ ] **Step 4: Run the asset test and verify GREEN**

Run the same PHP command. Expected: `PASS Home mockup asset contract`.

---

### Task 3: Replace Home content with exact desktop and mobile compositions

**Files:**
- Modify: `scripts/test_home_editorial_commerce.php`
- Modify: `index.php`
- Modify: `partials/product-card.php`

**Interfaces:**
- Consumes: `ecHomeMockupBrands()`, `ecHomeMockupProductIds()`, `ecHomeProductsByIds()`, and the shared product action hooks.
- Produces: the exact approved section order plus `.home-only-desktop` and `.home-only-mobile` presentation variants.

- [ ] **Step 1: Rewrite the Home contract test for the approved mockups**

Assert this order: hero, brands, concerns, best sellers, cover story, ritual edit, ritual steps, community reviews, newsletter. Assert the exact desktop and mobile brand labels, product names, prices, hero labels, `THE RITUAL EDIT`, `LOVED BY OUR COMMUNITY`, and both delegated action hooks.

- [ ] **Step 2: Run the Home contract and verify RED**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts\test_home_editorial_commerce.php
```

Expected: `FAIL` on missing exact mockup content or responsive variant markers.

- [ ] **Step 3: Implement the curated Home data and markup**

In `index.php`, load the four curated product arrays by ID. Render the approved copy and exact brand rails. Use meaningful links for Shop concerns and brand filters. Render desktop and mobile product sets as separate containers whose accessibility state is synchronized by CSS and the browser script.

- [ ] **Step 4: Add a Home card variant without changing other pages**

Allow `partials/product-card.php` to accept `mockup-desktop` and `mockup-mobile` variants. Both variants retain real Product links, `data-action="add-cart"`, `data-action="toggle-wish"`, canonical fields, ratings, and persistent Add to Bag controls.

- [ ] **Step 5: Run the Home contract and verify GREEN for markup**

Expected: contract passes all content and order assertions; CSS assertions may remain red until Task 5 only if clearly reported by the test.

---

### Task 4: Implement Home-specific header, footer, and navigation behavior

**Files:**
- Modify: `header.php`
- Modify: `footer.php`
- Modify: `js/main.js`
- Modify: `scripts/test_home_editorial_commerce.php`

**Interfaces:**
- Consumes: `$current_page`, existing mobile menu IDs, search/account/wishlist/cart actions, and the current footer links.
- Produces: `.site-header--mockup-home`, `.footer-editorial--mockup-home`, and an accessible breakpoint visibility synchronizer.

- [ ] **Step 1: Add failing header/footer assertions**

Require the desktop labels `SHOP`, `BRANDS`, `THE EDIT`, `JOURNAL`, the centered wordmark, the mobile hamburger/bag controls, the Home footer group labels, social links, and `aria-hidden` synchronization hook.

- [ ] **Step 2: Verify RED**

Run the Home contract and confirm it fails on the new variant markers.

- [ ] **Step 3: Implement Home-only template variants**

Branch only when `$current_page === 'index.php'`. Preserve existing header/footer output on every other page. Keep search, account, wishlist, bag count, mobile menu, and newsletter behavior wired to their current IDs and URLs.

- [ ] **Step 4: Synchronize hidden breakpoint content**

In `js/main.js`, use one `matchMedia('(max-width: 767.98px)')` listener to toggle `hidden`, `aria-hidden`, and focusability for `.home-only-desktop` and `.home-only-mobile`. The visible variant must be interactive; the hidden variant must not be reachable.

- [ ] **Step 5: Verify GREEN**

Run the Home contract and PHP syntax checks for `header.php`, `footer.php`, and `index.php`.

---

### Task 5: Rebuild the scoped visual system and responsive layout

**Files:**
- Replace: `css/home-editorial.css`
- Modify only if required: `css/editorial-commerce.css`
- Modify: `scripts/test_home_editorial_commerce.php`

**Interfaces:**
- Consumes: exact Home classes created in Tasks 3 and 4.
- Produces: a compact ivory/charcoal/oxblood page matching the two mockups at desktop and mobile.

- [ ] **Step 1: Add failing CSS contract assertions**

Require scoped color tokens, four-column desktop concerns/products, two-by-two mobile concerns, two-column mobile Best Sellers, the 767.98-pixel breakpoint, 44-pixel touch targets, `prefers-reduced-motion`, and explicit hidden-variant rules.

- [ ] **Step 2: Run the CSS contract and verify RED**

Expected: failure because the current 1,763-line stylesheet contains duplicated earlier systems and does not implement the exact approved composition.

- [ ] **Step 3: Replace the Home stylesheet with one coherent system**

Implement a single scoped stylesheet beneath `.editorial-commerce-home` with these tokens:

```css
--home-paper: #f5f1e8;
--home-ink: #171713;
--home-oxblood: #761015;
--home-olive: #737844;
--home-rule: rgba(23, 23, 19, 0.22);
```

Use compact section paddings, thin rules, no rounded cards, mockup-aligned typography, stable image aspect ratios, visible product actions, and no page-level overflow. Add dedicated 1024/768/390 adjustments without introducing a second competing visual system.

- [ ] **Step 4: Run the CSS contract and verify GREEN**

Run the Home contract. Expected: `PASS Home editorial commerce contract`.

---

### Task 6: Verify cross-page commerce and visual fidelity

**Files:**
- Replace: `scripts/check_home_layout.js`
- Test: `index.php`, `shop.php`, `product.php`, `wishlist.php`, `cart.php`, `checkout.php`
- Output: `.tmp/home-mockup-desktop.png`
- Output: `.tmp/home-mockup-mobile.png`

**Interfaces:**
- Consumes: the running PHP site at `http://127.0.0.1:8088/` and Playwright.
- Produces: automated interaction evidence and fresh full-page screenshots.

- [ ] **Step 1: Rewrite the browser checker for the approved implementation**

At 1440×1100 and 390×844, assert one H1, required section order, correct visible responsive content, no horizontal overflow, valid local image responses, and no console/page errors. Click one brand, Product link, wishlist action, Add to Bag action, Cart link, and Checkout path. Compare the canonical ID/name/price at each step.

- [ ] **Step 2: Run the browser checker and verify RED before final CSS tuning**

Run:

```powershell
$env:HOME_URL='http://127.0.0.1:8088/'; node scripts/check_home_layout.js
```

Expected: a concrete layout or interaction failure identifying the next adjustment.

- [ ] **Step 3: Tune markup/CSS/assets from evidence**

Adjust only the specific measured differences: hero crop, section height, grid gap, font scale, border weight, CTA height, or footer density. Do not add unrelated visual effects.

- [ ] **Step 4: Run full verification**

Run fresh PHP syntax checks, Home catalog/asset/content tests, relevant cart/checkout tests, and the complete browser checker. Expected: every command exits 0 with no browser console errors or local 4xx/5xx responses.

- [ ] **Step 5: Inspect the two fresh full-page screenshots**

Compare against the supplied mockups at original detail. Confirm section rhythm, content, crop, spacing, typography hierarchy, action visibility, and compact footer density. Repeat Steps 3–5 until no material mismatch remains.

- [ ] **Step 6: Report completion without staging unrelated changes**

Summarize modified files, exact verification commands and outputs, screenshot paths, and any remaining image-fidelity limitation caused by the flattened references. Do not commit implementation unless the user asks.
