<?php
$rootDir = dirname(__DIR__);
$blogsPath = $rootDir . DIRECTORY_SEPARATOR . 'blogs.json';
$seedPath = $rootDir . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'seeds' . DIRECTORY_SEPARATOR . '002_blog.sql';

$blogsJson = file_get_contents($blogsPath);
if ($blogsJson === false) {
    throw new RuntimeException('Unable to read blogs.json');
}

$blogs = json_decode($blogsJson, true);
if (!is_array($blogs)) {
    throw new RuntimeException('Invalid blogs.json content');
}

$sql = "USE lumenora;\n\n";

// Categories
$categories = [];
foreach ($blogs as $blog) {
    $catName = trim($blog['category']);
    $catSlug = strtolower(str_replace(' ', '-', $catName));
    if (!isset($categories[$catName])) {
        $categories[$catName] = $catSlug;
        $sql .= "INSERT INTO blog_categories (name, slug) VALUES ('" . addslashes($catName) . "', '" . addslashes($catSlug) . "') ON DUPLICATE KEY UPDATE name=VALUES(name);\n";
    }
}
$sql .= "\n";

foreach ($blogs as $blog) {
    $slug = addslashes($blog['id']);
    $title = addslashes($blog['title']);
    $author = addslashes($blog['author']);
    $date = date('Y-m-d H:i:s', strtotime($blog['date']));
    $catName = trim($blog['category']);
    $catSlug = $categories[$catName];
    $image = addslashes($blog['image']);
    $content = addslashes($blog['content']);

    $sql .= "SET @cat_id = (SELECT id FROM blog_categories WHERE slug = '$catSlug');\n";
    $sql .= "INSERT INTO blog_posts (slug, title, author_name, category_id, cover_image_path, content_html, published_at, status)\n";
    $sql .= "VALUES ('$slug', '$title', '$author', @cat_id, '$image', '$content', '$date', 'published')\n";
    $sql .= "ON DUPLICATE KEY UPDATE title=VALUES(title), content_html=VALUES(content_html), cover_image_path=VALUES(cover_image_path);\n\n";

    $sql .= "SET @post_id = (SELECT id FROM blog_posts WHERE slug = '$slug');\n";

    // Links
    if (isset($blog['externalLinks']) && is_array($blog['externalLinks'])) {
        $sort = 0;
        foreach ($blog['externalLinks'] as $link) {
            $label = addslashes($link['text']);
            $url = addslashes($link['url']);
            $sql .= "INSERT IGNORE INTO blog_post_links (post_id, label, url, sort_order) VALUES (@post_id, '$label', '$url', $sort);\n";
            $sort++;
        }
    }

    // Related products
    if (isset($blog['relatedProducts']) && is_array($blog['relatedProducts'])) {
        $sort = 0;
        foreach ($blog['relatedProducts'] as $rp) {
            $rpSlug = addslashes($rp); // The legacy ID is the reference
            $sql .= "SET @prod_id = (SELECT id FROM products WHERE legacy_id = '$rpSlug');\n";
            $sql .= "INSERT IGNORE INTO blog_post_products (post_id, product_id, sort_order) VALUES (@post_id, @prod_id, $sort);\n";
            $sort++;
        }
    }
    $sql .= "\n";
}

$written = file_put_contents($seedPath, $sql);
if ($written === false) {
    throw new RuntimeException('Unable to write blog seed SQL');
}

echo "Blog seed generated successfully.";
