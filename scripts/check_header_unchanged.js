const puppeteer = require('puppeteer-core');

const baseUrl = process.env.UI_BASE_URL || 'http://127.0.0.1:8088/';
const chromePath = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const viewports = [
  { name: 'desktop', width: 1440, height: 1000 },
  { name: 'mobile', width: 390, height: 844 },
];

async function readHeader(page, route) {
  const response = await page.goto(new URL(route, baseUrl).href, {
    waitUntil: 'domcontentloaded',
    timeout: 30000,
  });
  if (!response || response.status() >= 400) {
    throw new Error(`${route}: HTTP ${response?.status()}`);
  }
  await page.evaluate(async () => {
    if (document.fonts?.ready) await document.fonts.ready;
  });
  await new Promise((resolve) => setTimeout(resolve, 250));

  return page.evaluate(() => {
    const properties = [
      'display',
      'position',
      'height',
      'minHeight',
      'maxHeight',
      'paddingTop',
      'paddingRight',
      'paddingBottom',
      'paddingLeft',
      'marginTop',
      'marginRight',
      'marginBottom',
      'marginLeft',
      'backgroundColor',
      'borderTopWidth',
      'borderRightWidth',
      'borderBottomWidth',
      'borderLeftWidth',
      'borderRadius',
      'boxShadow',
      'color',
      'fontFamily',
      'fontSize',
      'fontWeight',
      'letterSpacing',
      'gap',
      'alignItems',
      'justifyContent',
      'visibility',
      'opacity',
      'overflow',
      'pointerEvents',
      'transform',
    ];
    const snapshot = (selector, includeRect = false) => {
      const element = document.querySelector(selector);
      if (!element) return null;
      const style = getComputedStyle(element);
      const result = Object.fromEntries(properties.map((property) => [property, style[property]]));
      if (includeRect) {
        const rect = element.getBoundingClientRect();
        result.rect = {
          x: Math.round(rect.x * 100) / 100,
          y: Math.round(rect.y * 100) / 100,
          width: Math.round(rect.width * 100) / 100,
          height: Math.round(rect.height * 100) / 100,
        };
      }
      return result;
    };
    const header = document.querySelector('.site-header');
    const bodyStyle = getComputedStyle(document.body);
    const body = Object.fromEntries([
      'marginTop',
      'marginRight',
      'marginBottom',
      'marginLeft',
      'paddingTop',
      'paddingRight',
      'paddingBottom',
      'paddingLeft',
      'backgroundColor',
      'color',
    ].map((property) => [property, bodyStyle[property]]));
    return {
      className: header?.className || '',
      body,
      header: snapshot('.site-header', true),
      container: snapshot('.site-header > .container-fluid', true),
      masthead: snapshot('.site-header .masthead-shell', true),
      brand: snapshot('.site-header .brand-mark'),
      centerNav: snapshot('.site-header .scrolled-center-nav'),
      navRow: snapshot('.site-header .site-nav-row'),
      actions: snapshot('.site-header .masthead-shell > div:last-child'),
      mobileMenu: snapshot('.mobile-menu', true),
      mobileMenuPanel: snapshot('.mobile-menu__panel'),
    };
  });
}

async function main() {
  const browser = await puppeteer.launch({
    executablePath: chromePath,
    headless: true,
    args: ['--no-sandbox'],
  });

  try {
    for (const viewport of viewports) {
      const page = await browser.newPage();
      await page.setViewport({
        width: viewport.width,
        height: viewport.height,
        deviceScaleFactor: 1,
      });

      const baseline = await readHeader(page, 'blog.php');
      if ((baseline.mobileMenu?.rect?.height || 0) > 0.5) {
        throw new Error(
          `${viewport.name} blog.php: Closed mobile menu occupies ${baseline.mobileMenu.rect.height}px below the Header`,
        );
      }
      for (const route of ['index.php']) {
        const actual = await readHeader(page, route);
        if ((actual.mobileMenu?.rect?.height || 0) > 0.5) {
          throw new Error(
            `${viewport.name} ${route}: Closed mobile menu occupies ${actual.mobileMenu.rect.height}px below the Header`,
          );
        }
        if (actual.className !== baseline.className) {
          throw new Error(
            `${viewport.name} ${route}: Header classes changed from "${baseline.className}" to "${actual.className}"`,
          );
        }
        if (JSON.stringify(actual) !== JSON.stringify(baseline)) {
          const component = Object.keys(baseline).find(
            (key) => JSON.stringify(actual[key]) !== JSON.stringify(baseline[key]),
          );
          const property = component && baseline[component] && typeof baseline[component] === 'object'
            ? Object.keys(baseline[component]).find(
                (key) => actual[component]?.[key] !== baseline[component]?.[key],
              )
            : null;
          const detail = component
            ? ` (${component}${property ? `.${property}: "${baseline[component][property]}" -> "${actual[component][property]}"` : ''})`
            : '';
          throw new Error(`${viewport.name} ${route}: Header computed layout differs from the default Header${detail}`);
        }
      }

      if (viewport.name === 'mobile') {
        await page.click('#mobileMenuBtn');
        await new Promise((resolve) => setTimeout(resolve, 700));
        const openMenu = await page.evaluate(() => {
          const menu = document.querySelector('#mobileMenu');
          const button = document.querySelector('#mobileMenuBtn');
          return {
            height: menu?.getBoundingClientRect().height || 0,
            expanded: button?.getAttribute('aria-expanded'),
            visible: menu ? getComputedStyle(menu).visibility : 'hidden',
          };
        });
        if (openMenu.height < 100 || openMenu.expanded !== 'true' || openMenu.visible !== 'visible') {
          throw new Error(`mobile index.php: Mobile menu no longer opens correctly (${JSON.stringify(openMenu)})`);
        }

        await page.click('#mobileMenuBtn');
        await new Promise((resolve) => setTimeout(resolve, 700));
        const closedHeight = await page.$eval('#mobileMenu', (menu) => menu.getBoundingClientRect().height);
        if (closedHeight > 0.5) {
          throw new Error(`mobile index.php: Closed mobile menu still occupies ${closedHeight}px`);
        }
      }

      await page.close();
    }
  } finally {
    await browser.close();
  }

  console.log('PASS Home preserves the default Header');
}

main().catch((error) => {
  console.error(`FAIL: ${error.message}`);
  process.exit(1);
});
