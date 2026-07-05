<?php
$productCardColClass = $productCardColClass ?? 'col';
?>

<div class="<?php echo htmlspecialchars($productCardColClass, ENT_QUOTES, 'UTF-8'); ?> product-card-col">
  <article class="product-card product-art-shell h-100">
    <div class="product-art-core group">
      <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="product-media-link">
        <img
          src="<?php echo htmlspecialchars($product['image']); ?>"
          alt="<?php echo htmlspecialchars($product['name']); ?>"
          width="360"
          height="450"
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
        class="wishlist-btn product-icon-btn group-hover-opacity"
        aria-label="Add <?php echo htmlspecialchars($product['name']); ?> to wishlist"
      >
        <i class="fa-regular fa-heart"></i>
      </button>

      <div class="cart-hover-btn">
        <button
          data-action="add-cart"
          data-id="<?php echo htmlspecialchars($product['id']); ?>"
          data-name="<?php echo htmlspecialchars($product['name']); ?>"
          data-price="<?php echo htmlspecialchars($product['price']); ?>"
          data-image="<?php echo htmlspecialchars($product['image']); ?>"
          class="btn-premium product-cart-btn w-100"
        >
          Add to Cart
        </button>
      </div>
    </div>

    <div class="product-copy-block">
      <p class="product-category-label"><?php echo htmlspecialchars($product['category']); ?></p>
      <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="product-name">
        <?php echo htmlspecialchars($product['name']); ?>
      </a>
      <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
    </div>
  </article>
</div>

<?php unset($productCardColClass); ?>
