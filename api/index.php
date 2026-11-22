<?php
/**
 * Entry point Laravel untuk Vercel Serverless Function.
 * Semua request di-rewrite ke file ini oleh vercel.json.
 */

// Tampilkan error ke response selama masa setup (APP_DEBUG=true di env).
$debug = getenv('APP_DEBUG') === 'true' || ($_ENV['APP_DEBUG'] ?? '') === 'true';
ini_set('display_errors', $debug ? '1' : '0');
ini_set('display_startup_errors', $debug ? '1' : '0');
error_reporting(E_ALL);

// Tangkap fatal error agar tidak jadi 500 tanpa pesan.
register_shutdown_function(function () use ($debug) {
    $e = error_get_last();
    if (! $debug || ! $e || ! in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        return;
    }
    if (! headers_sent()) {
        header('Content-Type: text/plain; charset=UTF-8', true, 500);
    }
    echo "FATAL: {$e['message']}\n{$e['file']}:{$e['line']}\n";
});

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

putenv("LARAVEL_STORAGE_PATH=$storageTmp");
$_ENV['LARAVEL_STORAGE_PATH']    = $storageTmp;
$_SERVER['LARAVEL_STORAGE_PATH'] = $storageTmp;

// Pastikan APP_KEY terbaca walau env datang lewat getenv() saja.
foreach (['APP_KEY', 'APP_ENV', 'APP_DEBUG', 'APP_URL', 'DB_CONNECTION', 'DB_DATABASE',
          'SESSION_DRIVER', 'CACHE_STORE', 'QUEUE_CONNECTION',
          'MIDTRANS_SERVER_KEY', 'MIDTRANS_CLIENT_KEY', 'MIDTRANS_IS_PRODUCTION',
          'MIDTRANS_IS_SANITIZED', 'MIDTRANS_IS_3DS'] as $key) {
    if (empty($_ENV[$key]) && ($v = getenv($key)) !== false) {
        $_ENV[$key] = $v;
        $_SERVER[$key] = $v;
    }
}

require __DIR__ . '/../public/index.php';
