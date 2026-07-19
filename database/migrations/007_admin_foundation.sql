USE lumenora;

SET NAMES utf8mb4;

SET @admin_role_index_exists := (
    SELECT COUNT(*)
    FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = 'users'
      AND index_name = 'idx_users_role_status_created_at'
);
SET @admin_role_index_sql := IF(
    @admin_role_index_exists = 0,
    'CREATE INDEX idx_users_role_status_created_at ON users (role, status, created_at)',
    'SELECT 1'
);
PREPARE admin_role_index_stmt FROM @admin_role_index_sql;
EXECUTE admin_role_index_stmt;
DEALLOCATE PREPARE admin_role_index_stmt;

CREATE TABLE IF NOT EXISTS admin_audit_logs (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    actor_user_id  BIGINT UNSIGNED NOT NULL,
    action         VARCHAR(80) NOT NULL,
    entity_type    VARCHAR(80) NOT NULL,
    entity_id      VARCHAR(191) NULL,
    before_json    JSON NULL,
    after_json     JSON NULL,
    ip_address     VARCHAR(45) NULL,
    user_agent     VARCHAR(500) NULL,
    created_at     DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_admin_audit_actor_date (actor_user_id, created_at),
    INDEX idx_admin_audit_entity_date (entity_type, entity_id, created_at),
    CONSTRAINT fk_admin_audit_actor
        FOREIGN KEY (actor_user_id) REFERENCES users (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS product_sales (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id  BIGINT UNSIGNED NOT NULL,
    sale_price  DECIMAL(12,2) NOT NULL,
    starts_at   DATETIME NULL,
    ends_at     DATETIME NULL,
    is_active   TINYINT(1) NOT NULL DEFAULT 1,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_product_sales_product (product_id),
    INDEX idx_product_sales_active_window (is_active, starts_at, ends_at),
    CONSTRAINT fk_product_sales_product
        FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
