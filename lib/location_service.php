<?php
declare(strict_types=1);

function loadVietnamLocations(string $jsonPath): array
{
    $json = file_get_contents($jsonPath);
    if ($json === false) {
        throw new RuntimeException('Vietnam location data is unavailable.');
    }

    $locations = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($locations)) {
        throw new RuntimeException('Vietnam location data is invalid.');
    }

    return $locations;
}

function resolveVietnamLocation(
    string $jsonPath,
    string $provinceCode,
    string $districtCode,
    string $wardCode
): ?array {
    foreach (loadVietnamLocations($jsonPath) as $province) {
        if ((string) ($province['code'] ?? '') !== $provinceCode) {
            continue;
        }

        foreach (($province['districts'] ?? []) as $district) {
            if ((string) ($district['code'] ?? '') !== $districtCode) {
                continue;
            }

            foreach (($district['wards'] ?? []) as $ward) {
                if ((string) ($ward['code'] ?? '') !== $wardCode) {
                    continue;
                }

                return [
                    'province_code' => $provinceCode,
                    'province_name' => (string) $province['name'],
                    'district_code' => $districtCode,
                    'district_name' => (string) $district['name'],
                    'ward_code' => $wardCode,
                    'ward_name' => (string) $ward['name'],
                ];
            }
        }
    }

    return null;
}
