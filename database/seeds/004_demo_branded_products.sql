USE lumenora;

-- ============================================================
-- 004_demo_branded_products.sql
-- Demo-only branded catalog pack (3 products).
-- Re-runnable: INSERT ... ON DUPLICATE KEY UPDATE for brands/products.
-- Product images for these three demo legacy_ids are deleted then re-inserted.
-- Prices, ratings, stock, copy, and imagery are illustrative demo data only.
-- ============================================================

-- -----------------------------------------------------------
-- 1. Brands
-- -----------------------------------------------------------
INSERT INTO brands (name, slug, is_active) VALUES
('COSRX', 'cosrx', 1),
('Beauty of Joseon', 'beauty-of-joseon', 1),
('Anua', 'anua', 1)
ON DUPLICATE KEY UPDATE name=VALUES(name), is_active=VALUES(is_active);

-- -----------------------------------------------------------
-- 2. Reuse existing categories and types (no duplicates)
-- -----------------------------------------------------------
SET @cat_skincare    = (SELECT id FROM product_categories WHERE slug = 'skincare');
SET @cat_suncare     = (SELECT id FROM product_categories WHERE slug = 'suncare');
SET @type_serums     = (SELECT id FROM product_types WHERE slug = 'serums');
SET @type_sunscreens = (SELECT id FROM product_types WHERE slug = 'sunscreens');
SET @type_cleansers  = (SELECT id FROM product_types WHERE slug = 'cleansers');

SET @brand_cosrx = (SELECT id FROM brands WHERE slug = 'cosrx');
SET @brand_boj   = (SELECT id FROM brands WHERE slug = 'beauty-of-joseon');
SET @brand_anua  = (SELECT id FROM brands WHERE slug = 'anua');

-- -----------------------------------------------------------
-- 3. Products (3 demo records)
-- -----------------------------------------------------------

-- Product 1: COSRX Advanced Snail 96 Mucin Power Essence
INSERT INTO products (
  sku, legacy_id, slug, name, brand_id, category_id, product_type_id,
  skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use,
  rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status
) VALUES (
  'DEMO-CX-001',
  'COSRX-Advanced-Snail-96-Mucin-Power-Essence',
  'cosrx-advanced-snail-96-mucin-power-essence',
  'Advanced Snail 96 Mucin Power Essence',
  @brand_cosrx, @cat_skincare, @type_serums,
  'All / Sensitive Skin',
  26.00,
  48,
  'A lightweight, viscous essence designed to cushion dehydrated skin with a smooth, flexible finish. Ideal as a daily hydration layer under moisturizer.',
  'Recommended for all skin types, including sensitive skin.\nTarget concerns:\n- Dehydration\n- Rough texture\n- Dull, tired-looking skin\nTexture: Light, mucin-like gel that spreads easily without a heavy film.\nFinish: Soft, hydrated glow.\nSize: 100 ml / 3.38 fl. oz.\nNotes: Fragrance-free feel; layer under cream or sunscreen. Demo catalog record for internal visual testing only.',
  '- Snail Secretion Filtrate: The formula''s hero hydrating component, known for a silky, cushioning slip that helps skin feel smoother and more comfortable.\n- Sodium Hyaluronate: Supports surface moisture for a plumper, fresher look.\n- Allantoin & Panthenol: Help soothe the feel of stressed or over-cleansed skin.\n- Betaine: Softens and conditions for a more supple finish.\n- Lightweight layering: Absorbs into the routine without pilling under most moisturizers and SPF.',
  'AM / PM after cleansing and toner.\n1. Dispense a few drops into clean palms.\n2. Gently press and pat over face and neck until absorbed.\n3. Follow with serum (optional), moisturizer, and daytime sunscreen.\nTip: Start with a thin layer; add a second pass on drier areas as needed.',
  4.8,
  842,
  1,
  0,
  NOW(),
  'active'
)
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival),
  published_at=VALUES(published_at), status=VALUES(status);

-- Product 2: Beauty of Joseon Relief Sun: Rice + Probiotics
INSERT INTO products (
  sku, legacy_id, slug, name, brand_id, category_id, product_type_id,
  skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use,
  rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status
) VALUES (
  'DEMO-BOJ-001',
  'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics',
  'beauty-of-joseon-relief-sun-rice-probiotics',
  'Relief Sun: Rice + Probiotics',
  @brand_boj, @cat_suncare, @type_sunscreens,
  'Normal / Dry / Combination Skin',
  18.00,
  62,
  'A soft, moisturizing daily sunscreen that blends rice extract with a probiotic-inspired care feel for comfortable all-day wear under makeup or alone.',
  'Recommended for normal, dry, and combination skin.\nTarget concerns:\n- Daily UV exposure\n- Dryness under SPF\n- Makeup-friendly finish\nTexture: Lightweight cream-lotion that melts in with minimal white cast on most tones.\nFinish: Natural, slightly dewy.\nSize: 50 ml / 1.69 fl. oz.\nSPF note: Broad-spectrum style daily sunscreen for daytime use (demo description).\nNotes: Reapply as directed for outdoor time. Demo catalog record for internal visual testing only.',
  '- Rice Extract: Helps the formula feel nourishing and soft rather than stripping under daily SPF.\n- Probiotic-inspired care (Lactobacillus / ferment notes): Supports a calm, comfortable skin feel in a moisture-forward sunscreen base.\n- Niacinamide: Helps refine the look of uneven tone for a more even daytime canvas.\n- Lightweight UV filters: Designed for everyday layering under makeup without a heavy film.\n- Hydrating emollients: Reduce the tight, chalky feel often associated with sunscreens.',
  'AM as the final step of skincare, before makeup.\n1. Apply a generous, even layer to face and neck after moisturizer.\n2. Allow 1–2 minutes to settle before foundation or powder.\n3. Reapply at least every two hours during prolonged outdoor exposure, after sweating, or after towel drying.\nPM: Cleanse thoroughly to remove sunscreen residue, then continue with evening care.',
  4.7,
  567,
  1,
  1,
  NOW(),
  'active'
)
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival),
  published_at=VALUES(published_at), status=VALUES(status);

