<?php
/**
 * Entry point Laravel untuk Vercel Serverless Function.
 */

$debug = getenv('APP_DEBUG') === 'true' || ($_ENV['APP_DEBUG'] ?? '') === 'true';

function probe(string $msg): void
{
    if (getenv('APP_DEBUG') === 'true') {
        @file_put_contents('php://stderr', "[probe] $msg\n");
    }
}

probe('api/index.php reached');

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
ini_set('log_errors', '1');
ini_set('error_log', '/tmp/php-error.log');

$storageTmp = '/tmp/storage';
foreach ([
    "$storageTmp/app/public",
    "$storageTmp/framework/cache/data",
    "$storageTmp/framework/sessions",
    "$storageTmp/framework/views",
    "$storageTmp/logs",
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

putenv("LARAVEL_STORAGE_PATH=$storageTmp");
$_ENV['LARAVEL_STORAGE_PATH']    = $storageTmp;
$_SERVER['LARAVEL_STORAGE_PATH'] = $storageTmp;

foreach (['APP_KEY', 'APP_ENV', 'APP_DEBUG', 'APP_URL', 'DB_CONNECTION', 'DB_DATABASE',
          'SESSION_DRIVER', 'CACHE_STORE', 'QUEUE_CONNECTION',
          'MIDTRANS_SERVER_KEY', 'MIDTRANS_CLIENT_KEY', 'MIDTRANS_IS_PRODUCTION',
          'MIDTRANS_IS_SANITIZED', 'MIDTRANS_IS_3DS'] as $key) {
    $v = getenv($key);
    if ($v !== false) {
        $_ENV[$key] = $v;
        $_SERVER[$key] = $v;
    }
}

$base = dirname(__DIR__);
probe("base=$base exists=" . (is_dir($base) ? 'yes' : 'no'));
probe('autoload exists=' . (is_file("$base/vendor/autoload.php") ? 'yes' : 'no'));
probe('bootstrap exists=' . (is_file("$base/bootstrap/app.php") ? 'yes' : 'no'));
probe('public/index exists=' . (is_file("$base/public/index.php") ? 'yes' : 'no'));

try {
    require "$base/public/index.php";
} catch (\Throwable $e) {
    @file_put_contents('/tmp/php-error.log', (string) $e, FILE_APPEND);
    header('Content-Type: text/plain; charset=UTF-8', true, 500);
    echo "BOOTSTRAP ERROR: " . get_class($e) . "\n" . $e->getMessage() . "\n"
       . $e->getFile() . ':' . $e->getLine() . "\n";
}
