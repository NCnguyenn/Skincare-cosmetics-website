## Task 1: Create Shop Contract Test

**Purpose:** Tao test that bai truoc, sau do dung no lam checklist cho cac phase sau.

**File:** `scripts/test_shop_full_edit.php`

- [ ] Create `scripts/test_shop_full_edit.php` with checks for these strings:

```php
<?php
$root = dirname(__DIR__);
$files = [
    'shop' => $root . '/shop.php',
    'card' => $root . '/partials/product-card.php',
    'css' => $root . '/css/custom.css',
    'js' => $root . '/js/main.js',
    'products' => $root . '/products.json',
];

foreach ($files as $label => $path) {
    if (!is_file($path)) {
        fwrite(STDERR, "FAIL missing $label: $path\n");
        exit(1);
    }
}

function mustContain($content, $needle, $label) {
    if (strpos($content, $needle) === false) {
        fwrite(STDERR, "FAIL $label missing: $needle\n");
        exit(1);
    }
}

function mustNotContain($content, $needle, $label) {
    if (strpos($content, $needle) !== false) {
        fwrite(STDERR, "FAIL $label should not contain: $needle\n");
        exit(1);
    }
}

$shop = file_get_contents($files['shop']);
$card = file_get_contents($files['card']);
$css = file_get_contents($files['css']);
$js = file_get_contents($files['js']);
$products = json_decode(file_get_contents($files['products']), true);

if (!is_array($products) || count($products) < 12) {
    fwrite(STDERR, "FAIL products.json should contain a useful catalog\n");
    exit(1);
}

foreach (['Skincare', 'Bodycare', 'Suncare'] as $category) {
    $count = 0;
    foreach ($products as $product) {
        if (($product['category'] ?? '') === $category) {
            $count++;
        }
    }
    if ($count < 1) {
        fwrite(STDERR, "FAIL category has no products: $category\n");
        exit(1);
    }
}

foreach ([
    'qam-shop',
    'qam-shop-hero',
    'The Full Edit',
    'qam-shop-filter-bar',
    'qam-shop-chapter',
    'qam-shop-grid',
    'qam-feature-card',
    'qam-quick-view',
    'buildShopUrl',
    'groupProductsByChapter',
] as $needle) {
    mustContain($shop, $needle, 'shop.php');
}

foreach ([
    'data-action="add-cart"',
    'data-action="toggle-wish"',
    'qam-product-badges',
    'qam-quick-view-trigger',
    '$productCardVariant',
] as $needle) {
    mustContain($card, $needle, 'product-card.php');
}

foreach ([
    '.qam-shop',
    '.qam-shop-hero',
    '.qam-shop-filter-bar',
    '.qam-filter-drawer',
    '.qam-shop-chapter',
    '.qam-feature-card',
    '.qam-quick-view',
    '.back-to-top-btn',
] as $needle) {
    mustContain($css, $needle, 'custom.css');
}

foreach ([
    'initShopMagazine',
    'qam-quick-view-trigger',
    'qam-filter-drawer',
    'Escape',
] as $needle) {
    mustContain($js, $needle, 'main.js');
}

mustNotContain($shop, '<main class="qam-shop"', 'shop.php');

echo "PASS shop full edit contract\n";
```

- [ ] Run the test before implementation:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe scripts\test_shop_full_edit.php
```

Expected: `FAIL` because the current Shop does not yet include the new magazine contract.

---
