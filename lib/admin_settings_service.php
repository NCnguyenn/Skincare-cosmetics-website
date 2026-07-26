<?php
declare(strict_types=1);

require_once __DIR__ . '/admin_audit_service.php';

function adminSettingsMoney(string $value, string $field, array &$errors, bool $nullable = false): ?string {
    $value = trim($value);
    if ($value === '' && $nullable) return null;
    if (!preg_match('/^\d{1,10}(?:\.\d{1,2})?$/', $value)) { $errors[$field] = 'Use a non-negative amount with up to two decimals.'; return null; }
    return number_format((float) $value, 2, '.', '');
}

function adminSettingsDate(?string $value, string $field, array &$errors): ?string {
    $value = trim((string) $value); if ($value === '') return null; $date = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $value);
    if ($date === false || $date->format('Y-m-d H:i:s') !== $value) { $errors[$field] = 'Use YYYY-MM-DD HH:MM:SS.'; return null; }
    return $value;
}

function adminListStoreSettings(PDO $db): array {
    $shipping = $db->query('SELECT *, (SELECT COUNT(*) FROM orders o WHERE o.shipping_method_id = shipping_methods.id) AS order_count FROM shipping_methods ORDER BY id')->fetchAll();
    $promotions = $db->query("SELECT p.*, (SELECT COUNT(*) FROM orders o WHERE o.promotion_code = p.code AND o.status <> 'cancelled') AS usage_count, (SELECT COUNT(*) FROM orders o WHERE o.promotion_code = p.code) AS referenced_order_count FROM promotions p ORDER BY p.created_at DESC, p.id DESC")->fetchAll();
    $sepay = adminGetSepaySettings($db);
    return ['ok' => true, 'shipping_methods' => $shipping, 'promotions' => $promotions, 'sepay' => $sepay];
}

