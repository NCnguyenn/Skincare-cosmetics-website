<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/admin_auth.php';
require_once __DIR__ . '/../lib/admin_settings_service.php';

$db = getDB();
$adminUser = requireAdminUser($db);
$errors = [];
$notice = isset($_GET['saved']) ? 'Store setting saved.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Your session has expired. Please retry.';
    } else {
        $action = (string) ($_POST['action'] ?? '');
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: null;
        if ($action === 'save_shipping') {
            $result = adminSaveShippingMethod($db, $id, $_POST, (int) $adminUser['id']);
        } elseif ($action === 'save_promotion') {
            $result = adminSavePromotion($db, $id, $_POST, (int) $adminUser['id']);
        } elseif ($action === 'save_sepay') {
            $result = adminSaveSepaySettings($db, $_POST, (int) $adminUser['id']);
        } elseif ($action === 'set_status') {
            $result = adminSetSettingStatus($db, (string) ($_POST['entity'] ?? ''), (int) $id, !empty($_POST['active']), (int) $adminUser['id']);
        } else {
            $result = ['ok' => false, 'error' => 'Unknown settings action.'];
        }

        if ($result['ok'] ?? false) {
            header('Location: settings.php?saved=1');
            exit;
        }
        $errors = $result['errors'] ?? ['form' => (string) ($result['error'] ?? 'Setting could not be saved.')];
    }
}

$settings = adminListStoreSettings($db);
$shippingRows = $settings['shipping_methods'];
$promotionRows = $settings['promotions'];
$sepayValues = $settings['sepay'] ?? adminGetSepaySettings($db);

$shippingEditId = filter_var($_GET['edit_shipping'] ?? null, FILTER_VALIDATE_INT) ?: null;
$promotionEditId = filter_var($_GET['edit_promotion'] ?? null, FILTER_VALIDATE_INT) ?: null;

$shippingEdit = $shippingEditId ? current(array_filter($shippingRows, static fn(array $row): bool => (int) $row['id'] === $shippingEditId)) ?: null : null;
$promotionEdit = $promotionEditId ? current(array_filter($promotionRows, static fn(array $row): bool => (int) $row['id'] === $promotionEditId)) ?: null : null;

$shippingValues = array_merge(['id' => '', 'code' => '', 'name' => '', 'fee' => '0.00', 'estimated_days_min' => 3, 'estimated_days_max' => 5, 'is_active' => 1], $shippingEdit ?: []);
$promotionValues = array_merge(['id' => '', 'code' => '', 'discount_type' => 'percent', 'discount_value' => '10.00', 'minimum_order_amount' => '', 'starts_at' => '', 'ends_at' => '', 'usage_limit' => '', 'is_active' => 1], $promotionEdit ?: []);

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$requestUri = $_SERVER['REQUEST_URI'] ?? '/admin/settings.php';
$adminPos = strpos($requestUri, '/admin/');
$basePath = ($adminPos !== false) ? substr($requestUri, 0, $adminPos) : '';
$webhookUrl = $scheme . '://' . $host . $basePath . '/sepay_webhook.php';

$adminPageTitle = 'Settings';
$adminBreadcrumbs = [['label' => 'Dashboard', 'href' => 'index.php'], ['label' => 'Settings']];
require __DIR__ . '/_layout.php';
?>
<section class="admin-page-intro admin-page-intro--compact">
    <div>
        <p class="admin-kicker">Store controls</p>
        <h2 class="admin-display-title">Settings</h2>
        <p class="admin-muted-copy">Shipping, promotion, and SePay VietQR payment configurations.</p>
    </div>
</section>

<?php if ($notice): ?>
    <div class="admin-alert admin-alert--success" role="status"><?php echo $adminEscape($notice); ?></div>
