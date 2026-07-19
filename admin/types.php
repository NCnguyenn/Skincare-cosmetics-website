<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php'; require_once __DIR__ . '/../lib/auth.php'; require_once __DIR__ . '/../lib/admin_auth.php'; require_once __DIR__ . '/../lib/admin_catalog_service.php';
$db = getDB(); $adminUser = requireAdminUser($db); $taxonomyEntity = 'type'; $taxonomyLabel = 'Product Type'; require __DIR__ . '/partials/taxonomy-page.php';
