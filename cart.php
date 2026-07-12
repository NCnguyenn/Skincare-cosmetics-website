<?php
require_once 'header.php';

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Shopping Cart']
];
require __DIR__ . '/partials/breadcrumb.php';
?>

<div class="container py-5 mt-lg-5" style="min-height: 70vh;">
  <!-- Empty Cart State -->
  <div id="emptyCartState" class="d-none text-center py-5 d-flex flex-column align-items-center justify-content-center" style="min-height: 60vh;">
    <div class="mb-4 border border-charcoal-30 d-flex align-items-center justify-content-center mx-auto text-charcoal-50 bg-light" style="width: 96px; height: 96px; background-color: rgba(46, 46, 46, 0.03) !important;">
      <i class="fa-regular fa-trash-can fa-2x"></i>
    </div>
    <h1 class="font-serif fs-2 text-charcoal mb-3">Your cart is currently empty</h1>
    <p class="text-charcoal-50 mb-4">Looks like you haven't added any luxury treats to your cart yet.</p>
    <a href="shop.php" class="btn btn-premium px-4 py-3 shadow-sm">
      Return to Shop
    </a>
  </div>

  <!-- Cart Content Area -->
  <div id="cartContent">
    <h1 class="font-serif fs-2 text-charcoal mb-5 border-bottom border-charcoal-10 pb-3">
      Shopping Cart <span id="cartHeaderQty" class="text-charcoal-50 fs-4 position-relative" style="top: -2px;">(0)</span>
    </h1>

    <div class="row g-5">
      <!-- Cart Table Area -->
      <div class="col-lg-8">
        <div class="border border-charcoal-10 bg-transparent">
          <div class="d-none d-md-flex row g-0 border-bottom border-charcoal-10 p-3 text-xs uppercase fw-bold tracking-wider text-charcoal-50 bg-light" style="font-size: 11px;">
            <div class="col-md-6">Product</div>
            <div class="col-md-2 text-center">Price</div>
            <div class="col-md-2 text-center">Qty</div>
            <div class="col-md-2 text-end">Total</div>
          </div>

          <!-- JavaScript will render items here -->
          <div id="cartList" class="d-flex flex-column">
            <?php for ($i = 0; $i < 3; $i++): ?>
              <div class="row g-0 p-3 p-md-4 align-items-center border-bottom border-charcoal-10">
                <div class="col-12 col-md-6 d-flex align-items-center gap-3">
                  <div class="skeleton" style="width: 80px; height: 100px; border-radius: 0;"></div>
                  <div class="d-flex flex-column gap-2 flex-grow-1" style="max-width: 200px;">
                    <div class="skeleton" style="height: 10px; width: 40%;"></div>
                    <div class="skeleton" style="height: 16px; width: 90%;"></div>
                    <div class="skeleton" style="height: 12px; width: 60%;"></div>
                  </div>
                </div>
                <div class="d-none d-md-block col-md-2 text-center">
                  <div class="skeleton mx-auto" style="height: 14px; width: 50px;"></div>
                </div>
                <div class="col-6 col-md-2 d-flex justify-content-md-center">
                  <div class="skeleton" style="height: 36px; width: 90px;"></div>
                </div>
                <div class="col-6 col-md-2 text-end">
                  <div class="skeleton ms-auto" style="height: 14px; width: 60px;"></div>
                </div>
              </div>
            <?php endfor; ?>
          </div>
        </div>
        
        <div class="mt-4">
          <a href="shop.php" class="text-xs uppercase fw-bold text-charcoal border-bottom border-charcoal-30 pb-1 hover:text-secondary-custom transition-all text-decoration-none inline-flex align-items-center" style="font-size: 12px; letter-spacing: 0.1em;">
            <i class="fa-solid fa-arrow-left me-2"></i> Continue Shopping
          </a>
        </div>
      </div>

      <!-- Summary Sidebar -->
      <div class="col-lg-4">
        <div class="bg-light border border-charcoal-10 p-4 p-md-5">
          <h2 class="text-xs fw-bold text-uppercase tracking-wider text-charcoal mb-4 border-bottom border-charcoal-10 pb-3" style="font-size: 12px;">Order Summary</h2>
          
          <div class="d-flex flex-column gap-3 mb-4" style="font-size: 13px;">
            <div class="d-flex justify-content-between">
              <span class="text-charcoal-70">Subtotal</span>
              <span id="summarySubtotal" class="fw-bold text-charcoal">$0.00</span>
            </div>
            <div id="promoRow" class="d-none justify-content-between text-success">
              <span class="text-success" id="promoLabel">Discount</span>
              <span id="summaryDiscount" class="fw-bold text-success">-$0.00</span>
            </div>
            <div class="d-flex justify-content-between">
              <span class="text-charcoal-70">Shipping (Standard)</span>
              <span id="summaryShipping" class="fw-bold text-charcoal">$0.00</span>
            </div>
            <div class="d-flex justify-content-between">
              <span class="text-charcoal-70">Estimated Tax (8%)</span>
              <span id="summaryTax" class="fw-bold text-charcoal">$0.00</span>
            </div>
          </div>

          <div class="mb-4 pt-4 border-t border-charcoal-10" style="border-top: 1px solid rgba(46,46,46,0.1) !important;">
            <p class="text-xs text-charcoal-50 fw-bold text-uppercase tracking-wider mb-2" style="font-size: 11px;">Discount Code</p>
            <div class="d-flex gap-2">
              <input type="text" id="promoInput" placeholder="Promo code" class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent text-charcoal py-1 px-2" style="font-size: 13px; box-shadow: none;" />
              <button onclick="applyPromoCode()" class="btn btn-link text-charcoal text-xs text-uppercase fw-bold text-decoration-none border-bottom border-charcoal-30 pb-0 hover:text-secondary-custom transition-colors" style="font-size: 12px; letter-spacing: 0.05em;">Apply</button>
            </div>
            <div id="promoFeedback" class="text-xs mt-2" style="font-size: 11px;"></div>
          </div>

          <div class="pt-4 border-t border-charcoal-10 mb-4" style="border-top: 1px solid rgba(46,46,46,0.1) !important;">
            <div class="d-flex justify-content-between align-items-end">
              <span class="text-xs fw-bold text-uppercase tracking-wider text-charcoal" style="font-size: 12px;">Final Total</span>
              <span id="summaryTotal" class="font-serif fs-2 fw-medium text-charcoal">$0.00</span>
            </div>
          </div>

          <a href="checkout.php" class="btn btn-premium w-100 py-3 shadow-sm">
            Proceed to Checkout
          </a>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
