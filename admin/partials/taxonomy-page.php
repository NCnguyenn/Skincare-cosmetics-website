<?php
declare(strict_types=1);

$taxonomyErrors = [];
$taxonomyNotice = isset($_GET['saved']) ? $taxonomyLabel . ' saved.' : '';
$taxonomyEditId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT) ?: null;
$taxonomyRows = adminListTaxonomy($db, $taxonomyEntity)['items'] ?? [];
$taxonomyEdit = null;
if ($taxonomyEditId !== null) {
    foreach ($taxonomyRows as $row) {
        if ((int) $row['id'] === $taxonomyEditId) { $taxonomyEdit = $row; break; }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $taxonomyErrors['form'] = 'Your session has expired. Please retry.';
    } else {
        $result = adminSaveTaxonomy($db, $taxonomyEntity, filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: null, $_POST, (int) $adminUser['id']);
        if ($result['ok'] ?? false) {
            header('Location: ' . basename((string) $_SERVER['PHP_SELF']) . '?saved=1');
            exit;
        }
        $taxonomyErrors = $result['errors'] ?? ['form' => 'This catalogue value could not be saved.'];
    }
}

$taxonomyValues = array_merge([
    'id' => '', 'name' => '', 'slug' => '', 'description' => '', 'sort_order' => 0, 'is_active' => 1,
], $taxonomyEdit ?: [], $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : []);
$adminPageTitle = $taxonomyLabel . 's';
$adminBreadcrumbs = [['label' => 'Dashboard', 'href' => 'index.php'], ['label' => 'Products', 'href' => 'products.php'], ['label' => $adminPageTitle]];
require __DIR__ . '/../_layout.php';
?>
<section class="admin-page-intro admin-page-intro--compact"><div><p class="admin-kicker">Catalogue taxonomy</p><h2 class="admin-display-title"><?php echo $adminEscape($adminPageTitle); ?></h2><p class="admin-muted-copy">Reusable options keep Admin product data aligned with User filters.</p></div><a href="products.php" class="admin-button admin-button--secondary">Back to products</a></section>
<?php if ($taxonomyNotice): ?><div class="admin-alert admin-alert--success"><?php echo $adminEscape($taxonomyNotice); ?></div><?php endif; ?>
<?php if ($taxonomyErrors): ?><div class="admin-alert admin-alert--error" role="alert"><ul><?php foreach ($taxonomyErrors as $message): ?><li><?php echo $adminEscape($message); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="admin-split-grid"><section class="admin-data-card"><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Name</th><th>Slug</th><th>Status</th><th><span class="visually-hidden">Actions</span></th></tr></thead><tbody><?php foreach ($taxonomyRows as $row): ?><tr><td><strong><?php echo $adminEscape($row['name']); ?></strong></td><td><?php echo $adminEscape($row['slug']); ?></td><td><span class="admin-status-badge"><?php echo !empty($row['is_active']) ? 'active' : 'inactive'; ?></span></td><td class="admin-table-actions"><a href="?edit=<?php echo (int) $row['id']; ?>" class="admin-inline-link">Edit</a></td></tr><?php endforeach; ?></tbody></table></div></section><form method="post" class="admin-form-card"><input type="hidden" name="csrf_token" value="<?php echo $adminEscape(csrfToken()); ?>"><?php if ($taxonomyEdit): ?><input type="hidden" name="id" value="<?php echo (int) $taxonomyEdit['id']; ?>"><?php endif; ?><div class="admin-form-card__head"><p class="admin-kicker"><?php echo $taxonomyEdit ? 'Edit value' : 'New value'; ?></p><h3><?php echo $taxonomyEdit ? 'Edit' : 'Add'; ?> <?php echo $adminEscape(strtolower($taxonomyLabel)); ?></h3></div><div class="admin-form-grid admin-form-grid--single"><label><span>Name</span><input name="name" value="<?php echo $adminEscape($taxonomyValues['name']); ?>" required maxlength="100"></label><label><span>Slug</span><input name="slug" value="<?php echo $adminEscape($taxonomyValues['slug']); ?>" required pattern="[a-z0-9]+(?:-[a-z0-9]+)*"></label><?php if ($taxonomyEntity === 'category'): ?><label><span>Description</span><textarea name="description" rows="4"><?php echo $adminEscape($taxonomyValues['description']); ?></textarea></label><?php endif; ?><?php if ($taxonomyEntity !== 'brand'): ?><label><span>Sort order</span><input type="number" name="sort_order" value="<?php echo (int) $taxonomyValues['sort_order']; ?>"></label><?php endif; ?><label class="admin-check"><input type="checkbox" name="is_active" value="1"<?php echo !empty($taxonomyValues['is_active']) ? ' checked' : ''; ?>><span>Active</span></label></div><button class="admin-button admin-button--primary" type="submit">Save <?php echo $adminEscape(strtolower($taxonomyLabel)); ?></button><?php if ($taxonomyEdit): ?><a class="admin-inline-link admin-form-cancel" href="<?php echo basename((string) $_SERVER['PHP_SELF']); ?>">Cancel edit</a><?php endif; ?></form></div>
<?php require __DIR__ . '/../_footer.php'; ?>
