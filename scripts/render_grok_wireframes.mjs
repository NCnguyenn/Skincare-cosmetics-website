/**
 * Render Lumenora low-fi wireframes to images/Grok_wireframe.
 * Requires Chrome/Edge + puppeteer-core (present under node_modules).
 */
import fs from 'fs';
import path from 'path';
import { fileURLToPath, pathToFileURL } from 'url';
import { createRequire } from 'module';
import { execFileSync } from 'child_process';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const outDir = path.join(root, 'images', 'Grok_wireframe');
const htmlDir = path.join(outDir, '_html');
const require = createRequire(import.meta.url);

fs.mkdirSync(htmlDir, { recursive: true });

// Generate HTML via PHP first (authoritative page definitions)
const php = [
  'C:\\laragon\\bin\\php\\php-8.3.16-Win32-vs16-x64\\php.exe',
  'C:\\laragon\\bin\\php\\php-8.2.12-Win32-vs16-x64\\php.exe',
  'C:\\laragon\\bin\\php\\php-8.1.10-Win32-vs16-x64\\php.exe',
  'php',
].find((p) => {
  try {
    if (p === 'php') {
      execFileSync('php', ['-v'], { stdio: 'ignore' });
      return true;
    }
    return fs.existsSync(p);
  } catch {
    return false;
  }
});

if (!php) {
  console.error('PHP not found');
  process.exit(1);
}

// Only write HTML (modify PHP to skip chrome if env set) — run PHP and ignore screenshot failures
process.env.WIREFRAME_HTML_ONLY = '1';
try {
  execFileSync(php, [path.join(root, 'scripts', 'render_grok_wireframes.php')], {
    cwd: root,
    env: { ...process.env, WIREFRAME_HTML_ONLY: '1' },
    stdio: 'inherit',
  });
} catch (e) {
  // PHP may exit 2 if chrome missing — HTML should still exist
  console.warn('PHP finished with non-zero (ok if HTML written)');
}

const puppeteer = require('puppeteer-core');

const chromeCandidates = [
  process.env.CHROME_PATH,
  'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
  'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
  'C:\\Program Files\\Microsoft\\Edge\\Application\\msedge.exe',
  'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
  path.join(process.env.LOCALAPPDATA || '', 'Google\\Chrome\\Application\\chrome.exe'),
  path.join(process.env.LOCALAPPDATA || '', 'Microsoft\\Edge\\Application\\msedge.exe'),
].filter(Boolean);

const executablePath = chromeCandidates.find((c) => fs.existsSync(c));
if (!executablePath) {
  console.error('Chrome/Edge not found');
  process.exit(2);
}

const fileMap = {
  index: ['index_wireframe.png', 'home_wireframe.png'],
  shop: ['shop_wireframe.png'],
  product: ['product_wireframe.png'],
  cart: ['cart_wireframe.png'],
  checkout: ['checkout_wireframe.png'],
  login: ['login_wireframe.png'],
  register: ['register_wireframe.png'],
  profile: ['profile_wireframe.png'],
  'profile-setup': ['profile-setup_wireframe.png'],
  quiz: ['quiz_wireframe.png'],
  blog: ['blog_wireframe.png'],
  article: ['article_wireframe.png'],
  about: ['about_wireframe.png'],
  contact: ['contact_wireframe.png'],
  wishlist: ['wishlist_wireframe.png'],
  'order-detail': ['order-detail_wireframe.png'],
  'order-success': ['order-success_wireframe.png'],
  '404': ['404_wireframe.png'],
};

const browser = await puppeteer.launch({
  executablePath,
  headless: 'new',
  args: ['--hide-scrollbars', '--disable-gpu', '--font-render-hinting=none'],
  defaultViewport: { width: 1440, height: 900, deviceScaleFactor: 1 },
});

const page = await browser.newPage();
const results = [];

for (const [key, outs] of Object.entries(fileMap)) {
  const htmlPath = path.join(htmlDir, `${key}.html`);
  if (!fs.existsSync(htmlPath)) {
    results.push({ key, ok: false, error: 'missing html' });
    continue;
  }
  const url = pathToFileURL(htmlPath).href;
  await page.goto(url, { waitUntil: 'networkidle0', timeout: 60000 });
  // Let layout settle
  await page.evaluate(() => new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r))));
  const primary = path.join(outDir, outs[0]);
  await page.screenshot({ path: primary, fullPage: true, type: 'png' });
  for (const alias of outs.slice(1)) {
    fs.copyFileSync(primary, path.join(outDir, alias));
  }
  const st = fs.statSync(primary);
  results.push({ key, ok: true, file: outs[0], bytes: st.size });
  console.log('OK', outs[0], st.size);
}

await browser.close();
console.log(JSON.stringify({ executablePath, ok: results.filter((r) => r.ok).length, fail: results.filter((r) => !r.ok).length, results }, null, 2));