-- Product 3: Anua Heartleaf Quercetinol Pore Deep Cleansing Foam
INSERT INTO products (
  sku, legacy_id, slug, name, brand_id, category_id, product_type_id,
  skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use,
  rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status
) VALUES (
  'DEMO-ANUA-001',
  'Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam',
  'anua-heartleaf-quercetinol-pore-deep-cleansing-foam',
  'Heartleaf Quercetinol Pore Deep Cleansing Foam',
  @brand_anua, @cat_skincare, @type_cleansers,
  'Combination / Oily Skin',
  16.50,
  55,
  'A fresh, low-foam cleansing gel that helps lift excess sebum and daily residue while heartleaf keeps the cleanse feeling calm—not squeaky or stripped.',
  'Recommended for combination and oily skin; suitable for congested T-zones.\nTarget concerns:\n- Excess oil\n- Clogged-looking pores\n- Dull surface buildup\nTexture: Soft gel that builds a light, creamy lather with water.\nFinish: Clean, balanced, lightly refreshed.\nSize: 150 ml / 5.07 fl. oz.\nNotes: Pair with a hydrating toner if skin feels dry after cleansing. Demo catalog record for internal visual testing only.',
  '- Heartleaf (Houttuynia Cordata) Extract: Helps the cleanse feel soothing on overworked or blemish-prone skin.\n- Quercetinol: An antioxidant-leaning care note that supports a clearer, more refined look over consistent use.\n- Mild surfactants: Lift oil and sunscreen residue without a harsh, tight afterfeel when rinsed well.\n- Pore-focused rinse-off care: Leaves skin looking cleaner and less congested at the surface.\n- Fresh green-tea-adjacent feel: Complements a simple AM/PM double-cleanse or single gel cleanse routine.',
  'AM and/or PM as step one (or step two after an oil cleanser if wearing heavy SPF/makeup).\n1. Wet face with lukewarm water.\n2. Pump a moderate amount into damp hands and work into a light foam.\n3. Massage gently over face for 20–30 seconds, focusing on the T-zone.\n4. Rinse thoroughly and pat dry; follow with toner and the rest of your routine.\nAvoid scrubbing or leaving lather to dry on skin.',
  4.6,
  314,
  0,
  1,
  NOW(),
  'active'
)
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival),
  published_at=VALUES(published_at), status=VALUES(status);

-- -----------------------------------------------------------
-- 4. Product Images (exactly 3 per demo product)
-- Delete only this demo pack's image rows, then re-insert.
-- -----------------------------------------------------------
DELETE pi FROM product_images pi
  INNER JOIN products p ON pi.product_id = p.id
  WHERE p.legacy_id IN (
    'COSRX-Advanced-Snail-96-Mucin-Power-Essence',
    'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics',
    'Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam'
  );

-- COSRX images
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'COSRX-Advanced-Snail-96-Mucin-Power-Essence'),
 'images/Skincare/COSRX-Advanced-Snail-96-Mucin-Power-Essence/COSRX-Advanced-Snail-96-Mucin-Power-Essence-1.png',
 'Advanced Snail 96 Mucin Power Essence - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'COSRX-Advanced-Snail-96-Mucin-Power-Essence'),
 'images/Skincare/COSRX-Advanced-Snail-96-Mucin-Power-Essence/COSRX-Advanced-Snail-96-Mucin-Power-Essence-2.png',
 'Advanced Snail 96 Mucin Power Essence - Texture', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'COSRX-Advanced-Snail-96-Mucin-Power-Essence'),
 'images/Skincare/COSRX-Advanced-Snail-96-Mucin-Power-Essence/COSRX-Advanced-Snail-96-Mucin-Power-Essence-3.png',
 'Advanced Snail 96 Mucin Power Essence - Ritual', 2, 0);

-- Beauty of Joseon images
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics'),
 'images/Suncare/Beauty-of-Joseon-Relief-Sun-Rice-Probiotics/Beauty-of-Joseon-Relief-Sun-Rice-Probiotics-1.png',
 'Relief Sun: Rice + Probiotics - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics'),
 'images/Suncare/Beauty-of-Joseon-Relief-Sun-Rice-Probiotics/Beauty-of-Joseon-Relief-Sun-Rice-Probiotics-2.png',
 'Relief Sun: Rice + Probiotics - Texture', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics'),
 'images/Suncare/Beauty-of-Joseon-Relief-Sun-Rice-Probiotics/Beauty-of-Joseon-Relief-Sun-Rice-Probiotics-3.png',
 'Relief Sun: Rice + Probiotics - Ritual', 2, 0);

-- Anua images
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam'),
 'images/Skincare/Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam/Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam-1.png',
 'Heartleaf Quercetinol Pore Deep Cleansing Foam - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam'),
 'images/Skincare/Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam/Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam-2.png',
 'Heartleaf Quercetinol Pore Deep Cleansing Foam - Texture', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam'),
 'images/Skincare/Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam/Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam-3.png',
 'Heartleaf Quercetinol Pore Deep Cleansing Foam - Ritual', 2, 0);
