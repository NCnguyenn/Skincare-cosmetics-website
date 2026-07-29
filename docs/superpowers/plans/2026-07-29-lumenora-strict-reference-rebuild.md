# Lumenora Strict Reference Rebuild Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Rebuild the existing Home and Shop All presentation to closely match the approved desktop mockups with a coherent generated editorial image set while preserving real catalog and commerce behavior.

**Architecture:** Keep the current PHP server-rendered data pipeline and shared product card. Replace the Home composition and page-scoped styling with strict reference sections, add a dedicated `images/editorial-reference/` asset set, and simplify Shop All presentation without changing query/filter/cart contracts.

**Tech Stack:** PHP 8.3, MySQL-backed `getProducts()` and `getBlogPosts()`, server-rendered HTML, CSS, ImageGen editorial assets, PHP contract tests, Puppeteer render checks.

## Global Constraints

- Desktop at 1440px is the primary parity target.
- Product IDs, names, brands, prices, ratings, badges, and product images remain database/catalog-backed.
- Generated assets contain no embedded text or third-party logos.
- Brand links remain derived from `ecHomeBrandOptions()`.
- Preserve Shop filters, sorting, wishlist, Quick Add, cart, and empty-state behavior.
- Preserve checkout, authentication, orders, and storage contracts.
- Tablet uses two-column product layouts; mobile keeps two-column product cards and one-column editorial modules.
- The current working tree contains unrelated user changes; stage only files intentionally modified for this plan.

---

### Task 1: Lock the strict reference contracts

**Files:**

- Modify: `scripts/test_home_editorial_commerce.php`
- Modify: `scripts/test_homepage_editorial.php`
- Modify: `scripts/test_shop_balanced_luxury.php`
- Modify: `scripts/check_home_responsive_parity.js`

**Interfaces:**

- Consumes: current Home/Shop markup and CSS.
- Produces: executable assertions for exact section order, generated asset paths, Shop toolbar structure, commerce hooks, and responsive selectors.

- [ ] **Step 1: Add the exact Home section order**

Assert this order in `scripts/test_homepage_editorial.php`:

```php
assertHomeOrder($index, [
    'class="ec-home-hero"',
    'class="ec-home-collection-intro',
    'class="ec-home-skin-goals',
    'class="ec-home-trust',
    'class="ec-home-brand-rail',
    'class="ec-home-sequence',
    'class="ec-home-compositions',
    'class="ec-home-brand-story',
    'class="ec-home-quiz-panel',
    'class="ec-home-ritual',
    'class="ec-home-new-edit',
    'class="ec-home-journal',
    'class="ec-home-newsletter"',
]);
```

- [ ] **Step 2: Assert the editorial asset family**

Require every Home/Shop editorial `src` to begin with `images/editorial-reference/`, while the shared product card continues to use `$product['image']`.

```php
$shop = (string) file_get_contents($root . '/shop.php');
foreach ([
    'home-hero.webp',
    'collection-skincare.webp',
    'collection-bodycare.webp',
    'collection-suncare.webp',
    'collection-fragrance.webp',
    'morning-sequence.webp',
    'compositions-feature.webp',
    'campaign-oxblood.webp',
    'beauty-quiz.webp',
    'ritual-cleanse.webp',
    'ritual-treat.webp',
    'ritual-protect.webp',
    'shop-hero.webp',
    'shop-campaign.webp',
] as $asset) {
    assertIvoryHome(str_contains($index . $shop, 'images/editorial-reference/' . $asset), "Missing editorial asset: {$asset}");
}
```

- [ ] **Step 3: Assert the strict Shop toolbar and hooks**

Require category tabs, `ALL FILTERS`, dynamic product count, sort, four-column grid selector, `data-action="add-cart"`, `data-wishlist-id`, and `data-action="toggle-wish"`.

- [ ] **Step 4: Add new modules to responsive render checks**

Keep these required selectors in `scripts/check_home_responsive_parity.js`:

```js
[
  '.ec-home-hero',
  '.ec-home-skin-goals',
  '.ec-home-sequence',
  '.ec-home-compositions',
  '.ec-home-brand-story',
  '.ec-home-quiz-panel',
  '.ec-home-ritual',
  '.ec-home-new-edit',
  '.ec-home-journal',
]
```

