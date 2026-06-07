</main>

    <!-- Footer -->
    <footer class="bg-white border-top border-charcoal-10 text-charcoal pt-5 pb-4">
      <div class="container-xxl px-4">
        <div class="row g-5 mb-5">
          
          <!-- Brand Story -->
          <div class="col-12 col-md-6 col-lg-3">
            <h3 class="text-[13px] font-bold uppercase tracking-[0.15em] text-charcoal mb-4">Our Philosophy</h3>
            <p class="text-charcoal-60 leading-relaxed mb-4" style="font-size: 13px; max-width: 260px;">
              Sustainable, authentic skincare crafted with purity and precision. We believe in beauty that transcends trends.
            </p>
            <div class="d-flex gap-3">
              <a href="#" class="social-link">
                <i class="fa-brands fa-instagram"></i>
              </a>
              <a href="#" class="social-link">
                <i class="fa-brands fa-facebook-f"></i>
              </a>
              <a href="#" class="social-link">
                <i class="fa-brands fa-twitter"></i>
              </a>
            </div>
          </div>

          <!-- Quick Links -->
          <div class="col-12 col-md-6 col-lg-3">
            <h3 class="text-[13px] font-bold uppercase tracking-[0.15em] text-charcoal mb-4">Quick Navigation</h3>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><a href="index.php" class="footer-link">Home</a></li>
              <li><a href="shop.php" class="footer-link">Shop All</a></li>
              <li><a href="blog.php" class="footer-link">Skincare Guide</a></li>
              <li><a href="quiz.php" class="footer-link">Skin Type Quiz</a></li>
              <li><a href="about.php" class="footer-link">About Us</a></li>
            </ul>
          </div>

          <!-- Help & Policies -->
          <div class="col-12 col-md-6 col-lg-3">
            <h3 class="text-[13px] font-bold uppercase tracking-[0.15em] text-charcoal mb-4">Customer Care</h3>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><a href="profile.php" class="footer-link">My Profile</a></li>
              <li><a href="contact.php" class="footer-link">Contact Us</a></li>
              <li><a href="#" class="footer-link">Shipping & Returns</a></li>
              <li><a href="#" class="footer-link">FAQ</a></li>
              <li><a href="#" class="footer-link">Privacy Policy</a></li>
            </ul>
          </div>

          <!-- Newsletter Form -->
          <div class="col-12 col-md-6 col-lg-3">
            <h3 class="text-[13px] font-bold uppercase tracking-[0.15em] text-charcoal mb-4">Newsletter</h3>
            <p class="text-charcoal-60 leading-relaxed mb-4" style="font-size: 13px; max-width: 260px;">Subscribe for exclusive offers, new arrivals, and skincare tips.</p>
            <form action="subscribe.php" method="POST" class="d-flex w-100 align-items-end">
              <input 
                type="email" 
                name="email"
                placeholder="your@email.com" 
                class="flex-grow-1 bg-transparent border-0 border-bottom border-charcoal-30 text-sm py-1.5 px-2 outline-none newsletter-input text-charcoal placeholder-charcoal/40 me-2"
                required
              />
              <button 
                type="submit" 
                class="btn p-0 border-0 text-charcoal text-xs uppercase font-bold tracking-widest newsletter-btn pb-1"
                style="border-radius: 0;"
              >
                Join
              </button>
            </form>
          </div>

        </div>
        
        <div class="pt-4 border-top border-charcoal-10 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
          <p class="text-charcoal-50 mb-0 text-uppercase tracking-wider" style="font-size: 11px;">&copy; <?php echo date('Y'); ?> GLOWCARE LUXE. ALL RIGHTS RESERVED.</p>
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
