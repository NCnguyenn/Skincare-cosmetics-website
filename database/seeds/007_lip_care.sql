USE lumenora;

-- ============================================================
-- 007_lip_care.sql - Complete Lip Care catalog edit (3 products)
-- Demo catalog content and local editorial imagery for storefront testing.
-- Re-runnable: only the named brands, taxonomy, products, and image rows
-- are updated.
-- ============================================================

-- Brands
INSERT INTO brands (name, slug, is_active) VALUES
('LANEIGE', 'laneige', 1),
('Summer Fridays', 'summer-fridays', 1),
('COOLA', 'coola', 1)
ON DUPLICATE KEY UPDATE name = VALUES(name), is_active = VALUES(is_active);

-- Category and product types
INSERT INTO product_categories (name, slug, description, sort_order, is_active) VALUES
('Lip Care', 'lip-care', 'Comfort-focused treatments for daily lip hydration, overnight care, and daytime SPF rituals.', 40, 1)
ON DUPLICATE KEY UPDATE
  name = VALUES(name), description = VALUES(description), sort_order = VALUES(sort_order), is_active = VALUES(is_active);

INSERT INTO product_types (name, slug, sort_order, is_active) VALUES
('Lip Balms', 'lip-balms', 40, 1),
('Lip Masks', 'lip-masks', 41, 1),
('Lip SPF', 'lip-spf', 42, 1)
ON DUPLICATE KEY UPDATE
  name = VALUES(name), sort_order = VALUES(sort_order), is_active = VALUES(is_active);

SET @cat_lip_care = (SELECT id FROM product_categories WHERE slug = 'lip-care');
SET @type_lip_balms = (SELECT id FROM product_types WHERE slug = 'lip-balms');
SET @type_lip_masks = (SELECT id FROM product_types WHERE slug = 'lip-masks');
SET @type_lip_spf = (SELECT id FROM product_types WHERE slug = 'lip-spf');
SET @brand_laneige = (SELECT id FROM brands WHERE slug = 'laneige');
SET @brand_summer_fridays = (SELECT id FROM brands WHERE slug = 'summer-fridays');
SET @brand_coola = (SELECT id FROM brands WHERE slug = 'coola');

-- LANEIGE Lip Sleeping Mask Berry, 20 g
INSERT INTO products (
  sku, legacy_id, slug, name, brand_id, category_id, product_type_id,
  skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use,
  rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status
) VALUES (
  'DEMO-LIP-001',
  'Laneige-Lip-Sleeping-Mask-Berry',
  'laneige-lip-sleeping-mask-berry',
  'Lip Sleeping Mask Berry',
  @brand_laneige, @cat_lip_care, @type_lip_masks,
  'All Skin Types',
  24.00,
  38,
  'A cushiony overnight lip mask with a berry-inspired finish, designed to leave lips feeling soft, comfortable, and conditioned by morning.',
  'Recommended for lips that feel dry, rough, or in need of an overnight comfort step.\nTarget concerns:\n- Dry-feeling lips\n- Rough texture\n- Overnight moisture comfort\nTexture: Glossy, balm-gel mask.\nFinish: Cushioned and non-gritty.\nSize: 20 g / 0.70 oz.\nRoutine position: Final step of an evening routine.\nNotes: Demo catalog record for internal visual testing only.',
  '- Berry-inspired emollient blend: Helps lips feel comfortably conditioned through the night.\n- Soft balm-gel texture: Spreads into a smooth, cushioning layer without a waxy drag.\n- Overnight ritual format: Makes a simple final step for dry-feeling lips.\n- Glossy comfort finish: Leaves lips with a supple-looking sheen.\n- Flexible use: Can also be tapped on in a very thin layer when lips need extra comfort.',
  'PM as the final step of your routine.\n1. Use the included applicator or clean fingertip to take a small amount.\n2. Smooth an even layer over clean, dry lips.\n3. Leave on overnight and gently wipe or cleanse away in the morning if desired.\nTip: Start with a thin layer; add a little more only where lips feel especially dry.',
  4.8,
  412,
  1,
  1,
  NOW(),
  'active'
)
ON DUPLICATE KEY UPDATE
  name = VALUES(name), brand_id = VALUES(brand_id), category_id = VALUES(category_id), product_type_id = VALUES(product_type_id),
  skin_type = VALUES(skin_type), price = VALUES(price), stock_quantity = VALUES(stock_quantity),
  short_description = VALUES(short_description), product_detail = VALUES(product_detail), benefits = VALUES(benefits), how_to_use = VALUES(how_to_use),
  rating_cached = VALUES(rating_cached), review_count_cached = VALUES(review_count_cached), is_best_seller = VALUES(is_best_seller),
  is_new_arrival = VALUES(is_new_arrival), published_at = VALUES(published_at), status = VALUES(status);

