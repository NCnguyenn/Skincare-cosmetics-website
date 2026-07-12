<?php
require_once 'header.php';

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Wishlist']
];
require __DIR__ . '/partials/breadcrumb.php';
?>

<div class="bg-background" style="min-height: 80vh;">
  <div class="container py-5 mt-lg-5">
    
    <!-- Empty Wishlist State -->
    <div id="emptyWishlistState" class="d-none text-center py-5 d-flex flex-column align-items-center justify-content-center" style="min-height: 60vh;">
      <div class="mb-4 border border-charcoal-30 d-flex align-items-center justify-content-center mx-auto text-charcoal-50 bg-light" style="width: 96px; height: 96px; background-color: rgba(46, 46, 46, 0.03) !important;">
        <i class="fa-regular fa-heart fa-2x"></i>
      </div>
      <h1 class="font-serif fs-2 text-charcoal mb-3">Your wishlist is empty</h1>
      <p class="small text-uppercase fw-bold text-charcoal-60 mb-4 mx-auto leading-relaxed" style="max-width: 450px; letter-spacing: 0.1em; font-size: 11px;">
        Found something you like? Add items to your wishlist to keep track of them for later.
      </p>
      <a href="shop.php" class="btn btn-premium px-4 py-3 shadow-sm">
        Discover Products
      </a>
    </div>

    <!-- Active Wishlist State -->
    <div id="wishlistContent">
      <div class="d-flex justify-content-between align-items-end mb-5 border-b border-charcoal-10 pb-3">
        <h1 class="font-serif fs-2 text-charcoal mb-0">My Wishlist <span id="wishlistHeaderQty" class="text-secondary-custom font-serif">(0)</span></h1>
        <div class="position-relative d-none d-sm-block">
          <i class="fa-solid fa-magnifying-glass position-absolute start-0 top-50 translate-middle-y ms-3 text-charcoal-50" style="font-size: 13px;"></i>
          <input type="text" oninput="debouncedSearch(this.value)" placeholder="Search wishlist..." class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent text-charcoal py-2 ps-5 pe-3" style="font-size: 13px; width: 260px; box-shadow: none;" />
        </div>
      </div>

      <div id="wishlistGrid" class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        <!-- JS will render items here -->
        <?php for ($i = 0; $i < 4; $i++): ?>
          <div class="col d-flex flex-column mb-4">
            <div class="skeleton mb-3" style="aspect-ratio: 4/5; border-radius: 0;"></div>
            <div class="d-flex flex-column align-items-center gap-2 text-center">
              <div class="skeleton" style="height: 10px; width: 30%;"></div>
              <div class="skeleton" style="height: 18px; width: 80%;"></div>
              <div class="skeleton mt-2" style="height: 14px; width: 40%;"></div>
            </div>
          </div>
        <?php endfor; ?>
      </div>
    </div>

  </div>
</div>

<script>
let debouncedSearch = () => {};

document.addEventListener('DOMContentLoaded', () => {
    if (typeof debounce === 'function') {
        debouncedSearch = debounce(searchWishlist, 220);
    }
    renderWishlistPage();
    window.addEventListener('wishlistUpdated', renderWishlistPage);
});

