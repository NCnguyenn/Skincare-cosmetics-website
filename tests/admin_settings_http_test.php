<?php
declare(strict_types=1);
function adminSettingsHttpFail(string $message): never { fwrite(STDERR, "FAIL: {$message}\n"); exit(1); }
$root = dirname(__DIR__); foreach ([$root . '/admin/settings.php', $root . '/admin-api/settings.php'] as $path) { if (!is_file($path)) adminSettingsHttpFail('Missing Admin settings route: ' . basename($path)); $source = (string) file_get_contents($path); if (!str_contains($source, 'admin_settings_service.php')) adminSettingsHttpFail('Settings route must use Admin settings service.'); if (!str_contains($source, 'requireAdmin')) adminSettingsHttpFail('Settings route must require Admin access.'); if (!str_contains($source, 'verifyCsrfToken')) adminSettingsHttpFail('Settings write route must verify CSRF.'); }
echo "PASS Admin settings route and security contract\n";
