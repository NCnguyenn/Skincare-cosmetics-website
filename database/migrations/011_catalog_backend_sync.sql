-- 011_catalog_backend_sync.sql
-- Reconcile the approved User catalog visibility policy and remove one stale
-- gallery path that no longer exists on disk.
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

DELETE FROM product_images
WHERE image_path = 'images/Suncare/Soothing-Aloe-Vera-After-Sun-Gel/Soothing-Aloe-Vera-After-Sun-Gel-2.png';
