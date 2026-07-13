<?php
declare(strict_types=1);

function failSummerEvent(string $message): never
{
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function assertSummerEvent(bool $condition, string $message): void
{
    if (!$condition) {
        failSummerEvent($message);
    }
}

$index = file_get_contents(__DIR__ . '/../index.php');
$css = file_get_contents(__DIR__ . '/../css/custom.css');
require_once __DIR__ . '/../db.php';

assertSummerEvent($index !== false, 'Home template must be readable.');
assertSummerEvent($css !== false, 'Home stylesheet must be readable.');

foreach ([
    'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics',
    'Invisible-Shield-Daily-UV-Sunscreen-SPF-50',
    'Tone-Up-Glow-Sunscreen-SPF-45',
] as $productId) {
    assertSummerEvent(
        str_contains($index, $productId),
        "Summer event must feature {$productId}."
    );
}

assertSummerEvent(
    str_contains($index, "'Tone-Up-Glow-Sunscreen-SPF-45'")
        && str_contains($index, 'qam-suncare-product-drg')
        && !str_contains($index, 'qam-suncare-product-nidhii'),
    'Dr.G must remain in the visual sunscreen introduction while Nidhii is represented by its sale card rather than a low-fidelity hero crop.'
);

assertSummerEvent(
    str_contains($index, "\$basePrice = (float) (\$product['originalPrice'] ?? \$product['price'] ?? 0);")
        && str_contains($index, "number_format(\$saleOriginalPrice, 2)"),
    'The event discount must use the regular catalog price rather than stack on an active sale price.'
);

assertSummerEvent(
    str_contains($index, 'Daily sun care.')
        && str_contains($index, 'Up to 20% off')
        && str_contains($index, 'Selected sunscreens')
        && str_contains($index, 'Shop the event')
        && str_contains($index, 'Selected products only.')
        && str_contains($index, 'Three sunscreen finishes for every summer day')
        && !str_contains($index, 'Chống nắng mỗi ngày')
        && !str_contains($index, 'Giảm đến 20% kem chống nắng')
        && str_contains($index, 'qam-suncare-event'),
    'Home must expose English sunscreen event copy and the event hook.'
);

assertSummerEvent(
    str_contains($index, 'qam-suncare-card')
        && str_contains($index, 'qamHasPurchasablePrice')
        && str_contains($index, 'View product'),
    'Event cards must stay quiet and refuse purchase actions when catalog price is invalid.'
);

assertSummerEvent(
    !str_contains($index, 'summer-sale-banner.webp')
        && !str_contains($index, 'summer-sale-banner.png'),
    'Home must not use the retired generic summer sale banner.'
);

assertSummerEvent(
    str_contains($css, '.qam-suncare-event')
        && str_contains($css, '.qam-suncare-event-stage')
        && str_contains($css, 'summer-suncare-event-background.png')
        && str_contains($css, '.qam-suncare-swatch')
        && str_contains($css, '.qam-suncare-card'),
    'Summer event requires its dedicated responsive visual treatment.'
);

assertSummerEvent(
    str_contains($css, 'mask-image: radial-gradient')
        && str_contains($css, 'mix-blend-mode: normal'),
    'Hero product photos must use an edge-softening mask rather than visible rectangular backgrounds.'
);

$saleProducts = getProductsByIds([
    'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics',
    'Invisible-Shield-Daily-UV-Sunscreen-SPF-50',
    'Tone-Up-Glow-Sunscreen-SPF-45',
]);
$salePrices = [];
$originalPrices = [];
foreach ($saleProducts as $product) {
    $salePrices[$product['id']] = (float) ($product['salePrice'] ?? 0);
    $originalPrices[$product['id']] = (float) ($product['originalPrice'] ?? $product['price'] ?? 0);
}

assertSummerEvent(
    ($salePrices['Beauty-of-Joseon-Relief-Sun-Rice-Probiotics'] ?? 0) === 14.4,
    'Beauty of Joseon must have the canonical 20% event sale price of $14.40.'
);
assertSummerEvent(
    ($salePrices['Invisible-Shield-Daily-UV-Sunscreen-SPF-50'] ?? 0) === 3.84,
    'Invisible Fluid must have the canonical 20% event sale price of $3.84.'
);
assertSummerEvent(
    ($originalPrices['Tone-Up-Glow-Sunscreen-SPF-45'] ?? -1) <= 0
        || (($salePrices['Tone-Up-Glow-Sunscreen-SPF-45'] ?? 0) > 0),
    'Tone-up product must not invent a sale price when catalog pricing is invalid.'
);

echo "PASS: summer suncare event contract is intact\n";
