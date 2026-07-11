<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/location_service.php';

$fixture = __DIR__ . '/fixtures/vn-locations.json';
$resolved = resolveVietnamLocation($fixture, '79', '760', '26740');
if ($resolved !== [
    'province_code' => '79',
    'province_name' => 'Thành phố Hồ Chí Minh',
    'district_code' => '760',
    'district_name' => 'Quận 1',
    'ward_code' => '26740',
    'ward_name' => 'Phường Bến Nghé',
]) {
    fwrite(STDERR, "FAIL: valid location branch was not resolved\n");
    exit(1);
}
if (resolveVietnamLocation($fixture, '79', '001', '26740') !== null) {
    fwrite(STDERR, "FAIL: cross-province district must be rejected\n");
    exit(1);
}
if (resolveVietnamLocation($fixture, '00', '760', '26740') !== null) {
    fwrite(STDERR, "FAIL: unknown province must be rejected\n");
    exit(1);
}
if (resolveVietnamLocation($fixture, '79', '760', '00000') !== null) {
    fwrite(STDERR, "FAIL: unknown ward must be rejected\n");
    exit(1);
}
if (resolveVietnamLocation($fixture, '79', '761', '26740') !== null) {
    fwrite(STDERR, "FAIL: ward from another district must be rejected\n");
    exit(1);
}
echo "PASS: Vietnam location resolver\n";
