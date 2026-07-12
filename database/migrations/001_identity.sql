USE lumenora;

-- ============================================================
-- 001_identity.sql  –  Users, Password Resets, Addresses
-- ============================================================

CREATE TABLE IF NOT EXISTS users (
    id                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email              VARCHAR(254)    NOT NULL UNIQUE,
    password_hash      VARCHAR(255)    NOT NULL,
    full_name          VARCHAR(120)    NULL,
    phone              VARCHAR(30)     NULL,
    date_of_birth      DATE            NULL,
    gender             VARCHAR(20)     NULL,
    role               VARCHAR(20)     NOT NULL DEFAULT 'customer',
    profile_completed  TINYINT(1)      NOT NULL DEFAULT 0,
    status             VARCHAR(20)     NOT NULL DEFAULT 'active',
    default_address_id BIGINT UNSIGNED NULL,
    terms_accepted_at  DATETIME        NULL,
    created_at         DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at         DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS password_resets (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     BIGINT UNSIGNED NOT NULL,
    token_hash  CHAR(64)        NOT NULL UNIQUE,
    expires_at  DATETIME        NOT NULL,
    used_at     DATETIME        NULL,
    created_at  DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_password_resets_user
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS addresses (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT UNSIGNED NOT NULL,
    recipient_name  VARCHAR(120)    NOT NULL,
    phone           VARCHAR(30)     NOT NULL,
    country_code    CHAR(2)         NOT NULL DEFAULT 'VN',
    province_code   VARCHAR(20)     NULL,
    province_name   VARCHAR(100)    NOT NULL,
    district_code   VARCHAR(20)     NULL,
    district_name   VARCHAR(100)    NOT NULL,
    ward_code       VARCHAR(20)     NULL,
    ward_name       VARCHAR(100)    NOT NULL,
    address_line    VARCHAR(255)    NOT NULL,
    postal_code     VARCHAR(20)     NULL,
    deleted_at      DATETIME        NULL,
    created_at      DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_addresses_user_deleted (user_id, deleted_at),
    UNIQUE KEY uq_addresses_id_user (id, user_id),

    CONSTRAINT fk_addresses_user
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Add FK from users.default_address_id -> addresses.id
ALTER TABLE users
    ADD CONSTRAINT fk_users_default_address
        FOREIGN KEY (default_address_id) REFERENCES addresses (id) ON DELETE SET NULL;
