USE lumenora;

-- ============================================================
-- 005_demo_branded_products_round_two.sql
-- Demo-only branded catalog pack round two (5 products).
-- Additive: preserves original catalog and 004 demo pack.
-- Re-runnable: INSERT ... ON DUPLICATE KEY UPDATE for brands/products.
-- Product images for these five demo legacy_ids are deleted then re-inserted.
-- Prices, ratings, stock, copy, and imagery are illustrative demo data only.
-- ============================================================

-- -----------------------------------------------------------
-- 1. Brands
-- -----------------------------------------------------------
INSERT INTO brands (name, slug, is_active) VALUES
('SKIN1004', 'skin1004', 1),
('ROUND LAB', 'round-lab', 1),
('PURITO SEOUL', 'purito-seoul', 1),
('I''m From', 'im-from', 1),
('Isntree', 'isntree', 1)
ON DUPLICATE KEY UPDATE name=VALUES(name), is_active=VALUES(is_active);

-- -----------------------------------------------------------
-- 2. Reuse existing categories and types (no duplicates)
-- -----------------------------------------------------------
SET @cat_skincare      = (SELECT id FROM product_categories WHERE slug = 'skincare');
SET @cat_suncare       = (SELECT id FROM product_categories WHERE slug = 'suncare');
SET @type_serums       = (SELECT id FROM product_types WHERE slug = 'serums');
SET @type_toners       = (SELECT id FROM product_types WHERE slug = 'toners');
SET @type_moisturizers = (SELECT id FROM product_types WHERE slug = 'moisturizers');
SET @type_masks        = (SELECT id FROM product_types WHERE slug = 'masks');
SET @type_sunscreens   = (SELECT id FROM product_types WHERE slug = 'sunscreens');

SET @brand_skin1004 = (SELECT id FROM brands WHERE slug = 'skin1004');
SET @brand_roundlab = (SELECT id FROM brands WHERE slug = 'round-lab');
SET @brand_purito   = (SELECT id FROM brands WHERE slug = 'purito-seoul');
SET @brand_imfrom   = (SELECT id FROM brands WHERE slug = 'im-from');
SET @brand_isntree  = (SELECT id FROM brands WHERE slug = 'isntree');

-- -----------------------------------------------------------
-- 3. Products (5 demo records)
-- -----------------------------------------------------------

