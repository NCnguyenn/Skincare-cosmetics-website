<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
function adminReleaseFail(string $message): never { fwrite(STDERR, "FAIL: {$message}\n"); exit(1); }
function adminReleaseAssert(bool $condition, string $message): void { if (!$condition) adminReleaseFail($message); }
$root = dirname(__DIR__);
adminReleaseAssert(is_file($root . '/scripts/check_admin_ui.js'), 'Admin browser release harness must exist.');
$requiredRoutes = ['index.php','products.php','product-edit.php','brands.php','categories.php','types.php','orders.php','order-detail.php','customers.php','customer-detail.php','content.php','blog-edit.php','settings.php'];
foreach ($requiredRoutes as $route) { $path = $root . '/admin/' . $route; adminReleaseAssert(is_file($path), "Missing Admin route {$route}."); $source = (string) file_get_contents($path); adminReleaseAssert(str_contains($source, 'requireAdmin') || in_array($route, ['index.php'], true), "{$route} must enforce Admin access."); }
$sidebar = (string) file_get_contents($root . '/admin/partials/sidebar.php'); foreach (['index.php','products.php','orders.php','customers.php','content.php','settings.php'] as $href) adminReleaseAssert(str_contains($sidebar, "'href' => '{$href}'"), "Sidebar must link {$href}.");
$db = getDB();
adminReleaseAssert((int) $db->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'admin_audit_logs'")->fetchColumn() === 1, 'Admin audit table must exist.');
adminReleaseAssert((int) $db->query("SELECT COUNT(*) FROM products p WHERE p.status = 'active' AND NOT EXISTS (SELECT 1 FROM product_images pi WHERE pi.product_id = p.id AND pi.is_primary = 1)")->fetchColumn() === 0, 'No active product may lack a primary image row.');
adminReleaseAssert((int) $db->query("SELECT COUNT(*) FROM shipping_methods WHERE code IN ('standard','express') AND is_active = 1")->fetchColumn() === 2, 'Canonical User shipping methods must remain active.');
adminReleaseAssert((int) $db->query("SELECT COUNT(*) FROM users WHERE role NOT IN ('admin','customer')")->fetchColumn() === 0, 'Only the approved admin/customer roles may exist.');
foreach (['admin_auth_test.php','admin_catalog_test.php','admin_order_test.php','admin_customer_test.php','admin_content_test.php','admin_settings_test.php'] as $test) adminReleaseAssert(is_file($root . '/tests/' . $test), "Missing Admin release contract {$test}.");
echo "PASS Admin integrated release-gate contract\n";