function renderWishlistPage() {
    let wishlist = [];
    try {
        wishlist = JSON.parse(localStorage.getItem('glowcare_wishlist') || '[]');
        if (!Array.isArray(wishlist)) wishlist = [];
    } catch(e) {
        wishlist = [];
    }
    
    // Auto-clean invalid IDs and hydrate legacy formats (like strings or missing name/price)
    if (window.PRODUCT_MAP && typeof window.PRODUCT_MAP === 'object') {
        let needsSave = false;
        const cleanedWishlist = [];
        
        wishlist.forEach(item => {
            if (!item) {
                needsSave = true;
                return;
            }
            const id = typeof item === 'string' ? item : item.id;
            if (id && window.PRODUCT_MAP[id]) {
                const dbProduct = window.PRODUCT_MAP[id];
                // Hydrate if it's a string, or is missing critical properties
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
            } else {
                needsSave = true; // Invalid or legacy ID not in DB
            }
        });
        
        if (needsSave) {
            wishlist = cleanedWishlist;
            localStorage.setItem('glowcare_wishlist', JSON.stringify(wishlist));
            // Update navbar badge count
            const wishlistCountEl = document.getElementById('wishlistCount');
            if (wishlistCountEl) {
                wishlistCountEl.innerText = wishlist.length;
            }
        }
    }
    
    const emptyState = document.getElementById('emptyWishlistState');
    const contentState = document.getElementById('wishlistContent');
    const grid = document.getElementById('wishlistGrid');
    
    // Filter out items missing critical render properties (double check)
    const validItems = wishlist.filter(item => item && item.id && item.name);
    
    if (wishlist.length !== validItems.length) {
        wishlist = validItems;
        localStorage.setItem('glowcare_wishlist', JSON.stringify(wishlist));
        const wishlistCountEl = document.getElementById('wishlistCount');
        if (wishlistCountEl) {
            wishlistCountEl.innerText = wishlist.length;
        }
    }
    
    if (wishlist.length === 0) {
        if (grid) grid.innerHTML = ''; // Clear skeleton loaders
        emptyState.classList.remove('d-none');
        contentState.classList.add('d-none');
        return;
    }
    
    emptyState.classList.add('d-none');
    contentState.classList.remove('d-none');
    
    const headerQtyEl = document.getElementById('wishlistHeaderQty');
    if (headerQtyEl) {
        headerQtyEl.innerText = `(${wishlist.length})`;
    }
    
    try {
        populateGrid(wishlist);
    } catch (err) {
        console.error("Error populating wishlist grid:", err);
        if (grid) grid.innerHTML = ''; // Clear skeletons on error
        emptyState.classList.remove('d-none');
        contentState.classList.add('d-none');
    }
}

function populateGrid(items) {
    const grid = document.getElementById('wishlistGrid');
    if (!grid) return;
    grid.innerHTML = '';
    
    items.forEach(product => {
        if (!product || !product.id || !product.name) return; // Skip invalid products
        const card = document.createElement('div');
        card.className = 'col group d-flex flex-column wishlist-item-card mb-4';
        card.setAttribute('data-name', product.name.toLowerCase());
        
        const safeName = product.name.replace(/'/g, "\\'");
        const safePrice = parseFloat(product.price) || 0;
        const safeImage = product.image || '';
        
        card.innerHTML = `
          <div class="position-relative bg-white overflow-hidden border border-charcoal-10 mb-3" style="aspect-ratio: 4/5;">
            <a href="product.php?id=${product.id}">
              <img src="${safeImage}" alt="${product.name}" width="300" height="375" loading="lazy" class="w-100 h-100 object-fit-cover transition-transform duration-700" style="transition: transform 0.7s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'" />
            </a>
            
            <!-- Remove from wishlist button -->
            <button 
              onclick="toggleWishlist('${product.id}', '${safeName}', ${safePrice}, '${safeImage}')"
              class="wishlist-btn position-absolute top-0 end-0 m-3 p-2 bg-white rounded-circle shadow-sm border-0 z-3 text-secondary-custom active"
              style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"
            >
              <i class="fa-solid fa-heart" style="font-size: 14px;"></i>
            </button>
            
            <!-- Hover Move to Cart Button -->
            <div class="cart-hover-btn">
              <button onclick="moveToCart('${product.id}', '${safeName}', ${safePrice}, '${safeImage}')" class="btn-premium w-100 py-3 border-0">
                <i class="fa-solid fa-cart-shopping me-1" style="font-size: 12px;"></i> Move to Cart
              </button>
            </div>
          </div>
          
          <div class="d-flex flex-column flex-grow-1 text-center">
            <p class="text-charcoal-50 text-uppercase tracking-widest fw-bold mb-1" style="font-size: 11px; letter-spacing: 0.15em !important;">GLOWCARE</p>
            <a href="product.php?id=${product.id}" class="font-serif text-charcoal text-decoration-none mb-1 fs-5" style="line-height: 1.25;">
              ${product.name}
            </a>
            <span class="fw-semibold text-charcoal text-xs mt-auto" style="font-size: 13px;">$${safePrice.toFixed(2)}</span>
          </div>
        `;
        grid.appendChild(card);
    });
}

function moveToCart(id, name, price, image) {
    // Add to cart
    addToCart(id, name, price, image, 1);
    // Remove from wishlist
    toggleWishlist(id, name, price, image);
}

function searchWishlist(query) {
    const lowerQuery = query.toLowerCase();
    const cards = document.querySelectorAll('.wishlist-item-card');
    
    cards.forEach(card => {
        const name = card.getAttribute('data-name');
        if (name.includes(lowerQuery)) {
            card.classList.remove('d-none');
        } else {
            card.classList.add('d-none');
        }
    });
}
</script>

<?php
require_once 'footer.php';
?>
