<?php
declare(strict_types=1);

function assertProfileUi(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$profile = (string) file_get_contents(__DIR__ . '/../profile.php');
$css = (string) file_get_contents(__DIR__ . '/../css/custom.css');

assertProfileUi(
    str_contains($profile, "['overview', 'profile', 'addresses', 'orders']"),
    'Profile must expose the Overview tab.'
);
assertProfileUi(str_contains($profile, 'Account overview'), 'Profile must render the Overview heading.');
assertProfileUi(str_contains($profile, 'ORDER STATUS'), 'Overview must expose each order status.');
assertProfileUi(str_contains($profile, 'profile-order-row'), 'Order history must expose responsive order rows.');
assertProfileUi(str_contains($css, '.profile-page .profile-layout'), 'Profile layout styles are missing.');
assertProfileUi(str_contains($css, '.profile-page .profile-overview-grid'), 'Overview grid styles are missing.');
assertProfileUi(str_contains($css, '@media (max-width: 767.98px)'), 'Profile mobile rules are missing.');

echo "PASS My Profile UI contract\n";
