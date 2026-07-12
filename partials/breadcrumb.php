<?php
/**
 * Reusable Editorial Breadcrumb Navigation Partial
 * 
 * Usage:
 * $breadcrumbs = [
 *     ['label' => 'Home', 'url' => 'index.php'],
 *     ['label' => 'Shop All', 'url' => 'shop.php'],
 *     ['label' => 'Current Page'] // no url = active page
 * ];
 * require 'partials/breadcrumb.php';
 */
if (!isset($breadcrumbs) || !is_array($breadcrumbs) || empty($breadcrumbs)) {
    return;
}
?>
<nav aria-label="Breadcrumb" class="bg-transparent border-bottom border-charcoal-10 w-100 position-relative z-2">
  <div class="container-xxl px-4 py-3 text-xs text-uppercase fw-bold tracking-widest text-charcoal-50 d-flex align-items-center flex-wrap gap-2" style="font-size: 11px; letter-spacing: 0.12em;">
    <?php foreach ($breadcrumbs as $index => $item): ?>
      <?php if ($index > 0): ?>
        <span class="text-charcoal-30 select-none">/</span>
      <?php endif; ?>

      <?php if (!empty($item['url'])): ?>
        <a href="<?php echo htmlspecialchars($item['url']); ?>" class="text-decoration-none text-charcoal-50 hover-text-secondary-custom transition-colors" style="transition: color 0.3s ease;">
          <?php echo htmlspecialchars($item['label']); ?>
        </a>
      <?php else: ?>
        <span class="text-charcoal fw-bold" aria-current="page">
          <?php echo htmlspecialchars($item['label']); ?>
        </span>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</nav>
