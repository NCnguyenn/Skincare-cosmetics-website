<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/checkout_service.php';
function adminSettingsFail(string $message): never { fwrite(STDERR, "FAIL: {$message}\n"); exit(1); }
function adminSettingsAssert(bool $condition, string $message): void { if (!$condition) adminSettingsFail($message); }
$servicePath = __DIR__ . '/../lib/admin_settings_service.php'; if (!is_file($servicePath)) adminSettingsFail('lib/admin_settings_service.php must exist.'); require_once $servicePath;
$db = getDB(); $token = strtoupper(bin2hex(random_bytes(4))); $db->beginTransaction();
try {
    $hash = password_hash('AdminPassword123!', PASSWORD_DEFAULT); $db->prepare("INSERT INTO users (email, password_hash, full_name, role, profile_completed, status) VALUES (?, ?, 'Settings Admin', 'admin', 1, 'active')")->execute(["settings-admin-{$token}@example.test", $hash]); $adminId = (int) $db->lastInsertId();
    $standardId = (int) $db->query("SELECT id FROM shipping_methods WHERE code = 'standard'")->fetchColumn();
    $shipping = adminSaveShippingMethod($db, $standardId, ['code'=>'standard','name'=>'Standard Shipping','fee'=>'7.25','estimated_days_min'=>3,'estimated_days_max'=>5,'is_active'=>1], $adminId);
    adminSettingsAssert(($shipping['ok'] ?? false) === true, 'Valid shipping method update must succeed.');
    $badDays = adminSaveShippingMethod($db, null, ['code'=>"bad-{$token}",'name'=>'Bad Days','fee'=>'5.00','estimated_days_min'=>8,'estimated_days_max'=>2,'is_active'=>1], $adminId);
    adminSettingsAssert(($badDays['ok'] ?? true) === false && isset($badDays['errors']['estimated_days_max']), 'Shipping max days below min must fail.');
    $promotionInput = ['code'=>"ADMIN{$token}",'discount_type'=>'percent','discount_value'=>'12.50','minimum_order_amount'=>'0.00','starts_at'=>'','ends_at'=>'','usage_limit'=>'10','is_active'=>1];
    $promotion = adminSavePromotion($db, null, $promotionInput, $adminId); adminSettingsAssert(($promotion['ok'] ?? false) === true, 'Valid percentage promotion must save.'); $promotionId = (int) $promotion['data']['id'];
    $tooHigh = $promotionInput; $tooHigh['code'] .= 'X'; $tooHigh['discount_value'] = '100.01'; $invalidPromo = adminSavePromotion($db, null, $tooHigh, $adminId); adminSettingsAssert(($invalidPromo['ok'] ?? true) === false && isset($invalidPromo['errors']['discount_value']), 'Percentage above 100 must fail.');
    $badWindow = $promotionInput; $badWindow['code'] .= 'Y'; $badWindow['starts_at'] = '2030-02-01 00:00:00'; $badWindow['ends_at'] = '2030-01-01 00:00:00'; $invalidWindow = adminSavePromotion($db, null, $badWindow, $adminId); adminSettingsAssert(($invalidWindow['ok'] ?? true) === false && isset($invalidWindow['errors']['ends_at']), 'Promotion end before start must fail.');
    $product = $db->query("SELECT legacy_id FROM products WHERE status = 'active' AND stock_quantity > 0 ORDER BY id LIMIT 1")->fetch(); adminSettingsAssert((bool) $product, 'Settings quote test needs an active in-stock product.');
    $quote = quoteCheckout($db, [['id'=>$product['legacy_id'],'quantity'=>1]], 'standard', $promotionInput['code']); adminSettingsAssert(($quote['ok'] ?? false) === true, 'Admin promotion must remain compatible with canonical quote.'); adminSettingsAssert($quote['shipping']['fee'] === '7.25', 'Admin shipping fee must flow to canonical quote.'); adminSettingsAssert($quote['promotion']['type'] === 'percent', 'Admin promotion type must flow to canonical quote.');
    $off = adminSetSettingStatus($db, 'promotion', $promotionId, false, $adminId); adminSettingsAssert(($off['ok'] ?? false) === true, 'Promotion must soft-deactivate.'); $inactiveQuote = quoteCheckout($db, [['id'=>$product['legacy_id'],'quantity'=>1]], 'standard', $promotionInput['code']); adminSettingsAssert(($inactiveQuote['ok'] ?? true) === false, 'Inactive Admin promotion must be rejected by quote.');
    $audit = $db->prepare("SELECT COUNT(*) FROM admin_audit_logs WHERE actor_user_id = ? AND entity_type IN ('shipping_method','promotion')"); $audit->execute([$adminId]); adminSettingsAssert((int) $audit->fetchColumn() >= 3, 'Settings mutations must be audited.');
    echo "PASS Admin shipping, promotion and quote compatibility contract\n";
} finally { $db->rollBack(); }
