<?php
require_once 'db.php';

$product_id = isset($_GET['id']) ? $_GET['id'] : '';
$product = getProductById($product_id);

// If product not found, default to first product or redirect
if (!$product) {
    header("Location: shop.php");
    exit();
}

require_once 'header.php';

// Cross-sell items using Jaccard Similarity recommendations
$cross_sell_items = getRecommendedProducts($product, 4);

// Stock check logic
$stock = isset($product['stock']) ? intval($product['stock']) : 0;
$is_on_sale = !empty($product['onSale']);
$original_price = (float) ($product['originalPrice'] ?? $product['price']);
if ($stock > 5) {
    $stock_badge = '<span class="badge bg-success-subtle text-success border border-success px-2 py-1 text-uppercase tracking-wider fw-bold text-xxs d-inline-flex align-items-center gap-1" style="font-size: 10px;"><i class="fa-solid fa-circle-check" style="font-size: 10px;"></i> In Stock</span>';
} elseif ($stock > 0) {
    $stock_badge = '<span class="badge bg-warning-subtle text-warning border border-warning px-2 py-1 text-uppercase tracking-wider fw-bold text-xxs d-inline-flex align-items-center gap-1" style="font-size: 10px;"><i class="fa-solid fa-circle-exclamation" style="font-size: 10px;"></i> Low Stock (' . $stock . ' left)</span>';
} else {
    $stock_badge = '<span class="badge bg-danger-subtle text-danger border border-danger px-2 py-1 text-uppercase tracking-wider fw-bold text-xxs d-inline-flex align-items-center gap-1" style="font-size: 10px;"><i class="fa-solid fa-circle-xmark" style="font-size: 10px;"></i> Out of Stock</span>';
}
?>


