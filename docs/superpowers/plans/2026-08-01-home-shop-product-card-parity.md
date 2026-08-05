# Home and Shop All Product Card Parity Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Make Home product cards match the Shop All card internals while preserving Home-specific grid geometry and card dimensions.

**Architecture:** Keep the shared PHP partial and commerce hooks unchanged. Append a final parity authority to `css/product-card.css`, which is already loaded after Home/Shop styles, to defeat only the Home rules that hide metadata or change CTA treatment. Add a browser parity check that compares visual computed styles while intentionally ignoring Home/Shop width and height differences.

**Tech Stack:** PHP 8.3, CSS, PHP contract tests, Node.js, Puppeteer Core, Chrome.

## Global Constraints

- Keep `partials/product-card.php`, product data, links, badge rendering, and all cart/wishlist/quick-view data attributes intact.
- Treat `css/product-card.css` as the final visual authority for both Home and Shop All cards.
- Preserve Home-only geometry: section placement, grid column count, grid gap, card width/height footprint, media dimensions/aspect ratio, section padding, and responsive breakpoints.
- Do not change product data, copy, prices, images, grid column counts, or section spacing.
- Do not stage or modify unrelated pre-existing working-tree changes.

---

### Task 1: Add failing parity contracts

**Files:**
- Modify: `tests/product_card_ui_contract_test.php`
- Create: `scripts/check_product_card_parity.js`

**Interfaces:**
- Consumes: `css/product-card.css`, `index.php`, and `shop.php` through the local HTTP base URL.
- Produces: a focused PHP contract plus a browser comparison command that reports `PASS Home/Shop product card parity`.

- [ ] **Step 1: Extend the PHP contract with the new parity authority assertions**

Add these assertions after the existing `$css` assertions in `tests/product_card_ui_contract_test.php`:

```php
productCardContractAssert(str_contains($css, '/* Home / Shop card parity authority */'), 'Home/Shop parity authority marker is missing');
productCardContractAssert(
    productCardCssRuleContains(
        $css,
        'body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__benefit',
        'display: -webkit-box !important;'
    ),
    'Home composition benefits must remain visible like Shop All.'
);
productCardContractAssert(
    productCardCssRuleContains(
        $css,
        'body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__size',
        'display: block !important;'
    ),
    'Home new-edit sizes must remain visible like Shop All.'
);
productCardContractAssert(
    productCardCssRuleContains(
        $css,
        'body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__rating',
        'display: inline-flex !important;'
    ),
    'Home ratings must use the same inline alignment as Shop All.'
);
productCardContractAssert(
    productCardCssRuleContains(
        $css,
        'body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__quick-add',
        'background: var(--pc-ink) !important;'
    ),
    'Home add-to-cart buttons must use the shared ink treatment.'
);
productCardContractAssert(
    productCardCssRuleContains(
        $css,
        'body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__quick-add',
        'display: inline-flex !important;'
    ),
    'Home composition add-to-cart buttons must remain visible like Shop All.'
);
```

- [ ] **Step 2: Run the focused PHP contract and verify the expected failure**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests\product_card_ui_contract_test.php
```

Expected: `FAIL: Home/Shop parity authority marker is missing` because the final parity block has not been added yet.

- [ ] **Step 3: Add the browser parity check**

Create `scripts/check_product_card_parity.js` with this implementation:

```javascript
const puppeteer = require('puppeteer-core');

const baseUrl = process.env.UI_BASE_URL || 'http://127.0.0.1:8088/';
const chromePath = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const viewports = [
  { name: 'desktop', width: 1440, height: 1000 },
  { name: 'mobile', width: 390, height: 844 },
];
const homeSelector = '.ec-home-new-edit__grid .ec-product-card';
const shopSelector = '.ec-shop-grid .ec-product-card';
const visualSelectors = [
  '.ec-product-card__copy',
  '.ec-product-card__brand',
  '.ec-product-card__name',
  '.ec-product-card__benefit',
  '.ec-product-card__size',
  '.ec-product-card__rating',
  '.ec-product-card__price',
  '.ec-product-card__quick-add',
];
const visualProperties = [
  'display',
  'color',
  'backgroundColor',
  'borderTopColor',
  'borderTopWidth',
  'fontFamily',
  'fontSize',
  'fontWeight',
  'letterSpacing',
  'lineHeight',
  'paddingTop',
  'paddingRight',
  'paddingBottom',
  'paddingLeft',
];

function absolute(path) {
  return new URL(path, baseUrl).href;
}

