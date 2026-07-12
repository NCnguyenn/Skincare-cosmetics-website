<?php
require_once 'db.php';

$products = getProducts();
$blogs = getBlogPosts();
$cat = getIdsByCategory('Skincare');

echo "Products count: " . count($products) . "\n";
echo "Blogs count: " . count($blogs) . "\n";
echo "Skincare products count: " . count($cat) . "\n";

if (count($products) > 0) {
    echo "First product name: " . $products[0]['name'] . "\n";
    echo "First product primary image: " . $products[0]['image'] . "\n";
}
