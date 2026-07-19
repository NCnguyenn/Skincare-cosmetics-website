<?php
declare(strict_types=1);

require_once __DIR__ . '/admin_audit_service.php';

function adminCatalogImagePath(string $rawPath): ?string {
    $path = rawurldecode((string) (parse_url($rawPath, PHP_URL_PATH) ?? ''));
    if ($path === '') return null;
    $relative = ltrim(str_replace('\\', '/', $path), '/');
    $file = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    return is_file($file) ? $file : null;
}

function adminProductHasValidPrimaryImage(PDO $db, int $productId): bool {
    $statement = $db->prepare(
        'SELECT image_path FROM product_images
         WHERE product_id = ? AND is_primary = 1
         ORDER BY sort_order, id LIMIT 1'
    );
    $statement->execute([$productId]);
    $path = $statement->fetchColumn();
    return is_string($path) && adminCatalogImagePath($path) !== null;
}

function adminCatalogProductRow(PDO $db, int $productId): ?array {
    $statement = $db->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
    $statement->execute([$productId]);
    $row = $statement->fetch();
    return $row ?: null;
}

function adminListProductTags(PDO $db, ?string $currentCode = null): array {
    $statement = $db->prepare(
        'SELECT code, label, is_active, sort_order
         FROM product_tags
         WHERE is_active = 1 OR code = ?
         ORDER BY sort_order ASC, label ASC'
    );
    $statement->execute([$currentCode]);
    return $statement->fetchAll();
}

