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
