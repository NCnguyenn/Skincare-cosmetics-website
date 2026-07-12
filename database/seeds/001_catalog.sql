USE lumenora;

-- ============================================================
-- 001_catalog.sql  –  Brand, Categories, Types, Products, Images
-- Re-runnable: uses INSERT ... ON DUPLICATE KEY UPDATE
-- ============================================================

-- -----------------------------------------------------------
-- 1. Brand
-- -----------------------------------------------------------
INSERT INTO brands (name, slug, is_active) VALUES
('GlowCare', 'glowcare', 1)
ON DUPLICATE KEY UPDATE name=VALUES(name), is_active=VALUES(is_active);

-- -----------------------------------------------------------
-- 2. Product Categories
-- -----------------------------------------------------------
INSERT INTO product_categories (name, slug, sort_order, is_active) VALUES
('Skincare', 'skincare', 1, 1),
('Bodycare', 'bodycare', 2, 1),
('Suncare',  'suncare',  3, 1)
ON DUPLICATE KEY UPDATE name=VALUES(name), sort_order=VALUES(sort_order), is_active=VALUES(is_active);

-- -----------------------------------------------------------
-- 3. Product Types
-- -----------------------------------------------------------
INSERT INTO product_types (name, slug, sort_order, is_active) VALUES
('Cleansers',    'cleansers',    1, 1),
('Toners',       'toners',       2, 1),
('Serums',       'serums',       3, 1),
('Moisturizers', 'moisturizers', 4, 1),
('Masks',        'masks',        5, 1),
('Sunscreens',   'sunscreens',   6, 1)
ON DUPLICATE KEY UPDATE name=VALUES(name), sort_order=VALUES(sort_order), is_active=VALUES(is_active);

-- -----------------------------------------------------------
-- 4. Products (18)
-- -----------------------------------------------------------
SET @brand_id       = (SELECT id FROM brands WHERE slug = 'glowcare');
SET @cat_skincare   = (SELECT id FROM product_categories WHERE slug = 'skincare');
SET @cat_bodycare   = (SELECT id FROM product_categories WHERE slug = 'bodycare');
SET @cat_suncare    = (SELECT id FROM product_categories WHERE slug = 'suncare');
SET @type_cleansers    = (SELECT id FROM product_types WHERE slug = 'cleansers');
SET @type_toners       = (SELECT id FROM product_types WHERE slug = 'toners');
SET @type_serums       = (SELECT id FROM product_types WHERE slug = 'serums');
SET @type_moisturizers = (SELECT id FROM product_types WHERE slug = 'moisturizers');
SET @type_masks        = (SELECT id FROM product_types WHERE slug = 'masks');
SET @type_sunscreens   = (SELECT id FROM product_types WHERE slug = 'sunscreens');

