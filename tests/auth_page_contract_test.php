<?php
declare(strict_types=1);

function failPageTest(string $message): never {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function assertPageContains(string $path, string $expected): void {
    if (!file_exists($path)) {
        failPageTest(basename($path) . ' must exist.');
    }
    $contents = file_get_contents($path);
    if ($contents === false || !str_contains($contents, $expected)) {
        failPageTest(basename($path) . " must contain {$expected}.");
    }
}

$root = dirname(__DIR__);

assertPageContains($root . '/register.php', 'registerUser(');
assertPageContains($root . '/register.php', 'profile-setup.php');
assertPageContains($root . '/register.php', 'csrf_token');
assertPageContains($root . '/register.php', 'data-auth-form="register"');
assertPageContains($root . '/register.php', 'js/auth-validation.js');
assertPageContains($root . '/login.php', 'authenticateUser(');
assertPageContains($root . '/login.php', 'profile_completed');
assertPageContains($root . '/login.php', 'data-auth-form="login"');
assertPageContains($root . '/login.php', 'js/auth-validation.js');
assertPageContains($root . '/logout.php', 'logoutUser()');
assertPageContains($root . '/profile-setup.php', 'completeUserProfile(');
assertPageContains($root . '/profile.php', 'findUserById(');
assertPageContains($root . '/profile.php', "value=\"update_profile\"");
assertPageContains($root . '/profile.php', "value=\"create_address\"");
assertPageContains($root . '/profile.php', "value=\"update_address\"");
assertPageContains($root . '/profile.php', "value=\"delete_address\"");
assertPageContains($root . '/profile.php', "value=\"set_default_address\"");
assertPageContains($root . '/profile.php', 'Mặc định');
assertPageContains($root . '/profile.php', 'Địa chỉ phụ');
assertPageContains($root . '/profile.php', 'js/profile-addresses.js');
assertPageContains($root . '/profile.php', 'id="postal-code" name="postal_code" type="text" maxlength="20"');
assertPageContains($root . '/profile.php', 'readonly');
if (str_contains(file_get_contents($root . '/profile.php'), 'under development')) {
    failPageTest('Address UI must be implemented.');
}
assertPageContains($root . '/header.php', 'findUserById(');
assertPageContains($root . '/header.php', "redirectTo('profile-setup.php')");

assertPageContains($root . '/checkout-api.php', 'quoteCheckout(');
assertPageContains($root . '/checkout-api.php', 'verifyCsrfToken(');
assertPageContains($root . '/js/checkout.js', 'quotedCartSnapshot');
assertPageContains($root . '/js/checkout.js', 'cartPayload.value = JSON.stringify(quotedCartSnapshot)');
assertPageContains($root . '/checkout.php', 'requireAuthenticatedUser()');
assertPageContains($root . '/checkout.php', 'createUserAddress(');
assertPageContains($root . '/checkout.php', 'placeOrder(');
assertPageContains($root . '/checkout.php', 'name="checkout_token"');
assertPageContains($root . '/checkout.php', 'name="cart_payload"');
assertPageContains($root . '/checkout.php', 'js/checkout.js');
assertPageContains($root . '/checkout.php', 'assets/data/vn-locations.json');
assertPageContains($root . '/checkout.php', 'bank_transfer');
assertPageContains($root . '/order-success.php', 'findUserOrder(');
assertPageContains($root . '/order-success.php', 'window.LUMENORA_ORDER_PLACED = true');
assertPageContains($root . '/order-detail.php', 'findUserOrder(');
assertPageContains($root . '/profile.php', "'orders'");
assertPageContains($root . '/profile.php', 'listUserOrders(');
assertPageContains($root . '/profile.php', 'order-detail.php?order=');

foreach (['order-success.php', 'order-detail.php'] as $orderPage) {
    $orderPageContents = file_get_contents($root . '/' . $orderPage);
    if ($orderPageContents !== false && preg_match('/\b(?:FROM|JOIN)\s+orders\b/i', $orderPageContents)) {
        failPageTest("{$orderPage} must use findUserOrder() instead of querying orders directly.");
    }
}

$checkoutContents = file_get_contents($root . '/checkout.php');
foreach ([
    'item.price * item.quantity',
    "window.location.href = 'index.php'",
    'card_number',
    'card-number',
    "document.getElementById('checkoutForm').addEventListener('submit', (e) =>",
] as $forbiddenCheckoutContract) {
    if ($checkoutContents !== false && str_contains($checkoutContents, $forbiddenCheckoutContract)) {
        failPageTest("checkout.php must not contain {$forbiddenCheckoutContract}.");
    }
}

$checkoutScript = file_get_contents($root . '/js/checkout.js');
if ($checkoutScript !== false && preg_match('/addEventListener\(\s*[\'\"]submit[\'\"][\s\S]*?readCheckoutCart\(\)/', $checkoutScript)) {
    failPageTest('checkout.js must not replace the quoted cart snapshot during submit.');
}

echo "PASS: auth page contract\n";
