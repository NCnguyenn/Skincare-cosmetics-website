## Task 2: Rebuild Shop State Without Changing Data Layer

**Purpose:** Clean up `shop.php` state so the new UI can render category chapters and filters without breaking old links.

**File:** `shop.php`

- [ ] Keep:

```php
require_once 'db.php';
require_once 'header.php';
```

- [ ] Define option arrays near the top of `shop.php`:

```php
$categoryOptions = [
    'skincare' => 'Skincare',
    'bodycare' => 'Bodycare',
    'suncare' => 'Suncare',
];

$typeOptions = [
    'cleansers' => 'Cleansers',
    'toners' => 'Toners',
    'serums' => 'Serums',
    'moisturizers' => 'Moisturizers',
    'masks' => 'Masks',
    'sunscreens' => 'Sunscreens',
];

$chapterCopy = [
    'Skincare' => 'Where gentle precision meets daily ritual.',
    'Bodycare' => 'Texture, scent, and skin-softening comfort beyond the face.',
    'Suncare' => 'Light made wearable, polished, and quietly protective.',
];
```

- [ ] Add helper `normalizeShopValues($value, array $allowedKeys): array`.
- [ ] Add helper `buildShopUrl(array $overrides = [], array $remove = []): string`.
- [ ] Add helper `groupProductsByChapter(array $products): array`.
- [ ] Preserve legacy single params by mapping:

```text
category -> categories[]
type -> types[]
skinType -> skinTypes[]
```

- [ ] Filter order:

```text
category -> type -> skinType compatibility -> maxPrice -> search -> sort
```

- [ ] Sorting behavior:

```text
best: existing product order
price_low: ascending price
price_high: descending price
new: isNewArrival first
rating: highest rating first
```

- [ ] Run:

```powershell
D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -l shop.php
```

Expected: no syntax errors.

---
