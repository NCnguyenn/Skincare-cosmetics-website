/**
 * Lumenora Client-Side Business Logic
 * Handles Cart, Wishlist, and Local Storage management.
 */

document.addEventListener('DOMContentLoaded', () => {
    initApp();
});

/**
 * Initializes local storage and updates UI counters
 */
function initApp() {
    const storage = window.LumenoraStorage;
    const productMap = window.PRODUCT_MAP || {};
    if (storage) {
        const cart = storage.normalizeCartItems(storage.readJsonStorage('glowcare_cart', []), productMap);
        const wishlist = storage.normalizeWishlistItems(storage.readJsonStorage('glowcare_wishlist', []), productMap);
        storage.writeJsonStorage('glowcare_cart', cart);
        storage.writeJsonStorage('glowcare_wishlist', wishlist);
    } else {
        if (!localStorage.getItem('glowcare_cart')) localStorage.setItem('glowcare_cart', JSON.stringify([]));
        if (!localStorage.getItem('glowcare_wishlist')) localStorage.setItem('glowcare_wishlist', JSON.stringify([]));
    }

    // Default to light theme explicitly
    document.documentElement.setAttribute('data-theme', 'light');

    // Scroll-reveal via IntersectionObserver
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-revealed');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

    updateCounters();
    syncWishlistUI();
    initSearchModal();
    initBackToTop();
    initKineticRunway();
    initStickyHeader();
    initShopMagazine();
    initHomeProductConveyor();
}

function initHomeProductConveyor() {
    const root = document.querySelector('[data-home-conveyor]');
    if (!root) return;

    const viewport = root.querySelector('[data-home-conveyor-viewport]');
    const track = root.querySelector('[data-home-conveyor-track]');
    const previous = root.querySelector('[data-home-conveyor-prev]');
    const next = root.querySelector('[data-home-conveyor-next]');
    const status = root.querySelector('[data-home-conveyor-status]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (!viewport || !track) return;

    let paused = false;
    let animationFrame = 0;
    let lastTimestamp = 0;

    const stepSize = () => {
        const slide = track.querySelector('.ec-home-new-edit__slide');
        if (!slide) return viewport.clientWidth;
        const gap = Number.parseFloat(window.getComputedStyle(track).columnGap) || 0;
        return slide.getBoundingClientRect().width + gap;
    };

    const announce = () => {
        if (!status) return;
        const index = Math.round(viewport.scrollLeft / Math.max(stepSize(), 1)) + 1;
        status.textContent = `Showing product ${Math.min(index, track.children.length)} of ${track.children.length}.`;
    };

    const move = (direction) => {
        viewport.scrollBy({
            left: stepSize() * direction,
            behavior: reducedMotion.matches ? 'auto' : 'smooth'
        });
        window.setTimeout(announce, reducedMotion.matches ? 0 : 350);
    };

    previous?.addEventListener('click', () => move(-1));
    next?.addEventListener('click', () => move(1));

    root.addEventListener('mouseenter', () => { paused = true; });
    root.addEventListener('mouseleave', () => { paused = false; });
    root.addEventListener('focusin', () => { paused = true; });
    root.addEventListener('focusout', (event) => {
        if (!root.contains(event.relatedTarget)) paused = false;
    });

    const animate = (timestamp) => {
        const delta = lastTimestamp ? timestamp - lastTimestamp : 0;
        lastTimestamp = timestamp;

        if (!paused && !reducedMotion.matches && viewport.scrollWidth > viewport.clientWidth) {
            viewport.scrollLeft += Math.min(delta * 0.018, 1.1);
            if (viewport.scrollLeft >= viewport.scrollWidth - viewport.clientWidth - 1) {
                viewport.scrollLeft = 0;
            }
        }

        animationFrame = window.requestAnimationFrame(animate);
    };

    if (!reducedMotion.matches) {
        animationFrame = window.requestAnimationFrame(animate);
    }

    reducedMotion.addEventListener?.('change', (event) => {
        window.cancelAnimationFrame(animationFrame);
        animationFrame = 0;
        if (!event.matches) animationFrame = window.requestAnimationFrame(animate);
    });
}

/**
 * Initializes the back-to-top button visibility and click behavior
 */
function initBackToTop() {
    const backToTopBtn = document.getElementById('backToTop');
    if (backToTopBtn) {
        const sentinel = document.createElement('div');
        sentinel.setAttribute('aria-hidden', 'true');
        sentinel.style.position = 'absolute';
        sentinel.style.top = '320px';
        sentinel.style.width = '1px';
        sentinel.style.height = '1px';
        sentinel.style.pointerEvents = 'none';
        document.body.prepend(sentinel);

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                backToTopBtn.classList.toggle('show', !entry.isIntersecting);
            });
        });

        observer.observe(sentinel);

        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
}

