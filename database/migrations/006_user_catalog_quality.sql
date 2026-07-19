-- 006_user_catalog_quality.sql
-- Keep incomplete products in the database for future Admin media completion,
-- but remove them from the User catalog until every primary image is present.
SET NAMES utf8mb4;

UPDATE products
SET status = 'inactive', updated_at = CURRENT_TIMESTAMP
WHERE legacy_id IN (
    'COSRX-Advanced-Snail-96-Mucin-Power-Essence',
    'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics',
    'Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam',
    'SKIN1004-Madagascar-Centella-Ampoule',
    'Round-Lab-1025-Dokdo-Toner',
    'Purito-Seoul-Oat-in-Calming-Gel-Cream',
    'Im-From-Mugwort-Mask',
    'Isntree-Hyaluronic-Acid-Watery-Sun-Gel-SPF50',
    'Summer-Fridays-Lip-Butter-Balm-Vanilla-Beige',
    'Coola-Liplux-Classic-Lip-Balm-SPF-30'
);

UPDATE products
SET name = CONVERT(0x47656e746c652047656e697573e284a220426172726965722043617265205261706964205265736375652048616e6420437265616d USING utf8mb4),
    updated_at = CURRENT_TIMESTAMP
WHERE legacy_id = 'Ceramides-Restore-Hand-Cream';

UPDATE products
SET short_description = CONVERT(0x412066726573682c206c6f772d666f616d20636c65616e73696e672067656c20746861742068656c7073206c6966742065786365737320736562756d20616e64206461696c792072657369647565207768696c652068656172746c656166206b656570732074686520636c65616e7365206665656c696e672063616c6de280946e6f742073717565616b79206f722073747269707065642e USING utf8mb4),
    updated_at = CURRENT_TIMESTAMP
WHERE legacy_id = 'Anua-Heartleaf-Quercetinol-Pore-Deep-Cleansing-Foam';

UPDATE products
SET short_description = CONVERT(0x4120776173682d6f6666206d7567776f727420636c61792d67656c206d61736b2064657369676e656420746f2068656c7020726566696e6520746865206c6f6f6b206f6620636f6e676573746564206172656173207768696c65206c656176696e6720736b696e206665656c696e6720636c656172657220616e6420726566726573686564e280946e6f74207469676874206f722073747269707065642e USING utf8mb4),
    updated_at = CURRENT_TIMESTAMP
WHERE legacy_id = 'Im-From-Mugwort-Mask';