-- Product 1: Body Lotion Lavender Patchouli
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-001', 'Body-Lotion-Lavender-Patchouli', 'body-lotion-lavender-patchouli',
 'Body Lotion Lavender Patchouli',
 @brand_id, @cat_bodycare, @type_moisturizers, 'All Skin Types', 42.00, 45,
 'Daily body moisturizer that feels like butter on your skin. Fast absorbing and effective; made with minerals and nutrient rich oils that repair and restore skin''s elasticity providing intense hydration.',
 'Recommended for all skin types.\nTarget concerns:\n- Dryness\n- Loss of Firmness\n- Dullness\nScent: An earthy blend of lavender, patchouli and warm notes of vanilla with a hint of sweet marshmallow. Effortlessly indulgent.\nTexture: Light and fluffy, with a rich buttery feel.\nColor: White.\nCruelty Free and free from parabens and phthalates.',
 '- Deep Hydration: Borage Seed Oil (rich in GLA) and Jojoba Oil restore moisture, mimic skin''s natural oils, and improve elasticity.\n- Skin Repair & Protection: Dead Sea Salt infuses essential minerals (magnesium, potassium) to strengthen skin barrier and promote healing; Aloe Vera Extract calms irritation.\n- Soothing & Anti-Inflammatory: Reduces inflammation and soothes sensitive or irritated skin.\n- Detoxifying & Mineralizing: Dead Sea salt helps detoxify pores and replenish vital minerals for a healthy glow.\n- Silky Smooth Texture: Lightweight, non-greasy formula absorbs quickly, leaving skin soft, supple, and refreshed.\n- Daily Use Essential: Delivers long-lasting hydration while addressing dryness, irritation, and uneven texture.',
 'Massage liberally onto the body, focusing on any areas that need firming and moisturizing benefits.',
 4.6, 28, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 2: Gentle Genius Barrier Care Rapid Rescue Hand Cream
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-002', 'Ceramides-Restore-Hand-Cream', 'ceramides-restore-hand-cream',
 'Gentle Genius™ Barrier Care Rapid Rescue Hand Cream',
 @brand_id, @cat_bodycare, @type_moisturizers, 'All Skin Types', 25.50, 27,
 'A Ceramide Hand Cream that doesn''t just moisturise, it triggers your skin to renew its own barrier. Fast-absorbing, clinically proven hydration for dry, chapped hands.',
 'Recommended for all skin types, including sensitive skin.\nTarget concerns:\n- Dryness\n- Chapped Hands\n- Damaged Skin Barrier\nScent: 100% Natural Kindscent™ (A delicate, low-allergen aromatic blend of Juniper Berries, Eucalyptus, Petitgrain, and Patchouli).\nTexture: Fast-absorbing.\nSize: 60ml / 2.0 fl. oz.\nCruelty Free, Vegan, and Cosmos Natural certified.',
 '- Biomimicking Ceramide Complex: Essential for a healthy barrier to keep irritation at bay. Includes fatty acids from Argan, Meadowfoam, Macadamia, and Shea Butter to mimic skin''s natural composition for optimum strength.\n- Colloidal Oat: Renowned for soothing, anti-inflammatory, and moisturising properties. Supports the skin barrier and reduces trans-epidermal water loss (TEWL) to keep skin calm and hydrated.\n- Natural Moisturising Factor (NMF) Sugar Complex: Plant-derived carbohydrate complex that binds to the skin like a magnet to deeply hydrate and strengthen the barrier for long-lasting comfort.',
 'Massage liberally onto the hands, focusing on dry or chapped areas that need intensive moisture and barrier repair.',
 4.9, 344, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 3: Eucalyptus Nourishing Body Cleanser
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-003', 'Eucalyptus-Purifying-Body-Wash', 'eucalyptus-purifying-body-wash',
 'Eucalyptus Nourishing Body Cleanser',
 @brand_id, @cat_bodycare, @type_cleansers, 'All Skin Types', 34.00, 44,
 'Elevate your daily shower with this gentle, skin-loving body cleanser. Infused with niacinamide, sodium hyaluronate, and panthenol, it helps refresh and replenish your skin. The silky lather envelopes you in the fresh, spa-like scent of eucalyptus, lemon, fir, petitgrain, and lemongrass.',
 'Recommended for all skin types.\nTarget concerns:\n- Dullness\n- Dryness\n- Daily impurities\nScent: Invigorating and spa-like blend of eucalyptus, lemon, fir, petitgrain, and lemongrass.\nTexture: Silky lather.\nSize: 16 fl oz.\nPackaging: Soft-touch plastic bottle with an easy-to-use pump.\nFormulated without parabens, sulfates, dyes, and phthalates.',
 '- Refresh & Replenish: Infused with niacinamide, sodium hyaluronate, and panthenol to leave skin feeling refreshed and replenished.\n- Benefit-Driven & Skin-Loving: Clean formula designed for a daily, gentle cleanse without harsh chemicals.\n- Spa-Like Experience: Elevates your daily shower routine with a revitalizing experience to awaken your senses.',
 'Apply onto wet skin, work into a silky lather, and massage over the body. Rinse thoroughly. Pairs perfectly with our Eucalyptus Replenishing Body Lotion.',
 4.5, 439, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 4: Nourishing Shea Body Butter
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-004', 'Nourishing-Shea-Body-Butter', 'nourishing-shea-body-butter',
 'Nourishing Shea Body Butter',
 @brand_id, @cat_bodycare, @type_moisturizers, 'All Skin Types', 6.00, 33,
 'Rich in Vitamin A & K, our Nourishing Shea body butter is a luxurious, moisturising, and all-natural body butter made from the finest quality shea butter and pure oils like almond oil. This product is a healthy alternative to other lotions.',
 'Recommended for all skin types, including Indian skin tones.\nTarget concerns:\n- Dryness\n- Cracked Skin\n- Rough Skin\n- Flaking\nTexture: Luxurious and rich.\nCruelty Free and 100% natural.',
 '- Intense Moisturization: Made from the finest quality shea butter and pure oils like almond oil to deeply hydrate the skin.\n- Skin Healing: Effectively heals dry, cracked skin while preventing flaking.\n- Softens & Smooths: Transforms rough patches into smooth, soft, and healthy-looking skin.',
 'Scoop a generous amount of body butter and massage it gently onto clean skin, focusing on dry, rough, or cracked areas.',
 4.7, 34, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 5: Bamboo Ultra Hydrating Toner
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-005', 'Bamboo-Ultra-Hydrating-Toner', 'bamboo-ultra-hydrating-toner',
 'Bamboo Ultra Hydrating Toner',
 @brand_id, @cat_skincare, @type_toners, 'All Skin Types', 45.00, 43,
 'This refreshing hydrating toner is the ideal remedy to those hot humid days. Light and airy, it is easily absorbed without leaving any stickiness, delivering a shot of hydration and improving absorption of your follow-on routine. Featuring refreshing Bamboo from Taoyuan County in Taiwan, this simple formula does not compromise on efficacy and is especially recommended for skin constantly exposed to dry air-conditioned environments.',
 'Recommended for all skin types, including sensitive skin.\nTarget concerns:\n- Dehydration\n- Dullness\n- Poor Product Absorption\nScent: Fragrance-Free.\nTexture: Light, airy, and non-sticky fluid.\nSize: 150ml / 5.07fl oz.\nFeatures: Clean, Cruelty-Free, Paraben-Free, Vegan, and Originates from Taiwan.',
 '- Instant Hydration Shot: Formulated with Bamboo extract, Snow Mushroom, Glycerin, and Hyaluronic Acid to provide a major hydration boost.\n- Enhances Skincare Routine: Prepares and primes the skin, significantly improving the absorption of your follow-on skincare products.\n- Irritation-Free Experience: Offers a comfortable, lightweight, and sensorial experience that balances oil and water to nourish, heal, and protect the skin.',
 'Immediately after cleansing, apply an appropriate amount to a cotton pad or directly onto your skin and gently massage and pat skin until fully absorbed.',
 4.8, 310, 1, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 6: Birch Moisturizing Soothing Gel
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-006', 'Birch-Moisturizing-Soothing-Gel', 'birch-moisturizing-soothing-gel',
 'Birch Moisturizing Soothing Gel',
 @brand_id, @cat_skincare, @type_moisturizers, 'All Skin Types', 15.00, 17,
 'A moisturizing soothing gel that provides skin with deep hydration, cooling skin temperature, and instant radiance. Featuring a non-sticky, water jelly formula, it is great for calming skin post-sun exposure, addressing skin irritations, and providing instant hydration to dehydrated, stressed, and reactive skin.',
 'Recommended for all skin types, including irritated and sensitive skin.\nTarget concerns:\n- Skin Irritation\n- High Skin Temperature\n- Dehydration\nTexture: Non-sticky water jelly gel.\nFeatures: Contains 520,000ppm Betula Platyphylla Japonica Juice (Birch Tree Sap) and a patented Soothing Cooler complex.',
 '- Anti-Inflammatory & Purifying: Birch Tree Sap, rich in 17 amino acids, minerals, and vitamins, works to decrease inflammation, purify, and deeply hydrate the skin.\n- Heat Relief & Calming: Patented Soothing Cooler ingredient (made of 5 plant extracts including Aloe and Kelp) effectively removes excess heat from the skin.\n- Moisture Lock Barrier: Vita Hyaluronic Acid and Glyceryl Glucoside form a moisture defense barrier to seal in hydration, leading to plumper, smoother, and long-lasting water retention.',
 'Apply a moderate amount to face, hair, nails, or any part of the body that needs extra care. Store in the fridge for an extra cooling effect.',
 4.8, 352, 1, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 7: Papa Recipe Real Centella Cica Soothing Toner
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-007', 'Centella-Cica-Calming-Toner', 'centella-cica-calming-toner',
 'Papa Recipe Real Centella Cica Soothing Toner 150ml',
 @brand_id, @cat_skincare, @type_toners, 'All Skin Types', 0.00, 45,
 'Gently soothes sensitive skin with Super Centella, providing a calming effect on irritated skin without causing any irritation. Formulated with 2% PHA, it acts as a gentle exfoliant to remove dead skin cells and smooth the skin''s texture. Enhanced with Dexpanthenol and 8 types of Hyaluronic Acid, this toner offers deep, multi-layer hydration while strengthening the skin barrier.',
 'Recommended for all skin types, including sensitive skin.\nTarget concerns:\n- Skin Irritation\n- Damaged Skin Barrier\n- Rough Skin Texture\n- Dehydration\nScent: Fragrance-free.\nTexture: Lightweight fluid.\nSize: 150ml.\nFeatures: EWG Green Grade certified, Made in Korea, utilizes Delasome (Cica Liposome) technology for enhanced absorption.',
 '- Advanced Calming & Soothing: Super Centella (Madecassoside, Asiaticoside, Madecassic Acid, Asiatic Acid) and Centella Asiatica Leaf Extract quickly calm irritated skin.\n- Gentle Texture Refinement: 2% PHA safely removes dead skin cells and smooths skin texture without causing redness.\n- Multi-Layer Hydration & Barrier Support: 8 types of Hyaluronic Acid deliver long-lasting moisture to multiple skin layers, while D-Panthenol strengthens the skin barrier.',
 'After cleansing, dispense an appropriate amount onto a cotton pad and gently wipe along the skin''s texture.',
 5.0, 44, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 8: Green Tea Deep Cleansing
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-008', 'Green-Tea-Deep-Cleansing', 'green-tea-deep-cleansing',
 'Green Tea Deep Cleansing',
 @brand_id, @cat_skincare, @type_cleansers, 'All Skin Types', 0.00, 15,
 'Healthy skin starts with removing makeup and dirt, and this cleanser does it in one easy step! Green Tea Deep Cleansing from Santa Marche is a make-up remover and green tea serum cleanser in one. It thoroughly removes even stubborn makeup and impurities while plenty of natural moisturizing ingredients wrap around the entire face to lock the moisture in.',
 'Recommended for all skin types.\nTarget concerns:\n- Stubborn Makeup\n- Clogged Pores\n- Dullness\nScent: Refreshing green tea scent.\nTexture: Cleansing gel with ultra-fine konjac particles.\nSize: 70g.\nFeatures: 100% Oil-free, paraben-free, mineral oil free, petroleum-based surfactant free, formulated with premium Kyoto Uji Tea.',
 '- Anti-Aging & Antioxidant: Rich in Green Tea Polyphenols, Vitamin C, Hatomugi, and Hamamelis to protect skin from UV damage and combat premature aging.\n- Deep Pore Cleansing: Ultra-fine konjac particles and natural AHA provide gentle exfoliation, washing away impurities and promoting skin metabolism.\n- Soothing Hydration: Contains Chamomile essence and Osmotic Collagen to reduce inflammation, soothe the skin, and keep it deeply moisturized post-cleanse.',
 'Take an appropriate amount (quarter size) and apply it to the entire face. Gently massage in a circular motion to remove makeup and dirt. Rinse with lukewarm water and continue on to your next skincare step.',
 4.7, 465, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 9: Mugwort Calming Cream
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-009', 'Mugwort-Calming-Cream', 'mugwort-calming-cream',
 'Mugwort Calming Cream',
 @brand_id, @cat_skincare, @type_moisturizers, 'All Skin Types', 38.50, 21,
 'Achieve dewy and healthy skin with Sea Breeze Artemisia Extract and Madecassoside. This cream relieves and soothes skin impacted by stress and environmental factors, packing Vitamin A, B, and Beta Carotene to calm and restore optimal balance for the skin.',
 'Recommended for all skin types, including sensitive and acne-prone skin.\nTarget concerns:\n- Skin Irritation\n- Redness\n- Acne & Breakouts\n- Dryness\nTexture: Creamy and soothing texture.\nSize: 2.7 fl.oz (80ml).\nFeatures: Potent anti-inflammatory properties, builds up skin resilience and strength.',
 '- Calming & Redness Reduction: Artemisia Vulgaris (Mugwort) Extract helps calm irritated skin, reduces redness, and effectively tackles acne or breakouts.\n- Intense Hydration & Barrier: Panthenol and Allantoin prevent moisture loss and rapidly hydrate the skin, resulting in a more supple feel and appearance.\n- Inflammation & Condition Relief: Madecassoside smooths skin over by reducing inflammation, dryness, and helps soothe skin conditions such as acne or rosacea.',
 'Apply an appropriate amount unto skin, gently spread across face as if creating a moisture barrier.',
 4.7, 342, 1, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 10: Rice Water Bright Foaming Cleanser
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-010', 'Rice-Water-Bright', 'rice-water-bright',
 'Rice Water Bright Foaming Cleanser',
 @brand_id, @cat_skincare, @type_cleansers, 'All Skin Types', 0.00, 26,
 'A hydrating Korean face wash enriched with rice water and ceramides for a deep pore cleansing experience. The creamy formula lathers up into a rich foam to wash away waterproof makeup, SPF, and 99.9% of pore-clogging impurities after just one use, all while keeping the skin deeply moisturized and radiant.',
 'Recommended for all skin types.\nTarget concerns:\n- Clogged Pores\n- Dullness\n- Makeup & SPF Residue\nTexture: Creamy formula that lathers into a rich foam.\nSize: 5.0 fl. oz.\nFeatures: Gentle vegan formula, dermatologist tested, manufactured and imported directly from Korea, from the global best-selling Rice Water Bright collection.',
 '- Ultimate Pore Cleansing: Removes 99.9% of pore-clogging impurities, waterproof makeup, and sunscreens effectively in one step.\n- Brightening & Radiance: Enriched with Rice Water containing Vitamins A, B, and E to clarify the complexion and help the skin look radiant.\n- Moisture & Barrier Support: Formulated with Ceramides to ensure the skin feels moisturized and its natural barrier stays protected after cleansing.',
 'Take an appropriate amount into wet hands and lather up into a rich foam. Gently massage onto the entire face in circular motions, then rinse thoroughly with lukewarm water.',
 4.8, 487, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 11: MOOYAM Advanced Snail Mucin 96% Power Repairing Essence Serum
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-011', 'Snail-Mucin-96%-Repair-Essence', 'snail-mucin-96-repair-essence',
 'MOOYAM Advanced Snail Mucin 96% Power Repairing Essence Serum 100ml',
 @brand_id, @cat_skincare, @type_serums, 'All Skin Types', 18.50, 11,
 'This highly concentrated essence protects the skin from moisture loss while keeping the skin texture smooth, healthy, and illuminated all day. Formulated with 96% nutritious, low-stimulation filtered snail mucin, this lightweight serum brings a natural glow to the skin without leaving any heavy residue.',
 'Recommended for all skin types, including damaged and sensitive skin.\nTarget concerns:\n- Dehydration\n- Damaged Skin Barrier\n- Uneven Skin Tone\n- Dullness\nScent: Unscented.\nTexture: Lightweight, high-concentrated fast-absorbing fluid.\nSize: 100ml.\nFeatures: Eco-friendly certified, cruelty-free snail mucin extraction process, premium Korean skincare product.',
 '- Optimum Hydration & Glow: Locks in deep moisture to prevent hydration loss, leaving the skin plump, radiant, and glowing without stickiness.\n- Skin Repair & Healing: Highly effective at soothing, calming, and accelerating the healing process of damaged skin.\n- Tone Correction & Antioxidants: Rich in antioxidants that defend the skin from environmental stressors while promoting a brighter and more even skin tone.',
 'After cleansing and toning, apply a small amount onto your entire face. Gently pat using fingertips to aid absorption, and then proceed with your moisturizers.',
 4.9, 413, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 12: The Ordinary Niacinamide 10% + Zinc 1%
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-012', 'The-Ordinary-Niacinamide-10%', 'the-ordinary-niacinamide-10',
 'The Ordinary Niacinamide 10% + Zinc 1%',
 @brand_id, @cat_skincare, @type_serums, 'All Skin Types', 0.00, 11,
 'A high-strength vitamin and mineral blemish formula that targets breakouts, minimizes dark spots, and regulates sebum activity. Featuring 10% Niacinamide and 1% Zinc PCA, this daily serum works effectively to soothe the skin, brighten the complexion, and stimulate collagen production for a smoother, more radiant appearance.',
 'Recommended for all skin types.\nTarget concerns:\n- Acne & Breakouts\n- Dark Spots & Hyperpigmentation\n- Excess Oil & Sebum\n- Redness & Inflammation\nScent: Fragrance-free.\nTexture: Lightweight fluid serum.\nFeatures: Suitable for daily use, antioxidant and anti-aging properties, controls oil production.',
 '- Blemish Control & Brightening: 10% Niacinamide (Vitamin B3) minimizes dark spots, blemishes, acne scars, reduces redness, and brightens skin tone.\n- Sebum Regulation: 1% Zinc PCA provides anti-inflammatory benefits, repairs the skin, and significantly decreases excess oil secretion to prevent acne.\n- Hydration & Protection: Tamarindus Indica Seed Gum and Pentylene Glycol intensely hydrate and smooth the skin while shielding it against UV environmental factors.',
 'Apply 2 times a day, in the morning and evening, after cleansing and toning. Dispense a suitable amount into your palm or apply directly to key points on the face. Gently smooth across the face and pat lightly to aid fast absorption before applying other skincare products.',
 4.8, 114, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 13: Snail Mucin 96% Repair Essence (Vitamin C 15% Brightening Ampoule legacy)
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-013', 'Vitamin-C-15%-Brightening-Ampoule', 'vitamin-c-15-brightening-ampoule',
 'Snail Mucin 96% Repair Essence 3.38 Fl Oz Hydrating Serum for Dull Skin',
 @brand_id, @cat_skincare, @type_serums, 'All Skin Types', 27.95, 22,
 'Transform your skin with the power of snail mucin. Formulated with an impressive 96.3% Snail Secretion Filtrate, this essence works wonders to repair and revitalize your skin, effectively combating dryness and signs of aging. It restores your skin''s vitality, leaving you with a radiant, hydrated, and youthful complexion without any heavy or sticky feeling.',
 'Recommended for all skin types, including sensitive and dehydrated skin.\nTarget concerns:\n- Dullness\n- Dryness & Dehydration\n- Signs of Aging\n- Damaged Skin\nScent: Unscented.\nTexture: Lightweight fluid with effortless absorption.\nSize: 3.38 Fl Oz.\nFeatures: 100% natural, hypoallergenic, dermatologist-tested, ethically sourced, and cruelty-free snail mucin extraction process from COSRX.',
 '- Ultimate Rejuvenation & Repair: 96.3% Snail Secretion Filtrate works deep within the skin to soothe damaged areas and restore overall skin health.\n- Weightless Hydration: Delivers an instant burst of moisture that keeps the skin feeling refreshed, nourished, and naturally glowing all day.\n- Safe for Sensitive Skin: Clinically tested for skin irritation to ensure total compatibility and comfort for vulnerable skin barriers.',
 'After cleansing and toning, apply a small amount onto your entire face. Gently pat using fingertips to aid absorption, then follow with your moisturizers. A patch test on a small area is recommended before initial use.',
 4.8, 350, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 14: Volcanic Sea Clay Detox Masque
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-014', 'Volcanic-Sea-Clay-Detox-Masque', 'volcanic-sea-clay-detox-masque',
 'Volcanic Sea Clay Detox Masque',
 @brand_id, @cat_skincare, @type_masks, 'All Skin Types', 54.00, 50,
 'A deep cleansing exfoliating facial mask to decongest clogged pores, remove toxins, and improve skin clarity. Made with a blend of four natural clays and infrared-infused volcanic ash, this ultimate treatment smooths and clarifies your complexion without drying out the skin, leaving it refreshed and revitalized.',
 'Recommended for all skin types.\nTarget concerns:\n- Clogged Pores & Decongestion\n- Excess Oil & Sebum\n- Blemishes\n- Stressed Skin\nScent: No synthetic fragrance.\nTexture: Rich, smooth clay masque.\nSize: 50ml.\nFeatures: Gluten-free, cruelty-free, alcohol-free, paraben-free, silicone-free, Leaping Bunny Certified, clinically and dermatologist tested.',
 '- Deep Pore Detox: Formulated with Mediterranean sea clay, purifying kaolin, and bentonite clays to gently exfoliate, absorb excess oil, and unclog pores.\n- Blemish & Sebum Defense: Infrared-infused volcanic ash from Jeju Island contains active enzymes that help ward off blemishes and tighten skin appearance.\n- Soothe & Revitalize: Ashwagandha, green tea, and ethically-sourced honey calm stressed skin, while MARA''s signature algae blend delivers vital nutrients.',
 'Apply a thin layer to clean skin. Leave on for 10-15 minutes, then rinse off thoroughly to reveal a natural glow. Follow with MARA Universal Face Oil or your favorite moisturizer.',
 4.8, 152, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 15: Invisible Fluid Sunscreen SPF 50+
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-015', 'Invisible-Shield-Daily-UV-Sunscreen-SPF-50', 'invisible-shield-daily-uv-sunscreen-spf-50',
 'Invisible Fluid Sunscreen SPF 50+ PA++++ | Ultra-Light Broad Spectrum UV Shield (50ml)',
 @brand_id, @cat_suncare, @type_sunscreens, 'All Skin Types', 4.80, 49,
 'An ultra-lightweight, water-like fluid that delivers maximum UV defense with zero heavy feel. Engineered with an advanced broad-spectrum SPF 50+ PA++++ filter, this breathable formula instantly shields your skin against harsh UVA & UVB rays. Infused with deep hydration active ingredients, it glides on smoothly, absorbs instantly, and controls excess shine for a completely invisible, weightless matte finish.',
 'Recommended for all skin types.\nTarget concerns:\n- Sun Damage\n- Excess Shine\n- Dehydration\nScent: Fresh and clean.\nTexture: Ultra-lightweight, water-like fluid with a weightless matte finish.\nSize: 50ml.\nFeatures: Zero white cast, zero stickiness, and zero heavy sweating.',
 '- Ultimate UV Defense: Provides SPF 50+ PA++++ broad-spectrum protection to prevent tanning and sun damage.\n- Weightless Texture: Lightweight, non-greasy fluid texture that absorbs instantly without leaving a white cast.\n- Skin Care Infused: Hydrates and soothes the skin while helping to delay signs of premature ageing.',
 'Apply a liberal amount evenly on face, neck, and all sun-exposed areas 15-20 minutes before sun exposure. Reapply every 2-3 hours, especially after sweating or swimming. Suitable for daily indoor use as well.',
 4.8, 453, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 16: Bare Republic Sport Mineral Sunscreen SPF 50
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-016', 'Mineral-Sport-Protection-Sunscreen-SPF-50', 'mineral-sport-protection-sunscreen-spf-50',
 'Bare Republic Sport Mineral Sunscreen SPF 50 Sunblock Body Lotion',
 @brand_id, @cat_suncare, @type_sunscreens, 'All Skin Types', 0.00, 14,
 'A powerful mineral sport lotion designed for the eco-conscious adventurer. Formulated with Zinc Oxide and Titanium Dioxide to protect physically, not chemically, providing broad-spectrum UVA/UVB coverage with 80 minutes of water resistance. This lightweight formula helps you keep your cool even in the most extreme conditions.',
 'Recommended for all skin types, ideal for active and sport use.\nTarget concerns:\n- Sunburn\n- Sun Damage\nScent: Natural coconut vanilla scent.\nTexture: Lightweight lotion, non-whitening formula.\nSize: 5 Fl Oz.\nFeatures: 80 minutes water resistant, Hawaii Reef Compliant (Act 104), vegan, free of chemical actives, synthetic fragrances, and parabens.',
 '- Physical Sun Protection: Uses Zinc Oxide and Titanium Dioxide for chemical-free, broad-spectrum UVA/UVB protection.\n- Sport & Water Resistant: Offers up to 80 minutes of water and sweat resistance, perfect for outdoor activities.\n- Eco-Friendly & Clean: Reef-safe and vegan formula that helps preserve marine ecosystems while remaining safe for the entire family.',
 'Apply liberally and evenly to the body 15 minutes before sun exposure. Reapply after 80 minutes of swimming or sweating, immediately after towel drying, and at least every 2 hours.',
 4.9, 332, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 17: Solero Soothing Aloe Vera Aftersun Gel
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-017', 'Soothing-Aloe-Vera-After-Sun-Gel', 'soothing-aloe-vera-after-sun-gel',
 'Solero Soothing Aloe Vera Aftersun Gel 200ml',
 @brand_id, @cat_suncare, @type_moisturizers, 'All Skin Types', 3.80, 32,
 'Solero Soothing Aloe Vera Aftersun Gel is a cooling, fast-absorbing gel formulated to refresh and hydrate skin after sun exposure. Enriched with aloe vera, it helps to soothe and calm sun-stressed skin while restoring essential moisture. The lightweight, non-sticky texture absorbs quickly, leaving skin feeling soft, comfortable and revitalised after time in the sun.',
 'Recommended for all skin types.\nTarget concerns:\n- Sun-stressed Skin\n- Dehydration\n- Dryness\nTexture: Lightweight, non-sticky, fast-absorbing gel.\nSize: 200ml.\nKey Ingredient: Aloe Vera.',
 '- Soothing & Cooling: Helps to instantly cool, calm, and soothe skin after sun exposure.\n- Deep Hydration: Enriched with aloe vera to effectively restore essential moisture and prevent dryness.\n- Weightless Comfort: Lightweight gel formula absorbs quickly into the skin without leaving a sticky residue.',
 'Apply generously to clean, dry skin after sun exposure. Gently massage into the skin until fully absorbed. Reapply as needed to maintain a cooling and hydrating effect.',
 4.6, 433, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- Product 18: Dr. G Bright Toning Up Tinted Sunscreen
