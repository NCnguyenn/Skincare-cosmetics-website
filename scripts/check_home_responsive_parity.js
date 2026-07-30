const puppeteer = require('puppeteer-core');
const fs = require('fs');
const path = require('path');

const baseUrl = process.env.UI_BASE_URL || 'http://127.0.0.1:8088/';
const chromePath = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const outputDir = process.env.UI_OUTPUT_DIR || path.join(__dirname, '..', '.tmp');
const viewports = [
  { name: 'desktop', width: 1440, height: 1000 },
  { name: 'tablet', width: 1024, height: 900 },
  { name: 'mobile', width: 390, height: 844 },
];
const selectors = [
  '.ec-home-hero',
  '.ec-home-collection-intro',
  '.ec-home-skin-goals',
  '.ec-home-trust',
  '.ec-home-brand-rail',
  '.ec-home-sequence',
  '.ec-home-compositions',
  '.ec-home-brand-story',
  '.ec-home-quiz-panel',
  '.ec-home-ritual',
  '.ec-home-new-edit',
  '.ec-home-journal',
  '.ec-home-newsletter',
];
const optionalSelectors = new Set();

async function scrollPage(page) {
  await page.evaluate(async () => {
    document.querySelectorAll('.ec-home img[loading="lazy"]').forEach((image) => {
      image.loading = 'eager';
    });
    const step = Math.max(400, Math.floor(innerHeight * 0.75));
    for (let y = 0; y < document.documentElement.scrollHeight; y += step) {
      scrollTo(0, y);
      await new Promise(resolve => setTimeout(resolve, 30));
    }
    for (const viewport of document.querySelectorAll('[data-home-conveyor-viewport]')) {
      viewport.scrollLeft = viewport.scrollWidth;
      await new Promise(resolve => setTimeout(resolve, 120));
      viewport.scrollLeft = 0;
    }
    scrollTo(0, 0);
  });
  await page.waitForFunction(
    () => [...document.querySelectorAll('.ec-home img')].every((image) => image.complete),
    { timeout: 10000 },
  );
  await page.evaluate(async () => {
    await Promise.all([...document.querySelectorAll('.ec-home img')]
      .map((image) => typeof image.decode === 'function' ? image.decode().catch(() => {}) : Promise.resolve()));

    const brokenImages = [...document.querySelectorAll('.ec-home img')]
      .filter((image) => image.complete && image.naturalWidth === 0);
    await Promise.all(brokenImages.map((image) => new Promise((resolve) => {
      const source = image.currentSrc || image.src;
      const retryUrl = new URL(source, location.href);
      retryUrl.searchParams.set('ui-image-retry', Date.now().toString());
      image.onload = resolve;
      image.onerror = resolve;
      image.srcset = '';
      image.src = retryUrl.href;
    })));
  });
}

async function main() {
  fs.mkdirSync(outputDir, { recursive: true });
  const userDataDir = path.join(
    process.env.TEMP || process.env.TMP || __dirname,
    `lumenora-home-parity-${process.pid}-${Date.now()}`
  );
  const browser = await puppeteer.launch({
    executablePath: chromePath,
    headless: true,
    userDataDir,
    args: ['--no-sandbox']
  });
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
        const hero = document.querySelector('.ec-home-hero');
        const title = document.querySelector('.ec-home-hero h1');
        const titleLineRects = title
          ? [...title.childNodes]
              .filter((node) => node.nodeType === Node.TEXT_NODE && node.textContent.trim())
              .flatMap((node) => {
                const range = document.createRange();
                range.selectNodeContents(node);
                return [...range.getClientRects()];
              })
              .map((rect) => ({ top: Math.round(rect.top), width: Math.round(rect.width) }))
          : [];
        return {
          missing,
          overflow: document.documentElement.scrollWidth - document.documentElement.clientWidth,
          unloadedImages: [...document.querySelectorAll('.ec-home img')]
            .filter(image => !image.complete || image.naturalWidth === 0)
            .map(image => image.currentSrc || image.src),
          sections,
          hero: hero ? {
            display: getComputedStyle(hero).display,
            height: Math.round(hero.getBoundingClientRect().height),
          } : null,
          titleLineRects,
        };
      }, selectors, [...optionalSelectors]);
      if (metrics.missing.length) throw new Error(`${viewport.name}: missing ${metrics.missing.join(', ')}`);
      if (metrics.overflow > 2) throw new Error(`${viewport.name}: horizontal overflow ${metrics.overflow}px`);
      if (metrics.unloadedImages.length) throw new Error(`${viewport.name}: unloaded Home images ${metrics.unloadedImages.join(', ')}`);
      if (viewport.name === 'desktop' && metrics.hero?.display !== 'grid') {
        throw new Error(`desktop: Home hero must use the final grid layout, received ${metrics.hero?.display}`);
      }
      if (viewport.name === 'desktop' && metrics.titleLineRects.length !== 2) {
        throw new Error(`desktop: Home hero title must render as two lines, received ${metrics.titleLineRects.length}`);
      }
      if (viewport.name === 'mobile' && (metrics.hero?.height ?? 0) < 440) {
        throw new Error(`mobile: Home hero must be at least 440px tall, received ${metrics.hero?.height}px`);
      }
      await page.screenshot({ path: path.join(outputDir, `home-parity-${viewport.name}.png`), fullPage: true });
      console.log(`${viewport.name}: ${JSON.stringify({ sections: metrics.sections, hero: metrics.hero, titleLineRects: metrics.titleLineRects })}`);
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
