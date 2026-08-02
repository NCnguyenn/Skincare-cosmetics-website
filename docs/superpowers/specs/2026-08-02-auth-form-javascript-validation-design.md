# Authentication Form JavaScript Validation Design

**Date:** 2 August 2026

**Status:** Approved design

**Scope:** Login and registration forms only

## Objective

Add explicit client-side JavaScript validation to Lumenora's Login and Register pages so the implementation fully satisfies the ASM 2 requirement for JavaScript form validation. Existing HTML5 constraints, PHP validation, authentication logic, CSRF protection, redirects, and database behavior must remain unchanged.

## Selected Approach

Use one shared browser script, `js/auth-validation.js`, for both forms. Each participating form will be identified with `data-auth-form="login"` or `data-auth-form="register"`. The script will discover the appropriate fields from the selected form, apply page-specific rules, render accessible inline feedback, and prevent submission only when validation fails.

This approach avoids duplicating email and error-rendering logic while keeping the module limited to authentication forms.

## Files and Responsibilities

- `js/auth-validation.js`: validation rules, field state, inline error rendering, event handling, and browser initialization.
- `login.php`: mark the form for JavaScript enhancement and load the shared script.
- `register.php`: mark the form for JavaScript enhancement and load the shared script.
- `tests/auth_validation_js_test.js`: exercise the real validation module and verify the Login/Register integration contract.
- `tests/auth_page_contract_test.php`: retain the server-rendered authentication contract and assert the shared script integration.
- `PROJECT_REPORT.md` in the submission copy: update P6 and testing evidence after both copies pass verification.

## Validation Rules and English Messages

### Login

| Field | Rule | Message |
|---|---|---|
| Email | Non-empty after trimming | `Please enter your email address.` |
| Email | Valid browser email syntax | `Please enter a valid email address.` |
| Password | Non-empty | `Please enter your password.` |

### Registration

| Field | Rule | Message |
|---|---|---|
| Email | Non-empty after trimming | `Please enter your email address.` |
| Email | Valid browser email syntax | `Please enter a valid email address.` |
| Password | Non-empty | `Please enter a password.` |
| Password | At least 8 characters | `Password must be at least 8 characters.` |
| Confirm password | Non-empty | `Please confirm your password.` |
| Confirm password | Exactly matches password | `Passwords do not match.` |
| Terms checkbox | Checked | `You must accept the Terms and Privacy Policy.` |

The client-side rules intentionally mirror the existing PHP rules in `lib/auth_service.php`. Server-side errors such as an existing account, inactive account, invalid credentials, or expired CSRF token remain authoritative because they require server data or session state.

## Interaction and Accessibility

- Validate the full form on `submit` and prevent submission when any rule fails.
- Validate text/password fields after `blur`, then revalidate an invalid field while the user types.
- Validate the terms checkbox on `change`.
- Listen for each control's native `invalid` event so custom English feedback is still rendered when HTML5 blocks the `submit` event before JavaScript receives it.
- Focus the first invalid field after a blocked submission.
- Add one inline feedback element per field with a stable generated ID.
- Link each field to its feedback with `aria-describedby` and set `aria-invalid="true"` only while invalid.
- Apply Bootstrap-compatible `is-invalid` styling and an `invalid-feedback` message without requiring new CSS.
- Remove the invalid state immediately after the value becomes valid.
- Do not replace the existing PHP alert area or expose whether an account exists during Login.

## Module Interface

The browser script will also export pure validation helpers through CommonJS when executed by Node.js tests. The public testable interface is:

- `validateEmail(value, validity): string`
- `validateLogin(values): Record<string, string>`
- `validateRegistration(values): Record<string, string>`
- `attachAuthValidation(form): void`

An empty string or empty error record means valid. Browser initialization runs on `DOMContentLoaded` and attaches only to forms containing the `data-auth-form` attribute. Pages without an authentication form are unaffected.

## Data Flow

1. The user edits an authentication field.
2. JavaScript normalizes only the email for validation by trimming whitespace; it does not rewrite passwords.
3. The relevant client rule returns an English error message or no error.
4. The script updates the field's accessible error state.
5. On valid submit, JavaScript performs no network request and allows the browser's existing POST to continue.
6. PHP revalidates all submitted values, verifies CSRF, and performs authentication or registration exactly as before.

## Error Handling and Progressive Enhancement

The script must return safely when a marked form or expected field is absent. No exceptions should block other global JavaScript. If JavaScript is unavailable, the existing HTML5 attributes and PHP validation continue to protect both forms. JavaScript is an enhancement, not a security boundary.

## Test Strategy

The implementation will follow red-green-refactor:

1. Add a Node.js test that fails because `js/auth-validation.js` does not yet exist.
2. Verify the test covers empty and malformed email values, Login password presence, registration password length, password confirmation, terms acceptance, and valid inputs.
3. Add integration assertions requiring both PHP forms to declare their form type and load the shared script.
4. Implement the smallest shared module and markup changes needed to pass.
5. Run the new JavaScript test, the authentication PHP contract test, existing authentication service/session tests, and PHP syntax checks for modified PHP files.
6. Run the project's previously selected regression suite before synchronization.
7. Copy only the verified changed feature files and tests to `D:\BTEC\WDD\Project`, update the English project report, then rerun the relevant checks from the submission copy.

## Non-Goals

- No database or migration changes.
- No changes to password hashing, sessions, CSRF, redirects, or account lookup behavior.
- No asynchronous Login or Register submission.
- No password-strength meter, show-password button, remote email availability check, or unrelated authentication redesign.
- No modification of mockups, wireframes, or use-case images.

## Acceptance Criteria

- Login and Register both execute dedicated JavaScript validation before POST submission.
- All messages are in English and appear beside the relevant field.
- Invalid submission is prevented and the first invalid field receives focus.
- Valid submissions continue through the existing PHP paths.
- HTML5 and PHP validation remain present as fallbacks and security controls.
- Automated tests prove both validation behavior and page integration.
- The verified source changes are synchronized to the submission copy, and the ASM 2 report no longer describes this requirement as a gap.
