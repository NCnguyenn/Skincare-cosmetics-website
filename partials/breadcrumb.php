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
<nav data-breadcrumb-bar aria-label="Breadcrumb" class="w-100 position-relative" style="background: #FFFBF7; border-bottom: 1px solid rgba(28, 26, 23, 0.16); z-index: 1040;">
  <div class="container-xxl px-4 py-2 d-flex align-items-center flex-wrap gap-2" style="min-height: 44px; color: #1C1A17; font-family: var(--font-sans, sans-serif); font-size: 13px; font-weight: 600; line-height: 1.4;">
    <?php foreach ($breadcrumbs as $index => $item): ?>
      <?php if ($index > 0): ?>
        <span aria-hidden="true" style="color: #1C1A17; opacity: 0.45;">/</span>
      <?php endif; ?>

      <?php if (!empty($item['url'])): ?>
        <a href="<?php echo htmlspecialchars($item['url']); ?>" class="text-decoration-none" style="color: #1C1A17;">
          <?php echo htmlspecialchars($item['label']); ?>
        </a>
      <?php else: ?>
        <span aria-current="page" style="color: #1C1A17;">
          <?php echo htmlspecialchars($item['label']); ?>
        </span>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</nav>