- [ ] **Step 5: Run focused contracts and confirm failure**

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php scripts/test_home_editorial_commerce.php
& $php scripts/test_homepage_editorial.php
& $php scripts/test_shop_balanced_luxury.php
```

Expected: fail on missing strict reference classes/assets before implementation.

### Task 2: Generate the editorial reference asset set

**Files:**

- Create: `images/editorial-reference/home-hero.webp`
- Create: `images/editorial-reference/collection-skincare.webp`
- Create: `images/editorial-reference/collection-bodycare.webp`
- Create: `images/editorial-reference/collection-suncare.webp`
- Create: `images/editorial-reference/collection-fragrance.webp`
- Create: `images/editorial-reference/morning-sequence.webp`
- Create: `images/editorial-reference/compositions-feature.webp`
- Create: `images/editorial-reference/compositions-product-a.webp`
- Create: `images/editorial-reference/compositions-product-b.webp`
- Create: `images/editorial-reference/campaign-oxblood.webp`
- Create: `images/editorial-reference/beauty-quiz.webp`
- Create: `images/editorial-reference/ritual-cleanse.webp`
- Create: `images/editorial-reference/ritual-treat.webp`
- Create: `images/editorial-reference/ritual-protect.webp`
- Create: `images/editorial-reference/shop-hero.webp`
- Create: `images/editorial-reference/shop-campaign.webp`
- Modify: `docs/asset-credits.md`

**Interfaces:**

- Consumes: approved mockup palette and composition.
- Produces: sixteen independent local editorial assets with no embedded text or logos.

- [ ] **Step 1: Generate the Home hero**

Use ImageGen with this exact direction:

```text
Wide luxury botanical skincare still life, amber glass dropper bottles, translucent serum bottles, cream jar and candle arranged on pale limestone, olive branches framing both sides, long soft morning shadows, warm desaturated beige and olive palette, editorial beauty campaign photography, generous darker negative space in the center for live white text, no lettering, no logos, no watermark, 16:7 landscape.
```

Save as `images/editorial-reference/home-hero.webp`.

- [ ] **Step 2: Generate the four collection tiles**

Generate four portrait/editorial still lifes with the same light and surface:

```text
Skincare: amber cleanser bottle, cream jar, olive leaves and dried botanicals.
Bodycare: open cream jar, sculptural spoon, pale flowers and soft linen.
Suncare: matte mineral sunscreen tube, dried flowers and warm stone.
Fragrance: refined clear perfume bottle, aromatic herbs and shadowed stone.
```

Save to the four `collection-*.webp` paths.

- [ ] **Step 3: Generate Morning Sequence and Compositions media**

Use clear glass serum/toner vessels on rippled-water shadowed stone for `morning-sequence.webp`. Use an amber jar, dropper, flowers, and dark geometric carton for `compositions-feature.webp`; create two supporting portraits for `compositions-product-a.webp` and `compositions-product-b.webp`.

- [ ] **Step 4: Generate campaign, quiz, ritual, and Shop media**

Generate:

- `campaign-oxblood.webp`: dark botanical macro in oxblood, deep green, and teal.
- `beauty-quiz.webp`: warm skincare still life with candle and soft linen.
- `ritual-cleanse.webp`: two green pump bottles among wet leaves.
- `ritual-treat.webp`: two amber serum bottles on warm linen.
- `ritual-protect.webp`: sunscreen bottle and cream jar in soft sunlight.
- `shop-hero.webp`: top-down botanical skincare jars and green glass droppers with leaf shadows.
- `shop-campaign.webp`: dark macro leaf with oxblood veins and teal highlights.

- [ ] **Step 5: Normalize the assets**

Convert each generated image to WebP with these targets:

```powershell
# Wide images: 1920px on the long edge, quality 88.
# Tile images: 1000px on the long edge, quality 88.
```

Confirm every file exists and contains no text/logos.

- [ ] **Step 6: Document the generated asset family**

Add filenames, generation purpose, and “AI-generated editorial media; no third-party brand marks” to `docs/asset-credits.md`.

### Task 3: Rebuild Home to the exact reference hierarchy

**Files:**

- Modify: `index.php`
- Modify: `css/home-editorial.css`
- Test: `scripts/test_home_editorial_commerce.php`
- Test: `scripts/test_homepage_editorial.php`

**Interfaces:**

- Consumes: `getProducts()`, `getBlogPosts()`, `ecHomeBrandOptions()`, generated asset paths, and shared product cards.
- Produces: the exact reference Home order with real brands/products/blog posts and page-scoped responsive styling.

- [ ] **Step 1: Keep deterministic data selections**

Define:

```php
$allProducts = getProducts();
$brandOptions = ecHomeBrandOptions($allProducts);
$sequenceProducts = array_slice(ecHomeRecommendedProducts($allProducts, 8, __DIR__), 0, 3);
$newEditProducts = ecHomeNewEditProducts($allProducts, 5, [], __DIR__);
$journalPosts = array_slice(getBlogPosts(), 0, 3);
```

- [ ] **Step 2: Replace the current Home composition**

Render the spec order exactly. Use independent classes:

```text
ec-home-hero
ec-home-collection-intro
ec-home-skin-goals
ec-home-trust
ec-home-brand-rail
ec-home-sequence
ec-home-compositions
ec-home-brand-story
ec-home-quiz-panel
ec-home-ritual
ec-home-new-edit
ec-home-journal
ec-home-newsletter
```

Remove the generic eight-card recommendations, formula-intelligence carousel, numbered quiz routine, and testimonial blocks that are absent from the approved mockup.

- [ ] **Step 3: Keep all commerce content live**

Use the shared product-card partial for New & Most Loved. Use direct product links for Morning Sequence and Compositions, populated from real selected rows.

- [ ] **Step 4: Replace layered legacy Home CSS**

Make the strict reference block the final authoritative section of `css/home-editorial.css`:

```css
.editorial-commerce-home .ec-home-shell {
  width: min(100% - 6rem, 1240px);
  margin-inline: auto;
}
.editorial-commerce-home .ec-home-hero {
  min-height: clamp(32rem, 47vw, 45rem);
}
.editorial-commerce-home .ec-home-skin-goals__grid {
  grid-template-columns: repeat(4, minmax(0, 1fr));
}
.editorial-commerce-home .ec-home-new-edit__track {
  grid-template-columns: repeat(5, minmax(0, 1fr));
}
```

Desktop modules must match the reference’s relative width and vertical rhythm. Mobile overrides use one-column editorial modules and two-column product cards.

- [ ] **Step 5: Run Home checks**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l index.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_home_editorial_commerce.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_homepage_editorial.php
```

