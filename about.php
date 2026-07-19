<?php
require_once 'db.php';
require_once 'header.php';

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'About Us']
];
require __DIR__ . '/partials/breadcrumb.php';
?>

<div class="w-100 bg-background">
  <!-- Hero Header -->
  <section class="position-relative w-100 d-flex align-items-center bg-hero-bg overflow-hidden" style="height: 50vh;">
    <!-- Background image with blur and blend -->
    <div class="position-absolute top-0 start-0 w-100 h-100 z-0">
      <img 
        src="https://images.unsplash.com/photo-1608248597279-f99d160bfcbc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
        alt="Botanical skincare elements" 
        class="w-100 h-100 object-fit-cover opacity-25"
        style="transform: scale(1.05); filter: grayscale(20%);"
      />
      <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient" style="background: linear-gradient(to bottom, rgba(255, 251, 247, 0.4), rgba(255, 251, 247, 0.9));"></div>
    </div>
    
    <div class="position-relative z-1 container-xxl px-4 text-center mx-auto">
      <span class="text-uppercase text-xs tracking-widest text-primary-custom fw-bold mb-3 d-block" style="letter-spacing: 0.3em !important;">Our Story</span>
      <h1 class="font-serif text-charcoal mb-4 fs-1" style="font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 700;">Crafted for Radiance</h1>
      <div class="bg-secondary-custom mx-auto mt-2 mb-4" style="height: 2px; width: 60px;"></div>
      <p class="text-charcoal-70 mx-auto" style="font-size: 15px; max-width: 600px; line-height: 1.8;">
        Lumenora was born out of a desire for simplicity, purity, and mindful indulgence. We bridge dermatological precision with botanical elements to support your skin's natural longevity.
      </p>
    </div>
  </section>

  <!-- Philosophy & Values Grid -->
  <section id="standards" class="py-5 border-top border-bottom border-charcoal-10">
    <div class="container-xxl px-4 py-3">
      <div class="text-center mb-5">
        <span class="text-uppercase text-xxs tracking-widest text-secondary-custom fw-bold d-block mb-2" style="letter-spacing: 0.2em !important;">How We Formulate</span>
        <h2 class="font-serif text-charcoal mb-0 fs-2">Our Core Pillars</h2>
      </div>
      
      <div class="row row-cols-1 row-cols-md-3 g-4 reveal-stagger">
        <!-- Pillar 1 -->
        <div class="col reveal">
          <div class="p-4 p-lg-5 h-100 border border-charcoal-10 bg-white text-center d-flex flex-column align-items-center">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-primary-custom bg-primary-custom bg-opacity-10 mb-4" style="width: 64px; height: 64px;">
              <i class="fa-solid fa-leaf fs-4"></i>
            </div>
            <h3 class="font-serif text-charcoal mb-3 fs-4">Absolute Purity</h3>
            <p class="text-charcoal-70 text-sm mb-0" style="line-height: 1.7;">
              Every active botanical extract is responsibly sourced and tested for extreme purity. We formulate without synthetic fillers, microplastics, or parabens.
            </p>
          </div>
        </div>
        
        <!-- Pillar 2 -->
        <div class="col reveal">
          <div class="p-4 p-lg-5 h-100 border border-charcoal-10 bg-white text-center d-flex flex-column align-items-center">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-primary-custom bg-primary-custom bg-opacity-10 mb-4" style="width: 64px; height: 64px;">
              <i class="fa-solid fa-square-poll-vertical fs-4"></i>
            </div>
            <h3 class="font-serif text-charcoal mb-3 fs-4">Clinically Proven</h3>
            <p class="text-charcoal-70 text-sm mb-0" style="line-height: 1.7;">
              Purity means nothing without performance. Our elixirs leverage scientifically verified concentrations of peptides, vitamins, and antioxidants to repair the skin barrier.
            </p>
          </div>
        </div>
        
        <!-- Pillar 3 -->
        <div class="col reveal">
          <div class="p-4 p-lg-5 h-100 border border-charcoal-10 bg-white text-center d-flex flex-column align-items-center">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-primary-custom bg-primary-custom bg-opacity-10 mb-4" style="width: 64px; height: 64px;">
              <i class="fa-solid fa-earth-americas fs-4"></i>
            </div>
            <h3 class="font-serif text-charcoal mb-3 fs-4">Conscious Luxury</h3>
            <p class="text-charcoal-70 text-sm mb-0" style="line-height: 1.7;">
              Sustainable design is embedded in our DNA. We use infinitely recyclable violet glass jars and FSC-certified paper packages to protect both our formulas and the planet.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Editorial Brand Story -->
  <section id="partners" class="py-5 bg-white">
    <div class="container-xxl px-4 py-4">
      <div class="row g-5 align-items-center">
        <!-- Left Column: Story Text -->
        <div class="col-12 col-lg-6">
          <div class="pe-lg-4">
            <span class="text-uppercase text-xs tracking-widest text-primary-custom fw-bold mb-3 d-block" style="letter-spacing: 0.15em !important;">Slow Skincare Movement</span>
            <h2 class="font-serif text-charcoal mb-4 fs-1" style="line-height: 1.25;">Crafted for rituals, not routines.</h2>
            <p class="text-charcoal-70 mb-4" style="font-size: 14px; line-height: 1.8;">
              Modern life demands constant speed, but beautiful skin thrives on patient care. At Lumenora, we advocate for the <em>Slow Skincare Movement</em>—the art of building a targeted, mindful daily ritual that delivers lasting skin longevity.
            </p>
            <p class="text-charcoal-70 mb-4" style="font-size: 14px; line-height: 1.8;">
              Founded in 2021 by dermatologists and organic chemists, we embarked on a mission to simplify skincare. Rather than chasing fleeting trends, we develop stable, high-potency formulations that target the root causes of inflammation and dryness.
            </p>
            <blockquote class="border-start border-3 border-primary-custom ps-4 py-1 my-4 italic text-charcoal-70 font-serif" style="font-size: 16px;">
              "We believe skin wellness is a reflection of overall harmony. Our botanical elixirs are crafted to nurture, soothe, and elevate your everyday beauty space."
            </blockquote>
            <p class="text-charcoal-70 mb-0" style="font-size: 14px; line-height: 1.8;">
              Today, our small laboratory in the Pacific Northwest continues to blend organic herbs with active peptide complexes, hand-bottling each batch to preserve maximum antioxidant potency.
            </p>
          </div>
        </div>
        
        <!-- Right Column: Story Image Grid -->
        <div class="col-12 col-lg-6">
          <div class="row g-3">
            <div class="col-6">
              <div class="overflow-hidden border border-charcoal-10 mb-3" style="aspect-ratio: 3/4;">
                <img 
                  src="https://images.unsplash.com/photo-1620916566398-39f1143ab7be?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                  alt="Rose Petal Toner" 
                  class="w-100 h-100 object-fit-cover hover-scale"
                  style="transition: transform 0.6s ease;"
                  onmouseover="this.style.transform='scale(1.05)'"
                  onmouseout="this.style.transform='scale(1)'"
                />
              </div>
            </div>
            <div class="col-6">
              <div class="overflow-hidden border border-charcoal-10 mt-4" style="aspect-ratio: 3/4;">
                <img 
                  src="https://images.unsplash.com/photo-1556229174-5e42a09e45af?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                  alt="Applying Serum" 
                  class="w-100 h-100 object-fit-cover hover-scale"
                  style="transition: transform 0.6s ease;"
                  onmouseover="this.style.transform='scale(1.05)'"
                  onmouseout="this.style.transform='scale(1)'"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Quiz CTA Banner (Harmonized Pastel Redesign) -->
  <section class="py-5">
    <div class="container-xxl px-4 py-3">
      <div class="rounded-2 overflow-hidden d-flex flex-column flex-md-row shadow-sm border border-charcoal-10" style="background-color: #f7eae1;">
        <div class="col-12 col-md-6 p-4 p-md-5 d-flex flex-column justify-content-center">
          <span class="text-primary-custom tracking-wider text-xs text-uppercase mb-2 fw-bold" style="letter-spacing: 0.15em !important;">Apothecary Discovery</span>
          <h2 class="fs-1 font-serif text-charcoal mb-3">Find Your Skin Match</h2>
          <p class="text-charcoal-70 mb-4" style="font-size: 14px; line-height: 1.6;">
            Take our brief, dermatologist-backed Skin Type Quiz to discover a custom-tailored luxury routine designed specifically for your skin concerns.
          </p>
          <div>
            <a href="quiz.php" class="btn-premium px-4 py-3">
              Start The Quiz
            </a>
          </div>
        </div>
        <div class="col-12 col-md-6 h-auto position-relative" style="min-height: 300px;">
          <img 
            src="https://images.unsplash.com/photo-1616683693504-3ea7e9ad6ece?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
            alt="Lumenora skincare formulation model"
            class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
          />
        </div>
      </div>
    </div>
  </section>
</div>

<script>
// Scroll reveal handler using IntersectionObserver
document.addEventListener('DOMContentLoaded', () => {
    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    reveals.forEach(el => observer.observe(el));
});
</script>

<?php
require_once 'footer.php';
?>
