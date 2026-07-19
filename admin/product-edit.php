<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/admin_auth.php';
require_once __DIR__ . '/../lib/admin_catalog_service.php';

$db = getDB();
$adminUser = requireAdminUser($db);
$productId = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: null;
$product = $productId ? adminCatalogProductRow($db, (int) $productId) : null;
$errors = [];
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Your session has expired. Please retry.';
    } elseif (($_POST['action'] ?? 'save') === 'upload_image' && $productId) {
        $upload = adminUploadProductImage($db, (int) $productId, $_FILES['image'] ?? [], (string) ($_POST['alt_text'] ?? ''), (int) $adminUser['id']);
        if ($upload['ok'] ?? false) $notice = 'Product image uploaded successfully.';
        else $errors['image'] = (string) ($upload['error'] ?? 'Image upload failed.');
    } elseif (($_POST['action'] ?? 'save') === 'set_status' && $product) {
        $statusResult = adminSetProductStatus($db, (string) $product['legacy_id'], (string) ($_POST['status'] ?? ''), (int) $adminUser['id']);
        if ($statusResult['ok'] ?? false) { header('Location: product-edit.php?id=' . (int) $productId . '&saved=status'); exit; }
        $errors['status'] = (string) ($statusResult['error'] ?? 'Status could not be changed.');
    } else {
        $result = adminSaveProduct($db, $productId ? (int) $productId : null, $_POST, (int) $adminUser['id']);
        if ($result['ok'] ?? false) { header('Location: product-edit.php?id=' . (int) $result['data']['id'] . '&saved=1'); exit; }
        $errors = $result['errors'] ?? ['form' => ($result['error'] ?? 'Product could not be saved.')];
    }
    $product = $productId ? adminCatalogProductRow($db, (int) $productId) : null;
}
if (isset($_GET['saved'])) $notice = 'Product changes saved.';

$values = array_merge([
    'sku' => '', 'legacy_id' => '', 'slug' => '', 'name' => '', 'brand_id' => '', 'category_id' => '',
    'product_type_id' => '', 'skin_type' => 'All Skin Types', 'price' => '0.00', 'stock_quantity' => 0,
    'short_description' => '', 'product_detail' => '', 'benefits' => '', 'how_to_use' => '',
    'display_tag_code' => '', 'published_at' => '', 'status' => 'inactive',
], $product ?: [], $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? 'save') === 'save' ? $_POST : []);
$productTags = adminListProductTags($db, $product['display_tag_code'] ?? null);
$brands = adminListTaxonomy($db, 'brand')['items'] ?? [];
$categories = adminListTaxonomy($db, 'category')['items'] ?? [];
$types = adminListTaxonomy($db, 'type')['items'] ?? [];
$images = [];
if ($productId) { $imageStatement = $db->prepare('SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order, id'); $imageStatement->execute([$productId]); $images = $imageStatement->fetchAll(); }
$adminPageTitle = $productId ? 'Edit Product' : 'Add Product';
$adminBreadcrumbs = [['label' => 'Dashboard', 'href' => 'index.php'], ['label' => 'Products', 'href' => 'products.php'], ['label' => $adminPageTitle]];
require __DIR__ . '/_layout.php';
?>
<section class="admin-page-intro admin-page-intro--compact"><div><p class="admin-kicker">Catalogue editor</p><h2 class="admin-display-title"><?php echo $adminEscape($adminPageTitle); ?></h2><p class="admin-muted-copy">User visibility remains locked until canonical data and primary media are valid.</p></div><a href="products.php" class="admin-button admin-button--secondary">Back to products</a></section>
<?php if ($notice): ?><div class="admin-alert admin-alert--success" role="status"><?php echo $adminEscape($notice); ?></div><?php endif; ?>
<?php if ($errors): ?><div class="admin-alert admin-alert--error" role="alert"><strong>Please review the form.</strong><ul><?php foreach ($errors as $field => $message): ?><li><a href="#field-<?php echo $adminEscape($field); ?>"><?php echo $adminEscape($message); ?></a></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="admin-editor-grid">
  <input type="hidden" name="csrf_token" value="<?php echo $adminEscape(csrfToken()); ?>"><input type="hidden" name="action" value="save"><?php if ($productId): ?><input type="hidden" name="id" value="<?php echo (int) $productId; ?>"><?php endif; ?>
  <section class="admin-form-card"><div class="admin-form-card__head"><p class="admin-kicker">Identity</p><h3>Product basics</h3></div><div class="admin-form-grid">
    <?php foreach ([['sku','SKU','text'],['legacy_id','Legacy ID','text'],['slug','Slug','text'],['name','Product name','text']] as [$field,$label,$type]): ?><label id="field-<?php echo $field; ?>"><span><?php echo $label; ?></span><input type="<?php echo $type; ?>" name="<?php echo $field; ?>" value="<?php echo $adminEscape($values[$field]); ?>" required<?php echo $field === 'legacy_id' && $productId ? ' readonly' : ''; ?>><small class="admin-field-error"><?php echo $adminEscape($errors[$field] ?? ''); ?></small></label><?php endforeach; ?>
    <label><span>Brand</span><select name="brand_id" required><?php foreach ($brands as $row): ?><option value="<?php echo (int) $row['id']; ?>"<?php echo (int) $values['brand_id'] === (int) $row['id'] ? ' selected' : ''; ?>><?php echo $adminEscape($row['name']); ?></option><?php endforeach; ?></select></label>
    <label><span>Category</span><select name="category_id" required><?php foreach ($categories as $row): ?><option value="<?php echo (int) $row['id']; ?>"<?php echo (int) $values['category_id'] === (int) $row['id'] ? ' selected' : ''; ?>><?php echo $adminEscape($row['name']); ?></option><?php endforeach; ?></select></label>
    <label><span>Product type</span><select name="product_type_id" required><?php foreach ($types as $row): ?><option value="<?php echo (int) $row['id']; ?>"<?php echo (int) $values['product_type_id'] === (int) $row['id'] ? ' selected' : ''; ?>><?php echo $adminEscape($row['name']); ?></option><?php endforeach; ?></select></label>
    <label><span>Skin type</span><input type="text" name="skin_type" value="<?php echo $adminEscape($values['skin_type']); ?>" required></label>
  </div></section>
  <section class="admin-form-card"><div class="admin-form-card__head"><p class="admin-kicker">Commerce</p><h3>Price, stock and tag</h3></div><div class="admin-form-grid"><label><span>Price (USD)</span><input type="number" name="price" min="0" step="0.01" value="<?php echo $adminEscape($values['price']); ?>" required></label><label><span>Stock quantity</span><input type="number" name="stock_quantity" min="0" step="1" value="<?php echo (int) $values['stock_quantity']; ?>" required></label><label id="field-display_tag_code"><span>Display tag</span><select name="display_tag_code"><option value="">No tag</option><?php foreach ($productTags as $tag): ?><option value="<?php echo $adminEscape($tag['code']); ?>"<?php echo (string) $values['display_tag_code'] === (string) $tag['code'] ? ' selected' : ''; ?>><?php echo $adminEscape($tag['label']); ?><?php echo (int) $tag['is_active'] === 1 ? '' : ' (inactive)'; ?></option><?php endforeach; ?></select><small class="admin-field-error"><?php echo $adminEscape($errors['display_tag_code'] ?? ''); ?></small></label><label><span>Publication time</span><input type="text" name="published_at" value="<?php echo $adminEscape($values['published_at']); ?>" placeholder="YYYY-MM-DD HH:MM:SS"></label><label><span>Editing status</span><input type="text" value="<?php echo $adminEscape($values['status']); ?>" disabled><input type="hidden" name="status" value="<?php echo $adminEscape($values['status']); ?>"></label></div></section>
  <section class="admin-form-card admin-form-card--full"><div class="admin-form-card__head"><p class="admin-kicker">Editorial copy</p><h3>User-facing content</h3></div><div class="admin-form-grid admin-form-grid--copy"><?php foreach ([['short_description','Short description'],['product_detail','Product detail'],['benefits','Benefits'],['how_to_use','How to use']] as [$field,$label]): ?><label><span><?php echo $label; ?></span><textarea name="<?php echo $field; ?>" rows="5"><?php echo $adminEscape($values[$field]); ?></textarea></label><?php endforeach; ?></div></section>
  <div class="admin-form-actions"><button type="submit" class="admin-button admin-button--primary">Save product</button></div>
