<?php
/**
 * Entry point Laravel untuk Vercel Serverless Function.
 *
 * Catatan arsitektur:
 * - Vercel menaruh aplikasi di /var/task (read-only); hanya /tmp yang writable.
 * - SQLite dipakai di /tmp dan di-migrate+seed otomatis pada cold start pertama.
 *   Setiap instance function punya /tmp sendiri, jadi untuk data yang benar-benar
 *   persisten antar instance gunakan Postgres (Neon/Supabase).
 */

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', '/dev/stderr');

$debug = false;

/**
 * Vercel dashboard kadang menyimpan nilai env sebagai "KEY=value" utuh
 * (bukan hanya value). Normalisasi semua env yang kita butuhkan.
 */
$wanted = [
    'APP_NAME', 'APP_ENV', 'APP_DEBUG', 'APP_KEY', 'APP_URL',
    'DB_CONNECTION', 'DB_DATABASE', 'DB_URL',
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

if ($debug) {
    ini_set('display_errors', '1');
}

// Arahkan storage ke /tmp (filesystem /var/task read-only).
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

// Laravel generates its package and service manifests at runtime.
foreach (['APP_PACKAGES_CACHE' => 'packages.php', 'APP_SERVICES_CACHE' => 'services.php'] as $key => $file) {
    $path = "$storageTmp/framework/cache/$file";
    putenv("$key=$path");
    $_ENV[$key] = $_SERVER[$key] = $path;
}

// SQLite wajib berada di /tmp.
if (($_ENV['DB_CONNECTION'] ?? 'sqlite') === 'sqlite') {
    $dbPath = $_ENV['DB_DATABASE'] ?? '/tmp/artisankopi.sqlite';
    if (! str_starts_with($dbPath, '/tmp/')) {
        $dbPath = '/tmp/artisankopi.sqlite';
    }
    putenv("DB_DATABASE=$dbPath");
    $_ENV['DB_DATABASE'] = $_SERVER['DB_DATABASE'] = $dbPath;
}

$needsMigrate = false;
if (($_ENV['DB_CONNECTION'] ?? 'sqlite') === 'sqlite' && ! is_file($dbPath)) {
    @touch($dbPath);
    $needsMigrate = true;
}

$base = dirname(__DIR__);

try {
    // Autoloader harus dimuat SEBELUM bootstrap/app.php memakai kelas framework.
    require_once "$base/vendor/autoload.php";

    if ($needsMigrate) {
        // Cold start pertama: migrasi + seed data awal.
        $app = require "$base/bootstrap/app.php";
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
        $kernel->bootstrap();
        if ($kernel->call('migrate', ['--force' => true]) !== 0 ||
            $kernel->call('db:seed', ['--force' => true]) !== 0) {
            throw new RuntimeException('SQLite initialization failed.');
        }
        $app->handleRequest(Illuminate\Http\Request::capture());
        return;
    }

    require "$base/public/index.php";
} catch (\Throwable $e) {
    // Keep request data and credentials out of both the response and runtime logs.
    error_log(sprintf(
        'Laravel bootstrap failed: %s (code %s) at %s:%d',
        get_class($e), $e->getCode(), basename($e->getFile()), $e->getLine()
    ));
    header('Content-Type: text/plain; charset=UTF-8', true, 500);
    if ($debug) {
        echo "BOOTSTRAP ERROR: " . get_class($e) . "\n" . $e->getMessage() . "\n"
           . $e->getFile() . ':' . $e->getLine() . "\n";
    } else {
        echo "Aplikasi gagal dimuat.";
    }
}