function adminGetSepaySettings(PDO $db): array {
    $fileConfig = [
        'bank' => 'MB',
        'account_number' => '123456789',
        'account_name' => 'NGUYEN VAN A',
        'api_token' => 'YOUR_SEPAY_API_TOKEN_HERE',
    ];
    $configPath = __DIR__ . '/../config/sepay.php';
    if (file_exists($configPath)) {
        $loaded = require $configPath;
        if (is_array($loaded)) {
            $fileConfig = array_merge($fileConfig, $loaded);
        }
    }

    try {
        $db->exec("CREATE TABLE IF NOT EXISTS site_settings (
            setting_key   VARCHAR(100) PRIMARY KEY,
            setting_value TEXT         NULL,
            updated_at    DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;");

        $stmt = $db->query("SELECT setting_key, setting_value FROM site_settings WHERE setting_key LIKE 'sepay_%'");
        if ($stmt) {
            $rows = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
            if (!empty($rows)) {
                if (isset($rows['sepay_bank']) && $rows['sepay_bank'] !== '') {
                    $fileConfig['bank'] = $rows['sepay_bank'];
                }
                if (isset($rows['sepay_account_number']) && $rows['sepay_account_number'] !== '') {
                    $fileConfig['account_number'] = $rows['sepay_account_number'];
                }
                if (isset($rows['sepay_account_name']) && $rows['sepay_account_name'] !== '') {
                    $fileConfig['account_name'] = $rows['sepay_account_name'];
                }
                if (isset($rows['sepay_api_token']) && $rows['sepay_api_token'] !== '') {
                    $fileConfig['api_token'] = $rows['sepay_api_token'];
                }
            }
        }
    } catch (Throwable $e) {
        // Fallback to array defaults if DB table error
    }

    return $fileConfig;
}

function adminSaveSepaySettings(PDO $db, array $input, int $actorUserId): array {
    $bank = strtoupper(trim((string) ($input['bank'] ?? '')));
    $accountNumber = trim((string) ($input['account_number'] ?? ''));
    $accountName = strtoupper(trim((string) ($input['account_name'] ?? '')));
    $apiToken = trim((string) ($input['api_token'] ?? ''));

    $errors = [];
    if ($bank === '') {
        $errors['bank'] = 'Bank Code is required (e.g. MB, VCB, TCB, ACB).';
    }
    if ($accountNumber === '' || !preg_match('/^[0-9A-Za-z]+$/', $accountNumber)) {
        $errors['account_number'] = 'Account Number is required and must contain alphanumeric characters.';
    }
    if ($accountName === '') {
        $errors['account_name'] = 'Account Holder Name is required.';
    }
    if ($apiToken === '') {
        $errors['api_token'] = 'API Token is required.';
    }

    if ($errors !== []) {
        return ['ok' => false, 'code' => 'validation_error', 'errors' => $errors];
    }

    $existing = adminGetSepaySettings($db);

    $owns = !$db->inTransaction();
    if ($owns) $db->beginTransaction();

    try {
        $db->exec("CREATE TABLE IF NOT EXISTS site_settings (
            setting_key   VARCHAR(100) PRIMARY KEY,
            setting_value TEXT         NULL,
            updated_at    DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;");

        $stmt = $db->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()");
        $stmt->execute(['sepay_bank', $bank]);
        $stmt->execute(['sepay_account_number', $accountNumber]);
        $stmt->execute(['sepay_account_name', $accountName]);
        $stmt->execute(['sepay_api_token', $apiToken]);

        $after = [
            'bank' => $bank,
            'account_number' => $accountNumber,
            'account_name' => $accountName,
            'api_token' => $apiToken,
        ];

        recordAdminAudit($db, $actorUserId, 'sepay_settings.updated', 'sepay_settings', 'sepay', $existing, $after);

        if ($owns) $db->commit();
        return ['ok' => true, 'data' => $after];
    } catch (Throwable $e) {
        if ($owns && $db->inTransaction()) $db->rollBack();
        throw $e;
    }
}

function adminSaveShippingMethod(PDO $db, ?int $id, array $input, int $actorUserId): array {
    $existing = null; if ($id !== null) { $find = $db->prepare('SELECT * FROM shipping_methods WHERE id = ? LIMIT 1'); $find->execute([$id]); $existing = $find->fetch(); if (!$existing) return ['ok'=>false,'code'=>'not_found','error'=>'Shipping method not found.']; }
    $data = ['code'=>strtolower(trim((string) ($input['code'] ?? ''))),'name'=>trim((string) ($input['name'] ?? '')),'fee'=>null,'estimated_days_min'=>filter_var($input['estimated_days_min'] ?? null, FILTER_VALIDATE_INT),'estimated_days_max'=>filter_var($input['estimated_days_max'] ?? null, FILTER_VALIDATE_INT),'is_active'=>!empty($input['is_active']) ? 1 : 0]; $errors = [];
    if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $data['code']) || strlen($data['code']) > 50) $errors['code'] = 'Code must use lowercase words separated by dashes.';
    if ($existing && $data['code'] !== (string) $existing['code']) $errors['code'] = 'Shipping code cannot change after creation.';
    if ($data['name'] === '' || mb_strlen($data['name'], 'UTF-8') > 100) $errors['name'] = 'Name is required and must not exceed 100 characters.';
    $data['fee'] = adminSettingsMoney((string) ($input['fee'] ?? ''), 'fee', $errors);
    if (!is_int($data['estimated_days_min']) || $data['estimated_days_min'] < 1 || $data['estimated_days_min'] > 365) $errors['estimated_days_min'] = 'Minimum delivery days must be between 1 and 365.';
    if (!is_int($data['estimated_days_max']) || $data['estimated_days_max'] < 1 || $data['estimated_days_max'] > 365 || (is_int($data['estimated_days_min']) && $data['estimated_days_max'] < $data['estimated_days_min'])) $errors['estimated_days_max'] = 'Maximum delivery days must be at least the minimum and no more than 365.';
    if (!isset($errors['code'])) { $unique = $db->prepare('SELECT id FROM shipping_methods WHERE code = ?' . ($id === null ? '' : ' AND id <> ?') . ' LIMIT 1'); $params = [$data['code']]; if ($id !== null) $params[] = $id; $unique->execute($params); if ($unique->fetchColumn() !== false) $errors['code'] = 'Shipping code is already in use.'; }
    if ($errors !== []) return ['ok'=>false,'code'=>'validation_error','errors'=>$errors];
    $owns = !$db->inTransaction(); if ($owns) $db->beginTransaction(); try { if ($existing) { $db->prepare('UPDATE shipping_methods SET name = ?, fee = ?, estimated_days_min = ?, estimated_days_max = ?, is_active = ? WHERE id = ?')->execute([$data['name'],$data['fee'],$data['estimated_days_min'],$data['estimated_days_max'],$data['is_active'],$id]); } else { $db->prepare('INSERT INTO shipping_methods (code, name, fee, estimated_days_min, estimated_days_max, is_active) VALUES (?, ?, ?, ?, ?, ?)')->execute(array_values($data)); $id = (int) $db->lastInsertId(); } $find = $db->prepare('SELECT * FROM shipping_methods WHERE id = ?'); $find->execute([$id]); $after = $find->fetch(); recordAdminAudit($db,$actorUserId,$existing ? 'shipping_method.updated' : 'shipping_method.created','shipping_method',(int) $id,$existing ?: null,$after ?: null); if ($owns) $db->commit(); return ['ok'=>true,'data'=>$after]; } catch (Throwable $e) { if ($owns && $db->inTransaction()) $db->rollBack(); throw $e; }
}

