# Lumenora Homepage Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Redesign the Lumenora homepage to feature unified product cards, a collapsible sticky header, an auto-scrolling best seller conveyor, alternating background color blocking, and enhanced readable contrast across sections.

**Architecture:**
- Define a unified `.qam-unified-card` style component in `css/custom.css`.
- Update header markup in `header.php` and sticky header transitions in `css/custom.css` to merge two rows into a single compact glassmorphism row on scroll.
- Replace static best sellers layout with a scrollable conveyor belt track in `index.php` leveraging existing js handlers.
- Refactor sections (Why Choose, Reviews, Sale, Preview, Footer) in `index.php`, `footer.php`, and `css/custom.css` for distinct backgrounds and contrast.

**Tech Stack:** Bootstrap 5, Vanilla CSS, Vanilla JS, FontAwesome 6, PHP.

## Global Constraints
- Naming scheme: All brand labels and kickers must use `var(--font-display)` or Cormorant Garamond.
- Colors: Rely on the existing `--qam-*` light theme colors, with clean borders and contrast opacity.
- Mobile Layout: Sections must adapt down to single or double column grid layouts under 768px.

---

### Task 1: Create Unified Product Card Styles in css/custom.css

**Files:**
- Modify: `css/custom.css`
- Test: Manual visual inspection of cards

**Interfaces:**
- Consumes: None
- Produces: CSS class selectors for `.qam-unified-card` and its sub-components.

- [ ] **Step 1: Append unified product card CSS rules to custom.css**
  Add the following classes to the bottom of the file `css/custom.css`:
  ```css
  /* ── Unified Product Card Component ──────────────── */
  .qam-unified-card {
    display: flex;
    flex-direction: column;
    background: #ffffff;
    border: 1px solid rgba(23, 20, 17, 0.08);
    border-radius: 6px;
    overflow: hidden;
    transition: box-shadow var(--dur-normal) var(--ease-spring), transform var(--dur-normal) var(--ease-spring);
    height: 100%;
    width: 100%;
    max-width: 280px;
    margin: 0 auto;
    position: relative;
  }

  .qam-unified-card:hover {
    box-shadow: 0 16px 40px -12px rgba(23, 20, 17, 0.12);
    transform: translateY(-3px);
  }

  .qam-card-media {
    position: relative;
    width: 100%;
    aspect-ratio: 4 / 5;
    overflow: hidden;
    background: var(--qam-paper);
  }

  .qam-card-image-link {
    display: block;
    width: 100%;
    height: 100%;
  }

  .qam-card-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 700ms var(--ease-spring);
  }

  .qam-unified-card:hover .qam-card-media img {
    transform: scale(1.03);
  }

  .qam-card-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    z-index: 2;
    padding: 0.35rem 0.7rem;
    background: var(--qam-clay);
    color: #ffffff;
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    border-radius: 100px;
  }

  .qam-card-wish-btn {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 5;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(23, 20, 17, 0.08);
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    color: var(--qam-ink);
    cursor: pointer;
    transition: border-color 0.3s ease, color 0.3s ease, transform 0.3s ease;
  }

  .qam-card-wish-btn:hover {
    color: var(--qam-clay);
    transform: scale(1.05);
    border-color: rgba(159, 103, 89, 0.25);
  }

  .qam-card-info {
    padding: 1.15rem 1.15rem 0.5rem;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
  }

  .qam-card-category {
    display: block;
    margin-bottom: 0.35rem;
    color: var(--qam-sage);
    font-size: 0.62rem;
    font-weight: 800;
    letter-spacing: 0.18em;
    text-transform: uppercase;
  }

  .qam-card-title {
    margin: 0;
    font-family: var(--font-display);
    font-size: 1.15rem;
    font-weight: 600;
    line-height: 1.2;
  }

  .qam-card-title a {
    color: var(--qam-ink);
    text-decoration: none;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .qam-card-title a:hover {
    color: var(--qam-clay);
  }

  .qam-card-price {
    margin-top: auto;
    padding-top: 0.65rem;
    display: flex;
    align-items: baseline;
    gap: 0.5rem;
  }

  .qam-card-price strong {
    color: var(--qam-clay);
    font-size: 1.1rem;
    font-weight: 700;
  }

  .qam-card-price del {
    color: var(--qam-muted);
    font-size: 0.82rem;
  }

  .qam-card-add-btn {
    width: 100%;
    min-height: 40px;
    border: none;
    background: #171411;
    color: #ffffff;
    font-family: var(--font-body);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background var(--dur-normal) var(--ease-spring);
    margin-top: auto;
  }

  .qam-card-add-btn:hover {
    background: var(--qam-clay);
  }
  ```

