const puppeteer = require('puppeteer-core');
const fs = require('fs');
const path = require('path');

const baseUrl = process.env.UI_BASE_URL || 'http://127.0.0.1:8088/';
const chromePath = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const outputDir = path.join(__dirname, '..', '.tmp');
const viewports = [
  { name: 'desktop', width: 1440, height: 1000 },
  { name: 'tablet', width: 1024, height: 900 },
  { name: 'mobile', width: 390, height: 844 },
];
const selectors = [
  '.ec-home-hero',
  '.ec-home-brand-rail',
  '.ec-home-concerns',
  '.ec-best',
  '.ec-home-cover-story',
  '.ec-home-ritual',
  '.ec-home-ritual-guide',
  '.ec-home-community',
  '.ec-home-newsletter',
];
const optionalSelectors = new Set(['.ec-home-brand-rail']);

async function scrollPage(page) {
  await page.evaluate(async () => {
    const step = Math.max(400, Math.floor(innerHeight * 0.75));
    for (let y = 0; y < document.documentElement.scrollHeight; y += step) {
      scrollTo(0, y);
      await new Promise(resolve => setTimeout(resolve, 30));
    }
    scrollTo(0, 0);
  });
  await new Promise(resolve => setTimeout(resolve, 350));
}

async function main() {
  fs.mkdirSync(outputDir, { recursive: true });
  const browser = await puppeteer.launch({ executablePath: chromePath, headless: true, args: ['--no-sandbox'] });
  try {
    for (const viewport of viewports) {
      const page = await browser.newPage();
      await page.setViewport({ width: viewport.width, height: viewport.height, deviceScaleFactor: 1 });
      const response = await page.goto(new URL('index.php', baseUrl).href, { waitUntil: 'domcontentloaded', timeout: 30000 });
      if (!response || response.status() >= 400) throw new Error(`${viewport.name}: Home returned ${response?.status()}`);
      await new Promise(resolve => setTimeout(resolve, 350));
      await scrollPage(page);
      const metrics = await page.evaluate((sectionSelectors, optionalSectionSelectors) => {
        const optionalSet = new Set(optionalSectionSelectors);
        const missing = sectionSelectors.filter(selector => !optionalSet.has(selector) && !document.querySelector(selector));
        const sections = Object.fromEntries(sectionSelectors.map((selector) => {
          const rect = document.querySelector(selector)?.getBoundingClientRect();
          return [selector, rect ? { width: Math.round(rect.width), height: Math.round(rect.height) } : null];
        }));
        return {
          missing,
          overflow: document.documentElement.scrollWidth - document.documentElement.clientWidth,
          unloadedImages: [...document.querySelectorAll('.ec-home img')]
            .filter(image => !image.complete || image.naturalWidth === 0)
            .map(image => image.currentSrc || image.src),
          sections,
        };
      }, selectors, [...optionalSelectors]);
      if (metrics.missing.length) throw new Error(`${viewport.name}: missing ${metrics.missing.join(', ')}`);
      if (metrics.overflow > 2) throw new Error(`${viewport.name}: horizontal overflow ${metrics.overflow}px`);
      if (metrics.unloadedImages.length) throw new Error(`${viewport.name}: unloaded Home images ${metrics.unloadedImages.join(', ')}`);
      await page.screenshot({ path: path.join(outputDir, `home-parity-${viewport.name}.png`), fullPage: true });
      console.log(`${viewport.name}: ${JSON.stringify(metrics.sections)}`);
      await page.close();
    }
  } finally {
    await browser.close();
  }
  console.log('PASS Home responsive parity render checks');
}

main().catch((error) => {
  console.error(`FAIL: ${error.message}`);
  process.exit(1);
});
