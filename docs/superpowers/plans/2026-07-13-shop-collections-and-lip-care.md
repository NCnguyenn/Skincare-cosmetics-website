# Shop Collections and Lip Care Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (- [ ]) syntax for tracking.

**Goal:** Deliver data-backed Best Sellers, On Sale, and New Arrivals collections in Shop All, with canonical per-product sale pricing and a populated Lip Care category.

**Architecture:** Collection selection, categories, advanced filters, and sorting remain independent URL state. A product_sales table projects an effective price through db.php so Shop and checkout consume the same price. Lip Care is a complete seeded catalog pack whose category appears only when active products exist.

**Tech Stack:** PHP 8.3, PDO/MySQL 8.4, server-rendered PHP, vanilla JavaScript, CSS, SQL migrations/seeds, standalone PHP tests.

## Global Constraints

- Preserve existing products, cart-level coupons, and uncommitted user work.
- GLOW10, WELCOME5, and FREESHIP remain cart-level coupons; they do not make every product “On Sale”.
- An active product sale has is_active = 1, an active NOW() window, and sale_price lower than regular price.
- Checkout computes canonical effective price; request prices/totals remain untrusted.
- Collections are All, Best Sellers, On Sale, New Arrivals. Sorting is Featured, price low/high, Newest, Top Rated.
- Do not expose Lip Care or unused formula types before active products exist.

---

### Task 1: Persist and hydrate active product sales

**Files:**
- Create: database/migrations/006_product_sales.sql
- Create: database/seeds/006_product_sales.sql
- Create: tests/product_sale_service_test.php
- Modify: db.php
- Modify: README.md

**Interfaces:**
- Consumes: products.id, products.price, MySQL NOW().
- Produces: product.price (effective), product.originalPrice, product.salePrice, product.onSale.

- [ ] **Step 1: Write the failing test**

Create tests/product_sale_service_test.php. In a cleanup-safe transaction insert active, expired, and inactive sale rows for COSRX-Advanced-Snail-96-Mucin-Power-Essence. Assert:

    $product = getProductById('COSRX-Advanced-Snail-96-Mucin-Power-Essence');
    assertSame(20.00, $product['price'], 'active sale becomes effective price');
    assertSame(26.00, $product['originalPrice'], 'regular price remains available');
    assertSame(20.00, $product['salePrice'], 'active sale price is exposed');
    assertTrue($product['onSale'], 'active sale is marked on sale');

After each expired/inactive fixture, assert regular price, null salePrice, and false onSale.

- [ ] **Step 2: Verify the RED state**

Run:
    & 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\product_sale_service_test.php

Expected: FAIL because product_sales and sale projection fields do not exist.

- [ ] **Step 3: Add the schema and sale seed**