function adminSavePromotion(PDO $db, ?int $id, array $input, int $actorUserId): array {
    $existing = null; if ($id !== null) { $find = $db->prepare('SELECT * FROM promotions WHERE id = ? LIMIT 1'); $find->execute([$id]); $existing = $find->fetch(); if (!$existing) return ['ok'=>false,'code'=>'not_found','error'=>'Promotion not found.']; }
    $data = ['code'=>strtoupper(trim((string) ($input['code'] ?? ''))),'discount_type'=>trim((string) ($input['discount_type'] ?? '')),'discount_value'=>null,'minimum_order_amount'=>null,'starts_at'=>null,'ends_at'=>null,'usage_limit'=>null,'is_active'=>!empty($input['is_active']) ? 1 : 0]; $errors = [];
    if (!preg_match('/^[A-Z0-9][A-Z0-9_-]{1,49}$/', $data['code'])) $errors['code'] = 'Code must use 2 to 50 uppercase letters, numbers, dashes or underscores.';
    if ($existing && $data['code'] !== (string) $existing['code']) $errors['code'] = 'Promotion code cannot change after creation.';
    if (!in_array($data['discount_type'], ['percent','flat','shipping'], true)) $errors['discount_type'] = 'Select percent, flat or shipping.';
    $data['discount_value'] = adminSettingsMoney((string) ($input['discount_value'] ?? ''), 'discount_value', $errors);
    if ($data['discount_type'] === 'percent' && $data['discount_value'] !== null && (float) $data['discount_value'] > 100) $errors['discount_value'] = 'Percentage discount cannot exceed 100.';
    $data['minimum_order_amount'] = adminSettingsMoney((string) ($input['minimum_order_amount'] ?? ''), 'minimum_order_amount', $errors, true);
    $data['starts_at'] = adminSettingsDate($input['starts_at'] ?? null, 'starts_at', $errors); $data['ends_at'] = adminSettingsDate($input['ends_at'] ?? null, 'ends_at', $errors);
    if ($data['starts_at'] !== null && $data['ends_at'] !== null && $data['ends_at'] < $data['starts_at']) $errors['ends_at'] = 'End time must be after the start time.';
    $usageRaw = trim((string) ($input['usage_limit'] ?? '')); if ($usageRaw !== '') { $usage = filter_var($usageRaw, FILTER_VALIDATE_INT); if (!is_int($usage) || $usage < 1) $errors['usage_limit'] = 'Usage limit must be a positive whole number.'; else $data['usage_limit'] = $usage; }
    if (!isset($errors['code'])) { $unique = $db->prepare('SELECT id FROM promotions WHERE code = ?' . ($id === null ? '' : ' AND id <> ?') . ' LIMIT 1'); $params=[$data['code']]; if ($id !== null) $params[]=$id; $unique->execute($params); if ($unique->fetchColumn() !== false) $errors['code']='Promotion code is already in use.'; }
    if ($errors !== []) return ['ok'=>false,'code'=>'validation_error','errors'=>$errors];
    $owns = !$db->inTransaction(); if ($owns) $db->beginTransaction(); try { if ($existing) { $db->prepare('UPDATE promotions SET discount_type=?, discount_value=?, minimum_order_amount=?, starts_at=?, ends_at=?, usage_limit=?, is_active=? WHERE id=?')->execute([$data['discount_type'],$data['discount_value'],$data['minimum_order_amount'],$data['starts_at'],$data['ends_at'],$data['usage_limit'],$data['is_active'],$id]); } else { $db->prepare('INSERT INTO promotions (code,discount_type,discount_value,minimum_order_amount,starts_at,ends_at,usage_limit,is_active) VALUES (?,?,?,?,?,?,?,?)')->execute(array_values($data)); $id=(int)$db->lastInsertId(); } $find=$db->prepare('SELECT * FROM promotions WHERE id=?');$find->execute([$id]);$after=$find->fetch();recordAdminAudit($db,$actorUserId,$existing?'promotion.updated':'promotion.created','promotion',(int)$id,$existing?:null,$after?:null);if($owns)$db->commit();return['ok'=>true,'data'=>$after]; } catch(Throwable $e){if($owns&&$db->inTransaction())$db->rollBack();throw$e;}
}

function adminSetSettingStatus(PDO $db, string $entity, int $id, bool $active, int $actorUserId): array {
    $config = ['shipping'=>['table'=>'shipping_methods','type'=>'shipping_method'],'promotion'=>['table'=>'promotions','type'=>'promotion']][$entity] ?? null; if (!$config) return ['ok'=>false,'code'=>'invalid_entity'];
    $statement=$db->prepare("SELECT * FROM {$config['table']} WHERE id=? LIMIT 1");$statement->execute([$id]);$before=$statement->fetch();if(!$before)return['ok'=>false,'code'=>'not_found'];
    $owns=!$db->inTransaction();if($owns)$db->beginTransaction();try{$db->prepare("UPDATE {$config['table']} SET is_active=? WHERE id=?")->execute([$active?1:0,$id]);$after=$before;$after['is_active']=$active?1:0;recordAdminAudit($db,$actorUserId,"{$config['type']}.status_changed",$config['type'],$id,$before,$after);if($owns)$db->commit();return['ok'=>true,'data'=>$after];}catch(Throwable$e){if($owns&&$db->inTransaction())$db->rollBack();throw$e;}
}

