<?php
/**
 * GlowCare Backend API Endpoint (/api/products.php)
 * 
 * This file emulates a RESTful API endpoint. In a full production environment,
 * you would use PDO/MySQL to query a database. For this assignment, we use a mock array.
 */

// 1. Set headers for CORS and Content-Type
// Allow requests from any origin (helpful for local dev across different ports)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
// Tell the client we are returning JSON data
header("Content-Type: application/json; charset=UTF-8");

// 2. Mock Database Implementation
// Array acting as our data source representing cosmetic products
$products = [
    [
        "id" => 1,
        "name" => "Purifying Cleansing Gel",
        "price" => 32.00,
        "category" => "Cleansers",
        "image" => "https://images.unsplash.com/photo-1556228720-192a6af4e86e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
    ],
    [
        "id" => 2,
        "name" => "Radiance Elixir Serum",
        "price" => 68.00,
        "category" => "Serums",
        "image" => "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
    ],
    [
        "id" => 3,
        "name" => "Hydra-Restore Cream",
        "price" => 45.00,
        "category" => "Moisturizers",
        "image" => "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
    ],
    [
        "id" => 4,
        "name" => "Botanical Sun Shield SPF 50",
        "price" => 40.00,
        "category" => "Suncare",
        "image" => "https://images.unsplash.com/photo-1556228578-0d85b1a4d571?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
    ]
];

// 3. API Logic / Controller
// Handle errors smoothly (e.g. if database connection failed)
try {
    // Return HTTP 200 OK
    http_response_code(200);
    
    // Convert the PHP array into a JSON string and output it
    echo json_encode($products);
    
} catch (Exception $e) {
    // If something goes wrong, return a 500 Internal Server Error
    http_response_code(500);
    echo json_encode([
        "error" => "Internal Server Error",
        "message" => $e->getMessage()
    ]);
}
?>