- [ ] **Step 2: Commit the new CSS**
  ```bash
  git add css/custom.css
  git commit -m "style: add unified product card component styles"
  ```

---

### Task 2: Implement Unified Product Cards in index.php (Summer Edit / Sale)

**Files:**
- Modify: `index.php`

**Interfaces:**
- Consumes: Unified card styles from Task 1.
- Produces: Correct markup layout in the Summer Edit section of `index.php`.

- [ ] **Step 1: Replace product card markup in index.php**
  Open `index.php` around lines 204-255 (the `qam-sale-products-grid` loop) and replace it with the new `.qam-unified-card` format:
  ```php
    <div class="qam-sale-products-grid reveal-stagger">
      <?php foreach ($saleProducts as $index => $product): ?>
        <?php
          $saleDetail = qamSaleDetail($product, $saleDetails);
          $salePrice = qamSalePrice($product, $saleDetails);
        ?>
        <div style="max-width: 280px; width: 100%; margin: 0 auto;">
          <article class="qam-unified-card">
            <div class="qam-card-media">
              <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-card-image-link">
                <img
                  src="<?php echo htmlspecialchars($product['image']); ?>"
                  alt="<?php echo htmlspecialchars($product['name']); ?>"
                  loading="lazy"
                />
              </a>
              <span class="qam-card-badge">-<?php echo htmlspecialchars((string) $saleDetail['discount']); ?>%</span>
              <button
                data-wishlist-id="<?php echo htmlspecialchars($product['id']); ?>"
                data-action="toggle-wish"
                data-id="<?php echo htmlspecialchars($product['id']); ?>"
                data-name="<?php echo htmlspecialchars($product['name']); ?>"
                data-price="<?php echo htmlspecialchars((string) $salePrice); ?>"
                data-image="<?php echo htmlspecialchars($product['image']); ?>"
                class="qam-card-wish-btn"
                type="button"
                aria-label="Add <?php echo htmlspecialchars($product['name']); ?> to wishlist"
              >
                <i class="fa-regular fa-heart"></i>
              </button>
            </div>

            <div class="qam-card-info">
              <span class="qam-card-category">
                <?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?> / <?php echo htmlspecialchars($saleDetail['label']); ?>
              </span>
              <h3 class="qam-card-title">
                <a href="product.php?id=<?php echo urlencode($product['id']); ?>">
                  <?php echo htmlspecialchars($product['name']); ?>
                </a>
              </h3>
              <div class="qam-card-price">
                <strong>$<?php echo number_format($salePrice, 2); ?></strong>
                <del>$<?php echo number_format((float) $product['price'], 2); ?></del>
              </div>
            </div>

            <button
              data-action="add-cart"
              data-id="<?php echo htmlspecialchars($product['id']); ?>"
              data-name="<?php echo htmlspecialchars($product['name']); ?>"
              data-price="<?php echo htmlspecialchars((string) $salePrice); ?>"
              data-image="<?php echo htmlspecialchars($product['image']); ?>"
              class="qam-card-add-btn"
              type="button"
            >
              Add To Cart
            </button>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  ```

- [ ] **Step 2: Commit the Summer Edit markup changes**
  ```bash
  git add index.php
  git commit -m "feat: implement unified product cards in summer edit section"
  ```

---

### Task 3: Implement Unified Product Cards in index.php (Preview Products)

**Files:**
- Modify: `index.php`

**Interfaces:**
- Consumes: Unified card styles from Task 1.
- Produces: Correct markup layout in the general products section of `index.php`.