</form>
<?php if ($productId): ?>
<section class="admin-form-card admin-media-section"><div class="admin-form-card__head"><p class="admin-kicker">Media</p><h3>Product gallery</h3></div><div class="admin-media-grid"><?php foreach ($images as $image): ?><figure><img src="../<?php echo $adminEscape($image['image_path']); ?>" alt="<?php echo $adminEscape($image['alt_text']); ?>"><figcaption><?php echo (int) $image['is_primary'] === 1 ? 'Primary image' : 'Gallery image'; ?></figcaption></figure><?php endforeach; ?></div><form method="post" enctype="multipart/form-data" class="admin-upload-form"><input type="hidden" name="csrf_token" value="<?php echo $adminEscape(csrfToken()); ?>"><input type="hidden" name="id" value="<?php echo (int) $productId; ?>"><input type="hidden" name="action" value="upload_image"><label><span>Image</span><input type="file" name="image" accept="image/jpeg,image/png,image/webp" required></label><label><span>Alt text</span><input type="text" name="alt_text" maxlength="255" required></label><button class="admin-button admin-button--secondary" type="submit">Upload image</button></form></section>
<form method="post" class="admin-status-action"><input type="hidden" name="csrf_token" value="<?php echo $adminEscape(csrfToken()); ?>"><input type="hidden" name="id" value="<?php echo (int) $productId; ?>"><input type="hidden" name="action" value="set_status"><input type="hidden" name="status" value="<?php echo $values['status'] === 'active' ? 'inactive' : 'active'; ?>"><div><strong><?php echo $values['status'] === 'active' ? 'Deactivate product' : 'Activate product'; ?></strong><p><?php echo $values['status'] === 'active' ? 'The product will disappear from User pages without deleting historical data.' : 'Activation requires a valid primary image.'; ?></p></div><button class="admin-button admin-button--secondary" type="submit"><?php echo $values['status'] === 'active' ? 'Deactivate' : 'Activate'; ?></button></form>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>
