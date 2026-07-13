/**
 * Quiet Issue visual QA screenshots — desktop + mobile for key pages.
 * Uses system Edge/Chrome via puppeteer-core (no browser download).
 */
import { createRequire } from 'module';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { execSync } from 'child_process';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const outDir = path.join(root, 'docs', 'qa-screenshots', 'quiet-issue');

const BASE = process.env.LUMENORA_BASE || 'http://localhost/Lumenora';
const chromeCandidates = [
  process.env.CHROME_PATH,
  'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
  'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
  'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
  'C:\\Program Files\\Microsoft\\Edge\\Application\\msedge.exe',
].filter(Boolean);

function findChrome() {
  for (const p of chromeCandidates) {
    if (p && fs.existsSync(p)) return p;
  }
  throw new Error('No Chrome/Edge executable found');
}

async function ensurePuppeteer() {
  try {
    return createRequire(import.meta.url)('puppeteer-core');
  } catch {
    console.log('Installing puppeteer-core locally…');
    execSync('npm install --no-save puppeteer-core@24', {
      cwd: root,
      stdio: 'inherit',
    });
    return createRequire(import.meta.url)('puppeteer-core');
  }
}

const pages = [
  { id: 'home', path: '/index.php' },
  { id: 'shop', path: '/shop.php' },
  { id: 'product', path: null }, // resolved after shop
  { id: 'cart', path: '/cart.php' },
  { id: 'checkout', path: '/checkout.php' },
];

const viewports = [
  { name: 'desktop', width: 1440, height: 900 },
  { name: 'mobile', width: 390, height: 844 },
];

