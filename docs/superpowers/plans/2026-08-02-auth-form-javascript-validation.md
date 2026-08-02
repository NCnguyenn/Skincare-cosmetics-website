# Authentication Form JavaScript Validation Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task with verification checkpoints. Steps use checkbox syntax for tracking.

**Goal:** Add shared JavaScript validation to the Lumenora Login and Register forms while preserving the existing HTML5, PHP, CSRF, session, redirect, and database behavior.

**Architecture:** Create a small CommonJS/browser-compatible `js/auth-validation.js` module. Its pure functions return field-error maps for tests; its browser adapter attaches only to forms marked with `data-auth-form`, renders Bootstrap-compatible inline errors, and blocks invalid submits. Mark the two PHP forms and load the same script after the existing shared scripts.

**Tech Stack:** Vanilla JavaScript, CommonJS-compatible exports for Node.js tests, HTML5 constraint attributes, PHP templates, PowerShell, PHP CLI, Node.js.

## Global Constraints

- All user-facing validation messages must be in English.
- Do not change PHP authentication, registration, CSRF, session, redirects, password hashing, database schema, or server-side validation.
- Do not change unrelated dirty-worktree files.
- The original source at `D:\laragon\www\Lumenora` is implemented and verified first.
- Only verified feature files, tests, and the report update are synchronized to `D:\BTEC\WDD\Project` afterward.
- JavaScript is progressive enhancement; HTML5 and PHP remain the fallback and security boundary.
- Follow the TDD order: failing test, observe expected failure, minimal implementation, green tests, refactor only while green.

## File Map

- Create: `js/auth-validation.js` — pure Login/Register rules and browser form adapter.
- Modify: `login.php` — add `data-auth-form="login"` and load the shared script.
- Modify: `register.php` — add `data-auth-form="register"` and load the shared script.
- Create: `tests/auth_validation_js_test.js` — unit and page-integration contract tests.
- Modify: `tests/auth_page_contract_test.php` — assert both auth pages load and mark the shared script.
- Create: `docs/superpowers/specs/2026-08-02-auth-form-javascript-validation-design.md` — approved design, already committed.
- Create: `docs/superpowers/plans/2026-08-02-auth-form-javascript-validation.md` — this implementation plan.
- Modify in submission copy only: `PROJECT_REPORT.md` — replace the P6 validation gap with the verified implementation and evidence.

### Task 1: Write the failing JavaScript contract test

**Files:**
- Create: `tests/auth_validation_js_test.js`

**Interfaces:**
- Consumes: the planned exports from `js/auth-validation.js` and the source text of `login.php` and `register.php`.
- Produces: a reproducible RED test proving the module is missing and defining the required behavior.

- [ ] **Step 1: Create the test with explicit validation cases**

```javascript
'use strict';

const assert = require('assert');
const fs = require('fs');
const path = require('path');

const modulePath = path.join(__dirname, '..', 'js', 'auth-validation.js');
assert(fs.existsSync(modulePath), 'Shared auth validation module must exist.');
const { validateLogin, validateRegistration } = require(modulePath);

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

console.log('PASS: authentication JavaScript validation contract');
```

- [ ] **Step 2: Run the new test and verify the expected RED failure**

Run: `node tests/auth_validation_js_test.js`

Expected: FAIL because `js/auth-validation.js` does not yet exist. If the test fails for a syntax or assertion typo instead, correct the test and rerun until the failure is specifically the missing feature.

### Task 2: Implement the pure validation module

**Files:**
- Create: `js/auth-validation.js`

**Interfaces:**
- Consumes: form values supplied by the browser adapter or Node.js tests.
- Produces: `validateEmail(value, validity)`, `validateLogin(values)`, `validateRegistration(values)`, and `attachAuthValidation(form)` exports.

- [ ] **Step 1: Implement the minimal pure rules and module export**

