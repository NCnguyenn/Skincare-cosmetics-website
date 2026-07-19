<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

function adminContentFail(string $message): never { fwrite(STDERR, "FAIL: {$message}\n"); exit(1); }
function adminContentAssert(bool $condition, string $message): void { if (!$condition) adminContentFail($message); }
$servicePath = __DIR__ . '/../lib/admin_content_service.php';
if (!is_file($servicePath)) adminContentFail('lib/admin_content_service.php must exist.');
require_once $servicePath;
$db = getDB(); $token = strtolower(bin2hex(random_bytes(4))); $db->beginTransaction();
try {
    $hash = password_hash('AdminPassword123!', PASSWORD_DEFAULT);
    $db->prepare("INSERT INTO users (email, password_hash, full_name, role, profile_completed, status) VALUES (?, ?, 'Content Admin', 'admin', 1, 'active')")->execute(["content-admin-{$token}@example.test", $hash]);
    $adminId = (int) $db->lastInsertId();
    $categoryId = (int) $db->query('SELECT id FROM blog_categories ORDER BY id LIMIT 1')->fetchColumn();
    $productId = (int) $db->query('SELECT id FROM products ORDER BY id LIMIT 1')->fetchColumn();
    adminContentAssert($categoryId > 0 && $productId > 0, 'Content test needs seeded category and product.');
    $input = ['slug' => "admin-editorial-{$token}", 'title' => 'Admin Editorial Test', 'author_name' => 'Lumenora Editorial', 'category_id' => $categoryId, 'cover_image_path' => 'images/blog.png', 'content_html' => '<p>Trusted editorial content.</p>', 'published_at' => date('Y-m-d H:i:s'), 'status' => 'draft', 'related_product_ids' => [$productId], 'links' => [['label' => 'Lumenora', 'url' => 'https://example.com/lumenora']]];
    $created = adminSaveBlogPost($db, null, $input, $adminId);
    adminContentAssert(($created['ok'] ?? false) === true, 'Draft blog post creation must succeed.');
    $postId = (int) $created['data']['id'];
    $published = $input; $published['status'] = 'published';
    $publishResult = adminSaveBlogPost($db, $postId, $published, $adminId);
    adminContentAssert(($publishResult['ok'] ?? false) === true, 'Valid blog post must publish.');
    require_once __DIR__ . '/../db.php';
    $userPosts = getBlogPosts();
    adminContentAssert(in_array($input['slug'], array_column($userPosts, 'id'), true), 'Published Admin post must be visible in User blog layer.');
    $bad = $published; $bad['content_html'] = '<script>alert(1)</script>';
    $badResult = adminSaveBlogPost($db, $postId, $bad, $adminId);
    adminContentAssert(($badResult['ok'] ?? true) === false && isset($badResult['errors']['content_html']), 'Unsafe script content must be rejected.');
    $contacts = $db->prepare("INSERT INTO contact_messages (name, email, subject, message, status) VALUES ('Test', ?, 'Question', 'Hello', 'new')"); $contacts->execute(["contact-{$token}@example.test"]); $contactId = (int) $db->lastInsertId();
    $contactResult = adminSetContactStatus($db, $adminId, $contactId, 'resolved');
    adminContentAssert(($contactResult['ok'] ?? false) === true, 'Contact status must be manageable.');
    $subs = $db->prepare("INSERT INTO newsletter_subscribers (email, status) VALUES (?, 'active')"); $subs->execute(["subscriber-{$token}@example.test"]); $subscriberId = (int) $db->lastInsertId();
    $subscriberResult = adminSetSubscriberStatus($db, $adminId, $subscriberId, 'unsubscribed');
    adminContentAssert(($subscriberResult['ok'] ?? false) === true, 'Subscriber status must be manageable.');
    $audit = $db->prepare("SELECT COUNT(*) FROM admin_audit_logs WHERE actor_user_id = ? AND entity_type IN ('blog_post', 'contact_message', 'newsletter_subscriber')"); $audit->execute([$adminId]);
    adminContentAssert((int) $audit->fetchColumn() >= 4, 'Content mutations must be audited.');
    echo "PASS Admin content, contact and newsletter contract\n";
} finally { $db->rollBack(); }