/**
 * Pauses kinetic product runways while users interact with them.
 */
function initKineticRunway() {
    const runways = document.querySelectorAll('[data-kinetic-runway]');
    runways.forEach(runway => {
        const pause = () => runway.classList.add('is-paused');
        const resume = () => runway.classList.remove('is-paused');

        runway.addEventListener('mouseenter', pause);
        runway.addEventListener('mouseleave', resume);
        runway.addEventListener('focusin', pause);
        runway.addEventListener('focusout', resume);
    });
}

/**
 * Adds/removes 'header-scrolled' class on the site header for scroll-aware styling.
 */
function initStickyHeader() {
    const header = document.querySelector('.site-header');
    if (!header) return;

    let ticking = false;
    const threshold = 80;

    const onScroll = () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                header.classList.toggle('header-scrolled', window.scrollY > threshold);
                ticking = false;
            });
            ticking = true;
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    // Set initial state
    onScroll();
}

/**
 * Initializes drag/touch scroll support for the editorial conveyor belt.
 */
function initEditorialConveyor() {
    const conveyor = document.querySelector('[data-editorial-conveyor]');
    if (!conveyor) return;

    let isDown = false;
    let startX = 0;
    let scrollStart = 0;

    // Mouse drag
    conveyor.addEventListener('mousedown', (e) => {
        isDown = true;
        conveyor.classList.add('is-dragging');
        startX = e.pageX;
        scrollStart = conveyor.scrollLeft;
        e.preventDefault();
    });

    document.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        const dx = e.pageX - startX;
        conveyor.scrollLeft = scrollStart - dx;
    });

    document.addEventListener('mouseup', () => {
        if (isDown) {
            isDown = false;
            conveyor.classList.remove('is-dragging');
        }
    });

    // Touch support
    conveyor.addEventListener('touchstart', (e) => {
        isDown = true;
        conveyor.classList.add('is-dragging');
        startX = e.touches[0].pageX;
        scrollStart = conveyor.scrollLeft;
    }, { passive: true });

    conveyor.addEventListener('touchmove', (e) => {
        if (!isDown) return;
        const dx = e.touches[0].pageX - startX;
        conveyor.scrollLeft = scrollStart - dx;
    }, { passive: true });

    conveyor.addEventListener('touchend', () => {
        if (isDown) {
            isDown = false;
            conveyor.classList.remove('is-dragging');
        }
    });
}

