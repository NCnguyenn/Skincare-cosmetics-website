<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function adminCustomerFail(string $message): never { fwrite(STDERR, "FAIL: {$message}\n"); exit(1); }
function adminCustomerAssert(bool $condition, string $message): void { if (!$condition) adminCustomerFail($message); }

$servicePath = __DIR__ . '/../lib/admin_customer_service.php';
if (!is_file($servicePath)) adminCustomerFail('lib/admin_customer_service.php must exist.');
require_once $servicePath;

$db = getDB();
$token = strtoupper(bin2hex(random_bytes(4)));
$db->beginTransaction();
try {
    $hash = password_hash('AdminPassword123!', PASSWORD_DEFAULT);
    $db->prepare("INSERT INTO users (email, password_hash, full_name, phone, role, profile_completed, status) VALUES (?, ?, ?, ?, 'admin', 1, 'active')")
        ->execute(["customer-admin-{$token}@example.test", $hash, 'Customer Admin', '0900000001']);
    $adminId = (int) $db->lastInsertId();
    $db->prepare("INSERT INTO users (email, password_hash, full_name, phone, role, profile_completed, status) VALUES (?, ?, ?, ?, 'customer', 1, 'active')")
        ->execute(["customer-user-{$token}@example.test", $hash, 'Test Customer', '0900000002']);
    $customerId = (int) $db->lastInsertId();
    $db->prepare("INSERT INTO addresses (user_id, recipient_name, phone, country_code, province_name, district_name, ward_name, address_line) VALUES (?, 'Test Customer', '0900000002', 'VN', 'HCM', 'District 1', 'Ben Nghe', '2 Customer Street')")
        ->execute([$customerId]);
    $addressId = (int) $db->lastInsertId();
    $db->prepare('UPDATE users SET default_address_id = ? WHERE id = ?')->execute([$addressId, $customerId]);
    $db->prepare("INSERT INTO orders (order_number, user_id, status, currency, total_amount, placed_at) VALUES (?, ?, 'delivered', 'USD', 35.00, NOW())")
        ->execute(["LUM-CUSTOMER-{$token}", $customerId]);

    $list = adminListCustomers($db, ['search' => $token, 'status' => 'active'], 1, 20);
    adminCustomerAssert(($list['ok'] ?? false) === true, 'Customer list must succeed.');
    adminCustomerAssert(count($list['items']) === 1 && $list['items'][0]['id'] === $customerId, 'Customer list must filter customer identity.');
    adminCustomerAssert($list['items'][0]['order_count'] === 1, 'Customer list must include order count.');

    $detail = adminFindCustomer($db, $customerId);
    adminCustomerAssert(($detail['ok'] ?? false) === true, 'Customer detail must succeed.');
    adminCustomerAssert($detail['customer']['email'] === "customer-user-{$token}@example.test", 'Customer detail must expose email.');
    adminCustomerAssert($detail['customer']['addresses'][0]['address_line'] === '2 Customer Street', 'Customer detail must expose addresses.');
    adminCustomerAssert($detail['customer']['orders'][0]['total'] === '35.00', 'Customer detail must include order summary.');
    adminCustomerAssert(!array_key_exists('password_hash', $detail['customer']), 'Customer detail must never expose password hash.');

    $inactive = adminSetCustomerStatus($db, $adminId, $customerId, 'inactive');
    adminCustomerAssert(($inactive['ok'] ?? false) === true, 'Admin must be able to deactivate a customer.');
    $activeOnly = adminListCustomers($db, ['search' => $token, 'status' => 'active'], 1, 20);
    adminCustomerAssert(count($activeOnly['items']) === 0, 'Inactive customer must leave active list.');
    $reactivated = adminSetCustomerStatus($db, $adminId, $customerId, 'active');
    adminCustomerAssert(($reactivated['ok'] ?? false) === true, 'Admin must be able to reactivate a customer.');

    $adminGuard = adminSetCustomerStatus($db, $adminId, $adminId, 'inactive');
    adminCustomerAssert(($adminGuard['ok'] ?? true) === false && ($adminGuard['code'] ?? '') === 'cannot_deactivate_admin', 'Admin accounts must never be deactivated through customer actions.');
    $audit = $db->prepare("SELECT COUNT(*) FROM admin_audit_logs WHERE actor_user_id = ? AND entity_type = 'customer'");
    $audit->execute([$adminId]);
    adminCustomerAssert((int) $audit->fetchColumn() >= 2, 'Customer status changes must be audited.');
    echo "PASS Admin customer list, detail and status contract\n";
} finally { $db->rollBack(); }
