const { chromium } = require('playwright');
const fs = require('fs');
const path = require('path');

const homeUrl = process.env.HOME_URL || 'http://127.0.0.1:8088/';
const homeOrigin = new URL(homeUrl).origin;
const screenshotDir = process.env.HOME_SCREENSHOT_DIR || path.join(process.cwd(), '.tmp');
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

function overlaps(a, b) {
  return a.left < b.right && a.right > b.left && a.top < b.bottom && a.bottom > b.top;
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
      if (message.type() === 'error' && !message.text().includes('Failed to load resource')) {
        consoleErrors.push(message.text());
      }
    });
    page.on('pageerror', (error) => pageErrors.push(error.message));
    page.on('response', (response) => {
      if (response.url().startsWith(homeOrigin) && response.status() >= 400 && !response.url().endsWith('/favicon.ico')) {
        badLocalResponses.push(`${response.url()}: ${response.status()}`);
      }
    });

    await page.goto(homeUrl, { waitUntil: 'domcontentloaded', timeout: 20000 });
    await page.waitForTimeout(450);
    await page.evaluate(async () => {
      const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));
      const pageHeight = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
      const step = Math.max(360, Math.floor(window.innerHeight * 0.7));
      for (let y = 0; y <= pageHeight; y += step) {
        window.scrollTo(0, y);
        await wait(65);
      }
      window.scrollTo(0, 0);
      await wait(180);
    });

    const metrics = await page.evaluate(() => {
      const rect = (selector) => document.querySelector(selector)?.getBoundingClientRect().toJSON() || null;
      const firstRowCount = (selector) => {
        const cards = [...document.querySelectorAll(selector)];
        if (!cards.length) return 0;
        const firstTop = cards[0].getBoundingClientRect().top;
        return cards.filter((card) => Math.abs(card.getBoundingClientRect().top - firstTop) <= 2).length;
      };
      const newGrid = document.querySelector('.ec-new .ec-product-grid');
      return {
        scrollWidth: document.documentElement.scrollWidth,
        clientWidth: document.documentElement.clientWidth,
        heroCopy: rect('.ec-home-hero__copy'),
        heroMedia: rect('.ec-home-hero__media'),
        heroImage: document.querySelector('.ec-home-hero__media img')?.getAttribute('src') || '',
        newCards: document.querySelectorAll('.ec-new .ec-product-card').length,
        bestCards: document.querySelectorAll('.ec-best .ec-product-card').length,
        categoryCards: document.querySelectorAll('.ec-category-card').length,
        newFirstRow: firstRowCount('.ec-new .ec-product-card-cell'),
        bestFirstRow: firstRowCount('.ec-best .ec-product-card-cell'),
        newGridColumns: getComputedStyle(newGrid).gridTemplateColumns,
        newGridDisplay: getComputedStyle(newGrid).display,
        newGridClass: newGrid.className,
        newGridStyle: newGrid.getAttribute('style') || '',
        stylesheets: [...document.styleSheets].map((sheet) => sheet.href || 'inline'),
        newCardRects: [...document.querySelectorAll('.ec-new .ec-product-card-cell')].map((card) => card.getBoundingClientRect().toJSON()),
        quickViewCount: document.querySelectorAll('#quickViewModal, .qam-quick-view-trigger, .qam-best-conveyor').length,
        bodyClass: document.body.className,
      };
    });

    if (metrics.scrollWidth > metrics.clientWidth + 2) fail(`${viewport.name} horizontal overflow: ${metrics.scrollWidth} > ${metrics.clientWidth}`);
    if (!metrics.bodyClass.includes('editorial-commerce-home')) fail(`${viewport.name} missing editorial-commerce-home body class`);
    if (!metrics.heroCopy || !metrics.heroMedia) fail(`${viewport.name} hero regions are missing`);
    if (viewport.name !== 'mobile' && metrics.heroCopy && metrics.heroMedia && overlaps(metrics.heroCopy, metrics.heroMedia)) fail(`${viewport.name} hero copy overlaps media`);
    if (viewport.name === 'mobile' && metrics.heroCopy && metrics.heroMedia && metrics.heroCopy.bottom > metrics.heroMedia.top + 2) fail('mobile hero copy should stack before media');
    if (!metrics.heroImage.includes('images/') || metrics.heroImage.includes('quiet-cover')) fail(`${viewport.name} hero does not use a real catalog image: ${metrics.heroImage}`);
    if (metrics.newCards < 4 || metrics.bestCards < 4) fail(`${viewport.name} should render four New and Best Seller cards`);
    if (metrics.newFirstRow !== viewport.expectedColumns) fail(`${viewport.name} New grid expected ${viewport.expectedColumns} columns, found ${metrics.newFirstRow}; display=${metrics.newGridDisplay}; columns=${metrics.newGridColumns}; class=${metrics.newGridClass}; style=${metrics.newGridStyle}; sheets=${JSON.stringify(metrics.stylesheets)}; rects=${JSON.stringify(metrics.newCardRects)}`);
    if (metrics.bestFirstRow !== viewport.expectedColumns) fail(`${viewport.name} Best grid expected ${viewport.expectedColumns} columns, found ${metrics.bestFirstRow}; columns=${metrics.newGridColumns}`);
    if (metrics.categoryCards !== 3) fail(`${viewport.name} should render three category cards`);
    if (metrics.quickViewCount !== 0) fail(`${viewport.name} still renders removed Quick View/conveyor UI`);

    const firstCard = page.locator('.ec-new .ec-product-card').first();
    if (viewport.name === 'desktop') {
      await firstCard.hover();
      await page.waitForTimeout(240);
      const opacity = await firstCard.locator('.ec-product-card__quick-add').evaluate((element) => getComputedStyle(element).opacity);
      if (opacity !== '1') fail('desktop Quick Add should appear on hover');
    }
    if (viewport.name === 'mobile') {
      const opacity = await firstCard.locator('.ec-product-card__quick-add').evaluate((element) => getComputedStyle(element).opacity);
      if (opacity !== '1') fail('mobile Quick Add should remain visible');
    }

    await page.screenshot({ path: path.join(screenshotDir, `home-editorial-${viewport.name}.png`), fullPage: true });

    if (consoleErrors.length) fail(`${viewport.name} console errors: ${consoleErrors.join(' | ')}`);
    if (pageErrors.length) fail(`${viewport.name} page errors: ${pageErrors.join(' | ')}`);
    if (badLocalResponses.length) fail(`${viewport.name} bad local responses: ${badLocalResponses.join(' | ')}`);

    await context.close();
  }

  await browser.close();
  if (process.exitCode) process.exit(process.exitCode);
  console.log('Home layout checks passed.');
})().catch((error) => {
  console.error(error);
  process.exit(1);
});
