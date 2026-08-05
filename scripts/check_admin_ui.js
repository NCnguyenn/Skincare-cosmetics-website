const puppeteer = require('puppeteer-core');
const fs = require('fs');
const path = require('path');
const crypto = require('crypto');
const { execFileSync } = require('child_process');

const root = path.resolve(__dirname, '..');
const baseUrl = process.env.UI_BASE_URL || 'http://Lumenora.test/';
const origin = new URL(baseUrl).origin;
const chromePath = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const phpPath = process.env.PHP_PATH || 'D:\\laragon\\bin\\php\\php-8.3.30-Win32-vs16-x64\\php.exe';
const token = crypto.randomBytes(6).toString('hex').toUpperCase();
const fixtureEnv = { ...process.env, ADMIN_UI_TOKEN: token, ADMIN_UI_PASSWORD: 'AdminUiPassword123!' };
const absolute = route => new URL(route, baseUrl).href;
const wait = ms => new Promise(resolve => setTimeout(resolve, ms));

function fixture(action) {
  const output = execFileSync(phpPath, [path.join(root, 'scripts', 'admin_ui_fixture.php'), action], { cwd: root, env: fixtureEnv, encoding: 'utf8' }).trim();
  return output ? JSON.parse(output.split(/\r?\n/).pop()) : {};
}

async function login(page, email, password) {
  await page.goto(absolute('login.php'), { waitUntil: 'domcontentloaded', timeout: 30000 });
  await page.type('#email', email);
  await page.type('#password', password);
  await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 30000 }), page.click('form.auth-form-card button[type="submit"]')]);
}

function watch(page) {
  const errors = { page: [], console: [], responses: [], failed: [] };
  page.on('pageerror', error => errors.page.push(error.message));
  page.on('console', message => { if (message.type() === 'error' && !/Failed to load resource|net::ERR_/i.test(message.text())) errors.console.push(message.text()); });
  page.on('response', response => { if (response.url().startsWith(origin) && response.status() >= 400 && !response.url().endsWith('/favicon.ico')) errors.responses.push(`${response.url()}: ${response.status()}`); });
  page.on('requestfailed', request => { if (request.url().startsWith(origin) && !request.url().endsWith('/favicon.ico')) errors.failed.push(`${request.url()}: ${request.failure()?.errorText || 'failed'}`); });
  return errors;
}

async function inspect(page, route, viewport) {
  await page.setViewport({ ...viewport, deviceScaleFactor: 1 });
  const errors = watch(page);
  const response = await page.goto(absolute(route), { waitUntil: 'domcontentloaded', timeout: 30000 });
  await wait(250);
  if (!response || response.status() >= 400) throw new Error(`${route} returned ${response?.status() || 'no response'}`);
  const metrics = await page.evaluate(() => ({
    title: document.title,
    textLength: (document.querySelector('main')?.innerText || '').trim().length,
    scrollWidth: document.documentElement.scrollWidth,
    clientWidth: document.documentElement.clientWidth,
    brokenImages: [...document.images].filter(image => image.complete && image.naturalWidth === 0 && image.src).map(image => image.src),
    placeholderLinks: [...document.querySelectorAll('a[href="#"]')].length,
    shell: Boolean(document.querySelector('[data-admin-shell]')),
  }));
  if (!metrics.shell || metrics.textLength < 40) throw new Error(`${route} rendered an incomplete Admin shell`);
  if (metrics.scrollWidth > metrics.clientWidth + 2) throw new Error(`${route} horizontal overflow ${metrics.scrollWidth} > ${metrics.clientWidth}`);
  if (metrics.brokenImages.length) throw new Error(`${route} has broken images: ${metrics.brokenImages.join(', ')}`);
  if (metrics.placeholderLinks) throw new Error(`${route} has placeholder links`);
  if (Object.values(errors).some(values => values.length)) throw new Error(`${route} runtime errors: ${JSON.stringify(errors)}`);
}

async function submitAndWait(page, selector) {
  await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 30000 }), page.click(selector)]);
  await wait(200);
}

