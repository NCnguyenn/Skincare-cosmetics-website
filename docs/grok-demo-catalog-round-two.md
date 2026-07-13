# Grok CLI prompt — five-product demo catalog expansion

Copy the prompt below into Grok CLI only after it has been given the repository path. This task is additive: it preserves the original catalog and the first three-product demo pack, then adds five further products.

```text
You are continuing work in the existing PHP/MySQL e-commerce repository at D:\\laragon\\www\\Lumenora-demo-catalog.

Implement the SECOND demo catalog expansion: add exactly FIVE new third-party branded skincare products. The repository may already contain the first demo pack of three products. Preserve it completely. This task must add five more products only, resulting in a richer catalog without deleting, renaming, or changing prior demo or original products.

This is an INTERNAL VISUAL DEMO only. Product prices, stock, cached ratings, review counts, descriptions, and AI-generated images are realistic-looking demo content, not verified retailer or manufacturer data.

## Products to add

1. SKIN1004 — Madagascar Centella Ampoule, 100 ml
   - Category: Skincare
   - Type: Serums
   - Skin focus: sensitive, dehydrated, stressed-looking skin

2. ROUND LAB — 1025 Dokdo Toner, 200 ml
   - Category: Skincare
   - Type: Toners
   - Skin focus: normal, combination, dehydrated skin

3. PURITO SEOUL — Oat-in Calming Gel Cream, 100 ml
   - Category: Skincare
   - Type: Moisturizers
   - Skin focus: sensitive, combination, oily skin

4. I’m From — Mugwort Mask, 110 g
   - Category: Skincare
   - Type: Masks
   - Skin focus: combination, oily, congested-looking skin

5. Isntree — Hyaluronic Acid Watery Sun Gel SPF50+ PA++++, 50 ml
   - Category: Suncare
   - Type: Sunscreens
   - Skin focus: normal, dry, combination skin

## Strict scope

- Inspect the repository before changing anything.
- Read `database/migrations/002_catalog.sql`, all existing catalog seed files (especially the first demo-product seed if present), `db.php`, `shop.php`, `product.php`, `README.md`, and representative existing image folders.
- Do not modify or delete existing products, image records, migrations, checkout logic, authentication logic, or existing UI layout.
- Do not use destructive Git commands such as reset, checkout, clean, or force operations.
- Keep all current uncommitted user changes intact.
- Do not alter `db.php`, `shop.php`, or `product.php` unless inspection proves a small compatibility issue. No UI change should be necessary.

## Database implementation

Create a new, independent, re-runnable seed file:

`database/seeds/005_demo_branded_products_round_two.sql`

It must begin with `USE lumenora;` and follow the formatting conventions of `database/seeds/001_catalog.sql`.

### Brands

Insert or update these brands with stable slugs using `INSERT ... ON DUPLICATE KEY UPDATE`:

- SKIN1004 / `skin1004`
- ROUND LAB / `round-lab`
- PURITO SEOUL / `purito-seoul`
- I’m From / `im-from`
- Isntree / `isntree`

Reuse existing category and type rows by slug. Categories are `skincare` and `suncare`; types are `serums`, `toners`, `moisturizers`, `masks`, and `sunscreens`. Do not create duplicate categories or types.

### Product identity

Use exactly these stable demo identities:

| SKU | legacy_id | slug |
| --- | --- | --- |
| DEMO-SK-101 | SKIN1004-Madagascar-Centella-Ampoule | skin1004-madagascar-centella-ampoule |
| DEMO-SK-102 | Round-Lab-1025-Dokdo-Toner | round-lab-1025-dokdo-toner |
| DEMO-SK-103 | Purito-Seoul-Oat-in-Calming-Gel-Cream | purito-seoul-oat-in-calming-gel-cream |
| DEMO-SK-104 | Im-From-Mugwort-Mask | im-from-mugwort-mask |
| DEMO-SU-101 | Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50 | isntree-hyaluronic-acid-watery-sun-gel-spf50 |

Each `products` row must include every relevant existing field: `sku`, `legacy_id`, `slug`, `name`, foreign keys, `skin_type`, `price`, `stock_quantity`, `short_description`, `product_detail`, `benefits`, `how_to_use`, `rating_cached`, `review_count_cached`, merchandising flags, `published_at`, and active `status`.

Use these internally consistent demo values:

| Product | Price USD | Stock | Rating | Reviews | Best seller | New arrival |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| SKIN1004 Ampoule | 21.00 | 52 | 4.8 | 684 | 1 | 0 |
| ROUND LAB Toner | 23.50 | 41 | 4.7 | 328 | 0 | 1 |
| PURITO SEOUL Gel Cream | 20.00 | 35 | 4.6 | 245 | 0 | 1 |
| I’m From Mugwort Mask | 32.00 | 24 | 4.7 | 174 | 1 | 0 |
| Isntree Sun Gel | 24.00 | 47 | 4.8 | 531 | 1 | 1 |

Use `INSERT ... ON DUPLICATE KEY UPDATE` so re-running the seed updates these five records safely.

### Product copy

Write polished English copy in Lumenora’s calm, premium editorial tone.

For every product:

- `short_description`: one or two concise shopper-facing sentences.
- `product_detail`: newline-separated specifications with recommended skin types, target concerns, texture or finish, size, and routine position/practical notes.
- `benefits`: newline-separated hero ingredient and benefit bullets. This field displays under Lumenora’s “Ingredients” tab, so include recognizable hero ingredients but do not fabricate a complete official INCI list.
- `how_to_use`: clear order-of-routine directions. The sunscreen must include morning use and reapplication guidance. The wash-off mask must include a clear leave-on duration and rinse instruction.
- Use cautious phrases such as “helps support”, “designed to”, and “leaves skin feeling”. Avoid medical claims, clinical-study numbers, cure claims, guaranteed results, and before/after promises.

## Images: exactly 15 local files

Create exactly three valid local PNG files per product, with these repository-relative paths:

```text
images/Skincare/SKIN1004-Madagascar-Centella-Ampoule/SKIN1004-Madagascar-Centella-Ampoule-1.png
images/Skincare/SKIN1004-Madagascar-Centella-Ampoule/SKIN1004-Madagascar-Centella-Ampoule-2.png
images/Skincare/SKIN1004-Madagascar-Centella-Ampoule/SKIN1004-Madagascar-Centella-Ampoule-3.png