function adminListProducts(PDO $db, array $filters, int $page = 1, int $perPage = 20): array {
    $page = max(1, $page);
    $perPage = max(1, min(100, $perPage));
    $where = [];
    $parameters = [];
    $search = trim((string) ($filters['search'] ?? ''));
    if ($search !== '') {
        $where[] = '(p.name LIKE ? OR p.sku LIKE ? OR p.legacy_id LIKE ?)';
        $term = '%' . $search . '%';
        array_push($parameters, $term, $term, $term);
    }
    $status = trim((string) ($filters['status'] ?? ''));
    if (in_array($status, ['active', 'inactive'], true)) {
        $where[] = 'p.status = ?';
        $parameters[] = $status;
    }
    $brandId = filter_var($filters['brand_id'] ?? null, FILTER_VALIDATE_INT);
    if ($brandId !== false && $brandId > 0) {
        $where[] = 'p.brand_id = ?';
        $parameters[] = $brandId;
    }
    $whereSql = $where === [] ? '' : ' WHERE ' . implode(' AND ', $where);

    $count = $db->prepare('SELECT COUNT(*) FROM products p' . $whereSql);
    $count->execute($parameters);
    $total = (int) $count->fetchColumn();
    $offset = ($page - 1) * $perPage;

    $statement = $db->prepare(
        'SELECT p.id, p.sku, p.legacy_id, p.slug, p.name, p.price, p.stock_quantity,
                p.status, p.display_tag_code, ptag.label AS display_tag_label, p.updated_at,
                b.name AS brand_name, pc.name AS category_name, pt.name AS type_name,
                (SELECT pi.image_path FROM product_images pi WHERE pi.product_id = p.id
                 ORDER BY pi.is_primary DESC, pi.sort_order ASC, pi.id ASC LIMIT 1) AS image_path,
                (SELECT pi2.image_path FROM product_images pi2 WHERE pi2.product_id = p.id AND pi2.is_primary = 1
                 ORDER BY pi2.sort_order ASC, pi2.id ASC LIMIT 1) AS primary_image_path
         FROM products p
         JOIN brands b ON b.id = p.brand_id
         JOIN product_categories pc ON pc.id = p.category_id
         JOIN product_types pt ON pt.id = p.product_type_id
         LEFT JOIN product_tags ptag ON ptag.code = p.display_tag_code' . $whereSql . '
         ORDER BY p.updated_at DESC, p.id DESC
         LIMIT ? OFFSET ?'
    );
    $position = 1;
    foreach ($parameters as $value) {
        $statement->bindValue($position++, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $statement->bindValue($position++, $perPage, PDO::PARAM_INT);
    $statement->bindValue($position, $offset, PDO::PARAM_INT);
    $statement->execute();

    $items = array_map(static function (array $row): array {
        $imagePath = $row['image_path'] === null ? null : (string) $row['image_path'];
        $primaryPath = $row['primary_image_path'] === null ? null : (string) $row['primary_image_path'];
        return [
            'id' => (int) $row['id'],
            'sku' => (string) $row['sku'],
            'legacy_id' => (string) $row['legacy_id'],
            'slug' => (string) $row['slug'],
            'name' => (string) $row['name'],
            'price' => (string) $row['price'],
            'stock_quantity' => (int) $row['stock_quantity'],
            'status' => (string) $row['status'],
            'display_tag_code' => $row['display_tag_code'] === null ? null : (string) $row['display_tag_code'],
            'display_tag_label' => $row['display_tag_label'] === null ? null : (string) $row['display_tag_label'],
            'brand_name' => (string) $row['brand_name'],
            'category_name' => (string) $row['category_name'],
            'type_name' => (string) $row['type_name'],
            'image_path' => $imagePath !== null && adminCatalogImagePath($imagePath) !== null ? $imagePath : null,
            'has_primary_image' => $primaryPath !== null && adminCatalogImagePath($primaryPath) !== null,
            'updated_at' => (string) $row['updated_at'],
        ];
    }, $statement->fetchAll());

    return ['ok' => true, 'items' => $items, 'pagination' => [
        'page' => $page,
        'per_page' => $perPage,
        'total_items' => $total,
        'total_pages' => max(1, (int) ceil($total / $perPage)),
    ]];
}

function adminCatalogReferenceExists(PDO $db, string $table, int $id): bool {
    if (!in_array($table, ['brands', 'product_categories', 'product_types'], true)) return false;
    $statement = $db->prepare("SELECT id FROM {$table} WHERE id = ? LIMIT 1");
    $statement->execute([$id]);
    return $statement->fetchColumn() !== false;
}

function adminCatalogNormalizeProductInput(PDO $db, array $input, ?array $existing): array {
    $data = [
        'sku' => strtoupper(trim((string) ($input['sku'] ?? ''))),
        'legacy_id' => trim((string) ($input['legacy_id'] ?? '')),
        'slug' => strtolower(trim((string) ($input['slug'] ?? ''))),
        'name' => trim((string) ($input['name'] ?? '')),
        'brand_id' => filter_var($input['brand_id'] ?? null, FILTER_VALIDATE_INT),
        'category_id' => filter_var($input['category_id'] ?? null, FILTER_VALIDATE_INT),
        'product_type_id' => filter_var($input['product_type_id'] ?? null, FILTER_VALIDATE_INT),
        'skin_type' => trim((string) ($input['skin_type'] ?? 'All Skin Types')),
        'price' => trim((string) ($input['price'] ?? '')),
        'stock_quantity' => filter_var($input['stock_quantity'] ?? null, FILTER_VALIDATE_INT),
        'short_description' => trim((string) ($input['short_description'] ?? '')),
        'product_detail' => trim((string) ($input['product_detail'] ?? '')),
        'benefits' => trim((string) ($input['benefits'] ?? '')),
        'how_to_use' => trim((string) ($input['how_to_use'] ?? '')),
        'display_tag_code' => strtoupper(trim((string) ($input['display_tag_code'] ?? ''))) ?: null,
        'published_at' => trim((string) ($input['published_at'] ?? '')) ?: null,
        'status' => trim((string) ($input['status'] ?? 'inactive')),
    ];
    $errors = [];
    if (!preg_match('/^[A-Z0-9][A-Z0-9._-]{1,49}$/', $data['sku'])) $errors['sku'] = 'SKU must use 2 to 50 letters, numbers, dots, dashes or underscores.';
    if ($data['legacy_id'] === '' || strlen($data['legacy_id']) > 191) $errors['legacy_id'] = 'Legacy ID is required and must not exceed 191 characters.';
    if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $data['slug'])) $errors['slug'] = 'Slug must contain lowercase words separated by dashes.';
    if ($data['name'] === '' || mb_strlen($data['name'], 'UTF-8') > 255) $errors['name'] = 'Name is required and must not exceed 255 characters.';
    if (!is_int($data['brand_id']) || !adminCatalogReferenceExists($db, 'brands', $data['brand_id'])) $errors['brand_id'] = 'Select an existing brand.';
    if (!is_int($data['category_id']) || !adminCatalogReferenceExists($db, 'product_categories', $data['category_id'])) $errors['category_id'] = 'Select an existing category.';
    if (!is_int($data['product_type_id']) || !adminCatalogReferenceExists($db, 'product_types', $data['product_type_id'])) $errors['product_type_id'] = 'Select an existing product type.';
    if (!preg_match('/^\d{1,10}(?:\.\d{1,2})?$/', $data['price']) || (float) $data['price'] < 0) $errors['price'] = 'Price must be a non-negative amount with up to two decimals.';
    if (!is_int($data['stock_quantity']) || $data['stock_quantity'] < 0) $errors['stock_quantity'] = 'Stock must be a non-negative whole number.';
    if (!in_array($data['status'], ['active', 'inactive'], true)) $errors['status'] = 'Status must be active or inactive.';
    if ($data['published_at'] !== null && DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $data['published_at']) === false) $errors['published_at'] = 'Publication time must use YYYY-MM-DD HH:MM:SS.';
    if ($existing !== null && $data['legacy_id'] !== (string) $existing['legacy_id']) $errors['legacy_id'] = 'Legacy ID cannot be changed after product creation.';
    if ($data['display_tag_code'] !== null) {
        $tagStatement = $db->prepare('SELECT is_active FROM product_tags WHERE code = ? LIMIT 1');
        $tagStatement->execute([$data['display_tag_code']]);
        $tagActive = $tagStatement->fetchColumn();
        $unchangedInactive = $existing !== null
            && (string) ($existing['display_tag_code'] ?? '') === $data['display_tag_code'];
        if ($tagActive === false || ((int) $tagActive !== 1 && !$unchangedInactive)) {
            $errors['display_tag_code'] = 'Select an active product tag or no tag.';
        }
    }

    foreach (['sku', 'legacy_id', 'slug'] as $field) {
        if (isset($errors[$field])) continue;
        $sql = "SELECT id FROM products WHERE {$field} = ?" . ($existing === null ? '' : ' AND id <> ?') . ' LIMIT 1';
        $statement = $db->prepare($sql);
        $parameters = [$data[$field]];
        if ($existing !== null) $parameters[] = (int) $existing['id'];
        $statement->execute($parameters);
        if ($statement->fetchColumn() !== false) $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' is already in use.';
    }

    return ['data' => $data, 'errors' => $errors];
}