- [ ] **Step 1: Replace product gallery markup in index.php**
  Open `index.php` around lines 349-387 (the `qam-product-gallery` loop) and replace it with the unified format:
  ```php
    <div class="qam-product-gallery reveal-stagger">
      <?php foreach ($previewProducts as $product): ?>
        <div style="max-width: 280px; width: 100%; margin: 0 auto;">
          <article class="qam-unified-card">
            <div class="qam-card-media">
              <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-card-image-link">
                <img
                  src="<?php echo htmlspecialchars($product['image']); ?>"
                  alt="<?php echo htmlspecialchars($product['name']); ?>"
                  loading="lazy"
                />
              </a>
              <button
                data-wishlist-id="<?php echo htmlspecialchars($product['id']); ?>"
                data-action="toggle-wish"
                data-id="<?php echo htmlspecialchars($product['id']); ?>"
                data-name="<?php echo htmlspecialchars($product['name']); ?>"
                data-price="<?php echo htmlspecialchars($product['price']); ?>"
                data-image="<?php echo htmlspecialchars($product['image']); ?>"
                class="qam-card-wish-btn"
                type="button"
                aria-label="Add <?php echo htmlspecialchars($product['name']); ?> to wishlist"
              >
                <i class="fa-regular fa-heart"></i>
              </button>
            </div>

            <div class="qam-card-info">
              <span class="qam-card-category"><?php echo htmlspecialchars($product['type']); ?> / <?php echo htmlspecialchars($product['skinType']); ?></span>
              <h3 class="qam-card-title">
                <a href="product.php?id=<?php echo urlencode($product['id']); ?>">
                  <?php echo htmlspecialchars($product['name']); ?>
                </a>
              </h3>
              <div class="qam-card-price">
                <strong>$<?php echo number_format((float) $product['price'], 2); ?></strong>
              </div>
            </div>

            <button
              data-action="add-cart"
              data-id="<?php echo htmlspecialchars($product['id']); ?>"
              data-name="<?php echo htmlspecialchars($product['name']); ?>"
              data-price="<?php echo htmlspecialchars($product['price']); ?>"
              data-image="<?php echo htmlspecialchars($product['image']); ?>"
              class="qam-card-add-btn"
              type="button"
            >
              Add To Cart
            </button>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  ```

- [ ] **Step 2: Commit the Preview Products changes**
  ```bash
  git add index.php
  git commit -m "feat: implement unified product cards in preview products section"
  ```

---

### Task 4: Implement Sticky Header Collapse Layout & CSS

**Files:**
- Modify: `header.php`
- Modify: `css/custom.css`

**Interfaces:**
- Consumes: Scrolled class from JS `initStickyHeader` function.
- Produces: Collapsed, single-row sticky header on scroll.

- [ ] **Step 1: Modify header.php to support scrolled layout**
  Find the left column lang selector (around lines 60-65) in `header.php` and add the `.desktop-lang-selector` class:
  ```html
            <!-- Desktop Language Selector -->
            <div class="desktop-lang-selector d-none d-lg-flex align-items-center gap-2">
              <img src="https://flagcdn.com/w20/vn.png" alt="Vietnam Flag" width="20" height="15" class="rounded-1" style="object-fit: cover;">
              <span class="text-charcoal-70 fw-medium" style="font-size: 13px;">Vietnam | English</span>
            </div>
  ```

- [ ] **Step 2: Add Scrolled Center Navigation Links in header.php**
  Find the logo column (around lines 67-72) in `header.php` and insert the scrolled links next to it:
  ```html
          <!-- Column 2: Center (Logo & Scrolled Links) -->
          <div class="d-flex justify-content-center align-items-center" style="flex: 1;">
            <a href="index.php" class="brand-mark font-serif text-charcoal text-decoration-none text-uppercase">
              Lumenora
            </a>
            <nav class="scrolled-center-nav d-none d-lg-flex align-items-center gap-4 ms-4" aria-label="Scrolled Navigation">
              <a href="index.php" class="scrolled-nav-link text-decoration-none">Home</a>
              <a href="shop.php" class="scrolled-nav-link text-decoration-none">Shop All</a>
              <a href="quiz.php" class="scrolled-nav-link text-decoration-none">Quiz</a>
              <a href="blog.php" class="scrolled-nav-link text-decoration-none">Blog</a>
            </nav>
          </div>
  ```

