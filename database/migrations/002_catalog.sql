USE lumenora;

-- ============================================================
-- 002_catalog.sql  –  Brands, Categories, Types, Products,
--                     Product Images, Inventory Movements
-- ============================================================

CREATE TABLE IF NOT EXISTS brands (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)    NOT NULL UNIQUE,
    slug       VARCHAR(191)    NOT NULL UNIQUE,
    is_active  TINYINT(1)      NOT NULL DEFAULT 1,
    created_at DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS product_categories (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)    NOT NULL UNIQUE,
    slug        VARCHAR(191)    NOT NULL UNIQUE,
    description TEXT            NULL,
    sort_order  INT             NOT NULL DEFAULT 0,
    is_active   TINYINT(1)      NOT NULL DEFAULT 1,
    created_at  DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS product_types (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)    NOT NULL UNIQUE,
    slug       VARCHAR(191)    NOT NULL UNIQUE,
    sort_order INT             NOT NULL DEFAULT 0,
    is_active  TINYINT(1)      NOT NULL DEFAULT 1,
    created_at DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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

CREATE TABLE IF NOT EXISTS products (
    id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sku                  VARCHAR(50)     NOT NULL UNIQUE,
    legacy_id            VARCHAR(191)    NOT NULL UNIQUE COMMENT 'Maps to products.json id field',
    slug                 VARCHAR(191)    NOT NULL UNIQUE,
    name                 VARCHAR(255)    NOT NULL,
    brand_id             BIGINT UNSIGNED NOT NULL,
    category_id          BIGINT UNSIGNED NOT NULL,
    product_type_id      BIGINT UNSIGNED NOT NULL,
    skin_type            VARCHAR(50)     NOT NULL DEFAULT 'All Skin Types',
    price                DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    stock_quantity       INT             NOT NULL DEFAULT 0,
    short_description    TEXT            NULL,
    product_detail       TEXT            NULL,
    benefits             TEXT            NULL,
    how_to_use           TEXT            NULL,
    rating_cached        DECIMAL(2,1)    NOT NULL DEFAULT 0.0,
    review_count_cached  INT             NOT NULL DEFAULT 0,
    display_tag_code     VARCHAR(32)     NULL,
    published_at         DATETIME        NULL,
    status               VARCHAR(20)     NOT NULL DEFAULT 'active',
    created_at           DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at           DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_products_filter (category_id, product_type_id, status, price),

    CONSTRAINT fk_products_brand
        FOREIGN KEY (brand_id) REFERENCES brands (id) ON DELETE RESTRICT,
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES product_categories (id) ON DELETE RESTRICT,
    CONSTRAINT fk_products_type
        FOREIGN KEY (product_type_id) REFERENCES product_types (id) ON DELETE RESTRICT,

    CONSTRAINT fk_products_display_tag
        FOREIGN KEY (display_tag_code) REFERENCES product_tags (code)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS product_images (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id  BIGINT UNSIGNED NOT NULL,
    image_path  VARCHAR(500)    NOT NULL,
    alt_text    VARCHAR(255)    NULL,
    sort_order  INT             NOT NULL DEFAULT 0,
    is_primary  TINYINT(1)      NOT NULL DEFAULT 0,
    created_at  DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uq_product_images_sort (product_id, sort_order),

    CONSTRAINT fk_product_images_product
        FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS inventory_movements (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id     BIGINT UNSIGNED NOT NULL,
    order_item_id  BIGINT UNSIGNED NULL,
    movement_type  VARCHAR(30)     NOT NULL,
    quantity_delta  INT            NOT NULL,
    note           TEXT            NULL,
    created_at     DATETIME        DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_inventory_product_date (product_id, created_at),

    CONSTRAINT fk_inventory_product
        FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE RESTRICT
    -- order_item_id FK will be added in 004_commerce.sql after order_items table exists
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
