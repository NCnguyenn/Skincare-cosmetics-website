<?php
require_once 'db.php';
require_once 'header.php';

$bestSellers = getBestSellers(5);
$newArrivals = getNewArrivals(6);
?>

<div class="w-100">

  <!-- ═══════════════════════════════════════════════════════════════
       HERO SECTION — Editorial Split Layout
       ═══════════════════════════════════════════════════════════════ -->
  <section class="hero-editorial">
    <div class="container-xxl px-4 w-100">
      <div class="row align-items-center g-5" style="min-height: 80vh;">
        <!-- Left: Content -->
        <div class="col-12 col-lg-5 py-5 py-lg-0">
          <span class="eyebrow-tag fade-in-up delay-1">Spring Edit 2026</span>

          <h1 class="hero-display fade-in-up delay-2">
            Embrace Your<br>Natural <em>Glow</em>
          </h1>

          <p class="hero-body fade-in-up delay-3">
            Dermatologist-tested botanicals meet modern science. Discover skincare that honours your skin's natural rhythm.
          </p>

          <div class="d-flex flex-wrap gap-3 fade-in-up delay-4">
            <a href="shop.php" class="btn-editorial">
              Explore Collection
              <span class="btn-icon"><i class="fa-solid fa-arrow-right" style="font-size:11px;"></i></span>
            </a>
            <a href="quiz.php" class="btn-editorial-outline">
              Take The Quiz
            </a>
          </div>
        </div>

        <!-- Right: Hero Image -->
        <div class="col-12 col-lg-7 fade-in-up delay-3">
          <div class="hero-img-wrapper animate-slow-zoom">
            <img
              src="https://images.unsplash.com/photo-1596755389378-c31d21fd1273?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80"
              alt="Lumenora botanical skincare editorial"
              width="1200"
              height="1600"
              class="w-100 h-100"
              style="object-fit: cover;"
            />
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════
       TRUST BAR — Credential Strip
       ═══════════════════════════════════════════════════════════════ -->
  <section class="trust-bar bg-background">
    <div class="container-xxl px-4">
      <div class="row g-3 justify-content-center">
        <?php
        $trustItems = [
          ['icon' => 'fa-solid fa-leaf', 'text' => 'Clean Ingredients'],
          ['icon' => 'fa-solid fa-shield-halved', 'text' => '100% Authentic'],
          ['icon' => 'fa-solid fa-truck', 'text' => 'Free Shipping $50+'],
          ['icon' => 'fa-solid fa-hand-holding-heart', 'text' => 'Cruelty Free'],
        ];
        foreach ($trustItems as $item): ?>
          <div class="col-6 col-md-3">
            <div class="trust-item reveal">
              <i class="<?php echo $item['icon']; ?>"></i>
              <span><?php echo $item['text']; ?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════
       ESSENTIALS BY CATEGORY — Editorial Portrait Cards
       ═══════════════════════════════════════════════════════════════ -->
  <section class="section-gap bg-background">
    <div class="container-xxl px-4">
      <div class="text-center mb-5 reveal">
        <p class="section-eyebrow">Shop by Category</p>
        <h2 class="section-title">Essentials</h2>
        <p class="section-subtitle">Curated by ritual</p>
      </div>

      <div class="row g-4 reveal-stagger">
        <?php
        $categories = [
          ['name' => 'Cleansers', 'key' => 'cleansers', 'img' => 'images/Skincare/Rice-Water-Bright/Rice-Water-Bright-1.png', 'count' => '12 Products'],
          ['name' => 'Serums', 'key' => 'serums', 'img' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'count' => '8 Products'],
          ['name' => 'Moisturizers', 'key' => 'moisturizers', 'img' => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'count' => '15 Products'],
          ['name' => 'Sunscreens', 'key' => 'sunscreens', 'img' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'count' => '6 Products'],
        ];
        foreach ($categories as $i => $cat):
          // First 2 are col-6, last 2 are col-6 col-md-4 to create asymmetry
          $colClass = $i < 2 ? 'col-6 col-md-3' : 'col-6 col-md-3';
        ?>
          <div class="<?php echo $colClass; ?> reveal">
            <a href="shop.php?type=<?php echo $cat['key']; ?>" class="text-decoration-none d-block">
              <div class="editorial-card">
                <div class="card-img-wrap">
                  <img
                    src="<?php echo $cat['img']; ?>"
                    alt="<?php echo $cat['name']; ?>"
                    width="400"
                    height="533"
                    loading="lazy"
                  />
                </div>
                <div class="card-overlay">
                  <div class="card-title"><?php echo $cat['name']; ?></div>
                  <div class="card-count"><?php echo $cat['count']; ?></div>
                </div>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════
       BEST SELLERS — Asymmetrical Bento Grid
       ═══════════════════════════════════════════════════════════════ -->
  <section class="section-gap">
    <div class="container-xxl px-4">
      <div class="d-flex justify-content-between align-items-end mb-5 reveal">
        <div>
          <p class="section-eyebrow mb-1">Most Loved</p>
          <h2 class="section-title">Best Sellers</h2>
        </div>
        <a href="shop.php" class="section-link d-none d-md-inline-flex">
          View Collection <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <!-- Bento Grid: 1 hero (col-6) + 4 standard (col-3 each, 2x2) -->
      <div class="row g-4 reveal-stagger">
        <?php foreach ($bestSellers as $index => $product): ?>
          <?php if ($index === 0): ?>
            <!-- Hero Product Card (Large) -->
            <div class="col-12 col-md-6 tilt-wrapper d-flex flex-column reveal">
              <div class="tilt-card position-relative bg-white overflow-hidden group" style="aspect-ratio: 4/5; margin-bottom: 1rem; border-radius: var(--radius-lg); border: var(--hairline);">
                <a href="product.php?id=<?php echo $product['id']; ?>">
                  <img
                    src="<?php echo htmlspecialchars($product['image']); ?>"
                    alt="<?php echo htmlspecialchars($product['name']); ?>"
                    width="600"
                    height="750"
                    loading="lazy"
                    class="w-100 h-100 object-fit-cover"
                    style="transition: transform 0.7s cubic-bezier(0.32, 0.72, 0, 1);"
                    onmouseover="this.style.transform='scale(1.04)'"
                    onmouseout="this.style.transform='scale(1)'"
                  />
                </a>

                <!-- Wishlist -->
                <button
                  data-wishlist-id="<?php echo $product['id']; ?>"
                  data-action="toggle-wish"
                  data-id="<?php echo htmlspecialchars($product['id']); ?>"
                  data-name="<?php echo htmlspecialchars($product['name']); ?>"
                  data-price="<?php echo htmlspecialchars($product['price']); ?>"
                  data-image="<?php echo htmlspecialchars($product['image']); ?>"
                  class="wishlist-btn group-hover-opacity position-absolute top-0 end-0 m-3 p-2 bg-white rounded-circle shadow-sm border-0 z-3 text-charcoal"
                  style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;"
                >
                  <i class="fa-regular fa-heart" style="font-size: 14px;"></i>
                </button>

                <!-- Hover Add to Cart -->
                <div class="cart-hover-btn">
                  <button
                    data-action="add-cart"
                    data-id="<?php echo htmlspecialchars($product['id']); ?>"
                    data-name="<?php echo htmlspecialchars($product['name']); ?>"
                    data-price="<?php echo htmlspecialchars($product['price']); ?>"
                    data-image="<?php echo htmlspecialchars($product['image']); ?>"
                    class="btn-premium w-100 py-3"
                  >
                    Add to Cart
                  </button>
                </div>
              </div>

              <div class="d-flex flex-column">
                <p class="product-category-label"><?php echo htmlspecialchars($product['category']); ?></p>
                <a href="product.php?id=<?php echo $product['id']; ?>" class="product-name">
                  <?php echo htmlspecialchars($product['name']); ?>
                </a>
                <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
              </div>
            </div>
          <?php else: ?>
            <!-- Standard Product Cards (Smaller, 2x2 grid) -->
            <div class="col-6 col-md-3 tilt-wrapper d-flex flex-column reveal">
              <?php include 'partials/product-card.php'; ?>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>

      <!-- Mobile "View All" link -->
      <div class="text-center mt-4 d-md-none">
        <a href="shop.php" class="section-link">
          View Collection <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════
       SHOP BY SKIN TYPE — Double-Bezel Dark Section
       ═══════════════════════════════════════════════════════════════ -->
  <section class="section-gap bg-background">
    <div class="container-xxl px-4">
      <div class="skin-type-section reveal">
        <div class="skin-type-inner">
          <div class="row align-items-center g-5">

            <!-- Left: Content -->
            <div class="col-12 col-md-6">
              <span class="eyebrow-tag fade-in-up" style="background-color: rgba(250,247,242,0.1); color: rgba(250,247,242,0.7);">Skin Type Guide</span>

              <h2 class="font-serif mb-3" style="font-size: var(--fs-h2); font-weight: 400; line-height: 1.15;">
                Find Your<br><em style="font-style: italic;">Ritual</em>
              </h2>

              <p class="hero-body">
                Let your skin speak. Discover products formulated specifically for your unique concerns.
              </p>

              <div class="d-flex flex-wrap gap-3 mb-4">
                <?php foreach (['Oily', 'Dry', 'Sensitive', 'Combination'] as $type): ?>
                  <a href="shop.php?skinType=<?php echo strtolower($type); ?>" class="skin-type-btn">
                    <?php echo $type; ?>
                  </a>
                <?php endforeach; ?>
              </div>

              <a href="quiz.php" class="btn-editorial" style="background-color: var(--color-cream); color: var(--color-dark-surface);">
                Take The Quiz
                <span class="btn-icon" style="background-color: rgba(28,26,23,0.1);"><i class="fa-solid fa-arrow-right" style="font-size:11px; color: var(--color-dark-surface);"></i></span>
              </a>
            </div>

            <!-- Right: Image -->
            <div class="col-12 col-md-6">
              <div style="border-radius: calc(var(--radius-xl) - 0.5rem); overflow: hidden; aspect-ratio: 4/5;">
                <img
                  src="https://images.unsplash.com/photo-1616683693504-3ea7e9ad6ece?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                  alt="Skincare ritual for your skin type"
                  width="800"
                  height="1000"
                  loading="lazy"
                  class="w-100 h-100 object-fit-cover"
                  style="transition: transform 6s cubic-bezier(0.25, 0.46, 0.45, 0.94);"
                  onmouseover="this.style.transform='scale(1.03)'"
                  onmouseout="this.style.transform='scale(1)'"
                />
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════
       OUR PHILOSOPHY — Brand Story Moment
       ═══════════════════════════════════════════════════════════════ -->
  <section class="philosophy-section">
    <div class="container-xxl px-4">
      <div class="reveal">
        <p class="section-eyebrow">Our Philosophy</p>
        <blockquote class="philosophy-quote">
          "We believe beauty is not about perfection.<br>It's about intention."
        </blockquote>
      </div>

      <div class="row g-4 justify-content-center mt-4 reveal-stagger">
        <div class="col-6 col-md-4 col-lg-3 reveal">
          <div class="philosophy-stat-card">
            <div class="philosophy-stat-number" data-count="97">0</div>
            <div class="philosophy-stat-label">% Natural Ingredients</div>
          </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3 reveal">
          <div class="philosophy-stat-card">
            <div class="philosophy-stat-number" data-count="100">0</div>
            <div class="philosophy-stat-label">% Cruelty Free</div>
          </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3 reveal">
          <div class="philosophy-stat-card">
            <div class="philosophy-stat-number" data-count="85">0</div>
            <div class="philosophy-stat-label">% Recycled Packaging</div>
          </div>
        </div>
      </div>

      <div class="mt-5 reveal">
        <a href="about.php" class="section-link">
          Our Story <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════
       NEW ARRIVALS — Horizontal Scroll Carousel
       ═══════════════════════════════════════════════════════════════ -->
  <section class="section-gap bg-background">
    <div class="container-xxl px-4">
      <div class="d-flex justify-content-between align-items-end mb-5 reveal">
        <div>
          <p class="section-eyebrow mb-1">Just Landed</p>
          <h2 class="section-title">New Arrivals</h2>
        </div>
        <a href="shop.php" class="section-link d-none d-md-inline-flex">
          See All <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <div class="arrivals-carousel reveal">
        <?php foreach ($newArrivals as $product): ?>
          <div class="arrival-card tilt-wrapper d-flex flex-column">
            <div class="tilt-card position-relative bg-white overflow-hidden group" style="aspect-ratio: 4/5; margin-bottom: 1rem; border-radius: var(--radius-lg); border: var(--hairline);">
              <a href="product.php?id=<?php echo $product['id']; ?>">
                <img
                  src="<?php echo htmlspecialchars($product['image']); ?>"
                  alt="<?php echo htmlspecialchars($product['name']); ?>"
                  width="300"
                  height="375"
                  loading="lazy"
                  class="w-100 h-100 object-fit-cover"
                  style="transition: transform 0.7s cubic-bezier(0.32, 0.72, 0, 1);"
                  onmouseover="this.style.transform='scale(1.04)'"
                  onmouseout="this.style.transform='scale(1)'"
                />
              </a>

              <!-- NEW badge -->
              <span style="position: absolute; top: 0.75rem; left: 0.75rem; background-color: var(--color-primary); color: #FDFBF7; font-size: 9px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; padding: 0.3rem 0.6rem; border-radius: var(--radius-pill); z-index: 3;">New</span>

              <!-- Wishlist -->
              <button
                data-wishlist-id="<?php echo $product['id']; ?>"
                data-action="toggle-wish"
                data-id="<?php echo htmlspecialchars($product['id']); ?>"
                data-name="<?php echo htmlspecialchars($product['name']); ?>"
                data-price="<?php echo htmlspecialchars($product['price']); ?>"
                data-image="<?php echo htmlspecialchars($product['image']); ?>"
                class="wishlist-btn group-hover-opacity position-absolute top-0 end-0 m-3 p-2 bg-white rounded-circle shadow-sm border-0 z-3 text-charcoal"
                style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"
              >
                <i class="fa-regular fa-heart" style="font-size: 14px;"></i>
              </button>

              <!-- Hover Add to Cart -->
              <div class="cart-hover-btn">
                <button
                  data-action="add-cart"
                  data-id="<?php echo htmlspecialchars($product['id']); ?>"
                  data-name="<?php echo htmlspecialchars($product['name']); ?>"
                  data-price="<?php echo htmlspecialchars($product['price']); ?>"
                  data-image="<?php echo htmlspecialchars($product['image']); ?>"
                  class="btn-premium w-100 py-3"
                >
                  Add to Cart
                </button>
              </div>
            </div>

            <div class="d-flex flex-column">
              <p class="product-category-label"><?php echo htmlspecialchars($product['category']); ?></p>
              <a href="product.php?id=<?php echo $product['id']; ?>" class="product-name">
                <?php echo htmlspecialchars($product['name']); ?>
              </a>
              <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Mobile "See All" -->
      <div class="text-center mt-4 d-md-none">
        <a href="shop.php" class="section-link">
          See All <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════
       NEWSLETTER — Standalone Double-Bezel Section
       ═══════════════════════════════════════════════════════════════ -->
  <section class="py-5 bg-background">
    <div class="container-xxl px-4">
      <div class="newsletter-section reveal">
        <h2>Stay in the <em>glow</em>.</h2>
        <p>Receive curated skincare advice, exclusive launches, and 10% off your first order.</p>
        <form action="subscribe.php" method="POST" class="newsletter-input-group">
          <input
            type="email"
            name="email"
            placeholder="your@email.com"
            required
            aria-label="Email address for newsletter"
          />
          <button type="submit">Subscribe</button>
        </form>
      </div>
    </div>
  </section>

</div>

<!-- Counter animation for Philosophy stats -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const counters = document.querySelectorAll('[data-count]');
  if (!counters.length) return;

  const animateCounter = (el) => {
    const target = parseInt(el.getAttribute('data-count'));
    const duration = 1800;
    const startTime = performance.now();

    const tick = (now) => {
      const elapsed = now - startTime;
      const progress = Math.min(elapsed / duration, 1);
      // Ease out cubic
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.round(eased * target);

      if (progress < 1) {
        requestAnimationFrame(tick);
      }
    };
    requestAnimationFrame(tick);
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });

  counters.forEach(el => observer.observe(el));
});
</script>

<?php
require_once 'footer.php';
?>
