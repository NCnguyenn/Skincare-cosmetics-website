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
