USE lumenora;

-- ============================================================
-- 005_site.sql  –  Newsletter Subscribers, Contact Messages
-- ============================================================

CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email           VARCHAR(254)    NOT NULL UNIQUE,
    status          VARCHAR(20)     NOT NULL DEFAULT 'active',
    subscribed_at   DATETIME        DEFAULT CURRENT_TIMESTAMP,
    unsubscribed_at DATETIME        NULL,
    created_at      DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS contact_messages (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(120)    NOT NULL,
    email      VARCHAR(254)    NOT NULL,
    subject    VARCHAR(255)    NOT NULL,
    message    TEXT            NOT NULL,
    status     VARCHAR(20)     NOT NULL DEFAULT 'new',
    handled_at DATETIME        NULL,
    created_at DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_contact_messages_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
