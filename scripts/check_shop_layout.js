const { chromium } = require('playwright');
const fs = require('fs');
const path = require('path');

const shopUrl = process.env.SHOP_URL || 'http://127.0.0.1:8088/shop.php';
const shopOrigin = new URL(shopUrl).origin;
const screenshotDir = process.env.SHOP_SCREENSHOT_DIR || path.join(process.cwd(), '.tmp');
const chromePath = process.env.CHROME_PATH || [
  'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
  'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
].find((candidate) => {
  try {
    fs.accessSync(candidate);
    return true;
  } catch (error) {
    return false;
  }
});

const viewports = [
  { name: 'desktop', width: 1440, height: 1100 },
  { name: 'tablet', width: 900, height: 1100 },
  { name: 'mobile', width: 390, height: 844 },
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
    const context = await browser.newContext({ viewport, deviceScaleFactor: 1 });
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
      if (response.url().startsWith(shopOrigin) && response.status() >= 400 && !response.url().endsWith('/favicon.ico')) {
        badLocalResponses.push(`${response.url()}: ${response.status()}`);
      }
    });

    await page.goto(shopUrl, { waitUntil: 'domcontentloaded', timeout: 20000 });
    await page.waitForTimeout(450);

    const metrics = await page.evaluate(() => ({
      scrollWidth: document.documentElement.scrollWidth,
      clientWidth: document.documentElement.clientWidth,
      heroImage: document.querySelector('.qam-shop-hero-image')?.getAttribute('src') || '',
      heroCopy: document.querySelector('.qam-shop-hero-content')?.getBoundingClientRect().toJSON() || null,
      heroMedia: document.querySelector('.qam-shop-hero-image-wrap')?.getBoundingClientRect().toJSON() || null,
      forbiddenCount: document.querySelectorAll('.qam-qv-eye, .qam-quick-view-trigger, #shopQuickView, .qam-feature-card').length,
      cards: [...document.querySelectorAll('.qam-standard-card')].map((card) => {
        const media = card.querySelector('.product-art-core')?.getBoundingClientRect();
        const cart = card.querySelector('.product-card-cart-action')?.getBoundingClientRect();
        return {
          media: media?.toJSON() || null,
          cart: cart?.toJSON() || null,
          cartVisible: cart ? cart.width > 0 && cart.height >= 44 : false,
        };
      }),
    }));

    if (metrics.scrollWidth > metrics.clientWidth + 2) {
      fail(`${viewport.name} has horizontal overflow: ${metrics.scrollWidth} > ${metrics.clientWidth}`);
    }
    if (!metrics.heroImage.includes('shop-all-cover.webp')) {
      fail(`${viewport.name} does not use the Shop All-only hero image`);
    }
    if (!metrics.heroCopy || !metrics.heroMedia || overlaps(metrics.heroCopy, metrics.heroMedia)) {
      fail(`${viewport.name} hero copy overlaps or is missing its media region`);
    }
    if (viewport.name === 'mobile' && metrics.heroCopy && metrics.heroMedia && metrics.heroCopy.bottom > metrics.heroMedia.top + 1) {
      fail('mobile hero copy is not stacked before the hero image');
    }
    if (metrics.forbiddenCount !== 0) {
      fail(`${viewport.name} renders ${metrics.forbiddenCount} removed Quick View/feature-card elements`);
    }
    if (metrics.cards.length < 1) {
      fail(`${viewport.name} rendered no standard product cards`);
    }
    metrics.cards.forEach((card, index) => {
      if (!card.media || !card.cart || !card.cartVisible) {
        fail(`${viewport.name} card ${index + 1} is missing a visible media/cart region`);
      } else if (card.cart.top < card.media.bottom - 1) {
        fail(`${viewport.name} card ${index + 1} cart action overlaps its media`);
      }
    });

    await page.evaluate(async () => {
      const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));
      const pageHeight = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
      const step = Math.max(420, Math.floor(window.innerHeight * 0.75));
      for (let y = 0; y <= pageHeight; y += step) {
        window.scrollTo(0, y);
        await wait(55);
      }
      window.scrollTo(0, 0);
      await wait(120);
    });
    await page.screenshot({ path: path.join(screenshotDir, `shop-layout-${viewport.name}.png`), fullPage: true });

    const filterTrigger = page.locator('#filterDrawerTrigger');
    await filterTrigger.click();
    await page.waitForTimeout(500);
    const drawer = page.locator('#filterDrawer');
    const panel = drawer.locator('.qam-filter-drawer-panel');
    const backdrop = drawer.locator('.qam-filter-drawer-backdrop');
    const drawerState = await drawer.getAttribute('aria-hidden');
    const panelBox = await panel.boundingBox();
    const backdropFilter = await backdrop.evaluate((element) => getComputedStyle(element).backdropFilter);
    await page.screenshot({ path: path.join(screenshotDir, `shop-filter-${viewport.name}.png`) });

    if (drawerState !== 'false') fail(`${viewport.name} filter drawer did not open`);
    if (!panelBox) fail(`${viewport.name} filter drawer has no dimensions`);
    if (panelBox && viewport.name === 'desktop' && panelBox.width > 441) fail(`desktop filter drawer is ${panelBox.width}px wide`);
    if (panelBox && viewport.name === 'mobile' && Math.abs(panelBox.width - viewport.width) > 2) fail(`mobile drawer width is ${panelBox.width}px`);
    if (backdropFilter !== 'none') fail(`${viewport.name} filter backdrop still blurs content: ${backdropFilter}`);

    if (viewport.name === 'desktop') {
      const categoryCheckbox = page.locator('#filter-cat-skincare');
      await Promise.all([
        page.waitForURL((url) => url.searchParams.getAll('categories[]').includes('skincare'), { timeout: 5000 }),
        categoryCheckbox.check(),
      ]);

      await page.locator('#filterDrawerTrigger').click();
      const searchInput = page.locator('#shop-filter-search');
      await Promise.all([
        page.waitForURL((url) => url.searchParams.get('search') === 'serum', { timeout: 5000 }),
        searchInput.fill('serum'),
      ]);

      await page.goto(shopUrl, { waitUntil: 'domcontentloaded', timeout: 20000 });
    }

    const currentFilterTrigger = page.locator('#filterDrawerTrigger');
    const currentDrawer = page.locator('#filterDrawer');
    if (await currentDrawer.getAttribute('aria-hidden') !== 'false') {
      await currentFilterTrigger.click();
    }
    await page.keyboard.press('Escape');
    await page.waitForTimeout(80);
    if (await currentDrawer.getAttribute('aria-hidden') !== 'true') fail(`${viewport.name} filter drawer did not close with Escape`);
    if (!(await currentFilterTrigger.evaluate((element) => document.activeElement === element))) fail(`${viewport.name} filter trigger did not regain focus`);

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
