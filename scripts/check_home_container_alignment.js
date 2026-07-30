const fs = require('fs');
const path = require('path');
const puppeteer = require('puppeteer-core');

const baseUrl = process.env.UI_BASE_URL || 'http://127.0.0.1:8088/';
const chromePath = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const outputDir = process.env.UI_OUTPUT_DIR;

const viewportFilter = process.env.UI_VIEWPORT_FILTER;
const viewports = [
  { name: 'desktop-wide', width: 1920, height: 1000, gutter: 240, contentWidth: 1440 },
  { name: 'desktop', width: 1440, height: 1000, gutter: 32, contentWidth: 1376 },
  { name: 'desktop-compact', width: 1280, height: 900, gutter: 32, contentWidth: 1216 },
  { name: 'tablet', width: 1024, height: 900, gutter: 20, contentWidth: 984 },
  { name: 'tablet-narrow', width: 768, height: 900, gutter: 20, contentWidth: 728 },
  { name: 'mobile', width: 390, height: 844, gutter: 16, contentWidth: 358 },
].filter((viewport) => !viewportFilter || viewport.name === viewportFilter);

const containedSelectors = [
  '.ec-home-collection-intro',
  '.ec-home-skin-goals',
  '.ec-home-trust__grid',
  '.ec-home-brand-rail',
  '.ec-home-sequence',
  '.ec-home-compositions',
  '.ec-home-quiz-panel',
  '.ec-home-ritual',
  '.ec-home-new-edit__grid',
  '.ec-home-journal',
  '.ec-home-newsletter__inner',
];

const contentEdgeGroups = [
  { name: 'skin goals content', selectors: ['.ec-home-skin-goals__grid'] },
  {
    name: 'compositions content',
    selectors: [
      '.ec-home-compositions__heading',
      '.ec-home-compositions__feature',
      '.ec-home-compositions__products',
    ],
  },
  { name: 'ritual content', selectors: ['.ec-home-ritual__grid'] },
  { name: 'new edit content', selectors: ['.ec-home-new-edit__grid'] },
  { name: 'journal content', selectors: ['.ec-home-journal__grid'] },
];

const fullBleedSelectors = [
  '.ec-home-brand-story',
  '.ec-home-new-edit',
  '.ec-home-newsletter',
];

function assertWithin(actual, expected, selector, property, viewport) {
  if (Math.abs(actual - expected) > 2) {
    throw new Error(`${viewport.name}: ${selector} ${property} expected ${expected}px (+/-2), received ${actual}px`);
  }
}

function assertAtLeast(actual, minimum, selector, property, viewport) {
  if (actual < minimum) {
    throw new Error(`${viewport.name}: ${selector} ${property} expected at least ${minimum}px, received ${actual}px`);
  }
}