function escapeHtml(value) {
    return String(value || '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    }[char]));
}

/**
 * Initializes home-page quick view cards without touching the shop modal.
 */
function initHomeQuickView() {
    const modal = document.getElementById('quickViewModal');
    const triggers = document.querySelectorAll('.qam-home .qam-quick-view-btn[data-qv-id]');
    if (!modal || triggers.length === 0) return;

    const imageSlot = modal.querySelector('[data-qv-image]');
    const infoSlot = modal.querySelector('[data-qv-info]');
    const closeButtons = modal.querySelectorAll('[data-qv-close]');
    const closeButton = modal.querySelector('.qam-qv-close');
    let lastActiveTrigger = null;

    function productFromTrigger(trigger) {
        return {
            id: trigger.getAttribute('data-qv-id') || '',
            name: trigger.getAttribute('data-qv-name') || '',
            price: parseFloat(trigger.getAttribute('data-qv-price') || '0'),
            image: trigger.getAttribute('data-qv-image') || '',
            description: trigger.getAttribute('data-qv-description') || '',
            type: trigger.getAttribute('data-qv-type') || '',
            skinType: trigger.getAttribute('data-qv-skin-type') || '',
            rating: trigger.getAttribute('data-qv-rating') || '',
            reviews: trigger.getAttribute('data-qv-reviews') || '0',
            url: trigger.getAttribute('data-qv-url') || '#'
        };
    }

    function openQuickView(product, trigger) {
        lastActiveTrigger = trigger;
        const category = [product.type, product.skinType].filter(Boolean).join(' / ');
        const price = Number.isFinite(product.price) ? product.price : 0;

        if (imageSlot) {
            imageSlot.innerHTML = `<img src="${escapeHtml(product.image)}" alt="${escapeHtml(product.name)}" />`;
        }

        if (infoSlot) {
            infoSlot.innerHTML = `
                <span class="qam-qv-category">${escapeHtml(category)}</span>
                <h2 class="qam-qv-title" id="quickViewTitle">${escapeHtml(product.name)}</h2>
                <div class="qam-card-rating" aria-label="${escapeHtml(product.rating)} out of 5 from ${escapeHtml(product.reviews)} reviews">
                    <span class="qam-stars" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                    <span class="qam-rating-text">${escapeHtml(product.rating)} (${escapeHtml(product.reviews)})</span>
                </div>
                <div class="qam-qv-price">$${price.toFixed(2)}</div>
                <p class="qam-qv-description">${escapeHtml(product.description)}</p>
                <div class="qam-qv-actions">
                    <button
                        class="qam-qv-cart"
                        type="button"
                        data-action="add-cart"
                        data-id="${escapeHtml(product.id)}"
                        data-name="${escapeHtml(product.name)}"
                        data-price="${price.toFixed(2)}"
                        data-image="${escapeHtml(product.image)}"
                    >
                        Add To Cart
                    </button>
                    <a class="qam-qv-link" href="${escapeHtml(product.url)}">View Details</a>
                </div>
            `;
        }

        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('qam-qv-open');
        if (closeButton) closeButton.focus();
    }

    function closeQuickView() {
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('qam-qv-open');
        if (lastActiveTrigger) {
            lastActiveTrigger.focus();
            lastActiveTrigger = null;
        }
    }

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            openQuickView(productFromTrigger(trigger), trigger);
        });
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            closeQuickView();
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.getAttribute('aria-hidden') === 'false') {
            closeQuickView();
        }
    });
}

/**
 * Adds a persistent pause/play control to the home best-seller conveyor.
 */
function initHomeConveyorToggle() {
    const conveyor = document.querySelector('[data-editorial-conveyor]');
    const toggle = document.querySelector('[data-conveyor-toggle]');
    if (!conveyor || !toggle) return;

    const icon = toggle.querySelector('i');
    let paused = false;

    function renderState() {
        conveyor.classList.toggle('is-paused', paused);
        toggle.setAttribute('aria-label', paused ? 'Play best seller carousel' : 'Pause best seller carousel');
        if (icon) {
            icon.classList.toggle('fa-pause', !paused);
            icon.classList.toggle('fa-play', paused);
        }
    }

    toggle.addEventListener('click', () => {
        paused = !paused;
        renderState();
    });

    renderState();
}

/**
 * Adds a restrained hero media parallax that respects reduced motion.
 */