<?php endif; ?>
<?php if ($errors): ?>
    <div class="admin-alert admin-alert--error" role="alert">
        <strong>Please review the setting.</strong>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo $adminEscape($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<section class="admin-settings-section">
    <div class="admin-section-heading">
        <div>
            <p class="admin-kicker">Payment Gateway</p>
            <h3>SePay VietQR Configuration</h3>
        </div>
        <p>Manage VietQR receiving bank credentials and Webhook security token for real-time payment reconciliation.</p>
    </div>
    <div class="admin-split-grid">
        <div class="admin-data-card">
            <div style="padding: 1.25rem;">
                <h4 style="margin-top: 0; margin-bottom: 0.5rem; font-size: 0.95rem; font-weight: 600;">Webhook Configuration & Guidance</h4>
                <p style="font-size: 0.85rem; color: #6b7280; margin-bottom: 1rem;">Enter this Webhook URL into your <a href="https://my.sepay.vn/developers/webhook" target="_blank" rel="noopener">SePay Developer Dashboard</a> to receive instant payment notifications.</p>
                <div class="admin-form-grid admin-form-grid--single">
                    <label>
                        <span>Webhook URL</span>
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="text" id="sepay_webhook_url" value="<?php echo $adminEscape($webhookUrl); ?>" readonly style="background-color: #f9fafb; cursor: text; flex: 1;">
                            <button type="button" class="admin-button" onclick="navigator.clipboard.writeText(document.getElementById('sepay_webhook_url').value); alert('Webhook URL copied to clipboard!');">Copy</button>
                        </div>
                    </label>
                </div>
                <div style="margin-top: 1rem; font-size: 0.85rem; color: #374151; background: #f3f4f6; padding: 0.85rem; border-radius: 6px;">
                    <strong>Current Active Config:</strong><br>
                    • Bank Code: <code><?php echo $adminEscape($sepayValues['bank']); ?></code><br>
                    • Account Number: <code><?php echo $adminEscape($sepayValues['account_number']); ?></code><br>
                    • Account Name: <code><?php echo $adminEscape($sepayValues['account_name']); ?></code><br>
                    • API Token: <code><?php echo $sepayValues['api_token'] !== 'YOUR_SEPAY_API_TOKEN_HERE' ? '••••••••' . (strlen($sepayValues['api_token']) > 4 ? substr($sepayValues['api_token'], -4) : '') : 'Default Placeholder'; ?></code>
                </div>
            </div>
        </div>
        <form method="post" class="admin-form-card">
            <input type="hidden" name="csrf_token" value="<?php echo $adminEscape(csrfToken()); ?>">
            <input type="hidden" name="action" value="save_sepay">
            <div class="admin-form-card__head">
                <p class="admin-kicker">SePay Gateway</p>
                <h3>Bank & API Settings</h3>
            </div>
            <div class="admin-form-grid admin-form-grid--single">
                <label>
                    <span>Bank Code (bank)</span>
                    <input name="bank" value="<?php echo $adminEscape($sepayValues['bank']); ?>" placeholder="e.g. MB, VCB, TCB, ACB" required>
                </label>
                <label>
                    <span>Account Number (account_number)</span>
                    <input name="account_number" value="<?php echo $adminEscape($sepayValues['account_number']); ?>" placeholder="e.g. 123456789" required>
                </label>
                <label>
                    <span>Account Holder Name (account_name)</span>
                    <input name="account_name" value="<?php echo $adminEscape($sepayValues['account_name']); ?>" placeholder="e.g. NGUYEN VAN A" required>
                </label>
                <label>
                    <span>API Token (api_token)</span>
                    <input type="password" name="api_token" value="<?php echo $adminEscape($sepayValues['api_token']); ?>" placeholder="SePay API Secret Token" required>
                </label>
            </div>
            <button class="admin-button admin-button--primary" type="submit">Save SePay Settings</button>
        </form>
    </div>
</section>

<section class="admin-settings-section">
    <div class="admin-section-heading">
        <div>
            <p class="admin-kicker">Fulfilment</p>
            <h3>Shipping methods</h3>
        </div>
        <p>Only <code>standard</code> and <code>express</code> are selectable in the current User checkout.</p>
    </div>
    <div class="admin-split-grid">
        <div class="admin-data-card">
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Method</th>
                            <th>Fee</th>
                            <th>Estimate</th>
                            <th>Orders</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($shippingRows as $row): ?>
                            <tr>
                                <td><strong><?php echo $adminEscape($row['name']); ?></strong><small><?php echo $adminEscape($row['code']); ?></small></td>
                                <td>$<?php echo number_format((float) $row['fee'], 2); ?></td>
                                <td><?php echo (int) $row['estimated_days_min']; ?>–<?php echo (int) $row['estimated_days_max']; ?> days</td>
                                <td><?php echo (int) $row['order_count']; ?></td>
                                <td><span class="admin-status-badge"><?php echo !empty($row['is_active']) ? 'active' : 'inactive'; ?></span></td>
                                <td class="admin-table-actions">
                                    <a class="admin-inline-link" href="settings.php?edit_shipping=<?php echo (int) $row['id']; ?>">Edit</a>
                                    <form method="post" class="admin-inline-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo $adminEscape(csrfToken()); ?>">
                                        <input type="hidden" name="action" value="set_status">
                                        <input type="hidden" name="entity" value="shipping">
                                        <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">
                                        <input type="hidden" name="active" value="<?php echo empty($row['is_active']) ? 1 : 0; ?>">
                                        <button class="admin-inline-link" type="submit"><?php echo !empty($row['is_active']) ? 'Disable' : 'Enable'; ?></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <form method="post" class="admin-form-card">
            <input type="hidden" name="csrf_token" value="<?php echo $adminEscape(csrfToken()); ?>">
            <input type="hidden" name="action" value="save_shipping">
            <?php if ($shippingEdit): ?>
                <input type="hidden" name="id" value="<?php echo (int) $shippingEdit['id']; ?>">
            <?php endif; ?>
            <div class="admin-form-card__head">
                <p class="admin-kicker"><?php echo $shippingEdit ? 'Edit' : 'New'; ?> method</p>
                <h3>Shipping details</h3>
            </div>
            <div class="admin-form-grid admin-form-grid--single">
                <label><span>Code</span><input name="code" value="<?php echo $adminEscape($shippingValues['code']); ?>" required<?php echo $shippingEdit ? ' readonly' : ''; ?>></label>
                <label><span>Name</span><input name="name" value="<?php echo $adminEscape($shippingValues['name']); ?>" required></label>
                <label><span>Fee (USD)</span><input type="number" name="fee" min="0" step="0.01" value="<?php echo $adminEscape($shippingValues['fee']); ?>" required></label>
                <label><span>Estimated days min</span><input type="number" name="estimated_days_min" min="1" max="365" value="<?php echo (int) $shippingValues['estimated_days_min']; ?>" required></label>
                <label><span>Estimated days max</span><input type="number" name="estimated_days_max" min="1" max="365" value="<?php echo (int) $shippingValues['estimated_days_max']; ?>" required></label>
                <label class="admin-check"><input type="checkbox" name="is_active" value="1"<?php echo !empty($shippingValues['is_active']) ? ' checked' : ''; ?>><span>Active</span></label>
            </div>
            <button class="admin-button admin-button--primary" type="submit">Save shipping</button>
        </form>
    </div>
</section>

<section class="admin-settings-section">
    <div class="admin-section-heading">
        <div>
            <p class="admin-kicker">Commerce</p>
            <h3>Promotions</h3>
        </div>
        <p>Usage excludes cancelled orders and is validated by the canonical checkout quote.</p>
    </div>
    <div class="admin-split-grid">
        <div class="admin-data-card">
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Discount</th>
                            <th>Usage</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($promotionRows as $row): ?>
                            <tr>
                                <td><strong><?php echo $adminEscape($row['code']); ?></strong><?php if ((int) $row['referenced_order_count'] > 0): ?><small class="admin-warning-copy">Referenced by historical orders</small><?php endif; ?></td>
                                <td><?php echo $adminEscape($row['discount_type']); ?> · <?php echo number_format((float) $row['discount_value'], 2); ?></td>
                                <td><?php echo (int) $row['usage_count']; ?> / <?php echo $row['usage_limit'] === null ? '∞' : (int) $row['usage_limit']; ?></td>
                                <td><span class="admin-status-badge"><?php echo !empty($row['is_active']) ? 'active' : 'inactive'; ?></span></td>
                                <td class="admin-table-actions">
                                    <a class="admin-inline-link" href="settings.php?edit_promotion=<?php echo (int) $row['id']; ?>">Edit</a>
                                    <form method="post" class="admin-inline-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo $adminEscape(csrfToken()); ?>">
                                        <input type="hidden" name="action" value="set_status">
                                        <input type="hidden" name="entity" value="promotion">
                                        <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">
                                        <input type="hidden" name="active" value="<?php echo empty($row['is_active']) ? 1 : 0; ?>">
                                        <button class="admin-inline-link" type="submit"><?php echo !empty($row['is_active']) ? 'Disable' : 'Enable'; ?></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <form method="post" class="admin-form-card">
            <input type="hidden" name="csrf_token" value="<?php echo $adminEscape(csrfToken()); ?>">
            <input type="hidden" name="action" value="save_promotion">
            <?php if ($promotionEdit): ?>
                <input type="hidden" name="id" value="<?php echo (int) $promotionEdit['id']; ?>">
            <?php endif; ?>
            <div class="admin-form-card__head">
                <p class="admin-kicker"><?php echo $promotionEdit ? 'Edit' : 'New'; ?> promotion</p>
                <h3>Promotion rules</h3>
            </div>
            <div class="admin-form-grid admin-form-grid--single">
                <label><span>Code</span><input name="code" value="<?php echo $adminEscape($promotionValues['code']); ?>" required<?php echo $promotionEdit ? ' readonly' : ''; ?>></label>
                <label>
                    <span>Type</span>
                    <select name="discount_type">
                        <?php foreach (['percent', 'flat', 'shipping'] as $type): ?>
                            <option value="<?php echo $type; ?>"<?php echo $promotionValues['discount_type'] === $type ? ' selected' : ''; ?>><?php echo ucfirst($type); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label><span>Value</span><input type="number" name="discount_value" min="0" step="0.01" value="<?php echo $adminEscape($promotionValues['discount_value']); ?>" required></label>
                <label><span>Minimum order</span><input type="number" name="minimum_order_amount" min="0" step="0.01" value="<?php echo $adminEscape((string) $promotionValues['minimum_order_amount']); ?>"></label>
                <label><span>Starts at</span><input name="starts_at" value="<?php echo $adminEscape((string) $promotionValues['starts_at']); ?>" placeholder="YYYY-MM-DD HH:MM:SS"></label>
                <label><span>Ends at</span><input name="ends_at" value="<?php echo $adminEscape((string) $promotionValues['ends_at']); ?>" placeholder="YYYY-MM-DD HH:MM:SS"></label>
                <label><span>Usage limit</span><input type="number" name="usage_limit" min="1" value="<?php echo $adminEscape((string) $promotionValues['usage_limit']); ?>"></label>
                <label class="admin-check"><input type="checkbox" name="is_active" value="1"<?php echo !empty($promotionValues['is_active']) ? ' checked' : ''; ?>><span>Active</span></label>
            </div>
            <button class="admin-button admin-button--primary" type="submit">Save promotion</button>
        </form>
    </div>
</section>

<?php require __DIR__ . '/_footer.php'; ?>
