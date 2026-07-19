<?php
declare(strict_types=1);

$servicePath = __DIR__ . '/../lib/admin_status.php';
if (!is_file($servicePath)) {
    fwrite(STDERR, "FAIL: lib/admin_status.php must exist.\n");
    exit(1);
}
require_once $servicePath;

function adminStatusFail(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function adminStatusAssert(bool $condition, string $message): void {
    if (!$condition) adminStatusFail($message);
}

$allowed = adminAllowedOrderTransitions();
adminStatusAssert(adminCanTransitionOrder('pending', 'processing'), 'Pending orders must move to processing.');
adminStatusAssert(adminCanTransitionOrder('pending', 'cancelled'), 'Pending orders must be cancellable.');
adminStatusAssert(adminCanTransitionOrder('processing', 'shipped'), 'Processing orders must move to shipped.');
adminStatusAssert(adminCanTransitionOrder('shipped', 'delivered'), 'Shipped orders must move to delivered.');
adminStatusAssert(!adminCanTransitionOrder('delivered', 'processing'), 'Delivered orders must be terminal.');
adminStatusAssert(!adminCanTransitionOrder('cancelled', 'pending'), 'Cancelled orders must be terminal.');
adminStatusAssert(isset($allowed['processing']) && in_array('shipped', $allowed['processing'], true), 'Transition map must be inspectable.');

echo "PASS Admin order status transition contract\n";