async function readCard(page, selector) {
  return page.$eval(selector, (card, selectors, properties) => {
    const styleFor = node => {
      const style = getComputedStyle(node);
      return Object.fromEntries(properties.map(property => [property, style[property]]));
    };
    const nodes = Object.fromEntries(selectors.map(nodeSelector => {
      const node = card.querySelector(nodeSelector);
      return [nodeSelector, node ? styleFor(node) : null];
    }));
    return {
      width: Math.round(card.getBoundingClientRect().width),
      height: Math.round(card.getBoundingClientRect().height),
      nodes,
    };
  }, visualSelectors, visualProperties);
}

function assertParity(home, shop, viewportName) {
  if (!home || !shop) throw new Error(`${viewportName}: Home or Shop card is missing`);
  if (home.width <= 0 || home.height <= 0 || shop.width <= 0 || shop.height <= 0) {
    throw new Error(`${viewportName}: card dimensions must be positive`);
  }

  for (const selector of visualSelectors) {
    const homeNode = home.nodes[selector];
    const shopNode = shop.nodes[selector];
    if (!homeNode || !shopNode) throw new Error(`${viewportName}: missing visual node ${selector}`);
    for (const property of visualProperties) {
      if (homeNode[property] !== shopNode[property]) {
        throw new Error(`${viewportName}: ${selector} ${property} differs (${homeNode[property]} !== ${shopNode[property]})`);
      }
    }
  }
}

async function main() {
  const browser = await puppeteer.launch({ executablePath: chromePath, headless: true, args: ['--no-sandbox'] });
  try {
    for (const viewport of viewports) {
      const homePage = await browser.newPage();
      const shopPage = await browser.newPage();
      for (const page of [homePage, shopPage]) {
        await page.setViewport({ width: viewport.width, height: viewport.height, deviceScaleFactor: 1 });
      }
      const homeResponse = await homePage.goto(absolute('index.php'), { waitUntil: 'domcontentloaded', timeout: 30000 });
      const shopResponse = await shopPage.goto(absolute('shop.php'), { waitUntil: 'domcontentloaded', timeout: 30000 });
      if (!homeResponse || homeResponse.status() >= 400) throw new Error(`${viewport.name}: Home returned ${homeResponse?.status()}`);
      if (!shopResponse || shopResponse.status() >= 400) throw new Error(`${viewport.name}: Shop returned ${shopResponse?.status()}`);
      await new Promise(resolve => setTimeout(resolve, 350));
      const homeCard = await readCard(homePage, homeSelector);
      const shopCard = await readCard(shopPage, shopSelector);
      assertParity(homeCard, shopCard, viewport.name);
      console.log(`${viewport.name}: parity pass; Home ${homeCard.width}x${homeCard.height}, Shop ${shopCard.width}x${shopCard.height}`);
      await homePage.close();
      await shopPage.close();
    }
  } finally {
    await browser.close();
  }
  console.log('PASS Home/Shop product card parity');
}

main().catch(error => {
  console.error(`FAIL: ${error.message}`);
  process.exit(1);
});
```

Expected before the CSS implementation: the script fails because Home has hidden or differently styled card internals.

### Task 2: Add the final shared Home parity authority

**Files:**
- Modify: `css/product-card.css`

**Interfaces:**
- Consumes: Existing shared card selectors and Home section selectors.
- Produces: Shop-equivalent Home card internals while leaving Home media/grid geometry unchanged.

- [ ] **Step 1: Append the desktop/tablet parity block**

Append this block at the end of `css/product-card.css`, after its existing responsive rules:

```css
/* Home / Shop card parity authority */
body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__copy,
body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__copy {
  padding: 1rem 0.8rem 0.78rem !important;
  font-family: var(--font-body, Arial, sans-serif) !important;
}

body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__brand,
body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__brand {
  margin: 0 0 0.42rem !important;
  color: rgba(23, 19, 18, 0.62) !important;
  font: 700 0.59rem/1.15 var(--font-body, Arial, sans-serif) !important;
  letter-spacing: 0.17em !important;
}

body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__name,
body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__name {
  display: -webkit-box !important;
  min-height: 2.15em !important;
  margin: 0 !important;
  overflow: hidden !important;
  font: 500 clamp(1.12rem, 1.45vw, 1.46rem)/1.08 var(--font-display, Georgia, serif) !important;
  letter-spacing: -0.018em !important;
  -webkit-box-orient: vertical !important;
  -webkit-line-clamp: 2 !important;
}

body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__type,
body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__type {
  display: none !important;
}

body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__benefit,
body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__benefit {
  display: -webkit-box !important;
  overflow: hidden !important;
  -webkit-box-orient: vertical !important;
  -webkit-line-clamp: 2 !important;
}

body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__size,
body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__size {
  display: block !important;
}

body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__rating,
body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__rating {
  display: inline-flex !important;
  align-items: center !important;
  gap: 0.28rem !important;
  white-space: nowrap !important;
}