async function collectMetrics(page) {
  return page.evaluate((contained, fullBleed, contentGroups) => {
    const rect = (selector) => {
      const element = document.querySelector(selector);
      if (!element) return null;
      const { left, right, top, bottom, width, height } = element.getBoundingClientRect();
      return { left, right, top, bottom, width, height };
    };

    const newEditCards = [...document.querySelectorAll('.ec-home-new-edit__grid > *')];
    const brandStoryText = document.querySelector('.ec-home-brand-story__copy > .ec-home-kicker')?.getBoundingClientRect();
    const journalTitle = document.querySelector('.ec-home-journal__feature h3')?.getBoundingClientRect();
    const journalList = document.querySelector('.ec-home-journal__list')?.getBoundingClientRect();
    const home = document.querySelector('.ec-home');
    const homeChildren = home ? [...home.children] : [];
    const brandList = document.querySelector('.ec-home-brand-rail__list');
    const brandTrack = document.querySelector('.ec-home-brand-rail__track');
    const brandPrimary = document.querySelector('.ec-home-brand-rail__group:not([aria-hidden="true"])');
    const brandClone = document.querySelector('.ec-home-brand-rail__group[aria-hidden="true"]');
    return {
      scrollWidth: document.documentElement.scrollWidth,
      clientWidth: document.documentElement.clientWidth,
      contained: Object.fromEntries(contained.map((selector) => [selector, rect(selector)])),
      contentEdges: Object.fromEntries(contentGroups.map(({ name, selectors }) => {
        const boxes = selectors.map((selector) => document.querySelector(selector)?.getBoundingClientRect()).filter(Boolean);
        return [name, boxes.length ? {
          left: Math.min(...boxes.map((box) => box.left)),
          right: Math.max(...boxes.map((box) => box.right)),
          width: Math.max(...boxes.map((box) => box.right)) - Math.min(...boxes.map((box) => box.left)),
        } : null];
      })),
      fullBleed: Object.fromEntries(fullBleed.map((selector) => [selector, rect(selector)])),
      newEditCards: newEditCards.length
        ? { first: newEditCards[0].getBoundingClientRect().toJSON(), last: newEditCards.at(-1).getBoundingClientRect().toJSON() }
        : null,
      brandStoryText: brandStoryText ? brandStoryText.toJSON() : null,
      editorialBlocks: {
        journal: rect('.ec-home-journal'),
        journalFeatureImage: rect('.ec-home-journal__feature img'),
        journalSupportingImage: rect('.ec-home-journal__list img'),
        newsletter: rect('.ec-home-newsletter'),
        newsletterImage: rect('.ec-home-newsletter__media img'),
      },
      homeOrder: Object.fromEntries([
        '.ec-home-hero',
        '.ec-home-brand-rail',
        '.ec-home-collection-intro',
        '.ec-home-skin-goals',
      ].map((selector) => [selector, homeChildren.indexOf(document.querySelector(selector))])),
      brandConveyor: {
        overflowX: brandList ? getComputedStyle(brandList).overflowX : null,
        animationName: brandTrack ? getComputedStyle(brandTrack).animationName : null,
        primaryCount: brandPrimary ? brandPrimary.querySelectorAll('a').length : 0,
        cloneCount: brandClone ? brandClone.children.length : 0,
        cloneAriaHidden: brandClone?.getAttribute('aria-hidden') ?? null,
      },
      compositionsFlow: {
        section: rect('.ec-home-compositions'),
        heading: rect('.ec-home-compositions__heading'),
        feature: rect('.ec-home-compositions__feature'),
        products: rect('.ec-home-compositions__products'),
      },
      journalFlow: journalTitle && journalList
        ? { titleBottom: journalTitle.bottom, listTop: journalList.top }
        : null,
      brokenImages: [...document.querySelectorAll('.ec-home img')]
        .filter((image) => !image.complete || image.naturalWidth === 0)
        .map((image) => image.currentSrc || image.src),
    };
  }, containedSelectors, fullBleedSelectors, contentEdgeGroups);
}

