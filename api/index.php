<?php
/**
 * Entry point Laravel untuk Vercel Serverless Function.
 *
 * Catatan arsitektur:
 * - Vercel menaruh aplikasi di /var/task (read-only); hanya /tmp yang writable.
 * - SQLite dipakai di /tmp dan di-migrate+seed otomatis pada cold start pertama.
 *   Setiap instance function punya /tmp sendiri, jadi untuk data yang benar-benar
 *   persisten antar instance gunakan Postgres (Neon/Supabase) lewat DB_URL.
 * - Instance Application dibuat SEKALI di sini lalu dipakai untuk migrate/seed
 *   maupun untuk menangani request. Jangan require public/index.php: file itu
 *   memakai require_once yang pada request kedua mengembalikan true, bukan
 *   objek Application (penyebab fatal "handleRequest() on true").
 */

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
// /dev/stderr terbaca di Vercel Runtime Logs; file /tmp hanya lokal ke instance.
ini_set('error_log', '/dev/stderr');

$debug = false;

/**
 * Vercel dashboard kadang menyimpan nilai env sebagai "KEY=value" utuh
 * (bukan hanya value). Normalisasi semua env yang kita butuhkan.
 */
$wanted = [
    'APP_NAME', 'APP_ENV', 'APP_DEBUG', 'APP_KEY', 'APP_URL',
    'DB_CONNECTION', 'DB_DATABASE', 'DB_URL', 'DB_HOST', 'DB_PORT',
    'DB_USERNAME', 'DB_PASSWORD', 'DB_SSLMODE',
    'SESSION_DRIVER', 'SESSION_LIFETIME', 'CACHE_STORE', 'QUEUE_CONNECTION',
    'MIDTRANS_SERVER_KEY', 'MIDTRANS_CLIENT_KEY', 'MIDTRANS_IS_PRODUCTION',
    'MIDTRANS_IS_SANITIZED', 'MIDTRANS_IS_3DS',
    'ADMIN_INITIAL_PASSWORD', 'ADMIN_INITIAL_EMAIL',
    'LOG_CHANNEL', 'LOG_LEVEL', 'FILESYSTEM_DISK',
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

// APP_KEY wajib untuk enkripsi cookie/sesi Laravel. Jika env belum diset di
// dashboard Vercel, buat kunci acak per-instance supaya aplikasi tetap hidup
// (demo); untuk data persisten set APP_KEY di dashboard dan pakai Postgres.
if (empty($_ENV['APP_KEY']) && empty(getenv('APP_KEY'))) {
    $fallbackKey = 'base64:' . base64_encode(random_bytes(32));
    putenv("APP_KEY=$fallbackKey");
    $_ENV['APP_KEY'] = $_SERVER['APP_KEY'] = $fallbackKey;
    @file_put_contents('php://stderr', '[artisankopi] APP_KEY not set; generated ephemeral key for this instance.' . PHP_EOL, FILE_APPEND);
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

// Laravel menulis package & service manifest saat runtime; bootstrap/cache
// di /var/task read-only, jadi arahkan ke /tmp.
foreach (['APP_PACKAGES_CACHE' => 'packages.php', 'APP_SERVICES_CACHE' => 'services.php'] as $key => $file) {
    $path = "$storageTmp/framework/cache/$file";
    putenv("$key=$path");
    $_ENV[$key] = $path;
    $_SERVER[$key] = $path;
}

// Postgres (DB_URL) dipakai apa adanya — config/database.php membaca DB_URL.
// SQLite dipaksa ke /tmp agar selalu writable.
$connection = $_ENV['DB_CONNECTION'] ?? 'sqlite';
if ($connection !== 'pgsql' || empty($_ENV['DB_URL'])) {
    $dbPath = $_ENV['DB_DATABASE'] ?? '/tmp/artisankopi.sqlite';
    if (! str_starts_with($dbPath, '/tmp/')) {
        $dbPath = '/tmp/artisankopi.sqlite';
    }
    putenv('DB_CONNECTION=sqlite');
    putenv("DB_DATABASE=$dbPath");
    $_ENV['DB_CONNECTION'] = $_SERVER['DB_CONNECTION'] = 'sqlite';
    $_ENV['DB_DATABASE']   = $_SERVER['DB_DATABASE']   = $dbPath;
    $connection = 'sqlite';
    if (! is_file($dbPath)) {
        @touch($dbPath);
    }
}

$base = dirname(__DIR__);

try {
    // Autoloader harus dimuat SEBELUM bootstrap/app.php memakai kelas framework.
    require_once "$base/vendor/autoload.php";

    // Instance Application dibuat sekali dan dipakai untuk semuanya.
    $app = require "$base/bootstrap/app.php";

    // Cek skema: SQLite per-instance dan Postgres bersama-sama tertangani.
    $hasSchema = false;
    try {
        $pdo = Illuminate\Support\Facades\DB::connection()->getPdo();
        // Probe langsung via PDO: tidak butuh Application booted, dan tidak
        // bergantung pada cache/connection resolver yang belum siap.
        $pdo->query('select 1 from products limit 1');
        $hasSchema = true;
    } catch (\Throwable $ignoreSchema) {
        $hasSchema = false;
    }

    if (! $hasSchema) {
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
        $kernel->bootstrap();
        if ($kernel->call('migrate', ['--force' => true]) !== 0) {
            throw new RuntimeException('Migrasi database gagal.');
        }
        if ($kernel->call('db:seed', ['--force' => true]) !== 0) {
            throw new RuntimeException('Seeder database gagal.');
        }
    }

    $app->handleRequest(Illuminate\Http\Request::capture());
} catch (\Throwable $e) {
    @file_put_contents('php://stderr', '[artisankopi] ' . get_class($e) . ': ' . $e->getMessage()
        . ' @ ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL, FILE_APPEND);
    if (! headers_sent()) {
        header('Content-Type: text/plain; charset=UTF-8', true, 500);
    }
    if ($debug) {
        echo "BOOTSTRAP ERROR: " . get_class($e) . "\n" . $e->getMessage() . "\n"
           . $e->getFile() . ':' . $e->getLine() . "\n";
    } else {
        echo "Aplikasi gagal dimuat.";
    }
}