- [ ] **Step 3: Update Header & Navigation styles in custom.css**
  Replace `.site-header` and `.site-header.header-scrolled` rules in `css/custom.css` (around lines 178-220) with the following transition-supported definitions:
  ```css
  .site-header {
    position: sticky;
    top: 0;
    z-index: 1030;
    padding: 0.95rem 0;
    background: transparent !important;
    transition: background var(--dur-normal) var(--ease-spring), box-shadow var(--dur-normal) var(--ease-spring), padding var(--dur-normal) var(--ease-spring);
  }

  .site-header.header-scrolled {
    background: rgba(253, 251, 247, 0.92) !important;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    box-shadow: 0 1px 0 rgba(28, 26, 23, 0.05);
    padding: 0.45rem 0;
  }

  .site-header.header-scrolled .masthead-shell {
    border-color: transparent;
    box-shadow: none;
    background: transparent;
    backdrop-filter: none;
    -webkit-backdrop-filter: none;
    padding-top: 0;
    padding-bottom: 0;
    min-height: 52px;
  }

  /* Transition adjustments for Logo */
  .brand-mark {
    font-family: var(--font-display) !important;
    font-size: 2.6rem !important;
    font-weight: 500 !important;
    line-height: 1;
    letter-spacing: 0.3em !important;
    text-transform: uppercase !important;
    color: var(--color-charcoal) !important;
    transition: font-size 0.4s var(--ease-spring), letter-spacing 0.4s var(--ease-spring);
  }

  .site-header.header-scrolled .brand-mark {
    font-size: 1.7rem !important;
    letter-spacing: 0.2em !important;
  }

  /* Language Selector Animation on scroll */
  .desktop-lang-selector {
    opacity: 1;
    visibility: visible;
    transition: opacity 0.35s ease, visibility 0.35s ease;
  }

  .site-header.header-scrolled .desktop-lang-selector {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
  }

  /* Scrolled links styles */
  .scrolled-center-nav {
    display: none;
    opacity: 0;
    visibility: hidden;
    transform: translateY(8px);
    transition: opacity 0.4s var(--ease-spring), transform 0.4s var(--ease-spring), visibility 0.4s var(--ease-spring);
  }

  .site-header.header-scrolled .scrolled-center-nav {
    display: flex !important;
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
  }

  .scrolled-nav-link {
    font-family: var(--font-body);
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--color-charcoal);
    transition: color 0.3s ease;
  }

  .scrolled-nav-link:hover {
    color: var(--qam-clay);
  }

  /* Main Navigation Row collapses on scroll */
  .site-nav-row {
    max-height: 40px;
    opacity: 1;
    transition: max-height 0.4s var(--ease-spring), opacity 0.35s ease, margin-top 0.4s var(--ease-spring);
  }

  .site-header.header-scrolled .site-nav-row {
    max-height: 0;
    opacity: 0;
    overflow: hidden;
    margin-top: 0 !important;
    pointer-events: none;
  }
  ```

- [ ] **Step 4: Commit the Sticky Header changes**
  ```bash
  git add header.php css/custom.css
  git commit -m "feat: implement single-row compact header transition on scroll"
  ```

---

### Task 5: Implement Best Seller Conveyor Belt HTML & CSS

**Files:**
- Modify: `index.php`
- Modify: `css/custom.css`

**Interfaces:**
- Consumes: `initEditorialConveyor` from `js/main.js`.
- Produces: Smoothly animated bestseller product conveyor belt section.

