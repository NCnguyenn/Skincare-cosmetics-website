<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/auth_service.php';
require_once __DIR__ . '/lib/address_service.php';
require_once __DIR__ . '/lib/checkout_service.php';

$userId = requireAuthenticatedUser();
$db = getDB();
$user = findUserById($db, $userId);
if ($user === null) {
    logoutUser();
    redirectTo('login.php');
}
if ((int) $user['profile_completed'] !== 1) {
    redirectTo('profile-setup.php');
}

$locationsPath = __DIR__ . '/assets/data/vn-locations.json';
$result = null;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    if (!verifyCsrfToken(isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : null)) {
        http_response_code(403);
        $result = ['ok' => false, 'error' => 'Your session could not be verified. Please refresh and try again.'];
    } elseif ($action === 'create_checkout_address') {
        $result = createUserAddress($db, $userId, $_POST, $locationsPath);
        if ($result['ok']) {
            redirectTo('checkout.php?address=' . (int) $result['address_id']);
        }
    } elseif ($action === 'place_order') {
        $items = json_decode((string) ($_POST['cart_payload'] ?? ''), true);
        $checkoutToken = checkoutToken();
        $result = placeOrder($db, $userId, [
            'items' => is_array($items) ? $items : [],
            'shipping_code' => (string) ($_POST['shipping_code'] ?? ''),
            'promotion_code' => (string) ($_POST['promotion_code'] ?? ''),
            'payment_method' => (string) ($_POST['payment_method'] ?? ''),
            'address_id' => (int) ($_POST['address_id'] ?? 0),
            'checkout_token' => (string) ($_POST['checkout_token'] ?? ''),
        ], $checkoutToken);
        if ($result['ok']) {
            unset($_SESSION['checkout_token']);
            $_SESSION['placed_order_number'] = (string) $result['order_number'];
            redirectTo('order-success.php?order=' . rawurlencode((string) $result['order_number']));
        }
        if (($result['code'] ?? '') !== 'invalid_checkout_token') {
            http_response_code(($result['code'] ?? '') === 'order_failed' ? 500 : 422);
        }
    } else {
        $result = ['ok' => false, 'error' => 'The requested checkout action is not valid.'];
    }
}

$addressResult = listUserAddresses($db, $userId);
$addresses = $addressResult['ok'] ? $addressResult['addresses'] : [];
if (!$addressResult['ok'] && $result === null) {
    $result = $addressResult;
}
$requestedAddressId = filter_input(INPUT_GET, 'address', FILTER_VALIDATE_INT) ?: 0;
$selectedAddressId = 0;
foreach ($addresses as $address) {
    if ((int) $address['id'] === $requestedAddressId) {
        $selectedAddressId = $requestedAddressId;
        break;
    }
}
if ($selectedAddressId === 0) {
    foreach ($addresses as $address) {
        if ((int) $address['is_default'] === 1) {
            $selectedAddressId = (int) $address['id'];
            break;
        }
    }
}
if ($selectedAddressId === 0 && $addresses !== []) {
    $selectedAddressId = (int) $addresses[0]['id'];
}

try {
    $shippingStatement = $db->query(
        "SELECT code, name, fee, estimated_days_min, estimated_days_max FROM shipping_methods
         WHERE is_active = 1 AND code IN ('standard', 'express')
         ORDER BY CASE code WHEN 'standard' THEN 1 WHEN 'express' THEN 2 ELSE 3 END"
    );
    $shippingMethods = $shippingStatement->fetchAll();
} catch (Throwable) {
    $shippingMethods = [];
    if ($result === null) $result = ['ok' => false, 'error' => 'Shipping methods could not be loaded.'];
}

$csrf = csrfToken();
$checkoutToken = checkoutToken();
function checkoutEscape(mixed $value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }

require_once __DIR__ . '/header.php';

