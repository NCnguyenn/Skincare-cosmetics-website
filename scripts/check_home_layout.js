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
  { name: 'wide', width: 1600, height: 1100, hasTouch: false },
  { name: 'desktop', width: 1280, height: 1000, hasTouch: false },
  { name: 'laptop', width: 1024, height: 1000, hasTouch: false },
  { name: 'tablet', width: 768, height: 1024, hasTouch: false },
  { name: 'mobile', width: 390, height: 844, hasTouch: true },
];
const requestedViewport = process.env.HOME_VIEWPORT || '';
const activeViewports = requestedViewport
  ? viewports.filter((viewport) => viewport.name === requestedViewport)
  : viewports;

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

function fail(message) {
  console.error(`FAIL: ${message}`);
  process.exitCode = 1;
}

async function scrollEntirePage(page) {
  await page.evaluate(async () => {
    const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));
    const pageHeight = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
    const step = Math.max(360, Math.floor(window.innerHeight * 0.7));
    for (let y = 0; y <= pageHeight; y += step) {
      window.scrollTo(0, y);
      await wait(45);
    }
    window.scrollTo(0, 0);
    await wait(120);
  });
}

(async () => {
  fs.mkdirSync(screenshotDir, { recursive: true });
  const browser = await chromium.launch(chromePath ? { executablePath: chromePath } : {});

  if (!activeViewports.length) {
    throw new Error(`Unknown HOME_VIEWPORT: ${requestedViewport}`);
  }

  for (const viewport of activeViewports) {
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
    await page.waitForTimeout(350);
    await scrollEntirePage(page);

    const metrics = await page.evaluate((selectors) => {
      const mainText = document.querySelector('main')?.textContent || '';
      const bestGrid = document.querySelector('.ec-best .ec-product-grid');
      const hero = document.querySelector('.ec-home-hero');
      const sectionOffsets = selectors.map((selector) => document.querySelector(selector)?.offsetTop ?? -1);
      const bestIds = [...document.querySelectorAll('.ec-best [data-product-card] [data-action="add-cart"]')]
        .map((node) => node.dataset.id);
      const discoverIds = [...document.querySelectorAll('.ec-discover-products [data-product-card] [data-action="add-cart"]')]
        .map((node) => node.dataset.id);
      return {
        bodyClass: document.body.className,
        scrollWidth: document.documentElement.scrollWidth,
        clientWidth: document.documentElement.clientWidth,
        sectionOffsets,
        h1Count: document.querySelectorAll('main h1').length,
        heroText: hero?.textContent || '',
        heroRatio: hero ? hero.getBoundingClientRect().width / hero.getBoundingClientRect().height : 0,
        heroImage: hero?.querySelector('.ec-home-hero__image')?.getAttribute('src') || '',
        heroFetchPriority: hero?.querySelector('.ec-home-hero__image')?.getAttribute('fetchpriority') || '',
        brands: [...document.querySelectorAll('.ec-brand-discovery__brand')].map((node) => node.textContent.trim()),
        bestIds,
        discoverIds,
        bestOverflowX: bestGrid ? getComputedStyle(bestGrid).overflowX : '',
        bestSnap: bestGrid ? getComputedStyle(bestGrid).scrollSnapType : '',
        categoryCount: document.querySelectorAll('.ec-category-card').length,
        benefitCount: document.querySelectorAll('.ec-marketplace-benefit').length,
        newsletterAction: document.querySelector('.ec-home-newsletter form')?.getAttribute('action') || '',
        newsletterMethod: document.querySelector('.ec-home-newsletter form')?.getAttribute('method') || '',
        hasSpotlightCart: Boolean(document.querySelector('.ec-new-in-spotlight [data-action="add-cart"]')),
        usesSharedCards: document.querySelectorAll('.ec-best [data-product-card], .ec-discover-products [data-product-card]').length,
        hasFakeClaims: /AS SEEN IN|Product description can|2,431 reviews|VOGUE|HARPER'S BAZAAR/i.test(mainText),
      };
    }, requiredSections);

    if (!metrics.bodyClass.includes('editorial-commerce-home')) fail(`${viewport.name} missing editorial-commerce-home body class`);
    if (metrics.scrollWidth > metrics.clientWidth + 2) fail(`${viewport.name} horizontal overflow: ${metrics.scrollWidth} > ${metrics.clientWidth}`);
    if (metrics.sectionOffsets.some((offset) => offset < 0)) fail(`${viewport.name} missing approved Home section: ${JSON.stringify(metrics.sectionOffsets)}`);
    if (!metrics.sectionOffsets.every((offset, index, all) => index === 0 || offset > all[index - 1])) fail(`${viewport.name} Home sections are out of order`);
    if (metrics.h1Count !== 1) fail(`${viewport.name} expected one Home h1, found ${metrics.h1Count}`);
    if (!metrics.heroText.includes('Less routine.') || !metrics.heroText.includes('More ritual.')) fail(`${viewport.name} missing approved hero copy`);
    if (!metrics.heroImage.includes('hero_marble.png') || metrics.heroFetchPriority !== 'high') fail(`${viewport.name} hero campaign image or fetch priority is missing`);
    if (metrics.brands.length < 2 || new Set(metrics.brands.map((brand) => brand.toLowerCase())).size !== metrics.brands.length) fail(`${viewport.name} Brand Discovery must contain unique catalog brands`);
    if (metrics.bestIds.length < 1 || metrics.bestIds.length > 6) fail(`${viewport.name} expected one to six Best Sellers, found ${metrics.bestIds.length}`);
    if (new Set(metrics.bestIds).size !== metrics.bestIds.length) fail(`${viewport.name} duplicate Best Seller product ids`);
    if (metrics.discoverIds.length < 1 || metrics.discoverIds.length > 8) fail(`${viewport.name} expected one to eight More to Discover products, found ${metrics.discoverIds.length}`);
    if (new Set(metrics.discoverIds).size !== metrics.discoverIds.length) fail(`${viewport.name} duplicate More to Discover product ids`);
    if (metrics.discoverIds.some((id) => metrics.bestIds.includes(id))) fail(`${viewport.name} More to Discover repeats a Best Seller`);
    if (metrics.categoryCount !== 3) fail(`${viewport.name} expected three category cards, found ${metrics.categoryCount}`);
    if (metrics.benefitCount !== 4) fail(`${viewport.name} expected four marketplace benefits, found ${metrics.benefitCount}`);
    if (metrics.newsletterAction !== 'subscribe.php' || metrics.newsletterMethod.toLowerCase() !== 'post') fail(`${viewport.name} newsletter must POST to subscribe.php`);
    if (!metrics.hasSpotlightCart) fail(`${viewport.name} New In Spotlight must use the cart action hook`);
    if (metrics.usesSharedCards !== metrics.bestIds.length + metrics.discoverIds.length) fail(`${viewport.name} catalog grids must use shared product cards`);
    if (metrics.hasFakeClaims) fail(`${viewport.name} contains unsupported publication, review, or description copy`);

    if (viewport.name === 'desktop' && metrics.heroRatio < 1.9) fail(`desktop hero ratio should remain close to 16:7, found ${metrics.heroRatio.toFixed(2)}`);
    if (viewport.name === 'mobile' && metrics.heroRatio > 1) fail(`mobile hero should use a portrait crop, found ${metrics.heroRatio.toFixed(2)}`);
    if (viewport.name === 'mobile' && metrics.bestOverflowX !== 'auto') fail(`mobile Best Sellers must scroll horizontally, found ${metrics.bestOverflowX}`);
    if (viewport.name === 'mobile' && !metrics.bestSnap.includes('x')) fail(`mobile Best Sellers must use x scroll snap, found ${metrics.bestSnap}`);

    if (viewport.name === 'desktop' && metrics.hasSpotlightCart && metrics.bestIds.length > 0) {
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
    }

    await page.screenshot({ path: path.join(screenshotDir, `home-editorial-${viewport.name}.png`), fullPage: true });

    if (viewport.name === 'desktop') {
      const newsletterStates = [
        { query: '1', expected: 'Thank you for subscribing.' },
        { query: 'error', expected: 'Please enter a valid email address.' },
        { query: 'server-error', expected: 'We could not save your subscription. Please try again.' },
      ];
      for (const state of newsletterStates) {
        await page.goto(`${homeUrl}?subscribed=${encodeURIComponent(state.query)}`, { waitUntil: 'domcontentloaded', timeout: 20000 });
        const statusText = (await page.locator('.ec-home-newsletter__status').textContent())?.trim() || '';
        if (statusText !== state.expected) fail(`newsletter state ${state.query} rendered "${statusText}" instead of "${state.expected}"`);
      }

      await page.goto(homeUrl, { waitUntil: 'domcontentloaded', timeout: 20000 });
      await page.route('**/subscribe.php', async (route) => {
        await new Promise((resolve) => setTimeout(resolve, 600));
        await route.abort();
      });
      await page.locator('#ec-home-email').fill('reader@example.com');
      await page.locator('.ec-home-newsletter__form button').click({ noWaitAfter: true });
      await page.waitForTimeout(60);
      const submittingState = await page.locator('.ec-home-newsletter__form').evaluate((form) => ({
        busy: form.getAttribute('aria-busy'),
        buttonDisabled: form.querySelector('button')?.disabled || false,
        buttonText: form.querySelector('button')?.textContent?.trim() || '',
      }));
      if (submittingState.busy !== 'true' || !submittingState.buttonDisabled || submittingState.buttonText !== 'SUBSCRIBING...') {
        fail(`newsletter submitting state is incomplete: ${JSON.stringify(submittingState)}`);
      }
    }

    if (consoleErrors.length) fail(`${viewport.name} console errors: ${consoleErrors.join(' | ')}`);
    if (pageErrors.length) fail(`${viewport.name} page errors: ${pageErrors.join(' | ')}`);
    if (badLocalResponses.length) fail(`${viewport.name} bad local responses: ${badLocalResponses.join(' | ')}`);

    await context.close();
  }

  await browser.close();
  if (process.exitCode) process.exit(process.exitCode);
  console.log('Home editorial-commerce checks passed.');
})().catch((error) => {
  console.error(error);
  process.exit(1);
});
