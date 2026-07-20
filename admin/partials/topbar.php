<?php
declare(strict_types=1);
?>
<header class="admin-topbar">
  <button type="button" class="admin-icon-button admin-menu-button" data-admin-sidebar-toggle aria-label="Open Admin navigation" aria-expanded="false" aria-controls="admin-sidebar">
    <i class="fa-solid fa-bars" aria-hidden="true"></i>
  </button>
  <div class="admin-topbar__heading">
    <p class="admin-kicker">Lumenora / Admin</p>
    <h1><?php echo $adminEscape($adminPageTitle); ?></h1>
    <?php if ($adminBreadcrumbs !== []): ?>
      <nav class="admin-breadcrumbs" aria-label="Breadcrumb">
        <?php foreach ($adminBreadcrumbs as $index => $crumb): ?>
          <?php if ($index > 0): ?><span aria-hidden="true">/</span><?php endif; ?>
          <?php if (!empty($crumb['href'])): ?>
            <a href="<?php echo $adminEscape($crumb['href']); ?>"><?php echo $adminEscape($crumb['label'] ?? ''); ?></a>
          <?php else: ?>
            <span><?php echo $adminEscape($crumb['label'] ?? ''); ?></span>
          <?php endif; ?>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>
  </div>
  <div class="admin-topbar__actions">
    <span class="admin-role-chip"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Admin</span>
    <form action="../logout.php" method="post" class="m-0">
      <input type="hidden" name="csrf_token" value="<?php echo $adminEscape(csrfToken()); ?>">
      <button type="submit" class="admin-text-button">Log out</button>
    </form>
  </div>
</header>