INSERT INTO products (sku, legacy_id, slug, name, brand_id, category_id, product_type_id, skin_type, price, stock_quantity, short_description, product_detail, benefits, how_to_use, rating_cached, review_count_cached, is_best_seller, is_new_arrival, published_at, status) VALUES
('GC-018', 'Tone-Up-Glow-Sunscreen-SPF-45', 'tone-up-glow-sunscreen-spf-45',
 'Dr. G Bright Toning Up Tinted Sunscreen',
 @brand_id, @cat_suncare, @type_sunscreens, 'All Skin Types', 0.00, 27,
 'Dr. G''s Bright Toning Up Tinted Sunscreen is a lightweight, silky matte tinted sunscreen that is safe even for acne-prone skin. As a skin-brightening SPF cream, this everyday sunscreen helps brighten the complexion, supports dull skin, and targets hyperpigmentation while providing high UVA/UVB protection.',
 'Recommended for all skin types, including acne-prone and normal skin.\nTarget concerns:\n- Dullness\n- Hyperpigmentation\n- Excess Sebum\nScent: Unscented.\nTexture: Silky matte finish, non-sticky cream.\nSun Protection Factor: SPF 50.\nSize: 50ml / 1.69 fl oz.\nFeatures: Water resistant, mild tone-up effect, paraben-free, contains Tannin Complex for pore refinement.',
 '- Brightening & Even Skin Tone: Infused with Vitamin C and Niacinamide to help brighten dull skin and support hyperpigmentation.\n- High UV & Antioxidant Protection: Provides strong broad-spectrum protection along with Pycnogenol benefits to safeguard the skin.\n- Sebum & Pore Control: Features a Tannin Complex that offers all-day sebum support and pore refinement for a clean, matte look.',
 'Apply an index finger-length amount evenly to the face, neck, and other areas exposed to sunlight as the last step of your skincare routine.',
 4.8, 162, 0, 1, NOW(), 'active')
