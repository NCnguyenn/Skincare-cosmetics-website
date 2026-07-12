USE lumenora;

-- ============================================================
-- 003_blog.sql  –  Blog Categories, Posts, Post-Products, Links
-- ============================================================

CREATE TABLE IF NOT EXISTS blog_categories (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)    NOT NULL UNIQUE,
    slug        VARCHAR(191)    NOT NULL UNIQUE,
    description TEXT            NULL,
    created_at  DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS blog_posts (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug             VARCHAR(191)    NOT NULL UNIQUE,
    title            VARCHAR(255)    NOT NULL,
    author_name      VARCHAR(120)    NOT NULL,
    category_id      BIGINT UNSIGNED NOT NULL,
    cover_image_path VARCHAR(500)    NOT NULL,
    content_html     MEDIUMTEXT      NOT NULL,
    published_at     DATETIME        NULL,
    status           VARCHAR(20)     NOT NULL DEFAULT 'published',
    created_at       DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_blog_posts_category_status (category_id, status, published_at),

    CONSTRAINT fk_blog_posts_category
        FOREIGN KEY (category_id) REFERENCES blog_categories (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS blog_post_products (
    post_id    BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    sort_order INT             NOT NULL DEFAULT 0,

    PRIMARY KEY (post_id, product_id),

    CONSTRAINT fk_blog_post_products_post
        FOREIGN KEY (post_id) REFERENCES blog_posts (id) ON DELETE CASCADE,
    CONSTRAINT fk_blog_post_products_product
        FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS blog_post_links (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id    BIGINT UNSIGNED NOT NULL,
    label      VARCHAR(255)    NOT NULL,
    url        VARCHAR(500)    NOT NULL,
    sort_order INT             NOT NULL DEFAULT 0,
    created_at DATETIME        DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_blog_post_links_post
        FOREIGN KEY (post_id) REFERENCES blog_posts (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
