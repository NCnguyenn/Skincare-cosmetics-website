<?php
declare(strict_types=1);

require_once __DIR__ . '/location_service.php';
require_once __DIR__ . '/text_service.php';

function normalizeAddressInput(array $input, string $locationsPath): array {
    $location = resolveVietnamLocation(
        $locationsPath,
        trim((string) ($input['province_code'] ?? '')),
        trim((string) ($input['district_code'] ?? '')),
        trim((string) ($input['ward_code'] ?? ''))
    );
    if ($location === null) {
        return ['ok' => false, 'error' => 'Please select a valid Vietnam address.'];
    }

    $recipient = trim((string) ($input['recipient_name'] ?? ''));
    $phone = trim((string) ($input['phone'] ?? ''));
    $line = trim((string) ($input['address_line'] ?? ''));
    $postalCode = trim((string) ($input['postal_code'] ?? ''));
    if ($recipient === '' || utf8CharacterLength($recipient) > 120) {
        return ['ok' => false, 'error' => 'Please enter the recipient name.'];
    }
    if (!preg_match('/^\+?[0-9][0-9 .-]{7,28}$/', $phone)) {
        return ['ok' => false, 'error' => 'Please enter a valid phone number.'];
    }
    if ($line === '' || utf8CharacterLength($line) > 255) {
        return ['ok' => false, 'error' => 'Please enter the street address.'];
    }
    if (utf8CharacterLength($postalCode) > 20) {
        return ['ok' => false, 'error' => 'Please enter a postal code with at most 20 characters.'];
    }

    return ['ok' => true, 'data' => $location + [
        'recipient_name' => $recipient,
        'phone' => $phone,
        'address_line' => $line,
        'postal_code' => $postalCode !== '' ? $postalCode : null,
    ]];
}

function listUserAddresses(PDO $db, int $userId): array {
    try {
        $statement = $db->prepare(
            'SELECT a.id, a.user_id, a.recipient_name, a.phone, a.country_code,
                    a.province_code, a.province_name, a.district_code, a.district_name,
                    a.ward_code, a.ward_name, a.address_line, a.postal_code, a.created_at, a.updated_at,
                    (u.default_address_id = a.id) AS is_default
             FROM addresses a
             INNER JOIN users u ON u.id = a.user_id
             WHERE a.user_id = ? AND a.deleted_at IS NULL
             ORDER BY a.updated_at DESC, a.id DESC'
        );
        $statement->execute([$userId]);

        return ['ok' => true, 'addresses' => $statement->fetchAll()];
    } catch (Throwable $exception) {
        return ['ok' => false, 'error' => 'The addresses could not be loaded.'];
    }
}

