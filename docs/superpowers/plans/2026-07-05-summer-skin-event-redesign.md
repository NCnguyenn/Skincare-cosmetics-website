# Summer Skin Event Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Redesign the Summer Skin Event block on the Lumenora homepage to transition from a generic, basic discount display to a professional, high-end skincare magazine spread layout.

**Architecture:** Maintain PHP ecommerce behavior in `index.php` while replacing the static cover image `objects-of-light.png` with a premium generated summer still-life photo. Modify HTML structure and CSS variables/classes in `css/custom.css` to build an elegant typographic overlay, reposition the discount badge next to product metadata as a refined clay-colored tag, and highlight discount pricing with terracotta coloring.

**Tech Stack:** PHP 8.3 via Laragon, custom CSS, standard PHP tests, and image generation.

## Global Constraints

- The design style must remain as a quiet, luxury art cosmetics magazine.
- Do not break the PHP homepage test suite contract in `scripts/test_homepage_editorial.php`.
- Cart and wishlist button functions must remain functional (preserving `data-action` hooks).
- Avoid readable third-party brand text in the generated images.

---

### Task 1: Generate Summer Skin Event Still-life Asset

**Files:**
- Create/Overwrite: `images/Editorial/objects-of-light.png`

**Interfaces:**
- Produces: A premium still-life image at `images/Editorial/objects-of-light.png` referenced by `index.php` and verified by `scripts/test_homepage_editorial.php`.

- [ ] **Step 1: Generate the new editorial image**
  Use the image generation tool to produce a beautiful summer still life.
  *   **Prompt**: "An artistic editorial photograph of skincare products, high-end design. A minimal luxury dropper bottle, a mist spray bottle, and a moisturizer jar, placed on a rough travertine stone block. Soft, warm golden hour sunlight casting beautiful long shadows of tropical palm leaves on a beige plaster wall behind them. In the foreground, subtle water ripples reflecting the light, creating a sparkling summer feel. Pure aesthetics, premium, clean look, professional skincare advertisement, Kinfolk style, warm muted tones, no text, no logos."
  *   **Image Name**: `objects_of_light`

- [ ] **Step 2: Save and overwrite the existing image**
  Ensure the generated image is saved exactly to `d:\laragon\www\Lumenora\images\Editorial\objects-of-light.png` (using overwrite = true).

- [ ] **Step 3: Run the contract tests**
  Run: `php scripts/test_homepage_editorial.php`
  Expected: PASS (checks that `images/Editorial/objects-of-light.png` exists and is referenced correctly).

---

### Task 2: Implement Summer Skin Event HTML Markup and Overlay

**Files:**
- Modify: `index.php:174-244`

**Interfaces:**
- Consumes: Product details array (`$saleProducts`), discount values, and the new still-life image path.
- Produces: Revised HTML structure with overlay text and updated product card layout.

- [ ] **Step 1: Edit the main container markup**
  Replace lines 174-244 in `index.php` to:
  1. Add `.qam-still-life-overlay` container inside the `<figure class="qam-still-life reveal">` block.
  2. Remove the old absolute-positioned `<span>Save ...%</span>` from the product anchor `<a>` class `.qam-sale-image`.
  3. Insert `<span class="qam-sale-badge">— <?php echo htmlspecialchars((string) $saleDetail['discount']); ?>% Off</span>` inside the product meta header `<span>` (next to the number and label).

  ```html
  <div class="qam-object-grid">
    <figure class="qam-still-life reveal">
      <div class="qam-still-life-wrapper">
        <img
          src="images/Editorial/objects-of-light.png"
          alt="Minimal Lumenora skincare objects arranged on stone and silk"
          width="2048"
          height="1365"
          loading="lazy"
        />
        <div class="qam-still-life-overlay">
          <span class="qam-overlay-kicker">The Summer Edit</span>
          <h3 class="qam-overlay-title">Selected Essentials</h3>
          <p class="qam-overlay-sub">Up to 20% Off</p>
        </div>
      </div>
      <figcaption>Summer textures: water-light cleansing, cooling hydration, and daily protection.</figcaption>
    </figure>

    <div class="qam-sale-stack reveal-stagger">
      <?php foreach ($saleProducts as $index => $product): ?>
        <?php
          $saleDetail = qamSaleDetail($product, $saleDetails);
          $salePrice = qamSalePrice($product, $saleDetails);
        ?>
        <article class="qam-sale-card reveal">
          <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-sale-image">
            <img
              src="<?php echo htmlspecialchars($product['image']); ?>"
              alt="<?php echo htmlspecialchars($product['name']); ?>"
              width="420"
              height="520"
              loading="lazy"
            />
          </a>

          <div class="qam-product-copy">
            <span>
              <?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?> / <?php echo htmlspecialchars($saleDetail['label']); ?>
              <span class="qam-sale-badge">— <?php echo htmlspecialchars((string) $saleDetail['discount']); ?>% Off</span>
            </span>
            <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-product-name">
              <?php echo htmlspecialchars($product['name']); ?>
            </a>
            <p><?php echo htmlspecialchars(qamProductNote($product, $productNotes)); ?></p>
            <div class="qam-sale-price">
              <strong>$<?php echo number_format($salePrice, 2); ?></strong>
              <del>$<?php echo number_format((float) $product['price'], 2); ?></del>
            </div>
            <div class="qam-product-actions">
              <button
                data-action="add-cart"
                data-id="<?php echo htmlspecialchars($product['id']); ?>"
                data-name="<?php echo htmlspecialchars($product['name']); ?>"
                data-price="<?php echo htmlspecialchars((string) $salePrice); ?>"
                data-image="<?php echo htmlspecialchars($product['image']); ?>"
                class="qam-text-button"
                type="button"
              >
                Add
              </button>
              <button
                data-wishlist-id="<?php echo htmlspecialchars($product['id']); ?>"
                data-action="toggle-wish"
                data-id="<?php echo htmlspecialchars($product['id']); ?>"
                data-name="<?php echo htmlspecialchars($product['name']); ?>"
                data-price="<?php echo htmlspecialchars((string) $salePrice); ?>"
                data-image="<?php echo htmlspecialchars($product['image']); ?>"
                class="qam-icon-button wishlist-btn"
                type="button"
                aria-label="Add <?php echo htmlspecialchars($product['name']); ?> to wishlist"
              >
                <i class="fa-regular fa-heart"></i>
              </button>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
  ```

