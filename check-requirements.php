#!/usr/bin/env php
<?php

/**
 * Pre-Setup Checker Script
 * Cek requirement sebelum setup aplikasi
 */

echo "🔍 Checking System Requirements...\n\n";

$checks = [];
$allPassed = true;

// PHP Version
$phpVersion = phpversion();
$checks[] = [
    'name' => 'PHP Version',
    'required' => '>= 8.2',
    'current' => $phpVersion,
    'status' => version_compare($phpVersion, '8.2.0', '>=')
];

// Extensions
$requiredExtensions = [
    'pdo',
    'mbstring',
    'openssl',
    'tokenizer',
    'xml',
    'ctype',
    'json',
    'bcmath',
    'fileinfo',
    'gd'
];

foreach ($requiredExtensions as $ext) {
    $loaded = extension_loaded($ext);
    $checks[] = [
        'name' => "Extension: $ext",
        'required' => 'Installed',
        'current' => $loaded ? 'Installed' : 'Not installed',
        'status' => $loaded
    ];
}

// Display Results
foreach ($checks as $check) {
    $status = $check['status'] ? '✅' : '❌';
    $allPassed = $allPassed && $check['status'];

    echo sprintf(
        "%s %-25s | Required: %-15s | Current: %s\n",
        $status,
        $check['name'],
        $check['required'],
        $check['current']
    );
}

echo "\n";

if ($allPassed) {
    echo "✅ All checks passed! You can proceed with setup.\n\n";
    echo "Next steps:\n";
    echo "1. composer install\n";
    echo "2. npm install\n";
    echo "3. cp .env.example .env\n";
    echo "4. php artisan key:generate\n";
    echo "5. Configure database in .env\n";
    echo "6. php artisan migrate --seed\n";
    echo "7. php artisan storage:link\n";
    echo "8. npm run dev\n";
    echo "9. php artisan serve\n";
} else {
    echo "❌ Some requirements are not met. Please fix them before proceeding.\n";
}

echo "\n";