ON DUPLICATE KEY UPDATE
  name=VALUES(name), brand_id=VALUES(brand_id), category_id=VALUES(category_id), product_type_id=VALUES(product_type_id),
  skin_type=VALUES(skin_type), price=VALUES(price), stock_quantity=VALUES(stock_quantity),
  short_description=VALUES(short_description), product_detail=VALUES(product_detail),
  benefits=VALUES(benefits), how_to_use=VALUES(how_to_use),
  rating_cached=VALUES(rating_cached), review_count_cached=VALUES(review_count_cached),
  is_best_seller=VALUES(is_best_seller), is_new_arrival=VALUES(is_new_arrival), status=VALUES(status);

-- -----------------------------------------------------------
-- 5. Product Images
-- -----------------------------------------------------------
-- Delete existing images for re-runnability, then re-insert.
-- This is safe because product_images is fully dependent on products.
DELETE pi FROM product_images pi
  INNER JOIN products p ON pi.product_id = p.id
  WHERE p.sku IN ('GC-001','GC-002','GC-003','GC-004','GC-005','GC-006','GC-007','GC-008','GC-009','GC-010','GC-011','GC-012','GC-013','GC-014','GC-015','GC-016','GC-017','GC-018');

-- Product 1 images (2)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Body-Lotion-Lavender-Patchouli'), 'images/Bodycare/Body-Lotion-Lavender-Patchouli/Body-Lotion-Lavender-Patchouli-1.png', 'Body Lotion Lavender Patchouli - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Body-Lotion-Lavender-Patchouli'), 'images/Bodycare/Body-Lotion-Lavender-Patchouli/Body-Lotion-Lavender-Patchouli-2.png', 'Body Lotion Lavender Patchouli - Gallery', 1, 0);

