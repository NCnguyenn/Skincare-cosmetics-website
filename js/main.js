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
    initBackToTop();
}

/**
 * Updates the theme toggle icon depending on active theme
 */
function updateThemeIcon(theme) {
    const icon = document.getElementById('themeIcon');
    if (icon) {
        icon.className = theme === 'dark' ? 'fa-regular fa-sun fs-5' : 'fa-regular fa-moon fs-5';
    }
}

/**
 * Initializes the back-to-top button visibility and click behavior
 */
function initBackToTop() {
    const backToTopBtn = document.getElementById('backToTop');
    if (backToTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        });
        
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
}

/**
 * Updates cart and wishlist counters on Navbar
 */
function updateCounters() {
    const cart = JSON.parse(localStorage.getItem('glowcare_cart') || '[]');
    const wishlist = JSON.parse(localStorage.getItem('glowcare_wishlist') || '[]');
    
    // Sum total quantities in cart
    const totalCartItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    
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
    let cart = JSON.parse(localStorage.getItem('glowcare_cart') || '[]');
    
    const existingIndex = cart.findIndex(item => item.id === id);
    if (existingIndex > -1) {
        cart[existingIndex].quantity += quantity;
    } else {
        cart.push({ id, name, price: parseFloat(price), image, quantity });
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
    let cart = JSON.parse(localStorage.getItem('glowcare_cart') || '[]');
    cart = cart.filter(item => item.id !== id);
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
    let cart = JSON.parse(localStorage.getItem('glowcare_cart') || '[]');
    const index = cart.findIndex(item => item.id === id);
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
    let wishlist = JSON.parse(localStorage.getItem('glowcare_wishlist') || '[]');
    const existingIndex = wishlist.findIndex(item => item.id === id);
    
    if (existingIndex > -1) {
        wishlist = wishlist.filter(item => item.id !== id);
        showToast(`Removed "${name}" from wishlist.`);
    } else {
        wishlist.push({ id, name, price: parseFloat(price), image });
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
    const wishlist = JSON.parse(localStorage.getItem('glowcare_wishlist') || '[]');
    const wishlistIds = wishlist.map(item => item.id);
    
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