function adminSaveProduct(PDO $db, ?int $productId, array $input, int $actorUserId): array {
    $existing = $productId === null ? null : adminCatalogProductRow($db, $productId);
    if ($productId !== null && $existing === null) return ['ok' => false, 'code' => 'not_found', 'error' => 'Product not found.'];
    $normalized = adminCatalogNormalizeProductInput($db, $input, $existing);
    if ($normalized['errors'] !== []) return ['ok' => false, 'code' => 'validation_error', 'errors' => $normalized['errors']];
    $data = $normalized['data'];
    if ($data['status'] === 'active' && $existing === null) {
        return ['ok' => false, 'code' => 'media_required', 'errors' => ['status' => 'Create the product as inactive, then add a primary image before activation.']];
    }
    if ($data['status'] === 'active' && $existing !== null && !adminProductHasValidPrimaryImage($db, (int) $existing['id'])) {
        return ['ok' => false, 'code' => 'media_required', 'errors' => ['status' => 'A valid primary image is required before activation.']];
    }

    $ownsTransaction = !$db->inTransaction();
    if ($ownsTransaction) $db->beginTransaction();
    try {
        if ($existing === null) {
            $statement = $db->prepare(
                'INSERT INTO products
                    (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type,
                     price, stock_quantity, short_description, product_detail, benefits, how_to_use,
                     display_tag_code, published_at, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $statement->execute([
                $data['sku'], $data['legacy_id'], $data['slug'], $data['name'], $data['brand_id'],
                $data['category_id'], $data['product_type_id'], $data['skin_type'], $data['price'],
                $data['stock_quantity'], $data['short_description'], $data['product_detail'],
                $data['benefits'], $data['how_to_use'], $data['display_tag_code'], $data['published_at'],
                $data['status'],
            ]);
            $productId = (int) $db->lastInsertId();
            if ($data['stock_quantity'] > 0) {
                $db->prepare(
                    "INSERT INTO inventory_movements (product_id, movement_type, quantity_delta, note)
                     VALUES (?, 'admin_initial', ?, 'Initial Admin stock')"
                )->execute([$productId, $data['stock_quantity']]);
            }
            $after = adminCatalogProductRow($db, $productId);
            recordAdminAudit($db, $actorUserId, 'product.created', 'product', $data['legacy_id'], null, $after);
        } else {
            $statement = $db->prepare(
                'UPDATE products SET sku = ?, slug = ?, name = ?, brand_id = ?, category_id = ?,
                    product_type_id = ?, skin_type = ?, price = ?, stock_quantity = ?, short_description = ?,
                    product_detail = ?, benefits = ?, how_to_use = ?, display_tag_code = ?,
                    published_at = ?, status = ? WHERE id = ?'
            );
            $statement->execute([
                $data['sku'], $data['slug'], $data['name'], $data['brand_id'], $data['category_id'],
                $data['product_type_id'], $data['skin_type'], $data['price'], $data['stock_quantity'],
                $data['short_description'], $data['product_detail'], $data['benefits'], $data['how_to_use'],
                $data['display_tag_code'], $data['published_at'], $data['status'], $productId,
            ]);
            $delta = $data['stock_quantity'] - (int) $existing['stock_quantity'];
            if ($delta !== 0) {
                $db->prepare(
                    "INSERT INTO inventory_movements (product_id, movement_type, quantity_delta, note)
                     VALUES (?, 'admin_adjustment', ?, 'Adjusted from Admin product editor')"
                )->execute([$productId, $delta]);
            }
            $after = adminCatalogProductRow($db, $productId);
            recordAdminAudit($db, $actorUserId, 'product.updated', 'product', $data['legacy_id'], $existing, $after);
        }
        if ($ownsTransaction) $db->commit();
        return ['ok' => true, 'data' => adminCatalogProductRow($db, (int) $productId)];
    } catch (Throwable $exception) {
        if ($ownsTransaction && $db->inTransaction()) $db->rollBack();
        throw $exception;
    }
}

function adminSetProductStatus(PDO $db, string $legacyId, string $status, int $actorUserId): array {
    if (!in_array($status, ['active', 'inactive'], true)) return ['ok' => false, 'code' => 'validation_error', 'errors' => ['status' => 'Status must be active or inactive.']];
    $statement = $db->prepare('SELECT * FROM products WHERE legacy_id = ? LIMIT 1');
    $statement->execute([trim($legacyId)]);
    $before = $statement->fetch();
    if (!$before) return ['ok' => false, 'code' => 'not_found', 'error' => 'Product not found.'];
    if ($status === 'active' && !adminProductHasValidPrimaryImage($db, (int) $before['id'])) {
        return ['ok' => false, 'code' => 'media_required', 'error' => 'A valid primary image is required before activation.'];
    }
    if ((string) $before['status'] === $status) return ['ok' => true, 'data' => $before];

    $ownsTransaction = !$db->inTransaction();
    if ($ownsTransaction) $db->beginTransaction();
    try {
        $db->prepare('UPDATE products SET status = ? WHERE id = ?')->execute([$status, (int) $before['id']]);
        $after = adminCatalogProductRow($db, (int) $before['id']);
        recordAdminAudit($db, $actorUserId, 'product.status_changed', 'product', $legacyId, $before, $after);
        if ($ownsTransaction) $db->commit();
        return ['ok' => true, 'data' => $after];
    } catch (Throwable $exception) {
        if ($ownsTransaction && $db->inTransaction()) $db->rollBack();
        throw $exception;
    }
}

function adminCatalogTaxonomyConfig(string $entity): ?array {
    return [
        'brand' => ['table' => 'brands', 'sort' => false],
        'category' => ['table' => 'product_categories', 'sort' => true],
        'type' => ['table' => 'product_types', 'sort' => true],
    ][$entity] ?? null;
}

function adminListTaxonomy(PDO $db, string $entity): array {
    $config = adminCatalogTaxonomyConfig($entity);
    if ($config === null) return ['ok' => false, 'code' => 'invalid_entity'];
    $order = $config['sort'] ? 'sort_order ASC, name ASC' : 'name ASC';
    return ['ok' => true, 'items' => $db->query("SELECT * FROM {$config['table']} ORDER BY {$order}")->fetchAll()];
}

function adminSaveTaxonomy(PDO $db, string $entity, ?int $id, array $input, int $actorUserId): array {
    $config = adminCatalogTaxonomyConfig($entity);
    if ($config === null) return ['ok' => false, 'code' => 'invalid_entity'];
    $name = trim((string) ($input['name'] ?? ''));
    $slug = strtolower(trim((string) ($input['slug'] ?? '')));
    $active = !empty($input['is_active']) ? 1 : 0;
    $errors = [];
    if ($name === '' || mb_strlen($name, 'UTF-8') > 100) $errors['name'] = 'Name is required and must not exceed 100 characters.';
    if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) $errors['slug'] = 'Slug must contain lowercase words separated by dashes.';
    if ($errors !== []) return ['ok' => false, 'code' => 'validation_error', 'errors' => $errors];
    $table = $config['table'];
    $existing = null;
    if ($id !== null) {
        $find = $db->prepare("SELECT * FROM {$table} WHERE id = ? LIMIT 1");
        $find->execute([$id]);
        $existing = $find->fetch();
        if (!$existing) return ['ok' => false, 'code' => 'not_found'];
    }
    $unique = $db->prepare("SELECT id FROM {$table} WHERE (name = ? OR slug = ?)" . ($id === null ? '' : ' AND id <> ?') . ' LIMIT 1');
    $params = [$name, $slug];
    if ($id !== null) $params[] = $id;
    $unique->execute($params);
    if ($unique->fetchColumn() !== false) return ['ok' => false, 'code' => 'validation_error', 'errors' => ['name' => 'Name or slug is already in use.']];

    $ownsTransaction = !$db->inTransaction();
    if ($ownsTransaction) $db->beginTransaction();
    try {
        if ($id === null) {
            if ($entity === 'category') {
                $db->prepare("INSERT INTO {$table} (name, slug, description, sort_order, is_active) VALUES (?, ?, ?, ?, ?)")
                    ->execute([$name, $slug, trim((string) ($input['description'] ?? '')), (int) ($input['sort_order'] ?? 0), $active]);
            } elseif ($config['sort']) {
                $db->prepare("INSERT INTO {$table} (name, slug, sort_order, is_active) VALUES (?, ?, ?, ?)")
                    ->execute([$name, $slug, (int) ($input['sort_order'] ?? 0), $active]);
            } else {
                $db->prepare("INSERT INTO {$table} (name, slug, is_active) VALUES (?, ?, ?)")->execute([$name, $slug, $active]);
            }
            $id = (int) $db->lastInsertId();
        } else {
            $sets = 'name = ?, slug = ?, is_active = ?';
            $values = [$name, $slug, $active];
            if ($entity === 'category') { $sets .= ', description = ?, sort_order = ?'; $values[] = trim((string) ($input['description'] ?? '')); $values[] = (int) ($input['sort_order'] ?? 0); }
            elseif ($config['sort']) { $sets .= ', sort_order = ?'; $values[] = (int) ($input['sort_order'] ?? 0); }
            $values[] = $id;
            $db->prepare("UPDATE {$table} SET {$sets} WHERE id = ?")->execute($values);
        }
        $find = $db->prepare("SELECT * FROM {$table} WHERE id = ?");
        $find->execute([$id]);
        $after = $find->fetch();
        recordAdminAudit($db, $actorUserId, "{$entity}.saved", $entity, $id, $existing ?: null, $after ?: null);
        if ($ownsTransaction) $db->commit();
        return ['ok' => true, 'data' => $after];
    } catch (Throwable $exception) {
        if ($ownsTransaction && $db->inTransaction()) $db->rollBack();
        throw $exception;
    }
}

function adminUploadProductImage(PDO $db, int $productId, array $file, string $altText, int $actorUserId): array {
    $product = adminCatalogProductRow($db, $productId);
    if ($product === null) return ['ok' => false, 'code' => 'not_found', 'error' => 'Product not found.'];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return ['ok' => false, 'code' => 'invalid_upload', 'error' => 'Select a valid image file.'];
    $size = (int) ($file['size'] ?? 0);
    if ($size < 1 || $size > 5 * 1024 * 1024) return ['ok' => false, 'code' => 'invalid_upload', 'error' => 'Image must be smaller than 5 MB.'];
    $tmp = (string) ($file['tmp_name'] ?? '');
    if (!is_file($tmp)) return ['ok' => false, 'code' => 'invalid_upload', 'error' => 'Uploaded image is unavailable.'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime])) return ['ok' => false, 'code' => 'invalid_upload', 'error' => 'Only JPEG, PNG and WebP images are allowed.'];

    $relativeDir = 'images/products/admin/' . preg_replace('/[^A-Za-z0-9_-]/', '-', (string) $product['legacy_id']);
    $absoluteDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativeDir);
    if (!is_dir($absoluteDir) && !mkdir($absoluteDir, 0775, true) && !is_dir($absoluteDir)) throw new RuntimeException('Unable to create the product image directory.');
    $filename = bin2hex(random_bytes(12)) . '.' . $extensions[$mime];
    $destination = $absoluteDir . DIRECTORY_SEPARATOR . $filename;
    $moved = is_uploaded_file($tmp) ? move_uploaded_file($tmp, $destination) : (PHP_SAPI === 'cli' && copy($tmp, $destination));
    if (!$moved) return ['ok' => false, 'code' => 'upload_failed', 'error' => 'Image could not be stored.'];
    $relativePath = $relativeDir . '/' . $filename;

    $ownsTransaction = !$db->inTransaction();
    if ($ownsTransaction) $db->beginTransaction();
    try {
        $hasPrimary = adminProductHasValidPrimaryImage($db, $productId);
        $sort = $db->prepare('SELECT COALESCE(MAX(sort_order), -1) + 1 FROM product_images WHERE product_id = ?');
        $sort->execute([$productId]);
        $sortOrder = (int) $sort->fetchColumn();
        $db->prepare(
            'INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary)
             VALUES (?, ?, ?, ?, ?)'
        )->execute([$productId, $relativePath, trim($altText), $sortOrder, $hasPrimary ? 0 : 1]);
        $imageId = (int) $db->lastInsertId();
        $after = ['id' => $imageId, 'product_id' => $productId, 'image_path' => $relativePath, 'alt_text' => trim($altText), 'sort_order' => $sortOrder, 'is_primary' => $hasPrimary ? 0 : 1];
        recordAdminAudit($db, $actorUserId, 'product.image_uploaded', 'product', (string) $product['legacy_id'], null, $after);
        if ($ownsTransaction) $db->commit();
        return ['ok' => true, 'data' => $after];
    } catch (Throwable $exception) {
        if ($ownsTransaction && $db->inTransaction()) $db->rollBack();
        if (is_file($destination)) unlink($destination);
        throw $exception;
    }
}
