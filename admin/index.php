<?php
declare(strict_types=1);

$adminPageTitle = 'Dashboard';
$adminBreadcrumbs = [];
require __DIR__ . '/_layout.php';
?>
<section class="admin-page-intro">
  <div>
    <p class="admin-kicker">Today at Lumenora</p>
    <h2 class="admin-display-title">A clear view of the desk.</h2>
    <p class="admin-muted-copy">Monitor the catalogue, orders and customer care from one calm workspace.</p>
  </div>
  <a class="admin-button admin-button--primary" href="products.php"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add product</a>
</section>
<section class="admin-metric-grid" aria-label="Dashboard overview">
  <?php foreach ([['label' => 'Revenue today', 'value' => '$0.00', 'note' => 'Awaiting live metrics'], ['label' => 'Open orders', 'value' => '0', 'note' => 'No status changes yet'], ['label' => 'Low stock', 'value' => '0', 'note' => 'Stock watch is clear'], ['label' => 'New messages', 'value' => '0', 'note' => 'Inbox is clear']] as $metric): ?>
    <article class="admin-metric-card">
      <p><?php echo htmlspecialchars($metric['label'], ENT_QUOTES, 'UTF-8'); ?></p>
      <strong><?php echo htmlspecialchars($metric['value'], ENT_QUOTES, 'UTF-8'); ?></strong>
      <small><?php echo htmlspecialchars($metric['note'], ENT_QUOTES, 'UTF-8'); ?></small>
    </article>
  <?php endforeach; ?>
</section>
<section class="admin-panel-grid">
  <article class="admin-panel-card admin-panel-card--wide">
    <div class="admin-panel-card__head"><div><p class="admin-kicker">Next in line</p><h2>Recent orders</h2></div><a href="orders.php" class="admin-inline-link">View all <span aria-hidden="true">→</span></a></div>
    <div class="admin-empty-state"><i class="fa-regular fa-file-lines" aria-hidden="true"></i><h3>No orders to review</h3><p>New orders will appear here with their payment and fulfilment status.</p></div>
  </article>
  <article class="admin-panel-card">
    <div class="admin-panel-card__head"><div><p class="admin-kicker">Catalogue health</p><h2>Media readiness</h2></div><a href="products.php" class="admin-inline-link">Open catalogue <span aria-hidden="true">→</span></a></div>
    <div class="admin-health-meter"><span style="width: 100%;"></span></div><p class="admin-muted-copy">All currently active products have a primary image.</p>
  </article>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