-- Product 2 images (3)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Ceramides-Restore-Hand-Cream'), 'images/Bodycare/Ceramides-Restore-Hand-Cream/Ceramides-Restore-Hand-Cream-1.png', 'Ceramides Restore Hand Cream - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Ceramides-Restore-Hand-Cream'), 'images/Bodycare/Ceramides-Restore-Hand-Cream/Ceramides-Restore-Hand-Cream-2.png', 'Ceramides Restore Hand Cream - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Ceramides-Restore-Hand-Cream'), 'images/Bodycare/Ceramides-Restore-Hand-Cream/Ceramides-Restore-Hand-Cream-3.png', 'Ceramides Restore Hand Cream - Gallery 2', 2, 0);

-- Product 3 images (3)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Eucalyptus-Purifying-Body-Wash'), 'images/Bodycare/Eucalyptus-Purifying-Body-Wash/Eucalyptus-Purifying-Body-Wash-1.png', 'Eucalyptus Purifying Body Wash - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Eucalyptus-Purifying-Body-Wash'), 'images/Bodycare/Eucalyptus-Purifying-Body-Wash/Eucalyptus-Purifying-Body-Wash-2.png', 'Eucalyptus Purifying Body Wash - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Eucalyptus-Purifying-Body-Wash'), 'images/Bodycare/Eucalyptus-Purifying-Body-Wash/Eucalyptus-Purifying-Body-Wash-3.png', 'Eucalyptus Purifying Body Wash - Gallery 2', 2, 0);