<div class="w-100">
  <!-- Breadcrumb -->
  <?php
  $breadcrumbs = [
      ['label' => 'Home', 'url' => 'index.php'],
      ['label' => 'Shop All', 'url' => 'shop.php'],
      ['label' => $product['name'] ?? 'Product']
  ];
  require __DIR__ . '/partials/breadcrumb.php';
  ?>

  <div class="container-xxl px-4 py-5">
    <div class="row g-5 mb-5 align-items-start">
      
      <!-- Left: Product Media Gallery -->
      <div class="col-12 col-lg-6">
        <div class="bg-white shadow-sm overflow-hidden mb-3 border border-charcoal-10" style="aspect-ratio: 1/1;">
          <img id="mainProductImage" src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" width="600" height="600" class="w-100 h-100 object-fit-cover" style="cursor: zoom-in; transition: transform 0.3s ease;" onclick="openLightbox()" />
        </div>
        <!-- Thumbnails -->
        <div class="d-flex gap-3 overflow-x-auto pb-2 hide-scrollbar">
          <?php foreach ($product['gallery'] as $index => $imgUrl): ?>
            <button class="btn p-0 border-2 rounded-0 overflow-hidden <?php echo ($index === 0) ? 'border-primary-custom' : 'border-transparent opacity-50'; ?>" 
                    style="width: 80px; height: 80px; transition: all 0.3s ease; opacity: <?php echo ($index === 0) ? '1' : '0.5'; ?>;" 
                    onclick="switchGalleryImage('<?php echo htmlspecialchars($imgUrl); ?>', <?php echo $index; ?>)"
                    data-gallery-thumb="<?php echo $index; ?>"
                    aria-label="View product gallery image <?php echo $index + 1; ?>">
              <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="<?php echo htmlspecialchars($product['name']); ?> gallery image <?php echo $index + 1; ?>" width="80" height="80" loading="lazy" class="w-100 h-100 object-fit-cover" />
            </button>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Right: Product Info -->
      <div class="col-12 col-lg-6 d-flex flex-column pt-2">
        <div class="text-xs text-uppercase font-bold tracking-widest text-charcoal-60 mb-2"><?php echo htmlspecialchars($product['brand']); ?></div>
        <h1 class="font-serif text-charcoal mb-3" style="font-size: clamp(2rem, 4vw, 2.8rem); line-height: 1.2;"><?php echo htmlspecialchars($product['name']); ?></h1>
        
        <div class="d-flex align-items-center gap-3 mb-4">
          <div class="d-flex text-charcoal gap-1">
            <?php 
            $rating = floor($product['rating']);
            for ($i = 0; $i < 5; $i++): 
            ?>
              <i class="<?php echo ($i < $rating) ? 'fa-solid' : 'fa-regular'; ?> fa-star <?php echo ($i < $rating) ? 'text-secondary-custom' : 'text-charcoal text-opacity-25'; ?>" style="font-size: 14px;"></i>
            <?php endfor; ?>
          </div>
          <span class="text-xs text-uppercase tracking-widest text-charcoal-60 fw-bold"><?php echo $product['rating']; ?> (<?php echo $product['reviews']; ?> reviews)</span>
        </div>

        <div class="d-flex align-items-center gap-3 mb-4 product-detail-price-row">
          <div class="fs-3 font-serif text-charcoal mb-0 product-detail-price">
            <?php if ($is_on_sale): ?>
              <span class="product-price-sale"><span class="visually-hidden">Sale price </span>$<?php echo number_format($product['price'], 2); ?></span>
              <del class="product-original-price"><span class="visually-hidden">Regular price </span>$<?php echo number_format($original_price, 2); ?></del>
            <?php else: ?>
              $<?php echo number_format($product['price'], 2); ?>
            <?php endif; ?>
          </div>
          <?php if ($is_on_sale): ?>
            <span class="qam-sale-badge">On Sale</span>
          <?php endif; ?>
          <?php echo $stock_badge; ?>
        </div>
        
        <p class="text-charcoal-70 mb-4" style="font-size: 14px; line-height: 1.6; max-width: 500px;">
          <?php echo htmlspecialchars($product['description']); ?>
        </p>

        <div class="border-bottom border-charcoal-10 mb-4"></div>

        <!-- Quantity Selector & CTAs -->
        <div class="d-flex flex-column flex-sm-row gap-3 mb-4">
          <div class="d-flex align-items-center border border-charcoal-20 bg-transparent w-auto" style="max-width: 130px;">
            <button id="qtyMinus" class="btn border-0 py-2 px-3 text-secondary-custom shadow-none" aria-label="Decrease quantity" <?php echo ($stock === 0) ? 'disabled' : ''; ?>>
              <i class="fa-solid fa-minus" style="font-size: 12px;"></i>
            </button>
            <div id="qtyDisplay" class="flex-grow-1 text-center text-xs fw-bold"><?php echo ($stock === 0) ? '0' : '1'; ?></div>
            <button id="qtyPlus" class="btn border-0 py-2 px-3 text-secondary-custom shadow-none" aria-label="Increase quantity" <?php echo ($stock === 0) ? 'disabled' : ''; ?>>
              <i class="fa-solid fa-plus" style="font-size: 12px;"></i>
            </button>
          </div>

          <button 
            id="addToCartBtn"
            class="btn-premium flex-grow-1 px-4 py-3 d-flex align-items-center justify-content-center gap-2"
            <?php echo ($stock === 0) ? 'disabled style="opacity: 0.6; cursor: not-allowed;"' : ''; ?>
          >
            <i class="fa-solid fa-bag-shopping"></i>
            Add to Cart — $<span id="btnTotal"><?php echo ($stock === 0) ? '0.00' : number_format($product['price'], 2); ?></span>
          </button>

          <button 
            data-wishlist-id="<?php echo $product['id']; ?>"
            data-action="toggle-wish"
            data-id="<?php echo htmlspecialchars($product['id']); ?>"
            data-name="<?php echo htmlspecialchars($product['name']); ?>"
            data-price="<?php echo htmlspecialchars($product['price']); ?>"
            data-image="<?php echo htmlspecialchars($product['image']); ?>"
            class="wishlist-btn btn border border-charcoal-20 text-charcoal px-3 py-3 d-flex align-items-center justify-content-center bg-transparent rounded-0"
            style="width: 48px; transition: all 0.3s ease;"
          >
            <i class="fa-regular fa-heart" style="font-size: 16px;"></i>
          </button>
        </div>
        
        <div class="text-xs text-uppercase tracking-widest text-charcoal-60 d-flex flex-column gap-2 mb-4">
          <p class="mb-0"><span class="fw-bold text-charcoal">Formulated for:</span> <?php echo htmlspecialchars($product['skinType']); ?></p>
          <p class="mb-0"><span class="fw-bold text-charcoal">Shipping:</span> Free delivery over $50</p>
        </div>

        <!-- Accordion/Tabs Block via Bootstrap 5 Native Tabs -->
        <div class="border-top border-charcoal-10">
           <ul class="nav nav-tabs border-0 justify-content-between text-center" id="productTabs" role="tablist">
             <li class="nav-item flex-fill" role="presentation">
               <button class="nav-link active rounded-0 text-uppercase tracking-wider fw-bold text-xs py-3 border-0 w-100" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc-pane" type="button" role="tab" aria-controls="desc-pane" aria-selected="true" style="font-size: 12px; letter-spacing: 0.1em; color: var(--color-charcoal);">Description</button>
             </li>
             <li class="nav-item flex-fill" role="presentation">
               <button class="nav-link rounded-0 text-uppercase tracking-wider fw-bold text-xs py-3 border-0 w-100 text-charcoal-50" id="ingredients-tab" data-bs-toggle="tab" data-bs-target="#ingredients-pane" type="button" role="tab" aria-controls="ingredients-pane" aria-selected="false" style="font-size: 12px; letter-spacing: 0.1em;">Ingredients</button>
             </li>
             <li class="nav-item flex-fill" role="presentation">
               <button class="nav-link rounded-0 text-uppercase tracking-wider fw-bold text-xs py-3 border-0 w-100 text-charcoal-50" id="usage-tab" data-bs-toggle="tab" data-bs-target="#usage-pane" type="button" role="tab" aria-controls="usage-pane" aria-selected="false" style="font-size: 12px; letter-spacing: 0.1em;">How to Use</button>
             </li>
           </ul>
           
           <div class="tab-content border-top border-bottom border-charcoal-10 mb-4" id="productTabContent">
              <div class="tab-pane fade show active py-4 text-charcoal-70" id="desc-pane" role="tabpanel" aria-labelledby="desc-tab" style="font-size: 14px; line-height: 1.6;">
                <p class="mb-4"><?php echo htmlspecialchars($product['description']); ?></p>
                <?php if (!empty($product['productDetail'])): ?>
                  <div class="product-details-specs text-xs text-uppercase tracking-wider font-bold text-charcoal-60 mt-3 pt-3 border-top border-charcoal-10">
                    <h4 class="text-charcoal mb-2" style="font-size: 11px;">Product Specifications</h4>
                    <?php echo nl2br(htmlspecialchars($product['productDetail'])); ?>
                  </div>
                <?php endif; ?>
              </div>
              <div class="tab-pane fade py-4 text-charcoal-70" id="ingredients-pane" role="tabpanel" aria-labelledby="ingredients-tab" style="font-size: 14px; line-height: 1.6;">
                <?php if (!empty($product['benefits'])): ?>
                  <?php echo nl2br(htmlspecialchars($product['benefits'])); ?>
                <?php else: ?>
                  <p>Aqua (Water), Glycerin, Butylene Glycol, Caprylic/Capric Triglyceride, Sodium Hyaluronate, Niacinamide, Centella Asiatica Extract, Tocopherol, Chamomilla Recutita (Matricaria) Flower Extract, Glycyrrhiza Glabra (Licorice) Root Extract.</p>
                <?php endif; ?>
              </div>
              <div class="tab-pane fade py-4 text-charcoal-70" id="usage-pane" role="tabpanel" aria-labelledby="usage-tab" style="font-size: 14px; line-height: 1.6;">
                <?php if (!empty($product['howToUse'])): ?>
                  <p><?php echo nl2br(htmlspecialchars($product['howToUse'])); ?></p>
                <?php else: ?>
                  <p>Apply 2-3 drops to clean, dry skin morning and evening. Gently press into face and neck until fully absorbed. Follow with moisturizer. Always use sun protection during the day.</p>
                <?php endif; ?>
              </div>
            </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Cross-selling Block -->
  <section class="bg-background border-top border-charcoal-10 py-5">
    <div class="container-xxl px-4">
      <h2 class="fs-2 font-serif text-charcoal mb-4 text-center">You May Also Like</h2>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 reveal-stagger">
         <?php foreach ($cross_sell_items as $item): ?>
            <div class="col group d-flex flex-column text-center text-sm reveal">
              <a href="product.php?id=<?php echo $item['id']; ?>" class="block relative mb-4 overflow-hidden border border-charcoal-10 bg-white" style="aspect-ratio: 4/5;">
                <img 
                  src="<?php echo $item['image']; ?>" 
                  alt="<?php echo htmlspecialchars($item['name']); ?>" 
                  width="300"
                  height="375"
                  loading="lazy"
                  class="w-100 h-100 object-fit-cover transition-transform duration-700" 
                  style="transition: transform 0.7s ease;"
                  onmouseover="this.style.transform='scale(1.05)'"
                  onmouseout="this.style.transform='scale(1)'"
                />
              </a>
              <p class="text-charcoal-50 text-uppercase tracking-widest fw-bold mb-1" style="font-size: 11px; letter-spacing: 0.15em !important;"><?php echo $item['category']; ?></p>
              <a href="product.php?id=<?php echo $item['id']; ?>" class="font-serif text-charcoal text-decoration-none hover-text-secondary-custom mb-1 fs-5" style="line-height: 1.25;"><?php echo htmlspecialchars($item['name']); ?></a>
              <?php if (!empty($item['onSale'])): ?>
                <span class="fw-semibold text-charcoal text-xs product-price-sale" style="font-size: 13px;"><span class="visually-hidden">Sale price </span>$<?php echo number_format($item['price'], 2); ?></span>
                <del class="product-original-price text-xs"><span class="visually-hidden">Regular price </span>$<?php echo number_format((float) ($item['originalPrice'] ?? $item['price']), 2); ?></del>
                <span class="qam-sale-badge qam-sale-badge-compact">On Sale</span>
              <?php else: ?>
                <span class="fw-semibold text-charcoal text-xs" style="font-size: 13px;">$<?php echo number_format($item['price'], 2); ?></span>
              <?php endif; ?>
            </div>
         <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Recently Viewed Products Section -->
  <section id="recentlyViewedSection" class="bg-background border-top border-charcoal-10 py-5 d-none">
    <div class="container-xxl px-4">
      <h2 class="fs-2 font-serif text-charcoal mb-4 text-center">Recently Viewed</h2>
      <div id="recentlyViewedCarousel" class="recently-viewed-carousel d-flex gap-4 overflow-x-auto pb-4 hide-scrollbar">
        <!-- Rendered dynamically by JS -->
      </div>
    </div>
  </section>
