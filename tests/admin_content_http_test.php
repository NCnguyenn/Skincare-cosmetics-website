<?php
declare(strict_types=1);
function adminContentHttpFail(string $message): never { fwrite(STDERR, "FAIL: {$message}\n"); exit(1); }
$root = dirname(__DIR__);
foreach ([$root . '/admin/content.php', $root . '/admin/blog-edit.php'] as $path) { if (!is_file($path)) adminContentHttpFail('Missing Admin content route: ' . basename($path)); $source = (string) file_get_contents($path); if (!str_contains($source, 'admin_content_service.php')) adminContentHttpFail('Content route must use Admin content service.'); if (!str_contains($source, 'requireAdmin')) adminContentHttpFail('Content route must require Admin access.'); }
$source = (string) file_get_contents($root . '/admin/blog-edit.php'); if (!str_contains($source, 'verifyCsrfToken')) adminContentHttpFail('Content write route must verify CSRF.'); if (preg_match('/DELETE\s+FROM\s+(blog_posts|contact_messages|newsletter_subscribers)/i', $source)) adminContentHttpFail('Content routes must not hard-delete records.');
echo "PASS Admin content route and security contract\n";