Expected: all pass.

### Task 4: Tighten Shop All to the strict mockup

**Files:**

- Modify: `shop.php`
- Modify: `css/editorial-commerce.css`
- Modify only if necessary: `partials/product-card.php`
- Test: `scripts/test_shop_balanced_luxury.php`

**Interfaces:**

- Consumes: existing filter state, filtered catalog, shared product-card partial, `shop-hero.webp`, and `shop-campaign.webp`.
- Produces: strict 50/50 hero, single-row toolbar, four-column catalog, visible outlined Quick Add, and sage campaign/footer transition.

- [ ] **Step 1: Use the strict Shop editorial assets**

Set:

```php
<img src="images/editorial-reference/shop-hero.webp" ...>
<img src="images/editorial-reference/shop-campaign.webp" ...>
```

- [ ] **Step 2: Simplify the toolbar**

Keep category tabs, filter button, dynamic product count, and sort. Remove the always-visible inline search field from the toolbar; global search and filter-drawer search remain available.

- [ ] **Step 3: Match catalog density**

Use:

```css
.editorial-commerce-shop .ec-shop-grid {
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 2.4rem 1.5rem;
  padding: 3rem clamp(2rem, 4vw, 4rem);
}
.editorial-commerce-shop .ec-product-card__quick-add {
  min-height: 42px;
  max-height: 42px;
  opacity: 1;
  border: 1px solid var(--ec-rule);
  background: transparent;
  color: var(--ec-ink);
  transform: none;
}
```

- [ ] **Step 4: Match the campaign/footer transition**

Use a two-column campaign with muted sage copy, dark botanical image, and the shared near-black footer immediately below it.

- [ ] **Step 5: Run Shop checks**

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l shop.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l partials/product-card.php
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' scripts/test_shop_balanced_luxury.php
```

Expected: all pass.

### Task 5: Render, compare, and verify

**Files:**

- Modify: `scripts/check_home_responsive_parity.js`
- Modify only if required by verified behavior: `scripts/check_user_ui.js`
- Output: the configured writable render directory.

**Interfaces:**

- Consumes: completed Home, Shop All, and local editorial assets.
- Produces: 1440px, 1024px, and 390px evidence with zero overflow and zero broken local images.

- [ ] **Step 1: Run all PHP and JavaScript contracts**

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
Get-ChildItem tests -Filter *.php | ForEach-Object { & $php $_.FullName; if ($LASTEXITCODE) { throw "Failed: $($_.Name)" } }
Get-ChildItem scripts -Filter test_*.php | ForEach-Object { & $php $_.FullName; if ($LASTEXITCODE) { throw "Failed: $($_.Name)" } }
node tests/storage_sync_test.js
node tests/checkout_js_test.js
```

- [ ] **Step 2: Run browser checks**

```powershell
$env:UI_BASE_URL = 'http://127.0.0.1:8088/'
node scripts/check_home_responsive_parity.js
node scripts/check_user_ui.js
```

- [ ] **Step 3: Compare 1440px renders**

Compare Home and Shop side by side with the supplied mockups. Iterate in this order:

1. macro section heights and order;
2. image crop and palette;
3. headline scale and alignment;
4. card density and toolbar height;
5. borders, labels, and micro-spacing.

- [ ] **Step 4: Confirm completion**

Require:

```text
0 horizontal overflow
0 broken local images
Home exact section order
Shop exact hero → toolbar → grid → campaign → footer order
All catalog actions preserved
```