-- Summer Fridays Lip Butter Balm Vanilla Beige, 15 g
INSERT INTO products (
  sku, legacy_id, slug, name, brand_id, category_id, product_type_id,
  skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use,
  rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status
) VALUES (
  'DEMO-LIP-002',
  'Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige',
  'summer-fridays-lip-butter-balm-vanilla-beige',
  'Lip Butter Balm Vanilla Beige',
  @brand_summer_fridays, @cat_lip_care, @type_lip_balms,
  'All Skin Types',
  25.00,
  31,
  'A buttery daily lip balm with a sheer vanilla-beige tint, made for an easy layer of moisture and a softly polished finish.',
  'Recommended for everyday lip comfort and a subtle tint.\nTarget concerns:\n- Dry-feeling lips during the day\n- A bare-lip look that needs gentle polish\n- On-the-go moisture touch-ups\nTexture: Creamy, melt-on-contact balm.\nFinish: Sheer beige gloss with a comfortable shine.\nSize: 15 g / 0.53 oz.\nRoutine position: Any time after skincare or between makeup steps.\nNotes: Demo catalog record for internal visual testing only.',
  '- Buttery emollient base: Helps lips feel smooth and comfortable without a heavy wax finish.\n- Sheer vanilla-beige tint: Adds a soft, understated wash of warmth.\n- Squeeze-tube format: Simple for desk, bag, or travel touch-ups.\n- Glossy finish: Gives lips a fresh, softly reflective look.\n- Layer-friendly texture: Works alone or over a compatible lip color for extra comfort.',
  'Use whenever lips feel dry or need a touch of sheen.\n1. Apply a small amount directly from the tube to clean lips.\n2. Press lips together to distribute evenly.\n3. Reapply as needed throughout the day.\nTip: Use a light layer before a lip color for a smoother-looking base, or tap on over color for added comfort.',
  4.7,
  286,
  1,
  1,
  NOW(),
  'active'
)
ON DUPLICATE KEY UPDATE
  name = VALUES(name), brand_id = VALUES(brand_id), category_id = VALUES(category_id), product_type_id = VALUES(product_type_id),
  skin_type = VALUES(skin_type), price = VALUES(price), stock_quantity = VALUES(stock_quantity),
  short_description = VALUES(short_description), product_detail = VALUES(product_detail), benefits = VALUES(benefits), how_to_use = VALUES(how_to_use),
  rating_cached = VALUES(rating_cached), review_count_cached = VALUES(review_count_cached), is_best_seller = VALUES(is_best_seller),
  is_new_arrival = VALUES(is_new_arrival), published_at = VALUES(published_at), status = VALUES(status);