images/Skincare/Round-Lab-1025-Dokdo-Toner/Round-Lab-1025-Dokdo-Toner-1.png
images/Skincare/Round-Lab-1025-Dokdo-Toner/Round-Lab-1025-Dokdo-Toner-2.png
images/Skincare/Round-Lab-1025-Dokdo-Toner/Round-Lab-1025-Dokdo-Toner-3.png

images/Skincare/Purito-Seoul-Oat-in-Calming-Gel-Cream/Purito-Seoul-Oat-in-Calming-Gel-Cream-1.png
images/Skincare/Purito-Seoul-Oat-in-Calming-Gel-Cream/Purito-Seoul-Oat-in-Calming-Gel-Cream-2.png
images/Skincare/Purito-Seoul-Oat-in-Calming-Gel-Cream/Purito-Seoul-Oat-in-Calming-Gel-Cream-3.png

images/Skincare/Im-From-Mugwort-Mask/Im-From-Mugwort-Mask-1.png
images/Skincare/Im-From-Mugwort-Mask/Im-From-Mugwort-Mask-2.png
images/Skincare/Im-From-Mugwort-Mask/Im-From-Mugwort-Mask-3.png

images/Suncare/Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50/Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50-1.png
images/Suncare/Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50/Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50-2.png
images/Suncare/Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50/Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50-3.png
```

For every product:

1. `-1.png`: clean centered 4:5 e-commerce packshot; warm-white studio background; product fully visible.
2. `-2.png`: premium product-and-texture detail composition.
3. `-3.png`: calm luxury skincare-routine editorial scene with the product visibly included.

Keep a coherent Lumenora luxury-editorial colour treatment across all 15 images. Do not include watermarks, browser UI, fake discount labels, medical imagery, distorted packaging, unreadable giant text, or unrelated products. The visuals are AI-generated illustrations for a local demo.

Use meaningful English alt text in SQL: `<product name> - Main`, `<product name> - Texture`, and `<product name> - Ritual`.

## Image seed behavior

- Before inserting image rows, delete only `product_images` belonging to these five exact `legacy_id` values.
- Never delete images for any other product.
- Insert exactly three image rows per new product.
- Assign `sort_order = 0, 1, 2` and make only the first image primary (`is_primary = 1`).
- The seed must be safely repeatable without duplicate-key errors or duplicated image rows.

## README

Update `README.md` minimally. Preserve all unrelated text. Add the new command after the first demo seed, or after the current catalog/store seed commands if no first demo seed exists:

```powershell
mysql -u root lumenora < database/seeds/005_demo_branded_products_round_two.sql
```

## Verification

1. Apply the seed to local MySQL.
2. Verify all five new products have active status, the intended brand/category/type, valid price and stock, and exactly three image rows each.
3. Start the local PHP server using the README convention.
4. Verify Shop shows five new cards.
5. Verify all five product pages below render a primary image, two gallery images, brand, USD price, rating/reviews, in-stock purchasing control, description, product specifications, benefits/ingredients, and how-to-use content:

```text
product.php?id=SKIN1004-Madagascar-Centella-Ampoule
product.php?id=Round-Lab-1025-Dokdo-Toner
product.php?id=Purito-Seoul-Oat-in-Calming-Gel-Cream
product.php?id=Im-From-Mugwort-Mask
product.php?id=Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50
```

6. Run the relevant existing test suite. If a catalog smoke test hard-codes an older product count, update only that expectation to reflect five additional products while keeping the test’s original purpose.
7. Run `git diff --check`.

## Final report

Report all changed/added files, the five product IDs and URLs, the seed command, every verification command and outcome, plus any limitation. Do not commit changes automatically.
```
