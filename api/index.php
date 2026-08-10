<?php

// Prepare storage directories in /tmp for Vercel serverless environment
$storagePath = '/tmp/storage';
$dirs = [
    $storagePath . '/framework/views',
    $storagePath . '/framework/cache/data',
    $storagePath . '/framework/sessions',
    $storagePath . '/bootstrap/cache',
    $storagePath . '/logs',
];

foreach ($dirs as $dir) {
    if (!file_exists($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Copy sqlite database to /tmp if using sqlite and database file exists locally
$localDb = __DIR__ . '/../database/database.sqlite';
$tmpDb   = '/tmp/database.sqlite';
if (file_exists($localDb) && !file_exists($tmpDb)) {
    @copy($localDb, $tmpDb);
}

// Forward request to Laravel entry point
require __DIR__ . '/../public/index.php';
