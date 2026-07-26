document.addEventListener('DOMContentLoaded', () => {
  // 1. Copy-to-clipboard handler
  document.addEventListener('click', (e) => {
    const copyBtn = e.target.closest('[data-copy-text], [data-copy-target]');
    if (!copyBtn) return;

    e.preventDefault();
    let textToCopy = '';

    if (copyBtn.dataset.copyText) {
      textToCopy = copyBtn.dataset.copyText;
    } else if (copyBtn.dataset.copyTarget) {
      const targetEl = document.querySelector(copyBtn.dataset.copyTarget);
      if (targetEl) {
        textToCopy = targetEl.innerText || targetEl.textContent || '';
      }
    }

    if (!textToCopy) return;

    const doSuccessFeedback = () => {
      const originalHtml = copyBtn.innerHTML;
      copyBtn.innerHTML = 'Đã chép! ✓';
      copyBtn.classList.remove('btn-outline-secondary', 'btn-outline-primary', 'btn-dark');
      copyBtn.classList.add('btn-success');
      copyBtn.disabled = true;

      setTimeout(() => {
        copyBtn.innerHTML = originalHtml;
        copyBtn.classList.remove('btn-success');
        copyBtn.classList.add('btn-outline-secondary');
        copyBtn.disabled = false;
      }, 2000);
    };

    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(textToCopy)
        .then(doSuccessFeedback)
        .catch(err => {
          console.error('Copy failed:', err);
          fallbackCopyTextToClipboard(textToCopy, doSuccessFeedback);
        });
    } else {
      fallbackCopyTextToClipboard(textToCopy, doSuccessFeedback);
    }
  });

  function fallbackCopyTextToClipboard(text, callback) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.top = '0';
    textArea.style.left = '0';
    textArea.style.position = 'fixed';
    textArea.style.opacity = '0';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    try {
      const successful = document.execCommand('copy');
      if (successful && typeof callback === 'function') callback();
    } catch (err) {
      console.error('Fallback copy failed:', err);
    }
    document.body.removeChild(textArea);
  }

  // 2. SePay Auto-polling & Payment Status Logic
  const config = window.LUMENORA_SEPAY_ORDER;
  if (!config || !config.orderNumber) {
    return;
  }

  let pollInterval = null;

  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, function (m) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
    });
  }

  function onPaymentSuccess(data) {
    if (pollInterval) {
      clearInterval(pollInterval);
      pollInterval = null;
    }

    const pendingSection = document.getElementById('sepayPendingSection');
    const successSection = document.getElementById('sepaySuccessSection');
    const paymentBlock = document.getElementById('sepayPaymentBlock');

    if (pendingSection) {
      pendingSection.style.display = 'none';
      pendingSection.classList.add('d-none');
    }

    if (successSection) {
      successSection.classList.remove('d-none');
      successSection.style.display = 'block';
    } else if (paymentBlock) {
      const newSuccessCard = document.createElement('div');
      newSuccessCard.id = 'sepaySuccessSection';
      newSuccessCard.className = 'alert alert-success text-center p-4 border-0 shadow-sm rounded-3 mt-4';
      newSuccessCard.innerHTML = `
        <div class="display-4 text-success mb-2" style="animation: pulse 1.5s infinite;">🎉</div>
        <h3 class="h4 font-serif fw-bold text-success mb-2">Thanh toán thành công!</h3>
        <p class="mb-0 text-secondary">Hệ thống SePay đã xác nhận thanh toán cho đơn hàng <strong>${escapeHtml(config.orderNumber)}</strong>. Đơn hàng hiện đang được xử lý.</p>
      `;
      paymentBlock.appendChild(newSuccessCard);
    }

    // Update payment status badge/text on page
    const statusBadges = document.querySelectorAll('[data-sepay-status-text]');
    statusBadges.forEach(el => {
      el.textContent = 'paid';
      el.className = 'badge text-bg-success';
    });
  }

  function checkOrderStatus() {
    fetch('api/check-order-status.php?order=' + encodeURIComponent(config.orderNumber), {
      headers: { 'Accept': 'application/json' }
    })
      .then(res => res.json())
      .then(data => {
        if (data.ok && data.paid) {
          onPaymentSuccess(data);
        }
      })
      .catch(err => {
        console.error('Error polling SePay order status:', err);
      });
  }

  // Start initial check and 3000ms polling
  checkOrderStatus();
  pollInterval = setInterval(checkOrderStatus, 3000);

  // 3. Demo Sandbox simulate payment button handler
  const btnSimulate = document.getElementById('btnSimulatePayment');
  if (btnSimulate) {
    btnSimulate.addEventListener('click', (e) => {
      e.preventDefault();

      const originalText = btnSimulate.innerHTML;
      btnSimulate.disabled = true;
      btnSimulate.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Đang xử lý...';

      const formData = new URLSearchParams();
      formData.append('order_number', config.orderNumber);
      if (config.csrfToken) {
        formData.append('csrf_token', config.csrfToken);
      }

      fetch('api/simulate-sepay-payment.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
          'X-CSRF-TOKEN': config.csrfToken || ''
        },
        body: formData
      })
        .then(res => res.json())
        .then(data => {
          if (data.ok) {
            // Trigger status check immediately
            checkOrderStatus();
          } else {
            alert(data.message || 'Giả lập thanh toán không thành công.');
            btnSimulate.disabled = false;
            btnSimulate.innerHTML = originalText;
          }
        })
        .catch(err => {
          console.error('Simulation request failed:', err);
          alert('Đã xảy ra lỗi khi kết nối máy chủ.');
          btnSimulate.disabled = false;
          btnSimulate.innerHTML = originalText;
        });
    });
  }
});
