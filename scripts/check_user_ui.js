const puppeteer = require('puppeteer-core');
const fs = require('fs');

const baseUrl = process.env.UI_BASE_URL || 'http://Lumenora.test/';
const origin = new URL(baseUrl).origin;
const chromePath = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const viewports = [
  { name: 'desktop', width: 1440, height: 1000 },
  { name: 'mobile', width: 390, height: 844 },
];

function absolute(path) {
  return new URL(path, baseUrl).href;
}

function localError(responseUrl, status) {
  return responseUrl.startsWith(origin) && status >= 400 && !responseUrl.endsWith('/favicon.ico');
}

async function waitForSettled(page) {
  await new Promise(resolve => setTimeout(resolve, 350));
}

async function scrollPage(page) {
  await page.evaluate(async () => {
    document.querySelectorAll('img[loading="lazy"]').forEach((image) => {
      image.loading = 'eager';
    });
    const step = Math.max(400, Math.floor(innerHeight * 0.75));
    for (let y = 0; y < document.documentElement.scrollHeight; y += step) {
      scrollTo(0, y);
      await new Promise(resolve => setTimeout(resolve, 30));
    }
    scrollTo(0, 0);
  });
  await page.waitForFunction(
    () => [...document.images].every((image) => image.complete),
    { timeout: 10000 },
  );
  await page.evaluate(async () => {
    await Promise.all([...document.images]
      .map((image) => typeof image.decode === 'function' ? image.decode().catch(() => {}) : Promise.resolve()));

    const brokenImages = [...document.images]
      .filter((image) => image.complete && image.naturalWidth === 0 && image.src);
    await Promise.all(brokenImages.map((image) => new Promise((resolve) => {
      const retryUrl = new URL(image.currentSrc || image.src, location.href);
      retryUrl.searchParams.set('ui-image-retry', Date.now().toString());
      image.onload = resolve;
      image.onerror = resolve;
      image.srcset = '';
      image.src = retryUrl.href;
    })));
  });
}

async function inspectPage(browser, path, viewport, options = {}) {
  const page = await browser.newPage();
  await page.setViewport({ width: viewport.width, height: viewport.height, deviceScaleFactor: 1 });
  const errors = { page: [], console: [], responses: [], failedRequests: [] };
  page.on('pageerror', error => errors.page.push(error.message));
  page.on('console', message => {
    if (message.type() === 'error' && !/Failed to load resource|net::ERR_/i.test(message.text())) {
      errors.console.push(message.text());
    }
  });
  page.on('response', response => {
    if (localError(response.url(), response.status())) errors.responses.push(`${response.url()}: ${response.status()}`);
  });
  page.on('requestfailed', request => {
    if (request.url().startsWith(origin) && !request.url().endsWith('/favicon.ico')) errors.failedRequests.push(`${request.url()}: ${request.failure()?.errorText || 'failed'}`);
  });

  const response = await page.goto(absolute(path), { waitUntil: 'domcontentloaded', timeout: 30000 });
  await waitForSettled(page);
  if (!response || response.status() >= 400) throw new Error(`${path} returned ${response?.status() || 'no response'}`);
  if (options.scroll) await scrollPage(page);

  const metrics = await page.evaluate(() => {
    const main = document.querySelector('main');
    const brokenImages = [...document.images].filter(image => image.complete && image.naturalWidth === 0 && image.src && !image.src.endsWith('/favicon.ico'));
    const placeholders = [...document.querySelectorAll('a[href="#"], button[data-action]')]
      .filter(node => node.getAttribute('href') === '#' && !node.closest('footer'));
    return {
      title: document.title,
      textLength: (main?.innerText || document.body.innerText || '').trim().length,
      scrollWidth: document.documentElement.scrollWidth,
      clientWidth: document.documentElement.clientWidth,
      brokenImages: brokenImages.map(image => image.src),
      placeholderLinks: placeholders.length,
      bodyClass: document.body.className,
    };
  });
  if (metrics.textLength < 40) throw new Error(`${path} rendered too little content (${metrics.textLength} chars)`);
  if (metrics.scrollWidth > metrics.clientWidth + 2) throw new Error(`${path} horizontal overflow ${metrics.scrollWidth} > ${metrics.clientWidth}`);
  if (metrics.brokenImages.length) throw new Error(`${path} has broken images: ${metrics.brokenImages.join(', ')}`);
  if (metrics.placeholderLinks) throw new Error(`${path} has ${metrics.placeholderLinks} placeholder links`);
  if (errors.page.length || errors.console.length || errors.responses.length || errors.failedRequests.length) {
    throw new Error(`${path} runtime errors: ${JSON.stringify(errors)}`);
  }
  await page.close();
  return metrics;
}

