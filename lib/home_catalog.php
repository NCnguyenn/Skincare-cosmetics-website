<?php

function ecHomeProductHasImage(array $product, ?string $projectRoot = null): bool {
    $rawImage = trim((string) ($product['image'] ?? ''));
    if ($rawImage === '') {
        return false;
    }

    $root = $projectRoot ?? dirname(__DIR__);
    $imagePath = rawurldecode((string) (parse_url($rawImage, PHP_URL_PATH) ?? ''));
    return is_file(rtrim($root, '/\\') . '/' . ltrim(str_replace('\\', '/', $imagePath), '/'));
}

function ecHomeUniqueProducts(array $products, int $limit, array $excludedIds = []): array {
    $selected = [];
    $seen = array_fill_keys(array_map('strval', $excludedIds), true);

    foreach ($products as $product) {
        $id = trim((string) ($product['id'] ?? ''));
        if ($id === '' || isset($seen[$id])) {
            continue;
        }

        $seen[$id] = true;
        $selected[] = $product;
        if (count($selected) >= $limit) {
            break;
        }
    }

    return $selected;
}

function ecHomeSelectBestSellers(
    array $products,
    int $limit,
    array $excludedIds = [],
    ?string $projectRoot = null
): array {
    $eligible = array_values(array_filter($products, static function (array $product) use ($projectRoot): bool {
        return ($product['tag']['code'] ?? null) === 'BEST_SELLER'
            && ecHomeProductHasImage($product, $projectRoot);
    }));

    $selected = ecHomeUniqueProducts($eligible, $limit, $excludedIds);

    // Pad to full grid with other image-ready products when fewer best sellers exist.
    if (count($selected) < $limit) {
        $usedIds = array_merge(
            array_map('strval', $excludedIds),
            array_map('strval', array_column($selected, 'id'))
        );
        $fallback = array_values(array_filter($products, static function (array $product) use ($projectRoot): bool {
            return ecHomeProductHasImage($product, $projectRoot);
        }));
        $pad = ecHomeUniqueProducts($fallback, $limit - count($selected), $usedIds);
        $selected = array_merge($selected, $pad);
    }

    return $selected;
}

function ecHomeCatalogBrands(array $products): array {
    $brands = [];

    foreach ($products as $product) {
        $label = trim((string) ($product['brand'] ?? ''));
        if ($label === '') {
            continue;
        }
        $key = strtolower($label);
        $brands[$key] = ['key' => $key, 'label' => $label];
    }

    uasort($brands, static fn (array $a, array $b): int => strcasecmp($a['label'], $b['label']));
    return array_values($brands);
}

function ecHomeBrandOptions(array $products): array {
    $brands = [];

    foreach ($products as $product) {
        $label = trim((string) ($product['brand'] ?? ''));
        if ($label === '') {
            continue;
        }

        $key = strtolower($label);
        if (!isset($brands[$key])) {
            $brands[$key] = $label;
        }
    }

    uksort($brands, static fn (string $a, string $b): int => strcasecmp($a, $b));
    return $brands;
}

function ecHomeSeasonalProducts(array $products, int $limit, array $excludedIds = []): array {
    $eligible = array_values(array_filter($products, static function (array $product): bool {
        $haystack = strtolower(implode(' ', [
            (string) ($product['category'] ?? ''),
            (string) ($product['type'] ?? ''),
            (string) ($product['name'] ?? ''),
            (string) ($product['description'] ?? ''),
        ]));

        return str_contains($haystack, 'sun')
            || str_contains($haystack, 'spf')
            || str_contains($haystack, 'hydrat');
    }));

    return ecHomeUniqueProducts($eligible, $limit, $excludedIds);
}

function ecHomeRitualProducts(array $products, int $limit, array $excludedIds = [], ?string $projectRoot = null): array {
    $ritualTerms = ['cleanser', 'cleansing', 'serum', 'essence', 'toner', 'cream', 'moistur', 'oil', 'spf', 'sunscreen', 'mask', 'balm', 'treatment'];
    $eligible = array_values(array_filter($products, static function (array $product) use ($ritualTerms, $projectRoot): bool {
        if (!ecHomeProductHasImage($product, $projectRoot)) {
            return false;
        }

        $haystack = strtolower(implode(' ', [
            (string) ($product['category'] ?? ''),
            (string) ($product['type'] ?? ''),
            (string) ($product['name'] ?? ''),
            (string) ($product['description'] ?? ''),
        ]));

        foreach ($ritualTerms as $term) {
            if (str_contains($haystack, $term)) {
                return true;
            }
        }

        return false;
    }));

    return ecHomeUniqueProducts($eligible, $limit, $excludedIds);
}

function ecHomeRecommendedProducts(array $products, int $limit = 8, ?string $projectRoot = null): array {
    $imageReady = array_values(array_filter(
        $products,
        static fn (array $product): bool => ecHomeProductHasImage($product, $projectRoot)
    ));

    $bestSellers = array_values(array_filter(
        $imageReady,
        static fn (array $product): bool => ($product['tag']['code'] ?? null) === 'BEST_SELLER'
    ));
    $skincare = array_values(array_filter(
        $imageReady,
        static fn (array $product): bool => strcasecmp((string) ($product['category'] ?? ''), 'Skincare') === 0
    ));

    return ecHomeUniqueProducts(array_merge($bestSellers, $skincare, $imageReady), $limit);
}

function ecHomeNewEditProducts(
    array $products,
    int $limit = 8,
    array $excludedIds = [],
    ?string $projectRoot = null
): array {
    $imageReady = array_values(array_filter(
        $products,
        static fn (array $product): bool => ecHomeProductHasImage($product, $projectRoot)
    ));
    $newProducts = array_values(array_filter(
        $imageReady,
        static fn (array $product): bool => ($product['tag']['code'] ?? null) === 'NEW'
    ));
    $treatments = array_values(array_filter($imageReady, static function (array $product): bool {
        $haystack = strtolower(implode(' ', [
            (string) ($product['category'] ?? ''),
            (string) ($product['type'] ?? ''),
            (string) ($product['name'] ?? ''),
        ]));

        return str_contains($haystack, 'skincare')
            || str_contains($haystack, 'serum')
            || str_contains($haystack, 'toner')
            || str_contains($haystack, 'treatment');
    }));

    return ecHomeUniqueProducts(
        array_merge($newProducts, $treatments, $imageReady),
        $limit,
        $excludedIds
    );
}

function ecHomeExcerpt($value, int $limit = 250): string {
    $copy = trim(preg_replace('/\s+/u', ' ', (string) $value) ?? '');
    if (mb_strlen($copy, 'UTF-8') <= $limit) {
        return $copy;
    }

    $excerpt = mb_substr($copy, 0, $limit, 'UTF-8');
    $lastSpace = mb_strrpos($excerpt, ' ', 0, 'UTF-8');
    if ($lastSpace !== false) {
        $excerpt = mb_substr($excerpt, 0, $lastSpace, 'UTF-8');
    }

    return rtrim($excerpt, ".,;: ") . '...';
}
