USE lumenora;

INSERT INTO blog_categories (name, slug) VALUES ('Ingredients', 'ingredients') ON DUPLICATE KEY UPDATE name=VALUES(name);
INSERT INTO blog_categories (name, slug) VALUES ('Trends', 'trends') ON DUPLICATE KEY UPDATE name=VALUES(name);
INSERT INTO blog_categories (name, slug) VALUES ('Routines', 'routines') ON DUPLICATE KEY UPDATE name=VALUES(name);
INSERT INTO blog_categories (name, slug) VALUES ('Suncare', 'suncare') ON DUPLICATE KEY UPDATE name=VALUES(name);
INSERT INTO blog_categories (name, slug) VALUES ('Skin Health', 'skin-health') ON DUPLICATE KEY UPDATE name=VALUES(name);
INSERT INTO blog_categories (name, slug) VALUES ('Bodycare', 'bodycare') ON DUPLICATE KEY UPDATE name=VALUES(name);

SET @cat_id = (SELECT id FROM blog_categories WHERE slug = 'ingredients');
INSERT INTO blog_posts (slug, title, author_name, category_id, cover_image_path, content_html, published_at, status)
VALUES ('niacinamide-power', 'The Power of Niacinamide: Fading Dark Spots and Beyond', 'Dr. Sarah Jenkins', @cat_id, 'images/blog/blog_niacinamide_1783691925286.png', '<p>Niacinamide, also known as Vitamin B3, has taken the skincare world by storm, and for good reason. It\'s a highly versatile, well-tolerated ingredient that addresses a multitude of skin concerns, particularly hyperpigmentation and uneven texture.</p><h3>How It Works</h3><p>Unlike exfoliating acids that slough off the top layer of skin, niacinamide works by inhibiting the transfer of melanin (pigment) to the skin\'s surface. This makes it an incredibly gentle yet effective option for fading dark spots, post-acne marks, and overall dullness without causing irritation.</p><h3>Beyond Brightening</h3><p>Its benefits don\'t stop at brightening. Niacinamide is renowned for its ability to strengthen the skin\'s barrier by boosting ceramide production. A stronger barrier means better moisture retention and less sensitivity. Additionally, it helps regulate sebum production, making it a fantastic ingredient for oily and acne-prone skin types.</p>', '2026-07-01 00:00:00', 'published')
ON DUPLICATE KEY UPDATE title=VALUES(title), content_html=VALUES(content_html), cover_image_path=VALUES(cover_image_path);

SET @post_id = (SELECT id FROM blog_posts WHERE slug = 'niacinamide-power');
INSERT IGNORE INTO blog_post_links (post_id, label, url, sort_order) VALUES (@post_id, 'Allure: Everything You Need to Know About Niacinamide', 'https://www.allure.com/story/niacinamide-skin-care-benefits', 0);
INSERT IGNORE INTO blog_post_links (post_id, label, url, sort_order) VALUES (@post_id, 'Healthline: 5 Benefits of Niacinamide', 'https://www.healthline.com/health/beauty-skin-care/niacinamide', 1);
SET @prod_id = (SELECT id FROM products WHERE legacy_id = 'The-Ordinary-Niacinamide-10%');
INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, 0);

SET @cat_id = (SELECT id FROM blog_categories WHERE slug = 'trends');
INSERT INTO blog_posts (slug, title, author_name, category_id, cover_image_path, content_html, published_at, status)
VALUES ('snail-mucin-trend', 'Why Snail Mucin is the Skincare Ingredient You Can\'t Ignore', 'Emily Chen', @cat_id, 'images/blog/blog_snail_mucin_1783691935704.png', '<p>If you\'ve been following K-Beauty trends over the last decade, you\'ve undoubtedly encountered snail mucin. While the idea of applying snail secretion to your face might initially sound strange, its clinical benefits are undeniable.</p><h3>The Science of Slime</h3><p>Snail mucin is naturally rich in glycoproteins, hyaluronic acid, and glycolic acid—all powerhouse ingredients for the skin. In nature, snails use this mucin to protect their bodies from cuts and bacteria as they slide across rough surfaces. When applied to human skin, it offers similar reparative and protective benefits.</p><h3>Intense Healing and Hydration</h3><p>It is exceptionally effective at repairing a compromised skin barrier, calming inflammation, and delivering deep hydration. For those struggling with acne scars or severe dehydration, incorporating a snail mucin essence can provide an instant plumping effect and accelerate the skin\'s natural healing process.</p>', '2026-06-25 00:00:00', 'published')
ON DUPLICATE KEY UPDATE title=VALUES(title), content_html=VALUES(content_html), cover_image_path=VALUES(cover_image_path);

