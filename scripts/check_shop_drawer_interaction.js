const puppeteer = require('puppeteer-core');

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const url = 'http://127.0.0.1:8088/shop.php';

async function run() {
  const browser = await puppeteer.launch({
    executablePath: chromePath,
    headless: true,
    args: ['--no-sandbox'],
  });

  try {
    const page = await browser.newPage();
    await page.setViewport({ width: 1440, height: 1000, deviceScaleFactor: 1 });
    await page.goto(url, { waitUntil: 'networkidle0', timeout: 30000 });

    await page.click('#filterDrawerTrigger');
    await page.click('[data-filter-close]');

    const target = await page.evaluate(() => {
      const quickAdd = document.querySelector('.ec-product-card__quick-add');
      const drawer = document.querySelector('#filterDrawer');
      quickAdd.scrollIntoView({ block: 'center', behavior: 'instant' });
      const rect = quickAdd.getBoundingClientRect();
      const hit = document.elementFromPoint(rect.left + rect.width / 2, rect.top + rect.height / 2);
      const drawerStyle = getComputedStyle(drawer);
      const quickAddStyle = getComputedStyle(quickAdd);

      return {
        ariaHidden: drawer.getAttribute('aria-hidden'),
        hitIsQuickAdd: hit === quickAdd || quickAdd.contains(hit),
        hit: hit ? { tag: hit.tagName, id: hit.id, className: hit.className } : null,
        drawer: {
          pointerEvents: drawerStyle.pointerEvents,
          visibility: drawerStyle.visibility,
          opacity: drawerStyle.opacity,
        },
        quickAdd: {
          rect: { left: rect.left, top: rect.top, width: rect.width, height: rect.height },
          display: quickAddStyle.display,
          pointerEvents: quickAddStyle.pointerEvents,
          visibility: quickAddStyle.visibility,
          opacity: quickAddStyle.opacity,
        },
      };
    });

    if (target.ariaHidden !== 'true' || !target.hitIsQuickAdd) {
      throw new Error(`Closed drawer blocks catalog interaction: ${JSON.stringify(target)}`);
    }

    console.log('PASS Shop filter drawer releases pointer interaction immediately');
  } finally {
    await browser.close();
  }
}

run().catch((error) => {
  console.error(`FAIL: ${error.message}`);
  process.exit(1);
});