const PROMO_CODES = {
    'GLOW10': { type: 'percent', value: 0.10, label: '10% Off' },
    'FREESHIP': { type: 'shipping', value: 0, label: 'Free Shipping' },
    'WELCOME5': { type: 'flat', value: 5.00, label: '$5 Off' }
};

document.addEventListener('DOMContentLoaded', () => {
    renderCartPage();
    window.addEventListener('cartUpdated', renderCartPage);
});

function renderCartPage() {
    let cart = [];
    try {
        cart = JSON.parse(localStorage.getItem('glowcare_cart') || '[]');
        if (!Array.isArray(cart)) cart = [];
    } catch(e) {
        cart = [];
    }
    
    // Auto-clean invalid IDs
    if (window.VALID_PRODUCT_IDS && Array.isArray(window.VALID_PRODUCT_IDS)) {
        const cleanedCart = cart.filter(item => {
            if (!item) return false;
            const id = typeof item === 'string' ? item : item.id;
            return id && window.VALID_PRODUCT_IDS.includes(id);
        });
        if (cart.length !== cleanedCart.length) {
            cart = cleanedCart;
            localStorage.setItem('glowcare_cart', JSON.stringify(cart));
            // Update navbar badge count
            const cartCountEl = document.getElementById('cartCount');
            if (cartCountEl) {
                const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 0), 0);
                cartCountEl.innerText = totalItems;
            }
        }
    }
    
    const emptyState = document.getElementById('emptyCartState');
    const cartContent = document.getElementById('cartContent');
    const cartList = document.getElementById('cartList');
    
    // Filter out items missing critical render properties
    const validItems = cart.filter(item => item && item.id && item.name && typeof item.price !== 'undefined');
    
    if (cart.length !== validItems.length) {
        cart = validItems;
        localStorage.setItem('glowcare_cart', JSON.stringify(cart));
        const cartCountEl = document.getElementById('cartCount');
        if (cartCountEl) {
            const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 0), 0);
            cartCountEl.innerText = totalItems;
        }
    }
    
    if (cart.length === 0) {
        if (cartList) cartList.innerHTML = '';
        emptyState.classList.remove('d-none');
        cartContent.classList.add('d-none');
        return;
    }
    
    emptyState.classList.add('d-none');
    cartContent.classList.remove('d-none');
    
    // Set quantities in navbar and header
    const cartHeaderQty = document.getElementById('cartHeaderQty');
    const totalItems = cart.reduce((sum, item) => sum + (parseInt(item.quantity) || 0), 0);
    if (cartHeaderQty) {
        cartHeaderQty.innerText = `(${totalItems})`;
    }
    
    if (cartList) cartList.innerHTML = '';
    
    let subtotal = 0;
    
    try {
        cart.forEach(item => {
            const safePrice = parseFloat(item.price) || 0;
            const safeQty = parseInt(item.quantity) || 0;
            const itemTotal = safePrice * safeQty;
            subtotal += itemTotal;
            
            const row = document.createElement('div');
            row.className = 'row g-0 p-3 p-md-4 align-items-center border-bottom border-charcoal-10';
            row.innerHTML = `
              <!-- Image & Name -->
              <div class="col-12 col-md-6 d-flex align-items-center gap-3">
                <img src="${item.image || ''}" alt="${item.name || ''}" width="80" height="100" loading="lazy" class="object-fit-cover border border-charcoal-10" style="width: 80px; height: 100px;" />
                <div class="d-flex flex-column">
                  <div class="text-charcoal-50 fw-bold text-uppercase tracking-wider mb-1" style="font-size: 10px;">GLOWCARE</div>
                  <a href="product.php?id=${item.id}" class="font-serif text-charcoal text-decoration-none mb-1 fs-5" style="line-height: 1.25;">
                    ${item.name || ''}
                  </a>
                  <button onclick="removeFromCart('${item.id}')" class="btn btn-link p-0 text-decoration-none text-charcoal-50 hover:text-charcoal mt-1 d-flex align-items-center transition-colors text-uppercase fw-bold border-0" style="font-size: 11px; letter-spacing: 0.05em; width: fit-content; height: auto;">
                    <i class="fa-regular fa-trash-can me-1 text-danger" style="font-size: 12px;"></i> Remove
                  </button>
                </div>
              </div>
    
              <!-- Price -->
              <div class="d-none d-md-block col-md-2 text-center text-charcoal-70" style="font-size: 13px;">
                $${safePrice.toFixed(2)}
              </div>
    
              <!-- Quantity -->
              <div class="col-6 col-md-2 d-flex align-items-center justify-content-between justify-content-md-center mt-3 mt-md-0">
                <span class="d-md-none text-charcoal-50 fw-bold text-uppercase" style="font-size: 10px; letter-spacing: 0.05em;">Quantity:</span>
                <div class="d-flex align-items-center border border-charcoal-20" style="width: 90px; height: 36px;">
                  <button onclick="updateCartQuantity('${item.id}', ${safeQty - 1})" class="btn btn-link text-decoration-none text-charcoal-50 hover:text-charcoal p-0 w-25 h-100 d-flex align-items-center justify-content-center border-0">
                    <i class="fa-solid fa-minus" style="font-size: 10px;"></i>
                  </button>
                  <div class="flex-grow-1 text-center text-xs fw-bold" style="font-size: 12px;">${safeQty}</div>
                  <button onclick="updateCartQuantity('${item.id}', ${safeQty + 1})" class="btn btn-link text-decoration-none text-charcoal-50 hover:text-charcoal p-0 w-25 h-100 d-flex align-items-center justify-content-center border-0">
                    <i class="fa-solid fa-plus" style="font-size: 10px;"></i>
                  </button>
                </div>
              </div>
    
              <!-- Item Total -->
              <div class="col-6 col-md-2 text-end text-charcoal d-flex justify-content-between d-md-block mt-3 mt-md-0" style="font-size: 13px;">
                <span class="d-md-none text-charcoal-50 fw-bold text-uppercase" style="font-size: 10px; letter-spacing: 0.05em;">Total:</span>
                <span class="fw-bold">$${itemTotal.toFixed(2)}</span>
              </div>
            `;
            if (cartList) cartList.appendChild(row);
        });
    } catch (err) {
        console.error("Error populating cart list:", err);
        if (cartList) cartList.innerHTML = '';
        emptyState.classList.remove('d-none');
        cartContent.classList.add('d-none');
        return;
    }
    
    // Summary Calculations
    let discount = 0;
    let shipping = subtotal > 50 ? 0 : 5.99;
    
    const appliedPromoCode = sessionStorage.getItem('glowcare_applied_promo');
    const promoRow = document.getElementById('promoRow');
    const promoLabel = document.getElementById('promoLabel');
    const summaryDiscount = document.getElementById('summaryDiscount');
    const promoInput = document.getElementById('promoInput');
    const promoFeedback = document.getElementById('promoFeedback');
    
    if (appliedPromoCode && PROMO_CODES[appliedPromoCode.toUpperCase()]) {
        const promo = PROMO_CODES[appliedPromoCode.toUpperCase()];
        if (promo.type === 'percent') {
            discount = subtotal * promo.value;
        } else if (promo.type === 'flat') {
            discount = Math.min(subtotal, promo.value);
        } else if (promo.type === 'shipping') {
            shipping = 0;
        }
        
        if (promoRow) {
            promoRow.classList.remove('d-none');
            promoRow.classList.add('d-flex');
            promoLabel.innerText = `Discount (${appliedPromoCode.toUpperCase()})`;
            summaryDiscount.innerText = `-$${discount.toFixed(2)}`;
        }
        if (promoFeedback) {
            promoFeedback.className = 'text-success text-xs mt-2';
            promoFeedback.innerText = `Promo code ${appliedPromoCode.toUpperCase()} applied successfully!`;
        }
        if (promoInput) {
            promoInput.value = appliedPromoCode.toUpperCase();
        }
    } else {
        if (promoRow) {
            promoRow.classList.add('d-none');
            promoRow.classList.remove('d-flex');
        }
        if (promoFeedback && !promoFeedback.innerText.includes('invalid')) {
            promoFeedback.innerText = '';
        }
    }
    
    const tax = Math.max(0, (subtotal - discount) * 0.08);
    const total = Math.max(0, subtotal - discount + shipping + tax);
    
    const subtotalEl = document.getElementById('summarySubtotal');
    const shippingEl = document.getElementById('summaryShipping');
    const taxEl = document.getElementById('summaryTax');
    const totalEl = document.getElementById('summaryTotal');
    
    if (subtotalEl) subtotalEl.innerText = `$${subtotal.toFixed(2)}`;
    if (shippingEl) shippingEl.innerText = shipping === 0 ? 'Free' : `$${shipping.toFixed(2)}`;
    if (taxEl) taxEl.innerText = `$${tax.toFixed(2)}`;
    if (totalEl) totalEl.innerText = `$${total.toFixed(2)}`;
}

function applyPromoCode() {
    const input = document.getElementById('promoInput');
    const feedback = document.getElementById('promoFeedback');
    if (!input) return;
    const code = input.value.trim().toUpperCase();
    
    if (code === '') {
        sessionStorage.removeItem('glowcare_applied_promo');
        if (feedback) feedback.innerText = '';
        renderCartPage();
        return;
    }
    
    if (PROMO_CODES[code]) {
        sessionStorage.setItem('glowcare_applied_promo', code);
        if (feedback) {
            feedback.className = 'text-success text-xs mt-2';
            feedback.innerText = `Promo code ${code} applied successfully!`;
        }
        showToast(`Promo code "${code}" applied!`);
        renderCartPage();
    } else {
        sessionStorage.removeItem('glowcare_applied_promo');
        if (feedback) {
            feedback.className = 'text-danger text-xs mt-2';
            feedback.innerText = 'Promo code is invalid';
        }
        showToast('Invalid promo code', 'error');
        renderCartPage();
    }
}
</script>

<?php
require_once 'footer.php';
?>
