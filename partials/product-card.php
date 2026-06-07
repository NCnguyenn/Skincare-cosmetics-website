<div class="col tilt-wrapper d-flex flex-column text-sm reveal">
  <div class="tilt-card position-relative bg-white overflow-hidden border border-charcoal-10" style="aspect-ratio: 4/5; margin-bottom: 1rem;">
    <a href="product.php?id=<?php echo $product['id']; ?>">
      <img 
        src="<?php echo htmlspecialchars($product['image']); ?>" 
        alt="<?php echo htmlspecialchars($product['name']); ?>" 
        width="300"
        height="375"
        loading="lazy"
        class="w-100 h-100 object-fit-cover transition-transform duration-700" 
        style="transition: transform 0.7s ease;"
        onmouseover="this.style.transform='scale(1.05)'"
        onmouseout="this.style.transform='scale(1)'"
      />
    </a>
    
    <!-- Wishlist action overlay -->
    <button 
      data-wishlist-id="<?php echo $product['id']; ?>"
      data-action="toggle-wish"
      data-id="<?php echo htmlspecialchars($product['id']); ?>"
      data-name="<?php echo htmlspecialchars($product['name']); ?>"
      data-price="<?php echo htmlspecialchars($product['price']); ?>"
      data-image="<?php echo htmlspecialchars($product['image']); ?>"
      class="wishlist-btn group-hover-opacity position-absolute top-0 end-0 m-3 p-2 bg-white rounded-circle shadow-sm border-0 z-3 text-charcoal"
      style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"
    >
      <i class="fa-regular fa-heart" style="font-size: 14px;"></i>
    </button>
    
    <!-- Hover Add to Cart Button -->
    <div class="cart-hover-btn">
      <button 
        data-action="add-cart"
        data-id="<?php echo htmlspecialchars($product['id']); ?>"
        data-name="<?php echo htmlspecialchars($product['name']); ?>"
        data-price="<?php echo htmlspecialchars($product['price']); ?>"
        data-image="<?php echo htmlspecialchars($product['image']); ?>"
        class="btn-premium w-100 py-3"
      >
        Add to Cart
      </button>
    </div>
  </div>
  
  <div class="d-flex flex-column flex-grow-1 text-center">
    <p class="text-charcoal-50 text-uppercase tracking-widest fw-bold mb-1" style="font-size: 11px; letter-spacing: 0.15em !important;"><?php echo htmlspecialchars($product['category']); ?></p>
    <a href="product.php?id=<?php echo $product['id']; ?>" class="font-serif text-charcoal text-decoration-none mb-1 fs-5" style="line-height: 1.25;">
      <?php echo htmlspecialchars($product['name']); ?>
    </a>
    <span class="fw-semibold text-charcoal text-xs mt-1" style="font-size: 13px;">$<?php echo number_format($product['price'], 2); ?></span>
  </div>
</div>