async function resolveProductPath(page) {
  await page.goto(`${BASE}/shop.php`, { waitUntil: 'networkidle2', timeout: 60000 });
  const href = await page.evaluate(() => {
    const a = document.querySelector('a.product-media-link, a[href*="product.php?id="]');
    return a ? a.getAttribute('href') : null;
  });
  if (!href) throw new Error('Could not find a product link on shop');
  return href.startsWith('http') ? href.replace(BASE, '') : '/' + href.replace(/^\//, '');
}

function collectIssues(pageName, report) {
  // Heuristic checks via DOM/CSS — browser truth for QA notes
  return report;
}

async function auditPage(page, pageId) {
  const issues = [];
  const findings = await page.evaluate(() => {
    const body = document.body;
    const style = getComputedStyle(body);
    const header = document.querySelector('.site-header, header');
    const masthead = document.querySelector('.masthead-shell');
    const hStyle = header ? getComputedStyle(header) : null;
    const mStyle = masthead ? getComputedStyle(masthead) : null;

    const hasBlur = (el) => {
      if (!el) return false;
      const s = getComputedStyle(el);
      return (s.backdropFilter && s.backdropFilter !== 'none') ||
        (s.webkitBackdropFilter && s.webkitBackdropFilter !== 'none');
    };

    const cards = [...document.querySelectorAll('.qi-card, .qam-unified-card, .qam-suncare-card, .product-art-shell')];
    const cardRadii = cards.slice(0, 6).map((c) => getComputedStyle(c).borderRadius);
    const atc = document.querySelector('.qi-card-atc, .qam-card-add-btn, .product-cart-btn, #addToCartBtn, .btn-premium');
    const price = document.querySelector('.qi-card-price strong, .qam-card-price strong, .product-price, .product-detail-price, #summaryTotal');

    const warnings = [...document.querySelectorAll('b, font')].length; // weak
    const phpWarn = body.innerText.includes('Warning:') || body.innerText.includes('Fatal error') || body.innerText.includes('Notice:');

    const qv = document.querySelector('#quickViewModal, .qam-quick-view-btn, .qam-quick-view-trigger');
    const folio = document.querySelectorAll('.qam-folio').length;
    const pull = document.querySelectorAll('.qam-pull-quote').length;

    const sticky = document.querySelector('.qi-pdp-sticky-bar');
    const stickyDisplay = sticky ? getComputedStyle(sticky).display : null;

    // Sample computed bg of header
    return {
      bodyBg: style.backgroundColor,
      headerBg: hStyle ? hStyle.backgroundColor : null,
      headerBlur: hasBlur(header),
      mastheadBlur: hasBlur(masthead),
      mastheadRadius: mStyle ? mStyle.borderRadius : null,
      mastheadBg: mStyle ? mStyle.backgroundColor : null,
      cardCount: cards.length,
      cardRadii,
      atcText: atc ? atc.textContent.trim().slice(0, 40) : null,
      atcRadius: atc ? getComputedStyle(atc).borderRadius : null,
      priceText: price ? price.textContent.trim().slice(0, 40) : null,
      priceColor: price ? getComputedStyle(price).color : null,
      phpWarn,
      qvPresent: !!qv,
      folioCount: folio,
      pullCount: pull,
      stickyDisplay,
      title: document.title,
      h1: document.querySelector('h1')?.textContent?.trim()?.slice(0, 80) || null,
      overflowX: document.documentElement.scrollWidth > window.innerWidth + 2,
      consoleReady: true,
    };
  });

  if (findings.headerBlur || findings.mastheadBlur) {
    issues.push('Header/masthead still has backdrop blur');
  }
  if (findings.mastheadRadius && !['0px', '0'].includes(findings.mastheadRadius) && parseFloat(findings.mastheadRadius) > 4) {
    issues.push(`Masthead radius oversized: ${findings.mastheadRadius}`);
  }
  if (findings.phpWarn) issues.push('PHP warning/notice visible on page');
  if (findings.overflowX) issues.push('Horizontal overflow detected');
  if (findings.atcRadius && parseFloat(findings.atcRadius) > 2) {
    issues.push(`ATC radius not square: ${findings.atcRadius}`);
  }

  return { findings, issues };
}

async function main() {
  fs.mkdirSync(outDir, { recursive: true });
  const puppeteer = await ensurePuppeteer();
  const executablePath = findChrome();
  console.log('Browser:', executablePath);
  console.log('Base URL:', BASE);

  const browser = await puppeteer.launch({
    executablePath,
    headless: true,
    args: ['--no-sandbox', '--disable-gpu', '--window-size=1440,900'],
    defaultViewport: null,
  });

  const report = { base: BASE, captured: [], issues: [], consoleErrors: [] };
  const page = await browser.newPage();

  page.on('pageerror', (err) => {
    report.consoleErrors.push(String(err.message || err));
  });
  page.on('console', (msg) => {
    if (msg.type() === 'error') report.consoleErrors.push(msg.text());
  });

  // Seed cart with one item for cart/checkout screenshots
  await page.goto(`${BASE}/index.php`, { waitUntil: 'networkidle2', timeout: 60000 });
  await page.evaluate(() => {
    const sample = {
      id: 'Bamboo-Ultra-Hydrating-Toner',
      name: 'Bamboo Ultra Hydrating Toner',
      price: 18,
      image: 'images/Skincare/Bamboo-Ultra-Hydrating-Toner/Bamboo-Ultra-Hydrating-Toner-1.png',
      quantity: 1,
    };
    localStorage.setItem('glowcare_cart', JSON.stringify([sample]));
  });

  let productPath = '/product.php';
  try {
    productPath = await resolveProductPath(page);
  } catch (e) {
    console.warn(e.message);
    productPath = '/product.php?id=Bamboo-Ultra-Hydrating-Toner';
  }

  const targets = [
    { id: 'home', path: '/index.php' },
    { id: 'shop', path: '/shop.php' },
    { id: 'product', path: productPath.startsWith('/') ? productPath : `/${productPath}` },
    { id: 'cart', path: '/cart.php' },
    { id: 'checkout', path: '/checkout.php' },
  ];

  for (const vp of viewports) {
    await page.setViewport({ width: vp.width, height: vp.height, deviceScaleFactor: 1 });
    for (const t of targets) {
      const url = `${BASE}${t.path}`;
      console.log(`Capturing ${t.id} @ ${vp.name} → ${url}`);
      try {
        await page.goto(url, { waitUntil: 'networkidle2', timeout: 60000 });
        // allow sticky header paint
        await new Promise((r) => setTimeout(r, 400));
        const file = path.join(outDir, `${t.id}-${vp.name}.png`);
        await page.screenshot({ path: file, fullPage: true });
        const audit = await auditPage(page, t.id);
        report.captured.push({
          page: t.id,
          viewport: vp.name,
          file: path.relative(root, file),
          url,
          findings: audit.findings,
          issues: audit.issues,
        });
        for (const issue of audit.issues) {
          report.issues.push(`${t.id}/${vp.name}: ${issue}`);
        }
      } catch (err) {
        report.issues.push(`${t.id}/${vp.name}: capture failed — ${err.message}`);
        console.error(err);
      }
    }
  }

  // Mobile menu open shot on home
  await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 1 });
  await page.goto(`${BASE}/index.php`, { waitUntil: 'networkidle2', timeout: 60000 });
  const menuBtn = await page.$('#mobileMenuBtn');
  if (menuBtn) {
    await menuBtn.click();
    await new Promise((r) => setTimeout(r, 350));
    const file = path.join(outDir, 'home-mobile-nav-open.png');
    await page.screenshot({ path: file, fullPage: false });
    report.captured.push({ page: 'home-nav', viewport: 'mobile', file: path.relative(root, file) });
  }

  await browser.close();

  const reportPath = path.join(outDir, 'qa-report.json');
  fs.writeFileSync(reportPath, JSON.stringify(report, null, 2));
  console.log('\n=== QA REPORT ===');
  console.log('Screenshots:', report.captured.length);
  console.log('Issues:', report.issues.length ? report.issues.join('\n') : 'none from automated heuristics');
  console.log('Console errors:', report.consoleErrors.slice(0, 20));
  console.log('Wrote', reportPath);
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
