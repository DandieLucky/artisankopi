<?php
/**
 * Entry point Laravel untuk Vercel Serverless Function.
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('log_errors', '1');
ini_set('error_log', '/tmp/php-error.log');

$debug = true;

/**
 * Vercel dashboard kadang menyimpan nilai env sebagai "KEY=value" utuh
 * (bukan hanya value). Normalisasi semua env yang kita butuhkan.
 */
$wanted = [
    'APP_NAME', 'APP_ENV', 'APP_DEBUG', 'APP_KEY', 'APP_URL',
    'DB_CONNECTION', 'DB_DATABASE',
    'SESSION_DRIVER', 'SESSION_LIFETIME', 'CACHE_STORE', 'QUEUE_CONNECTION',
    'MIDTRANS_SERVER_KEY', 'MIDTRANS_CLIENT_KEY', 'MIDTRANS_IS_PRODUCTION',
    'MIDTRANS_IS_SANITIZED', 'MIDTRANS_IS_3DS',
    'LOG_CHANNEL', 'FILESYSTEM_DISK',
];

foreach ($wanted as $key) {
    $raw = getenv($key);
    if ($raw === false && isset($_ENV[$key])) {
        $raw = $_ENV[$key];
    }
    if ($raw === false || $raw === null) {
        continue;
    }

    $value = $raw;

    // "SESSION_DRIVER=file" -> "file"
    if (str_starts_with($value, $key . '=')) {
        $value = substr($value, strlen($key) + 1);
    }

    $value = trim($value, " \t\n\r\0\x0B\"'");

    putenv("$key=$value");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;

    if ($key === 'APP_DEBUG') {
        $debug = strtolower($value) === 'true';
    }
}

// Vercel: hanya /tmp yang writable. Arahkan storage ke sana.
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

// SQLite di serverless harus berada di /tmp dan disiapkan sekali per instance.
$dbPath = $_ENV['DB_DATABASE'] ?? '/tmp/artisankopi.sqlite';
if (! str_starts_with($dbPath, '/tmp/')) {
    $dbPath = '/tmp/artisankopi.sqlite';
    putenv("DB_DATABASE=$dbPath");
    $_ENV['DB_DATABASE']    = $dbPath;
    $_SERVER['DB_DATABASE'] = $dbPath;
}

if ($_ENV['DB_CONNECTION'] === 'sqlite' && ! is_file($dbPath)) {
    @touch($dbPath);
    $GLOBALS['__needs_migrate'] = true;
}

$base = dirname(__DIR__);



// Diagnostik cepat: /health?__diag=1
if (isset($_GET['__diag'])) {
    header('Content-Type: text/plain; charset=UTF-8');
    echo "PHP " . PHP_VERSION . "\n";
    echo "base exists: " . (is_dir($base) ? 'yes' : 'no') . "\n";
    echo "autoload: " . (is_file("$base/vendor/autoload.php") ? 'yes' : 'no') . "\n";
    echo "bootstrap: " . (is_file("$base/bootstrap/app.php") ? 'yes' : 'no') . "\n";
    echo "public/index: " . (is_file("$base/public/index.php") ? 'yes' : 'no') . "\n";
    echo "tmp writable: " . (is_writable('/tmp') ? 'yes' : 'no') . "\n";
    echo "db path: " . ($_ENV['DB_DATABASE'] ?? '-') . " exists=" . (is_file($_ENV['DB_DATABASE'] ?? '') ? 'yes' : 'no') . "\n";
    echo "-- env --\n";
    foreach (['APP_ENV','APP_DEBUG','APP_KEY','DB_CONNECTION','DB_DATABASE','SESSION_DRIVER','CACHE_STORE'] as $k) {
        $v = $_ENV[$k] ?? '(unset)';
        if ($k === 'APP_KEY' && strlen($v) > 12) { $v = substr($v, 0, 12) . '...'; }
        echo "$k = $v\n";
    }
    echo "-- php-error.log --\n";
    echo @file_get_contents('/tmp/php-error.log') ?: '(empty)';
    echo "\n-- vendor check --\n";
    echo "framework: " . (is_dir("$base/vendor/laravel/framework") ? 'yes' : 'no') . "\n";
    exit;
}

try {
    // Autoloader harus dimuat SEBELUM bootstrap/app.php memakai kelas framework.
    require_once "$base/vendor/autoload.php";

    // bootstrap/cache/packages.php dari build lokal mendaftarkan provider dev
    // (mis. laravel/pail) yang tidak ikut ter-deploy. Laravel membangun ulang
    // cache ini dari vendor/composer/installed.json — yang juga dibawa dari
    // build lokal. Jadi kita TIMPA dengan daftar provider yang memang ada.
    $packagesManifest = [
        'laravel/tinker' => ['providers' => ['Laravel\\Tinker\\TinkerServiceProvider']],
        'nesbot/carbon' => ['providers' => ['Carbon\\Laravel\\ServiceProvider']],
        'midtrans/midtrans-php' => ['providers' => []],
    ];
    @mkdir("$base/bootstrap/cache", 0777, true);
    @file_put_contents(
        "$base/bootstrap/cache/packages.php",
        "<?php return " . var_export($packagesManifest, true) . ";"
    );
    @file_put_contents("$base/bootstrap/cache/services.php", "<?php return [];");

    if (! empty($GLOBALS['__needs_migrate'])) {
        // Boot aplikasi console untuk migrasi + seed awal (sekali per cold start).
        $app = require "$base/bootstrap/app.php";
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
        $kernel->bootstrap();
        $kernel->call('migrate', ['--force' => true]);
        $kernel->call('db:seed', ['--force' => true]);
        $kernel->terminate(Illuminate\Http\Request::capture(), new Illuminate\Http\Response());
    }

    require "$base/public/index.php";
} catch (\Throwable $e) {
    @file_put_contents('/tmp/php-error.log', (string) $e, FILE_APPEND);
    header('Content-Type: text/plain; charset=UTF-8', true, 500);
    if ($debug) {
        echo "BOOTSTRAP ERROR: " . get_class($e) . "\n" . $e->getMessage() . "\n"
           . $e->getFile() . ':' . $e->getLine() . "\n";
    } else {
        echo "Aplikasi gagal dimuat.";
    }
}