- [ ] **Step 2: Run contract test**
  Run: `php scripts/test_homepage_editorial.php`
  Expected: PASS

---

### Task 3: Redesign CSS Styles for Summer Skin Event

**Files:**
- Modify: `css/custom.css` (around lines 2748-2826 and 2896-2915)

**Interfaces:**
- Consumes: Revised classes in `index.php`.
- Produces: Highly aesthetic layout styling for overlays, refined badges, and responsive adjustments.

- [ ] **Step 1: Style the image overlay**
  Define styles for `.qam-still-life-wrapper`, `.qam-still-life-overlay`, `.qam-overlay-kicker`, `.qam-overlay-title`, and `.qam-overlay-sub`.
  ```css
  .qam-still-life-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 4px;
  }
  
  .qam-still-life-overlay {
    position: absolute;
    bottom: 2rem;
    left: 2rem;
    right: 2rem;
    z-index: 10;
    padding: 2rem;
    background: rgba(251, 247, 239, 0.9);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(23, 20, 17, 0.08);
    border-radius: 2px;
    opacity: 0;
    transform: translateY(15px);
    transition: opacity var(--dur-slow) var(--ease-spring), transform var(--dur-slow) var(--ease-spring);
  }
  
  .qam-still-life-wrapper:hover .qam-still-life-overlay,
  .qam-still-life-overlay.revealed { /* support reveal class or standard hover */
    opacity: 1;
    transform: translateY(0);
  }
  
  /* Initial load visual or auto reveal */
  .qam-still-life-overlay {
    opacity: 0.95;
    transform: translateY(0);
  }
  
  .qam-overlay-kicker {
    display: block;
    font-family: var(--font-body);
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--qam-muted);
    margin-bottom: 0.5rem;
  }
  
  .qam-overlay-title {
    margin: 0;
    font-family: var(--font-display);
    font-size: 2.2rem;
    font-weight: 400;
    line-height: 1.1;
    color: var(--qam-ink);
  }
  
  .qam-overlay-sub {
    margin: 0.5rem 0 0;
    font-family: var(--font-display);
    font-size: 1.25rem;
    font-style: italic;
    color: var(--qam-clay);
  }
  ```

- [ ] **Step 2: Style the refined sale badges**
  Replace old `.qam-sale-image span` style (or clean it up) and add:
  ```css
  .qam-sale-badge {
    color: var(--qam-clay) !important;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin-left: 0.5rem;
  }
  ```

- [ ] **Step 3: Enhance the sale prices**
  Highlight the sale price using the brand terracotta color.
  ```css
  .qam-sale-price strong {
    color: var(--qam-clay);
    font-size: 1.15rem;
    font-weight: 700;
  }
  
  .qam-sale-price del {
    color: var(--qam-muted);
    font-size: 0.85rem;
    margin-left: 0.2rem;
  }
  ```

- [ ] **Step 4: Verify test passes**
  Run: `php scripts/test_homepage_editorial.php`
  Expected: PASS

- [ ] **Step 5: Visual Check and refinement**
  Confirm formatting remains pristine and fully responsive.