function initHomeHeroParallax() {
    const media = document.querySelector('.qam-home .qam-hero-media');
    if (!media || !('IntersectionObserver' in window)) return;

    const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (motionQuery.matches) return;

    let isVisible = false;
    let ticking = false;

    function updateParallax() {
        const rect = media.getBoundingClientRect();
        const offset = Math.max(-120, Math.min(120, -rect.top));
        media.style.setProperty('--scroll-y', `${offset}px`);
        ticking = false;
    }

    function requestUpdate() {
        if (!isVisible || ticking) return;
        ticking = true;
        window.requestAnimationFrame(updateParallax);
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            isVisible = entry.isIntersecting;
            if (isVisible) requestUpdate();
        });
    }, { threshold: 0 });

    observer.observe(media);
    window.addEventListener('scroll', requestUpdate, { passive: true });
    window.addEventListener('resize', requestUpdate);
}

/**
 * Updates cart and wishlist counters on Navbar
 */
function updateCounters() {
    let cart = [];
    let wishlist = [];
    try {
        cart = JSON.parse(localStorage.getItem('glowcare_cart') || '[]');
        if (!Array.isArray(cart)) cart = [];
    } catch(e) {
        cart = [];
    }
    try {
        wishlist = JSON.parse(localStorage.getItem('glowcare_wishlist') || '[]');
        if (!Array.isArray(wishlist)) wishlist = [];
    } catch(e) {
        wishlist = [];
    }

    // Sum total quantities in cart
    const totalCartItems = cart.reduce((sum, item) => {
        const qty = item && typeof item === 'object' ? parseInt(item.quantity) || 0 : 0;
        return sum + qty;
    }, 0);

    const cartCountEl = document.getElementById('cartCount');
    const wishlistCountEl = document.getElementById('wishlistCount');

    if (cartCountEl) {
        const currentCartCount = parseInt(cartCountEl.innerText) || 0;
        if (currentCartCount !== totalCartItems) {
            cartCountEl.innerText = totalCartItems;
            pulseBadge(cartCountEl);
        }
    }

    if (wishlistCountEl) {
        const currentWishlistCount = parseInt(wishlistCountEl.innerText) || 0;
        if (currentWishlistCount !== wishlist.length) {
            wishlistCountEl.innerText = wishlist.length;
            pulseBadge(wishlistCountEl);
        }
    }
}

/**
 * Triggers a scale pulse animation on a badge element
 * @param {HTMLElement} el - The badge element to animate
 */
function pulseBadge(el) {
    if (!el) return;
    el.classList.remove('badge-pulse');
    // Force DOM reflow to restart CSS animation
    void el.offsetWidth;
    el.classList.add('badge-pulse');
}

/**
 * Adds a product to the cart
 * @param {string} id - Product ID
 * @param {string} name - Product Name
 * @param {number} price - Product Price
 * @param {string} image - Product Image URL
 * @param {number} quantity - Quantity to add
 */
function addToCart(id, name, price, image, quantity = 1) {
    const storage = window.LumenoraStorage;
    const productMap = window.PRODUCT_MAP || {};
    let cart = storage
        ? storage.normalizeCartItems(storage.readJsonStorage('glowcare_cart', []), productMap)
        : [];

    if (storage && !productMap[id]) {
        showToast('This product is no longer available.', 'error');
        return;
    }

    const existingIndex = cart.findIndex(item => item && item.id === id);
    if (existingIndex > -1) {
        cart[existingIndex].quantity = Math.min(99, cart[existingIndex].quantity + quantity);
    } else {
        cart.push({ id, quantity: Math.min(99, Math.max(1, Number.parseInt(quantity, 10) || 1)) });
    }

    if (storage) {
        storage.writeJsonStorage('glowcare_cart', storage.normalizeCartItems(cart, productMap));
    } else {
        localStorage.setItem('glowcare_cart', JSON.stringify(cart));
    }
    updateCounters();

    showToast(`Added "${name}" to cart!`);

    // Dispatch custom event for pages that are listening (e.g. cart.php)
    window.dispatchEvent(new CustomEvent('cartUpdated'));
}

/**
 * Removes a product from the cart
 * @param {string} id - Product ID
 */
