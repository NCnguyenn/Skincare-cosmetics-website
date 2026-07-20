<?php
declare(strict_types=1);

function adminLayoutFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function adminLayoutContains(string $path, string $needle): void {
    if (!is_file($path)) adminLayoutFail("Missing file {$path}.");
    $source = (string) file_get_contents($path);
    if (!str_contains($source, $needle)) adminLayoutFail("{$path} must contain {$needle}.");
}

$root = dirname(__DIR__);
$layout = $root . '/admin/_layout.php';
$sidebar = $root . '/admin/partials/sidebar.php';
$topbar = $root . '/admin/partials/topbar.php';
$css = $root . '/css/admin.css';
$dashboard = $root . '/admin/index.php';
$footer = $root . '/admin/_footer.php';

adminLayoutContains($layout, 'requireAdminUser');
adminLayoutContains($layout, 'admin-shell');
adminLayoutContains($layout, 'adminPageTitle');
adminLayoutContains($sidebar, "'href' => 'index.php'");
adminLayoutContains($sidebar, "'href' => 'products.php'");
adminLayoutContains($sidebar, "'href' => 'orders.php'");
adminLayoutContains($sidebar, "'href' => 'customers.php'");
adminLayoutContains($sidebar, "'href' => 'content.php'");
adminLayoutContains($sidebar, "'href' => 'settings.php'");
adminLayoutContains($topbar, 'csrfToken');
adminLayoutContains($topbar, 'adminBreadcrumbs');
adminLayoutContains($sidebar, 'id="admin-sidebar"');
adminLayoutContains($footer, 'querySelectorAll');
adminLayoutContains($dashboard, "__DIR__ . '/_layout.php'");
adminLayoutContains($css, '--lumenora-paper');
adminLayoutContains($css, '--lumenora-ink');
adminLayoutContains($css, '--lumenora-oxblood');
adminLayoutContains($css, 'Cormorant Garamond');
adminLayoutContains($css, '@media (max-width: 991.98px)');

foreach ([$layout, $sidebar, $topbar, $dashboard] as $path) {
    $source = (string) file_get_contents($path);
    if (preg_match('/href\s*=\s*["\']#["\']/', $source)) {
        adminLayoutFail("{$path} contains a placeholder link.");
    }
}

echo "PASS Admin layout and Lumenora design contract\n";
