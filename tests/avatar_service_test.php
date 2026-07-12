<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/avatar_service.php';

function failAvatarTest(string $message): never
{
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function assertAvatarTrue(bool $condition, string $message): void
{
    if (!$condition) {
        failAvatarTest($message);
    }
}

function assertAvatarSame(mixed $expected, mixed $actual, string $message): void
{
    if ($expected !== $actual) {
        failAvatarTest($message . ' Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true) . '.');
    }
}

/** Minimal 1×1 PNG. */
function samplePngBytes(): string
{
    return base64_decode(
        'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==',
        true
    ) ?: failAvatarTest('Could not decode sample PNG.');
}

$tmpRoot = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'lumenora-avatar-tests-' . bin2hex(random_bytes(4));
assertAvatarTrue(@mkdir($tmpRoot, 0755, true) || is_dir($tmpRoot), 'Temp root must be creatable.');

try {
    // No file submitted.
    $none = validateAvatarUpload(null);
    assertAvatarSame(true, $none['ok'] ?? null, 'Missing avatar must be optional.');
    assertAvatarSame(false, $none['present'] ?? null, 'Missing avatar must set present=false.');

    $noFile = validateAvatarUpload(['error' => UPLOAD_ERR_NO_FILE, 'tmp_name' => '', 'size' => 0, 'name' => '']);
    assertAvatarSame(true, $noFile['ok'] ?? null, 'UPLOAD_ERR_NO_FILE must be optional.');
    assertAvatarSame(false, $noFile['present'] ?? null, 'UPLOAD_ERR_NO_FILE must set present=false.');

    $oversized = validateAvatarUpload([
        'error' => UPLOAD_ERR_INI_SIZE,
        'tmp_name' => '',
        'size' => AVATAR_MAX_BYTES + 1,
        'name' => 'huge.png',
    ]);
    assertAvatarSame(false, $oversized['ok'] ?? null, 'INI size error must fail validation.');
    assertAvatarTrue(isset($oversized['error']) && $oversized['error'] !== '', 'INI size error must include message.');

    $partial = validateAvatarUpload([
        'error' => UPLOAD_ERR_PARTIAL,
        'tmp_name' => '',
        'size' => 10,
        'name' => 'partial.png',
    ]);
    assertAvatarSame(false, $partial['ok'] ?? null, 'Partial upload must fail validation.');

    // Directory ensure.
    $avatarDir = $tmpRoot . DIRECTORY_SEPARATOR . 'avatars';
    $ensured = ensureAvatarUploadDirectory($avatarDir);
    assertAvatarSame(true, $ensured['ok'] ?? null, 'Avatar directory must be created.');
    assertAvatarTrue(is_dir($avatarDir), 'Avatar directory path must exist.');

    // Core image validation (CLI-safe; bypasses is_uploaded_file).
    $pngPath = $tmpRoot . DIRECTORY_SEPARATOR . 'pixel.png';
    $pngBytes = samplePngBytes();
    assertAvatarTrue(file_put_contents($pngPath, $pngBytes) !== false, 'Sample PNG must be written.');
    $validImage = validateAvatarImageFile($pngPath, strlen($pngBytes));
    assertAvatarSame(true, $validImage['ok'] ?? null, 'Valid PNG must pass core validation.');
    assertAvatarSame('png', $validImage['extension'] ?? null, 'Valid PNG extension must be png.');
    assertAvatarSame('image/png', $validImage['mime_type'] ?? null, 'Valid PNG MIME must be image/png.');

    $emptyPath = $tmpRoot . DIRECTORY_SEPARATOR . 'empty.png';
    file_put_contents($emptyPath, '');
    $emptyResult = validateAvatarImageFile($emptyPath, 0);
    assertAvatarSame(false, $emptyResult['ok'] ?? null, 'Empty file must fail core validation.');

    $tooBig = validateAvatarImageFile($pngPath, AVATAR_MAX_BYTES + 1);
    assertAvatarSame(false, $tooBig['ok'] ?? null, 'Oversized declared size must fail core validation.');

    // Text file disguised as image extension.
    $textPath = $tmpRoot . DIRECTORY_SEPARATOR . 'fake.png';
    file_put_contents($textPath, 'not-an-image');
    $fakeResult = validateAvatarImageFile($textPath, (int) filesize($textPath));
    assertAvatarSame(false, $fakeResult['ok'] ?? null, 'Non-image content must fail core validation.');

    // resolveUserAvatarUrl defaults and discovery.
    $default = resolveUserAvatarUrl(0, $avatarDir);
    assertAvatarSame('images/default_avatar.png', $default, 'Invalid user must use default avatar.');

    $userFile = $avatarDir . DIRECTORY_SEPARATOR . 'user_42.png';
    copy($pngPath, $userFile);
    $resolved = resolveUserAvatarUrl(42, $avatarDir);
    assertAvatarTrue(str_starts_with($resolved, 'images/avatars/user_42.png?t='), 'Resolved URL must point at stored avatar.');

    // Extension map integrity.
    assertAvatarSame('jpg', AVATAR_ALLOWED_MIME_TYPES['image/jpeg'] ?? null, 'JPEG maps to jpg.');
    assertAvatarSame('png', AVATAR_ALLOWED_MIME_TYPES['image/png'] ?? null, 'PNG maps to png.');
    assertAvatarSame(2 * 1024 * 1024, AVATAR_MAX_BYTES, 'Max avatar size must be 2 MB.');

    // saveUserAvatar rejects non-uploaded files.
    $saveRejected = saveUserAvatar(99, $pngPath, 'png', $avatarDir);
    assertAvatarSame(false, $saveRejected['ok'] ?? null, 'Non-uploaded temp files must not be saved.');

    echo "PASS: avatar service validation, directory ensure, and resolve helpers\n";
} finally {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($tmpRoot, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($iterator as $item) {
        if ($item->isDir()) {
            @rmdir($item->getPathname());
        } else {
            @unlink($item->getPathname());
        }
    }
    @rmdir($tmpRoot);
}
