# Demo branded catalog pack design

## Goal

Add exactly three third-party skincare products to the local Lumenora demo. Each must have a complete product record, three local gallery images, and render through the existing MySQL/PHP catalog without changing application behavior.

## Selected products

1. COSRX Advanced Snail 96 Mucin Power Essence — skincare / serums.
2. Beauty of Joseon Relief Sun: Rice + Probiotics — suncare / sunscreens.
3. Anua Heartleaf Quercetinol Pore Deep Cleansing Foam — skincare / cleansers.

These are display-only demo records. Prices, inventory, cached ratings, review counts, and generated imagery are demo data. They must not be described as verified retailer data or used for a production storefront.

## Data and image design

Create one independent, re-runnable seed file, `database/seeds/004_demo_branded_products.sql`, rather than modifying the existing catalog seed. It must insert or update the three brands and products, use unique `sku`, `legacy_id`, and `slug` values, and assign the existing Skincare/Suncare categories and Serums/Sunscreens/Cleansers types.

Each product needs a complete `products` record: skin type, USD price, stock, short description, detailed specifications, benefits/ingredient-oriented copy, directions, rating, review count, merchandising flags, publish time, and active status. Each must have exactly three `product_images` records: a primary packshot (`sort_order = 0`, `is_primary = 1`), a texture/detail image, and an editorial routine image. Image paths remain local under `images/Skincare/` or `images/Suncare/`, with meaningful alt text. The seed must be safe to run repeatedly and must not duplicate image rows.

## Display and verification

No view changes are expected: `db.php` already reads active products and their galleries, while `shop.php` and `product.php` render the cards and detail tabs. The implementation must add the seed execution command to README, generate valid local images, seed a local MySQL `lumenora` database, and verify all three products appear in Shop and their product-detail URLs show the correct gallery, price, star rating/review count, description, ingredient/benefits, and usage fields.

## Grok CLI prompt

