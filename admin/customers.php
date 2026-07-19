<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/admin_auth.php';
require_once __DIR__ . '/../lib/admin_customer_service.php';
$db = getDB(); $adminUser = requireAdminUser($db);
$filters = ['search' => trim((string) ($_GET['search'] ?? '')), 'status' => trim((string) ($_GET['status'] ?? ''))];
$page = max(1, (int) ($_GET['page'] ?? 1)); $customers = adminListCustomers($db, $filters, $page, 20);
$adminPageTitle = 'Customers'; $adminBreadcrumbs = [['label' => 'Dashboard', 'href' => 'index.php'], ['label' => 'Customers']];
require __DIR__ . '/_layout.php';
?>
<section class="admin-page-intro admin-page-intro--compact"><div><p class="admin-kicker">Relationship desk</p><h2 class="admin-display-title">Customers</h2><p class="admin-muted-copy">View customer profiles and history without exposing credentials or order snapshots for editing.</p></div></section>
<form method="get" class="admin-filter-bar" role="search"><label><span>Search</span><input type="search" name="search" value="<?php echo $adminEscape($filters['search']); ?>" placeholder="Name, email or phone"></label><label><span>Status</span><select name="status"><option value="">All statuses</option><option value="active"<?php echo $filters['status'] === 'active' ? ' selected' : ''; ?>>Active</option><option value="inactive"<?php echo $filters['status'] === 'inactive' ? ' selected' : ''; ?>>Inactive</option></select></label><button class="admin-button admin-button--secondary" type="submit">Filter</button></form>
<section class="admin-data-card"><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Customer</th><th>Contact</th><th>Orders</th><th>Lifetime value</th><th>Status</th><th><span class="visually-hidden">Actions</span></th></tr></thead><tbody><?php foreach ($customers['items'] as $customer): ?><tr><td><strong><?php echo $adminEscape($customer['full_name'] ?: 'Unnamed customer'); ?></strong><small><?php echo $adminEscape($customer['email']); ?></small></td><td><?php echo $adminEscape((string) ($customer['phone'] ?? '—')); ?></td><td><?php echo (int) $customer['order_count']; ?></td><td>USD <?php echo number_format((float) $customer['lifetime_value'], 2); ?></td><td><span class="admin-status-badge admin-status-badge--<?php echo $adminEscape($customer['status']); ?>"><?php echo $adminEscape($customer['status']); ?></span></td><td class="admin-table-actions"><a href="customer-detail.php?id=<?php echo (int) $customer['id']; ?>" class="admin-inline-link">View</a></td></tr><?php endforeach; ?><?php if ($customers['items'] === []): ?><tr><td colspan="6"><div class="admin-empty-state"><h3>No customers found</h3><p>Try another search or status filter.</p></div></td></tr><?php endif; ?></tbody></table></div></section>
<nav class="admin-pagination" aria-label="Customers pages"><?php for ($number = 1; $number <= $customers['pagination']['total_pages']; $number++): $query = array_filter(array_merge($filters, ['page' => $number]), static fn ($value): bool => $value !== '' && $value !== null); ?><a href="?<?php echo $adminEscape(http_build_query($query)); ?>" class="<?php echo $number === $page ? 'is-active' : ''; ?>"><?php echo $number; ?></a><?php endfor; ?></nav>
<?php require __DIR__ . '/_footer.php'; ?>