-- COOLA Liplux Classic Organic Lip Balm SPF 30, 4.2 g
INSERT INTO products (
  sku, legacy_id, slug, name, brand_id, category_id, product_type_id,
  skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use,
  rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status
) VALUES (
  'DEMO-LIP-003',
  'Coola-Liplux-Classic-Lip-Balm-SPF-30',
  'coola-liplux-classic-lip-balm-spf-30',
  'Liplux Classic Organic Lip Balm SPF 30',
  @brand_coola, @cat_lip_care, @type_lip_spf,
  'All Skin Types',
  12.00,
  46,
  'A compact SPF 30 lip balm for daytime routines, pairing a comfortable balm texture with an easy-to-reapply outdoor-ready format.',
  'Recommended for daytime lip care and outdoor touch-ups.\nTarget concerns:\n- Dry-feeling lips in sun or wind\n- Remembering to include lips in a daytime routine\n- Portable reapplication\nTexture: Smooth stick balm.\nFinish: Clear, comfortable, low-shine.\nSize: 4.2 g / 0.15 oz.\nSPF note: SPF 30 lip balm format; use as directed and reapply after sun, swimming, sweating, or towel drying.\nRoutine position: Final daytime care step.\nNotes: Demo catalog record for internal visual testing only.',
  '- SPF 30 format: Makes lip sun-care a simple part of a daytime ritual.\n- Comfortable balm base: Helps lips feel less dry in outdoor conditions.\n- Clear finish: Layers easily with a natural lip look.\n- Pocket-ready stick: Designed for convenient reapplication away from home.\n- Everyday ritual cue: Keeps a small lip-care step visible in an otherwise face-focused sun-care routine.',
  'AM and before outdoor time.\n1. Apply an even layer to clean lips 15 minutes before sun exposure.\n2. Reapply at least every two hours during prolonged outdoor time, and after swimming, sweating, eating, drinking, or towel drying.\n3. Pair with other sun-protection measures when appropriate.\nTip: Keep one in a bag or pocket so daytime reapplication is easy to remember.',
  4.6,
  198,
  0,
  1,
  NOW(),
  'active'
)
ON DUPLICATE KEY UPDATE
  name = VALUES(name), brand_id = VALUES(brand_id), category_id = VALUES(category_id), product_type_id = VALUES(product_type_id),
  skin_type = VALUES(skin_type), price = VALUES(price), stock_quantity = VALUES(stock_quantity),
  short_description = VALUES(short_description), product_detail = VALUES(product_detail), benefits = VALUES(benefits), how_to_use = VALUES(how_to_use),
  rating_cached = VALUES(rating_cached), review_count_cached = VALUES(review_count_cached), is_best_seller = VALUES(is_best_seller),
  is_new_arrival = VALUES(is_new_arrival), published_at = VALUES(published_at), status = VALUES(status);

-- Gallery reset for this edit only. Order zero is the sole primary image.
DELETE pi FROM product_images pi
INNER JOIN products p ON p.id = pi.product_id
WHERE p.legacy_id IN (
  'Laneige-Lip-Sleeping-Mask-Berry',
  'Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige',
  'Coola-Liplux-Classic-Lip-Balm-SPF-30'
);

INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Laneige-Lip-Sleeping-Mask-Berry'),
 'images/Lip-Care/Laneige-Lip-Sleeping-Mask-Berry/Laneige-Lip-Sleeping-Mask-Berry-1.png',
 'Lip Sleeping Mask Berry - Main product view', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Laneige-Lip-Sleeping-Mask-Berry'),
 'images/Lip-Care/Laneige-Lip-Sleeping-Mask-Berry/Laneige-Lip-Sleeping-Mask-Berry-2.png',
 'Lip Sleeping Mask Berry - Texture view', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Laneige-Lip-Sleeping-Mask-Berry'),
 'images/Lip-Care/Laneige-Lip-Sleeping-Mask-Berry/Laneige-Lip-Sleeping-Mask-Berry-3.png',
 'Lip Sleeping Mask Berry - Evening ritual view', 2, 0),
((SELECT id FROM products WHERE legacy_id = 'Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige'),
 'images/Lip-Care/Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige/Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige-1.png',
 'Lip Butter Balm Vanilla Beige - Main product view', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige'),
 'images/Lip-Care/Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige/Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige-2.png',
 'Lip Butter Balm Vanilla Beige - Texture view', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige'),
 'images/Lip-Care/Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige/Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige-3.png',
 'Lip Butter Balm Vanilla Beige - Daily ritual view', 2, 0),
((SELECT id FROM products WHERE legacy_id = 'Coola-Liplux-Classic-Lip-Balm-SPF-30'),
 'images/Lip-Care/Coola-Liplux-Classic-Lip-Balm-SPF-30/Coola-Liplux-Classic-Lip-Balm-SPF-30-1.png',
 'Liplux Classic Organic Lip Balm SPF 30 - Main product view', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Coola-Liplux-Classic-Lip-Balm-SPF-30'),
 'images/Lip-Care/Coola-Liplux-Classic-Lip-Balm-SPF-30/Coola-Liplux-Classic-Lip-Balm-SPF-30-2.png',
 'Liplux Classic Organic Lip Balm SPF 30 - Texture view', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Coola-Liplux-Classic-Lip-Balm-SPF-30'),
 'images/Lip-Care/Coola-Liplux-Classic-Lip-Balm-SPF-30/Coola-Liplux-Classic-Lip-Balm-SPF-30-3.png',
 'Liplux Classic Organic Lip Balm SPF 30 - Outdoor ritual view', 2, 0);
