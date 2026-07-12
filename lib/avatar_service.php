<?php
declare(strict_types=1);

/** Maximum avatar upload size in bytes (2 MB). */
const AVATAR_MAX_BYTES = 2 * 1024 * 1024;

/** MIME type → preferred file extension for stored avatars. */
const AVATAR_ALLOWED_MIME_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/gif' => 'gif',
    'image/webp' => 'webp',
];

function avatarUploadDirectory(string $projectRoot): string
{
    return rtrim($projectRoot, '/\\') . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'avatars';
}

/**
 * Ensure the avatar upload directory exists and is writable.
 *
 * @return array{ok: bool, error?: string, path?: string}
 */
function ensureAvatarUploadDirectory(string $directory): array
{
    if (!is_dir($directory)) {
        if (!@mkdir($directory, 0755, true) && !is_dir($directory)) {
            return ['ok' => false, 'error' => 'Avatar storage is not available. Please try again later.'];
        }
    }

    if (!is_writable($directory)) {
        return ['ok' => false, 'error' => 'Avatar storage is not writable. Please try again later.'];
    }

    return ['ok' => true, 'path' => $directory];
}

/**
 * Core image validation for a local temp path (MIME + structure + size).
 *
 * @return array{ok: bool, error?: string, extension?: string, mime_type?: string}
 */
function validateAvatarImageFile(string $path, int $size): array
{
    if ($path === '' || !is_file($path) || !is_readable($path)) {
        return ['ok' => false, 'error' => 'The avatar upload could not be verified. Please try again.'];
    }

    if ($size <= 0) {
        return ['ok' => false, 'error' => 'The avatar file is empty.'];
    }
    if ($size > AVATAR_MAX_BYTES) {
        return ['ok' => false, 'error' => 'Avatar must be 2 MB or smaller.'];
    }

    if (!class_exists('finfo')) {
        return ['ok' => false, 'error' => 'Avatar validation is unavailable on this server.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($path);
    if (!is_string($mimeType) || !isset(AVATAR_ALLOWED_MIME_TYPES[$mimeType])) {
        return ['ok' => false, 'error' => 'Please upload a JPEG, PNG, GIF, or WebP image.'];
    }

    // Extra guard: reject non-images that only claim an image MIME.
    $imageInfo = @getimagesize($path);
    if ($imageInfo === false) {
        return ['ok' => false, 'error' => 'Please upload a valid image file.'];
    }

    $detectedMime = $imageInfo['mime'] ?? null;
    if (!is_string($detectedMime) || !isset(AVATAR_ALLOWED_MIME_TYPES[$detectedMime])) {
        return ['ok' => false, 'error' => 'Please upload a JPEG, PNG, GIF, or WebP image.'];
    }

    if ($detectedMime !== $mimeType) {
        return ['ok' => false, 'error' => 'Please upload a valid image file.'];
    }

    return [
        'ok' => true,
        'extension' => AVATAR_ALLOWED_MIME_TYPES[$mimeType],
        'mime_type' => $mimeType,
    ];
}

/**
 * Validate an optional avatar upload without writing it to disk.
 *
 * No file / empty field → ok with present=false.
 * Invalid upload → ok=false with error.
 * Valid upload → ok=true, present=true, plus tmp_path and extension.
 *
 * @param array<string, mixed>|null $file Typically $_FILES['avatar']
 * @return array{
 *   ok: bool,
 *   present?: bool,
 *   error?: string,
 *   tmp_path?: string,
 *   extension?: string,
 *   mime_type?: string
 * }
 */
function validateAvatarUpload(?array $file): array
{
    if ($file === null || !array_key_exists('error', $file)) {
        return ['ok' => true, 'present' => false];
    }

    $error = (int) $file['error'];
    if ($error === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'present' => false];
    }

    if ($error !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => avatarUploadErrorMessage($error)];
    }

    $tmpPath = isset($file['tmp_name']) && is_string($file['tmp_name']) ? $file['tmp_name'] : '';
    if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
        return ['ok' => false, 'error' => 'The avatar upload could not be verified. Please try again.'];
    }

    $size = isset($file['size']) ? (int) $file['size'] : (int) filesize($tmpPath);
    $validated = validateAvatarImageFile($tmpPath, $size);
    if (!$validated['ok']) {
        return $validated;
    }

    return [
        'ok' => true,
        'present' => true,
        'tmp_path' => $tmpPath,
        'extension' => (string) $validated['extension'],
        'mime_type' => (string) $validated['mime_type'],
    ];
}

/**
 * Persist a previously validated avatar for a user.
 * Call only after the profile update has succeeded.
 *
 * @return array{ok: bool, error?: string, path?: string}
 */
function saveUserAvatar(int $userId, string $tmpPath, string $extension, string $directory): array
{
    if ($userId <= 0) {
        return ['ok' => false, 'error' => 'The avatar could not be saved.'];
    }

    if (!is_uploaded_file($tmpPath)) {
        return ['ok' => false, 'error' => 'The avatar upload could not be verified. Please try again.'];
    }

    $extension = strtolower($extension);
    if (!in_array($extension, AVATAR_ALLOWED_MIME_TYPES, true)) {
        return ['ok' => false, 'error' => 'Please upload a JPEG, PNG, GIF, or WebP image.'];
    }

    $directoryReady = ensureAvatarUploadDirectory($directory);
    if (!$directoryReady['ok']) {
        return $directoryReady;
    }

    $destination = $directory . DIRECTORY_SEPARATOR . 'user_' . $userId . '.' . $extension;

    // Remove previous avatars for this user (any extension) after validation succeeds.
    $existing = glob($directory . DIRECTORY_SEPARATOR . 'user_' . $userId . '.*') ?: [];
    foreach ($existing as $path) {
        if (is_file($path) && realpath($path) !== realpath($destination)) {
            @unlink($path);
        }
    }

    if (!@move_uploaded_file($tmpPath, $destination)) {
        return ['ok' => false, 'error' => 'The avatar could not be saved. Please try again.'];
    }

    @chmod($destination, 0644);

    return ['ok' => true, 'path' => $destination];
}

function resolveUserAvatarUrl(int $userId, string $directory, string $webPrefix = 'images/avatars/', string $defaultUrl = 'images/default_avatar.png'): string
{
    if ($userId <= 0 || !is_dir($directory)) {
        return $defaultUrl;
    }

    $matches = glob($directory . DIRECTORY_SEPARATOR . 'user_' . $userId . '.*') ?: [];
    if ($matches === []) {
        return $defaultUrl;
    }

    $basename = basename($matches[0]);
    $mtime = @filemtime($matches[0]) ?: time();

    return rtrim($webPrefix, '/') . '/' . $basename . '?t=' . $mtime;
}

function avatarUploadErrorMessage(int $errorCode): string
{
    return match ($errorCode) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Avatar must be 2 MB or smaller.',
        UPLOAD_ERR_PARTIAL => 'The avatar upload was incomplete. Please try again.',
        UPLOAD_ERR_NO_TMP_DIR => 'Avatar storage is not available. Please try again later.',
        UPLOAD_ERR_CANT_WRITE => 'The avatar could not be saved. Please try again.',
        UPLOAD_ERR_EXTENSION => 'The avatar upload was blocked. Please try a different image.',
        default => 'The avatar could not be uploaded. Please try again.',
    };
}
