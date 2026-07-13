USE lumenora;

-- ============================================================
-- 006_product_sales.sql -- Time-bounded, product-specific sales
-- ============================================================

CREATE TABLE IF NOT EXISTS product_sales (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    sale_price DECIMAL(12,2) NOT NULL,
    starts_at DATETIME NULL,
    ends_at DATETIME NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT chk_product_sales_sale_price CHECK (sale_price > 0),
    CONSTRAINT chk_product_sales_window CHECK (ends_at IS NULL OR starts_at IS NULL OR ends_at >= starts_at),
    UNIQUE KEY uq_product_sales_product (product_id),
    INDEX idx_product_sales_active_window (is_active, starts_at, ends_at),
    CONSTRAINT fk_product_sales_product FOREIGN KEY (product_id)
        REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
