## Task 3: Build The Editorial Shop Markup

**Purpose:** Replace the old sidebar + basic grid layout with the magazine reading structure.

**File:** `shop.php`

- [ ] Add outer wrapper:

```html
<div class="qam-shop" data-shop-magazine>
```

- [ ] Add breadcrumb above hero:

```text
Home / Shop
Home / Shop / Skincare
```

When a single category is active, show that category in breadcrumb.

- [ ] Add hero section:

```html
<section class="qam-shop-hero" aria-labelledby="qam-shop-title">
```

Hero content:

```text
Kicker: Lumenora / The Full Edit
H1: The Full Edit
Lead: Every formula, every texture, arranged like a quiet magazine shelf.
Metadata: Collection / Full Shelf / {product_count} Products
Image: images/Editorial/quiet-cover.png
```

- [ ] Add sticky filter bar after hero:

```html
<section class="qam-shop-filter-bar" aria-label="Shop filters">
```

Desktop controls:

```text
Category tabs: All, Skincare, Bodycare, Suncare
Sort select: Best Sellers, Price Low, Price High, New Arrivals, Top Rated
Filters button: opens drawer
```

Mobile controls:

```text
Category tabs horizontal scroll
Sort button or select
Filter button opens bottom sheet
```

- [ ] Add active filter tags below sticky bar:

```text
Category: Skincare
Formula: Toners
Under: $50
Search: toner
```

Each tag links to the same Shop URL with that filter removed.

- [ ] Render chapters:

```php
foreach ($chapteredProducts as $chapterName => $chapterProducts) {
    // render divider, grid, cards
}
```

Each chapter has:

```text
Kicker: Chapter 01 / Skincare
Heading: Skincare
Copy: Where gentle precision meets daily ritual.
Count: {n} formulas
```

- [ ] Empty state:

```text
No formulas matched this edit.
Try clearing one filter or returning to The Full Edit.
```

CTA: `Reset Filters`

---
