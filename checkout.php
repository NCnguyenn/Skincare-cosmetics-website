<?php
require_once 'header.php';
?>

<div class="bg-background" style="min-height: 100vh;">
  <div class="container py-5 mt-lg-5">
    <h1 class="font-serif fs-2 text-charcoal mb-5 text-center">Checkout</h1>

    <!-- Checkout Progress Stepper -->
    <div class="checkout-stepper mb-5" id="checkoutStepper">
      <div class="stepper-step active" id="step1">
        <div class="stepper-circle">1</div>
        <div class="stepper-label">Address</div>
      </div>
      <div class="stepper-step" id="step2">
        <div class="stepper-circle">2</div>
        <div class="stepper-label">Shipping</div>
      </div>
      <div class="stepper-step" id="step3">
        <div class="stepper-circle">3</div>
        <div class="stepper-label">Payment</div>
      </div>
      <div class="stepper-step" id="step4">
        <div class="stepper-circle">4</div>
        <div class="stepper-label">Order</div>
      </div>
    </div>
    
    <form id="checkoutForm" class="row g-5 max-w-5xl mx-auto">
      
      <!-- Left Column -->
      <div class="col-lg-8 d-flex flex-column gap-4">
        
        <!-- 1. Shipping Address -->
        <section class="bg-transparent border border-charcoal-10 p-4 p-md-5">
          <h2 class="text-xs font-bold uppercase tracking-wider text-charcoal mb-4 border-bottom border-charcoal-10 pb-3" style="font-size: 12px; letter-spacing: 0.15em;">1. Shipping Address</h2>
          <div class="row g-4">
            <div class="col-12">
              <label class="form-label text-charcoal-50 fw-bold text-uppercase mb-1" style="font-size: 10px; letter-spacing: 0.15em;">Full Name</label>
              <input type="text" required class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="font-size: 13px; box-shadow: none;" placeholder="e.g. Jane Doe" />
            </div>
            <div class="col-md-6">
              <label class="form-label text-charcoal-50 fw-bold text-uppercase mb-1" style="font-size: 10px; letter-spacing: 0.15em;">Email Address</label>
              <input type="email" required class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="font-size: 13px; box-shadow: none;" placeholder="jane@example.com" />
            </div>
            <div class="col-md-6">
              <label class="form-label text-charcoal-50 fw-bold text-uppercase mb-1" style="font-size: 10px; letter-spacing: 0.15em;">Phone Number</label>
              <input type="tel" required class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="font-size: 13px; box-shadow: none;" placeholder="+1 (555) 000-0000" />
            </div>
            <div class="col-12">
              <label class="form-label text-charcoal-50 fw-bold text-uppercase mb-1" style="font-size: 10px; letter-spacing: 0.15em;">Street Address</label>
              <input type="text" required class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="font-size: 13px; box-shadow: none;" placeholder="123 Luxury Lane, Apt 4B" />
            </div>
            <div class="col-md-6">
              <label class="form-label text-charcoal-50 fw-bold text-uppercase mb-1" style="font-size: 10px; letter-spacing: 0.15em;">City</label>
              <select required class="form-select border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="font-size: 13px; box-shadow: none;">
                <option value="">Select City</option>
                <option value="ny">New York</option>
                <option value="la">Los Angeles</option>
                <option value="ldn">London</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label text-charcoal-50 fw-bold text-uppercase mb-1" style="font-size: 10px; letter-spacing: 0.15em;">Postal Code</label>
              <input type="text" required class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="font-size: 13px; box-shadow: none;" placeholder="10001" />
            </div>
          </div>
        </section>
 
        <!-- 2. Shipping Method -->
        <section class="bg-transparent border border-charcoal-10 p-4 p-md-5">
          <h2 class="text-xs font-bold uppercase tracking-wider text-charcoal mb-4 border-bottom border-charcoal-10 pb-3" style="font-size: 12px; letter-spacing: 0.15em;">2. Shipping Method</h2>
          <div class="row g-3">
            <div class="col-md-6">
              <label id="lbl-ship-standard" class="border p-3 cursor-pointer d-block border-charcoal" style="transition: all 0.3s ease;">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <div class="d-flex align-items-center">
                    <input type="radio" name="shipping" value="standard" checked class="form-check-input me-3 mt-0" style="border-color: var(--color-charcoal); box-shadow: none;" />
                    <span class="font-serif text-charcoal">Standard Delivery</span>
                  </div>
                  <span class="fw-bold text-sm text-charcoal">$5.99</span>
                </div>
                <p class="text-charcoal-50 text-uppercase fw-bold mb-0" style="font-size: 10px; letter-spacing: 0.15em; margin-left: 2rem;">3-5 Business Days</p>
              </label>
            </div>
            <div class="col-md-6">
              <label id="lbl-ship-express" class="border p-3 cursor-pointer d-block border-charcoal-10 hover:border-charcoal-30" style="transition: all 0.3s ease;">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <div class="d-flex align-items-center">
                    <input type="radio" name="shipping" value="express" class="form-check-input me-3 mt-0" style="border-color: var(--color-charcoal); box-shadow: none;" />
                    <span class="font-serif text-charcoal">Express Delivery</span>
                  </div>
                  <span class="fw-bold text-sm text-charcoal">$14.99</span>
                </div>
                <p class="text-charcoal-50 text-uppercase fw-bold mb-0" style="font-size: 10px; letter-spacing: 0.15em; margin-left: 2rem;">1-2 Business Days</p>
              </label>
            </div>
          </div>
        </section>
 
        <!-- 3. Payment Method -->
        <section class="bg-transparent border border-charcoal-10 p-4 p-md-5">
          <h2 class="text-xs font-bold uppercase tracking-wider text-charcoal mb-4 border-bottom border-charcoal-10 pb-3" style="font-size: 12px; letter-spacing: 0.15em;">3. Payment Method</h2>
          <div class="d-flex flex-column gap-3">
            <label id="lbl-pay-cod" class="border p-3 cursor-pointer d-flex align-items-center border-charcoal" style="transition: all 0.3s ease;">
              <input type="radio" name="payment" value="cod" checked class="form-check-input me-3" style="border-color: var(--color-charcoal); box-shadow: none;" />
              <div>
                <div class="font-serif text-charcoal" style="font-size: 15px;">Cash on Delivery (COD)</div>
                <div class="small text-charcoal-60 mt-1">Pay when you receive your order.</div>
              </div>
            </label>
            <label id="lbl-pay-bank" class="border p-3 cursor-pointer d-flex align-items-center border-charcoal-10 hover:border-charcoal-30" style="transition: all 0.3s ease;">
              <input type="radio" name="payment" value="bank" class="form-check-input me-3" style="border-color: var(--color-charcoal); box-shadow: none;" />
              <div>
                <div class="font-serif text-charcoal" style="font-size: 15px;">Bank Transfer</div>
                <div class="small text-charcoal-60 mt-1">Transfer directly to our account. Details provided next.</div>
              </div>
            </label>
          </div>
        </section>
 
      </div>
 
      <!-- Right Column: Order Summary Sticky block -->
      <div class="col-lg-4">
        <div class="p-4 p-md-5 sticky-top text-white shadow" style="top: 100px; background-color: var(--color-charcoal) !important;">
           <h2 class="text-xs font-bold uppercase tracking-wider text-white-70 mb-4 border-bottom pb-3" style="font-size: 12px; border-color: rgba(255,255,255,0.1) !important; color: rgba(255,255,255,0.7) !important;">Your Order</h2>
          
          <div id="checkoutSummaryList" class="d-flex flex-column gap-3 mb-4 custom-scrollbar" style="max-height: 240px; overflow-y: auto; padding-right: 0.5rem;">
            <!-- Items rendered via JS -->
          </div>
 
          <div class="d-flex flex-column gap-3 pt-4 border-t text-white-50" style="font-size: 13px; border-color: rgba(255,255,255,0.1) !important; color: rgba(255,255,255,0.6) !important;">
            <div class="d-flex justify-content-between">
              <span>Subtotal</span>
              <span id="summarySubtotal" class="fw-bold text-white">$0.00</span>
            </div>
            <div class="d-flex justify-content-between">
              <span>Shipping</span>
              <span id="summaryShipping" class="fw-bold text-white">$5.99</span>
            </div>
            <div class="d-flex justify-content-between">
              <span>Estimated Tax (8%)</span>
              <span id="summaryTax" class="fw-bold text-white">$0.00</span>
            </div>
          </div>
 
          <div class="pt-4 border-t mt-4 mb-4 d-flex justify-content-between align-items-end" style="border-color: rgba(255,255,255,0.1) !important;">
            <span class="text-xs fw-bold text-uppercase tracking-wider text-white-70" style="font-size: 12px; color: rgba(255,255,255,0.7) !important;">Total</span>
            <span id="summaryTotal" class="font-serif fs-1 text-white">$0.00</span>
          </div>
 
          <button type="submit" class="btn btn-premium w-100 py-3 border-0 bg-primary-custom bg-primary-custom-hover text-charcoal">
            Place Order
          </button>
          
          <p class="mt-4 text-center text-xs text-white-50 leading-relaxed text-uppercase tracking-wider fw-bold mb-0" style="font-size: 10px; color: rgba(255,255,255,0.4) !important;">
            By placing your order, you agree to our <br/>Terms of Service & Privacy Policy.
          </p>
        </div>
      </div>
 
    </form>
  </div>
