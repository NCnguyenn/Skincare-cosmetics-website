<?php
declare(strict_types=1);
$adminNav = [
    ['label' => 'Dashboard', 'href' => 'index.php', 'icon' => 'fa-chart-line'],
    ['label' => 'Products', 'href' => 'products.php', 'icon' => 'fa-box-open'],
    ['label' => 'Orders', 'href' => 'orders.php', 'icon' => 'fa-receipt'],
    ['label' => 'Customers', 'href' => 'customers.php', 'icon' => 'fa-users'],
    ['label' => 'Content', 'href' => 'content.php', 'icon' => 'fa-pen-nib'],
    ['label' => 'Settings', 'href' => 'settings.php', 'icon' => 'fa-sliders'],
];
$adminCurrentPath = basename((string) ($_SERVER['PHP_SELF'] ?? 'index.php'));
?>
<aside id="admin-sidebar" class="admin-sidebar" data-admin-sidebar aria-label="Admin navigation">
  <div class="admin-sidebar__head">
    <a href="index.php" class="admin-brand" aria-label="Lumenora Admin dashboard">
      <span class="admin-brand__wordmark">Lumenora</span>
      <span class="admin-brand__label">Admin desk</span>
    </a>
    <button type="button" class="admin-icon-button admin-sidebar__close" data-admin-sidebar-close aria-label="Close Admin navigation">
      <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>
  </div>
  <p class="admin-sidebar__eyebrow">Operations</p>
  <nav class="admin-sidebar__nav" aria-label="Admin modules">
    <?php foreach ($adminNav as $item): ?>
      <?php $isActive = $adminCurrentPath === $item['href']; ?>
      <a href="<?php echo htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8'); ?>" class="admin-nav-link<?php echo $isActive ? ' is-active' : ''; ?>"<?php echo $isActive ? ' aria-current="page"' : ''; ?>>
        <i class="fa-solid <?php echo htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></i>
        <span><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></span>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="admin-sidebar__foot">
    <a href="../index.php" class="admin-sidebar__user-link">
      <span class="admin-avatar" aria-hidden="true"><?php echo strtoupper(substr((string) ($adminUser['full_name'] ?: $adminUser['email']), 0, 1)); ?></span>
      <span class="admin-sidebar__user-copy">
        <strong><?php echo htmlspecialchars((string) ($adminUser['full_name'] ?: 'Admin'), ENT_QUOTES, 'UTF-8'); ?></strong>
        <small>View storefront</small>
      </span>
    </a>
  </div>
</aside>
<div class="admin-sidebar-backdrop" data-admin-sidebar-close aria-hidden="true"></div>