SET @post_id = (SELECT id FROM blog_posts WHERE slug = 'snail-mucin-trend');
INSERT IGNORE INTO blog_post_links (post_id, label, url, sort_order) VALUES (@post_id, 'Byrdie: What Does Snail Mucin Actually Do?', 'https://www.byrdie.com/snail-mucin-for-skin-4768132', 0);
SET @prod_id = (SELECT id FROM products WHERE legacy_id = 'Snail-Mucin-96%-Repair-Essence');
INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, 0);

SET @cat_id = (SELECT id FROM blog_categories WHERE slug = 'routines');
INSERT INTO blog_posts (slug, title, author_name, category_id, cover_image_path, content_html, published_at, status)
VALUES ('double-cleansing-guide', 'The Ultimate Guide to Double Cleansing', 'Lumenora Editorial', @cat_id, 'images/blog/blog_double_cleanse_1783691945223.png', '<p>Double cleansing is the cornerstone of any effective skincare routine, heavily popularized by Asian beauty philosophies. If you wear sunscreen or makeup daily, a single pass with a traditional cleanser simply isn\'t enough to thoroughly clean your pores.</p><h3>Step 1: The Oil Cleanser</h3><p>The first step involves an oil-based cleanser (or cleansing balm). Remember the scientific principle that \'like dissolves like\'? An oil cleanser breaks down oil-based impurities such as sebum, SPF, and stubborn waterproof makeup without stripping the skin\'s natural moisture.</p><h3>Step 2: The Water Cleanser</h3><p>Once the oil and makeup have been emulsified and rinsed away, you follow up with a water-based cleanser (foam or gel). This second step removes water-based impurities like sweat, dirt, and pollution. The result? A perfectly clean canvas that is fully prepared to absorb your expensive serums and moisturizers.</p>', '2026-06-18 00:00:00', 'published')
ON DUPLICATE KEY UPDATE title=VALUES(title), content_html=VALUES(content_html), cover_image_path=VALUES(cover_image_path);

SET @post_id = (SELECT id FROM blog_posts WHERE slug = 'double-cleansing-guide');
INSERT IGNORE INTO blog_post_links (post_id, label, url, sort_order) VALUES (@post_id, 'Vogue: Is Double Cleansing Really Necessary?', 'https://www.vogue.com/article/double-cleansing-skin-care-routine', 0);
INSERT IGNORE INTO blog_post_links (post_id, label, url, sort_order) VALUES (@post_id, 'Healthline: The Double Cleanse Method', 'https://www.healthline.com/health/beauty-skin-care/double-cleansing', 1);
SET @prod_id = (SELECT id FROM products WHERE legacy_id = 'Green-Tea-Deep-Cleansing');
INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, 0);
SET @prod_id = (SELECT id FROM products WHERE legacy_id = 'Rice-Water-Bright');
INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, 1);

SET @cat_id = (SELECT id FROM blog_categories WHERE slug = 'suncare');
INSERT INTO blog_posts (slug, title, author_name, category_id, cover_image_path, content_html, published_at, status)
VALUES ('sunscreen-defense', 'Sunscreen: Your Ultimate Defense Against Premature Aging', 'Dr. Michael Ross', @cat_id, 'images/blog/blog_sunscreen_1783691955639.png', '<p>It\'s the most repetitive piece of advice in the beauty industry, but for good reason: wearing sunscreen every single day is non-negotiable. Up to 90% of visible skin aging—including wrinkles, fine lines, and sun spots—is caused by UV exposure.</p><h3>UVA vs. UVB</h3><p>It\'s important to understand what you\'re protecting against. UVB rays are responsible for sunburns, while UVA rays penetrate deeper into the dermis, destroying collagen and elastin over time. You need a \'Broad Spectrum\' sunscreen to defend against both.</p><h3>The Daily Commitment</h3><p>Applying sunscreen should be the final step of your morning routine, rain or shine. Modern formulations have evolved past the thick, greasy, white-cast inducing creams of the past. Today\'s fluids and invisible gels make daily application a luxurious, seamless experience.</p>', '2026-06-10 00:00:00', 'published')
ON DUPLICATE KEY UPDATE title=VALUES(title), content_html=VALUES(content_html), cover_image_path=VALUES(cover_image_path);