async function main() {
  if (!fs.existsSync(chromePath)) throw new Error(`Chrome executable not found: ${chromePath}`);
  if (!fs.existsSync(phpPath)) throw new Error(`PHP executable not found: ${phpPath}`);
  const data = fixture('create');
  const browser = await puppeteer.launch({ executablePath: chromePath, headless: true, args: ['--no-sandbox'] });
  try {
    const anonymousContext = await browser.createBrowserContext();
    const anonymous = await anonymousContext.newPage();
    await anonymous.goto(absolute('login.php'), { waitUntil: 'domcontentloaded' });
    const anonymousApi = await anonymous.evaluate(async url => { const response = await fetch(url, { method: 'POST', body: new URLSearchParams() }); return { status: response.status, body: await response.json() }; }, absolute('admin-api/settings.php'));
    if (anonymousApi.status !== 401 || anonymousApi.body.code !== 'authentication_required') throw new Error(`Anonymous Admin API boundary failed: ${JSON.stringify(anonymousApi)}`);
    await anonymousContext.close();

    const customerContext = await browser.createBrowserContext();
    const customerPage = await customerContext.newPage();
    await login(customerPage, data.customer_email, data.password);
    await customerPage.goto(absolute('admin/index.php'), { waitUntil: 'domcontentloaded' });
    if (new URL(customerPage.url()).pathname.includes('/admin/')) throw new Error(`Customer reached Admin UI: ${customerPage.url()}`);
    await customerContext.close();

    const adminContext = await browser.createBrowserContext();
    const admin = await adminContext.newPage();
    await login(admin, data.admin_email, data.password);
    if (!new URL(admin.url()).pathname.endsWith('/admin/index.php')) throw new Error(`Admin login did not route to dashboard: ${admin.url()}`);
    const invalidCsrf = await admin.evaluate(async url => { const response = await fetch(url, { method: 'POST', body: new URLSearchParams({ action: 'set_status', csrf_token: 'invalid' }) }); return { status: response.status, body: await response.json() }; }, absolute('admin-api/settings.php'));
    if (invalidCsrf.status !== 403 || invalidCsrf.body.code !== 'invalid_csrf') throw new Error(`Authenticated CSRF boundary failed: ${JSON.stringify(invalidCsrf)}`);

    const coreRoutes = ['admin/index.php','admin/products.php','admin/orders.php','admin/customers.php','admin/content.php','admin/settings.php'];
    for (const viewport of [{ width: 1440, height: 1000 }, { width: 390, height: 844 }]) {
      for (const route of coreRoutes) await inspect(admin, route, viewport);
    }
    for (const route of [`admin/product-edit.php?id=${data.product_id}`,'admin/brands.php','admin/categories.php','admin/types.php',`admin/order-detail.php?order=${encodeURIComponent(data.order_number)}`,`admin/customer-detail.php?id=${data.customer_id}`,'admin/content.php?tab=contact','admin/content.php?tab=newsletter','admin/blog-edit.php']) await inspect(admin, route, { width: 1440, height: 1000 });

    await admin.setViewport({ width: 390, height: 844, deviceScaleFactor: 1 });
    await admin.goto(absolute('admin/index.php'), { waitUntil: 'domcontentloaded' });
    await admin.click('[data-admin-sidebar-toggle]');
    if (!(await admin.$eval('[data-admin-shell]', shell => shell.classList.contains('is-sidebar-open')))) throw new Error('Mobile Admin sidebar did not open');
    await wait(300);
    await admin.click('[data-admin-sidebar-close]');
    if (await admin.$eval('[data-admin-shell]', shell => shell.classList.contains('is-sidebar-open'))) throw new Error('Mobile Admin sidebar did not close');

    await admin.setViewport({ width: 1440, height: 1000, deviceScaleFactor: 1 });
    await admin.goto(absolute('admin/product-edit.php'), { waitUntil: 'domcontentloaded' });
    if (await admin.$eval('form.admin-editor-grid', form => form.checkValidity())) throw new Error('Blank product editor unexpectedly passed browser validation');
    await admin.goto(absolute(`admin/product-edit.php?id=${data.product_id}`), { waitUntil: 'domcontentloaded' });
    let upload = await admin.$('.admin-upload-form input[type="file"]');
    await upload.uploadFile(__filename);
    await admin.type('.admin-upload-form input[name="alt_text"]', 'Invalid upload fixture');
    await submitAndWait(admin, '.admin-upload-form button[type="submit"]');
    if (!/Only JPEG, PNG and WebP images are allowed/.test(await admin.$eval('main', node => node.innerText))) throw new Error('Invalid product image did not produce a visible validation error');
    upload = await admin.$('.admin-upload-form input[type="file"]');
    await upload.uploadFile(path.join(root, 'images', 'blog.png'));
    await admin.$eval('.admin-upload-form input[name="alt_text"]', input => { input.value = 'Admin UI release image'; });
    await submitAndWait(admin, '.admin-upload-form button[type="submit"]');
    if (!/Product image uploaded successfully/.test(await admin.$eval('main', node => node.innerText))) throw new Error('Valid product image upload did not succeed');
    await submitAndWait(admin, '.admin-status-action button[type="submit"]');
    if (await admin.$eval('input[name="status"]', input => input.value) !== 'active') throw new Error('Product activation did not persist');
    await admin.goto(absolute(`product.php?id=${encodeURIComponent(data.legacy_id)}`), { waitUntil: 'domcontentloaded' });
    if ((await admin.$eval('main', node => node.innerText)).length < 80 || !(await admin.$('#addToCartBtn'))) throw new Error('Activated Admin product is not visible in User product detail');

    await admin.goto(absolute(`admin/order-detail.php?order=${encodeURIComponent(data.order_number)}`), { waitUntil: 'domcontentloaded' });
    await admin.select('.admin-transition-form select[name="status"]', 'processing');
    await admin.type('.admin-transition-form textarea[name="note"]', 'Processed by release harness');
    await submitAndWait(admin, '.admin-transition-form button[type="submit"]');
    if (!/processing/i.test(await admin.$eval('main', node => node.innerText))) throw new Error('Order status action did not persist');

    await admin.goto(absolute(`admin/customer-detail.php?id=${data.customer_id}`), { waitUntil: 'domcontentloaded' });
    await submitAndWait(admin, '.admin-transition-form button[type="submit"]');
    if (!/inactive/i.test(await admin.$eval('main', node => node.innerText))) throw new Error('Customer status action did not persist');

    await admin.goto(absolute('admin/settings.php'), { waitUntil: 'domcontentloaded' });
    await admin.evaluate(code => {
      const form = [...document.forms].find(candidate => candidate.querySelector('input[name="action"][value="save_promotion"]'));
      form.querySelector('[name="code"]').value = code;
      form.querySelector('[name="discount_type"]').value = 'flat';
      form.querySelector('[name="discount_value"]').value = '5.00';
      form.querySelector('[name="minimum_order_amount"]').value = '0.00';
      form.querySelector('[name="usage_limit"]').value = '5';
    }, data.promotion_code);
    await submitAndWait(admin, 'form:has(input[name="action"][value="save_promotion"]) button[type="submit"]');
    if (!(await admin.$eval('main', (node, code) => node.innerText.includes(code), data.promotion_code))) throw new Error('Settings promotion save did not persist');
    await admin.goto(absolute('admin/content.php?tab=contact'), { waitUntil: 'domcontentloaded' });
    if (!/Contact/i.test(await admin.$eval('main', node => node.innerText))) throw new Error('Content contact tab did not render');
    await adminContext.close();
  } finally {
    await browser.close();
    await wait(3000);
    fixture('cleanup');
  }
  console.log('Admin UI smoke checks passed (auth, modules, responsive shell, CRUD journeys, User visibility and security boundaries).');
}

main().catch(error => { console.error(`FAIL: ${error.stack || error.message}`); try { fixture('cleanup'); } catch {} process.exit(1); });
