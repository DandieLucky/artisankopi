<?php
/**
 * Entry point Laravel untuk Vercel Serverless Function.
 * Semua request di-rewrite ke file ini oleh vercel.json.
 */

// Vercel menaruh project di /var/task, dan hanya /tmp yang writable.
// Arahkan storage Laravel ke /tmp agar cache/view/session tidak crash (read-only FS).
$storageTmp = '/tmp/storage';

$dirs = [
    "$storageTmp/app/public",
    "$storageTmp/framework/cache/data",
    "$storageTmp/framework/sessions",
    "$storageTmp/framework/views",
    "$storageTmp/logs",
];

foreach ($dirs as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// Env var STORAGE_PATH dipakai di config bila ada; fallback ke /tmp di serverless.
putenv("LARAVEL_STORAGE_PATH=$storageTmp");
$_ENV['LARAVEL_STORAGE_PATH']    = $storageTmp;
$_SERVER['LARAVEL_STORAGE_PATH'] = $storageTmp;

require __DIR__ . '/../public/index.php';
