</main>

    <!-- Footer — Editorial Luxury -->
    <footer class="footer-editorial">
      <div class="container-xxl px-4">

        <!-- Top: Brand + Social -->
        <div class="row g-5 mb-5">
          <div class="col-12 col-lg-4">
            <a href="index.php" class="footer-logo d-inline-block mb-2">Lumenora</a>
            <p class="footer-tagline">Premium botanical skincare, crafted with intention.</p>
            <div class="d-flex gap-3 mt-4">
              <a href="#" class="social-link" aria-label="Instagram">
                <i class="fa-brands fa-instagram"></i>
              </a>
              <a href="#" class="social-link" aria-label="Facebook">
                <i class="fa-brands fa-facebook-f"></i>
              </a>
              <a href="#" class="social-link" aria-label="Twitter">
                <i class="fa-brands fa-twitter"></i>
              </a>
              <a href="#" class="social-link" aria-label="Pinterest">
                <i class="fa-brands fa-pinterest-p"></i>
              </a>
            </div>
          </div>

          <!-- Link Columns -->
          <div class="col-6 col-md-4 col-lg-2">
            <h3 class="footer-heading">Shop</h3>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><a href="shop.php?category=skincare" class="footer-link">Skincare</a></li>
              <li><a href="shop.php?category=bodycare" class="footer-link">Body Care</a></li>
              <li><a href="shop.php?category=suncare" class="footer-link">Sun Care</a></li>
              <li><a href="shop.php" class="footer-link">New In</a></li>
              <li><a href="shop.php" class="footer-link">Best Sellers</a></li>
            </ul>
          </div>

          <div class="col-6 col-md-4 col-lg-2">
            <h3 class="footer-heading">Skin Care</h3>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><a href="shop.php?skinType=oily" class="footer-link">Oily Skin</a></li>
              <li><a href="shop.php?skinType=dry" class="footer-link">Dry Skin</a></li>
              <li><a href="shop.php?skinType=sensitive" class="footer-link">Sensitive</a></li>
              <li><a href="shop.php?skinType=combination" class="footer-link">Combination</a></li>
              <li><a href="quiz.php" class="footer-link">Skin Quiz</a></li>
            </ul>
          </div>

          <div class="col-6 col-md-4 col-lg-2">
            <h3 class="footer-heading">Company</h3>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><a href="about.php" class="footer-link">Our Story</a></li>
              <li><a href="blog.php" class="footer-link">Journal</a></li>
              <li><a href="contact.php" class="footer-link">Contact</a></li>
              <li><a href="#" class="footer-link">Sustainability</a></li>
            </ul>
          </div>

          <div class="col-6 col-md-4 col-lg-2">
            <h3 class="footer-heading">Help</h3>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><a href="#" class="footer-link">FAQ</a></li>
              <li><a href="#" class="footer-link">Shipping & Returns</a></li>
              <li><a href="profile.php" class="footer-link">My Account</a></li>
              <li><a href="#" class="footer-link">Privacy Policy</a></li>
            </ul>
          </div>
        </div>

        <!-- Bottom Bar -->
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
          <p class="mb-0">&copy; <?php echo date('Y'); ?> Lumenora. All Rights Reserved.</p>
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
