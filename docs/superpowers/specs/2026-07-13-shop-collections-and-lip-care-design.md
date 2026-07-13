# Shop collections, product-sale, and Lip Care design

## Purpose

Make Shop All easier to browse without diluting Lumenora's skincare-first identity. The first visible control selects a collection; the second selects a top-level category; sorting remains independent. Add a populated Lip Care category only after creating three complete Lip Care products.

## Information architecture

The desktop and mobile Shop filter bar uses two horizontal, scrollable rows before the existing advanced-filter drawer:

1. **Collection row:** `All`, `Best Sellers`, `On Sale`, `New Arrivals`.
2. **Category row:** `All Categories`, `Skincare`, `Suncare`, `Bodycare`. `Lip Care` appears only when the three Lip Care products are active.

`All` is the default collection and `All Categories` is the default category. The collection and category filters combine by intersection. For example, choosing `Best Sellers` and `Suncare` shows only best-selling suncare products. The existing drawer remains the home for multi-select categories, formula types, compatible skin types, price, and search.

The dropdown in the supplied image becomes a sorting-only control with: `Featured`, `Price: Low to High`, `Price: High to Low`, `Newest`, and `Top Rated`. It no longer uses labels such as Best Sellers or New Arrivals, because those are collections rather than sort orders.

## Query contract and filtering

Shop receives a validated `collection` query parameter:

| Value | Meaning |
| --- | --- |
| `all` or absent | All active products |
| `best` | `is_best_seller = 1` |
| `sale` | A currently active product-level sale exists |
| `new` | `is_new_arrival = 1` |

Links preserve compatible existing query parameters. Invalid values normalize to `all`; the legacy `sort=best` continues to load safely and normalizes to the new `featured` sort. Collection selection is included in active-filter tags and Clear All returns to `collection=all` with no other filters.

## Product sales: source of truth

The existing `promotions` table contains cart-wide coupon codes (`GLOW10`, `WELCOME5`, `FREESHIP`) and has no product relationship. It cannot truthfully power a product-level On Sale collection: an active global coupon would otherwise mark every product as being on sale.

Add a product-specific `product_sales` table in a new additive migration. Each row contains `product_id`, `sale_price`, `starts_at`, `ends_at`, `is_active`, timestamps, and a unique product relationship. A sale is active only when it is active, its window includes the database time, and `sale_price` is lower than the regular product price. Seed a small active demo sale edit using this table, not hard-coded PHP IDs.

The data layer exposes regular price, active sale price, and an `onSale` boolean. Shop cards and product pages show a sale price plus the struck-through regular price only while the sale is active. Checkout quote/order logic must use the active product sale price as the canonical item unit price, then apply an eligible cart coupon separately; client-submitted prices remain ignored. Expired or inactive sales never appear in On Sale and cannot affect persisted order totals.

## Catalog taxonomy

Lumenora remains skincare-first. Do not introduce Makeup or Tools. Keep the existing top-level categories through the filter work. The next catalog pack creates a fourth category, **Lip Care**, only alongside three complete active products and their local galleries:

1. A daily lip balm.
2. A restorative lip mask.
3. A tinted lip treatment or lip SPF.

Each product receives the existing full catalog contract: brand, category, type, skin/product detail, stock, price, ratings/reviews, benefits, directions, three local images, and a re-runnable SQL seed. The Lip Care tab is generated from active catalog categories, so it cannot appear empty.

Expand formula types gradually and only when catalog records use them. The approved next types are `Essences`, `Exfoliants`, `Eye Care`, and `Spot Care`; they remain hidden from the UI until an active product belongs to each type.

## UI behavior and accessibility

- Collection and category controls use real links with visible selected state, `aria-current="page"`, and keyboard focus styles.
- The rows scroll horizontally on narrow viewports; neither wraps into an oversized filter bar.
- Product-count metadata and empty-state copy update after every collection/category combination.
- Sale badges and previous-price text are textual, not color-only signals.
- The existing Filter button, search, advanced filters, quick view, wishlist, and add-to-cart controls preserve their behavior.

## Tests and verification

Add tests before implementation for collection query normalization, filtering intersections, active/expired sale state, sort separation, and canonical checkout pricing during an active sale. Update existing checkout/order expectations only where sale price intentionally changes a fixture. Add HTTP-level Shop checks for `collection=best`, `collection=sale`, and `collection=new`; verify no inactive/expired sale product is returned by the sale collection.

Manually verify desktop and mobile filter rows, all collection/category intersections, sale cards and detail pricing, cart/checkout totals, expired sale behavior, and the populated Lip Care category. Run the existing PHP regression suite, PHP lint, JavaScript syntax checks, `git diff --check`, and visual screenshots at desktop and mobile widths.

## Delivery order

1. Product-sale schema/data layer and canonical pricing tests.
2. Collection query contract and B-layout Shop controls.
3. Sale UI, API/HTTP coverage, and visual acceptance.
4. Lip Care catalog seed/images and dynamic category visibility.

No unrelated redesign is included. This is a focused Shop All usability upgrade plus the minimum catalog expansion required to make the new category meaningful.
