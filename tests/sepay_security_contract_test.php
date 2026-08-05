<?php
declare(strict_types=1);

function sepaySecurityFail(string $message): never
{
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function sepaySecurityAssert(bool $condition, string $message): void
{
    if (!$condition) {
        sepaySecurityFail($message);
    }
}

$root = dirname(__DIR__);
$config = (string) file_get_contents($root . '/config/sepay.php');
$envExample = (string) file_get_contents($root . '/.env.example');
$webhook = (string) file_get_contents($root . '/sepay_webhook.php');
$simulation = (string) file_get_contents($root . '/api/simulate-sepay-payment.php');

sepaySecurityAssert(
    !str_contains($config, "'account_number' => '0366564953'")
        && !str_contains($config, "'api_token' => 'LumenoraSepay2026Token'"),
    'Tracked SePay config still contains hard-coded credentials.'
);

foreach (['SEPAY_BANK', 'SEPAY_ACCOUNT_NUMBER', 'SEPAY_ACCOUNT_NAME', 'SEPAY_API_TOKEN'] as $key) {
    sepaySecurityAssert(str_contains($envExample, $key . '='), "Missing {$key} environment contract.");
}

foreach ([['webhook', $webhook], ['simulation', $simulation]] as [$label, $source]) {
    sepaySecurityAssert(str_contains($source, 'error_log('), "{$label} must log server exceptions.");
    sepaySecurityAssert(
        !str_contains($source, "'error' => " . '$e->getMessage()'),
        "{$label} must not expose exception details."
    );
}

sepaySecurityAssert(str_contains($webhook, 'webhook_not_configured'), 'Webhook must fail closed without a token.');

echo "PASS SePay configuration and error-boundary security contract\n";