- [ ] **Step 1: Replace Best Seller layout markup in index.php**
  Find the `<section class="qam-best"` block in `index.php` (around lines 260-337) and replace it with:
  ```php
    <section class="qam-best" aria-labelledby="qam-best-title">
      <!-- Top Introduction -->
      <div class="qam-best-heading reveal">
        <div class="qam-best-intro">
          <span class="qam-issue-kicker">The Proven Edit</span>
          <h2 id="qam-best-title">Best sellers, treated like cover stars.</h2>
        </div>
        <p class="qam-best-description">
          A ranked beauty desk edit of the formulas with the strongest repeat ritual energy: tactile, calm, and made for skin that catches light. The products readers keep on the shelf after the first bottle is finished.
        </p>
      </div>

      <!-- Bottom Conveyor Belt -->
      <div class="qam-best-conveyor reveal" data-editorial-conveyor>
        <div class="qam-best-track">
          <?php
          // Duplicate products to create seamless infinite scroll loop
          $conveyorProducts = array_merge($bestProducts, $bestProducts);
          foreach ($conveyorProducts as $index => $product):
          ?>
            <div class="qam-conveyor-card">
              <article class="qam-unified-card">
                <div class="qam-card-media">
                  <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-card-image-link">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" loading="lazy" />
                  </a>
                  <span class="qam-card-badge">BEST</span>
                  <button
                    data-wishlist-id="<?php echo htmlspecialchars($product['id']); ?>"
                    data-action="toggle-wish"
                    data-id="<?php echo htmlspecialchars($product['id']); ?>"
                    data-name="<?php echo htmlspecialchars($product['name']); ?>"
                    data-price="<?php echo htmlspecialchars($product['price']); ?>"
                    data-image="<?php echo htmlspecialchars($product['image']); ?>"
                    class="qam-card-wish-btn"
                    aria-label="Add <?php echo htmlspecialchars($product['name']); ?> to wishlist"
                  >
                    <i class="fa-regular fa-heart"></i>
                  </button>
                </div>
                <div class="qam-card-info">
                  <span class="qam-card-category"><?php echo htmlspecialchars($product['type']); ?> / <?php echo htmlspecialchars($product['skinType']); ?></span>
                  <h3 class="qam-card-title">
                    <a href="product.php?id=<?php echo urlencode($product['id']); ?>"><?php echo htmlspecialchars($product['name']); ?></a>
                  </h3>
                  <div class="qam-card-price">
                    <strong>$<?php echo number_format((float) $product['price'], 2); ?></strong>
                  </div>
                </div>
                <button
                  data-action="add-cart"
                  data-id="<?php echo htmlspecialchars($product['id']); ?>"
                  data-name="<?php echo htmlspecialchars($product['name']); ?>"
                  data-price="<?php echo htmlspecialchars($product['price']); ?>"
                  data-image="<?php echo htmlspecialchars($product['image']); ?>"
                  class="qam-card-add-btn"
                  type="button"
                >
                  ADD TO CART
                </button>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  ```

- [ ] **Step 2: Adjust Bestseller styling classes in custom.css**
  Rewrite the `.qam-best` heading styles around lines 3450-3580 in `css/custom.css` to correctly layout the top introduction text:
  ```css
  .qam-best-heading {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    align-items: end;
    border-bottom: 1px solid var(--qam-rule);
    padding-bottom: 2rem;
    margin-bottom: 2rem;
  }

  .qam-best-intro h2 {
    font-size: 3.5rem;
    line-height: 1.05;
    margin-top: 0.5rem;
    font-family: var(--font-display);
    font-weight: 400;
  }

  .qam-best-description {
    font-size: 0.95rem;
    line-height: 1.75;
    color: var(--qam-muted);
    margin: 0;
  }

  @media (max-width: 991.98px) {
    .qam-best-heading {
      grid-template-columns: 1fr;
      gap: 1.5rem;
    }
  }
  ```

- [ ] **Step 3: Commit the Best Seller conveyor changes**
  ```bash
  git add index.php css/custom.css
  git commit -m "feat: implement bestseller conveyor belt layout and styles"
  ```

---

### Task 6: Color Blocking, Contrast & Spacing Adjustments

**Files:**
- Modify: `index.php`
- Modify: `footer.php`
- Modify: `css/custom.css`

**Interfaces:**
- Consumes: Base HTML structures.
- Produces: Distinct background color blocking, high contrast text blocks, and cleaner margins.