-- Product 4 images (3)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Nourishing-Shea-Body-Butter'), 'images/Bodycare/Nourishing-Shea-Body-Butter/Nourishing-Shea-Body-Butter-1.png', 'Nourishing Shea Body Butter - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Nourishing-Shea-Body-Butter'), 'images/Bodycare/Nourishing-Shea-Body-Butter/Nourishing-Shea-Body-Butter-2.png', 'Nourishing Shea Body Butter - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Nourishing-Shea-Body-Butter'), 'images/Bodycare/Nourishing-Shea-Body-Butter/Nourishing-Shea-Body-Butter-3.png', 'Nourishing Shea Body Butter - Gallery 2', 2, 0);

-- Product 5 images (3)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Bamboo-Ultra-Hydrating-Toner'), 'images/Skincare/Bamboo-Ultra-Hydrating-Toner/Bamboo-Ultra-Hydrating-Toner-1.png', 'Bamboo Ultra Hydrating Toner - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Bamboo-Ultra-Hydrating-Toner'), 'images/Skincare/Bamboo-Ultra-Hydrating-Toner/Bamboo-Ultra-Hydrating-Toner-2.png', 'Bamboo Ultra Hydrating Toner - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Bamboo-Ultra-Hydrating-Toner'), 'images/Skincare/Bamboo-Ultra-Hydrating-Toner/Bamboo-Ultra-Hydrating-Toner-3.png', 'Bamboo Ultra Hydrating Toner - Gallery 2', 2, 0);

