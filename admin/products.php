<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/admin_auth.php';
require_once __DIR__ . '/../lib/admin_catalog_service.php';

$db = getDB();
$adminUser = requireAdminUser($db);
$filters = [
    'search' => trim((string) ($_GET['search'] ?? '')),
    'status' => trim((string) ($_GET['status'] ?? '')),
    'brand_id' => $_GET['brand_id'] ?? null,
];
$page = max(1, (int) ($_GET['page'] ?? 1));
$products = adminListProducts($db, $filters, $page, 20);
$brands = adminListTaxonomy($db, 'brand')['items'] ?? [];
$adminPageTitle = 'Products';
$adminBreadcrumbs = [['label' => 'Dashboard', 'href' => 'index.php'], ['label' => 'Products']];
require __DIR__ . '/_layout.php';
?>
<section class="admin-page-intro admin-page-intro--compact">
  <div><p class="admin-kicker">Catalogue desk</p><h2 class="admin-display-title">Products</h2><p class="admin-muted-copy">Manage canonical product data, stock and User visibility.</p></div>
  <div class="admin-intro-actions"><a class="admin-button admin-button--secondary" href="brands.php">Brands</a><a class="admin-button admin-button--secondary" href="categories.php">Categories</a><a class="admin-button admin-button--secondary" href="types.php">Types</a><a class="admin-button admin-button--primary" href="product-edit.php"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add product</a></div>
</section>
<form method="get" class="admin-filter-bar" role="search">
  <label><span>Search</span><input type="search" name="search" value="<?php echo $adminEscape($filters['search']); ?>" placeholder="Name, SKU or legacy ID"></label>
  <label><span>Status</span><select name="status"><option value="">All statuses</option><option value="active"<?php echo $filters['status'] === 'active' ? ' selected' : ''; ?>>Active</option><option value="inactive"<?php echo $filters['status'] === 'inactive' ? ' selected' : ''; ?>>Inactive</option></select></label>
  <label><span>Brand</span><select name="brand_id"><option value="">All brands</option><?php foreach ($brands as $brand): ?><option value="<?php echo (int) $brand['id']; ?>"<?php echo (int) ($filters['brand_id'] ?? 0) === (int) $brand['id'] ? ' selected' : ''; ?>><?php echo $adminEscape($brand['name']); ?></option><?php endforeach; ?></select></label>
  <button class="admin-button admin-button--secondary" type="submit">Filter</button>
</form>
<section class="admin-data-card">
  <div class="admin-table-wrap">
    <table class="admin-table admin-table--products">
      <thead><tr><th>Product</th><th>Taxonomy</th><th>Price</th><th>Stock</th><th>Tag</th><th>Status</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
      <tbody>
      <?php foreach ($products['items'] as $product): ?>
        <tr>
          <td><div class="admin-product-cell"><div class="admin-product-thumb"><?php if ($product['image_path']): ?><img src="../<?php echo $adminEscape($product['image_path']); ?>" alt="" width="48" height="60"><?php else: ?><i class="fa-regular fa-image" aria-hidden="true"></i><?php endif; ?></div><span><strong><?php echo $adminEscape($product['name']); ?></strong><small><?php echo $adminEscape($product['sku']); ?> · <?php echo $adminEscape($product['legacy_id']); ?></small></span></div></td>
          <td><strong><?php echo $adminEscape($product['brand_name']); ?></strong><small><?php echo $adminEscape($product['category_name']); ?> / <?php echo $adminEscape($product['type_name']); ?></small></td>
          <td>$<?php echo number_format((float) $product['price'], 2); ?></td>
          <td><span class="<?php echo $product['stock_quantity'] <= 5 ? 'admin-stock-low' : ''; ?>"><?php echo (int) $product['stock_quantity']; ?></span></td>
          <td><?php if ($product['display_tag_label']): ?><span class="admin-product-tag"><?php echo $adminEscape($product['display_tag_label']); ?></span><?php else: ?><span aria-label="No tag">&mdash;</span><?php endif; ?></td>
          <td><span class="admin-status-badge admin-status-badge--<?php echo $adminEscape($product['status']); ?>"><?php echo $adminEscape($product['status']); ?></span><?php if (!$product['has_primary_image']): ?><small class="admin-warning-copy">Primary image required</small><?php endif; ?></td>
          <td class="admin-table-actions"><a href="product-edit.php?id=<?php echo (int) $product['id']; ?>" class="admin-inline-link">Edit</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if ($products['items'] === []): ?><tr><td colspan="7"><div class="admin-empty-state"><h3>No products found</h3><p>Adjust the filters or add a new catalogue item.</p></div></td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<nav class="admin-pagination" aria-label="Products pages">
  <?php for ($number = 1; $number <= $products['pagination']['total_pages']; $number++): ?>
    <?php $query = array_filter(array_merge($filters, ['page' => $number]), static fn ($value): bool => $value !== '' && $value !== null); ?>
    <a href="?<?php echo $adminEscape(http_build_query($query)); ?>" class="<?php echo $number === $page ? 'is-active' : ''; ?>"><?php echo $number; ?></a>
  <?php endfor; ?>
</nav>
<?php require __DIR__ . '/_footer.php'; ?>
