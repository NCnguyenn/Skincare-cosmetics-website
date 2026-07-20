<?php
declare(strict_types=1);

function adminOrderHttpFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

$root = dirname(__DIR__);
$files = [
    $root . '/admin/orders.php',
    $root . '/admin/order-detail.php',
    $root . '/admin-api/order-status.php',
];
foreach ($files as $path) {
    if (!is_file($path)) adminOrderHttpFail('Missing Admin order route: ' . basename($path));
    $source = (string) file_get_contents($path);
    if (!str_contains($source, 'admin_order_service.php')) adminOrderHttpFail('Order route must use Admin order service.');
    if (!str_contains($source, 'requireAdmin')) adminOrderHttpFail('Order route must require Admin access.');
}
$writeSource = (string) file_get_contents($root . '/admin-api/order-status.php') . (string) file_get_contents($root . '/admin/order-detail.php');
if (!str_contains($writeSource, 'verifyCsrfToken')) adminOrderHttpFail('Order write routes must verify CSRF.');
if (preg_match('/DELETE\s+FROM\s+orders/i', $writeSource)) adminOrderHttpFail('Order routes must never hard-delete orders.');
echo "PASS Admin order route and security contract\n";