```javascript
'use strict';

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

function validateEmail(value, validity = {}) {
  const email = String(value ?? '').trim();
  if (!email) return 'Please enter your email address.';
  if (validity.typeMismatch === true || !EMAIL_PATTERN.test(email)) return 'Please enter a valid email address.';
  return '';
}

function validateLogin(values = {}) {
  const errors = {};
  const emailError = validateEmail(values.email, values.emailValidity);
  if (emailError) errors.email = emailError;
  if (!String(values.password ?? '')) errors.password = 'Please enter your password.';
  return errors;
}

function validateRegistration(values = {}) {
  const errors = {};
  const emailError = validateEmail(values.email, values.emailValidity);
  if (emailError) errors.email = emailError;

  const password = String(values.password ?? '');
  const confirmation = String(values.confirmation ?? '');
  if (!password) errors.password = 'Please enter a password.';
  else if (password.length < 8) errors.password = 'Password must be at least 8 characters.';
  if (!confirmation) errors.confirmation = 'Please confirm your password.';
  else if (password !== confirmation) errors.confirmation = 'Passwords do not match.';
  if (values.acceptedTerms !== true) errors.terms = 'You must accept the Terms and Privacy Policy.';
  return errors;
}

function validateForm(form) {
  const type = form.dataset.authForm;
  const email = form.elements.email;
  const password = form.elements.password;
  const values = {
    email: email?.value,
    emailValidity: email?.validity,
    password: password?.value,
    confirmation: form.elements.confirm_password?.value,
    acceptedTerms: form.elements.agree?.checked === true,
  };
  return type === 'register' ? validateRegistration(values) : validateLogin(values);
}

function feedbackId(field) {
  return `${field.id || field.name}-validation-error`;
}

function renderFieldError(field, message) {
  if (!field) return;
  const id = feedbackId(field);
  let feedback = document.getElementById(id);
  if (!feedback) {
    feedback = document.createElement('div');
    feedback.id = id;
    feedback.className = 'invalid-feedback';
    field.insertAdjacentElement('afterend', feedback);
  }
  feedback.textContent = message;
  feedback.hidden = !message;
  field.classList.toggle('is-invalid', Boolean(message));
  field.setAttribute('aria-invalid', message ? 'true' : 'false');
  if (message) field.setAttribute('aria-describedby', id);
  else field.removeAttribute('aria-describedby');
}

function attachAuthValidation(form) {
  if (!form || !form.dataset?.authForm) return;
  const controls = {
    email: form.elements.email,
    password: form.elements.password,
    confirmation: form.elements.confirm_password,
    terms: form.elements.agree,
  };
  const refresh = () => {
    const errors = validateForm(form);
    for (const [name, field] of Object.entries(controls)) renderFieldError(field, errors[name] || '');
    return errors;
  };
  Object.entries(controls).forEach(([name, field]) => {
    if (!field) return;
    const event = name === 'terms' ? 'change' : 'blur';
    field.addEventListener(event, refresh);
    if (event === 'blur') field.addEventListener('input', () => {
      if (field.classList.contains('is-invalid')) refresh();
    });
  });
  form.addEventListener('submit', event => {
    const errors = refresh();
    const firstInvalid = Object.keys(controls).map(name => controls[name]).find(field => field && field.classList.contains('is-invalid'));
    if (Object.keys(errors).length > 0) {
      event.preventDefault();
      firstInvalid?.focus();
    }
  });
}

if (typeof module !== 'undefined' && module.exports) {
  module.exports = { validateEmail, validateLogin, validateRegistration, attachAuthValidation };
}

if (typeof document !== 'undefined') {
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[data-auth-form]').forEach(attachAuthValidation);
  });
}
```

The browser adapter must also register `field.addEventListener('invalid', refresh)` for every discovered control. Native HTML5 validation can prevent a `submit` event from reaching the form handler; the `invalid` listener keeps the accessible custom message visible while preserving native fallback behavior.

- [ ] **Step 2: Run the focused test and verify GREEN**

Run: `node tests/auth_validation_js_test.js`

Expected: PASS with `PASS: authentication JavaScript validation contract`.

### Task 3: Integrate the module into both PHP forms

**Files:**
- Modify: `login.php` at the existing `<form action="login.php" ...>` element and before `footer.php` is required.
- Modify: `register.php` at the existing `<form action="register.php" ...>` element and before `footer.php` is required.

