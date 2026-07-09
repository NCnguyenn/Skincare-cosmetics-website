# Lumenora Premium Header & Bottom Sections Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Redesign the header to feature a centered, elegant, larger logo; remove the dark mode selector, state logic, and CSS styles completely; and restructure the customer reviews, newsletter, and footer sections into a high-contrast, premium, classic magazine-style layout.

**Architecture:**
- Strip toggling elements from header markup.
- Refactor the javascript state manager to run solely on the light theme default.
- Modify stylesheet variables and layout targets to enlarge typography, increase text opacity, create column-divided quotes, build an asymmetric newsletter, and improve footer readability.

**Tech Stack:** Bootstrap 5, Vanilla CSS, Vanilla JavaScript, FontAwesome 6, PHP.

## Global Constraints
- Naming scheme: All brand labels and kicks must use `var(--font-display)` or Cormorant Garamond.
- Colors: Rely on the existing `--qam-*` light theme colors, with clean borders and contrast opacity.
- Mobile Layout: Sections must adapt down to single column grid layouts under 768px.

---

### Task 1: Clean Up JS Dark Mode Logic
**Files:**
- Modify: [main.js](file:///d:/laragon/www/Lumenora/js/main.js:79-95)

**Interfaces:**
- Consumes: None
- Produces: Default theme configuration loaded without toggle buttons or localStorage overrides.

- [ ] **Step 1: Modify JS theme variables in main.js**
  Remove lines 79-94 in `js/main.js` that set and load `glowcare_theme` from `localStorage` and handle the click event of the `themeToggle` button.
  Replace with a clean, light-only setting.

  Code to replace:
  ```javascript
  // Theme management
  const savedTheme = localStorage.getItem('glowcare_theme') || 'light';
  document.documentElement.setAttribute('data-theme', savedTheme);
  updateThemeIcon(savedTheme);

  const themeToggle = document.getElementById('themeToggle');
  if (themeToggle) {
      themeToggle.addEventListener('click', () => {
          const current = document.documentElement.getAttribute('data-theme');
          const next = current === 'dark' ? 'light' : 'dark';
          document.documentElement.setAttribute('data-theme', next);
          localStorage.setItem('glowcare_theme', next);
          updateThemeIcon(next);
      });
  }
  ```
  Code to write:
  ```javascript
  // Default to light theme explicitly
  document.documentElement.setAttribute('data-theme', 'light');
  ```

- [ ] **Step 2: Remove updateThemeIcon function in main.js**
  Delete the `updateThemeIcon` function definition:
  ```javascript
  function updateThemeIcon(theme) {
      const icon = document.getElementById('themeIcon');
      if (icon) {
          icon.className = theme === 'dark' ? 'fa-regular fa-sun fs-4' : 'fa-regular fa-moon fs-4';
      }
  }
  ```

- [ ] **Step 3: Run code checks**
  Refresh the page on local server and verify that console doesn't report any undefined property errors.
  Expected: No JS errors in console.

- [ ] **Step 4: Commit**
  ```bash
  git add js/main.js
  git commit -m "refactor: remove dark mode logic from main.js"
  ```

---

### Task 2: Remove Theme Toggle Button & Layout adjustments in header.php
**Files:**
- Modify: [header.php](file:///d:/laragon/www/Lumenora/header.php:70-112)

**Interfaces:**
- Consumes: Simplified main.js state.
- Produces: Header markup withcentered brand name and no theme button.

- [ ] **Step 1: Remove theme toggle button in header.php**
  Remove lines 82-84:
  ```php
  <button id="themeToggle" class="btn p-0 border-0 text-charcoal d-flex align-items-center me-1" aria-label="Toggle color theme">
    <i id="themeIcon" class="fa-regular fa-moon fs-4"></i>
  </button>
  ```

- [ ] **Step 2: Clean up logo class tags in header.php**
  Verify the branding link (around line 70) is set correctly:
  ```php
  <a href="index.php" class="brand-mark font-serif text-charcoal text-decoration-none text-uppercase">
    Lumenora
  </a>
  ```

- [ ] **Step 3: Verify navigation bar rendering**
  Expected: Header renders without moon/sun button, and the logo still prints cleanly.

- [ ] **Step 4: Commit**
  ```bash
  git add header.php
  git commit -m "feat: remove theme toggle button from header.php"
  ```

---

### Task 3: Redesign Header Layout and Logo Styling in custom.css
**Files:**
- Modify: [custom.css](file:///d:/laragon/www/Lumenora/css/custom.css:197-220)
- Modify: [custom.css](file:///d:/laragon/www/Lumenora/css/custom.css:3977-4000)

**Interfaces:**
- Consumes: Refactored header markup.
- Produces: Enlarged, centered logo typography with Kinfolk spacing.

- [ ] **Step 1: Restyle .brand-mark in custom.css**
  Change the logo branding class styling:
  ```css
  .brand-mark {
    font-family: var(--font-display) !important;
    font-size: 2.6rem !important;
    font-weight: 500 !important;
    letter-spacing: 0.3em !important;
    text-transform: uppercase !important;
    color: var(--qam-ink) !important;
    transition: letter-spacing 0.3s ease;
  }
  .brand-mark:hover {
    letter-spacing: 0.35em !important;
  }
  ```

- [ ] **Step 2: Adjust logo responsive sizing in custom.css**
  In the mobile media queries, make sure the logo scales nicely:
  ```css
  @media (max-width: 767.98px) {
    .brand-mark {
      font-size: 2rem !important;
      letter-spacing: 0.2em !important;
    }
  }
  ```

- [ ] **Step 3: Remove all [data-theme="dark"] CSS rules**
  Search for and delete all dark theme override rules starting with `[data-theme="dark"]` throughout `custom.css`.

- [ ] **Step 4: Verify centered header layout**
  Inspect the page to verify the logo is larger, elegantly spaced, and centered on desktop/mobile viewports.

- [ ] **Step 5: Commit**
  ```bash
  git add css/custom.css
  git commit -m "style: enlarge logo typography and clean up dark theme CSS overrides"
  ```

---

### Task 4: Redesign Customer Reviews Section
**Files:**
- Modify: [index.php](file:///d:/laragon/www/Lumenora/index.php:446-474)
- Modify: [custom.css](file:///d:/laragon/www/Lumenora/css/custom.css:3595-3645)

**Interfaces:**
- Consumes: index.php data array for reviews.
- Produces: Split columns with vertical hairline dividers, styled italics, and large quote mark decor.

- [ ] **Step 1: Modify HTML structure of Customer Reviews in index.php**
  Wrap each quote quote in a styled block containing a huge background quote mark:
  ```php
  <article class="qam-review-card reveal">
    <div class="qam-quote-wrapper">
      <span class="qam-quote-bg">“</span>
      <span><?php echo htmlspecialchars($review['rating']); ?> rating</span>
      <blockquote><?php echo htmlspecialchars($review['quote']); ?></blockquote>
    </div>
    <div style="display: flex; align-items: center; gap: 1rem;">
      <div class="qam-review-avatar">
        <?php echo htmlspecialchars(substr($review['name'], 0, 1)); ?>
      </div>
      <div>
        <strong><?php echo htmlspecialchars($review['name']); ?></strong>
        <small><?php echo htmlspecialchars($review['detail']); ?></small>
      </div>
    </div>
  </article>
  ```

- [ ] **Step 2: Redesign style logic in custom.css**
  Rewrite Customer Reviews styling in `custom.css`:
  ```css
  .qam-review-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    border-top: 1px solid var(--qam-rule);
    border-left: none; /* Remove left grid border */
  }

  .qam-review-card {
    min-height: 320px;
    display: flex;
    flex-direction: column;
    padding: 2.5rem 2rem;
    border-right: 1px solid var(--qam-rule);
    border-bottom: none; /* Clean baseline */
    border-left: none;
    background: transparent;
    position: relative;
    overflow: hidden;
  }

  .qam-review-card:last-child {
    border-right: none; /* No trailing divider */
  }

  .qam-quote-wrapper {
    position: relative;
    z-index: 1;
  }

  .qam-quote-bg {
    position: absolute;
    top: -2.5rem;
    left: -1rem;
    font-size: 8rem;
    font-family: var(--font-display);
    color: var(--qam-clay);
    opacity: 0.08;
    line-height: 1;
    pointer-events: none;
    user-select: none;
  }

  .qam-review-card blockquote {
    margin: 1.5rem 0 2rem;
    color: var(--qam-ink);
    font-family: var(--font-display);
    font-style: italic; /* Editorial italic quote */
    font-size: 1.45rem;
    font-weight: 400;
    line-height: 1.25;
  }

  .qam-review-avatar {
    width: 36px;
    height: 36px;
    border: 1px solid var(--qam-rule);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: var(--font-display);
    font-size: 0.9rem;
    color: var(--qam-clay);
    background: rgba(255, 255, 255, 0.4);
  }
  ```

- [ ] **Step 3: Add responsive support**
  Make dividers collapse on mobile/tablet viewports:
  ```css
  @media (max-width: 991.98px) {
    .qam-review-grid {
      grid-template-columns: 1fr;
    }
    .qam-review-card {
      border-right: none;
      border-bottom: 1px solid var(--qam-rule);
      padding: 2rem 1rem;
    }
  }
  ```

- [ ] **Step 4: Commit**
  ```bash
  git add index.php css/custom.css
  git commit -m "style: redesign customer reviews section with pull-quotes and dividers"
  ```

---

### Task 5: Redesign The Lumenora Letter (Newsletter)
**Files:**
- Modify: [index.php](file:///d:/laragon/www/Lumenora/index.php:640-656)
- Modify: [custom.css](file:///d:/laragon/www/Lumenora/css/custom.css:3640-3670)

**Interfaces:**
- Consumes: index.php form element.
- Produces: Asymmetric 2-column newsletter layout with minimalist arrow subscription link.

- [ ] **Step 1: Re-layout Newsletter grid in index.php**
  Rewrite the newsletter markup:
  ```php
  <section class="qam-letter" aria-labelledby="qam-letter-title">
    <div class="qam-letter-inner reveal">
      <div class="qam-letter-brand-col">
        <span class="qam-letter-kicker">THE LUMENORA LETTER</span>
        <h2 id="qam-letter-title">Notes on skin, texture, and light.</h2>
      </div>
      <div class="qam-letter-form-col">
        <p>Receive quiet routine edits, new launches, and private offers from the Lumenora studio.</p>
        <form action="subscribe.php" method="POST" class="qam-letter-form">
          <input
            type="email"
            name="email"
            placeholder="your@email.com"
            required
            aria-label="Email address for newsletter"
          />
          <button type="submit" class="qam-letter-submit">SUBSCRIBE →</button>
        </form>
      </div>
    </div>
  </section>
  ```

- [ ] **Step 2: Style asymmetric layout in custom.css**
  Change CSS styles for newsletter block:
  ```css
  .qam-letter-inner {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 4rem;
    align-items: flex-start;
  }

  .qam-letter-kicker {
    display: block;
    color: var(--qam-clay);
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.2em;
    margin-bottom: 1rem;
  }

  .qam-letter-brand-col h2 {
    font-size: 3.5rem;
    line-height: 1.05;
    margin: 0;
  }

  .qam-letter-form-col p {
    margin: 0 0 2rem;
    font-size: 0.95rem;
    color: var(--qam-muted);
    line-height: 1.65;
  }

  .qam-letter-form {
    display: flex;
    gap: 1.5rem;
    align-items: center;
    border-bottom: 1px solid var(--qam-rule);
    padding-bottom: 0.5rem;
  }

  .qam-letter-form input {
    flex-grow: 1;
    border: none;
    background: transparent;
    padding: 0.5rem 0;
    font-family: var(--font-body);
    font-size: 1rem;
    color: var(--qam-ink);
  }

  .qam-letter-form input:focus {
    outline: none;
  }

  .qam-letter-submit {
    border: none;
    background: transparent;
    font-family: var(--font-body);
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.15em;
    color: var(--qam-ink);
    cursor: pointer;
    transition: color 0.3s ease, transform 0.3s ease;
  }

  .qam-letter-submit:hover {
    color: var(--qam-clay);
    transform: translateX(3px);
  }
  ```

- [ ] **Step 3: Responsive support**
  Add mobile styles:
  ```css
  @media (max-width: 991.98px) {
    .qam-letter-inner {
      grid-template-columns: 1fr;
      gap: 2rem;
    }
    .qam-letter-brand-col h2 {
      font-size: 2.5rem;
    }
  }
  ```

- [ ] **Step 4: Commit**
  ```bash
  git add index.php css/custom.css
  git commit -m "style: update newsletter section with asymmetric grid layout and text button"
  ```

---

### Task 6: Refine Footer Contrast and Logo Visibility
**Files:**
- Modify: [custom.css](file:///d:/laragon/www/Lumenora/css/custom.css:1713-1784)

**Interfaces:**
- Consumes: Footer markup in footer.php.
- Produces: Contrast-rich footer links, magnified footer brand name, and borderless clean social icons.

- [ ] **Step 1: Update footer style colors in custom.css**
  Change colors of footer elements:
  ```css
  .footer-editorial {
    background-color: var(--color-dark-surface);
    color: rgba(250, 247, 242, 0.85); /* Highly readable light cream */
    padding-top: clamp(4rem, 8vw, 6rem);
    padding-bottom: 3rem;
    border-top: 1px solid rgba(250, 247, 242, 0.08);
  }

  .footer-editorial .footer-logo {
    font-family: var(--font-display);
    font-size: 1.8rem; /* Enlarge footer logo */
    font-weight: 500;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    color: #ffffff !important;
    text-decoration: none;
  }

  .footer-editorial .footer-tagline {
    font-family: var(--font-display);
    font-style: italic;
    font-size: var(--fs-small);
    color: rgba(250, 247, 242, 0.65);
    margin-top: 0.75rem;
  }

  .footer-heading {
    font-family: var(--font-body);
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: rgba(250, 247, 242, 0.7); /* Clear headings */
    margin-bottom: 1.5rem;
  }

  .footer-link {
    font-family: var(--font-body);
    font-size: var(--fs-small);
    color: rgba(250, 247, 242, 0.82); /* Contrast rich link */
    text-decoration: none;
    transition: color 0.3s ease;
    font-weight: 400;
  }

  .footer-link:hover {
    color: #ffffff !important;
  }
  ```

- [ ] **Step 2: Make social icons borderless**
  Restyle social links:
  ```css
  .social-link {
    width: auto;
    height: auto;
    border: none; /* Remove border circle */
    background: transparent;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: rgba(250, 247, 242, 0.7);
    font-size: 1.1rem;
    transition: color 0.3s ease, transform 0.3s ease;
  }

  .social-link:hover {
    background: transparent !important;
    color: var(--qam-clay) !important;
    transform: translateY(-2px);
  }
  ```

- [ ] **Step 3: Run general checks**
  Ensure footer lists adapt properly.

- [ ] **Step 4: Commit**
  ```bash
  git add css/custom.css
  git commit -m "style: elevate footer readability, enlarge logo, and simplify social icons"
  ```
