<?php
declare(strict_types=1);
$taxonomyErrors = [];
$taxonomyNotice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) $taxonomyErrors['form'] = 'Your session has expired. Please retry.';
    else {
        $result = adminSaveTaxonomy($db, $taxonomyEntity, filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: null, $_POST, (int) $adminUser['id']);
        if ($result['ok'] ?? false) { header('Location: ' . basename((string) $_SERVER['PHP_SELF']) . '?saved=1'); exit; }
        $taxonomyErrors = $result['errors'] ?? ['form' => 'This catalogue value could not be saved.'];
    }
}
if (isset($_GET['saved'])) $taxonomyNotice = $taxonomyLabel . ' saved.';
$taxonomyRows = adminListTaxonomy($db, $taxonomyEntity)['items'] ?? [];
$adminPageTitle = $taxonomyLabel . 's';
$adminBreadcrumbs = [['label' => 'Dashboard', 'href' => 'index.php'], ['label' => 'Products', 'href' => 'products.php'], ['label' => $adminPageTitle]];
require __DIR__ . '/../_layout.php';
?>
<section class="admin-page-intro admin-page-intro--compact"><div><p class="admin-kicker">Catalogue taxonomy</p><h2 class="admin-display-title"><?php echo $adminEscape($adminPageTitle); ?></h2><p class="admin-muted-copy">Reusable options keep Admin product data aligned with User filters.</p></div><a href="products.php" class="admin-button admin-button--secondary">Back to products</a></section>
<?php if ($taxonomyNotice): ?><div class="admin-alert admin-alert--success"><?php echo $adminEscape($taxonomyNotice); ?></div><?php endif; ?>
<div class="admin-split-grid"><section class="admin-data-card"><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Name</th><th>Slug</th><th>Status</th></tr></thead><tbody><?php foreach ($taxonomyRows as $row): ?><tr><td><strong><?php echo $adminEscape($row['name']); ?></strong></td><td><?php echo $adminEscape($row['slug']); ?></td><td><span class="admin-status-badge"><?php echo !empty($row['is_active']) ? 'active' : 'inactive'; ?></span></td></tr><?php endforeach; ?></tbody></table></div></section><form method="post" class="admin-form-card"><input type="hidden" name="csrf_token" value="<?php echo $adminEscape(csrfToken()); ?>"><div class="admin-form-card__head"><p class="admin-kicker">New value</p><h3>Add <?php echo $adminEscape(strtolower($taxonomyLabel)); ?></h3></div><div class="admin-form-grid admin-form-grid--single"><label><span>Name</span><input name="name" required maxlength="100"></label><label><span>Slug</span><input name="slug" required pattern="[a-z0-9]+(?:-[a-z0-9]+)*"></label><?php if ($taxonomyEntity === 'category'): ?><label><span>Description</span><textarea name="description" rows="4"></textarea></label><?php endif; ?><?php if ($taxonomyEntity !== 'brand'): ?><label><span>Sort order</span><input type="number" name="sort_order" value="0"></label><?php endif; ?><label class="admin-check"><input type="checkbox" name="is_active" value="1" checked><span>Active</span></label></div><button class="admin-button admin-button--primary" type="submit">Save <?php echo $adminEscape(strtolower($taxonomyLabel)); ?></button></form></div>
<?php require __DIR__ . '/../_footer.php'; ?>