-- Product 6 images (3)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Birch-Moisturizing-Soothing-Gel'), 'images/Skincare/Birch-Moisturizing-Soothing-Gel/Birch-Moisturizing-Soothing-Gel-1.png', 'Birch Moisturizing Soothing Gel - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Birch-Moisturizing-Soothing-Gel'), 'images/Skincare/Birch-Moisturizing-Soothing-Gel/Birch-Moisturizing-Soothing-Gel-2.png', 'Birch Moisturizing Soothing Gel - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Birch-Moisturizing-Soothing-Gel'), 'images/Skincare/Birch-Moisturizing-Soothing-Gel/Birch-Moisturizing-Soothing-Gel-3.png', 'Birch Moisturizing Soothing Gel - Gallery 2', 2, 0);

-- Product 7 images (4)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Centella-Cica-Calming-Toner'), 'images/Skincare/Centella-Cica-Calming-Toner/Centella-Cica-Calming-Toner-1.png', 'Centella Cica Calming Toner - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Centella-Cica-Calming-Toner'), 'images/Skincare/Centella-Cica-Calming-Toner/Centella-Cica-Calming-Toner-2.png', 'Centella Cica Calming Toner - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Centella-Cica-Calming-Toner'), 'images/Skincare/Centella-Cica-Calming-Toner/Centella-Cica-Calming-Toner-3.png', 'Centella Cica Calming Toner - Gallery 2', 2, 0),
((SELECT id FROM products WHERE legacy_id = 'Centella-Cica-Calming-Toner'), 'images/Skincare/Centella-Cica-Calming-Toner/Centella-Cica-Calming-Toner-4.png', 'Centella Cica Calming Toner - Gallery 3', 3, 0);

-- Product 8 images (3)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Green-Tea-Deep-Cleansing'), 'images/Skincare/Green-Tea-Deep-Cleansing/Green-Tea-Deep-Cleansing-1.png', 'Green Tea Deep Cleansing - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Green-Tea-Deep-Cleansing'), 'images/Skincare/Green-Tea-Deep-Cleansing/Green-Tea-Deep-Cleansing-2.png', 'Green Tea Deep Cleansing - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Green-Tea-Deep-Cleansing'), 'images/Skincare/Green-Tea-Deep-Cleansing/Green-Tea-Deep-Cleansing-3.png', 'Green Tea Deep Cleansing - Gallery 2', 2, 0);

-- Product 9 images (3)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Mugwort-Calming-Cream'), 'images/Skincare/Mugwort-Calming-Cream/Mugwort-Calming-Cream-1.png', 'Mugwort Calming Cream - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Mugwort-Calming-Cream'), 'images/Skincare/Mugwort-Calming-Cream/Mugwort-Calming-Cream-2.png', 'Mugwort Calming Cream - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Mugwort-Calming-Cream'), 'images/Skincare/Mugwort-Calming-Cream/Mugwort-Calming-Cream-3.png', 'Mugwort Calming Cream - Gallery 2', 2, 0);

-- Product 10 images (4)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Rice-Water-Bright'), 'images/Skincare/Rice-Water-Bright/Rice-Water-Bright-1.png', 'Rice Water Bright - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Rice-Water-Bright'), 'images/Skincare/Rice-Water-Bright/Rice-Water-Bright-2.png', 'Rice Water Bright - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Rice-Water-Bright'), 'images/Skincare/Rice-Water-Bright/Rice-Water-Bright-3.png', 'Rice Water Bright - Gallery 2', 2, 0),
((SELECT id FROM products WHERE legacy_id = 'Rice-Water-Bright'), 'images/Skincare/Rice-Water-Bright/Rice-Water-Bright-4.png', 'Rice Water Bright - Gallery 3', 3, 0);

-- Product 11 images (3)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Snail-Mucin-96%-Repair-Essence'), 'images/Skincare/Snail-Mucin-96%25-Repair-Essence/Snail-Mucin-96%25-Repair-Essence-1.png', 'Snail Mucin 96% Repair Essence - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Snail-Mucin-96%-Repair-Essence'), 'images/Skincare/Snail-Mucin-96%25-Repair-Essence/Snail-Mucin-96%25-Repair-Essence-2.png', 'Snail Mucin 96% Repair Essence - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Snail-Mucin-96%-Repair-Essence'), 'images/Skincare/Snail-Mucin-96%25-Repair-Essence/Snail-Mucin-96%25-Repair-Essence-3.png', 'Snail Mucin 96% Repair Essence - Gallery 2', 2, 0);