-- Product 1: SKIN1004 Madagascar Centella Ampoule
INSERT INTO products (
  sku, legacy_id, slug, name, brand_id, category_id, product_type_id,
  skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use,
  rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status
) VALUES (
  'DEMO-SK-101',
  'SKIN1004-Madagascar-Centella-Ampoule',
  'skin1004-madagascar-centella-ampoule',
  'Madagascar Centella Ampoule',
  @brand_skin1004, @cat_skincare, @type_serums,
  'Sensitive / Dehydrated Skin',
  21.00,
  52,
  'A watery-light centella ampoule designed to comfort stressed-looking skin and help support a calm, hydrated feel throughout the day.',
  'Recommended for sensitive, dehydrated, and stressed-looking skin.\nTarget concerns:\n- Tightness after cleansing\n- Redness-prone discomfort\n- Dehydration and dull finish\nTexture: Lightweight, serum-fluid ampoule that layers easily.\nFinish: Fresh, dewy, non-greasy.\nSize: 100 ml / 3.38 fl. oz.\nRoutine position: After toner, before moisturizer (and sunscreen in the morning).\nNotes: Demo catalog record for internal visual testing only.',
  '- Centella Asiatica Extract: The formula''s hero soothing botanical, designed to leave reactive-feeling skin more comfortable.\n- Madecassoside & Asiaticoside notes: Support a calmer, more balanced-looking complexion with consistent use.\n- Lightweight hydrators: Help skin feel plumper without a heavy film.\n- Soft barrier comfort: Leaves skin feeling cushioned rather than stripped.\n- Easy layering: Spreads thinly under cream, oil, or SPF without pilling for most routines.',
  'AM / PM after cleansing and toner.\n1. Dispense a moderate amount into clean palms.\n2. Gently press and pat over face and neck until absorbed.\n3. Follow with moisturizer; finish with sunscreen in the morning.\nTip: Start with a thin layer on sensitive days; add a second pass on drier areas as needed.',
  4.8,
  684,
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

-- Product 2: ROUND LAB 1025 Dokdo Toner
INSERT INTO products (
  sku, legacy_id, slug, name, brand_id, category_id, product_type_id,
  skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use,
  rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status
) VALUES (
  'DEMO-SK-102',
  'Round-Lab-1025-Dokdo-Toner',
  'round-lab-1025-dokdo-toner',
  '1025 Dokdo Toner',
  @brand_roundlab, @cat_skincare, @type_toners,
  'Normal / Combination / Dehydrated Skin',
  23.50,
  41,
  'A soft, mineral-rich toner that helps refresh the skin after cleansing and prepares it for the next hydrating steps without a sticky finish.',
  'Recommended for normal, combination, and dehydrated skin.\nTarget concerns:\n- Post-cleanse tightness\n- Uneven surface texture\n- Low-level dehydration\nTexture: Lightweight watery toner with a clean slip.\nFinish: Soft, balanced, non-tacky.\nSize: 200 ml / 6.76 fl. oz.\nRoutine position: Immediately after cleansing, before essence or serum.\nNotes: Demo catalog record for internal visual testing only.',
  '- Deep Sea Water mineral care: Helps skin feel refreshed and comfortably rebalanced after cleansing.\n- Panthenol: Supports a softer, more soothed skin feel.\n- Betaine: Helps condition the surface for a smoother look.\n- Mild hydrating humectants: Leave skin feeling moisturized without heaviness.\n- Everyday prep step: Designed to improve the comfort of the layers that follow.',
  'AM / PM after cleansing.\n1. Pour a moderate amount onto a cotton pad or clean hands.\n2. Gently sweep or pat over face and neck, avoiding the eye area.\n3. Continue with essence, serum, moisturizer, and daytime sunscreen.\nTip: For drier areas, press a second thin layer until skin feels comfortable.',
  4.7,
  328,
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

-- Product 3: PURITO SEOUL Oat-in Calming Gel Cream
INSERT INTO products (
  sku, legacy_id, slug, name, brand_id, category_id, product_type_id,
  skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use,
  rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status
) VALUES (
  'DEMO-SK-103',
  'Purito-Seoul-Oat-in-Calming-Gel-Cream',
  'purito-seoul-oat-in-calming-gel-cream',
  'Oat-in Calming Gel Cream',
  @brand_purito, @cat_skincare, @type_moisturizers,
  'Sensitive / Combination / Oily Skin',
  20.00,
  35,
  'A cool gel-cream moisturizer with oat-derived care notes, designed to leave combination and sensitive skin feeling calm, light, and comfortably hydrated.',
  'Recommended for sensitive, combination, and oily skin.\nTarget concerns:\n- Post-routine tightness\n- Oiliness with dehydration\n- Reactive-feeling discomfort\nTexture: Fresh gel-cream that melts into a light finish.\nFinish: Soft matte-dewy; non-greasy.\nSize: 100 ml / 3.38 fl. oz.\nRoutine position: Final moisturizing step AM/PM before sunscreen in the morning.\nNotes: Demo catalog record for internal visual testing only.',
  '- Oat Kernel Extract / Avena Sativa: Helps support a calmer, more comfortable skin feel.\n- Centella & panthenol care notes: Designed to soothe the look of stressed, overworked skin.\n- Lightweight gel-cream base: Delivers moisture without a heavy or sticky film.\n- Oil-balance friendly finish: Leaves combination skin feeling fresh rather than coated.\n- Everyday comfort cream: Layers cleanly under sunscreen and light makeup for many users.',
  'AM / PM as the moisturizing step.\n1. After serum or ampoule, take a pea- to nickel-sized amount.\n2. Smooth evenly over face and neck.\n3. In the morning, wait briefly, then apply sunscreen as the final skincare step.\nTip: Use a thinner layer on oily zones and a little more on drier cheeks as needed.',
  4.6,
  245,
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

-- Product 4: I'm From Mugwort Mask
INSERT INTO products (
  sku, legacy_id, slug, name, brand_id, category_id, product_type_id,
  skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use,
  rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status
) VALUES (
  'DEMO-SK-104',
  'Im-From-Mugwort-Mask',
  'im-from-mugwort-mask',
  'Mugwort Mask',
  @brand_imfrom, @cat_skincare, @type_masks,
  'Combination / Oily / Congested-Looking Skin',
  32.00,
  24,
  'A wash-off mugwort clay-gel mask designed to help refine the look of congested areas while leaving skin feeling clearer and refreshed—not tight or stripped.',
  'Recommended for combination, oily, and congested-looking skin.\nTarget concerns:\n- Congested T-zone\n- Dull surface texture\n- Excess oil feel\nTexture: Soft clay-gel paste that spreads evenly.\nFinish: After rinse, skin feels clean and calmly refreshed.\nSize: 110 g / 3.88 oz.\nRoutine position: 1–2 times weekly after cleansing, before toner.\nNotes: Demo catalog record for internal visual testing only.',
  '- Mugwort (Artemisia) Extract: The hero botanical, designed to leave overworked skin feeling soothed and refreshed.\n- Gentle clay base: Helps lift excess surface oil and impurities for a cleaner-looking finish.\n- Soft gel slip: Spreads smoothly for even coverage without harsh scrubbing.\n- Pore-focused rinse-off care: Leaves the T-zone looking less congested at the surface.\n- Comfort-first cleanse step: Helps skin feel balanced rather than squeaky or over-dried when rinsed thoroughly.',
  'Use 1–2 times per week as a wash-off mask (PM preferred).\n1. After cleansing, apply an even layer to dry face, avoiding the eye and lip area.\n2. Leave on for 10–15 minutes; do not let the mask fully crack dry if skin feels sensitive.\n3. Rinse thoroughly with lukewarm water, then gently pat dry.\n4. Follow with toner, serum, and moisturizer.\nTip: Focus on the T-zone if cheeks are dry; shorten leave-on time for first use.',
  4.7,
  174,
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

-- Product 5: Isntree Hyaluronic Acid Watery Sun Gel SPF50+ PA++++
INSERT INTO products (
  sku, legacy_id, slug, name, brand_id, category_id, product_type_id,
  skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use,
  rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status
) VALUES (
  'DEMO-SU-101',
  'Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50',
  'isntree-hyaluronic-acid-watery-sun-gel-spf50',
  'Hyaluronic Acid Watery Sun Gel SPF50+ PA++++',
  @brand_isntree, @cat_suncare, @type_sunscreens,
  'Normal / Dry / Combination Skin',
  24.00,
  47,
  'A watery sun gel designed for comfortable daily wear, helping support a hydrated feel under broad-spectrum style protection with a fresh, light finish.',
  'Recommended for normal, dry, and combination skin.\nTarget concerns:\n- Daily UV exposure\n- Dryness under SPF\n- Makeup-friendly layering\nTexture: Watery gel that spreads thinly and absorbs quickly.\nFinish: Fresh, natural, low white-cast feel for many tones.\nSize: 50 ml / 1.69 fl. oz.\nSPF note: SPF50+ PA++++ style daily sunscreen for daytime use (demo description).\nRoutine position: Final skincare step in the morning, before makeup.\nNotes: Demo catalog record for internal visual testing only.',
  '- Hyaluronic Acid / Sodium Hyaluronate: Helps skin feel cushioned and hydrated under sunscreen.\n- Watery gel base: Designed for a lightweight, non-greasy daily wear experience.\n- Broad-spectrum style UV filters: Intended for everyday outdoor and commute use (demo description).\n- Soft moisturizing finish: Reduces the tight, chalky feel often associated with SPF.\n- Layer-friendly formula: Settles cleanly under many primers and foundations when allowed to set briefly.',
  'AM as the final step of skincare, before makeup.\n1. After moisturizer, apply a generous, even layer to face and neck.\n2. Allow 1–2 minutes to settle before makeup.\n3. Reapply at least every two hours during prolonged outdoor exposure, after sweating, swimming, or towel drying.\nPM: Cleanse thoroughly to remove sunscreen residue, then continue with evening care.',
  4.8,
  531,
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

-- -----------------------------------------------------------
-- 4. Product Images (exactly 3 per demo product)
-- Delete only this round-two pack's image rows, then re-insert.
-- -----------------------------------------------------------
DELETE pi FROM product_images pi
  INNER JOIN products p ON pi.product_id = p.id
  WHERE p.legacy_id IN (
    'SKIN1004-Madagascar-Centella-Ampoule',
    'Round-Lab-1025-Dokdo-Toner',
    'Purito-Seoul-Oat-in-Calming-Gel-Cream',
    'Im-From-Mugwort-Mask',
    'Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50'
  );

-- SKIN1004 images
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'SKIN1004-Madagascar-Centella-Ampoule'),
 'images/Skincare/SKIN1004-Madagascar-Centella-Ampoule/SKIN1004-Madagascar-Centella-Ampoule-1.png',
 'Madagascar Centella Ampoule - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'SKIN1004-Madagascar-Centella-Ampoule'),
 'images/Skincare/SKIN1004-Madagascar-Centella-Ampoule/SKIN1004-Madagascar-Centella-Ampoule-2.png',
 'Madagascar Centella Ampoule - Texture', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'SKIN1004-Madagascar-Centella-Ampoule'),
 'images/Skincare/SKIN1004-Madagascar-Centella-Ampoule/SKIN1004-Madagascar-Centella-Ampoule-3.png',
 'Madagascar Centella Ampoule - Ritual', 2, 0);

-- ROUND LAB images
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Round-Lab-1025-Dokdo-Toner'),
 'images/Skincare/Round-Lab-1025-Dokdo-Toner/Round-Lab-1025-Dokdo-Toner-1.png',
 '1025 Dokdo Toner - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Round-Lab-1025-Dokdo-Toner'),
 'images/Skincare/Round-Lab-1025-Dokdo-Toner/Round-Lab-1025-Dokdo-Toner-2.png',
 '1025 Dokdo Toner - Texture', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Round-Lab-1025-Dokdo-Toner'),
 'images/Skincare/Round-Lab-1025-Dokdo-Toner/Round-Lab-1025-Dokdo-Toner-3.png',
 '1025 Dokdo Toner - Ritual', 2, 0);

