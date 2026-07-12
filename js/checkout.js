(() => {
  'use strict';

  function readCheckoutCart() {
    try {
      const value = JSON.parse(localStorage.getItem('glowcare_cart') || '[]');
      if (!Array.isArray(value)) return [];
      return value.map(item => ({ id: String(item && item.id || ''), quantity: Number(item && item.quantity) }))
        .filter(item => item.id && Number.isInteger(item.quantity) && item.quantity > 0);
    } catch (_) { return []; }
  }

  document.addEventListener('DOMContentLoaded', () => {
    if (window.LUMENORA_ORDER_PLACED === true) {
      localStorage.setItem('glowcare_cart', '[]');
      localStorage.removeItem('glowcare_applied_promo');
      document.querySelectorAll('#cartCount, [data-cart-count], .cart-count').forEach(node => { node.textContent = '0'; });
    }

    const config = window.LUMENORA_CHECKOUT || {};
    const form = document.getElementById('checkoutForm');
    if (!form) return;

    const summaryList = document.getElementById('checkoutSummaryList');
    const promotionInput = document.getElementById('promotionCode');
    const applyPromotion = document.getElementById('applyPromotion');
    const cartPayload = document.getElementById('cartPayload');
    const placeOrder = document.getElementById('placeOrderButton');
    const errorMessage = document.getElementById('checkoutError');
    let quoteValid = false;
    let quotedCartSnapshot = null;
    let requestSequence = 0;

    const selectedShipping = () => form.querySelector('[name="shipping_code"]:checked')?.value || '';
    const money = value => new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(Number(value));
    const setText = (id, value) => {
      const node = document.getElementById(id);
      if (node) node.textContent = value;
    };
    const setQuoting = quoting => {
      quoteValid = false;
      quotedCartSnapshot = null;
      placeOrder.disabled = true;
      if (quoting) {
        ['summarySubtotal', 'summaryDiscount', 'summaryShipping', 'summaryTax', 'summaryTotal']
          .forEach(id => setText(id, 'Loading…'));
      }
    };
    const invalidateQuote = () => {
      requestSequence += 1;
      setQuoting(false);
      cartPayload.value = '';
    };
    const showError = message => {
      errorMessage.textContent = message;
      errorMessage.hidden = false;
      placeOrder.disabled = true;
    };
    const safeImageUrl = value => {
      if (typeof value !== 'string' || value === '') return '';
      try {
        const parsed = new URL(value, window.location.href);
        return ['http:', 'https:'].includes(parsed.protocol) ? parsed.href : '';
      } catch (_) { return ''; }
    };

    function renderQuote(body) {
      summaryList.replaceChildren();
      body.items.forEach(item => {
        const row = document.createElement('div');
        row.className = 'd-flex gap-3 align-items-center';
        const imageUrl = safeImageUrl(item.image);
        if (imageUrl) {
          const image = document.createElement('img');
          image.src = imageUrl;
          image.alt = '';
          image.width = 48;
          image.height = 60;
          image.loading = 'lazy';
          image.className = 'object-fit-cover bg-white';
          row.appendChild(image);
        }
        const details = document.createElement('div');
        const name = document.createElement('div');
        name.className = 'font-serif';
        name.textContent = String(item.name || '');
        const quantity = document.createElement('div');
        quantity.className = 'small text-white-50';
        quantity.textContent = `Qty: ${Number(item.quantity)} × ${money(item.unit_price)} — ${money(item.line_total)}`;
        details.append(name, quantity);
        row.appendChild(details);
        summaryList.appendChild(row);
      });
      setText('summarySubtotal', money(body.totals.subtotal));
      setText('summaryDiscount', money(body.totals.discount));
      setText('summaryShipping', money(body.totals.shipping));
      setText('summaryTax', money(body.totals.tax));
      setText('summaryTotal', money(body.totals.total));
      (body.shipping_methods || []).forEach(method => {
        const fee = document.querySelector(`[data-shipping-fee="${CSS.escape(String(method.code))}"]`);
        if (fee) fee.textContent = money(method.fee);
      });
      errorMessage.hidden = true;
      errorMessage.textContent = '';
    }

    async function requestQuote() {
      const sequence = ++requestSequence;
      const cart = readCheckoutCart();
      setQuoting(true);
      cartPayload.value = '';
      if (cart.length === 0) {
        summaryList.replaceChildren();
        const empty = document.createElement('p');
        empty.textContent = 'Your cart is empty.';
        summaryList.appendChild(empty);
        showError('Add an item to your cart before checkout.');
        return;
      }
      try {
        const response = await fetch('checkout-api.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify({
            action: 'quote', csrf_token: config.csrfToken, items: cart,
            shipping_code: selectedShipping(), promotion_code: promotionInput.value.trim()
          })
        });
        const body = await response.json();
        if (!response.ok || !body.ok) throw new Error(body.error || 'Checkout could not be updated.');
        if (sequence !== requestSequence) return;
        renderQuote(body);
        quotedCartSnapshot = cart;
        cartPayload.value = JSON.stringify(quotedCartSnapshot);
        quoteValid = quotedCartSnapshot.length > 0 && Boolean(form.querySelector('[name="address_id"]:checked'));
        placeOrder.disabled = !quoteValid;
      } catch (error) {
        if (sequence !== requestSequence) return;
        showError(error instanceof Error ? error.message : 'Checkout could not be updated.');
      }
    }

    form.querySelectorAll('[name="shipping_code"]').forEach(control => control.addEventListener('change', requestQuote));
    form.querySelectorAll('[name="address_id"]').forEach(control => control.addEventListener('change', () => {
      placeOrder.disabled = !quoteValid;
    }));
    applyPromotion?.addEventListener('click', requestQuote);
    promotionInput?.addEventListener('input', invalidateQuote);
    promotionInput?.addEventListener('change', invalidateQuote);
    promotionInput?.addEventListener('keydown', event => {
      if (event.key === 'Enter') {
        event.preventDefault();
        requestQuote();
      }
    });
    form.addEventListener('submit', event => {
      if (!quoteValid || quotedCartSnapshot === null) {
        event.preventDefault();
        showError('Update checkout before placing your order.');
      }
    });

    const province = document.getElementById('province-code');
    const district = document.getElementById('district-code');
    const ward = document.getElementById('ward-code');
    if (province && district && ward) {
      fetch(config.locationsUrl, { credentials: 'same-origin' }).then(response => {
        if (!response.ok) throw new Error('Location data unavailable.');
        return response.json();
      }).then(provinces => {
        const replaceOptions = (select, rows, placeholder) => {
          select.replaceChildren(new Option(placeholder, ''));
          rows.forEach(row => select.add(new Option(String(row.name), String(row.code))));
          select.disabled = rows.length === 0;
        };
        const selectedProvince = () => provinces.find(row => String(row.code) === province.value);
        const selectedDistrict = () => (selectedProvince()?.districts || []).find(row => String(row.code) === district.value);
        replaceOptions(province, provinces, 'Choose Province/City');
        province.addEventListener('change', () => {
          replaceOptions(district, selectedProvince()?.districts || [], 'Choose District');
          replaceOptions(ward, [], 'Choose Ward/Commune');
        });
        district.addEventListener('change', () => replaceOptions(ward, selectedDistrict()?.wards || [], 'Choose Ward/Commune'));
      }).catch(() => {
        province.disabled = district.disabled = ward.disabled = true;
        const locationError = document.querySelector('[data-location-error]');
        if (locationError) locationError.hidden = false;
      });
    }

    requestQuote();
  });
})();
