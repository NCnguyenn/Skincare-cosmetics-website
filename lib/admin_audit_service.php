<?php
declare(strict_types=1);

function adminAuditRedact(mixed $value): mixed {
    if (!is_array($value)) return $value;

    $redacted = [];
    foreach ($value as $key => $item) {
        $normalizedKey = strtolower((string) $key);
        if (in_array($normalizedKey, ['password', 'password_hash', 'token', 'token_hash', 'secret', 'csrf_token'], true)) {
            continue;
        }
        $redacted[$key] = is_array($item) ? adminAuditRedact($item) : $item;
    }

    return $redacted;
}

function recordAdminAudit(
    PDO $db,
    int $actorUserId,
    string $action,
    string $entityType,
    string|int|null $entityId,
    ?array $before,
    ?array $after
): void {
    $statement = $db->prepare(
        'INSERT INTO admin_audit_logs
            (actor_user_id, action, entity_type, entity_id, before_json, after_json, ip_address, user_agent)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $statement->execute([
        $actorUserId,
        trim($action),
        trim($entityType),
        $entityId === null ? null : (string) $entityId,
        $before === null ? null : json_encode(adminAuditRedact($before), JSON_THROW_ON_ERROR),
        $after === null ? null : json_encode(adminAuditRedact($after), JSON_THROW_ON_ERROR),
        isset($_SERVER['REMOTE_ADDR']) ? substr((string) $_SERVER['REMOTE_ADDR'], 0, 45) : null,
        isset($_SERVER['HTTP_USER_AGENT']) ? substr((string) $_SERVER['HTTP_USER_AGENT'], 0, 500) : null,
    ]);
}