- [ ] **Step 1: Update section backgrounds and colors in custom.css**
  Modify sections to alternate colors:
  ```css
  .qam-hero {
    background: var(--qam-ivory);
  }

  .qam-why {
    background: linear-gradient(180deg, #f5f0e8, #ede7dd);
  }

  .qam-objects {
    background: var(--qam-paper);
  }

  .qam-best {
    background: #efe5d5;
    border-top: 1px solid var(--qam-rule);
    border-bottom: 1px solid var(--qam-rule);
  }

  .qam-products {
    background: var(--qam-paper);
  }

  .qam-reviews {
    background: #f9f2e7;
    border-top: 1px solid var(--qam-rule);
    border-bottom: 1px solid var(--qam-rule);
  }

  .qam-letter {
    background: var(--qam-ivory);
  }
  ```

- [ ] **Step 2: Elevate Why Choose Lumenora contrast & hover animations**
  Update `.qam-why-item` styling and add colored hover transitions in `css/custom.css`:
  ```css
  .qam-why-item {
    min-height: 230px;
    padding: 2.2rem 1.8rem;
    border-right: 1px solid var(--qam-rule);
    border-bottom: 1px solid var(--qam-rule);
    background: rgba(255, 253, 248, 0.4);
    border-top: 3px solid transparent;
    transition: all 0.4s var(--ease-spring);
  }

  .qam-why-item span {
    font-size: 3.2rem !important;
    font-family: var(--font-display) !important;
    font-weight: 500;
    line-height: 0.9;
    color: var(--qam-clay);
    opacity: 0.75;
    display: block;
    transition: opacity 0.3s ease;
  }

  /* Specific color-themed hover effects */
  .qam-why-item:nth-child(1):hover {
    background: rgba(123, 133, 109, 0.06);
    border-top-color: var(--qam-sage);
    transform: translateY(-2px);
  }
  .qam-why-item:nth-child(1):hover span { color: var(--qam-sage); opacity: 1; }

  .qam-why-item:nth-child(2):hover {
    background: rgba(159, 103, 89, 0.06);
    border-top-color: var(--qam-clay);
    transform: translateY(-2px);
  }
  .qam-why-item:nth-child(2):hover span { color: var(--qam-clay); opacity: 1; }

  .qam-why-item:nth-child(3):hover {
    background: rgba(183, 154, 99, 0.06);
    border-top-color: var(--qam-gold);
    transform: translateY(-2px);
  }
  .qam-why-item:nth-child(3):hover span { color: var(--qam-gold); opacity: 1; }

  .qam-why-item:nth-child(4):hover {
    background: rgba(159, 103, 89, 0.06);
    border-top-color: var(--qam-clay);
    transform: translateY(-2px);
  }
  .qam-why-item:nth-child(4):hover span { color: var(--qam-clay); opacity: 1; }

  .qam-why-item p {
    color: rgba(23, 20, 17, 0.85) !important;
    font-size: 0.9rem;
    line-height: 1.65;
  }
  ```

