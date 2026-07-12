<?php
require_once 'header.php';

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Page Not Found']
];
require __DIR__ . '/partials/breadcrumb.php';
?>

<div class="bg-background d-flex align-items-center justify-content-center px-3 py-5" style="min-height: 75vh;">
  <div class="text-center mx-auto" style="max-width: 480px;">
    <span class="text-label text-secondary-custom d-block mb-3" style="font-size: 11px; letter-spacing: 0.15em;">Error 404</span>
    <h1 class="font-serif text-charcoal mb-4" style="font-size: clamp(2.5rem, 6vw, 4rem); line-height: 1.1;">Page Not Found</h1>
    <p class="text-charcoal-70 mb-5 leading-relaxed" style="font-size: 15px; line-height: 1.65;">
      The exquisite page you are looking for has either drifted away or never existed. Let us guide you back to our curated collections.
    </p>
    <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
      <a href="index.php" class="btn btn-premium px-4 py-3">Return Home</a>
      <a href="shop.php" class="btn btn-outline-dark rounded-0 px-4 py-3 text-xs uppercase font-bold tracking-wider hover:bg-dark hover:text-white transition-all" style="font-size: 12px; letter-spacing: 0.15em; border: 1px solid var(--color-charcoal); color: var(--color-charcoal);">Browse Shop</a>
    </div>
  </div>
</div>

<?php
require_once 'footer.php';
?>
