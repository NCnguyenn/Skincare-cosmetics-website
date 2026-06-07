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
    <title>GlowCare - Premium Skincare & Cosmetics</title>
    
    <!-- Preconnect CDNs -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome v6 CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom stylesheet -->
    <link rel="stylesheet" href="css/custom.css">
    
</head>
<body class="d-flex flex-column min-h-screen">

    <!-- Header / Navbar -->
    <header class="sticky-top w-100 bg-white bg-opacity-75 border-bottom border-charcoal-15" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 1030;">
      <div class="container-xxl px-4">
        <div class="d-flex justify-content-between align-items-center" style="height: 70px;">
          
          <!-- Column 1: Left (Mobile menu button + Logo) -->
          <div class="flex-grow-1 d-flex justify-content-start align-items-center gap-3">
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
            
            <!-- Logo -->
            <a href="index.php" class="font-serif fs-2 fw-bold text-charcoal text-decoration-none text-uppercase tracking-wider">
              GlowCare
            </a>
          </div>

          <!-- Column 2: Center (Desktop Navigation) -->
          <nav class="d-none d-lg-flex align-items-center gap-4" aria-label="Primary Desktop Navigation">
            <a href="index.php" class="nav-link-custom <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
            <a href="shop.php?category=skincare" class="nav-link-custom <?php echo (isset($_GET['category']) && $_GET['category'] == 'skincare') ? 'active' : ''; ?>">Skincare</a>
            <a href="shop.php?category=bodycare" class="nav-link-custom <?php echo (isset($_GET['category']) && $_GET['category'] == 'bodycare') ? 'active' : ''; ?>">Bodycare</a>
            <a href="shop.php?category=suncare" class="nav-link-custom <?php echo (isset($_GET['category']) && $_GET['category'] == 'suncare') ? 'active' : ''; ?>">Suncare</a>
            <a href="quiz.php" class="nav-link-custom <?php echo ($current_page == 'quiz.php') ? 'active' : ''; ?>">Quiz</a>
            <a href="blog.php" class="nav-link-custom <?php echo ($current_page == 'blog.php') ? 'active' : ''; ?>">Blog</a>
          </nav>

          <!-- Column 3: Right (Global Actions) -->
          <div class="flex-grow-1 d-flex justify-content-end align-items-center gap-4">
            <!-- Search bar -->
            <form action="shop.php" method="GET" class="d-none d-lg-flex align-items-center border-bottom border-charcoal-30 pb-1 position-relative group" style="width: 200px;" role="search" aria-label="Desktop product search">
              <input type="text" name="search" placeholder="Search products..." class="border-0 bg-transparent text-charcoal search-input-custom pe-4 w-100" style="font-size: 14px;" aria-label="Search products" required>
              <button type="submit" class="border-0 bg-transparent position-absolute end-0 top-50 translate-middle-y" aria-label="Search">
                <i class="fa-solid fa-magnifying-glass text-charcoal" style="font-size: 16px;"></i>
              </button>
            </form>
            
            <div class="d-flex align-items-center gap-3">
              <button id="themeToggle" class="btn p-0 border-0 text-charcoal d-flex align-items-center me-1" aria-label="Toggle color theme">
                <i id="themeIcon" class="fa-regular fa-moon fs-5"></i>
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
                <a href="profile.php" class="rounded-circle bg-primary-custom bg-opacity-25 border border-primary-custom d-flex align-items-center justify-content-center text-decoration-none text-primary-custom fw-semibold" style="width: 34px; height: 34px; font-size: 12px;" aria-label="View user profile">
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
      </div>

      <!-- Mobile Menu Content -->
      <div id="mobileMenu" class="mobile-menu w-100 bg-background border-bottom border-light-subtle py-4 shadow-sm z-3" style="top: 70px; left: 0; height: calc(100vh - 70px); position: absolute; z-index: 1040;">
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

    <!-- Main Content wrapper -->
    <main class="flex-grow-1">