</div>

<!-- Fullscreen Lightbox Overlay -->
<div id="lightboxOverlay" class="lightbox-overlay" onclick="if(event.target === this) closeLightbox();" role="dialog" aria-modal="true" aria-label="Product Image Lightbox">
  <button class="lightbox-close" onclick="closeLightbox()" aria-label="Close lightbox">&times;</button>
  <button class="lightbox-nav lightbox-prev" onclick="lightboxPrev()" aria-label="Previous image">
    <i class="fa-solid fa-chevron-left"></i>
  </button>
  <div class="lightbox-content-wrapper">
    <img id="lightboxImage" src="" alt="Enlarged Product Image" width="1000" height="1000" />
  </div>
  <button class="lightbox-nav lightbox-next" onclick="lightboxNext()" aria-label="Next image">
    <i class="fa-solid fa-chevron-right"></i>
  </button>
  <div id="lightboxIndicator" class="lightbox-indicator">1 / 3</div>
</div>

<script>
const ALL_PRODUCTS = <?php echo json_encode(getProducts()); ?>;

document.addEventListener('DOMContentLoaded', () => {
    const price = <?php echo $product['price']; ?>;
    const maxQty = <?php echo $product['stock']; ?>;
    let qty = maxQty > 0 ? 1 : 0;
    
    const qtyDisplay = document.getElementById('qtyDisplay');
    const btnTotal = document.getElementById('btnTotal');
    
    // Quantity click listeners
    document.getElementById('qtyMinus').addEventListener('click', () => {
        if (qty > 1) {
            qty--;
            qtyDisplay.innerText = qty;
            btnTotal.innerText = (price * qty).toFixed(2);
        }
    });
    
    document.getElementById('qtyPlus').addEventListener('click', () => {
        if (qty < maxQty) {
            qty++;
            qtyDisplay.innerText = qty;
            btnTotal.innerText = (price * qty).toFixed(2);
        } else {
            showToast(`Only ${maxQty} items in stock!`, 'error');
        }
    });
    
    // Add to Cart click listener
    document.getElementById('addToCartBtn').addEventListener('click', () => {
        if (qty > 0) {
            addToCart(
                <?php echo json_encode($product['id']); ?>, 
                '<?php echo addslashes($product['name']); ?>', 
                price, 
                '<?php echo $product['image']; ?>', 
                qty
            );
        }
    });

    // Gallery & Lightbox Logic
    const galleryImages = <?php echo json_encode($product['gallery']); ?>;
    let currentImageIndex = 0;

    function switchGalleryImage(url, index) {
        currentImageIndex = index;
        const mainImg = document.getElementById('mainProductImage');
        if (mainImg) {
            mainImg.src = url;
        }
        
        // Update thumbnail active states
        document.querySelectorAll('[data-gallery-thumb]').forEach(btn => {
            const thumbIndex = parseInt(btn.getAttribute('data-gallery-thumb'));
            if (thumbIndex === index) {
                btn.classList.add('border-primary-custom');
                btn.classList.remove('border-transparent');
                btn.style.opacity = '1';
            } else {
                btn.classList.remove('border-primary-custom');
                btn.classList.add('border-transparent');
                btn.style.opacity = '0.5';
            }
        });
    }

    function openLightbox() {
        const lightbox = document.getElementById('lightboxOverlay');
        const lightboxImg = document.getElementById('lightboxImage');
        const indicator = document.getElementById('lightboxIndicator');
        
        if (lightbox && lightboxImg) {
            lightboxImg.src = galleryImages[currentImageIndex];
            if (indicator) {
                indicator.innerText = `${currentImageIndex + 1} / ${galleryImages.length}`;
            }
            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeLightbox() {
        const lightbox = document.getElementById('lightboxOverlay');
        if (lightbox) {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    function lightboxPrev() {
        currentImageIndex = (currentImageIndex - 1 + galleryImages.length) % galleryImages.length;
        updateLightboxContent();
    }

    // Recently Viewed Logic
    const productId = <?php echo json_encode($product['id']); ?>;
    
    // IIFE to track view in glowcare_recently_viewed
    (() => {
        let recentlyViewed = JSON.parse(localStorage.getItem('glowcare_recently_viewed') || '[]');
        recentlyViewed = recentlyViewed.filter(id => id !== productId);
        recentlyViewed.push(productId);
        if (recentlyViewed.length > 6) {
            recentlyViewed.shift();
        }
        localStorage.setItem('glowcare_recently_viewed', JSON.stringify(recentlyViewed));
    })();

    // Render recently viewed carousel if >= 2 items exist
    const recentlyViewedIds = JSON.parse(localStorage.getItem('glowcare_recently_viewed') || '[]');
    const otherRecentIds = recentlyViewedIds.filter(id => id !== productId);
    
    if (recentlyViewedIds.length >= 2 && otherRecentIds.length > 0) {
        const rvSection = document.getElementById('recentlyViewedSection');
        const rvCarousel = document.getElementById('recentlyViewedCarousel');
        if (rvSection && rvCarousel) {
            rvSection.classList.remove('d-none');
            rvCarousel.innerHTML = '';
            
            // Render other recently viewed products (reversed so most recent is first)
            otherRecentIds.reverse().forEach(id => {
                const prod = ALL_PRODUCTS.find(p => p.id === id);
                if (prod) {
                    const card = document.createElement('div');
                    card.className = 'carousel-card bg-white border border-charcoal-10 p-3 text-center d-flex flex-column justify-content-between';
                    card.style.aspectRatio = '4/5.5';
                    card.innerHTML = `
                        <div class="position-relative overflow-hidden mb-3" style="aspect-ratio: 4/5;">
                            <a href="product.php?id=${prod.id}">
                                <img src="${prod.image}" alt="${prod.name}" width="300" height="375" loading="lazy" class="w-100 h-100 object-fit-cover transition-transform duration-700" style="transition: transform 0.7s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'" />
                            </a>
                        </div>
                        <div class="d-flex flex-column flex-grow-1">
                            <p class="text-charcoal-50 text-uppercase tracking-widest fw-bold mb-1" style="font-size: 10px; letter-spacing: 0.1em !important;">${prod.category}</p>
                            <a href="product.php?id=${prod.id}" class="font-serif text-charcoal text-decoration-none mb-1 fs-6" style="line-height: 1.25;">${prod.name}</a>
                            <span class="fw-semibold text-charcoal text-xs mt-auto" style="font-size: 13px;">$${prod.price.toFixed(2)}</span>
                        </div>
                    `;
                    rvCarousel.appendChild(card);
                }
            });
        }
    }

    function lightboxNext() {
        currentImageIndex = (currentImageIndex + 1) % galleryImages.length;
        updateLightboxContent();
    }

    function updateLightboxContent() {
        const lightboxImg = document.getElementById('lightboxImage');
        const indicator = document.getElementById('lightboxIndicator');
        if (lightboxImg) {
            lightboxImg.src = galleryImages[currentImageIndex];
        }
        if (indicator) {
            indicator.innerText = `${currentImageIndex + 1} / ${galleryImages.length}`;
        }
        // Sync main page product image
        const mainImg = document.getElementById('mainProductImage');
        if (mainImg) {
            mainImg.src = galleryImages[currentImageIndex];
        }
        // Sync thumbnails
        switchGalleryImage(galleryImages[currentImageIndex], currentImageIndex);
    }

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        const lightbox = document.getElementById('lightboxOverlay');
        if (lightbox && lightbox.classList.contains('active')) {
            if (e.key === 'Escape') {
                closeLightbox();
            } else if (e.key === 'ArrowLeft') {
                lightboxPrev();
            } else if (e.key === 'ArrowRight') {
                lightboxNext();
            }
        }
    });

    // Expose to window for inline HTML onclick handlers
    window.switchGalleryImage = switchGalleryImage;
    window.openLightbox = openLightbox;
    window.closeLightbox = closeLightbox;
    window.lightboxPrev = lightboxPrev;
    window.lightboxNext = lightboxNext;
});
</script>

<?php
require_once 'footer.php';
?>