?>
<main class="checkout-page bg-background qi-checkout" style="min-height:100vh">
  <div class="checkout-container container py-4 py-md-5 mt-lg-4">
    <h1 class="font-serif fs-2 text-charcoal mb-2 mb-md-3 text-center">Checkout</h1>
    <p class="qi-checkout-steps text-center">
      <span class="is-current">1 Information</span>
      <span aria-hidden="true"> — </span>
      <span>2 Shipping</span>
      <span aria-hidden="true"> — </span>
      <span>3 Payment</span>
    </p>
    <?php if ($result !== null && !$result['ok']): ?>
      <div class="alert alert-danger" role="alert"><?php echo checkoutEscape($result['error'] ?? 'Checkout could not be completed.'); ?></div>
    <?php endif; ?>

    <?php if ($addresses === []): ?>
      <section class="border border-charcoal-10 p-3 p-md-4 mb-4">
        <h2 class="font-serif fs-4">Add your delivery address</h2>
        <form method="post" class="row g-3" data-location-form>
          <input type="hidden" name="action" value="create_checkout_address">
          <input type="hidden" name="csrf_token" value="<?php echo checkoutEscape($csrf); ?>">
          <div class="col-12 col-md-6"><label class="form-label" for="recipient-name">Recipient</label><input class="form-control" id="recipient-name" name="recipient_name" required maxlength="120"></div>
          <div class="col-12 col-md-6"><label class="form-label" for="phone">Phone</label><input class="form-control" id="phone" name="phone" required maxlength="30"></div>
          <div class="col-12 col-md-4"><label class="form-label" for="province-code">Province / City</label><select class="form-select" id="province-code" name="province_code" required><option value="">Choose Province/City</option></select></div>
          <div class="col-12 col-md-4"><label class="form-label" for="district-code">District</label><select class="form-select" id="district-code" name="district_code" required disabled><option value="">Choose District</option></select></div>
          <div class="col-12 col-md-4"><label class="form-label" for="ward-code">Ward / Commune</label><select class="form-select" id="ward-code" name="ward_code" required disabled><option value="">Choose Ward/Commune</option></select></div>
          <div class="col-12 col-md-9"><label class="form-label" for="address-line">Street address</label><input class="form-control" id="address-line" name="address_line" required maxlength="255"></div>
          <div class="col-12 col-md-3"><label class="form-label" for="postal-code">Postal code</label><input class="form-control" id="postal-code" name="postal_code" maxlength="20"></div>
          <div class="col-12"><p data-location-error hidden class="text-danger">Unable to load Vietnam address data.</p><button class="btn btn-dark w-100 w-md-auto" type="submit">Save address</button></div>
        </form>
      </section>
    <?php endif; ?>

    <form id="checkoutForm" method="post" class="row g-3 g-lg-4">
      <input type="hidden" name="action" value="place_order">
      <input type="hidden" name="csrf_token" value="<?php echo checkoutEscape($csrf); ?>">
      <input type="hidden" name="checkout_token" value="<?php echo checkoutEscape($checkoutToken); ?>">
      <input type="hidden" name="cart_payload" id="cartPayload" value="[]">
      <div class="checkout-main-col col-12 col-lg-8 d-flex flex-column gap-3 gap-md-4">
        <section class="border border-charcoal-10 p-3 p-md-4">
          <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 align-items-sm-center">
            <h2 class="font-serif fs-4 mb-0">Delivery address</h2>
            <a href="profile.php?tab=addresses">Manage / add addresses</a>
          </div>
          <?php if ($addresses === []): ?><p class="text-muted mb-0 mt-2">Save your first address above to continue.</p><?php endif; ?>
          <?php foreach ($addresses as $address): ?>
            <label class="checkout-choice d-block border p-3 mt-2">
              <input type="radio" name="address_id" value="<?php echo (int) $address['id']; ?>" <?php echo (int) $address['id'] === $selectedAddressId ? 'checked' : ''; ?> required>
              <span>
                <strong><?php echo checkoutEscape($address['recipient_name']); ?></strong> · <?php echo checkoutEscape($address['phone']); ?><br>
                <?php echo checkoutEscape($address['address_line']); ?>, <?php echo checkoutEscape($address['ward_name']); ?>, <?php echo checkoutEscape($address['district_name']); ?>, <?php echo checkoutEscape($address['province_name']); ?>
                <?php if ((int) $address['is_default'] === 1): ?><span class="badge text-bg-dark">Default</span><?php endif; ?>
              </span>
            </label>
          <?php endforeach; ?>
        </section>
        <section class="border border-charcoal-10 p-3 p-md-4">
          <h2 class="font-serif fs-4">Shipping</h2>
          <?php foreach ($shippingMethods as $index => $method): ?>
            <label class="checkout-choice border p-3 mt-2">
              <input type="radio" name="shipping_code" value="<?php echo checkoutEscape($method['code']); ?>" <?php echo $index === 0 ? 'checked' : ''; ?> required>
              <span><?php echo checkoutEscape($method['name']); ?> (<?php echo (int) $method['estimated_days_min']; ?>–<?php echo (int) $method['estimated_days_max']; ?> days)</span>
              <span class="checkout-choice-meta" data-shipping-fee="<?php echo checkoutEscape($method['code']); ?>">Loading…</span>
            </label>
          <?php endforeach; ?>
        </section>
        <section class="border border-charcoal-10 p-3 p-md-4">
          <h2 class="font-serif fs-4">Payment</h2>
          <label class="checkout-choice d-block border p-3"><input type="radio" name="payment_method" value="cod" checked required> <span>Cash on delivery</span></label>
          <label class="checkout-choice d-block border p-3 mt-2"><input type="radio" name="payment_method" value="bank_transfer" required> <span>Bank transfer</span></label>
        </section>
      </div>
      <aside class="checkout-summary-col col-12 col-lg-4">
        <div class="checkout-order-summary qi-checkout-summary sticky-top">
          <h2 class="font-serif fs-4 text-charcoal mb-0">Your order</h2>
          <div id="checkoutSummaryList" class="d-flex flex-column gap-3 my-3 text-charcoal"><p class="mb-0">Loading secure prices…</p></div>
          <label for="promotionCode" class="form-label">Promotion code</label>
          <div class="input-group mb-3">
            <input id="promotionCode" name="promotion_code" class="form-control rounded-0" autocomplete="off">
            <button id="applyPromotion" class="btn btn-outline-dark rounded-0" type="button">Apply</button>
          </div>
          <p id="checkoutError" class="text-danger" role="alert" hidden></p>
          <dl class="mb-3 text-charcoal">
            <div class="d-flex justify-content-between gap-2"><dt>Subtotal</dt><dd id="summarySubtotal" class="mb-0">Loading…</dd></div>
            <div class="d-flex justify-content-between gap-2"><dt>Discount</dt><dd id="summaryDiscount" class="mb-0">Loading…</dd></div>
            <div class="d-flex justify-content-between gap-2"><dt>Shipping</dt><dd id="summaryShipping" class="mb-0">Loading…</dd></div>
            <div class="d-flex justify-content-between gap-2"><dt>Tax</dt><dd id="summaryTax" class="mb-0">Loading…</dd></div>
            <div class="d-flex justify-content-between gap-2 fs-5 fw-semibold"><dt>Total</dt><dd id="summaryTotal" class="mb-0">Loading…</dd></div>
          </dl>
          <button id="placeOrderButton" class="btn-premium w-100" type="submit" disabled>Place order</button>
          <p class="qi-checkout-note mb-0">Secure payment · Easy returns within 14 days</p>
        </div>
      </aside>
    </form>
  </div>
</main>
<script>window.LUMENORA_CHECKOUT=<?php echo json_encode(['csrfToken' => $csrf, 'locationsUrl' => 'assets/data/vn-locations.json'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;</script>
<script src="js/checkout.js"></script>
<?php require_once __DIR__ . '/footer.php'; ?>
