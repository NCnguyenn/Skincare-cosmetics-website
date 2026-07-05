<?php
ob_start();
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
<script>document.documentElement.className = document.documentElement.className.replace("no-js", "js");</script>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumenora — Premium Botanical Skincare</title>
    
    <!-- Preconnect CDNs -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <!-- Google Fonts — Editorial Luxury Typography -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome v6 CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom stylesheet -->
    <link rel="stylesheet" href="css/custom.css">
    
    <script>
        window.VALID_PRODUCT_IDS = <?php require_once 'db.php'; echo json_encode(array_column(getProducts(), 'id')); ?>;
        window.PRODUCT_MAP = <?php echo json_encode(array_combine(array_column(getProducts(), 'id'), getProducts())); ?>;
    </script>
</head>
<body class="d-flex flex-column min-h-screen">

    <!-- Header / Navbar -->
    <header class="sticky-top w-100 bg-white bg-opacity-75" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 1030;">
      <!-- Top Row -->
      <div class="container-fluid px-lg-5 px-4">
        <div class="d-flex justify-content-between align-items-center py-3">
          
          <!-- Column 1: Left (Language Selector / Mobile Menu) -->
          <div class="d-flex align-items-center gap-3" style="flex: 1;">
            <!-- Mobile menu button -->
            <button 
              id="mobileMenuBtn"
              class="btn p-0 border-0 text-dark d-lg-none"
              type="button"
              aria-label="Toggle navigation menu"
              aria-expanded="false"
              aria-controls="mobileMenu"
            >
              <i class="fa-solid fa-bars fs-4"></i>
            </button>
            
            <!-- Desktop Language Selector -->
            <div class="d-none d-lg-flex align-items-center gap-2">
              <img src="https://flagcdn.com/w20/vn.png" alt="Vietnam Flag" width="20" height="15" class="rounded-1" style="object-fit: cover;">
              <span class="text-charcoal-70 fw-medium" style="font-size: 13px;">Vietnam | English</span>
            </div>
          </div>

          <!-- Column 2: Center (Logo) -->
          <div class="d-flex justify-content-center" style="flex: 1;">
            <a href="index.php" class="font-serif fs-2 fw-bold text-charcoal text-decoration-none text-uppercase" style="letter-spacing: 0.25em;">
              Lumenora
            </a>
          </div>

          <!-- Column 3: Right (Global Actions) -->
          <div class="d-flex justify-content-end align-items-center gap-4" style="flex: 1;">
            <!-- Search Trigger -->
            <button id="searchModalTrigger" class="btn p-0 border-0 text-charcoal d-flex align-items-center" aria-label="Open search">
              <i class="fa-solid fa-magnifying-glass fs-4"></i>
            </button>
            
            <button id="themeToggle" class="btn p-0 border-0 text-charcoal d-flex align-items-center me-1" aria-label="Toggle color theme">
              <i id="themeIcon" class="fa-regular fa-moon fs-4"></i>
            </button>
            
            <a href="wishlist.php" class="position-relative text-charcoal text-decoration-none d-flex align-items-center justify-content-center" aria-label="View wishlist">
              <i class="fa-regular fa-heart fs-4"></i>
              <span id="wishlistCount" class="position-absolute badge rounded-pill bg-secondary-custom text-white badge-custom">0</span>
            </a>
            
            <a href="cart.php" class="position-relative text-charcoal text-decoration-none d-flex align-items-center justify-content-center" aria-label="View shopping cart">
              <i class="fa-solid fa-bag-shopping fs-4"></i>
              <span id="cartCount" class="position-absolute badge rounded-pill bg-charcoal text-white badge-custom">0</span>
            </a>
            
            <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
              <a href="profile.php" class="rounded-circle bg-primary-custom bg-opacity-25 border border-primary-custom d-flex align-items-center justify-content-center text-decoration-none text-primary-custom fw-semibold" style="width: 32px; height: 32px; font-size: 13px;" aria-label="View user profile">
                <?php 
                  $initials = 'US';
                  if (isset($_SESSION['user_name'])) {
                    $words = explode(' ', $_SESSION['user_name']);
                    $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                  }
                  echo $initials;
                ?>
              </a>
            <?php else: ?>
              <a href="login.php" class="text-charcoal text-decoration-none d-flex align-items-center justify-content-center" aria-label="Login or register">
                <i class="fa-regular fa-user fs-4"></i>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Bottom Row: Navigation Links -->
      <div class="container-fluid px-lg-5 px-4 border-bottom border-charcoal-15 d-none d-lg-block">
        <nav class="d-flex justify-content-center align-items-center gap-5 pb-2 pt-1" aria-label="Primary Desktop Navigation">
          <a href="index.php" class="nav-link-custom <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
          <a href="shop.php?category=skincare" class="nav-link-custom <?php echo (isset($_GET['category']) && $_GET['category'] == 'skincare') ? 'active' : ''; ?>">Skincare</a>
          <a href="shop.php?category=bodycare" class="nav-link-custom <?php echo (isset($_GET['category']) && $_GET['category'] == 'bodycare') ? 'active' : ''; ?>">Bodycare</a>
          <a href="shop.php?category=suncare" class="nav-link-custom <?php echo (isset($_GET['category']) && $_GET['category'] == 'suncare') ? 'active' : ''; ?>">Suncare</a>
          <a href="quiz.php" class="nav-link-custom <?php echo ($current_page == 'quiz.php') ? 'active' : ''; ?>">Quiz</a>
          <a href="blog.php" class="nav-link-custom <?php echo ($current_page == 'blog.php') ? 'active' : ''; ?>">Blog</a>
        </nav>
      </div>

      <!-- Mobile Menu Content -->
      <div id="mobileMenu" class="mobile-menu w-100 bg-background border-bottom border-light-subtle py-4 shadow-sm z-3" style="top: 100%; left: 0; position: absolute; z-index: 1040;">
        <div class="d-flex flex-column gap-3 px-4 pt-4">
          <!-- Mobile search bar -->
          <form action="shop.php" method="GET" class="d-flex align-items-center border-bottom border-charcoal-30 pb-2 mb-3 position-relative" role="search" aria-label="Mobile product search">
            <input type="text" name="search" placeholder="Search products..." class="border-0 bg-transparent text-charcoal search-input-custom pe-4 w-100" style="font-size: 16px;" aria-label="Search products" required>
            <button type="submit" class="border-0 bg-transparent position-absolute end-0 top-50 translate-middle-y" aria-label="Search">
              <i class="fa-solid fa-magnifying-glass text-charcoal" style="font-size: 16px;"></i>
            </button>
          </form>
          <a href="index.php" class="fs-5 fw-medium text-dark text-decoration-none <?php echo ($current_page == 'index.php') ? 'text-primary-custom fw-bold' : ''; ?>">Home</a>
          <a href="shop.php" class="fs-5 fw-medium text-dark text-decoration-none <?php echo ($current_page == 'shop.php') ? 'text-primary-custom fw-bold' : ''; ?>">Shop All</a>
          <a href="shop.php?category=skincare" class="fs-5 fw-medium text-dark text-decoration-none">Skincare</a>
          <a href="shop.php?category=bodycare" class="fs-5 fw-medium text-dark text-decoration-none">Bodycare</a>
          <a href="shop.php?category=suncare" class="fs-5 fw-medium text-dark text-decoration-none">Suncare</a>
          <a href="quiz.php" class="fs-5 fw-medium text-secondary-custom text-decoration-none <?php echo ($current_page == 'quiz.php') ? 'fw-bold' : ''; ?>">Skin Quiz</a>
          <a href="blog.php" class="fs-5 fw-medium text-dark text-decoration-none <?php echo ($current_page == 'blog.php') ? 'text-primary-custom fw-bold' : ''; ?>">Blog</a>
          <a href="about.php" class="fs-5 fw-medium text-dark text-decoration-none <?php echo ($current_page == 'about.php') ? 'text-primary-custom fw-bold' : ''; ?>">About Us</a>
          <a href="contact.php" class="fs-5 fw-medium text-dark text-decoration-none <?php echo ($current_page == 'contact.php') ? 'text-primary-custom fw-bold' : ''; ?>">Contact Us</a>
          
          <hr class="border-light-subtle my-2" />
          
          <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
            <a href="profile.php" class="fs-5 fw-medium text-dark text-decoration-none">My Profile (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</a>
            <a href="login.php?logout=1" class="fs-5 fw-medium text-danger text-decoration-none">Logout</a>
          <?php else: ?>
            <a href="login.php" class="fs-5 fw-medium text-secondary text-decoration-none">Login / Register</a>
          <?php endif; ?>
        </div>
      </div>
    </header>

    <!-- Search Mega-Menu Modal -->
    <?php
    $popularProducts = [];
    if (function_exists('getBestSellers')) {
        $popularProducts = getBestSellers(5);
    }
    ?>
    <div id="searchModal" class="search-modal-overlay">
      <div class="search-modal-container">
        
        <!-- Top Section -->
        <div class="search-modal-header">
          <div class="search-modal-title">SEARCH</div>
          <div class="search-modal-input-wrapper">
            <form action="shop.php" method="GET" class="w-100">
              <input type="text" name="search" id="megaSearchInput" placeholder="What are you looking for?" class="search-modal-input" required autocomplete="off">
            </form>
          </div>
          <div>
            <button id="closeSearchModal" class="search-modal-close-btn">Cancel</button>
          </div>
        </div>
        
        <!-- Bottom Section: Two Columns -->
        <div class="search-modal-body row g-0">
          <!-- Left Column (approx 20%) -->
          <div class="col-lg-3 border-end-custom py-4 pe-lg-4">
            <h5 class="search-modal-section-title">Popular Searches</h5>
            <div class="search-modal-tags">
              <a href="shop.php?search=lip+oil" class="search-tag-link">Lip oil</a>
              <a href="shop.php?search=body" class="search-tag-link">Body</a>
              <a href="shop.php?search=skincare" class="search-tag-link">Skincare</a>
              <a href="shop.php?search=serum" class="search-tag-link">Serum</a>
              <a href="shop.php?search=cleanser" class="search-tag-link">Cleanser</a>
            </div>
          </div>
          
          <!-- Right Column (approx 80%) -->
          <div class="col-lg-9 py-4 ps-lg-5">
            <h5 class="search-modal-section-title" id="searchResultTitle">Popular Products</h5>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4" id="searchResultsGrid">
              <?php if (!empty($popularProducts)): ?>
                <?php foreach ($popularProducts as $product): ?>
                  <div class="col">
                    <a href="product.php?id=<?php echo htmlspecialchars($product['id']); ?>" class="text-decoration-none text-charcoal group d-block text-center text-lg-start">
                      <div class="position-relative overflow-hidden mb-3 border border-charcoal-10 rounded" style="aspect-ratio: 1/1; background-color: #FFF;">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-100 h-100 object-fit-cover search-product-img" style="transition: transform 0.3s ease;">
                      </div>
                      <h6 class="font-serif fw-bold mb-1 text-truncate" style="font-size: 13px;"><?php echo htmlspecialchars($product['name']); ?></h6>
                      <p class="text-charcoal-70 m-0" style="font-size: 12px;">$<?php echo number_format($product['price'], 2); ?></p>
                    </a>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <p class="text-charcoal-50">No popular products found.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
        
      </div>
    </div>

    <style>
    .search-modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background-color: #FFFBF7;
      z-index: 3000;
      display: none;
      overflow-y: auto;
    }

    [data-theme="dark"] .search-modal-overlay {
      background-color: #1C1C1E;
    }

    .search-modal-container {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      padding: 2rem 3rem;
    }

    @media (max-width: 991.98px) {
      .search-modal-container {
        padding: 1.5rem 1.5rem;
      }
    }

    .search-modal-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-bottom: 1.5rem;
      border-bottom: 1px solid rgba(46, 46, 46, 0.15);
    }

    [data-theme="dark"] .search-modal-header {
      border-bottom-color: rgba(255, 255, 255, 0.15);
    }

    .search-modal-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      color: var(--color-charcoal);
    }

    .search-modal-input-wrapper {
      flex-grow: 1;
      max-width: 700px;
      margin: 0 auto;
      width: 100%;
    }

    .search-modal-input {
      width: 100%;
      border: 0;
      border-bottom: 2px solid rgba(46, 46, 46, 0.3);
      border-radius: 0;
      background-color: transparent;
      text-align: center;
      font-size: 1.75rem;
      font-family: 'Playfair Display', serif;
      color: var(--color-charcoal);
      padding: 0.5rem 0;
      transition: border-color 0.3s ease;
    }

    .search-modal-input:focus {
      outline: none;
      border-bottom-color: var(--color-charcoal);
    }

    [data-theme="dark"] .search-modal-input {
      border-bottom-color: rgba(255, 255, 255, 0.3);
    }

    [data-theme="dark"] .search-modal-input:focus {
      border-bottom-color: var(--color-charcoal);
    }

    .search-modal-close-btn {
      background: transparent;
      border: 0;
      color: var(--color-charcoal);
      font-weight: 600;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      font-size: 0.875rem;
      cursor: pointer;
      transition: color 0.3s ease;
    }

    .search-modal-close-btn:hover {
      color: var(--color-secondary);
    }

    .search-modal-body {
      padding-top: 2rem;
    }

    .border-end-custom {
      border-right: 1px solid rgba(46, 46, 46, 0.15);
    }

    @media (max-width: 991.98px) {
      .border-end-custom {
        border-right: 0;
        border-bottom: 1px solid rgba(46, 46, 46, 0.15);
        padding-bottom: 1.5rem;
        margin-bottom: 1.5rem;
      }
    }

    [data-theme="dark"] .border-end-custom {
      border-color: rgba(255, 255, 255, 0.15);
    }

    .search-modal-section-title {
      font-size: 0.75rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      font-weight: 700;
      color: rgba(46, 46, 46, 0.5);
      margin-bottom: 1.5rem;
    }

    [data-theme="dark"] .search-modal-section-title {
      color: rgba(255, 255, 255, 0.5);
    }

    .search-modal-tags {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    @media (max-width: 991.98px) {
      .search-modal-tags {
        flex-direction: row;
        flex-wrap: wrap;
        gap: 0.5rem;
      }
    }

    .search-tag-link {
      color: var(--color-charcoal);
      text-decoration: none;
      font-weight: 500;
      transition: color 0.2s ease;
    }

    .search-tag-link:hover {
      color: var(--color-secondary);
    }

    @media (max-width: 991.98px) {
      .search-tag-link {
        background-color: rgba(46, 46, 46, 0.05);
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        font-size: 0.85rem;
      }
      [data-theme="dark"] .search-tag-link {
        background-color: rgba(255, 255, 255, 0.05);
      }
    }

    .group:hover .search-product-img {
      transform: scale(1.05);
    }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
      const trigger = document.getElementById('searchModalTrigger');
      const modal = document.getElementById('searchModal');
      const closeBtn = document.getElementById('closeSearchModal');
      const searchInput = document.getElementById('megaSearchInput');
      const searchResultTitle = document.getElementById('searchResultTitle');
      const searchResultsGrid = document.getElementById('searchResultsGrid');

      if (trigger && modal && closeBtn && searchInput && searchResultTitle && searchResultsGrid) {
        const defaultGridHTML = searchResultsGrid.innerHTML;
        const defaultTitleHTML = searchResultTitle.innerHTML;

        function escapeHTML(str) {
          return str.replace(/[&<>'"]/g, 
            tag => ({
              '&': '&amp;',
              '<': '&lt;',
              '>': '&gt;',
              "'": '&#39;',
              '"': '&quot;'
            }[tag] || tag)
          );
        }

        function debounce(fn, delay) {
          let timeoutId;
          return function (...args) {
            if (timeoutId) clearTimeout(timeoutId);
            timeoutId = setTimeout(() => fn.apply(this, args), delay);
          };
        }

        const handleLiveSearch = debounce(() => {
          const query = searchInput.value.toLowerCase().trim();
          if (!query) {
            searchResultsGrid.innerHTML = defaultGridHTML;
            searchResultTitle.innerHTML = defaultTitleHTML;
            return;
          }

          const allProducts = Object.values(window.PRODUCT_MAP || {});
          const filtered = allProducts.filter(product => {
            const name = (product.name || '').toLowerCase();
            const category = (product.category || '').toLowerCase();
            const description = (product.description || '').toLowerCase();
            return name.includes(query) || category.includes(query) || description.includes(query);
          });

          if (filtered.length === 0) {
            searchResultTitle.textContent = `Search Results`;
            searchResultsGrid.innerHTML = `<div class="col-12 w-100 text-center py-5"><p class="text-charcoal-50 fs-5 font-serif fst-italic">No products found for "${escapeHTML(query)}"</p></div>`;
          } else {
            searchResultTitle.textContent = `Search Results (${filtered.length})`;
            let cardsHTML = '';
            filtered.forEach(product => {
              const priceFormatted = parseFloat(product.price).toFixed(2);
              cardsHTML += `
                <div class="col">
                  <a href="product.php?id=${escapeHTML(product.id)}" class="text-decoration-none text-charcoal group d-block text-center text-lg-start">
                    <div class="position-relative overflow-hidden mb-3 border border-charcoal-10 rounded" style="aspect-ratio: 1/1; background-color: #FFF;">
                      <img src="${escapeHTML(product.image)}" alt="${escapeHTML(product.name)}" class="w-100 h-100 object-fit-cover search-product-img" style="transition: transform 0.3s ease;">
                    </div>
                    <h6 class="font-serif fw-bold mb-1 text-truncate" style="font-size: 13px;">${escapeHTML(product.name)}</h6>
                    <p class="text-charcoal-70 m-0" style="font-size: 12px;">$${priceFormatted}</p>
                  </a>
                </div>
              `;
            });
            searchResultsGrid.innerHTML = cardsHTML;
          }
        }, 250);

        searchInput.addEventListener('input', handleLiveSearch);

        trigger.addEventListener('click', (e) => {
          e.preventDefault();
          modal.style.display = 'block';
          document.body.style.overflow = 'hidden';
          setTimeout(() => {
            if (searchInput) searchInput.focus();
          }, 100);
        });

        const resetAndClose = () => {
          modal.style.display = 'none';
          document.body.style.overflow = '';
          searchInput.value = '';
          searchResultsGrid.innerHTML = defaultGridHTML;
          searchResultTitle.innerHTML = defaultTitleHTML;
        };

        closeBtn.addEventListener('click', resetAndClose);

        modal.addEventListener('click', (e) => {
          if (e.target === modal) {
            resetAndClose();
          }
        });

        document.addEventListener('keydown', (e) => {
          if (e.key === 'Escape' && modal.style.display === 'block') {
            resetAndClose();
          }
        });
      }
    });
    </script>

    <!-- Main Content wrapper -->
    <main class="flex-grow-1">