**Interfaces:**
- Consumes: `attachAuthValidation` browser initialization from `js/auth-validation.js`.
- Produces: two server-rendered forms that opt into identical client-side validation while preserving their existing POST actions and inputs.

- [ ] **Step 1: Mark each form with its validation type**

Change only the opening form attributes:

```html
<form action="login.php" method="POST" data-auth-form="login" ...>
<form action="register.php" method="POST" data-auth-form="register" ...>
```

- [ ] **Step 2: Load the shared script on both pages**

Immediately before each page's existing `require_once __DIR__ . '/footer.php';`, add:

```php
<script src="js/auth-validation.js"></script>
```

Do not remove or reorder the shared footer scripts.

- [ ] **Step 3: Run the focused JavaScript and PHP contract tests**

Run:

```powershell
node tests/auth_validation_js_test.js
php tests/auth_page_contract_test.php
```

Expected: both commands exit with code 0 and print their PASS messages.

### Task 4: Extend the existing authentication contract and run source regressions

**Files:**
- Modify: `tests/auth_page_contract_test.php`

- [ ] **Step 1: Add explicit page integration assertions**

Add these assertions near the existing Login/Register page assertions:

```php
assertPageContains($root . '/login.php', 'data-auth-form="login"');
assertPageContains($root . '/login.php', 'js/auth-validation.js');
assertPageContains($root . '/register.php', 'data-auth-form="register"');
assertPageContains($root . '/register.php', 'js/auth-validation.js');
```

- [ ] **Step 2: Run the full selected source verification suite**

Run PHP syntax checks for the modified pages and the existing focused regression suite:

```powershell
php -l login.php
php -l register.php
node tests/auth_validation_js_test.js
php tests/auth_page_contract_test.php
php tests/global_chrome_contract_test.php
php tests/profile_ui_contract_test.php
php tests/user_navigation_contract_test.php
node tests/storage_sync_test.js
node tests/checkout_js_test.js
node tests/product_tag_js_test.js
```

Expected: every command exits 0 and each test prints PASS; no modified PHP file reports a syntax error.

### Task 5: Synchronize the verified source changes to the submission copy

**Files:**
- Copy from source to submission: `js/auth-validation.js`, `login.php`, `register.php`, `tests/auth_validation_js_test.js`, and the modified `tests/auth_page_contract_test.php`.
- Modify in submission copy: `PROJECT_REPORT.md`.

- [ ] **Step 1: Verify each destination is inside the requested submission folder**

Confirm the destination root is exactly `D:\BTEC\WDD\Project` and that all five source files exist before copying. Do not overwrite unrelated files.

- [ ] **Step 2: Copy only the five verified feature/test files**

Use PowerShell `Copy-Item -LiteralPath` with explicit source and destination paths. Preserve the original source files unchanged after verification.

- [ ] **Step 3: Update the English ASM 2 report**

Replace the Login/Register limitation in `PROJECT_REPORT.md` with evidence that:

- `js/auth-validation.js` is shared by both pages.
- Login checks email format and password presence.
- Register checks email, eight-character password minimum, password confirmation, and terms acceptance.
- Invalid submissions are blocked with English inline feedback and first-invalid focus.
- HTML5 and PHP validation remain in place.
- Automated tests and PHP syntax checks passed.

Update the page implementation table and P6/M4/P7/M5/D3 narrative without changing unrelated report sections.

- [ ] **Step 4: Run the focused submission-copy verification suite**

Run the same commands from Task 4 with `D:\BTEC\WDD\Project` as the working directory. Expected: all commands exit 0.

### Task 6: Final evidence and change-scope check

- [ ] **Step 1: Compare the five synchronized feature/test files by SHA-256**

Expected: each source hash equals its submission-copy hash.

- [ ] **Step 2: Confirm source PHP syntax and selected tests remain green**

Expected: zero failures after synchronization.

- [ ] **Step 3: Confirm no unrelated source files changed in this feature operation**

Review `git status --short` and report the pre-existing dirty-worktree changes separately from the new authentication validation files.

- [ ] **Step 4: Record the exact evidence in the final response**

Report the changed files, test commands, pass counts, and the fact that the original source was implemented first and the submission copy was synchronized afterward.
