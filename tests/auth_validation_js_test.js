'use strict';

const assert = require('assert');
const fs = require('fs');
const path = require('path');

const modulePath = path.join(__dirname, '..', 'js', 'auth-validation.js');
assert(fs.existsSync(modulePath), 'Shared auth validation module must exist.');
const { validateLogin, validateRegistration, attachAuthValidation } = require(modulePath);

assert.deepStrictEqual(
  validateLogin({ email: '', password: '' }),
  { email: 'Please enter your email address.', password: 'Please enter your password.' },
  'Login must reject missing credentials.'
);
assert.deepStrictEqual(
  validateLogin({ email: 'not-an-email', password: 'secret' }),
  { email: 'Please enter a valid email address.' },
  'Login must reject malformed email values.'
);
assert.deepStrictEqual(
  validateLogin({ email: 'user@example.com', password: 'secret' }),
  {},
  'Login must accept valid credentials.'
);

assert.deepStrictEqual(
  validateRegistration({ email: 'user@example.com', password: 'short', confirmation: 'short', acceptedTerms: true }),
  { password: 'Password must be at least 8 characters.' },
  'Registration must enforce the eight-character password minimum.'
);
assert.deepStrictEqual(
  validateRegistration({ email: 'user@example.com', password: 'long-enough', confirmation: 'different', acceptedTerms: true }),
  { confirmation: 'Passwords do not match.' },
  'Registration must compare the confirmation password.'
);
assert.deepStrictEqual(
  validateRegistration({ email: 'user@example.com', password: 'long-enough', confirmation: 'long-enough', acceptedTerms: false }),
  { terms: 'You must accept the Terms and Privacy Policy.' },
  'Registration must require terms acceptance.'
);
assert.deepStrictEqual(
  validateRegistration({ email: 'user@example.com', password: 'long-enough', confirmation: 'long-enough', acceptedTerms: true }),
  {},
  'Registration must accept valid values.'
);

for (const page of ['login.php', 'register.php']) {
  const source = fs.readFileSync(path.join(__dirname, '..', page), 'utf8');
  assert(source.includes('data-auth-form='), `${page} must opt into shared auth validation.`);
  assert(source.includes('js/auth-validation.js'), `${page} must load the shared auth validation module.`);
}

class FakeField {
  constructor(id, value = '') {
    this.id = id;
    this.name = id;
    this.value = value;
    this.checked = false;
    this.validity = { typeMismatch: false };
    this.classList = {
      values: new Set(),
      toggle: (name, enabled) => enabled ? this.classList.values.add(name) : this.classList.values.delete(name),
      contains: name => this.classList.values.has(name),
    };
    this.attributes = new Map();
    this.listeners = {};
    this.focused = false;
  }
  addEventListener(type, listener) { (this.listeners[type] ||= []).push(listener); }
  dispatch(type) { for (const listener of this.listeners[type] || []) listener({ type }); }
  setAttribute(name, value) { this.attributes.set(name, value); }
  removeAttribute(name) { this.attributes.delete(name); }
  insertAdjacentElement(_, element) { global.document.nodes[element.id] = element; }
  focus() { this.focused = true; }
}

class FakeForm {
  constructor(type, elements) {
    this.dataset = { authForm: type };
    this.elements = elements;
    this.listeners = {};
  }
  addEventListener(type, listener) { (this.listeners[type] ||= []).push(listener); }
  dispatch(type) {
    let prevented = false;
    const event = { type, preventDefault: () => { prevented = true; } };
    for (const listener of this.listeners[type] || []) listener(event);
    return prevented;
  }
}

global.document = {
  nodes: {},
  getElementById(id) { return this.nodes[id] || null; },
  createElement() { return { id: '', className: '', hidden: false, textContent: '' }; },
};

const loginEmail = new FakeField('email');
const loginPassword = new FakeField('password');
const loginForm = new FakeForm('login', { email: loginEmail, password: loginPassword });
attachAuthValidation(loginForm);
loginEmail.dispatch('invalid');
assert.strictEqual(global.document.nodes['email-validation-error'].textContent, 'Please enter your email address.');
assert.strictEqual(loginForm.dispatch('submit'), true, 'Invalid Login must be blocked before POST.');
assert(loginEmail.classList.contains('is-invalid'), 'Invalid Login email must receive invalid styling.');
assert.strictEqual(global.document.nodes['email-validation-error'].textContent, 'Please enter your email address.');
assert.strictEqual(loginEmail.focused, true, 'Invalid Login must focus the first invalid field.');

loginEmail.value = 'user@example.com';
loginPassword.value = 'secret';
assert.strictEqual(loginForm.dispatch('submit'), false, 'Valid Login must continue to POST.');
assert(!loginEmail.classList.contains('is-invalid'), 'Valid Login email must clear invalid styling.');

const registerEmail = new FakeField('email');
const registerPassword = new FakeField('password', 'long-enough');
const registerConfirmation = new FakeField('confirm_password', 'different');
const registerTerms = new FakeField('agree');
const registerForm = new FakeForm('register', {
  email: registerEmail,
  password: registerPassword,
  confirm_password: registerConfirmation,
  agree: registerTerms,
});
attachAuthValidation(registerForm);
registerEmail.value = 'user@example.com';
assert.strictEqual(registerForm.dispatch('submit'), true, 'Invalid Register must be blocked before POST.');
assert.strictEqual(global.document.nodes['confirm_password-validation-error'].textContent, 'Passwords do not match.');

registerConfirmation.value = 'long-enough';
registerTerms.checked = true;
assert.strictEqual(registerForm.dispatch('submit'), false, 'Valid Register must continue to POST.');

console.log('PASS: authentication JavaScript validation contract');