SET @post_id = (SELECT id FROM blog_posts WHERE slug = 'sunscreen-defense');
INSERT IGNORE INTO blog_post_links (post_id, label, url, sort_order) VALUES (@post_id, 'Skin Cancer Foundation: Sunscreen Guidelines', 'https://www.skincancer.org/skin-cancer-prevention/sun-protection/sunscreen/', 0);
SET @prod_id = (SELECT id FROM products WHERE legacy_id = 'Invisible-Shield-Daily-UV-Sunscreen-SPF-50');
INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, 0);
SET @prod_id = (SELECT id FROM products WHERE legacy_id = 'Tone-Up-Glow-Sunscreen-SPF-45');
INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, 1);

SET @cat_id = (SELECT id FROM blog_categories WHERE slug = 'skin-health');
INSERT INTO blog_posts (slug, title, author_name, category_id, cover_image_path, content_html, published_at, status)
VALUES ('skin-barrier-repair', 'How to Repair a Damaged Skin Barrier', 'Emily Chen', @cat_id, 'images/blog/blog_skin_barrier_1783691974387.png', '<p>Is your skin suddenly reacting to products you\'ve used for years? Are you experiencing unexplained redness, flaking, or a tight, stinging sensation? You likely have a damaged skin barrier.</p><h3>What is the Moisture Barrier?</h3><p>The stratum corneum, your skin\'s outermost layer, acts as a protective brick-and-mortar wall. The \'bricks\' are your skin cells, and the \'mortar\' consists of lipids (ceramides, cholesterol, and fatty acids). When this barrier is compromised by over-exfoliation, harsh weather, or alkaline cleansers, moisture escapes (TEWL) and irritants enter easily.</p><h3>The Road to Recovery</h3><p>To fix it, you must strip your routine back to the basics: a gentle cleanser, a restorative moisturizer, and sunscreen. Look for ingredients that mimic the skin\'s natural lipids, like ceramides, alongside soothing botanicals like Mugwort or Centella Asiatica to reduce inflammation.</p>', '2026-06-02 00:00:00', 'published')
ON DUPLICATE KEY UPDATE title=VALUES(title), content_html=VALUES(content_html), cover_image_path=VALUES(cover_image_path);

SET @post_id = (SELECT id FROM blog_posts WHERE slug = 'skin-barrier-repair');
INSERT IGNORE INTO blog_post_links (post_id, label, url, sort_order) VALUES (@post_id, 'Byrdie: Signs of a Damaged Skin Barrier', 'https://www.byrdie.com/damaged-skin-barrier-5192135', 0);
SET @prod_id = (SELECT id FROM products WHERE legacy_id = 'Mugwort-Calming-Cream');
INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, 0);
SET @prod_id = (SELECT id FROM products WHERE legacy_id = 'Ceramides-Restore-Hand-Cream');
INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, 1);

SET @cat_id = (SELECT id FROM blog_categories WHERE slug = 'routines');
INSERT INTO blog_posts (slug, title, author_name, category_id, cover_image_path, content_html, published_at, status)
VALUES ('deep-hydration-winter', 'Building a Deep Hydration Routine for Dry Skin', 'Lumenora Editorial', @cat_id, 'images/blog/blog_hydration_1783691982659.png', '<p>When the humidity drops, your skin\'s hydration levels plummet. Dehydrated skin looks dull, exacerbates fine lines, and feels uncomfortable. Combatting this requires more than just slapping on a thick cream.</p><h3>Layering is Key</h3><p>The secret to deep, lasting hydration is the \'layering\' technique. Start with a humectant-rich, watery toner (like those containing Bamboo Extract or Hyaluronic Acid) applied to damp skin. This binds water to your skin cells. Follow immediately with an essence or lightweight gel.</p><h3>Seal It In</h3><p>Finally, you must seal in that hydration with an occlusive moisturizer. Occlusives create a physical barrier on the skin to prevent the water you just added from evaporating. This multi-layered approach ensures your skin remains plump and dewy from morning until night.</p>', '2026-05-20 00:00:00', 'published')
ON DUPLICATE KEY UPDATE title=VALUES(title), content_html=VALUES(content_html), cover_image_path=VALUES(cover_image_path);

SET @post_id = (SELECT id FROM blog_posts WHERE slug = 'deep-hydration-winter');
INSERT IGNORE INTO blog_post_links (post_id, label, url, sort_order) VALUES (@post_id, 'Allure: How to Hydrate Skin', 'https://www.allure.com/story/how-to-hydrate-skin', 0);
SET @prod_id = (SELECT id FROM products WHERE legacy_id = 'Bamboo-Ultra-Hydrating-Toner');
INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, 0);
SET @prod_id = (SELECT id FROM products WHERE legacy_id = 'Birch-Moisturizing-Soothing-Gel');
INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, 1);

