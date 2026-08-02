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
    field.addEventListener('invalid', refresh);
    if (event === 'blur') field.addEventListener('input', () => {
      if (field.classList.contains('is-invalid')) refresh();
    });
  });
  form.addEventListener('submit', event => {
    const errors = refresh();
    const firstInvalid = Object.keys(controls)
      .map(name => controls[name])
      .find(field => field && field.classList.contains('is-invalid'));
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
