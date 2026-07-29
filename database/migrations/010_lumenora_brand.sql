USE lumenora;

START TRANSACTION;

UPDATE brands
SET name = 'Lumenora',
    slug = 'lumenora',
    is_active = 1
WHERE slug = 'glowcare'
   OR name = 'GlowCare';

COMMIT;
