<?php
/**
 * Quiet Issue unified product card — single system for Shop, Wishlist, Related.
 *
 * Expected variables:
 *   $product             associative array with product data
 *   $productCardVariant  retained for caller compatibility
 *   $cardIndex           integer index within the grid
 *   $productCardColClass optional column class (default "col")
 */
$productCardVariant  = $productCardVariant ?? 'standard';
$cardIndex           = $cardIndex ?? 0;
$productCardColClass = $productCardColClass ?? 'col';

$pid       = htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8');
$pname     = htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');
$pprice    = htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8');
$pimage    = htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8');
$prating   = (float) ($product['rating'] ?? 0);
$previews  = (int) ($product['reviews'] ?? 0);
$ptype     = htmlspecialchars($product['type'] ?? '', ENT_QUOTES, 'UTF-8');
$pcategory = htmlspecialchars($product['category'] ?? '', ENT_QUOTES, 'UTF-8');
$isBest    = !empty($product['isBestSeller']);
$isNew     = !empty($product['isNewArrival']);
$isSale    = !empty($product['onSale']);
$originalPrice = (float) ($product['originalPrice'] ?? $product['price']);
$salePrice = (float) ($product['price'] ?? 0);
$showRating = $prating >= 4.5 && $previews >= 20;

/* Badge priority: Sale → New → Best (max one) */
$badgeLabel = '';
$badgeClass = '';
if ($isSale) {
    $badgeLabel = 'On Sale';
    $badgeClass = 'qi-badge-sale';
} elseif ($isNew) {
    $badgeLabel = 'New';
    $badgeClass = 'qi-badge-new';
} elseif ($isBest) {
    $badgeLabel = 'Best';
    $badgeClass = 'qi-badge-best';
}

$discountPct = 0;
if ($isSale && $originalPrice > $salePrice && $salePrice > 0) {
    $discountPct = (int) round((1 - ($salePrice / $originalPrice)) * 100);
}
?>

<div class="<?php echo htmlspecialchars($productCardColClass, ENT_QUOTES, 'UTF-8'); ?> product-card-col qam-standard-card qi-card-col">
  <article class="product-card product-art-shell qi-card h-100">
    <div class="product-art-core qi-card-media group">
      <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="product-media-link">
        <img
          src="<?php echo $pimage; ?>"
          alt="<?php echo $pname; ?>"
          width="480"
          height="600"
          loading="lazy"
        />
      </a>

      <?php if ($badgeLabel !== ''): ?>
        <div class="qi-card-badges" aria-label="Product highlight">
          <span class="qi-badge <?php echo $badgeClass; ?>"><?php echo $badgeLabel; ?></span>
        </div>
      <?php endif; ?>

      <button
        type="button"
        data-wishlist-id="<?php echo $pid; ?>"
        data-action="toggle-wish"
        data-id="<?php echo $pid; ?>"
        data-name="<?php echo $pname; ?>"
        data-price="<?php echo $pprice; ?>"
        data-image="<?php echo $pimage; ?>"
        class="wishlist-btn product-icon-btn qi-wish-btn"
        aria-label="Add <?php echo $pname; ?> to wishlist"
      >
        <i class="fa-regular fa-heart" aria-hidden="true"></i>
      </button>
    </div>

    <div class="product-copy-block qi-card-info">
      <p class="product-category-label qi-card-eyebrow"><?php echo $pcategory; ?><?php echo ($pcategory && $ptype) ? ' · ' : ''; ?><?php echo $ptype; ?></p>

      <?php if ($showRating): ?>
        <div class="qi-card-rating" aria-label="<?php echo number_format($prating, 1); ?> out of 5 from <?php echo $previews; ?> reviews">
          <span class="qi-stars" aria-hidden="true">★★★★★</span>
          <span class="qi-rating-text"><?php echo number_format($prating, 1); ?> (<?php echo $previews; ?>)</span>
        </div>
      <?php endif; ?>

      <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="product-name qi-card-title">
        <?php echo $pname; ?>
      </a>

      <div class="qi-card-price">
        <?php if ($isSale && $originalPrice > $salePrice): ?>
          <strong class="product-price product-price-sale">$<?php echo number_format($salePrice, 2); ?></strong>
          <del class="product-original-price">$<?php echo number_format($originalPrice, 2); ?></del>
          <?php if ($discountPct > 0): ?>
            <span class="qi-card-save">−<?php echo $discountPct; ?>%</span>
          <?php endif; ?>
        <?php else: ?>
          <strong class="product-price">$<?php echo number_format($salePrice > 0 ? $salePrice : $originalPrice, 2); ?></strong>
        <?php endif; ?>
      </div>
    </div>

    <button
      type="button"
      data-action="add-cart"
      data-id="<?php echo $pid; ?>"
      data-name="<?php echo $pname; ?>"
      data-price="<?php echo $pprice; ?>"
      data-image="<?php echo $pimage; ?>"
      class="btn-premium product-cart-btn product-card-cart-action qi-card-atc w-100"
    >
      Add to Cart
    </button>
  </article>
</div>

<?php unset($productCardVariant, $cardIndex, $productCardColClass); ?>
