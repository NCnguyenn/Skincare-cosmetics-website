<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/auth_service.php';
require_once __DIR__ . '/lib/order_service.php';
$userId = requireAuthenticatedUser(); $db = getDB(); $user = findUserById($db, $userId);
if ($user === null) { logoutUser(); redirectTo('login.php'); }
if ((int) $user['profile_completed'] !== 1) { redirectTo('profile-setup.php'); }
$orderNumber = (string) ($_GET['order'] ?? '');
$result = preg_match('/^LMN-[0-9]{8}-[A-F0-9]{8}$/', $orderNumber) === 1 ? findUserOrder($db, $userId, $orderNumber) : ['ok' => false];
if (!($result['ok'] ?? false)) { http_response_code(404); $order = null; } else { $order = $result['order']; }
function detailEscape(mixed $value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
require_once __DIR__ . '/header.php';

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'My Profile', 'url' => 'profile.php'],
    ['label' => 'Order Details']
];
require __DIR__ . '/partials/breadcrumb.php';
?>
<main class="bg-background min-vh-100 py-5"><div class="container" style="max-width:960px">
<?php if ($order === null): ?><section class="border p-5 text-center"><h1 class="font-serif">Order not found</h1><p>The requested order is unavailable.</p><a href="profile.php?tab=orders">View your orders</a></section>
<?php else: ?><a href="profile.php?tab=orders">← Order history</a><h1 class="font-serif mt-3">Order <?php echo detailEscape($order['order_number']); ?></h1><p><?php echo detailEscape($order['placed_at']); ?> · <?php echo detailEscape($order['status']); ?></p>
<div class="row g-4"><div class="col-lg-8"><section class="border p-4"><h2 class="font-serif fs-4">Items</h2><?php foreach ($order['items'] as $item): ?><article class="d-flex gap-3 border-top py-3"><?php if ($item['image_path'] !== null): ?><img src="<?php echo detailEscape($item['image_path']); ?>" alt="" width="72" height="88" class="object-fit-cover"><?php endif; ?><div><h3 class="fs-5"><?php echo detailEscape($item['product_name']); ?></h3><p class="mb-0">SKU <?php echo detailEscape($item['product_sku']); ?> · <?php echo (int) $item['quantity']; ?> × <?php echo number_format((float) $item['unit_price'], 2); ?></p><strong><?php echo detailEscape($order['currency']); ?> <?php echo number_format((float) $item['line_total'], 2); ?></strong></div></article><?php endforeach; ?></section></div>
<aside class="col-lg-4"><section class="border p-4 mb-4"><h2 class="font-serif fs-4">Summary</h2><dl><?php foreach (['subtotal'=>'Subtotal','discount'=>'Discount','shipping'=>'Shipping','tax'=>'Tax','total'=>'Total'] as $key=>$label): ?><div class="d-flex justify-content-between"><dt><?php echo $label; ?></dt><dd><?php echo detailEscape($order['currency']); ?> <?php echo number_format((float) $order['totals'][$key], 2); ?></dd></div><?php endforeach; ?></dl><p><strong>Shipping:</strong> <?php echo detailEscape($order['shipping_method']['name'] ?? 'Not assigned'); ?></p><p><strong>Payment:</strong> <?php echo detailEscape($order['payment']['method'] ?? 'Pending'); ?> (<span data-sepay-status-text class="badge <?php echo ($order['payment']['status'] ?? '') === 'paid' ? 'text-bg-success' : 'text-bg-warning text-dark'; ?>"><?php echo detailEscape($order['payment']['status'] ?? 'pending'); ?></span>)</p></section>
<?php $address=$order['shipping_address']; if ($address !== null): ?><section class="border p-4 mb-4"><h2 class="font-serif fs-4">Delivery address</h2><address><?php echo detailEscape($address['recipient_name']); ?><br><?php echo detailEscape($address['phone']); ?><br><?php echo detailEscape($address['address_line']); ?>, <?php echo detailEscape($address['ward_name']); ?>, <?php echo detailEscape($address['district_name']); ?>, <?php echo detailEscape($address['province_name']); ?><?php if ($address['postal_code'] !== null): ?> <?php echo detailEscape($address['postal_code']); ?><?php endif; ?></address></section><?php endif; ?></aside></div>
<?php require __DIR__ . '/partials/sepay-qr-card.php'; ?>
<section class="border p-4 mt-4"><h2 class="font-serif fs-4">Status timeline</h2><ol><?php foreach ($order['histories'] as $history): ?><li class="mb-3"><strong><?php echo detailEscape($history['status']); ?></strong> · <?php echo detailEscape($history['created_at']); ?><?php if ($history['note'] !== null): ?><br><?php echo detailEscape($history['note']); ?><?php endif; ?></li><?php endforeach; ?></ol></section>
<script>
window.LUMENORA_SEPAY_ORDER = <?php echo json_encode([
    'orderNumber' => (string) $order['order_number'],
    'csrfToken' => csrfToken(),
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
</script>
<script src="js/sepay-status.js"></script>
<?php endif; ?></div></main><?php require_once __DIR__ . '/footer.php'; ?>
