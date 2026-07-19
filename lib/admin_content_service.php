<?php
declare(strict_types=1);

require_once __DIR__ . '/admin_audit_service.php';

function adminContentLocalPath(string $relative): ?string {
    $path = ltrim(str_replace('\\', '/', rawurldecode((string) (parse_url($relative, PHP_URL_PATH) ?? ''))), '/');
    if ($path === '' || str_contains($path, '..')) return null;
    $absolute = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
    return is_file($absolute) ? $absolute : null;
}

function adminListBlogPosts(PDO $db, array $filters, int $page = 1, int $perPage = 20): array {
    $page = max(1, $page); $perPage = max(1, min(100, $perPage)); $where = []; $params = [];
    $search = trim((string) ($filters['search'] ?? '')); if ($search !== '') { $where[] = '(bp.title LIKE ? OR bp.slug LIKE ? OR bp.author_name LIKE ?)'; $term = '%' . $search . '%'; array_push($params, $term, $term, $term); }
    $status = trim((string) ($filters['status'] ?? '')); if (in_array($status, ['draft', 'published', 'archived'], true)) { $where[] = 'bp.status = ?'; $params[] = $status; }
    $whereSql = $where === [] ? '' : ' WHERE ' . implode(' AND ', $where);
    $count = $db->prepare('SELECT COUNT(*) FROM blog_posts bp' . $whereSql); $count->execute($params); $total = (int) $count->fetchColumn();
    $statement = $db->prepare('SELECT bp.id, bp.slug, bp.title, bp.author_name, bp.cover_image_path, bp.published_at, bp.status, bp.updated_at, bc.name AS category_name FROM blog_posts bp JOIN blog_categories bc ON bc.id = bp.category_id' . $whereSql . ' ORDER BY bp.updated_at DESC, bp.id DESC LIMIT ? OFFSET ?');
    $position = 1; foreach ($params as $value) $statement->bindValue($position++, $value, PDO::PARAM_STR); $statement->bindValue($position++, $perPage, PDO::PARAM_INT); $statement->bindValue($position, ($page - 1) * $perPage, PDO::PARAM_INT); $statement->execute();
    $items = array_map(static fn (array $row): array => ['id' => (int) $row['id'], 'slug' => (string) $row['slug'], 'title' => (string) $row['title'], 'author_name' => (string) $row['author_name'], 'cover_image_path' => (string) $row['cover_image_path'], 'published_at' => $row['published_at'] === null ? null : (string) $row['published_at'], 'status' => (string) $row['status'], 'category_name' => (string) $row['category_name'], 'updated_at' => (string) $row['updated_at']], $statement->fetchAll());
    return ['ok' => true, 'items' => $items, 'pagination' => ['page' => $page, 'per_page' => $perPage, 'total_items' => $total, 'total_pages' => max(1, (int) ceil($total / $perPage))]];
}

function adminFindBlogPost(PDO $db, int $postId): ?array {
    $statement = $db->prepare('SELECT * FROM blog_posts WHERE id = ? LIMIT 1'); $statement->execute([$postId]); $post = $statement->fetch(); if (!$post) return null;
    $related = $db->prepare('SELECT product_id FROM blog_post_products WHERE post_id = ? ORDER BY sort_order, product_id'); $related->execute([$postId]); $post['related_product_ids'] = array_map('intval', $related->fetchAll(PDO::FETCH_COLUMN));
    $links = $db->prepare('SELECT label, url FROM blog_post_links WHERE post_id = ? ORDER BY sort_order, id'); $links->execute([$postId]); $post['links'] = $links->fetchAll();
    return $post;
}

function adminContentLinks(array $input): array {
    if (isset($input['links']) && is_array($input['links'])) return array_values($input['links']);
    $labels = is_array($input['link_labels'] ?? null) ? $input['link_labels'] : []; $urls = is_array($input['link_urls'] ?? null) ? $input['link_urls'] : []; $links = [];
    foreach ($labels as $index => $label) { if (trim((string) $label) === '' && trim((string) ($urls[$index] ?? '')) === '') continue; $links[] = ['label' => $label, 'url' => $urls[$index] ?? '']; }
    return $links;
}