function removeFromCart(id) {
    const storage = window.LumenoraStorage;
    let cart = storage
        ? storage.normalizeCartItems(storage.readJsonStorage('glowcare_cart', []), window.PRODUCT_MAP || {})
        : [];
    cart = cart.filter(item => item && item.id !== id);
    if (storage) storage.writeJsonStorage('glowcare_cart', cart);
    else localStorage.setItem('glowcare_cart', JSON.stringify(cart));
    updateCounters();
    window.dispatchEvent(new CustomEvent('cartUpdated'));
}

/**
 * Updates quantity of a product in the cart
 * @param {string} id - Product ID
 * @param {number} newQty - New quantity
 */
function updateCartQuantity(id, newQty) {
    if (newQty <= 0) {
        removeFromCart(id);
        return;
    }
    const storage = window.LumenoraStorage;
    let cart = storage
        ? storage.normalizeCartItems(storage.readJsonStorage('glowcare_cart', []), window.PRODUCT_MAP || {})
        : [];
    const index = cart.findIndex(item => item && item.id === id);
    if (index > -1) {
        cart[index].quantity = Math.min(99, parseInt(newQty, 10));
        if (storage) storage.writeJsonStorage('glowcare_cart', cart);
        else localStorage.setItem('glowcare_cart', JSON.stringify(cart));
        updateCounters();
        window.dispatchEvent(new CustomEvent('cartUpdated'));
    }
}

/**
 * Clears the cart
 */
function clearCart() {
    localStorage.setItem('glowcare_cart', JSON.stringify([]));
    updateCounters();
    window.dispatchEvent(new CustomEvent('cartUpdated'));
}

/**
 * Toggles a product in/out of the wishlist
 */
function toggleWishlist(id, name, price, image) {
    const storage = window.LumenoraStorage;
    const productMap = window.PRODUCT_MAP || {};
    let wishlist = storage
        ? storage.normalizeWishlistItems(storage.readJsonStorage('glowcare_wishlist', []), productMap)
        : [];
    if (storage && !productMap[id]) {
        showToast('This product is no longer available.', 'error');
        return;
    }
    const existingIndex = wishlist.findIndex(item => item && item.id === id);

    if (existingIndex > -1) {
        wishlist = wishlist.filter(item => item && item.id !== id);
        showToast(`Removed "${name}" from wishlist.`);
    } else {
        wishlist.push({ id });
        showToast(`Added "${name}" to wishlist!`);
    }

    if (storage) storage.writeJsonStorage('glowcare_wishlist', storage.normalizeWishlistItems(wishlist, productMap));
    else localStorage.setItem('glowcare_wishlist', JSON.stringify(wishlist));
    updateCounters();
    syncWishlistUI();
    window.dispatchEvent(new CustomEvent('wishlistUpdated'));
}

/**
 * Synchronizes heart buttons color state on the page with current wishlist status
 */
function syncWishlistUI() {
    let wishlist = [];
    try {
        wishlist = JSON.parse(localStorage.getItem('glowcare_wishlist') || '[]');
        if (!Array.isArray(wishlist)) wishlist = [];
    } catch(e) {
        wishlist = [];
    }
    const wishlistIds = wishlist.map(item => item && (typeof item === 'string' ? item : item.id)).filter(Boolean);

    const wishlistBtns = document.querySelectorAll('[data-wishlist-id]');
    wishlistBtns.forEach(btn => {
        const id = btn.getAttribute('data-wishlist-id');
        const icon = btn.querySelector('i');

        if (wishlistIds.includes(id)) {
            btn.classList.add('active');
            if (icon) {
                icon.className = 'fa-solid fa-heart text-secondary-custom';
            }
        } else {
            btn.classList.remove('active');
            if (icon) {
                icon.className = 'fa-regular fa-heart';
            }
        }
    });
}

/**
 * Displays a premium glassmorphism notification toast
 * @param {string} message - Notification text
 * @param {string} type - 'success' or 'error'
 */