async function main() {
  if (!fs.existsSync(chromePath)) throw new Error(`Chrome executable not found: ${chromePath}`);
  const browser = await puppeteer.launch({ executablePath: chromePath, headless: true, args: ['--no-sandbox'] });
  try {
    const staticPages = ['index.php', 'shop.php', 'quiz.php', 'about.php', 'blog.php', 'contact.php', 'cart.php', 'login.php', 'register.php', 'wishlist.php', '404.php'];
    for (const viewport of viewports) {
      for (const path of staticPages) {
        await inspectPage(browser, path, viewport, { scroll: ['index.php', 'shop.php', 'about.php', 'blog.php', 'contact.php'].includes(path) });
      }
    }

    const page = await browser.newPage();
    await page.setViewport({ width: 1440, height: 1000 });
    await page.goto(absolute('shop.php'), { waitUntil: 'domcontentloaded', timeout: 30000 });
    await waitForSettled(page);
    const productHref = await page.$eval('.ec-shop-grid .ec-product-card__image-link', node => node.getAttribute('href'));
    if (!productHref) throw new Error('Shop did not expose a product detail link');
    await page.goto(absolute(productHref), { waitUntil: 'domcontentloaded', timeout: 30000 });
    await waitForSettled(page);
    const productText = await page.$eval('main', node => node.innerText);
    if (productText.length < 80 || !(await page.$('#addToCartBtn'))) throw new Error('Product detail page is incomplete');
    await page.close();

    const blogPage = await browser.newPage();
    await blogPage.setViewport({ width: 1440, height: 1000 });
    await blogPage.goto(absolute('blog.php'), { waitUntil: 'domcontentloaded', timeout: 30000 });
    await waitForSettled(blogPage);
    const articleHref = await blogPage.$eval('a[href*="article.php?id="]', node => node.getAttribute('href'));
    if (!articleHref) throw new Error('Blog did not expose an article link');
    await blogPage.goto(absolute(articleHref), { waitUntil: 'domcontentloaded', timeout: 30000 });
    await waitForSettled(blogPage);
    if ((await blogPage.$eval('main', node => node.innerText)).length < 80) throw new Error('Article page is incomplete');
    await blogPage.close();

    const quizFlow = await browser.newPage();
    await quizFlow.setViewport({ width: 390, height: 844 });
    await quizFlow.goto(absolute('quiz.php'), { waitUntil: 'domcontentloaded', timeout: 30000 });
    await quizFlow.evaluate(() => localStorage.removeItem('glowcare_cart'));
    await quizFlow.click('#startQuizBtn');
    for (let step = 0; step < 5; step += 1) {
      await quizFlow.waitForSelector('#quizOptions .option-card', { visible: true, timeout: 5000 });
      await quizFlow.click('#quizOptions .option-card');
      await new Promise(resolve => setTimeout(resolve, 500));
    }
    await quizFlow.waitForSelector('#quizResults:not(.d-none) #addFullRoutineBtn', { visible: true, timeout: 6000 });
    const recommendationCount = await quizFlow.$$eval('#resultsGrid > .col', nodes => nodes.length);
    if (recommendationCount < 1 || recommendationCount > 4) throw new Error(`Quiz produced ${recommendationCount} recommendations`);
    await quizFlow.click('#addFullRoutineBtn');
    await new Promise(resolve => setTimeout(resolve, 150));
    const routineCart = await quizFlow.evaluate(() => JSON.parse(localStorage.getItem('glowcare_cart') || '[]'));
    if (routineCart.length !== recommendationCount || routineCart.some(item => Object.keys(item).sort().join(',') !== 'id,quantity')) throw new Error(`Quiz Cart storage contract failed: ${JSON.stringify(routineCart)}`);
    await quizFlow.close();

    const flow = await browser.newPage();
    await flow.setViewport({ width: 1440, height: 1000 });
    await flow.goto(absolute('shop.php'), { waitUntil: 'domcontentloaded', timeout: 30000 });
    await waitForSettled(flow);
    const interaction = await flow.evaluate(() => {
      localStorage.removeItem('glowcare_cart');
      localStorage.removeItem('glowcare_wishlist');
      const add = document.querySelector('[data-action="add-cart"]');
      const wish = document.querySelector('[data-action="toggle-wish"]');
      add?.click();
      wish?.click();
      return { id: add?.dataset.id || '', cart: localStorage.getItem('glowcare_cart'), wishlist: localStorage.getItem('glowcare_wishlist') };
    });
    await waitForSettled(flow);
    const cartState = JSON.parse(interaction.cart || '[]');
    const wishlistState = JSON.parse(interaction.wishlist || '[]');
    if (!interaction.id || cartState.length !== 1 || cartState[0].id !== interaction.id || cartState[0].quantity !== 1 || Object.keys(cartState[0]).length !== 2) throw new Error(`Cart storage contract failed: ${interaction.cart}`);
    if (wishlistState.length !== 1 || wishlistState[0].id !== interaction.id || Object.keys(wishlistState[0]).length !== 1) throw new Error(`Wishlist storage contract failed: ${interaction.wishlist}`);
    await flow.goto(absolute('cart.php'), { waitUntil: 'domcontentloaded', timeout: 30000 });
    await waitForSettled(flow);
    await new Promise(resolve => setTimeout(resolve, 500));
    const cartMetrics = await flow.evaluate(() => ({
      name: document.querySelector('#cartList a[href*="product.php"]')?.textContent?.trim() || '',
      shipping: document.querySelector('#summaryShipping')?.textContent?.trim() || '',
      total: document.querySelector('#summaryTotal')?.textContent?.trim() || '',
      checkoutDisabled: document.querySelector('a[href="checkout.php"]')?.getAttribute('aria-disabled'),
    }));
    if (!cartMetrics.name || !/^\$\d+\.\d{2}$|^Free$/.test(cartMetrics.shipping) || !/^\$\d+\.\d{2}$/.test(cartMetrics.total) || cartMetrics.checkoutDisabled !== 'false') throw new Error(`Cart quote render failed: ${JSON.stringify(cartMetrics)}`);
    await flow.goto(absolute('checkout.php'), { waitUntil: 'domcontentloaded', timeout: 30000 });
    if (!new URL(flow.url()).pathname.endsWith('/login.php')) throw new Error(`Unauthenticated checkout did not redirect to login: ${flow.url()}`);
    for (const protectedPath of ['profile.php', 'profile-setup.php', 'order-detail.php', 'order-success.php']) {
      await flow.goto(absolute(protectedPath), { waitUntil: 'domcontentloaded', timeout: 30000 });
      if (!new URL(flow.url()).pathname.endsWith('/login.php')) throw new Error(`${protectedPath} did not enforce authentication: ${flow.url()}`);
    }
    await flow.close();
  } finally {
    await browser.close();
  }
  console.log(`User UI smoke checks passed (${viewports.length} viewports, navigation, storage, cart quote).`);
}

main().catch(error => { console.error(`FAIL: ${error.message}`); process.exit(1); });