function createUserAddress(PDO $db, int $userId, array $input, string $locationsPath): array {
    try {
        $normalized = normalizeAddressInput($input, $locationsPath);
    } catch (Throwable $exception) {
        return ['ok' => false, 'error' => 'The address could not be saved.'];
    }
    if (!$normalized['ok']) {
        return $normalized;
    }

    $ownsTransaction = false;
    try {
        $ownsTransaction = !$db->inTransaction();
        if ($ownsTransaction) {
            $db->beginTransaction();
        }

        $lock = $db->prepare("SELECT default_address_id FROM users WHERE id = ? AND status = 'active' FOR UPDATE");
        $lock->execute([$userId]);
        $user = $lock->fetch();
        if (!$user) {
            throw new RuntimeException('Account unavailable.');
        }

        $data = $normalized['data'];
        $insert = $db->prepare(
            'INSERT INTO addresses (
                user_id, recipient_name, phone, country_code,
                province_code, province_name, district_code, district_name,
                ward_code, ward_name, address_line, postal_code
             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $insert->execute([
            $userId,
            $data['recipient_name'],
            $data['phone'],
            'VN',
            $data['province_code'],
            $data['province_name'],
            $data['district_code'],
            $data['district_name'],
            $data['ward_code'],
            $data['ward_name'],
            $data['address_line'],
            $data['postal_code'],
        ]);
        $addressId = (int) $db->lastInsertId();

        if ($user['default_address_id'] === null) {
            $setDefault = $db->prepare("UPDATE users SET default_address_id = ? WHERE id = ? AND status = 'active'");
            $setDefault->execute([$addressId, $userId]);
        }

        if ($ownsTransaction) {
            $db->commit();
        }

        return ['ok' => true, 'address_id' => $addressId];
    } catch (Throwable $exception) {
        if ($ownsTransaction && $db->inTransaction()) {
            $db->rollBack();
        }
        return ['ok' => false, 'error' => 'The address could not be saved.'];
    }
}

function updateUserAddress(
    PDO $db,
    int $userId,
    int $addressId,
    array $input,
    string $locationsPath
): array {
    try {
        $normalized = normalizeAddressInput($input, $locationsPath);
        if (!$normalized['ok']) {
            return $normalized;
        }

        $existing = $db->prepare(
            'SELECT id FROM addresses WHERE id = ? AND user_id = ? AND deleted_at IS NULL LIMIT 1'
        );
        $existing->execute([$addressId, $userId]);
        if (!$existing->fetch()) {
            return ['ok' => false, 'error' => 'The address could not be saved.'];
        }

        $data = $normalized['data'];
        $update = $db->prepare(
            'UPDATE addresses
             SET recipient_name = ?, phone = ?, country_code = ?,
                 province_code = ?, province_name = ?, district_code = ?, district_name = ?,
                 ward_code = ?, ward_name = ?, address_line = ?, postal_code = ?
             WHERE id = ? AND user_id = ? AND deleted_at IS NULL'
        );
        $update->execute([
            $data['recipient_name'],
            $data['phone'],
            'VN',
            $data['province_code'],
            $data['province_name'],
            $data['district_code'],
            $data['district_name'],
            $data['ward_code'],
            $data['ward_name'],
            $data['address_line'],
            $data['postal_code'],
            $addressId,
            $userId,
        ]);

        return ['ok' => true];
    } catch (Throwable $exception) {
        return ['ok' => false, 'error' => 'The address could not be saved.'];
    }
}

function setDefaultAddress(PDO $db, int $userId, int $addressId): array {
    $ownsTransaction = false;
    try {
        $ownsTransaction = !$db->inTransaction();
        if ($ownsTransaction) {
            $db->beginTransaction();
        }

        $lock = $db->prepare("SELECT default_address_id FROM users WHERE id = ? AND status = 'active' FOR UPDATE");
        $lock->execute([$userId]);
        if (!$lock->fetch()) {
            throw new RuntimeException('Account unavailable.');
        }

        $address = $db->prepare(
            'SELECT id FROM addresses WHERE id = ? AND user_id = ? AND deleted_at IS NULL LIMIT 1'
        );
        $address->execute([$addressId, $userId]);
        if (!$address->fetch()) {
            throw new RuntimeException('Address unavailable.');
        }

        $update = $db->prepare("UPDATE users SET default_address_id = ? WHERE id = ? AND status = 'active'");
        $update->execute([$addressId, $userId]);

        if ($ownsTransaction) {
            $db->commit();
        }

        return ['ok' => true];
    } catch (Throwable $exception) {
        if ($ownsTransaction && $db->inTransaction()) {
            $db->rollBack();
        }
        return ['ok' => false, 'error' => 'The address could not be saved.'];
    }
}

function deleteUserAddress(PDO $db, int $userId, int $addressId): array {
    $ownsTransaction = false;
    try {
        $ownsTransaction = !$db->inTransaction();
        if ($ownsTransaction) {
            $db->beginTransaction();
        }

        $lock = $db->prepare("SELECT default_address_id FROM users WHERE id = ? AND status = 'active' FOR UPDATE");
        $lock->execute([$userId]);
        $user = $lock->fetch();
        if (!$user) {
            throw new RuntimeException('Account unavailable.');
        }

        $address = $db->prepare(
            'SELECT id FROM addresses WHERE id = ? AND user_id = ? AND deleted_at IS NULL LIMIT 1'
        );
        $address->execute([$addressId, $userId]);
        if (!$address->fetch()) {
            throw new RuntimeException('Address unavailable.');
        }

        $delete = $db->prepare(
            'UPDATE addresses SET deleted_at = NOW()
             WHERE id = ? AND user_id = ? AND deleted_at IS NULL'
        );
        $delete->execute([$addressId, $userId]);

        if ((int) $user['default_address_id'] === $addressId) {
            $replacement = $db->prepare(
                'SELECT id FROM addresses
                 WHERE user_id = ? AND deleted_at IS NULL
                 ORDER BY updated_at DESC, id DESC
                 LIMIT 1'
            );
            $replacement->execute([$userId]);
            $replacementId = $replacement->fetchColumn();

            $setDefault = $db->prepare("UPDATE users SET default_address_id = ? WHERE id = ? AND status = 'active'");
            $setDefault->execute([$replacementId === false ? null : (int) $replacementId, $userId]);
        }

        if ($ownsTransaction) {
            $db->commit();
        }

        return ['ok' => true];
    } catch (Throwable $exception) {
        if ($ownsTransaction && $db->inTransaction()) {
            $db->rollBack();
        }
        return ['ok' => false, 'error' => 'The address could not be saved.'];
    }
}
