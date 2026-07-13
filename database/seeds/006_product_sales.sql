USE lumenora;

-- Active product-level sale edit. Re-running this seed refreshes the same
-- five products without creating duplicates.
INSERT INTO product_sales (product_id, sale_price, starts_at, ends_at, is_active)
SELECT p.id, 20.00, NOW() - INTERVAL 1 DAY, NOW() + INTERVAL 30 DAY, 1
FROM products p
WHERE p.legacy_id = 'COSRX-Advanced-Snail-96-Mucin-Power-Essence'
ON DUPLICATE KEY UPDATE
    sale_price = VALUES(sale_price),
    starts_at = VALUES(starts_at),
    ends_at = VALUES(ends_at),
    is_active = VALUES(is_active);

INSERT INTO product_sales (product_id, sale_price, starts_at, ends_at, is_active)
SELECT p.id, 14.40, NOW() - INTERVAL 1 DAY, NOW() + INTERVAL 30 DAY, 1
FROM products p
WHERE p.legacy_id = 'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics'
ON DUPLICATE KEY UPDATE
    sale_price = VALUES(sale_price),
    starts_at = VALUES(starts_at),
    ends_at = VALUES(ends_at),
    is_active = VALUES(is_active);

INSERT INTO product_sales (product_id, sale_price, starts_at, ends_at, is_active)
SELECT p.id, 3.84, NOW() - INTERVAL 1 DAY, NOW() + INTERVAL 30 DAY, 1
FROM products p
WHERE p.legacy_id = 'Invisible-Shield-Daily-UV-Sunscreen-SPF-50'
ON DUPLICATE KEY UPDATE
    sale_price = VALUES(sale_price),
    starts_at = VALUES(starts_at),
    ends_at = VALUES(ends_at),
    is_active = VALUES(is_active);

INSERT INTO product_sales (product_id, sale_price, starts_at, ends_at, is_active)
SELECT p.id, 17.00, NOW() - INTERVAL 1 DAY, NOW() + INTERVAL 30 DAY, 1
FROM products p
WHERE p.legacy_id = 'SKIN1004-Madagascar-Centella-Ampoule'
ON DUPLICATE KEY UPDATE
    sale_price = VALUES(sale_price),
    starts_at = VALUES(starts_at),
    ends_at = VALUES(ends_at),
    is_active = VALUES(is_active);

INSERT INTO product_sales (product_id, sale_price, starts_at, ends_at, is_active)
SELECT p.id, 26.00, NOW() - INTERVAL 1 DAY, NOW() + INTERVAL 30 DAY, 1
FROM products p
WHERE p.legacy_id = 'Im-From-Mugwort-Mask'
ON DUPLICATE KEY UPDATE
    sale_price = VALUES(sale_price),
    starts_at = VALUES(starts_at),
    ends_at = VALUES(ends_at),
    is_active = VALUES(is_active);

INSERT INTO product_sales (product_id, sale_price, starts_at, ends_at, is_active)
SELECT p.id, 19.00, NOW() - INTERVAL 1 DAY, NOW() + INTERVAL 30 DAY, 1
FROM products p
WHERE p.legacy_id = 'Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50'
ON DUPLICATE KEY UPDATE
    sale_price = VALUES(sale_price),
    starts_at = VALUES(starts_at),
    ends_at = VALUES(ends_at),
    is_active = VALUES(is_active);