- [ ] **Step 3: Redesign Customer Reviews cards and markup**
  Replace reviews list loop in `index.php` (around lines 427-439) with circular initials avatar and pull-quote decoration:
  ```php
    <div class="qam-review-grid reveal-stagger">
      <?php foreach ($customerReviews as $review): ?>
        <article class="qam-review-card reveal">
          <div class="qam-quote-wrapper">
            <span class="qam-quote-bg">“</span>
            <span class="qam-review-stars"><?php echo htmlspecialchars($review['rating']); ?> rating</span>
            <blockquote><?php echo htmlspecialchars($review['quote']); ?></blockquote>
          </div>
          <div class="d-flex align-items-center gap-3">
            <div class="qam-review-avatar">
              <?php echo htmlspecialchars(substr($review['name'], 0, 1)); ?>
            </div>
            <div>
              <strong><?php echo htmlspecialchars($review['name']); ?></strong>
              <small><?php echo htmlspecialchars($review['detail']); ?></small>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  ```
  Update CSS rules in `css/custom.css` (around lines 4130-4250) for contrast and spacing:
  ```css
  .qam-review-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    border-top: 1px solid var(--qam-rule);
  }

  .qam-review-card {
    min-height: 320px;
    display: flex;
    flex-direction: column;
    padding: 2.5rem 2rem;
    border-right: 1px solid var(--qam-rule);
    border-bottom: none;
    border-left: none;
    border-top: none;
    background: transparent;
    box-shadow: none;
    position: relative;
  }

  .qam-review-card:last-child {
    border-right: none;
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

  .qam-review-stars {
    font-family: var(--font-body);
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    color: var(--qam-clay);
    text-transform: uppercase;
  }

  .qam-review-card blockquote {
    margin: 1.5rem 0 2rem;
    color: var(--qam-ink);
    font-family: var(--font-display);
    font-style: italic;
    font-size: 1.45rem;
    font-weight: 500;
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
    font-size: 0.95rem;
    font-weight: 500;
    color: var(--qam-clay);
    background: rgba(255, 255, 255, 0.4);
  }

  .qam-review-card strong {
    color: var(--qam-ink);
    font-size: 0.95rem;
    font-weight: 700;
  }

  .qam-review-card small {
    color: rgba(23, 20, 17, 0.75);
    font-size: 0.8rem;
  }

  @media (max-width: 991.98px) {
    .qam-review-grid {
      grid-template-columns: 1fr;
    }
    .qam-review-card {
      border-right: none;
      border-bottom: 1px solid var(--qam-rule);
      padding: 2.2rem 1rem;
    }
  }
  ```

- [ ] **Step 4: Elevate Footer contrast in custom.css**
  Change colors and remove social link boundaries:
  ```css
  .footer-editorial {
    background-color: #171411 !important;
    color: rgba(250, 247, 242, 0.85) !important;
    border-top: 1px solid rgba(250, 247, 242, 0.08);
  }

  .footer-editorial .footer-logo {
    font-family: var(--font-display) !important;
    font-size: 1.8rem !important;
    font-weight: 500;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    color: #ffffff !important;
  }

  .footer-editorial .footer-tagline {
    color: rgba(250, 247, 242, 0.6) !important;
  }

  .footer-heading {
    color: rgba(250, 247, 242, 0.7) !important;
  }

  .footer-link {
    color: rgba(250, 247, 242, 0.78) !important;
    transition: color 0.3s ease;
  }

  .footer-link:hover {
    color: #ffffff !important;
    text-decoration: underline;
  }

  .social-link {
    width: auto;
    height: auto;
    border: none !important;
    background: transparent !important;
    color: rgba(250, 247, 242, 0.7) !important;
    font-size: 1.15rem;
    transition: color 0.3s ease, transform 0.3s ease;
  }

  .social-link:hover {
    color: var(--qam-clay) !important;
    transform: translateY(-2px);
  }
  ```

- [ ] **Step 5: Standardize section vertical paddings and margins**
  Ensure consistent space balancing on desktop and mobile:
  ```css
  .qam-why,
  .qam-objects,
  .qam-products,
  .qam-reviews,
  .qam-letter {
    padding: 5.5rem max(1.5rem, calc((100% - 1320px) / 2));
  }

  @media (max-width: 767.98px) {
    .qam-why,
    .qam-objects,
    .qam-products,
    .qam-reviews,
    .qam-letter {
      padding: 3rem 1.5rem;
    }
  }
  ```

- [ ] **Step 6: Commit all color-blocking and contrast changes**
  ```bash
  git add index.php css/custom.css
  git commit -m "style: implement alternating section backgrounds, higher contrast text, and review avatars"
  ```

---

## 6. Verification Plan

### 6.1 Manual Verification Commands
- Check page on local server: `http://localhost:8000` (or local dev environment).
- Open Chrome DevTools and verify:
  1. No JS console errors when page loads and scrolls.
  2. Sticky header class `.header-scrolled` triggers at correct scroll depth (> 80px) and smoothly collapses row height.
  3. Bestseller conveyor loop runs smoothly and pauses on mouse hover.
  4. Product grid aligns identical heights.
  5. Check mobile responsive widths at `375px` to verify no horizontal scrollbars.