```text
You are working in the existing PHP/MySQL e-commerce repository at D:\\laragon\\www\\Lumenora. Implement a small, reversible DEMO catalog expansion. Do not ask follow-up questions; inspect the repository first and make the smallest compatible change.

OBJECTIVE
Add exactly three real-world branded skincare products to Lumenora's existing catalog. They are for an internal visual demo only. Create complete demo information, prices, ratings, review counts, inventory, and locally stored AI-generated illustrative product images, so the products appear correctly on both shop.php and product.php. Do not alter or remove any existing product, database migration, checkout logic, or UI behavior.

PRODUCTS TO ADD
1. COSRX — "Advanced Snail 96 Mucin Power Essence" (100 ml), category Skincare, type Serums.
2. Beauty of Joseon — "Relief Sun: Rice + Probiotics" (50 ml), category Suncare, type Sunscreens.
3. Anua — "Heartleaf Quercetinol Pore Deep Cleansing Foam" (150 ml), category Skincare, type Cleansers.

IMPORTANT DEMO RULES
- These are demo records. Use plausible, internally consistent USD prices, stock levels, ratings between 4.5 and 4.9, and review counts between 120 and 900. Do not claim that prices, ratings, stock, ingredients, product claims, packaging, or images are official or verified.
- Write polished, concise English storefront copy appropriate for Lumenora's existing premium skincare tone. Avoid medical claims, disease claims, before/after guarantees, or invented clinical-study numbers.
- Preserve all existing files and current working-tree changes unless this task specifically needs a file changed. Do not use git reset, checkout, or destructive commands.

FIRST, INSPECT THE EXISTING IMPLEMENTATION
- Read database/migrations/002_catalog.sql, database/seeds/001_catalog.sql, db.php, shop.php, product.php, README.md, and a few existing image directories.
- Respect the real schema: brands, product_categories, product_types, products, product_images.
- Lumenora reads products from MySQL through db.php. The important products columns are sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, and status.
- Product image paths are repository-relative, such as images/Skincare/Product-Name/Product-Name-1.png. The existing data layer chooses the record with is_primary=1 or sort_order=0 as the card image and exposes the others in the product gallery.

IMPLEMENTATION REQUIREMENTS
1. Create database/seeds/004_demo_branded_products.sql. Do not modify historical migrations. Keep the seed separate from 001_catalog.sql.
2. The file must start with USE lumenora; and be idempotent:
   - Insert the three brands with stable slugs and ON DUPLICATE KEY UPDATE.
   - Reuse existing categories by slug: skincare and suncare; reuse types by slug: serums, sunscreens, and cleansers. Do not create duplicates.
   - Use SELECT variables/subqueries for foreign keys as the current seed does.
   - Give every new product a unique, readable SKU, legacy_id, and slug that cannot conflict with the existing 18 products.
   - Insert each complete product with ON DUPLICATE KEY UPDATE for all editable display columns.
   - Make all three status='active', published_at=NOW(), stock_quantity greater than zero, and give one or two appropriate is_new_arrival/is_best_seller flags.
   - Seed exactly three image records per new product. The file must be re-runnable without duplicate-key errors. Before inserting this demo pack's image rows, delete only the image rows belonging to these three demo product legacy IDs, then reinsert their three records with sort_order 0, 1, 2 and exactly one is_primary=1.
3. For each product, create exactly three valid local raster images, preferably PNG, in a dedicated folder:
   - images/Skincare/COSRX-Advanced-Snail-96-Mucin-Power-Essence/
   - images/Suncare/Beauty-of-Joseon-Relief-Sun-Rice-Probiotics/
   - images/Skincare/Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam/
   Use filenames ending -1.png, -2.png, and -3.png and reference these exact repository-relative paths in SQL.
   - Image 1: clean, centered, 4:5 e-commerce packshot on an understated warm-white studio background; the product must be fully visible.
   - Image 2: close product/texture composition relevant to the formula, still editorial and clean.
   - Image 3: calm premium skincare-routine editorial scene, with the product visible.
   - Keep a coherent luxury editorial lighting/color treatment across all nine images. Avoid watermarks, UI text, fake discount badges, medical imagery, distorted packaging, unreadable label text, or logos other than the relevant brand/product label. These are AI-generated illustrative visuals for the local demo.
   - Use meaningful English alt text in product_images: product name plus Main, Texture, or Ritual.
4. Populate every display field with substantial, consistent English copy:
   - short_description: one or two shopper-facing sentences.
   - product_detail: newline-separated product specifications, including recommended skin types, target concerns, texture/finish, size, and practical notes.
   - benefits: newline-separated ingredient/benefit-oriented bullets. This Lumenora field currently renders under the label "Ingredients", so include recognisable hero ingredients where appropriate without presenting a fabricated complete INCI list.
   - how_to_use: clear AM/PM or order-of-routine directions plus sunscreen reapplication guidance for the sunscreen.
   - Use suitable skin types: essence for all/sensitive skin, sunscreen for normal/dry/combination skin, cleanser for combination/oily skin; phrase cautiously.
5. Update README.md only by adding a short, accurate command showing that 004_demo_branded_products.sql is applied after the existing catalog and store-configuration seeds. Do not rewrite unrelated README sections.
6. Do not change db.php, shop.php, product.php, products.json, checkout code, or existing seed rows unless an inspected, demonstrated compatibility issue requires it.

VERIFICATION
- Run PHP syntax lint on every changed PHP file, if any.
- Run the relevant existing PHP test suite from README; at minimum, run the catalog/database smoke test if it is available and the checkout tests must remain unaffected.
- Use the local PHP server convention documented in README and verify that shop.php shows all three new active product cards, and each product.php?id=<legacy_id> URL renders: primary image, 2 additional gallery images, product name, brand, USD price, stars/review count, in-stock purchasing control, description, product specifications, ingredient/benefit tab, and how-to-use tab.
- Report exactly which files you added or changed, the three product IDs/URLs, all test commands and their outcomes, and any limitation. Do not commit changes.

QUALITY BAR
Match the existing seed formatting and Lumenora editorial visual style. Keep SQL parameter values safe and readable. A fresh developer must be able to follow README, apply the seed after the existing migrations/seeds, refresh the local site, and see a 21-product catalog with three fully populated new cards and product pages.
```
