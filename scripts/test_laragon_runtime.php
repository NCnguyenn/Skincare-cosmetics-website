<?php

$root = dirname(__DIR__);
$files = [
    'README.md',
    'scripts/check_admin_ui.js',
    'scripts/check_user_ui.js',
];

foreach ($files as $relativePath) {
    $contents = (string) file_get_contents($root . '/' . $relativePath);

    if (stripos($contents, 'http://localhost/Lumenora/') !== false) {
        fwrite(STDERR, "FAIL: {$relativePath} still routes Lumenora through localhost/XAMPP.\n");
        exit(1);
    }
}

foreach (['scripts/check_admin_ui.js', 'scripts/check_user_ui.js'] as $relativePath) {
    $contents = (string) file_get_contents($root . '/' . $relativePath);

    if (strpos($contents, "http://Lumenora.test/") === false) {
        fwrite(STDERR, "FAIL: {$relativePath} must default to the Laragon virtual host.\n");
        exit(1);
    }
}

echo "PASS Lumenora Laragon runtime contract\n";
