</main>

    <!-- Footer — Editorial Luxury -->
    <?php if ($showGlobalChrome): ?>
    <footer class="footer-editorial global-chrome-footer">
      <div class="container-xxl px-4">

        <!-- Top: Brand + Link Columns -->
        <div class="global-chrome-footer__grid">
          <div class="global-chrome-footer__brand">
            <a href="index.php" class="footer-logo d-inline-block mb-3">LUMENORA</a>
            <p class="footer-tagline">Botanical skincare, thoughtfully sourced.<br>For skin. For you. For the future.</p>
          </div>

          <!-- Link Columns: SHOP, DISCOVER, SUPPORT, NEWSLETTER -->
          <div class="global-chrome-footer__column">
            <h3 class="footer-heading">SHOP</h3>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><a href="shop.php?sort=best" class="footer-link">Best Sellers</a></li>
              <li><a href="shop.php" class="footer-link">Skincare</a></li>
              <li><a href="shop.php" class="footer-link">Ritual Sets</a></li>
              <li><a href="shop.php" class="footer-link">New Arrivals</a></li>
            </ul>
          </div>

          <div class="global-chrome-footer__column">
            <h3 class="footer-heading">DISCOVER</h3>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><a href="about.php" class="footer-link">Our Story</a></li>
              <li><a href="about.php#standards" class="footer-link">Our Standards</a></li>
              <li><a href="about.php#standards" class="footer-link">Sustainability</a></li>
              <li><a href="about.php#partners" class="footer-link">Partners</a></li>
            </ul>
          </div>

          <div class="global-chrome-footer__column">
            <h3 class="footer-heading">SUPPORT</h3>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><a href="contact.php#contactForm" class="footer-link">Help Center</a></li>
              <li><a href="contact.php#contactForm" class="footer-link">Shipping &amp; Returns</a></li>
              <li><a href="contact.php" class="footer-link">Contact Us</a></li>
              <li><a href="profile.php" class="footer-link">Orders &amp; Tracking</a></li>
            </ul>
          </div>

          <div class="global-chrome-footer__newsletter-column">
            <h3 class="footer-heading">NEWSLETTER</h3>
            <p class="footer-tagline mb-3">Thoughtful notes, new rituals, and early access.</p>
            <form action="subscribe.php" method="POST" class="global-chrome-footer__newsletter">
              <label class="visually-hidden" for="footerNewsletterEmail">Email address</label>
              <input id="footerNewsletterEmail" type="email" name="email" aria-label="Your email address" placeholder="Your email address" autocomplete="email" required>
              <button type="submit">JOIN</button>
            </form>
          </div>
        </div>

        <!-- Bottom Bar -->
        <div class="footer-bottom d-flex flex-column align-items-center justify-content-center gap-3 pt-4 border-top">
          <div class="footer-socials d-flex justify-content-center gap-4">
            <a href="https://www.instagram.com/" class="social-link" aria-label="Instagram" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://www.facebook.com/" class="social-link" aria-label="Facebook" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://www.pinterest.com/" class="social-link" aria-label="Pinterest" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-pinterest-p"></i></a>
            <a href="https://www.youtube.com/" class="social-link" aria-label="YouTube" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-youtube"></i></a>
          </div>
          <div class="footer-legal d-flex justify-content-center gap-3">
            <a href="contact.php?topic=terms" class="footer-link">Terms of Service</a>
            <a href="contact.php?topic=privacy" class="footer-link">Privacy Policy</a>
          </div>
          <p class="footer-copyright mb-0">&copy; 2026 LUMENORA. ALL RIGHTS RESERVED.</p>
        </div>
      </div>

      <!-- Floating Back to Top Button -->
      <button id="backToTop" class="back-to-top-btn" aria-label="Back to top">
        <i class="fa-solid fa-arrow-up"></i>
      </button>
    </footer>
    <?php endif; ?>

    <!-- Bootstrap 5 JS Bundle (includes Popper.js) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>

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
    <script src="js/storage.js" defer></script>
    <script src="js/product-tags.js" defer></script>

    <!-- Global Client JS -->
    <script src="js/main.js" defer></script>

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