Create database/migrations/006_product_sales.sql with one sale per product:

    CREATE TABLE IF NOT EXISTS product_sales (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        product_id BIGINT UNSIGNED NOT NULL,
        sale_price DECIMAL(12,2) NOT NULL,
        starts_at DATETIME NULL,
        ends_at DATETIME NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uq_product_sales_product (product_id),
        INDEX idx_product_sales_active_window (is_active, starts_at, ends_at),
        CONSTRAINT fk_product_sales_product FOREIGN KEY (product_id)
          REFERENCES products (id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

Create an idempotent seed for COSRX Advanced Snail Essence, Beauty of Joseon Relief Sun, SKIN1004 Centella Ampoule, I’m From Mugwort Mask, and Isntree Watery Sun Gel. Each row uses NOW() - INTERVAL 1 DAY through NOW() + INTERVAL 30 DAY and a price lower than regular price.

- [ ] **Step 4: Project only valid active sales in db.php**

Add an active-window query after the product query:

    SELECT ps.product_id, ps.sale_price
    FROM product_sales ps JOIN products p ON p.id = ps.product_id
    WHERE ps.is_active = 1
      AND ps.sale_price < p.price
      AND (ps.starts_at IS NULL OR ps.starts_at <= NOW())
      AND (ps.ends_at IS NULL OR ps.ends_at >= NOW())

Index this result by product_id. While building the legacy array, retain regular p.price as originalPrice; set price to the active sale price only when present, salePrice to that value or null, and onSale to a boolean.

- [ ] **Step 5: Verify GREEN and commit**

Apply migration/seed twice, add their commands to README, then run product_sale_service_test.php, test_db.php, PHP lint db.php, and git diff --check.

    git add database/migrations/006_product_sales.sql database/seeds/006_product_sales.sql db.php tests/product_sale_service_test.php README.md
    git commit -m "feat: add data-backed product sales"

### Task 2: Price active sales canonically in checkout and orders

**Files:**
- Modify: lib/checkout_service.php
- Modify: tests/checkout_quote_test.php
- Modify: tests/checkout_order_test.php

**Interfaces:**
- Consumes: product_sales active-window rows.
- Produces: quote/order unit_price equal to effective sale price before cart-level coupons.

- [ ] **Step 1: Write failing checkout assertions**

In the existing fixture cleanup block, add a temporary active sale. Assert quote and persisted order item unit_price both equal the sale price, a forged browser price cannot replace it, and an expired sale returns regular price.

- [ ] **Step 2: Verify the RED state**

Run checkout_quote_test.php and checkout_order_test.php. Expected: FAIL because checkout reads p.price directly.

- [ ] **Step 3: Implement the smallest canonical query change**

Change checkout’s product lookup from p.price to regular and effective aliases:

    p.price AS regular_price,
    CASE WHEN ps.id IS NULL THEN p.price ELSE ps.sale_price END AS effective_price

Use a LEFT JOIN product_sales with the exact active-window condition from Task 1. Convert only effective_price with moneyToCents for quote unit_price, line totals, and order-item snapshots. Apply GLOW10/WELCOME5/FREESHIP afterward; do not accept a browser price.

- [ ] **Step 4: Verify GREEN and commit**

Run checkout_quote_test.php, checkout_order_test.php, checkout_api_test.php, checkout_http_test.php, and lint lib/checkout_service.php.

    git add lib/checkout_service.php tests/checkout_quote_test.php tests/checkout_order_test.php
    git commit -m "feat: price active product sales canonically"

### Task 3: Add collection filtering and the selected B layout

**Files:**
- Create: tests/shop_collection_test.php
- Modify: shop.php
- Modify: partials/product-card.php
- Modify: product.php
- Modify: css/custom.css

**Interfaces:**
- Consumes: collection=all|best|sale|new, onSale, salePrice, originalPrice.
- Produces: collection/category intersections, independent sort, and sale-aware card/detail prices.

- [ ] **Step 1: Write failing Shop HTTP coverage**

Create a dynamic-server test. It must assert:
- /shop.php selects All by default.
- /shop.php?collection=best contains only best sellers.
- /shop.php?collection=sale includes COSRX Advanced Snail Essence and excludes Bamboo Ultra Hydrating Toner.
- /shop.php?collection=new contains new arrivals.
- The sort select contains Featured, Price: Low to High, Price: High to Low, Newest, Top Rated; it does not contain Best Sellers or New Arrivals.
- /shop.php?collection=best&categories[]=suncare is the intersection, not the union.

- [ ] **Step 2: Verify the RED state**

Run:
    & 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\shop_collection_test.php

Expected: FAIL because collection is not parsed and the current select mixes collections with sort options.

- [ ] **Step 3: Add validated collection state before sort**

In shop.php normalize collection to all, best, sale, or new, defaulting invalid input to all. After category/type/skin/price/search filtering and before sorting, retain products matching isBestSeller, onSale, isNewArrival, or all. Include collection in buildShopUrl and active tags; Clear All links to shop.php. Normalize legacy sort=best to featured and keep featured in current editorial/database order.

- [ ] **Step 4: Render B layout and sale prices**

Render first-row links All, Best Sellers, On Sale, New Arrivals. Render second-row All Categories, Skincare, Suncare, Bodycare and only active categories. Selected links receive is-active and aria-current="page". Keep the sort select separate.

In product-card.php, display an On Sale badge plus sale price and struck-through original price when onSale. Pass effective price in cart/wishlist data attributes. Apply the same presentation and effective base price to product.php and cross-sell UI. Include screen-reader text “Regular price …; sale price …”.

- [ ] **Step 5: Add responsive/focus CSS**

Create two compact horizontal-scroll rows with a 44px target size, visible keyboard focus, selected-state contrast, and a text-plus-strikethrough sale treatment. On small screens rows must scroll, not wrap or hide Filters.

- [ ] **Step 6: Verify GREEN and commit**

Run shop_collection_test.php, product_sale_service_test.php, all checkout tests, PHP lint shop.php/product.php/partials/product-card.php, node --check js/main.js, git diff --check, and desktop/375px screenshots for all, best, sale, and an empty intersection.

    git add shop.php product.php partials/product-card.php css/custom.css tests/shop_collection_test.php
    git commit -m "feat: add shop collections and sale pricing"

### Task 4: Seed a populated Lip Care catalog edit

**Files:**
- Create: database/seeds/007_lip_care.sql
- Create: images/Lip-Care/<three product folders>/<three PNG files each>
- Create: tests/lip_care_catalog_test.php
- Modify: shop.php
- Modify: README.md

**Interfaces:**
- Consumes: category/type/product/product_images schema and Shop active-category renderer.
- Produces: Lip Care with three active products, each with three local images, and a visible Lip Care tab.

- [ ] **Step 1: Write the failing Lip Care test**

Assert getProducts() returns these active Lip Care IDs, each has description, benefits, directions, stock, positive price, and three existing local gallery files:

    Laneige-Lip-Sleeping-Mask-Berry
    Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige
    Coola-Liplux-Classic-Lip-Balm-SPF-30

Also assert rendered Shop includes Lip Care only after the three records exist.

- [ ] **Step 2: Verify the RED state**

Run tests/lip_care_catalog_test.php. Expected: FAIL because no category, rows, or images exist.

- [ ] **Step 3: Build the idempotent catalog seed**

Seed Lip Care (lip-care), Lip Balms (lip-balms), Lip Masks (lip-masks), and Lip SPF (lip-spf). Add fully populated demo records:
- DEMO-LIP-001: LANEIGE Lip Sleeping Mask Berry, 20 g; $24.00; stock 38; rating 4.8 from 412 reviews; best seller/new.
- DEMO-LIP-002: Summer Fridays Lip Butter Balm Vanilla Beige, 15 g; $25.00; stock 31; rating 4.7 from 286 reviews; best seller/new.
- DEMO-LIP-003: COOLA Liplux Classic Organic Lip Balm SPF 30, 4.2 g; $12.00; stock 46; rating 4.6 from 198 reviews; new.

Each INSERT must set complete English short description, newline-separated specifications, cautious benefits (no clinical/unverified claims), directions, status active, and use ON DUPLICATE KEY UPDATE.

- [ ] **Step 4: Create galleries and seed image rows**

Create Main, Texture, and Ritual PNGs for each product in:
    images/Lip-Care/Laneige-Lip-Sleeping-Mask-Berry/
    images/Lip-Care/Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige/
    images/Lip-Care/Coola-Liplux-Classic-Lip-Balm-SPF-30/

Delete only image rows for those three legacy IDs before inserting orders 0, 1, 2; order 0 is the sole primary image. Use meaningful alt text.

- [ ] **Step 5: Make Lip Care visibility data-driven**

Extend category definitions with lip-care but compute visible category tabs and chapter buckets from categories that have active products. Original categories keep their order; Lip Care appears after Bodycare when its count is positive.

- [ ] **Step 6: Verify GREEN and commit**

Add the seed command to README. Run lip_care_catalog_test.php, shop_collection_test.php, test_db.php, full regression, PHP lint, git diff --check, and product-page/browser checks for all three galleries.

    git add database/seeds/007_lip_care.sql images/Lip-Care shop.php README.md tests/lip_care_catalog_test.php
    git commit -m "feat: add lip care catalog edit"

## Final verification and handoff

- [ ] Run the README PHP suite plus product_sale_service_test.php, shop_collection_test.php, and lip_care_catalog_test.php.
- [ ] Confirm inactive/expired sales do not appear in On Sale and a forged browser price cannot override active sale price.
- [ ] Confirm every collection/category intersection, advanced filter preservation, empty state, desktop layout, and 375px layout.
- [ ] Record migration/seed order, screenshot paths, and test output in the final handoff.