function showToast(message, type = 'success') {
    // Get or create container
    let container = document.getElementById('glowcare-toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'glowcare-toast-container';
        container.className = 'toast-container-custom';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast-custom ${type === 'error' ? 'toast-error' : ''}`;

    const iconClass = type === 'error'
        ? 'fa-solid fa-circle-exclamation text-secondary-custom'
        : 'fa-solid fa-circle-check text-primary-custom';

    toast.innerHTML = `
        <i class="${iconClass}" style="font-size: 16px;"></i>
        <span class="text-charcoal" style="font-size: 12px; font-weight: 500;">${message}</span>
        <div class="toast-progress"></div>
    `;

    container.appendChild(toast);

    // Trigger slide-in animation smoothly using requestAnimationFrame
    requestAnimationFrame(() => {
        toast.style.opacity = '1';
        toast.style.transform = 'translateX(0)';
    });

    // Dismiss after 3s (matches progress bar animation length)
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(20px)';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}
// Delegated Event Listener for Cart & Wishlist Actions
document.addEventListener('click', (e) => {
    const cartBtn = e.target.closest('[data-action="add-cart"]');
    if (cartBtn) {
        addToCart(cartBtn.dataset.id, cartBtn.dataset.name,
                  parseFloat(cartBtn.dataset.price), cartBtn.dataset.image);
    }
    const wishBtn = e.target.closest('[data-action="toggle-wish"]');
    if (wishBtn) {
        toggleWishlist(wishBtn.dataset.id, wishBtn.dataset.name,
                       parseFloat(wishBtn.dataset.price), wishBtn.dataset.image);
    }
});

/**
 * Creates and returns a debounced version of the passed function which delays
 * execution until after 'delay' milliseconds have elapsed since the last call.
 *
 * @param {Function} fn - The function to debounce.
 * @param {number} delay - The delay in milliseconds.
 * @return {Function} The debounced function.
 */
function debounce(fn, delay) {
    let timeoutId;
    return function (...args) {
        if (timeoutId) {
            clearTimeout(timeoutId);
        }
        timeoutId = setTimeout(() => {
            fn.apply(this, args);
        }, delay);
    };
}

/**
 * Initializes the Search Mega-Menu Modal
 */
function initSearchModal() {
    const searchModalTrigger = document.getElementById('searchModalTrigger');
    const searchModal = document.getElementById('searchModal');
    const closeSearchModal = document.getElementById('closeSearchModal');
    const megaSearchInput = document.getElementById('megaSearchInput');

    if (!searchModal || !searchModalTrigger || !closeSearchModal) return;

    // Open Modal
    searchModalTrigger.addEventListener('click', (e) => {
        e.preventDefault();
        searchModal.classList.add('active');
        // Prevent body scrolling
        document.body.style.overflow = 'hidden';

        // Focus the input slightly after animation starts
        setTimeout(() => {
            if (megaSearchInput) megaSearchInput.focus();
        }, 100);
    });

    // Close Modal via X button
    closeSearchModal.addEventListener('click', () => {
        closeModal();
    });

    // Close Modal via overlay click
    searchModal.addEventListener('click', (e) => {
        if (e.target === searchModal || e.target.closest('.container-fluid') === searchModal.firstElementChild && !e.target.closest('.row')) {
            // Adjust condition depending on padding clicks vs inner content
            // The simplest is checking if target is the modal backdrop itself
            if (e.target === searchModal) {
                 closeModal();
            }
        }
    });

    // Close via Esc key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && searchModal.classList.contains('active')) {
            closeModal();
        }
    });

    function closeModal() {
        searchModal.classList.remove('active');
        document.body.style.overflow = '';
        if (megaSearchInput) megaSearchInput.value = ''; // Optional clear on close
    }
}

/**
 * Shop Magazine Interactions
 */
function initShopMagazine() {
    if (!document.querySelector('[data-shop-magazine]')) return;
    initShopFilterDrawer();
    initShopFilterAutoSubmit();
}

function initShopFilterDrawer() {
    const trigger = document.getElementById('filterDrawerTrigger');
    const drawer = document.getElementById('filterDrawer');
    const panel = drawer?.querySelector('.qam-filter-drawer-panel');
    const closeButton = drawer?.querySelector('.qam-filter-drawer-close');
    const closeButtons = drawer?.querySelectorAll('[data-filter-close]') || [];
    let lastActiveTrigger = null;

    if (!trigger || !drawer || !panel) return;

    function openDrawer(focusTarget = null) {
        lastActiveTrigger = document.activeElement;
        drawer.setAttribute('aria-hidden', 'false');
        trigger.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
        window.requestAnimationFrame(() => {
            if (focusTarget instanceof HTMLElement) {
                focusTarget.focus();
            } else {
                closeButton?.focus();
            }
        });
    }

    function closeDrawer() {
        drawer.setAttribute('aria-hidden', 'true');
        trigger.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
        if (lastActiveTrigger instanceof HTMLElement) {
            lastActiveTrigger.focus();
        } else {
            trigger.focus();
        }
        lastActiveTrigger = null;
    }

    trigger.addEventListener('click', (event) => {
        event.preventDefault();
        const isOpen = drawer.getAttribute('aria-hidden') === 'false';
        isOpen ? closeDrawer() : openDrawer();
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            closeDrawer();
        });
    });

    function openBrandFilterFromHash() {
        if (window.location.hash !== '#brand-filter') return;
        const brandGroup = document.getElementById('brand-filter');
        if (!(brandGroup instanceof HTMLDetailsElement)) return;
        brandGroup.open = true;
        openDrawer(brandGroup.querySelector('summary'));
    }

    openBrandFilterFromHash();
    window.addEventListener('hashchange', openBrandFilterFromHash);

    document.addEventListener('keydown', (event) => {
        if (drawer.getAttribute('aria-hidden') !== 'false') return;

        if (event.key === 'Escape') {
            event.preventDefault();
            closeDrawer();
            return;
        }

        if (event.key === 'Tab') {
            const focusable = [...panel.querySelectorAll(
                'button:not([disabled]), a[href], input:not([disabled]), select:not([disabled]), summary, [tabindex]:not([tabindex="-1"])'
            )].filter((element) => element.getClientRects().length > 0);
            if (!focusable.length) return;

            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });
}

function initShopQuickView() {
    const quickView = document.getElementById('shopQuickView');
    const closeBtns = document.querySelectorAll('[data-quick-view-close]');

    if (!quickView) return;

    let lastActiveTrigger = null;

    function openQuickView(productData, triggerElement) {
        lastActiveTrigger = triggerElement;

        const mediaContainer = quickView.querySelector('.qam-quick-view-media');
        const copyContainer = quickView.querySelector('.qam-quick-view-copy');

        if (!mediaContainer || !copyContainer) return;

        let badgesHtml = window.LumenoraProductTags
            ? window.LumenoraProductTags.render(productData.tag)
            : '';
        if (parseFloat(productData.rating) > 0) {
            badgesHtml += `<span class="qam-badge qam-badge-rating"><i class="fa-solid fa-star"></i> ${productData.rating}</span>`;
        }

        mediaContainer.innerHTML = `
            <img src="${productData.image}" alt="${productData.name}" />
            <div class="qam-product-badges">${badgesHtml}</div>
        `;

        copyContainer.innerHTML = `
            <div class="qam-qv-badge-row">
                <span class="product-category-label" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.15em; color: var(--shop-muted);">${productData.category || ''} / ${productData.type || ''}</span>
            </div>
            <h2 class="qam-qv-title" id="shopQuickViewTitle">${productData.name}</h2>
            <div class="qam-qv-price">$${parseFloat(productData.price).toFixed(2)}</div>

            <div class="qam-qv-meta">
                <span class="qam-qv-rating-stars">
                    <i class="fa-solid fa-star" style="color: #ffc107;"></i> ${productData.rating}
                    <span style="color: var(--shop-muted); font-weight: normal; margin-left: 0.25rem;">(${productData.reviews} reviews)</span>
                </span>
                ${productData.skinType ? `<span class="qam-qv-skin">• Compatible: ${productData.skinType}</span>` : ''}
            </div>

            <p class="qam-qv-description">${productData.description}</p>

            <div class="qam-qv-actions">
                <button
                    data-action="add-cart"
                    data-id="${productData.id}"
                    data-name="${productData.name}"
                    data-price="${productData.price}"
                    data-image="${productData.image}"
                    class="qam-btn qam-btn-primary"
                    style="padding: 0.85rem 2rem; font-size: 11px; letter-spacing: 0.2em;"
                >
                    Add to Cart
                </button>
                <a href="product.php?id=${encodeURIComponent(productData.id)}" class="qam-qv-details-link">
                    View Full Details &rarr;
                </a>
            </div>
        `;

        quickView.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        const closeBtn = quickView.querySelector('.qam-quick-view-close');
        if (closeBtn) closeBtn.focus();
    }

    function closeQuickView() {
        quickView.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';

        if (lastActiveTrigger) {
            lastActiveTrigger.focus();
            lastActiveTrigger = null;
        }
    }

    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('.qam-quick-view-trigger');
        if (!trigger) return;

        e.preventDefault();

        const cardContainer = trigger.closest('.qam-standard-card, .qam-feature-card');
        let category = '';
        if (cardContainer) {
            const catLabel = cardContainer.querySelector('.product-category-label, .qam-feature-card-type');
            if (catLabel) {
                category = catLabel.textContent.split('/')[0].trim();
            }
        }

        const productData = {
            id: trigger.getAttribute('data-product-id'),
            name: trigger.getAttribute('data-product-name'),
            price: trigger.getAttribute('data-product-price'),
            image: trigger.getAttribute('data-product-image'),
            description: trigger.getAttribute('data-product-description'),
            rating: trigger.getAttribute('data-product-rating'),
            reviews: trigger.getAttribute('data-product-reviews'),
            type: trigger.getAttribute('data-product-type'),
            skinType: trigger.getAttribute('data-product-skin-type'),
            category: category
        };
        openQuickView(productData, trigger);
    });

    closeBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            closeQuickView();
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && quickView.getAttribute('aria-hidden') === 'false') {
            closeQuickView();
        }
    });
}

function initShopPriceRanges() {
    const sliders = document.querySelectorAll('.qam-price-range');
    sliders.forEach(slider => {
        slider.addEventListener('input', (e) => {
            const valSpanId = e.target.id === 'desktop-max-price' ? 'desktop-price-val' : 'mobile-price-val';
            const valSpan = document.getElementById(valSpanId);
            if (valSpan) {
                valSpan.textContent = '$' + e.target.value;
            }
        });
    });
}

function initShopFilterAutoSubmit() {
    const form = document.querySelector('[data-shop-filter-form]');
    if (!form) return;

    let searchTimer;
    let rangeTimer;
    const submit = () => form.requestSubmit();

    form.querySelectorAll('[data-filter-accordion]').forEach((accordion) => {
        accordion.addEventListener('toggle', () => {
            accordion.dataset.open = accordion.open ? 'true' : 'false';
        });
    });

    form.querySelectorAll('input[type="checkbox"][data-shop-filter-auto-submit]').forEach((input) => {
        input.addEventListener('change', submit);
    });

    const search = form.querySelector('input[type="search"][data-shop-filter-auto-submit]');
    if (search) {
        search.addEventListener('input', () => {
            window.clearTimeout(searchTimer);
            searchTimer = window.setTimeout(submit, 350);
        });
    }

    const range = form.querySelector('input[type="range"][data-shop-filter-auto-submit]');
    if (range) {
        const output = form.querySelector('[data-price-output]');
        range.addEventListener('input', () => {
            if (output) output.textContent = `$${range.value}`;
            window.clearTimeout(rangeTimer);
            rangeTimer = window.setTimeout(submit, 250);
        });
    }
}
