<?php
/**
 * GlowCare Newsletter Subscription Backend
 * Validates email and appends to a flat-file JSON database.
 */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    
    // Parse referrer for clean redirection
    $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
    $urlParts = parse_url($referer);
    $query = [];
    if (isset($urlParts['query'])) {
        parse_str($urlParts['query'], $query);
    }
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        require_once __DIR__ . '/db.php';
        saveSubscriber($email);
        
        $query['subscribed'] = '1';
        $queryString = http_build_query($query);
        $redirectUrl = (isset($urlParts['path']) ? $urlParts['path'] : 'index.php') . '?' . $queryString;
        
        header("Location: " . $redirectUrl);
        exit();
    } else {
        $query['subscribed'] = 'error';
        $queryString = http_build_query($query);
        $redirectUrl = (isset($urlParts['path']) ? $urlParts['path'] : 'index.php') . '?' . $queryString;
        
        header("Location: " . $redirectUrl);
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