-- PURITO SEOUL images
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Purito-Seoul-Oat-in-Calming-Gel-Cream'),
 'images/Skincare/Purito-Seoul-Oat-in-Calming-Gel-Cream/Purito-Seoul-Oat-in-Calming-Gel-Cream-1.png',
 'Oat-in Calming Gel Cream - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Purito-Seoul-Oat-in-Calming-Gel-Cream'),
 'images/Skincare/Purito-Seoul-Oat-in-Calming-Gel-Cream/Purito-Seoul-Oat-in-Calming-Gel-Cream-2.png',
 'Oat-in Calming Gel Cream - Texture', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Purito-Seoul-Oat-in-Calming-Gel-Cream'),
 'images/Skincare/Purito-Seoul-Oat-in-Calming-Gel-Cream/Purito-Seoul-Oat-in-Calming-Gel-Cream-3.png',
 'Oat-in Calming Gel Cream - Ritual', 2, 0);

-- I'm From images
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Im-From-Mugwort-Mask'),
 'images/Skincare/Im-From-Mugwort-Mask/Im-From-Mugwort-Mask-1.png',
 'Mugwort Mask - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Im-From-Mugwort-Mask'),
 'images/Skincare/Im-From-Mugwort-Mask/Im-From-Mugwort-Mask-2.png',
 'Mugwort Mask - Texture', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Im-From-Mugwort-Mask'),
 'images/Skincare/Im-From-Mugwort-Mask/Im-From-Mugwort-Mask-3.png',
 'Mugwort Mask - Ritual', 2, 0);

-- Isntree images
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50'),
 'images/Suncare/Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50/Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50-1.png',
 'Hyaluronic Acid Watery Sun Gel SPF50+ PA++++ - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50'),
 'images/Suncare/Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50/Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50-2.png',
 'Hyaluronic Acid Watery Sun Gel SPF50+ PA++++ - Texture', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50'),
 'images/Suncare/Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50/Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50-3.png',
 'Hyaluronic Acid Watery Sun Gel SPF50+ PA++++ - Ritual', 2, 0);
