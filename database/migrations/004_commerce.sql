USE lumenora;

-- ============================================================
-- 004_commerce.sql  –  Shipping, Promotions, Orders, Items,
--                      Payments, Status Histories
-- ============================================================

CREATE TABLE IF NOT EXISTS shipping_methods (
    id                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code               VARCHAR(50)     NOT NULL UNIQUE,
    name               VARCHAR(100)    NOT NULL,
    fee                DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    estimated_days_min INT             NULL,
    estimated_days_max INT             NULL,
    is_active          TINYINT(1)      NOT NULL DEFAULT 1,
    created_at         DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at         DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS promotions (
    id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code                 VARCHAR(50)     NOT NULL UNIQUE,
    discount_type        VARCHAR(20)     NOT NULL COMMENT '''percent'', ''flat'', ''shipping''',
    discount_value       DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    minimum_order_amount DECIMAL(12,2)   NULL,
    starts_at            DATETIME        NULL,
    ends_at              DATETIME        NULL,
    usage_limit          INT             NULL,
    is_active            TINYINT(1)      NOT NULL DEFAULT 1,
    created_at           DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at           DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS orders (
    id                        BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_number              VARCHAR(50)     NOT NULL UNIQUE,
    user_id                   BIGINT UNSIGNED NOT NULL,
    status                    VARCHAR(30)     NOT NULL DEFAULT 'pending',
    shipping_method_id        BIGINT UNSIGNED NULL,
    currency                  CHAR(3)         NOT NULL DEFAULT 'USD',
    subtotal_amount           DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    discount_amount           DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    shipping_amount           DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    tax_rate                  DECIMAL(5,4)    NOT NULL DEFAULT 0.0800,
    tax_amount                DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    total_amount              DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    promotion_code            VARCHAR(50)     NULL,
    promotion_discount_amount DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    placed_at                 DATETIME        NULL,
    created_at                DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at                DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_orders_user   (user_id, created_at),
    INDEX idx_orders_status (status, created_at),

    CONSTRAINT fk_orders_user
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE RESTRICT,
    CONSTRAINT fk_orders_shipping_method
        FOREIGN KEY (shipping_method_id) REFERENCES shipping_methods (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS order_shipping_addresses (
    id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id          BIGINT UNSIGNED NOT NULL UNIQUE,
    source_address_id BIGINT UNSIGNED NULL,
    recipient_name    VARCHAR(120)    NOT NULL,
    phone             VARCHAR(30)     NOT NULL,
    country_code      CHAR(2)         NOT NULL DEFAULT 'VN',
    province_name     VARCHAR(100)    NOT NULL,
    district_name     VARCHAR(100)    NOT NULL,
    ward_name         VARCHAR(100)    NOT NULL,
    address_line      VARCHAR(255)    NOT NULL,
    postal_code       VARCHAR(20)     NULL,
    created_at        DATETIME        DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_order_shipping_addresses_order
        FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS order_items (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id     BIGINT UNSIGNED NOT NULL,
    product_id   BIGINT UNSIGNED NULL,
    product_sku  VARCHAR(50)     NOT NULL,
    product_name VARCHAR(255)    NOT NULL,
    image_path   VARCHAR(500)    NULL,
    unit_price   DECIMAL(12,2)   NOT NULL,
    quantity     INT             NOT NULL DEFAULT 1,
    line_total   DECIMAL(12,2)   NOT NULL,
    created_at   DATETIME        DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_order_items_order   (order_id),
    INDEX idx_order_items_product (product_id),

    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE RESTRICT,
    CONSTRAINT fk_order_items_product
        FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Deferred FK: inventory_movements.order_item_id -> order_items.id
ALTER TABLE inventory_movements
    ADD CONSTRAINT fk_inventory_order_item
        FOREIGN KEY (order_item_id) REFERENCES order_items (id) ON DELETE SET NULL;

CREATE TABLE IF NOT EXISTS payments (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id       BIGINT UNSIGNED NOT NULL,
    method         VARCHAR(30)     NOT NULL COMMENT '''cod'', ''bank_transfer''',
    status         VARCHAR(30)     NOT NULL DEFAULT 'pending',
    amount         DECIMAL(12,2)   NOT NULL,
    reference_code VARCHAR(100)    NULL,
    paid_at        DATETIME        NULL,
    created_at     DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at     DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_payments_order
        FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS order_status_histories (
    id                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id           BIGINT UNSIGNED NOT NULL,
    status             VARCHAR(30)     NOT NULL,
    note               TEXT            NULL,
    changed_by_user_id BIGINT UNSIGNED NULL,
    created_at         DATETIME        DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_order_status_histories (order_id, created_at),

    CONSTRAINT fk_order_status_histories_order
        FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE RESTRICT,
    CONSTRAINT fk_order_status_histories_user
        FOREIGN KEY (changed_by_user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
