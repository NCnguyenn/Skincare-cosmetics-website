</main>

    <!-- Footer — Editorial Luxury -->
    <footer class="footer-editorial">
      <div class="container-xxl px-4">

        <!-- Top: Brand + Social -->
        <div class="row g-5 mb-5">
          <div class="col-12 col-lg-4">
            <a href="index.php" class="footer-logo d-inline-block mb-2">Lumenora</a>
            <p class="footer-tagline">Botanical skincare, thoughtfully sourced.<br>For skin. For you. For the future.</p>
          </div>

          <!-- Link Columns -->
          <div class="col-6 col-md-4 col-lg-2">
            <h3 class="footer-heading">SHOP</h3>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><a href="shop.php?sort=best" class="footer-link">Best Sellers</a></li>
              <li><a href="shop.php" class="footer-link">Skincare</a></li>
              <li><a href="shop.php" class="footer-link">Ritual Sets</a></li>
              <li><a href="shop.php" class="footer-link">New Arrivals</a></li>
            </ul>
          </div>

          <div class="col-6 col-md-4 col-lg-2">
            <h3 class="footer-heading">THE EDIT</h3>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><a href="blog.php" class="footer-link">Journal</a></li>
              <li><a href="quiz.php" class="footer-link">Ingredients</a></li>
              <li><a href="quiz.php" class="footer-link">Skin Guide</a></li>
              <li><a href="about.php#standards" class="footer-link">Sustainability</a></li>
            </ul>
          </div>

          <div class="col-6 col-md-4 col-lg-2">
            <h3 class="footer-heading">CUSTOMER CARE</h3>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><a href="contact.php#contactForm" class="footer-link">Help Center</a></li>
              <li><a href="contact.php#contactForm" class="footer-link">Shipping & Returns</a></li>
              <li><a href="profile.php" class="footer-link">Orders & Tracking</a></li>
              <li><a href="contact.php" class="footer-link">Contact Us</a></li>
            </ul>
          </div>

          <div class="col-6 col-md-4 col-lg-2">
            <h3 class="footer-heading">ABOUT</h3>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><a href="about.php" class="footer-link">Our Story</a></li>
              <li><a href="about.php#standards" class="footer-link">Our Standards</a></li>
              <li><a href="about.php#partners" class="footer-link">Partners</a></li>
              <li><a href="contact.php#contactForm" class="footer-link">Careers</a></li>
            </ul>
          </div>
        </div>

        <!-- Bottom Bar -->
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
          <p class="mb-0">&copy; <?php echo date('Y'); ?> LUMENORA, ALL RIGHTS RESERVED.</p>
          <div class="d-flex gap-3">
            <span class="social-link" role="img" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></span>
            <span class="social-link" role="img" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></span>
            <span class="social-link" role="img" aria-label="Pinterest"><i class="fa-brands fa-pinterest-p"></i></span>
            <a href="mailto:support@lumenora.com" class="social-link" aria-label="Email"><i class="fa-regular fa-envelope"></i></a>
          </div>
          <div class="d-flex gap-3 footer-legal">
            <a href="contact.php?topic=terms" class="footer-link">TERMS</a>
            <a href="contact.php?topic=privacy" class="footer-link">PRIVACY</a>
            <a href="contact.php?topic=accessibility" class="footer-link">ACCESSIBILITY</a>
          </div>
        </div>
      </div>

      <!-- Floating Back to Top Button -->
      <button id="backToTop" class="back-to-top-btn" aria-label="Back to top">
        <i class="fa-solid fa-arrow-up"></i>
      </button>
    </footer>

    <!-- Bootstrap 5 JS Bundle (includes Popper.js) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Mobile Menu Toggle Handler -->
    <script>
      // Mobile menu toggle with animated slide, icon morph, body scroll lock, and outside-click close
      const mobileMenuBtn = document.getElementById('mobileMenuBtn');
      const mobileMenu = document.getElementById('mobileMenu');

      if (mobileMenuBtn && mobileMenu) {
        const menuIcon = mobileMenuBtn.querySelector('i');

        const toggleMenu = (show) => {
          const isOpen = show !== undefined ? show : !mobileMenu.classList.contains('is-open');

          mobileMenuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

          if (isOpen) {
            mobileMenu.classList.add('is-open');
            if (menuIcon) {
              menuIcon.classList.remove('fa-bars');
              menuIcon.classList.add('fa-xmark');
            }
            document.body.style.overflow = 'hidden'; // Lock body scroll
          } else {
            mobileMenu.classList.remove('is-open');
            if (menuIcon) {
              menuIcon.classList.remove('fa-xmark');
              menuIcon.classList.add('fa-bars');
            }
            document.body.style.overflow = ''; // Unlock body scroll
          }
        };

        mobileMenuBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          toggleMenu();
        });

        // Close menu on outside click
        document.addEventListener('click', (e) => {
          if (mobileMenu.classList.contains('is-open')) {
            const isClickInsideMenu = mobileMenu.contains(e.target);
            const isClickMenuBtn = mobileMenuBtn.contains(e.target);
            if (!isClickInsideMenu && !isClickMenuBtn) {
              toggleMenu(false);
            }
          }
        });
      }
    </script>

    <!-- Shared browser storage normalization must load before page/global handlers. -->
    <script src="js/storage.js"></script>
    <script src="js/product-tags.js"></script>

    <!-- Global Client JS -->
    <script src="js/main.js"></script>

    <?php if (isset($_GET['subscribed'])): ?>
      <script>
        document.addEventListener('DOMContentLoaded', () => {
            <?php if ($_GET['subscribed'] === '1'): ?>
                showToast('Thank you for subscribing to our newsletter!');
            <?php elseif ($_GET['subscribed'] === 'error'): ?>
                showToast('Please enter a valid email address.', 'error');
            <?php endif; ?>
        });
      </script>
    <?php endif; ?>
</body>
</html>
<?php ob_end_flush(); ?>
