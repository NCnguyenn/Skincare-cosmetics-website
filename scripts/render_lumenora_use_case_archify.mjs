import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';
import puppeteer from 'puppeteer-core';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const htmlPath = path.join(root, 'docs', 'lumenora-use-case-overview-archify.html');
const pngPath = path.join(root, 'docs', 'lumenora-use-case-overview-archify.png');
const reportPath = path.join(root, 'docs', 'lumenora-use-case-overview-validation.json');
const model = JSON.parse(fs.readFileSync(path.join(root, 'docs', 'lumenora-use-case-overview-archify.json'), 'utf8'));
const pageErrors = [];
const consoleErrors = [];

function resolveChromePath() {
  const candidates = [
    process.env.LUMENORA_CHROME_PATH,
    path.join(process.env.ProgramFiles ?? 'C:\\Program Files', 'Google', 'Chrome', 'Application', 'chrome.exe'),
    path.join(process.env['ProgramFiles(x86)'] ?? 'C:\\Program Files (x86)', 'Google', 'Chrome', 'Application', 'chrome.exe'),
    '/usr/bin/google-chrome',
    '/usr/bin/google-chrome-stable',
    '/usr/bin/chromium',
    '/usr/bin/chromium-browser',
    '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
    '/Applications/Chromium.app/Contents/MacOS/Chromium',
  ].filter(Boolean);
  const executablePath = candidates.find(candidate => fs.existsSync(candidate));
  if (!executablePath) {
    throw new Error(`Chrome executable not found. Set LUMENORA_CHROME_PATH or install Chrome/Chromium in a supported location: ${candidates.join(', ')}`);
  }
  return executablePath;
}

function pngDimensions(file) {
  const data = fs.readFileSync(file);
  return { width: data.readUInt32BE(16), height: data.readUInt32BE(20) };
}

const browserPath = resolveChromePath();
const userDataDir = await fs.promises.mkdtemp(path.join(os.tmpdir(), 'lumenora-use-case-chrome-'));
let browser;
try {
  browser = await puppeteer.launch({ headless: true, executablePath: browserPath, userDataDir, protocolTimeout: 120000, args: ['--no-first-run', '--no-default-browser-check', '--disable-dev-shm-usage', '--no-sandbox', '--disable-gpu'] });
  const page = await browser.newPage();
  page.setDefaultTimeout(120000);
  page.setDefaultNavigationTimeout(120000);
  await page.setViewport({ width: model.canvas.width, height: model.canvas.height + 70, deviceScaleFactor: 1 });
  page.on('pageerror', error => pageErrors.push(String(error?.stack || error)));
  page.on('console', message => { if (message.type() === 'error') consoleErrors.push(message.text()); });
  await page.goto(pathToFileURL(htmlPath).href, { waitUntil: 'domcontentloaded', timeout: 120000 });
  await page.evaluate(() => {
    document.documentElement.dataset.theme = 'light';
    const svg = document.getElementById('lumenora-use-case-diagram');
    svg.style.setProperty('--canvas', '#F7F5F0');
    svg.style.setProperty('--ink', '#15253F');
    svg.style.setProperty('--muted', '#607086');
  });
  await page.screenshot({ path: pngPath, clip: { x: 0, y: 62, width: model.canvas.width, height: model.canvas.height } });
  const dom = await page.evaluate(() => {
    const rootSvg = document.getElementById('lumenora-use-case-diagram');
    const rootBox = { x: 0, y: 0, width: Number(rootSvg.viewBox.baseVal.width), height: Number(rootSvg.viewBox.baseVal.height) };
    const rectOverlap = (a, b) => a.x < b.x + b.width && a.x + a.width > b.x && a.y < b.y + b.height && a.y + a.height > b.y;
    const toBox = node => { const box = node.getBBox(); return { x: box.x, y: box.y, width: box.width, height: box.height }; };
    const boundary = document.querySelector('[data-system-boundary]');
    const boundaryBox = toBox(boundary);
    const actors = [...document.querySelectorAll('[data-actor-id]')];
    const useCases = [...document.querySelectorAll('[data-use-case-id]')];
    const textNodes = [...document.querySelectorAll('text')];
    const actorIntersections = actors.filter(node => rectOverlap(toBox(node), boundaryBox)).length;
    const clippedUseCases = useCases.filter(node => {
      const box = toBox(node);
      return box.x < rootBox.x || box.y < rootBox.y || box.x + box.width > rootBox.width || box.y + box.height > rootBox.height;
    }).length;
    const textOutOfView = textNodes.filter(node => {
      const box = toBox(node);
      return box.x < rootBox.x - 2 || box.y < rootBox.y - 2 || box.x + box.width > rootBox.width + 2 || box.y + box.height > rootBox.height + 2;
    }).length;
    return {
      boundaryCount: document.querySelectorAll('[data-system-boundary]').length,
      actorCount: actors.length,
      useCaseCount: useCases.length,
      relationCount: document.querySelectorAll('[data-relationship-id]').length,
      actorIntersections,
      clippedUseCases,
      textOutOfView,
      pageTitle: document.title,
    };
  });
  const png = pngDimensions(pngPath);
  const runtime = {
    pageErrors,
    consoleErrors,
    ...dom,
    png,
    visualReview: process.env.LUMENORA_VISUAL_REVIEW === 'pass' ? 'pass' : 'pending',
  };
  const report = fs.existsSync(reportPath) ? JSON.parse(fs.readFileSync(reportPath, 'utf8')) : {};
  report.runtime = runtime;
  report.status = report.status === 'pass' && runtime.visualReview === 'pass' && pageErrors.length === 0 && consoleErrors.length === 0 && dom.actorIntersections === 0 && dom.clippedUseCases === 0 && dom.textOutOfView === 0 && dom.boundaryCount === 1 && dom.actorCount === 4 && dom.useCaseCount === 74 ? 'pass' : 'fail';
  fs.writeFileSync(reportPath, `${JSON.stringify(report, null, 2)}\n`, 'utf8');
  console.log(JSON.stringify(runtime, null, 2));
  if (report.status !== 'pass') process.exitCode = 1;
} finally {
  if (browser) await browser.close();
  await fs.promises.rm(userDataDir, { recursive: true, force: true });
}