async function main() {
  if (outputDir) fs.mkdirSync(outputDir, { recursive: true });
  const userDataDir = path.join(
    process.env.TEMP || process.env.TMP || __dirname,
    `lumenora-home-layout-${process.pid}-${Date.now()}`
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
      const response = await page.goto(new URL('index.php', baseUrl).href, { waitUntil: 'networkidle0', timeout: 30000 });
      if (!response || response.status() >= 400) throw new Error(`${viewport.name}: Home returned ${response?.status()}`);

      await page.evaluate(async () => {
        document.querySelectorAll('.ec-home img[loading="lazy"]').forEach((image) => { image.loading = 'eager'; });
        for (let y = 0; y < document.documentElement.scrollHeight; y += Math.max(400, innerHeight)) {
          scrollTo(0, y);
          await new Promise((resolve) => setTimeout(resolve, 35));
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
      });

      const metrics = await collectMetrics(page);
      if (metrics.scrollWidth !== metrics.clientWidth) {
        throw new Error(`${viewport.name}: horizontal overflow ${metrics.scrollWidth - metrics.clientWidth}px`);
      }
      if (metrics.brokenImages.length) throw new Error(`${viewport.name}: broken images ${metrics.brokenImages.join(', ')}`);

      for (const selector of containedSelectors) {
        const box = metrics.contained[selector];
        if (!box) throw new Error(`${viewport.name}: missing ${selector}`);
        assertWithin(Math.round(box.left), viewport.gutter, selector, 'left', viewport);
        assertWithin(Math.round(box.right), viewport.width - viewport.gutter, selector, 'right', viewport);
        assertWithin(Math.round(box.width), viewport.contentWidth, selector, 'width', viewport);
      }

      for (const { name } of contentEdgeGroups) {
        const box = metrics.contentEdges[name];
        if (!box) throw new Error(`${viewport.name}: missing ${name}`);
        assertWithin(Math.round(box.left), viewport.gutter, name, 'left', viewport);
        assertWithin(Math.round(box.right), viewport.width - viewport.gutter, name, 'right', viewport);
      }

      if (metrics.newEditCards && viewport.width >= 1200) {
        assertWithin(Math.round(metrics.newEditCards.first.left), viewport.gutter, '.ec-home-new-edit first card', 'left', viewport);
        assertWithin(Math.round(metrics.newEditCards.last.right), viewport.width - viewport.gutter, '.ec-home-new-edit last card', 'right', viewport);
      }

      if (!metrics.brandStoryText) throw new Error(`${viewport.name}: missing Brand Story text`);
      assertWithin(Math.round(metrics.brandStoryText.left), viewport.gutter, '.ec-home-brand-story text', 'left', viewport);

      const order = metrics.homeOrder;
      if (order['.ec-home-brand-rail'] !== order['.ec-home-hero'] + 1
        || order['.ec-home-collection-intro'] !== order['.ec-home-brand-rail'] + 1
        || order['.ec-home-skin-goals'] !== order['.ec-home-collection-intro'] + 1) {
        throw new Error(`${viewport.name}: expected Hero -> Brand -> Categories order, received ${JSON.stringify(order)}`);
      }

      const conveyor = metrics.brandConveyor;
      if (conveyor.overflowX !== 'hidden'
        || conveyor.animationName === 'none'
        || conveyor.primaryCount < 1
        || conveyor.cloneCount !== conveyor.primaryCount
        || conveyor.cloneAriaHidden !== 'true') {
        throw new Error(`${viewport.name}: invalid Brand conveyor ${JSON.stringify(conveyor)}`);
      }

      const composition = metrics.compositionsFlow;
      if (!composition.section || !composition.heading || !composition.feature || !composition.products) {
        throw new Error(`${viewport.name}: missing Compositions geometry`);
      }
      if (composition.feature.top + 2 < composition.heading.bottom) {
        throw new Error(`${viewport.name}: Compositions feature overlaps heading`);
      }
      if (viewport.width >= 1200) {
        assertWithin(Math.round(composition.products.top), Math.round(composition.feature.top), '.ec-home-compositions products', 'top', viewport);
      } else if (composition.products.top + 2 < composition.feature.bottom) {
        throw new Error(`${viewport.name}: Compositions products overlap feature`);
      }
      if (composition.section.bottom + 2 < Math.max(composition.feature.bottom, composition.products.bottom)) {
        throw new Error(`${viewport.name}: Compositions content escapes section bounds`);
      }

      if (viewport.name === 'desktop') {
        const blocks = metrics.editorialBlocks;
        if (!blocks.newsletterImage) throw new Error(`${viewport.name}: missing Newsletter editorial image`);
        assertAtLeast(Math.round(blocks.journal.height), 500, '.ec-home-journal', 'height', viewport);
        assertAtLeast(Math.round(blocks.journalFeatureImage.height), 330, '.ec-home-journal__feature img', 'height', viewport);
        assertAtLeast(Math.round(blocks.journalSupportingImage.width), 160, '.ec-home-journal__list img', 'width', viewport);
        assertAtLeast(Math.round(blocks.newsletter.height), 220, '.ec-home-newsletter', 'height', viewport);
      }

      if (viewport.name === 'mobile') {
        if (!metrics.editorialBlocks.newsletterImage) throw new Error(`${viewport.name}: missing Newsletter editorial image`);
        assertWithin(Math.round(metrics.editorialBlocks.newsletterImage.height), 150, '.ec-home-newsletter__media img', 'height', viewport);
      }

      if (viewport.width < 768 && (!metrics.journalFlow || metrics.journalFlow.listTop + 2 < metrics.journalFlow.titleBottom)) {
        throw new Error(`${viewport.name}: Journal feature title overlaps the article list`);
      }

      for (const selector of fullBleedSelectors) {
        const box = metrics.fullBleed[selector];
        if (!box) throw new Error(`${viewport.name}: missing ${selector}`);
        assertWithin(Math.round(box.left), 0, selector, 'left', viewport);
        assertWithin(Math.round(box.right), viewport.width, selector, 'right', viewport);
      }

      if (outputDir && (viewport.name === 'desktop' || viewport.name === 'mobile')) {
        await page.screenshot({ path: path.join(outputDir, `home-container-${viewport.name}.png`), fullPage: true });
      }
      console.log(`${viewport.name}: ${JSON.stringify(metrics.contained)}`);
      await page.close();
    }
  } finally {
    await browser.close();
  }
  console.log('PASS Home container alignment');
}

main().catch((error) => {
  console.error(`FAIL: ${error.message}`);
  process.exit(1);
});