-- Product 12 images (3)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'The-Ordinary-Niacinamide-10%'), 'images/Skincare/The-Ordinary-Niacinamide-10%25/The-Ordinary-Niacinamide-10%25-1.png', 'The Ordinary Niacinamide 10% - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'The-Ordinary-Niacinamide-10%'), 'images/Skincare/The-Ordinary-Niacinamide-10%25/The-Ordinary-Niacinamide-10%25-2.png', 'The Ordinary Niacinamide 10% - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'The-Ordinary-Niacinamide-10%'), 'images/Skincare/The-Ordinary-Niacinamide-10%25/The-Ordinary-Niacinamide-10%25-3.png', 'The Ordinary Niacinamide 10% - Gallery 2', 2, 0);

-- Product 13 images (4)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Vitamin-C-15%-Brightening-Ampoule'), 'images/Skincare/Vitamin-C-15%25-Brightening-Ampoule/Vitamin-C-15%25-Brightening-Ampoule-1.png', 'Vitamin C 15% Brightening Ampoule - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Vitamin-C-15%-Brightening-Ampoule'), 'images/Skincare/Vitamin-C-15%25-Brightening-Ampoule/Vitamin-C-15%25-Brightening-Ampoule-2.png', 'Vitamin C 15% Brightening Ampoule - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Vitamin-C-15%-Brightening-Ampoule'), 'images/Skincare/Vitamin-C-15%25-Brightening-Ampoule/Vitamin-C-15%25-Brightening-Ampoule-3.png', 'Vitamin C 15% Brightening Ampoule - Gallery 2', 2, 0),
((SELECT id FROM products WHERE legacy_id = 'Vitamin-C-15%-Brightening-Ampoule'), 'images/Skincare/Vitamin-C-15%25-Brightening-Ampoule/Vitamin-C-15%25-Brightening-Ampoule-4.png', 'Vitamin C 15% Brightening Ampoule - Gallery 3', 3, 0);

-- Product 14 images (3)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Volcanic-Sea-Clay-Detox-Masque'), 'images/Skincare/Volcanic-Sea-Clay-Detox-Masque/Volcanic-Sea-Clay-Detox-Masque-1.png', 'Volcanic Sea Clay Detox Masque - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Volcanic-Sea-Clay-Detox-Masque'), 'images/Skincare/Volcanic-Sea-Clay-Detox-Masque/Volcanic-Sea-Clay-Detox-Masque-2.png', 'Volcanic Sea Clay Detox Masque - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Volcanic-Sea-Clay-Detox-Masque'), 'images/Skincare/Volcanic-Sea-Clay-Detox-Masque/Volcanic-Sea-Clay-Detox-Masque-3.png', 'Volcanic Sea Clay Detox Masque - Gallery 2', 2, 0);

-- Product 15 images (3)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Invisible-Shield-Daily-UV-Sunscreen-SPF-50'), 'images/Suncare/Invisible-Shield-Daily-UV-Sunscreen-SPF-50/Invisible-Shield-Daily-UV-Sunscreen-SPF-50-1.png', 'Invisible Shield Sunscreen SPF 50 - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Invisible-Shield-Daily-UV-Sunscreen-SPF-50'), 'images/Suncare/Invisible-Shield-Daily-UV-Sunscreen-SPF-50/Invisible-Shield-Daily-UV-Sunscreen-SPF-50-2.png', 'Invisible Shield Sunscreen SPF 50 - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Invisible-Shield-Daily-UV-Sunscreen-SPF-50'), 'images/Suncare/Invisible-Shield-Daily-UV-Sunscreen-SPF-50/Invisible-Shield-Daily-UV-Sunscreen-SPF-50-3.png', 'Invisible Shield Sunscreen SPF 50 - Gallery 2', 2, 0);

-- Product 16 images (3)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Mineral-Sport-Protection-Sunscreen-SPF-50'), 'images/Suncare/Mineral-Sport-Protection-Sunscreen-SPF-50/Mineral-Sport-Protection-Sunscreen-SPF-50-1.png', 'Mineral Sport Sunscreen SPF 50 - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Mineral-Sport-Protection-Sunscreen-SPF-50'), 'images/Suncare/Mineral-Sport-Protection-Sunscreen-SPF-50/Mineral-Sport-Protection-Sunscreen-SPF-50-2.png', 'Mineral Sport Sunscreen SPF 50 - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Mineral-Sport-Protection-Sunscreen-SPF-50'), 'images/Suncare/Mineral-Sport-Protection-Sunscreen-SPF-50/Mineral-Sport-Protection-Sunscreen-SPF-50-3.png', 'Mineral Sport Sunscreen SPF 50 - Gallery 2', 2, 0);

-- Product 17 images (1 - no gallery)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Soothing-Aloe-Vera-After-Sun-Gel'), 'images/Suncare/Soothing-Aloe-Vera-After-Sun-Gel/Soothing-Aloe-Vera-After-Sun-Gel-1.png', 'Soothing Aloe Vera After Sun Gel - Main', 0, 1);

-- Product 18 images (3)
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
((SELECT id FROM products WHERE legacy_id = 'Tone-Up-Glow-Sunscreen-SPF-45'), 'images/Suncare/Tone-Up-Glow-Sunscreen-SPF-45/Tone-Up-Glow-Sunscreen-SPF-45-1.png', 'Tone Up Glow Sunscreen SPF 45 - Main', 0, 1),
((SELECT id FROM products WHERE legacy_id = 'Tone-Up-Glow-Sunscreen-SPF-45'), 'images/Suncare/Tone-Up-Glow-Sunscreen-SPF-45/Tone-Up-Glow-Sunscreen-SPF-45-2.png', 'Tone Up Glow Sunscreen SPF 45 - Gallery 1', 1, 0),
((SELECT id FROM products WHERE legacy_id = 'Tone-Up-Glow-Sunscreen-SPF-45'), 'images/Suncare/Tone-Up-Glow-Sunscreen-SPF-45/Tone-Up-Glow-Sunscreen-SPF-45-3.png', 'Tone Up Glow Sunscreen SPF 45 - Gallery 2', 2, 0);
