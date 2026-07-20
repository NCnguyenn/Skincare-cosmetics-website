<?php
declare(strict_types=1);
function adminCustomerHttpFail(string $message): never { fwrite(STDERR, "FAIL: {$message}\n"); exit(1); }
$root = dirname(__DIR__);
foreach ([$root . '/admin/customers.php', $root . '/admin/customer-detail.php'] as $path) {
    if (!is_file($path)) adminCustomerHttpFail('Missing Admin customer route: ' . basename($path));
    $source = (string) file_get_contents($path);
    if (!str_contains($source, 'admin_customer_service.php')) adminCustomerHttpFail('Customer route must use Admin customer service.');
    if (!str_contains($source, 'requireAdmin')) adminCustomerHttpFail('Customer route must require Admin access.');
}
$source = (string) file_get_contents($root . '/admin/customer-detail.php');
if (!str_contains($source, 'verifyCsrfToken')) adminCustomerHttpFail('Customer write route must verify CSRF.');
if (preg_match('/DELETE\s+FROM\s+users/i', $source)) adminCustomerHttpFail('Customer route must never hard-delete users.');
echo "PASS Admin customer route and security contract\n";
