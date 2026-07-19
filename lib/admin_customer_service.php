<?php
declare(strict_types=1);

require_once __DIR__ . '/admin_audit_service.php';

function adminListCustomers(PDO $db, array $filters, int $page = 1, int $perPage = 20): array {
    $page = max(1, $page);
    $perPage = max(1, min(100, $perPage));
    $where = ["u.role = 'customer'"];
    $parameters = [];
    $search = trim((string) ($filters['search'] ?? ''));
    if ($search !== '') {
        $where[] = '(u.email LIKE ? OR u.full_name LIKE ? OR u.phone LIKE ?)';
        $term = '%' . $search . '%';
        array_push($parameters, $term, $term, $term);
    }
    $status = trim((string) ($filters['status'] ?? ''));
    if (in_array($status, ['active', 'inactive'], true)) { $where[] = 'u.status = ?'; $parameters[] = $status; }
    $whereSql = ' WHERE ' . implode(' AND ', $where);
    $count = $db->prepare('SELECT COUNT(*) FROM users u' . $whereSql);
    $count->execute($parameters);
    $total = (int) $count->fetchColumn();
    $offset = ($page - 1) * $perPage;
    $statement = $db->prepare(
        'SELECT u.id, u.email, u.full_name, u.phone, u.status, u.created_at, u.updated_at,
                (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS order_count,
                (SELECT COALESCE(SUM(o.total_amount), 0) FROM orders o WHERE o.user_id = u.id AND o.status <> \'cancelled\') AS lifetime_value
         FROM users u' . $whereSql . ' ORDER BY u.created_at DESC, u.id DESC LIMIT ? OFFSET ?'
    );
    $position = 1;
    foreach ($parameters as $value) $statement->bindValue($position++, $value, PDO::PARAM_STR);
    $statement->bindValue($position++, $perPage, PDO::PARAM_INT);
    $statement->bindValue($position, $offset, PDO::PARAM_INT);
    $statement->execute();
    $items = array_map(static fn (array $row): array => [
        'id' => (int) $row['id'], 'email' => (string) $row['email'], 'full_name' => (string) ($row['full_name'] ?? ''),
        'phone' => $row['phone'] === null ? null : (string) $row['phone'], 'status' => (string) $row['status'],
        'created_at' => $row['created_at'] === null ? null : (string) $row['created_at'], 'updated_at' => $row['updated_at'] === null ? null : (string) $row['updated_at'],
        'order_count' => (int) $row['order_count'], 'lifetime_value' => (string) $row['lifetime_value'],
    ], $statement->fetchAll());
    return ['ok' => true, 'items' => $items, 'pagination' => ['page' => $page, 'per_page' => $perPage, 'total_items' => $total, 'total_pages' => max(1, (int) ceil($total / $perPage))]];
}

function adminFindCustomer(PDO $db, int $userId): array {
    $statement = $db->prepare('SELECT id, email, full_name, phone, date_of_birth, gender, role, profile_completed, status, default_address_id, terms_accepted_at, created_at, updated_at FROM users WHERE id = ? AND role = \'customer\' LIMIT 1');
    $statement->execute([$userId]);
    $row = $statement->fetch();
    if (!$row) return ['ok' => false, 'code' => 'not_found', 'error' => 'Customer not found.'];
    $addressStatement = $db->prepare('SELECT id, recipient_name, phone, country_code, province_name, district_name, ward_name, address_line, postal_code, deleted_at, created_at, updated_at FROM addresses WHERE user_id = ? AND deleted_at IS NULL ORDER BY id DESC');
    $addressStatement->execute([$userId]);
    $addresses = array_map(static fn (array $address): array => [
        'id' => (int) $address['id'], 'recipient_name' => (string) $address['recipient_name'], 'phone' => (string) $address['phone'],
        'country_code' => (string) $address['country_code'], 'province_name' => (string) $address['province_name'], 'district_name' => (string) $address['district_name'],
        'ward_name' => (string) $address['ward_name'], 'address_line' => (string) $address['address_line'], 'postal_code' => $address['postal_code'] === null ? null : (string) $address['postal_code'],
        'created_at' => $address['created_at'] === null ? null : (string) $address['created_at'], 'updated_at' => $address['updated_at'] === null ? null : (string) $address['updated_at'],
    ], $addressStatement->fetchAll());
    $orderStatement = $db->prepare('SELECT id, order_number, status, currency, total_amount, placed_at, created_at FROM orders WHERE user_id = ? ORDER BY COALESCE(placed_at, created_at) DESC, id DESC LIMIT 50');
    $orderStatement->execute([$userId]);
    $orders = array_map(static fn (array $order): array => [
        'id' => (int) $order['id'], 'order_number' => (string) $order['order_number'], 'status' => (string) $order['status'],
        'currency' => (string) $order['currency'], 'total' => (string) $order['total_amount'], 'placed_at' => $order['placed_at'] === null ? null : (string) $order['placed_at'],
        'created_at' => $order['created_at'] === null ? null : (string) $order['created_at'],
    ], $orderStatement->fetchAll());
    return ['ok' => true, 'customer' => [
        'id' => (int) $row['id'], 'email' => (string) $row['email'], 'full_name' => (string) ($row['full_name'] ?? ''), 'phone' => $row['phone'] === null ? null : (string) $row['phone'],
        'date_of_birth' => $row['date_of_birth'] === null ? null : (string) $row['date_of_birth'], 'gender' => $row['gender'] === null ? null : (string) $row['gender'],
        'role' => (string) $row['role'], 'profile_completed' => (int) $row['profile_completed'] === 1, 'status' => (string) $row['status'],
        'default_address_id' => $row['default_address_id'] === null ? null : (int) $row['default_address_id'], 'terms_accepted_at' => $row['terms_accepted_at'] === null ? null : (string) $row['terms_accepted_at'],
        'created_at' => $row['created_at'] === null ? null : (string) $row['created_at'], 'updated_at' => $row['updated_at'] === null ? null : (string) $row['updated_at'],
        'addresses' => $addresses, 'orders' => $orders,
    ]];
}

function adminSetCustomerStatus(PDO $db, int $actorUserId, int $userId, string $status): array {
    if (!in_array($status, ['active', 'inactive'], true)) return ['ok' => false, 'code' => 'validation_error', 'error' => 'Customer status must be active or inactive.'];
    $ownsTransaction = !$db->inTransaction();
    if ($ownsTransaction) $db->beginTransaction();
    try {
        $statement = $db->prepare('SELECT id, email, full_name, phone, role, status FROM users WHERE id = ? LIMIT 1 FOR UPDATE');
        $statement->execute([$userId]);
        $before = $statement->fetch();
        if (!$before) { if ($ownsTransaction) $db->rollBack(); return ['ok' => false, 'code' => 'not_found', 'error' => 'Customer not found.']; }
        if ((string) $before['role'] === 'admin') { if ($ownsTransaction) $db->rollBack(); return ['ok' => false, 'code' => 'cannot_deactivate_admin', 'error' => 'Admin accounts cannot be changed from Customer management.']; }
        if ((string) $before['status'] === $status) { if ($ownsTransaction) $db->commit(); return ['ok' => true, 'data' => $before]; }
        $db->prepare('UPDATE users SET status = ? WHERE id = ? AND role = \'customer\'')->execute([$status, $userId]);
        $after = $before; $after['status'] = $status;
        recordAdminAudit($db, $actorUserId, 'customer.status_changed', 'customer', $userId, $before, $after);
        if ($ownsTransaction) $db->commit();
        return ['ok' => true, 'data' => $after];
    } catch (Throwable $exception) { if ($ownsTransaction && $db->inTransaction()) $db->rollBack(); throw $exception; }
}
