-- 008_product_tags.sql
-- Upgrade existing catalogs to one canonical, optional display tag per product.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS product_tags (
    code       VARCHAR(32) PRIMARY KEY,
    label      VARCHAR(64) NOT NULL,
    is_active  TINYINT(1)  NOT NULL DEFAULT 1,
    sort_order INT         NOT NULL DEFAULT 0,
    created_at DATETIME    DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO product_tags (code, label, is_active, sort_order) VALUES
    ('NEW', 'NEW', 1, 10),
    ('SALE', 'SALE', 1, 20),
    ('BEST_SELLER', 'BEST SELLER', 1, 30)
ON DUPLICATE KEY UPDATE
    label = VALUES(label),
    sort_order = VALUES(sort_order);

SET @has_display_tag = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'display_tag_code'
);
SET @statement = IF(
    @has_display_tag = 0,
    'ALTER TABLE products ADD COLUMN display_tag_code VARCHAR(32) NULL',
    'SELECT 1'
);
PREPARE migration_statement FROM @statement;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @has_new_flag = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'is_new_arrival'
);
SET @has_best_flag = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'is_best_seller'
);
SET @statement = IF(
    @has_new_flag = 1 AND @has_best_flag = 1,
    'UPDATE products SET display_tag_code = CASE WHEN is_new_arrival = 1 THEN ''NEW'' WHEN is_best_seller = 1 THEN ''BEST_SELLER'' ELSE NULL END WHERE display_tag_code IS NULL',
    'SELECT 1'
);
PREPARE migration_statement FROM @statement;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

-- The bundled legacy seed marked every default item as new. Curate that known
-- fixture so tags remain exceptional while preserving unrelated Admin products.
SET @curate_bundled_tags = IF(
    @has_new_flag = 1 AND @has_best_flag = 1,
    'UPDATE products SET display_tag_code = CASE WHEN sku = ''GC-001'' THEN ''NEW'' WHEN sku IN (''GC-005'', ''GC-006'', ''GC-009'') THEN ''BEST_SELLER'' ELSE NULL END WHERE sku REGEXP ''^GC-[0-9]{3}$''',
    'SELECT 1'
);
PREPARE migration_statement FROM @curate_bundled_tags;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @has_tag_foreign_key = (
    SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products'
      AND COLUMN_NAME = 'display_tag_code' AND REFERENCED_TABLE_NAME = 'product_tags'
);
SET @statement = IF(
    @has_tag_foreign_key = 0,
    'ALTER TABLE products ADD CONSTRAINT fk_products_display_tag FOREIGN KEY (display_tag_code) REFERENCES product_tags(code) ON UPDATE CASCADE ON DELETE RESTRICT',
    'SELECT 1'
);
PREPARE migration_statement FROM @statement;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @statement = IF(
    @has_new_flag = 1,
    'ALTER TABLE products DROP COLUMN is_new_arrival',
    'SELECT 1'
);
PREPARE migration_statement FROM @statement;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @statement = IF(
    @has_best_flag = 1,
    'ALTER TABLE products DROP COLUMN is_best_seller',
    'SELECT 1'
);
PREPARE migration_statement FROM @statement;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;
