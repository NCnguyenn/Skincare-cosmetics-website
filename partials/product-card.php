<?php
/**
 * Product Card Partial — supports 'standard' and 'feature' variants.
 *
 * Expected variables:
 *   $product             — associative array with product data
 *   $productCardVariant  — 'standard' (default) or 'feature'
 *   $cardIndex           — integer index within the chapter grid (default 0)
 *   $productCardColClass — optional col class for legacy callers (default 'col')
 */
$productCardVariant  = $productCardVariant ?? 'standard';
$cardIndex           = $cardIndex ?? 0;
$productCardColClass = $productCardColClass ?? 'col';

$isFeature = ($productCardVariant === 'feature');

// Common escaped values
$pid         = htmlspecialchars($product['id']);
$pname       = htmlspecialchars($product['name']);
$pprice      = htmlspecialchars($product['price']);
$pimage      = htmlspecialchars($product['image']);
$pdesc       = htmlspecialchars($product['description'] ?? '');
$prating     = htmlspecialchars($product['rating'] ?? '0');
$previews    = htmlspecialchars($product['reviews'] ?? '0');
$ptype       = htmlspecialchars($product['type'] ?? '');
$pskinType   = htmlspecialchars($product['skinType'] ?? '');
$pcategory   = htmlspecialchars($product['category'] ?? '');
$isBest      = !empty($product['isBestSeller']);
$isNew       = !empty($product['isNewArrival']);

// Quick-view data attributes (shared by both variants)
$qvAttrs = <<<HTML
data-quick-view-product
data-product-id="{$pid}"
data-product-name="{$pname}"
data-product-price="{$pprice}"
data-product-image="{$pimage}"
data-product-description="{$pdesc}"
data-product-rating="{$prating}"
data-product-reviews="{$previews}"
data-product-type="{$ptype}"
data-product-skin-type="{$pskinType}"
HTML;
?>

<?php if ($isFeature): ?>
<!-- ═══ FEATURE CARD ═══ -->
<div class="qam-feature-card">
  <article class="qam-feature-card-inner">
    <div class="qam-feature-card-media">
      <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-feature-card-image-link">
        <img
          src="<?php echo $pimage; ?>"
          alt="<?php echo $pname; ?>"
          width="640"
          height="512"
          loading="lazy"
        />
      </a>

      <!-- Badges -->
      <div class="qam-product-badges">
        <?php if ($isBest): ?>
          <span class="qam-badge qam-badge-best">Best Seller</span>
        <?php endif; ?>
        <?php if ($isNew): ?>
          <span class="qam-badge qam-badge-new">New</span>
        <?php endif; ?>
      </div>
    </div>

    <div class="qam-feature-card-copy">
      <p class="qam-feature-card-note"><?php echo $pdesc; ?></p>

      <div class="qam-feature-card-meta">
        <span class="qam-feature-card-rating">
          <i class="fa-solid fa-star"></i> <?php echo $prating; ?>
          <span class="qam-feature-card-reviews">(<?php echo $previews; ?> reviews)</span>
        </span>
        <?php if ($pskinType): ?>
          <span class="qam-feature-card-skin-type"><?php echo $pskinType; ?></span>
        <?php endif; ?>
        <?php if ($ptype): ?>
          <span class="qam-feature-card-type"><?php echo $ptype; ?></span>
        <?php endif; ?>
      </div>

      <h3 class="qam-feature-card-name">
        <a href="product.php?id=<?php echo urlencode($product['id']); ?>"><?php echo $pname; ?></a>
      </h3>

      <span class="qam-feature-card-price">$<?php echo number_format($product['price'], 2); ?></span>

      <div class="qam-feature-card-actions">
        <button
          data-action="add-cart"
          data-id="<?php echo $pid; ?>"
          data-name="<?php echo $pname; ?>"
          data-price="<?php echo $pprice; ?>"
          data-image="<?php echo $pimage; ?>"
          class="qam-btn qam-btn-primary"
        >
          Add to Cart
        </button>

        <button
          class="qam-btn qam-btn-secondary qam-quick-view-trigger"
          <?php echo $qvAttrs; ?>
          aria-label="Quick view <?php echo $pname; ?>"
        >
          <i class="fa-regular fa-eye"></i> Quick View
        </button>

        <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-feature-card-details-link">
          View Full Details &rarr;
        </a>
      </div>
    </div>
  </article>
</div>

<?php else: ?>
<!-- ═══ STANDARD CARD ═══ -->
<div class="<?php echo htmlspecialchars($productCardColClass, ENT_QUOTES, 'UTF-8'); ?> product-card-col qam-standard-card">
  <article class="product-card product-art-shell h-100">
    <div class="product-art-core group">
      <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="product-media-link">
        <img
          src="<?php echo $pimage; ?>"
          alt="<?php echo $pname; ?>"
          width="360"
          height="450"
          loading="lazy"
        />
      </a>

      <!-- Badges -->
      <div class="qam-product-badges">
        <?php if ($isBest): ?>
          <span class="qam-badge qam-badge-best">Best Seller</span>
        <?php endif; ?>
        <?php if ($isNew): ?>
          <span class="qam-badge qam-badge-new">New</span>
        <?php endif; ?>
        <?php if ((float)$product['rating'] > 0): ?>
          <span class="qam-badge qam-badge-rating"><i class="fa-solid fa-star"></i> <?php echo $prating; ?></span>
        <?php endif; ?>
      </div>

      <!-- Wishlist -->
      <button
        data-wishlist-id="<?php echo $pid; ?>"
        data-action="toggle-wish"
        data-id="<?php echo $pid; ?>"
        data-name="<?php echo $pname; ?>"
        data-price="<?php echo $pprice; ?>"
        data-image="<?php echo $pimage; ?>"
        class="wishlist-btn product-icon-btn group-hover-opacity"
        aria-label="Add <?php echo $pname; ?> to wishlist"
      >
        <i class="fa-regular fa-heart"></i>
      </button>

      <!-- Quick View Trigger -->
      <button
        class="qam-quick-view-trigger product-icon-btn qam-qv-eye"
        <?php echo $qvAttrs; ?>
        aria-label="Quick view <?php echo $pname; ?>"
      >
        <i class="fa-regular fa-eye"></i>
      </button>

      <!-- Add to Cart slide-up -->
      <div class="cart-hover-btn">
        <button
          data-action="add-cart"
          data-id="<?php echo $pid; ?>"
          data-name="<?php echo $pname; ?>"
          data-price="<?php echo $pprice; ?>"
          data-image="<?php echo $pimage; ?>"
          class="btn-premium product-cart-btn w-100"
        >
          Add to Cart
        </button>
      </div>
    </div>

    <div class="product-copy-block">
      <p class="product-category-label"><?php echo $pcategory; ?> / <?php echo $ptype; ?></p>
      <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="product-name">
        <?php echo $pname; ?>
      </a>
      <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
    </div>
  </article>
</div>
<?php endif; ?>

<?php unset($productCardVariant, $cardIndex, $productCardColClass); ?>
