const assert = require('assert');
const fs = require('fs');
const path = require('path');
const { normalizeCartItems, normalizeWishlistItems } = require('../js/storage.js');

const products = {
  serum: { id: 'serum', name: 'Current Serum', price: 20, image: 'current.png' },
  cream: { id: 'cream', name: 'Current Cream', price: 30, image: 'cream.png' },
};

assert.deepStrictEqual(
  normalizeCartItems([
    { id: 'serum', name: 'Old Name', price: 999, image: 'old.png', quantity: 2 },
    { id: 'serum', quantity: 1 },
    { id: 'missing', quantity: 1 },
    'cream',
  ], products),
  [{ id: 'cream', quantity: 1 }, { id: 'serum', quantity: 3 }],
  'Cart normalization must keep only valid IDs and quantities.'
);

assert.deepStrictEqual(
  normalizeWishlistItems(['serum', { id: 'serum', name: 'Old Name' }, { id: 'missing' }], products),
  [{ id: 'serum' }],
  'Wishlist normalization must deduplicate IDs and remove stale products.'
);

const quizSource = fs.readFileSync(path.join(__dirname, '..', 'quiz.php'), 'utf8');
assert(!quizSource.includes('cart.push({ id: item.id, name:'), 'Quiz routine must not persist stale product snapshots.');
assert(quizSource.includes('normalizeCartItems'), 'Quiz routine must normalize ID-only Cart storage.');

console.log('PASS ID-only cart and wishlist storage normalization');