SET @cat_id = (SELECT id FROM blog_categories WHERE slug = 'ingredients');
INSERT INTO blog_posts (slug, title, author_name, category_id, cover_image_path, content_html, published_at, status)
VALUES ('volcanic-clay-detox', 'The Detoxifying Benefits of Volcanic Clay', 'Dr. Sarah Jenkins', @cat_id, 'images/blog/blog_clay_mask_1783691993398.png', '<p>For centuries, volcanic clay has been utilized in beauty rituals worldwide for its exceptional purifying properties. If you struggle with congested pores, excess sebum, or environmental pollutants, it\'s an ingredient worth incorporating into your weekly regimen.</p><h3>A Magnetic Draw</h3><p>Volcanic clay is naturally negatively charged. Because many toxins and impurities in our skin are positively charged, the clay acts like a magnet, drawing them out from deep within the pores. It absorbs excess oil without completely stripping the skin of its necessary moisture.</p><h3>Mineral Infusion</h3><p>Beyond detoxification, high-quality volcanic clay is rich in essential minerals like magnesium, silica, and calcium. As the mask rests on your face, it infuses these skin-loving minerals back into the epidermis, leaving your complexion visibly brighter, tighter, and more refined.</p>', '2026-05-12 00:00:00', 'published')
ON DUPLICATE KEY UPDATE title=VALUES(title), content_html=VALUES(content_html), cover_image_path=VALUES(cover_image_path);

SET @post_id = (SELECT id FROM blog_posts WHERE slug = 'volcanic-clay-detox');
INSERT IGNORE INTO blog_post_links (post_id, label, url, sort_order) VALUES (@post_id, 'Harper\'s Bazaar: Why Clay Masks Are So Good For You', 'https://www.harpersbazaar.com/uk/beauty/skincare/a30149021/clay-mask-benefits/', 0);
SET @prod_id = (SELECT id FROM products WHERE legacy_id = 'Volcanic-Sea-Clay-Detox-Masque');
INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, 0);

SET @cat_id = (SELECT id FROM blog_categories WHERE slug = 'bodycare');
INSERT INTO blog_posts (slug, title, author_name, category_id, cover_image_path, content_html, published_at, status)
VALUES ('bodycare-essential', 'Bodycare: Why Your Routine Shouldn\'t Stop at Your Neck', 'Emily Chen', @cat_id, 'images/blog/blog_bodycare_1783692003230.png', '<p>We invest significant time and money into 10-step facial routines, yet often neglect the skin on the rest of our bodies. Bodycare is just as essential for maintaining overall skin health, preventing premature aging, and keeping your skin soft and resilient.</p><h3>The Daily Ritual</h3><p>A proper bodycare routine starts in the shower. Avoid harsh, alkaline soaps that strip your skin barrier. Instead, opt for nourishing, pH-balanced body cleansers. Immediately after stepping out of the shower—while your skin is still slightly damp—apply a rich body butter or lotion to lock in the moisture.</p><h3>Targeted Treatments</h3><p>Don\'t be afraid to bring facial ingredients down to your body. Ceramides, Shea Butter, and Dead Sea Salts are phenomenal for repairing dry patches on elbows, knees, and heels. Treating your body with the same respect as your face yields long-term, glowing results.</p>', '2026-05-05 00:00:00', 'published')
ON DUPLICATE KEY UPDATE title=VALUES(title), content_html=VALUES(content_html), cover_image_path=VALUES(cover_image_path);

SET @post_id = (SELECT id FROM blog_posts WHERE slug = 'bodycare-essential');
INSERT IGNORE INTO blog_post_links (post_id, label, url, sort_order) VALUES (@post_id, 'Vogue: The Rise of Bodycare', 'https://www.vogue.com/article/best-body-care-products', 0);
SET @prod_id = (SELECT id FROM products WHERE legacy_id = 'Body-Lotion-Lavender-Patchouli');
INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, 0);
SET @prod_id = (SELECT id FROM products WHERE legacy_id = 'Nourishing-Shea-Body-Butter');
INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, 1);
SET @prod_id = (SELECT id FROM products WHERE legacy_id = 'Eucalyptus-Purifying-Body-Wash');
INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, 2);
