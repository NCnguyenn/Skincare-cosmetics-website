import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { createHash } from 'node:crypto';
import fs from 'node:fs';
import path from 'node:path';
import test from 'node:test';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const builder = path.join(root, 'scripts', 'build_lumenora_use_case_archify.mjs');
const outputs = [
  path.join(root, 'docs', 'lumenora-use-case-overview-archify.json'),
  path.join(root, 'docs', 'lumenora-use-case-overview-archify.svg'),
  path.join(root, 'docs', 'lumenora-use-case-overview-archify.html'),
];

function hash(file) {
  return createHash('sha256').update(fs.readFileSync(file)).digest('hex');
}

function buildAndHash() {
  execFileSync(process.execPath, [builder], { cwd: root, stdio: 'pipe' });
  return outputs.map(hash);
}

test('builder writes byte-for-byte reproducible JSON, SVG, and HTML', () => {
  const first = buildAndHash();
  const second = buildAndHash();
  assert.deepEqual(second, first);
});

test('package declares puppeteer-core as a development dependency only', () => {
  const packageJson = JSON.parse(fs.readFileSync(path.join(root, 'package.json'), 'utf8'));
  assert.ok(packageJson.devDependencies?.['puppeteer-core']);
  assert.equal(packageJson.dependencies?.puppeteer, undefined);
});

test('renderer has an explicit portable Chrome and visual-review contract', () => {
  const renderer = fs.readFileSync(path.join(root, 'scripts', 'render_lumenora_use_case_archify.mjs'), 'utf8');
  const validator = fs.readFileSync(path.join(root, 'scripts', 'validate_lumenora_use_case_archify.mjs'), 'utf8');
  assert.match(renderer, /from 'puppeteer-core'/);
  assert.match(renderer, /process\.env\.LUMENORA_CHROME_PATH/);
  assert.match(renderer, /os\.tmpdir\(\)/);
  assert.match(renderer, /fs\.promises\.mkdtemp\(/);
  assert.match(renderer, /LUMENORA_VISUAL_REVIEW\s*===\s*['"]pass['"]/);
  assert.match(renderer, /rm\(userDataDir/);
  assert.match(validator, /visualReview\s*!==\s*'pass'/);
});

test('overview documentation names the JS model as authoritative and validates 30 associations', () => {
  const spec = fs.readFileSync(path.join(root, 'docs', 'superpowers', 'specs', '2026-08-01-lumenora-use-case-overview-archify-design.md'), 'utf8');
  const plan = fs.readFileSync(path.join(root, 'docs', 'superpowers', 'plans', '2026-08-01-lumenora-use-case-overview-archify-plan.md'), 'utf8');
  assert.match(spec, /scripts\/lumenora-use-case-model\.mjs.*authoritative/i);
  assert.match(plan, /scripts\/lumenora-use-case-model\.mjs.*authoritative/i);
  assert.match(spec, /30 actor associations/i);
});