function adminSaveBlogPost(PDO $db, ?int $postId, array $input, int $actorUserId): array {
    $existing = $postId === null ? null : adminFindBlogPost($db, $postId); if ($postId !== null && $existing === null) return ['ok' => false, 'code' => 'not_found', 'error' => 'Blog post not found.'];
    $data = ['slug' => strtolower(trim((string) ($input['slug'] ?? ''))), 'title' => trim((string) ($input['title'] ?? '')), 'author_name' => trim((string) ($input['author_name'] ?? '')), 'category_id' => filter_var($input['category_id'] ?? null, FILTER_VALIDATE_INT), 'cover_image_path' => trim((string) ($input['cover_image_path'] ?? '')), 'content_html' => trim((string) ($input['content_html'] ?? '')), 'published_at' => trim((string) ($input['published_at'] ?? '')) ?: null, 'status' => trim((string) ($input['status'] ?? 'draft'))];
    $relatedIds = array_values(array_unique(array_filter(array_map('intval', is_array($input['related_product_ids'] ?? null) ? $input['related_product_ids'] : []), static fn (int $id): bool => $id > 0))); $links = adminContentLinks($input); $errors = [];
    if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $data['slug'])) $errors['slug'] = 'Slug must contain lowercase words separated by dashes.';
    if ($data['title'] === '' || mb_strlen($data['title'], 'UTF-8') > 255) $errors['title'] = 'Title is required and must not exceed 255 characters.';
    if ($data['author_name'] === '' || mb_strlen($data['author_name'], 'UTF-8') > 120) $errors['author_name'] = 'Author is required and must not exceed 120 characters.';
    if (!in_array($data['status'], ['draft', 'published', 'archived'], true)) $errors['status'] = 'Status must be draft, published or archived.';
    if ($data['content_html'] === '') $errors['content_html'] = 'Editorial content is required.';
    if (preg_match('/<\s*script\b|\bon\w+\s*=|javascript\s*:/i', $data['content_html'])) $errors['content_html'] = 'Scripts and inline event handlers are not allowed.';
    $category = $db->prepare('SELECT id FROM blog_categories WHERE id = ? LIMIT 1'); $category->execute([is_int($data['category_id']) ? $data['category_id'] : 0]); if ($category->fetchColumn() === false) $errors['category_id'] = 'Select an existing blog category.';
    if ($data['published_at'] !== null && DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $data['published_at']) === false) $errors['published_at'] = 'Publication time must use YYYY-MM-DD HH:MM:SS.';
    if ($data['status'] === 'published' && adminContentLocalPath($data['cover_image_path']) === null) $errors['cover_image_path'] = 'Published posts require an existing local cover image.';
    $unique = $db->prepare('SELECT id FROM blog_posts WHERE slug = ?' . ($postId === null ? '' : ' AND id <> ?') . ' LIMIT 1'); $uniqueParams = [$data['slug']]; if ($postId !== null) $uniqueParams[] = $postId; $unique->execute($uniqueParams); if ($unique->fetchColumn() !== false) $errors['slug'] = 'Slug is already in use.';
    if ($relatedIds !== []) { $marks = implode(',', array_fill(0, count($relatedIds), '?')); $productCheck = $db->prepare("SELECT COUNT(*) FROM products WHERE id IN ({$marks})"); $productCheck->execute($relatedIds); if ((int) $productCheck->fetchColumn() !== count($relatedIds)) $errors['related_product_ids'] = 'Every related product must exist.'; }
    foreach ($links as $index => &$link) { $link['label'] = trim((string) ($link['label'] ?? '')); $link['url'] = trim((string) ($link['url'] ?? '')); $relativeUrl = str_starts_with($link['url'], '/') && !str_starts_with($link['url'], '//'); $parts = parse_url($link['url']); $absoluteUrl = filter_var($link['url'], FILTER_VALIDATE_URL) !== false && in_array(strtolower((string) ($parts['scheme'] ?? '')), ['http', 'https'], true); if ($link['label'] === '' || mb_strlen($link['label'], 'UTF-8') > 255 || (!$relativeUrl && !$absoluteUrl)) $errors['links'] = 'Each link needs a label and a safe HTTP(S) or local URL.'; } unset($link);
    if ($errors !== []) return ['ok' => false, 'code' => 'validation_error', 'errors' => $errors];
    $owns = !$db->inTransaction(); if ($owns) $db->beginTransaction();
    try {
        if ($existing === null) { $statement = $db->prepare('INSERT INTO blog_posts (slug, title, author_name, category_id, cover_image_path, content_html, published_at, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'); $statement->execute(array_values($data)); $postId = (int) $db->lastInsertId(); }
        else { $statement = $db->prepare('UPDATE blog_posts SET slug = ?, title = ?, author_name = ?, category_id = ?, cover_image_path = ?, content_html = ?, published_at = ?, status = ? WHERE id = ?'); $statement->execute([...array_values($data), $postId]); }
        $db->prepare('DELETE FROM blog_post_products WHERE post_id = ?')->execute([$postId]); foreach ($relatedIds as $sort => $productId) $db->prepare('INSERT INTO blog_post_products (post_id, product_id, sort_order) VALUES (?, ?, ?)')->execute([$postId, $productId, $sort]);
        $db->prepare('DELETE FROM blog_post_links WHERE post_id = ?')->execute([$postId]); foreach ($links as $sort => $link) $db->prepare('INSERT INTO blog_post_links (post_id, label, url, sort_order) VALUES (?, ?, ?, ?)')->execute([$postId, $link['label'], $link['url'], $sort]);
        $after = adminFindBlogPost($db, (int) $postId); recordAdminAudit($db, $actorUserId, $existing === null ? 'blog_post.created' : 'blog_post.updated', 'blog_post', (int) $postId, $existing, $after); if ($owns) $db->commit(); return ['ok' => true, 'data' => $after];
    } catch (Throwable $exception) { if ($owns && $db->inTransaction()) $db->rollBack(); throw $exception; }
}

