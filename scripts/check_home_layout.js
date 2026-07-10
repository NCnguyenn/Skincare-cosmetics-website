const { chromium } = require('playwright');
const path = require('path');

const homeUrl = process.env.HOME_URL || 'http://127.0.0.1:8088/';
const homeOrigin = new URL(homeUrl).origin;
const screenshotDir = process.env.HOME_SCREENSHOT_DIR || path.join(process.cwd(), '.tmp');
const chromePath = process.env.CHROME_PATH || [
  'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
  'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
].find((candidate) => {
  try {
    require('fs').accessSync(candidate);
    return true;
  } catch (error) {
    return false;
  }
});

const viewports = [
  { name: 'desktop', width: 1440, height: 1200 },
  { name: 'tablet', width: 900, height: 1200 },
  { name: 'mobile', width: 390, height: 1200 },
];

const groups = [
  { name: 'sale cards', selector: '.qam-sale-products-grid .qam-unified-card', min: 3 },
  { name: 'best seller cards', selector: '.qam-best-conveyor .qam-unified-card', min: 3 },
  { name: 'product gallery cards', selector: '.qam-product-gallery .qam-unified-card', min: 8 },
];

function fail(message) {
  console.error(`FAIL: ${message}`);
  process.exitCode = 1;
}

function spread(values) {
  return Math.max(...values) - Math.min(...values);
}

(async () => {
  const browser = await chromium.launch(chromePath ? { executablePath: chromePath } : {});

  for (const viewport of viewports) {
    const context = await browser.newContext({
      viewport: { width: viewport.width, height: viewport.height },
      deviceScaleFactor: 1,
    });
    const page = await context.newPage();
    const consoleErrors = [];
    const pageErrors = [];
    const failedLocalRequests = [];
    const badLocalResponses = [];

    page.on('console', (message) => {
      if (message.type() === 'error') {
        if (message.text().includes('Failed to load resource')) return;
        consoleErrors.push(message.text());
      }
    });
    page.on('pageerror', (error) => pageErrors.push(error.message));
    page.on('requestfailed', (request) => {
      const url = request.url();
      if (url.startsWith(homeOrigin) && !url.endsWith('/favicon.ico')) {
        failedLocalRequests.push(`${url}: ${request.failure()?.errorText || 'request failed'}`);
      }
    });
    page.on('response', (response) => {
      const url = response.url();
      if (url.startsWith(homeOrigin) && response.status() >= 400 && !url.endsWith('/favicon.ico')) {
        badLocalResponses.push(`${url}: ${response.status()}`);
      }
    });

    await page.goto(homeUrl, { waitUntil: 'domcontentloaded', timeout: 20000 });
    await page.waitForTimeout(750);
    await page.evaluate(async () => {
      const delay = (ms) => new Promise((resolve) => setTimeout(resolve, ms));
      const step = Math.max(320, Math.floor(window.innerHeight * 0.7));
      const maxY = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
      for (let y = 0; y <= maxY; y += step) {
        window.scrollTo(0, y);
        await delay(80);
      }
      window.scrollTo(0, 0);
      await delay(180);
    });

    await page.screenshot({
      path: path.join(screenshotDir, `home-layout-${viewport.name}.png`),
      fullPage: true,
    });

    const pageMetrics = await page.evaluate(() => ({
      scrollWidth: document.documentElement.scrollWidth,
      clientWidth: document.documentElement.clientWidth,
      bodyScrollWidth: document.body.scrollWidth,
      bodyClientWidth: document.body.clientWidth,
    }));

    if (pageMetrics.scrollWidth > pageMetrics.clientWidth + 2) {
      fail(`${viewport.name} has horizontal document overflow: ${pageMetrics.scrollWidth} > ${pageMetrics.clientWidth}`);
    }
    if (pageMetrics.bodyScrollWidth > pageMetrics.bodyClientWidth + 2) {
      fail(`${viewport.name} has horizontal body overflow: ${pageMetrics.bodyScrollWidth} > ${pageMetrics.bodyClientWidth}`);
    }

    for (const group of groups) {
      const cardRects = await page.$$eval(group.selector, (cards) => cards
        .filter((card) => {
          const rect = card.getBoundingClientRect();
          return rect.width > 0 && rect.height > 0;
        })
        .map((card) => {
          const rect = card.getBoundingClientRect();
          const media = card.querySelector('.qam-card-media');
          const mediaRect = media ? media.getBoundingClientRect() : null;
          return {
            width: Math.round(rect.width),
            height: Math.round(rect.height),
            top: Math.round(rect.top),
            mediaWidth: mediaRect ? Math.round(mediaRect.width) : 0,
            mediaHeight: mediaRect ? Math.round(mediaRect.height) : 0,
          };
        }));

      if (cardRects.length < group.min) {
        fail(`${viewport.name} ${group.name} rendered ${cardRects.length} cards, expected at least ${group.min}`);
        continue;
      }

      const sample = cardRects.slice(0, group.min);
      const widthSpread = spread(sample.map((rect) => rect.width));
      const heightSpread = spread(sample.map((rect) => rect.height));
      const mediaWidthSpread = spread(sample.map((rect) => rect.mediaWidth));
      const mediaHeightSpread = spread(sample.map((rect) => rect.mediaHeight));

      if (widthSpread > 2) {
        fail(`${viewport.name} ${group.name} card widths are uneven by ${widthSpread}px: ${JSON.stringify(sample)}`);
      }
      if (heightSpread > 6) {
        fail(`${viewport.name} ${group.name} card heights are uneven by ${heightSpread}px: ${JSON.stringify(sample)}`);
      }
      if (mediaWidthSpread > 2 || mediaHeightSpread > 2) {
        fail(`${viewport.name} ${group.name} media boxes are uneven: ${JSON.stringify(sample)}`);
      }
      if (viewport.name === 'desktop' && group.name === 'product gallery cards') {
        const firstRowTop = sample[0].top;
        const firstRowCount = cardRects.filter((rect) => Math.abs(rect.top - firstRowTop) <= 2).length;
        if (firstRowCount !== 4) {
          fail(`desktop product gallery should show 4 cards in the first row, found ${firstRowCount}`);
        }
      }
    }

    if (viewport.name === 'desktop') {
      await page.locator('.qam-sale-products-grid .qam-card-media').first().hover();
      const quickViewTrigger = page.locator('.qam-sale-products-grid .qam-quick-view-btn').first();
      await quickViewTrigger.click();
      await page.waitForTimeout(250);
      const modalState = await page.locator('#quickViewModal').getAttribute('aria-hidden');
      if (modalState !== 'false') {
        fail('desktop quick view did not open with aria-hidden="false"');
      }
      await page.keyboard.press('Escape');
      await page.waitForTimeout(250);
      const closedState = await page.locator('#quickViewModal').getAttribute('aria-hidden');
      if (closedState !== 'true') {
        fail('desktop quick view did not close with Escape');
      }
    }

    if (consoleErrors.length > 0) {
      fail(`${viewport.name} console errors: ${consoleErrors.join(' | ')}`);
    }
    if (pageErrors.length > 0) {
      fail(`${viewport.name} page errors: ${pageErrors.join(' | ')}`);
    }
    if (failedLocalRequests.length > 0) {
      fail(`${viewport.name} failed local requests: ${failedLocalRequests.join(' | ')}`);
    }
    if (badLocalResponses.length > 0) {
      fail(`${viewport.name} bad local responses: ${badLocalResponses.join(' | ')}`);
    }

    await context.close();
  }

  await browser.close();

  if (process.exitCode) {
    process.exit(process.exitCode);
  }
  console.log('Home layout checks passed.');
})();
