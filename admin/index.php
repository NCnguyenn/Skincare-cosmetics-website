<?php
declare(strict_types=1);

$adminPageTitle = 'Dashboard';
$adminBreadcrumbs = [];
require __DIR__ . '/_layout.php';

require_once __DIR__ . '/../lib/admin_dashboard_service.php';
$dashboardFrom = new DateTimeImmutable('today');
$dashboardTo = $dashboardFrom->modify('+1 day');
$dashboard = adminDashboardSummary(getDB(), $dashboardFrom, $dashboardTo);
$dashboardStatuses = $dashboard['orders_by_status'] ?? [];
$openOrderCount = array_sum(array_intersect_key($dashboardStatuses, array_flip(['pending', 'processing', 'shipped'])));
$newMessageCount = count(array_filter($dashboard['recent_messages'] ?? [], static fn (array $message): bool => $message['status'] === 'new'));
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
  <?php foreach ([
    ['label' => 'Revenue today', 'value' => '$' . number_format((float) ($dashboard['revenue']['gross'] ?? 0), 2), 'note' => (int) ($dashboard['revenue']['order_count'] ?? 0) . ' revenue orders'],
    ['label' => 'Open orders', 'value' => (string) $openOrderCount, 'note' => 'Pending through shipped'],
    ['label' => 'Low stock', 'value' => (string) count($dashboard['low_stock'] ?? []), 'note' => 'Five units or fewer'],
    ['label' => 'New messages', 'value' => (string) $newMessageCount, 'note' => 'Received today'],
  ] as $metric): ?>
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
    <?php if (($dashboard['recent_orders'] ?? []) === []): ?>
      <div class="admin-empty-state"><i class="fa-regular fa-file-lines" aria-hidden="true"></i><h3>No orders to review</h3><p>New orders will appear here with their payment and fulfilment status.</p></div>
    <?php else: ?>
      <div class="admin-dashboard-list">
        <?php foreach ($dashboard['recent_orders'] as $order): ?>
          <a href="order-detail.php?order=<?php echo urlencode($order['order_number']); ?>" class="admin-dashboard-row">
            <span><strong><?php echo $adminEscape($order['order_number']); ?></strong><small><?php echo $adminEscape($order['customer_name'] ?: $order['customer_email']); ?></small></span>
            <span class="admin-status-badge admin-status-badge--<?php echo $adminEscape($order['status']); ?>"><?php echo $adminEscape($order['status']); ?></span>
            <strong><?php echo $adminEscape($order['currency']); ?> <?php echo number_format((float) $order['total'], 2); ?></strong>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </article>
  <article class="admin-panel-card">
    <div class="admin-panel-card__head"><div><p class="admin-kicker">Catalogue health</p><h2>Media readiness</h2></div><a href="products.php" class="admin-inline-link">Open catalogue <span aria-hidden="true">→</span></a></div>
    <?php $catalogTotal = max(1, (int) (($dashboard['catalog']['active'] ?? 0) + ($dashboard['catalog']['inactive'] ?? 0))); ?>
    <div class="admin-health-meter"><span style="width: <?php echo number_format(((int) ($dashboard['catalog']['active'] ?? 0) / $catalogTotal) * 100, 1); ?>%;"></span></div>
    <p class="admin-muted-copy"><?php echo (int) ($dashboard['catalog']['active'] ?? 0); ?> active products and <?php echo (int) ($dashboard['catalog']['inactive'] ?? 0); ?> inactive products.</p>
  </article>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