</div>
 
<script>
document.addEventListener('DOMContentLoaded', () => {
    let shippingCost = 5.99;
    
    // Check if cart has items. If empty, redirect to shop
    const cart = JSON.parse(localStorage.getItem('glowcare_cart') || '[]');
    if (cart.length === 0) {
        window.location.href = 'shop.php';
        return;
    }
    
    // Render list
    const summaryList = document.getElementById('checkoutSummaryList');
    let subtotal = 0;
    
    cart.forEach(item => {
        subtotal += item.price * item.quantity;
        
        const row = document.createElement('div');
        row.className = 'd-flex gap-3 align-items-center';
        row.innerHTML = `
            <img src="${item.image}" alt="${item.name}" width="56" height="70" loading="lazy" class="object-fit-cover bg-white" style="width: 56px; height: 70px;" />
            <div class="flex-grow-1 d-flex flex-column justify-content-center">
              <div class="font-serif text-white mb-1" style="font-size: 14px; line-height: 1.2;">${item.name}</div>
              <div class="text-white-50 text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 0.05em; color: rgba(255,255,255,0.5) !important;">Qty: ${item.quantity} × $${item.price.toFixed(2)}</div>
            </div>
        `;
        summaryList.appendChild(row);
    });
    
    // Calculation utility
    function calculateTotals() {
        const tax = subtotal * 0.08;
        const total = subtotal + shippingCost;
        
        document.getElementById('summarySubtotal').innerText = `$${subtotal.toFixed(2)}`;
        document.getElementById('summaryShipping').innerText = `$${shippingCost.toFixed(2)}`;
        document.getElementById('summaryTax').innerText = `$${tax.toFixed(2)}`;
        
        const finalTotal = subtotal + shippingCost + tax;
        document.getElementById('summaryTotal').innerText = `$${finalTotal.toFixed(2)}`;
    }
    
    calculateTotals();
    
    // Shipping method toggle
    const standardLabel = document.getElementById('lbl-ship-standard');
    const expressLabel = document.getElementById('lbl-ship-express');
    
    document.getElementsByName('shipping').forEach(radio => {
        radio.addEventListener('change', (e) => {
            if (e.target.value === 'standard') {
                shippingCost = 5.99;
                standardLabel.className = 'border p-3 cursor-pointer d-block border-charcoal';
                expressLabel.className = 'border p-3 cursor-pointer d-block border-charcoal-10 hover:border-charcoal-30';
            } else {
                shippingCost = 14.99;
                expressLabel.className = 'border p-3 cursor-pointer d-block border-charcoal';
                standardLabel.className = 'border p-3 cursor-pointer d-block border-charcoal-10 hover:border-charcoal-30';
            }
            calculateTotals();
        });
    });
    
    // Payment method toggle
    const codLabel = document.getElementById('lbl-pay-cod');
    const bankLabel = document.getElementById('lbl-pay-bank');
    
    document.getElementsByName('payment').forEach(radio => {
        radio.addEventListener('change', (e) => {
            if (e.target.value === 'cod') {
                codLabel.className = 'border p-3 cursor-pointer d-flex align-items-center border-charcoal';
                bankLabel.className = 'border p-3 cursor-pointer d-flex align-items-center border-charcoal-10 hover:border-charcoal-30';
            } else {
                bankLabel.className = 'border p-3 cursor-pointer d-flex align-items-center border-charcoal';
                codLabel.className = 'border p-3 cursor-pointer d-flex align-items-center border-charcoal-10 hover:border-charcoal-30';
            }
        });
    });
    
    // Stepper logic
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    const step4 = document.getElementById('step4');

    const addressInputs = document.querySelectorAll('#checkoutForm input[required], #checkoutForm select[required]');
    
    function checkAddressComplete() {
        let allFilled = true;
        addressInputs.forEach(input => {
            if (!input.value.trim()) {
                allFilled = false;
            }
        });
        return allFilled;
    }

    function updateStepper() {
        if (checkAddressComplete()) {
            step1.className = 'stepper-step complete';
            if (!step2.classList.contains('complete')) {
                step2.className = 'stepper-step active';
            }
        } else {
            step1.className = 'stepper-step active';
            step2.className = 'stepper-step';
            step3.className = 'stepper-step';
            step4.className = 'stepper-step';
        }
    }

    // Input listeners on address fields
    addressInputs.forEach(input => {
        input.addEventListener('input', updateStepper);
        input.addEventListener('change', updateStepper);
    });

    // Shipping radio change listeners
    document.getElementsByName('shipping').forEach(radio => {
        radio.addEventListener('change', () => {
            if (checkAddressComplete()) {
                step2.className = 'stepper-step complete';
                if (!step3.classList.contains('complete')) {
                    step3.className = 'stepper-step active';
                }
            } else {
                step2.className = 'stepper-step active';
            }
        });
    });

    // Payment radio change listeners
    document.getElementsByName('payment').forEach(radio => {
        radio.addEventListener('change', () => {
            if (checkAddressComplete() && step2.classList.contains('complete')) {
                step3.className = 'stepper-step complete';
                step4.className = 'stepper-step active';
            } else {
                step3.className = 'stepper-step active';
            }
        });
    });

    // Initial check
    updateStepper();

    // Form submission
    document.getElementById('checkoutForm').addEventListener('submit', (e) => {
        e.preventDefault();
        if (step4) {
            step4.className = 'stepper-step complete';
        }
        showToast('Order Placed Successfully! Your Order ID is #GLW-893248', 'success');
        clearCart();
        setTimeout(() => {
            window.location.href = 'profile.php';
        }, 1500);
    });
});
</script>
 
<?php
require_once 'footer.php';
?>