body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__quick-view,
body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__quick-view,
body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__wishlist,
body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__wishlist {
  display: inline-grid !important;
}

body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__quick-add,
body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__quick-add {
  display: inline-flex !important;
  min-height: 2.8rem !important;
  margin: 0 !important;
  border-color: var(--pc-ink) !important;
  background: var(--pc-ink) !important;
  color: var(--pc-paper) !important;
  font: 700 0.67rem/1 var(--font-body, Arial, sans-serif) !important;
  letter-spacing: 0.17em !important;
}

body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__meta,
body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__meta {
  display: flex !important;
  flex-direction: column !important;
  align-items: flex-start !important;
  justify-content: flex-start !important;
  gap: 0.44rem !important;
  margin-top: 0.56rem !important;
}
```

- [ ] **Step 2: Add the mobile parity values without changing Home grid geometry**

Append this media query after the parity block:

```css
@media (max-width: 700px) {
  body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__copy,
  body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__copy {
    padding: 0.72rem 0.44rem 0.62rem !important;
  }

  body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__brand,
  body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__brand {
    font-size: 0.5rem !important;
  }

  body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__name,
  body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__name {
    font-size: clamp(0.96rem, 4.4vw, 1.08rem) !important;
  }

  body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__benefit,
  body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__benefit {
    display: -webkit-box !important;
    overflow: hidden !important;
    -webkit-box-orient: vertical !important;
    -webkit-line-clamp: 2 !important;
  }

  body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__size,
  body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__size {
    display: block !important;
  }

  body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__rating,
  body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__rating {
    display: inline-flex !important;
    align-items: center !important;
    gap: 0.28rem !important;
    white-space: nowrap !important;
  }

  body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__meta,
  body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__meta {
    gap: 0.34rem !important;
    margin-top: 0.45rem !important;
  }

  body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__price,
  body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__price {
    font-size: 0.86rem !important;
  }

  body.editorial-commerce-home .ec-home .ec-home-compositions__products .ec-product-card__quick-add,
  body.editorial-commerce-home .ec-home .ec-home-new-edit__grid .ec-product-card__quick-add {
    min-height: 2.4rem !important;
    font-size: 0.53rem !important;
    letter-spacing: 0.12em !important;
  }
}
```

- [ ] **Step 3: Run the focused contract and verify it passes**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php tests\product_card_ui_contract_test.php
```

Expected: `PASS product card UI contract`.

### Task 3: Verify syntax, storefront contracts, and browser parity

**Files:**
- Verify: `partials/product-card.php`, `header.php`, `css/product-card.css`
- Run: `tests/product_card_ui_contract_test.php`, `scripts/check_product_card_parity.js`, existing Home/Shop contract scripts

**Interfaces:**
- Consumes: The final shared product-card CSS and the existing local PHP storefront.
- Produces: Fresh syntax, contract, parity, and no-overflow evidence.

- [ ] **Step 1: Run PHP syntax and focused contracts**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
& $php -l partials\product-card.php
& $php -l header.php
& $php tests\product_card_ui_contract_test.php
& $php scripts\test_home_editorial_commerce.php
& $php scripts\test_home_interactions.php
& $php scripts\test_shop_balanced_luxury.php
```

Expected: every command exits 0 and prints a `PASS` line.

- [ ] **Step 2: Start the local PHP server for browser verification**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
$server = Start-Process -FilePath $php -ArgumentList @('-S','127.0.0.1:8088','-t','D:\laragon\www\Lumenora') -WindowStyle Hidden -PassThru
"PID $($server.Id)"
```

- [ ] **Step 3: Run browser parity and existing UI smoke checks**

Run:

```powershell
$env:UI_BASE_URL = 'http://127.0.0.1:8088/'
node scripts\check_product_card_parity.js
node scripts\check_user_ui.js
```

Expected: `PASS Home/Shop product card parity`, followed by the existing UI smoke suite completing without broken images, horizontal overflow, runtime errors, or broken cart/wishlist hooks.

- [ ] **Step 4: Stop the temporary PHP server and inspect the scoped diff**

Stop the exact temporary server by its bound port, then inspect the diff:

```powershell
Get-CimInstance Win32_Process -Filter "Name='php.exe'" |
  Where-Object { $_.CommandLine -like '*-S 127.0.0.1:8088*' } |
  ForEach-Object { Stop-Process -Id $_.ProcessId }
git diff --check -- css/product-card.css tests/product_card_ui_contract_test.php scripts/check_product_card_parity.js
git status --short
```

Expected: no whitespace errors, the temporary server is stopped, and only the parity test/style files are newly changed by this task; existing unrelated changes remain untouched.