function adminListContactMessages(PDO $db, int $limit = 50): array { $statement = $db->prepare('SELECT id, name, email, subject, message, status, handled_at, created_at FROM contact_messages ORDER BY created_at DESC, id DESC LIMIT ?'); $statement->bindValue(1, max(1, min(200, $limit)), PDO::PARAM_INT); $statement->execute(); return $statement->fetchAll(); }
function adminListSubscribers(PDO $db, int $limit = 50): array { $statement = $db->prepare('SELECT id, email, status, subscribed_at, unsubscribed_at, created_at FROM newsletter_subscribers ORDER BY created_at DESC, id DESC LIMIT ?'); $statement->bindValue(1, max(1, min(200, $limit)), PDO::PARAM_INT); $statement->execute(); return $statement->fetchAll(); }

function adminSetContactStatus(PDO $db, int $actorUserId, int $messageId, string $status): array {
    if (!in_array($status, ['new', 'read', 'resolved', 'spam'], true)) return ['ok' => false, 'code' => 'validation_error', 'error' => 'Unknown contact status.'];
    $statement = $db->prepare('SELECT * FROM contact_messages WHERE id = ? LIMIT 1'); $statement->execute([$messageId]); $before = $statement->fetch(); if (!$before) return ['ok' => false, 'code' => 'not_found'];
    $owns = !$db->inTransaction(); if ($owns) $db->beginTransaction(); try { $handledAt = in_array($status, ['resolved', 'spam'], true) ? date('Y-m-d H:i:s') : null; $db->prepare('UPDATE contact_messages SET status = ?, handled_at = ? WHERE id = ?')->execute([$status, $handledAt, $messageId]); $after = $before; $after['status'] = $status; $after['handled_at'] = $handledAt; recordAdminAudit($db, $actorUserId, 'contact.status_changed', 'contact_message', $messageId, $before, $after); if ($owns) $db->commit(); return ['ok' => true, 'data' => $after]; } catch (Throwable $exception) { if ($owns && $db->inTransaction()) $db->rollBack(); throw $exception; }
}

function adminSetSubscriberStatus(PDO $db, int $actorUserId, int $subscriberId, string $status): array {
    if (!in_array($status, ['active', 'unsubscribed'], true)) return ['ok' => false, 'code' => 'validation_error', 'error' => 'Unknown subscriber status.'];
    $statement = $db->prepare('SELECT * FROM newsletter_subscribers WHERE id = ? LIMIT 1'); $statement->execute([$subscriberId]); $before = $statement->fetch(); if (!$before) return ['ok' => false, 'code' => 'not_found'];
    $owns = !$db->inTransaction(); if ($owns) $db->beginTransaction(); try { $unsubscribedAt = $status === 'unsubscribed' ? date('Y-m-d H:i:s') : null; $db->prepare('UPDATE newsletter_subscribers SET status = ?, unsubscribed_at = ? WHERE id = ?')->execute([$status, $unsubscribedAt, $subscriberId]); $after = $before; $after['status'] = $status; $after['unsubscribed_at'] = $unsubscribedAt; recordAdminAudit($db, $actorUserId, 'newsletter.status_changed', 'newsletter_subscriber', $subscriberId, $before, $after); if ($owns) $db->commit(); return ['ok' => true, 'data' => $after]; } catch (Throwable $exception) { if ($owns && $db->inTransaction()) $db->rollBack(); throw $exception; }
}
