/**
 * GlowCare Client-Side Business Logic
 * Handles Cart, Wishlist, and Local Storage management.
 */

document.addEventListener('DOMContentLoaded', () => {
    initApp();
});

/**
 * Initializes local storage and updates UI counters
 */
function initApp() {
    if (!localStorage.getItem('glowcare_cart')) {
        localStorage.setItem('glowcare_cart', JSON.stringify([]));
    }
    if (!localStorage.getItem('glowcare_wishlist')) {
        localStorage.setItem('glowcare_wishlist', JSON.stringify([]));
    }
    
    // Auto-clean ghost items with legacy/invalid IDs
    if ((window.VALID_PRODUCT_IDS && Array.isArray(window.VALID_PRODUCT_IDS)) || (window.PRODUCT_MAP && typeof window.PRODUCT_MAP === 'object')) {
        try {
            const cart = JSON.parse(localStorage.getItem('glowcare_cart') || '[]');
            const wishlist = JSON.parse(localStorage.getItem('glowcare_wishlist') || '[]');
            
            if (Array.isArray(cart)) {
                const cleanedCart = cart.filter(item => {
                    if (!item) return false;
                    const id = typeof item === 'string' ? item : item.id;
                    return id && window.VALID_PRODUCT_IDS && window.VALID_PRODUCT_IDS.includes(id);
                });
                if (cart.length !== cleanedCart.length) {
                    localStorage.setItem('glowcare_cart', JSON.stringify(cleanedCart));
                }
            } else {
                localStorage.setItem('glowcare_cart', JSON.stringify([]));
            }
            
            if (Array.isArray(wishlist)) {
                let needsSave = false;
                const cleanedWishlist = [];
                wishlist.forEach(item => {
                    if (!item) {
                        needsSave = true;
                        return;
                    }
                    const id = typeof item === 'string' ? item : item.id;
                    if (id && window.PRODUCT_MAP && window.PRODUCT_MAP[id]) {
                        const dbProduct = window.PRODUCT_MAP[id];
                        if (typeof item === 'string' || !item.name || item.price === undefined || !item.image) {
                            cleanedWishlist.push({
                                id: dbProduct.id,
                                name: dbProduct.name,
                                price: dbProduct.price,
                                image: dbProduct.image
                            });
                            needsSave = true;
                        } else {
                            cleanedWishlist.push(item);
                        }
                    } else if (id && window.VALID_PRODUCT_IDS && window.VALID_PRODUCT_IDS.includes(id)) {
                        cleanedWishlist.push(item);
                    } else {
                        needsSave = true;
                    }
                });
                if (needsSave) {
                    localStorage.setItem('glowcare_wishlist', JSON.stringify(cleanedWishlist));
                }
            } else {
                localStorage.setItem('glowcare_wishlist', JSON.stringify([]));
            }
        } catch (e) {
            console.error("Error cleaning localStorage:", e);
        }
    }
    
    // Theme management
    const savedTheme = localStorage.getItem('glowcare_theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme);

    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('glowcare_theme', next);
            updateThemeIcon(next);
        });
    }
    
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
}

/**
 * Updates the theme toggle icon depending on active theme
 */
function updateThemeIcon(theme) {
    const icon = document.getElementById('themeIcon');
    if (icon) {
        icon.className = theme === 'dark' ? 'fa-regular fa-sun fs-4' : 'fa-regular fa-moon fs-4';
    }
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
    let cart = [];
    try {
        cart = JSON.parse(localStorage.getItem('glowcare_cart') || '[]');
        if (!Array.isArray(cart)) cart = [];
    } catch(e) {
        cart = [];
    }
    
    const existingIndex = cart.findIndex(item => item && item.id === id);
    if (existingIndex > -1) {
        cart[existingIndex].quantity = (cart[existingIndex].quantity || 0) + quantity;
    } else {
        cart.push({ id, name, price: parseFloat(price) || 0, image, quantity });
    }
    
    localStorage.setItem('glowcare_cart', JSON.stringify(cart));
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
    let cart = [];
    try {
        cart = JSON.parse(localStorage.getItem('glowcare_cart') || '[]');
        if (!Array.isArray(cart)) cart = [];
    } catch(e) {
        cart = [];
    }
    cart = cart.filter(item => item && item.id !== id);
    localStorage.setItem('glowcare_cart', JSON.stringify(cart));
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
    let cart = [];
    try {
        cart = JSON.parse(localStorage.getItem('glowcare_cart') || '[]');
        if (!Array.isArray(cart)) cart = [];
    } catch(e) {
        cart = [];
    }
    const index = cart.findIndex(item => item && item.id === id);
    if (index > -1) {
        cart[index].quantity = parseInt(newQty);
        localStorage.setItem('glowcare_cart', JSON.stringify(cart));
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
    let wishlist = [];
    try {
        wishlist = JSON.parse(localStorage.getItem('glowcare_wishlist') || '[]');
        if (!Array.isArray(wishlist)) wishlist = [];
    } catch(e) {
        wishlist = [];
    }
    const existingIndex = wishlist.findIndex(item => item && item.id === id);
    
    if (existingIndex > -1) {
        wishlist = wishlist.filter(item => item && item.id !== id);
        showToast(`Removed "${name}" from wishlist.`);
    } else {
        wishlist.push({ id, name, price: parseFloat(price) || 0, image });
        showToast(`Added "${name}" to wishlist!`);
    }
    
    localStorage.setItem('glowcare_wishlist', JSON.stringify(wishlist));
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
