<?php
/**
 * Standard Shop All product card.
 *
 * Expected variables:
 *   $product             associative array with product data
 *   $productCardVariant  retained for caller compatibility; Shop All uses standard
 *   $cardIndex           integer index within the chapter grid
 *   $productCardColClass optional column class (default "col")
 */
$productCardVariant  = $productCardVariant ?? 'standard';
$cardIndex           = $cardIndex ?? 0;
$productCardColClass = $productCardColClass ?? 'col';

$pid       = htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8');
$pname     = htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');
$pprice    = htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8');
$pimage    = htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8');
$prating   = htmlspecialchars($product['rating'] ?? '0', ENT_QUOTES, 'UTF-8');
$ptype     = htmlspecialchars($product['type'] ?? '', ENT_QUOTES, 'UTF-8');
$pcategory = htmlspecialchars($product['category'] ?? '', ENT_QUOTES, 'UTF-8');
$isBest    = !empty($product['isBestSeller']);
$isNew     = !empty($product['isNewArrival']);
$isSale    = !empty($product['onSale']);
$originalPrice = (float) ($product['originalPrice'] ?? $product['price']);
?>

<div class="<?php echo htmlspecialchars($productCardColClass, ENT_QUOTES, 'UTF-8'); ?> product-card-col qam-standard-card">
  <article class="product-card product-art-shell h-100">
    <div class="product-art-core group">
      <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="product-media-link">
        <img
          src="<?php echo $pimage; ?>"
          alt="<?php echo $pname; ?>"
          width="480"
          height="600"
          loading="lazy"
        />
      </a>

      <div class="qam-product-badges" aria-label="Product highlights">
        <?php if ($isBest): ?>
          <span class="qam-badge qam-badge-best">Best Seller</span>
        <?php endif; ?>
        <?php if ($isNew): ?>
          <span class="qam-badge qam-badge-new">New</span>
        <?php endif; ?>
        <?php if ($isSale): ?>
          <span class="qam-badge qam-badge-sale">On Sale</span>
        <?php endif; ?>
        <?php if ((float)($product['rating'] ?? 0) > 0): ?>
          <span class="qam-badge qam-badge-rating"><i class="fa-solid fa-star" aria-hidden="true"></i> <?php echo $prating; ?></span>
        <?php endif; ?>
      </div>

      <button
        type="button"
        data-wishlist-id="<?php echo $pid; ?>"
        data-action="toggle-wish"
        data-id="<?php echo $pid; ?>"
        data-name="<?php echo $pname; ?>"
        data-price="<?php echo $pprice; ?>"
        data-image="<?php echo $pimage; ?>"
        class="wishlist-btn product-icon-btn"
        aria-label="Add <?php echo $pname; ?> to wishlist"
      >
        <i class="fa-regular fa-heart" aria-hidden="true"></i>
      </button>
    </div>

    <button
      type="button"
      data-action="add-cart"
      data-id="<?php echo $pid; ?>"
      data-name="<?php echo $pname; ?>"
      data-price="<?php echo $pprice; ?>"
      data-image="<?php echo $pimage; ?>"
      class="btn-premium product-cart-btn product-card-cart-action w-100"
    >
      Add to Cart
    </button>

    <div class="product-copy-block">
      <p class="product-category-label"><?php echo $pcategory; ?> / <?php echo $ptype; ?></p>
      <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="product-name">
        <?php echo $pname; ?>
      </a>
      <?php if ($isSale): ?>
        <span class="product-price product-price-sale"><span class="visually-hidden">Sale price </span>$<?php echo number_format((float)$product['price'], 2); ?></span>
        <del class="product-original-price"><span class="visually-hidden">Regular price </span>$<?php echo number_format($originalPrice, 2); ?></del>
      <?php else: ?>
        <span class="product-price">$<?php echo number_format((float)$product['price'], 2); ?></span>
      <?php endif; ?>
    </div>
  </article>
</div>

<?php unset($productCardVariant, $cardIndex, $productCardColClass); ?>
