const { chromium } = require('playwright');
const fs = require('fs');
const path = require('path');

const shopUrl = process.env.SHOP_URL || 'http://localhost:8088/shop.php';
const shopOrigin = new URL(shopUrl).origin;
const screenshotDir = process.env.SHOP_SCREENSHOT_DIR || path.join(process.cwd(), '.tmp');
const chromePath = process.env.CHROME_PATH || [
  'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
  'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
].find((candidate) => fs.existsSync(candidate));

const viewports = [
  { name: 'desktop', width: 1440, height: 1100, expectedColumns: 4, hasTouch: false },
  { name: 'tablet', width: 900, height: 1100, expectedColumns: 3, hasTouch: false },
  { name: 'mobile', width: 390, height: 844, expectedColumns: 2, hasTouch: true },
];

function fail(message) {
  console.error(`FAIL: ${message}`);
  process.exitCode = 1;
}

(async () => {
  fs.mkdirSync(screenshotDir, { recursive: true });
  const browser = await chromium.launch(chromePath ? { executablePath: chromePath } : {});

  for (const viewport of viewports) {
    const context = await browser.newContext({
      viewport: { width: viewport.width, height: viewport.height },
      deviceScaleFactor: 1,
      hasTouch: viewport.hasTouch,
    });
    const page = await context.newPage();
    const consoleErrors = [];
    const pageErrors = [];
    const badLocalResponses = [];

    page.on('console', (message) => {
      if (message.type() === 'error' && !message.text().includes('Failed to load resource')) consoleErrors.push(message.text());
    });
    page.on('pageerror', (error) => pageErrors.push(error.message));
    page.on('response', (response) => {
      if (response.url().startsWith(shopOrigin) && response.status() >= 400 && !response.url().endsWith('/favicon.ico')) {
        badLocalResponses.push(`${response.url()}: ${response.status()}`);
      }
    });

    await page.goto(shopUrl, { waitUntil: 'domcontentloaded', timeout: 20000 });
    await page.waitForTimeout(500);

    const metrics = await page.evaluate(() => {
      const cards = [...document.querySelectorAll('.ec-shop-grid .ec-product-card-cell')];
      const firstTop = cards[0]?.getBoundingClientRect().top || 0;
      const firstRow = cards.filter((card) => Math.abs(card.getBoundingClientRect().top - firstTop) <= 2).length;
      const hierarchyFailures = [...document.querySelectorAll('.ec-shop-grid .ec-product-card')].filter((card) => {
        const brand = card.querySelector('.ec-product-card__brand');
        const name = card.querySelector('.ec-product-card__name');
        return brand && name && !(brand.compareDocumentPosition(name) & Node.DOCUMENT_POSITION_FOLLOWING);
      }).length;
      return {
        scrollWidth: document.documentElement.scrollWidth,
        clientWidth: document.documentElement.clientWidth,
        bodyClass: document.body.className,
        intro: Boolean(document.querySelector('.ec-shop-intro')),
        gridDisplay: getComputedStyle(document.querySelector('.ec-shop-grid')).display,
        gridColumns: getComputedStyle(document.querySelector('.ec-shop-grid')).gridTemplateColumns,
        cardCount: cards.length,
        firstRow,
        hierarchyFailures,
        legacyCount: document.querySelectorAll('.qam-shop-hero, .qam-shop-chapter, #shopQuickView').length,
      };
    });

    if (metrics.scrollWidth > metrics.clientWidth + 2) fail(`${viewport.name} horizontal overflow: ${metrics.scrollWidth} > ${metrics.clientWidth}`);
    if (!metrics.bodyClass.includes('editorial-commerce-shop')) fail(`${viewport.name} missing editorial-commerce-shop body class`);
    if (!metrics.intro) fail(`${viewport.name} missing text-only catalog intro`);
    if (metrics.cardCount < 1) fail(`${viewport.name} rendered no product cards`);
    if (metrics.firstRow !== viewport.expectedColumns) fail(`${viewport.name} expected ${viewport.expectedColumns} grid columns, found ${metrics.firstRow}; display=${metrics.gridDisplay}; columns=${metrics.gridColumns}`);
    if (metrics.hierarchyFailures !== 0) fail(`${viewport.name} has ${metrics.hierarchyFailures} cards with brand after product name`);
    if (metrics.legacyCount !== 0) fail(`${viewport.name} still renders legacy hero/chapter/Quick View UI`);

    const firstCard = page.locator('.ec-shop-grid .ec-product-card').first();
    if (viewport.name === 'desktop') {
      await firstCard.hover();
      await page.waitForTimeout(240);
      const opacity = await firstCard.locator('.ec-product-card__quick-add').evaluate((element) => getComputedStyle(element).opacity);
      if (opacity !== '1') fail('desktop Shop Quick Add should appear on hover');
    }
    if (viewport.name === 'mobile') {
      const opacity = await firstCard.locator('.ec-product-card__quick-add').evaluate((element) => getComputedStyle(element).opacity);
      if (opacity !== '1') fail('mobile Shop Quick Add should remain visible');
    }

    const trigger = page.locator('#filterDrawerTrigger');
    await trigger.click();
    await page.waitForTimeout(480);
    const drawer = page.locator('#filterDrawer');
    const panel = drawer.locator('.qam-filter-drawer-panel');
    const backdrop = drawer.locator('.qam-filter-drawer-backdrop');
    const panelBox = await panel.boundingBox();
    const backdropFilter = await backdrop.evaluate((element) => getComputedStyle(element).backdropFilter);
    if (await drawer.getAttribute('aria-hidden') !== 'false') {
      const drawerState = await page.evaluate(() => ({
        readyState: document.readyState,
        drawerHidden: document.getElementById('filterDrawer')?.getAttribute('aria-hidden'),
        triggerExpanded: document.getElementById('filterDrawerTrigger')?.getAttribute('aria-expanded'),
        initializerType: typeof window.initShopFilterDrawer,
      }));
      fail(`${viewport.name} filter drawer did not open: ${JSON.stringify(drawerState)}; page errors: ${pageErrors.join(' | ')}; console errors: ${consoleErrors.join(' | ')}`);
    }
    if (!panelBox) fail(`${viewport.name} filter drawer has no dimensions`);
    if (panelBox && viewport.name === 'desktop' && panelBox.width > 441) fail(`desktop drawer width is ${panelBox.width}px`);
    if (panelBox && viewport.name === 'mobile' && Math.abs(panelBox.width - viewport.width) > 2) fail(`mobile drawer width is ${panelBox.width}px`);
    if (backdropFilter !== 'none') fail(`${viewport.name} drawer backdrop should not blur content: ${backdropFilter}`);
    await page.keyboard.press('Escape');
    await page.waitForTimeout(450);
    if (await drawer.getAttribute('aria-hidden') !== 'true') fail(`${viewport.name} drawer did not close with Escape`);
    if (!(await trigger.evaluate((element) => document.activeElement === element))) fail(`${viewport.name} filter trigger did not regain focus`);

    if (viewport.name === 'desktop') {
      await page.goto(`${shopUrl}#brand-filter`, { waitUntil: 'domcontentloaded', timeout: 20000 });
      await page.waitForTimeout(250);
      const brandDrawer = page.locator('#filterDrawer');
      const brandGroup = page.locator('#brand-filter');
      const brandSummary = brandGroup.locator('summary');
      if (await brandDrawer.getAttribute('aria-hidden') !== 'false') fail('Brand deep link did not open the filter drawer');
      if (!(await brandGroup.evaluate((element) => element.open))) fail('Brand deep link did not expand Brand');
      if (!(await brandSummary.evaluate((element) => document.activeElement === element))) {
        const activeElement = await page.evaluate(() => ({
          tag: document.activeElement?.tagName,
          id: document.activeElement?.id,
          className: document.activeElement?.className,
        }));
        fail(`Brand deep link did not focus Brand summary; active element: ${JSON.stringify(activeElement)}`);
      }
      await page.keyboard.press('Escape');
      await page.goto(shopUrl, { waitUntil: 'domcontentloaded', timeout: 20000 });

      await page.locator('#filterDrawerTrigger').click();
      const categoryCheckbox = page.locator('#filter-cat-skincare');
      await categoryCheckbox.evaluate((input) => { input.closest('details').open = true; });
      await categoryCheckbox.check();
      await page.waitForTimeout(1200);
      if (!new URL(page.url()).searchParams.getAll('categories[]').includes('skincare')) {
        fail(`Category filter did not update URL; current URL is ${page.url()}`);
      }
      await page.goto(shopUrl, { waitUntil: 'domcontentloaded', timeout: 20000 });
    }

    await page.waitForTimeout(450);
    if (!(await page.locator('.ec-shop-intro h1').count())) {
      fail(`${viewport.name} Shop content was not rendered before screenshot`);
    }
    const fatalText = await page.locator('body').innerText();
    if (fatalText.includes('Fatal error:') || fatalText.includes('Uncaught PDOException')) {
      fail(`${viewport.name} PHP fatal page rendered before screenshot`);
    }
    await page.screenshot({ path: path.join(screenshotDir, `shop-editorial-${viewport.name}.png`), fullPage: true });

    if (consoleErrors.length) fail(`${viewport.name} console errors: ${consoleErrors.join(' | ')}`);
    if (pageErrors.length) fail(`${viewport.name} page errors: ${pageErrors.join(' | ')}`);
    if (badLocalResponses.length) fail(`${viewport.name} bad local responses: ${badLocalResponses.join(' | ')}`);

    await context.close();
  }

  await browser.close();
  if (process.exitCode) process.exit(process.exitCode);
  console.log('Shop layout checks passed.');
})().catch((error) => {
  console.error(error);
  process.exit(1);
});
