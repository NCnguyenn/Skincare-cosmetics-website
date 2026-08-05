<?php
declare(strict_types=1);

if (!function_exists('getDB') && file_exists(__DIR__ . '/database.php')) {
    require_once __DIR__ . '/database.php';
}

if (function_exists('loadEnv')) {
    loadEnv(dirname(__DIR__) . '/.env');
}

$sepayEnv = static function (string $key): string {
    $value = $_ENV[$key] ?? getenv($key);
    return is_string($value) ? trim($value) : '';
};

/**
 * SePay configuration is loaded from environment/database settings only.
 * Database settings override environment values so Admin can manage the
 * integration without putting credentials in tracked source files.
 */
$config = [
    'bank' => $sepayEnv('SEPAY_BANK'),
    'account_number' => $sepayEnv('SEPAY_ACCOUNT_NUMBER'),
    'account_name' => $sepayEnv('SEPAY_ACCOUNT_NAME'),
    'api_token' => $sepayEnv('SEPAY_API_TOKEN'),
];

if (function_exists('getDB')) {
    try {
        $db = getDB();
        $stmt = $db->query("SELECT setting_key, setting_value FROM site_settings WHERE setting_key LIKE 'sepay_%'");
        if ($stmt) {
            $rows = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
            if (!empty($rows)) {
                if (isset($rows['sepay_bank']) && $rows['sepay_bank'] !== '') {
                    $config['bank'] = $rows['sepay_bank'];
                }
                if (isset($rows['sepay_account_number']) && $rows['sepay_account_number'] !== '') {
                    $config['account_number'] = $rows['sepay_account_number'];
                }
                if (isset($rows['sepay_account_name']) && $rows['sepay_account_name'] !== '') {
                    $config['account_name'] = $rows['sepay_account_name'];
                }
                if (isset($rows['sepay_api_token']) && $rows['sepay_api_token'] !== '') {
                    $config['api_token'] = $rows['sepay_api_token'];
                }
            }
        }
    } catch (Throwable $e) {
        // Fallback to array defaults if database is uninitialized or table does not exist
    }
}

return $config;
