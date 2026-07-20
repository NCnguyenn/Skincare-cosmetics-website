const assert = require('assert');
const fs = require('fs');
const path = require('path');

const helperPath = path.join(__dirname, '..', 'js', 'product-tags.js');
assert(fs.existsSync(helperPath), 'Shared JavaScript product tag helper must exist.');

const { render } = require(helperPath);
assert.strictEqual(render(null), '', 'Null tag must emit no markup.');
assert.strictEqual(render({ code: 'BAD CODE', label: 'BAD' }), '', 'Malformed tag code must emit no markup.');
assert(
  render({ code: 'SALE', label: 'SALE' }).includes('product-tag product-tag--sale'),
  'SALE must use the shared class and safe modifier.'
);
assert(
  render({ code: 'NEW', label: '<img src=x onerror=alert(1)>' }).includes('&lt;img'),
  'Tag labels must be escaped.'
);
assert(
  !render({ code: 'NEW', label: '<img src=x onerror=alert(1)>' }).includes('<img'),
  'Tag labels must never inject HTML.'
);

for (const relativePath of ['wishlist.php', 'quiz.php', 'product.php']) {
  const source = fs.readFileSync(path.join(__dirname, '..', relativePath), 'utf8');
  assert(
    source.includes('LumenoraProductTags.render'),
    `${relativePath} must use the shared JavaScript product tag renderer.`
  );
}

const mainSource = fs.readFileSync(path.join(__dirname, '..', 'js', 'main.js'), 'utf8');
assert(!mainSource.includes('isBestSeller'), 'JavaScript must not read the legacy Best Seller flag.');
assert(!mainSource.includes('isNewArrival'), 'JavaScript must not read the legacy New Arrival flag.');

console.log('PASS shared JavaScript product tag rendering contract');
