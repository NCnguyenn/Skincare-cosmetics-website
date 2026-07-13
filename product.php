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

// Stock check logic — Quiet Issue typographic status (no Bootstrap badge colors)
$stock = isset($product['stock']) ? intval($product['stock']) : 0;
$is_on_sale = !empty($product['onSale']);
$original_price = (float) ($product['originalPrice'] ?? $product['price']);
if ($stock > 5) {
    $stock_badge = '<span class="qi-stock qi-stock-in">In stock</span>';
} elseif ($stock > 0) {
    $stock_badge = '<span class="qi-stock qi-stock-low">Only ' . $stock . ' left</span>';
} else {
    $stock_badge = '<span class="qi-stock qi-stock-out">Out of stock</span>';
}
$product_promise = trim((string) ($product['description'] ?? ''));
if (strlen($product_promise) > 110) {
    $product_promise = rtrim(substr($product_promise, 0, 107)) . '…';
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

  <div class="container-xxl px-4 py-5 qi-pdp">
    <div class="row g-4 g-lg-5 mb-5 align-items-start">
      
      <!-- Left: Product Media Gallery (~55–58%) -->
      <div class="col-12 col-lg-7 qi-pdp-gallery">
        <div class="qi-pdp-main-media overflow-hidden mb-3 border border-charcoal-10 bg-white" style="aspect-ratio: 4/5;">
          <img id="mainProductImage" src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" width="600" height="750" class="w-100 h-100 object-fit-cover" style="cursor: zoom-in;" onclick="openLightbox()" />
        </div>
        <div class="d-flex gap-2 overflow-x-auto pb-2 hide-scrollbar">
          <?php foreach ($product['gallery'] as $index => $imgUrl): ?>
            <button class="btn p-0 border overflow-hidden rounded-0 <?php echo ($index === 0) ? 'border-dark' : 'border-charcoal-10'; ?>" 
                    style="width: 72px; height: 90px; opacity: <?php echo ($index === 0) ? '1' : '0.55'; ?>;" 
                    onclick="switchGalleryImage('<?php echo htmlspecialchars($imgUrl); ?>', <?php echo $index; ?>)"
                    data-gallery-thumb="<?php echo $index; ?>"
                    aria-label="View product gallery image <?php echo $index + 1; ?>">
              <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="<?php echo htmlspecialchars($product['name']); ?> gallery image <?php echo $index + 1; ?>" width="72" height="90" loading="lazy" class="w-100 h-100 object-fit-cover" />
            </button>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Right: sticky purchase rail (~42–45%) -->
      <div class="col-12 col-lg-5 d-flex flex-column pt-lg-2 qi-pdp-rail">
        <div class="qi-pdp-eyebrow text-uppercase mb-2"><?php echo htmlspecialchars($product['category'] ?? $product['brand']); ?><?php if (!empty($product['type'])): ?> · <?php echo htmlspecialchars($product['type']); ?><?php endif; ?></div>
        <h1 class="font-serif text-charcoal mb-3" style="font-size: clamp(1.85rem, 3.5vw, 2.5rem); line-height: 1.15;"><?php echo htmlspecialchars($product['name']); ?></h1>
        
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="qi-pdp-rating" style="color: var(--brass, #B08D57); letter-spacing: 0.04em;" aria-hidden="true">★★★★★</span>
          <a href="#productTabContent" class="text-decoration-none" style="font-size: 12px; color: var(--ink-muted, #7A746C); letter-spacing: 0.06em;">
            <?php echo htmlspecialchars((string) $product['rating']); ?> (<?php echo (int) $product['reviews']; ?> reviews)
          </a>
        </div>

        <div class="d-flex flex-wrap align-items-baseline gap-3 mb-3 product-detail-price-row">
          <div class="product-detail-price" style="font-family: var(--font-body); font-size: 1.5rem; font-weight: 600; color: var(--ink, #1C1A17);">
            <?php if ($is_on_sale): ?>
              <span class="product-price-sale"><span class="visually-hidden">Sale price </span>$<?php echo number_format($product['price'], 2); ?></span>
              <del class="product-original-price ms-2" style="font-size: 1rem; font-weight: 400; color: var(--ink-muted, #7A746C);"><span class="visually-hidden">Regular price </span>$<?php echo number_format($original_price, 2); ?></del>
            <?php else: ?>
              $<?php echo number_format($product['price'], 2); ?>
            <?php endif; ?>
          </div>
          <?php echo $stock_badge; ?>
        </div>
        
        <p class="mb-4" style="font-size: 14px; line-height: 1.55; max-width: 36ch; color: var(--ink-muted, #7A746C);">
          <?php echo htmlspecialchars($product_promise !== '' ? $product_promise : 'A composed essential for the edited routine.'); ?>
        </p>

        <p class="mb-3" style="font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase; color: var(--ink, #1C1A17);">
          <span style="color: var(--ink-muted, #7A746C);">Skin type</span> · <?php echo htmlspecialchars($product['skinType'] ?? 'All'); ?>
        </p>

        <!-- Quantity + ATC -->
        <div class="d-flex flex-column gap-3 mb-3">
          <div class="d-flex align-items-center border border-charcoal-20 bg-transparent rounded-0" style="max-width: 130px; min-height: 48px;">
            <button id="qtyMinus" class="btn border-0 py-2 px-3 shadow-none rounded-0" aria-label="Decrease quantity" <?php echo ($stock === 0) ? 'disabled' : ''; ?>>
              <i class="fa-solid fa-minus" style="font-size: 12px;"></i>
            </button>
            <div id="qtyDisplay" class="flex-grow-1 text-center text-xs fw-bold"><?php echo ($stock === 0) ? '0' : '1'; ?></div>
            <button id="qtyPlus" class="btn border-0 py-2 px-3 shadow-none rounded-0" aria-label="Increase quantity" <?php echo ($stock === 0) ? 'disabled' : ''; ?>>
              <i class="fa-solid fa-plus" style="font-size: 12px;"></i>
            </button>
          </div>

          <button 
            id="addToCartBtn"
            class="btn-premium w-100 px-4 py-3 d-flex align-items-center justify-content-center gap-2"
            <?php echo ($stock === 0) ? 'disabled style="opacity: 0.6; cursor: not-allowed;"' : ''; ?>
          >
            Add to Cart — $<span id="btnTotal"><?php echo ($stock === 0) ? '0.00' : number_format($product['price'], 2); ?></span>
          </button>

          <button 
            data-wishlist-id="<?php echo $product['id']; ?>"
            data-action="toggle-wish"
            data-id="<?php echo htmlspecialchars($product['id']); ?>"
            data-name="<?php echo htmlspecialchars($product['name']); ?>"
            data-price="<?php echo htmlspecialchars($product['price']); ?>"
            data-image="<?php echo htmlspecialchars($product['image']); ?>"
            class="wishlist-btn btn border-0 text-charcoal px-0 py-1 d-inline-flex align-items-center gap-2 bg-transparent rounded-0"
            style="width: auto; font-size: 12px; letter-spacing: 0.1em; text-transform: uppercase; font-weight: 600;"
          >
            <i class="fa-regular fa-heart" style="font-size: 14px;"></i>
            Add to wishlist
          </button>
        </div>
        
        <div class="qi-pdp-trust mb-4">
          <p class="mb-0">Free shipping on orders over $50</p>
          <p class="mb-0">Easy returns within 14 days</p>
          <p class="mb-0">Authentic formulas, carefully sourced</p>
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

  <!-- Related — Complete the ritual -->
  <section class="bg-background border-top border-charcoal-10 py-5">
    <div class="container-xxl px-4">
      <h2 class="fs-2 font-serif text-charcoal mb-2">Complete the ritual</h2>
      <p class="mb-4" style="color: var(--ink-muted, #7A746C); font-size: 14px; max-width: 42ch;">Formulas that pair well with this edit.</p>
      <div class="row row-cols-2 row-cols-lg-4 g-3 g-lg-4 reveal-stagger">
         <?php
         $pdpMainProduct = $product;
         foreach ($cross_sell_items as $cardIndex => $relatedItem):
            $product = $relatedItem;
            $productCardColClass = 'col';
            require __DIR__ . '/partials/product-card.php';
         endforeach;
         $product = $pdpMainProduct;
         ?>
      </div>
    </div>
  </section>
</div>

<?php $stickyPrice = number_format((float) $product['price'], 2); ?>
<div class="qi-pdp-sticky-bar d-lg-none" aria-label="Quick add to cart">
  <div class="qi-pdp-sticky-price">$<?php echo $stickyPrice; ?></div>
  <button type="button" class="btn-premium" id="stickyAddToCartBtn" <?php echo ($stock === 0) ? 'disabled' : ''; ?>>
    Add to Cart
  </button>
</div>
<script>
document.body.classList.add('has-pdp-sticky');
(function () {
  var mainBtn = document.getElementById('addToCartBtn');
  var stickyBtn = document.getElementById('stickyAddToCartBtn');
  if (mainBtn && stickyBtn) {
    stickyBtn.addEventListener('click', function () { mainBtn.click(); });
  }
})();
</script>

  <!-- Recently Viewed Products Section -->
  <section id="recentlyViewedSection" class="bg-background border-top border-charcoal-10 py-5 d-none">
    <div class="container-xxl px-4">
      <h2 class="fs-2 font-serif text-charcoal mb-4">Recently viewed</h2>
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
