<?php
require_once 'db.php';
require_once 'header.php';

$bestSellers = getBestSellers(4);
$newArrivals = getNewArrivals(4);
?>

<div class="w-100">
  <!-- Hero Section -->
  <section class="position-relative w-100 d-flex align-items-center bg-hero-bg" style="height: 80vh; overflow: hidden;">
    <!-- Floating Decorative Shapes in Background -->
    <div class="position-absolute rounded-circle opacity-25 d-none d-md-block" style="width: 350px; height: 350px; background-color: var(--color-secondary); top: 15%; right: 10%; z-index: 0; filter: blur(90px); animation: float-slow 12s ease-in-out infinite;"></div>
    <div class="position-absolute rounded-circle opacity-20 d-none d-md-block" style="width: 450px; height: 450px; background-color: var(--color-primary); bottom: 10%; left: 5%; z-index: 0; filter: blur(110px); animation: float-slow-reverse 15s ease-in-out infinite;"></div>


    <div class="position-absolute top-0 start-0 w-100 h-100 z-0" style="mix-blend-mode: multiply; background: linear-gradient(135deg, #fbf3ed, #f2e8df);">
      <img 
        src="https://images.unsplash.com/photo-1615397323214-72782b52479e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2400&q=80" 
        alt="GlowCare skincare products lifestyle" 
        width="1920" 
        height="960" 
        class="w-100 h-100 object-fit-cover animate-slow-zoom"
        onerror="this.style.display='none'"
      />
      <div class="position-absolute top-0 start-0 w-100 h-100 bg-hero-bg bg-opacity-50" style="backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px);"></div>
    </div>
    
    <div class="position-relative z-1 container-xxl px-4 w-100 d-flex flex-column align-items-center align-items-lg-start text-center text-lg-start">
      <span class="text-uppercase text-xs tracking-widest text-primary-custom fw-bold mb-3 fade-in-up delay-1" style="letter-spacing: 0.3em !important;">Spring Collection 2024</span>
      
      
      <!-- Parent handles slide-up and fade-in, child slogan-3d handles 3D floating without override conflict -->
      <div class="fade-in-up delay-2">
        <h1 class="slogan-3d" style="perspective: 1000px;">
          Embrace Your Natural Glow
        </h1>
      </div>
      <p class="mb-4 text-charcoal-70 fade-in-up delay-3" style="font-size: 14px; max-width: 450px; line-height: 1.6;">
        Dermatologist-tested skincare designed for modern longevity. Shop our newest Botanical Elixir line.
      </p>
      <div class="d-flex gap-3 fade-in-up delay-4">
        <a href="shop.php" class="btn-premium px-4 py-3">
          Shop The Routine
        </a>
        <a href="quiz.php" class="btn-premium px-4 py-3 bg-transparent text-charcoal hover:bg-charcoal hover:text-white" style="border: 1px solid var(--color-charcoal);">
          Discovery Set
        </a>
      </div>
    </div>
  </section>
  <!-- Trust Badges -->
  <section class="bg-white py-4 border-bottom border-light-subtle">
    <div class="container-xxl px-4">
      <div class="d-flex flex-wrap justify-content-center gap-4 gap-md-5">
        <div class="d-flex align-items-center gap-2 text-secondary">
          <i class="fa-solid fa-shield-halved text-primary-custom fs-5"></i>
          <span class="text-xs fw-semibold tracking-wider text-uppercase text-charcoal-70" style="letter-spacing: 0.1em !important;">100% Authentic Guaranteed</span>
        </div>
        <div class="d-flex align-items-center gap-2 text-secondary">
          <i class="fa-solid fa-truck text-primary-custom fs-5"></i>
          <span class="text-xs fw-semibold tracking-wider text-uppercase text-charcoal-70" style="letter-spacing: 0.1em !important;">Free Shipping over $50</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Category Grid -->
  <section class="py-5 bg-background">
    <div class="container-xxl px-4 text-center">
      <h2 class="fs-2 font-serif mb-4 text-charcoal">Essentials by Category</h2>
      <div class="row row-cols-2 row-cols-md-4 g-4 justify-content-center">
        <?php 
        $categories = [
          ['name' => 'Cleansers', 'key' => 'cleansers', 'img' => 'https://images.unsplash.com/photo-1556228720-192a6af4e86e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
          ['name' => 'Serums', 'key' => 'serums', 'img' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
          ['name' => 'Moisturizers', 'key' => 'moisturizers', 'img' => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
          ['name' => 'Sunscreens', 'key' => 'sunscreens', 'img' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80']
        ];
        foreach ($categories as $i => $cat): 
        ?>
          <div class="col">
            <a href="shop.php?type=<?php echo $cat['key']; ?>" class="group d-flex flex-column align-items-center text-decoration-none text-center">
              <div class="category-circle position-relative">
                <img 
                  src="<?php echo $cat['img']; ?>" 
                  alt="<?php echo $cat['name']; ?>" 
                  width="150" 
                  height="150" 
                  loading="lazy" 
                  class="category-img"
                />
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-charcoal bg-opacity-10 group-hover-opacity transition-opacity"></div>
              </div>
              <span class="text-xs text-uppercase tracking-widest fw-semibold text-charcoal" style="letter-spacing: 0.15em !important; font-size: 12px;"><?php echo $cat['name']; ?></span>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Best Sellers -->
  <section class="py-5">
    <div class="container-xxl px-4">
      <div class="d-flex justify-content-between align-items-end mb-4">
        <div class="d-flex flex-column">
          <h2 class="fs-2 font-serif text-charcoal mb-0">Best Sellers</h2>
          <div class="bg-secondary-custom mt-1" style="height: 2px; width: 48px;"></div>
        </div>
        <a href="shop.php" class="text-xs text-uppercase fw-bold border-bottom border-dark pb-1 tracking-widest text-charcoal text-decoration-none transition-colors" style="letter-spacing: 0.15em !important;">Explore All</a>
      </div>
      
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 reveal-stagger">
        <?php foreach ($bestSellers as $product): ?>
          <?php include 'partials/product-card.php'; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  
  <!-- Shop by Skin Type Banner (Harmonized Pastel Redesign) -->
  <section class="py-5 bg-white">
    <div class="container-xxl px-4">
      <div class="rounded-2 overflow-hidden d-flex flex-column flex-md-row shadow-sm border border-charcoal-10" style="background-color: #f7eae1;">
        <div class="col-12 col-md-6 p-4 p-md-5 d-flex flex-column justify-content-center">
          <span class="text-primary-custom tracking-wider text-xs text-uppercase mb-2 fw-bold" style="letter-spacing: 0.15em !important;">Skin Type Guide</span>
          <h2 class="fs-1 font-serif text-charcoal mb-3">Shop by Skin Type</h2>
          <p class="text-charcoal-70 mb-4" style="font-size: 14px; line-height: 1.6;">Not sure what your skin needs? Discover products formulated specifically for your unique skin concerns.</p>
          
          <div class="row g-3">
            <?php foreach (['Oily', 'Dry', 'Sensitive', 'Combination'] as $type): ?>
              <div class="col-6">
                <a href="shop.php?skinType=<?php echo strtolower($type); ?>" class="border border-charcoal-30 text-center py-3 text-charcoal text-decoration-none d-block text-xs fw-semibold text-uppercase tracking-wider" style="transition: all 0.3s ease; letter-spacing: 0.15em;" onmouseover="this.style.borderColor='var(--color-primary)'; this.style.backgroundColor='rgba(168, 195, 160, 0.15)'" onmouseout="this.style.borderColor='rgba(46, 46, 46, 0.3)'; this.style.backgroundColor='transparent'">
                  <?php echo $type; ?>
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="col-12 col-md-6 h-auto position-relative" style="min-height: 300px; background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));">
          <img 
            src="https://images.unsplash.com/photo-1616683693504-3ea7e9ad6ece?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
            alt="GlowCare skincare formulation model" 
            width="600" 
            height="400" 
            loading="lazy" 
            class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
            onerror="this.style.display='none'"
          />
        </div>
      </div>
    </div>
  </section>

  <!-- New Arrivals -->
  <section class="py-5 mb-4">
    <div class="container-xxl px-4">
      <div class="d-flex justify-content-between align-items-end mb-4">
        <div class="d-flex flex-column">
          <h2 class="fs-2 font-serif text-charcoal mb-0">New Arrivals</h2>
          <div class="bg-secondary-custom mt-1" style="height: 2px; width: 48px;"></div>
        </div>
        <a href="shop.php" class="text-xs text-uppercase fw-bold border-bottom border-dark pb-1 tracking-widest text-charcoal text-decoration-none transition-colors" style="letter-spacing: 0.15em !important;">Explore All</a>
      </div>
      
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 reveal-stagger">
        <?php foreach ($newArrivals as $product): ?>
          <?php include 'partials/product-card.php'; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</div>

<?php
require_once 'footer.php';
?>
