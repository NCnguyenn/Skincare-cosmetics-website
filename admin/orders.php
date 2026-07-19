<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/admin_auth.php';
require_once __DIR__ . '/../lib/admin_order_service.php';

$db = getDB();
$adminUser = requireAdminUser($db);
$filters = ['search' => trim((string) ($_GET['search'] ?? '')), 'status' => trim((string) ($_GET['status'] ?? ''))];
$page = max(1, (int) ($_GET['page'] ?? 1));
$orders = adminListOrders($db, $filters, $page, 20);
$adminPageTitle = 'Orders';
$adminBreadcrumbs = [['label' => 'Dashboard', 'href' => 'index.php'], ['label' => 'Orders']];
require __DIR__ . '/_layout.php';
?>
<section class="admin-page-intro admin-page-intro--compact"><div><p class="admin-kicker">Fulfilment desk</p><h2 class="admin-display-title">Orders</h2><p class="admin-muted-copy">Review persisted totals and move fulfilment status through the approved workflow.</p></div></section>
<form method="get" class="admin-filter-bar" role="search">
  <label><span>Search</span><input type="search" name="search" value="<?php echo $adminEscape($filters['search']); ?>" placeholder="Order number, name or email"></label>
  <label><span>Status</span><select name="status"><option value="">All statuses</option><?php foreach (array_keys(adminAllowedOrderTransitions()) as $status): ?><option value="<?php echo $status; ?>"<?php echo $filters['status'] === $status ? ' selected' : ''; ?>><?php echo ucfirst($status); ?></option><?php endforeach; ?></select></label>
  <button class="admin-button admin-button--secondary" type="submit">Filter</button>
</form>
<section class="admin-data-card"><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th><span class="visually-hidden">Actions</span></th></tr></thead><tbody>
<?php foreach ($orders['items'] as $order): ?><tr><td><strong><?php echo $adminEscape($order['order_number']); ?></strong><small><?php echo $adminEscape((string) ($order['placed_at'] ?? $order['created_at'])); ?> · <?php echo (int) $order['item_count']; ?> items</small></td><td><strong><?php echo $adminEscape($order['customer_name']); ?></strong><small><?php echo $adminEscape($order['customer_email']); ?></small></td><td><?php echo $adminEscape($order['currency']); ?> <?php echo number_format((float) $order['total'], 2); ?></td><td><?php echo $adminEscape((string) ($order['payment_method'] ?? '—')); ?><small><?php echo $adminEscape((string) ($order['payment_status'] ?? '—')); ?></small></td><td><span class="admin-status-badge admin-status-badge--<?php echo $adminEscape($order['status']); ?>"><?php echo $adminEscape($order['status']); ?></span></td><td class="admin-table-actions"><a href="order-detail.php?order=<?php echo rawurlencode($order['order_number']); ?>" class="admin-inline-link">View</a></td></tr><?php endforeach; ?>
<?php if ($orders['items'] === []): ?><tr><td colspan="6"><div class="admin-empty-state"><h3>No orders found</h3><p>Try another search or status filter.</p></div></td></tr><?php endif; ?></tbody></table></div></section>
<nav class="admin-pagination" aria-label="Orders pages"><?php for ($number = 1; $number <= $orders['pagination']['total_pages']; $number++): $query = array_filter(array_merge($filters, ['page' => $number]), static fn ($value): bool => $value !== '' && $value !== null); ?><a href="?<?php echo $adminEscape(http_build_query($query)); ?>" class="<?php echo $number === $page ? 'is-active' : ''; ?>"><?php echo $number; ?></a><?php endfor; ?></nav>
<?php require __DIR__ . '/_footer.php'; ?>
