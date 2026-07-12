'use strict';

const assert = require('assert');
const fs = require('fs');
const vm = require('vm');

class Element {
  constructor(value = '') {
    this.value = value;
    this.disabled = false;
    this.hidden = true;
    this.textContent = '';
    this.listeners = {};
  }
  addEventListener(type, listener) { (this.listeners[type] ||= []).push(listener); }
  dispatch(type, extra = {}) {
    for (const listener of this.listeners[type] || []) listener({ type, preventDefault() {}, ...extra });
  }
  replaceChildren() {}
  appendChild() {}
  append() {}
}

const flush = () => new Promise(resolve => setImmediate(resolve));

async function run() {
  const elements = {
    checkoutForm: new Element(), checkoutSummaryList: new Element(), promotionCode: new Element('GLOW10'),
    applyPromotion: new Element(), cartPayload: new Element(), placeOrderButton: new Element(),
    checkoutError: new Element(), summarySubtotal: new Element(), summaryDiscount: new Element(),
    summaryShipping: new Element(), summaryTax: new Element(), summaryTotal: new Element(),
  };
  const shipping = new Element('standard');
  const address = new Element('1');
  elements.checkoutForm.querySelector = selector => selector.includes('shipping_code') ? shipping : address;
  elements.checkoutForm.querySelectorAll = selector => selector.includes('shipping_code') ? [shipping] : [address];

  const domListeners = {};
  const pending = [];
  const document = {
    addEventListener(type, listener) { domListeners[type] = listener; },
    getElementById(id) { return elements[id] || null; },
    querySelectorAll() { return []; },
    querySelector() { return null; },
    createElement() { return new Element(); },
  };
  const quote = {
    ok: true, items: [], shipping_methods: [],
    totals: { subtotal: '10.00', discount: '1.00', shipping: '2.00', tax: '0.72', total: '11.72' },
  };
  const context = {
    document,
    window: { LUMENORA_CHECKOUT: { csrfToken: 'csrf' }, location: { href: 'http://localhost/checkout.php' } },
    localStorage: { getItem: () => '[{"id":"serum","quantity":1}]', setItem() {}, removeItem() {} },
    fetch: () => new Promise(resolve => pending.push(() => resolve({ ok: true, json: async () => quote }))),
    Intl, URL, CSS: { escape: String }, Option: class {}, console,
  };

  vm.runInNewContext(fs.readFileSync('js/checkout.js', 'utf8'), context, { filename: 'js/checkout.js' });
  domListeners.DOMContentLoaded();
  pending.shift()();
  await flush(); await flush();
  assert.strictEqual(elements.placeOrderButton.disabled, false, 'successful quote enables Place Order');
  assert.notStrictEqual(elements.cartPayload.value, '', 'successful quote stores the quoted cart payload');

  elements.promotionCode.value = 'WELCOME5';
  elements.promotionCode.dispatch('input');
  assert.strictEqual(elements.placeOrderButton.disabled, true, 'editing promotion immediately disables Place Order');
  assert.strictEqual(elements.cartPayload.value, '', 'editing promotion clears the quoted cart payload');

  elements.applyPromotion.dispatch('click');
  assert.strictEqual(pending.length, 1, 'Apply starts a fresh quote request');
  elements.promotionCode.value = '';
  elements.promotionCode.dispatch('input');
  pending.shift()();
  await flush(); await flush();
  assert.strictEqual(elements.placeOrderButton.disabled, true, 'stale quote cannot re-enable Place Order after promotion changes');
  assert.strictEqual(elements.cartPayload.value, '', 'stale quote cannot restore the cart payload');

  console.log('PASS: checkout promotion changes invalidate quote state');
}

run().catch(error => { console.error(`FAIL: ${error.message}`); process.exitCode = 1; });
