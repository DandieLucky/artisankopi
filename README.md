# ☕ Artisan Kopi - Modern Coffee Shop QR Ordering & Payment System

Aplikasi pemesanan makanan dan minuman coffee shop modern berbasis **Laravel 13**, **PHP 8.3+**, **Tailwind CSS 4**, dan **Midtrans Payment Gateway**. Dilengkapi dengan pemesanan berbasis scan QR barcode meja makan dinamis, panel operasional kasir/barista, dan arsitektur siap deployment ke cloud gratis (Vercel Serverless + Neon Free PostgreSQL; storefront statis di GitHub Pages).

---

## 🌟 Fitur Utama

1. **Pemesanan Mandiri Scan QR Meja Dinamis**:
   - Pelanggan memindai QR code di meja untuk membuka menu dengan identitas meja unik dan aman.
   - Identitas meja otomatis terbawa dari pemilihan menu, keranjang, checkout, hingga pembuatan pesanan.
   - Meja nonaktif atau token tidak valid ditolak oleh sistem.
2. **Katalog Menu & Micro-Interactions**:
   - Filter kategori (Espresso, Manual Brew, Non-Coffee, Coffee Beans) & pencarian produk real-time.
   - Animasi uap kopi (coffee steam SVG) dan micro-interactions yang elegan dan ringan.
   - Mendukung aksesibilitas `prefers-reduced-motion`.
3. **Pembayaran Midtrans Sandbox & Idempotent Webhook**:
   - Mendukung integrasi Midtrans Snap (QRIS, GoPay, ShopeePay, Virtual Account).
   - Verifikasi SHA512 signature backend: `hash('sha512', order_id + status_code + gross_amount + server_key)`.
   - Webhook idempoten mencegah pemrosesan transaksi ganda.
   - Pengembalian stok otomatis jika transaksi dibatalkan atau kedaluwarsa.
   - Mode simulasi demo instan untuk pengujian tanpa kartu kredit/API key.
4. **Pelacakan Pesanan Aman (Order Tracking)**:
   - Pelacakan status pengerjaan (Menunggu → Diproses → Siap Disajikan → Selesai).
   - Menggunakan token pelacakan acak tanpa membocorkan privasi pelanggan.
5. **Panel Admin & Operasional Kedai**:
   - Susunan navigasi terstruktur: Dashboard, Pesanan, Menu Produk, Kategori, QR Meja, Pengaturan.
   - Dashboard dengan statistik real database: Total pesanan, menunggu, diproses, selesai, dan omzet penjualan lunas.
   - Manajemen Meja (CRUD meja, toggle aktif/nonaktif, regenerasi token QR, lembar cetak standee meja).
   - Proteksi integritas data: Meja yang memiliki riwayat pesanan tidak dapat dihapus sembarangan.

---

## 🚀 Panduan Menjalankan Secara Lokal

### Prasyarat
- PHP 8.3 atau 8.4+
- Composer 2.x
- Node.js 18+ & npm
- Ekstensi PHP: `pdo`, `sqlite3` atau `pdo_pgsql`, `mbstring`, `gd`

### Langkah Setup
1. **Clone repository & masuk ke direktori**:
   ```bash
   git clone <repo-url>
   cd artisankopi
   ```
2. **Pasang Dependensi**:
   ```bash
   composer install
   npm install
   ```
3. **Konfigurasi Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Siapkan Database SQLite**:
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```
5. **Jalankan Aplikasi**:
   ```bash
   php artisan serve
   ```
   Buka di browser: [http://127.0.0.1:8000](http://127.0.0.1:8000)

### Kredensial Admin Default
- **URL Admin**: [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)
- **Email**: `admin@artisankopi.com` (atau `admin@foodie.com`)
- **Password**: `password`

---

## ☁️ Panduan Deployment Gratis (Vercel Serverless + Neon PostgreSQL)

Deployment aktif saat ini:
- **Backend Laravel**: <https://artisankopi.vercel.app> (Vercel Serverless, `vercel-php` runtime)
- **Storefront menu**: <https://dandielucky.github.io/artisankopi/> (GitHub Pages, branch `gh-pages`)
- **Admin**: <https://artisankopi.vercel.app/login>

Alur integrasi: setiap push ke branch `main` di GitHub otomatis memicu deploy Vercel. Storefront di GitHub Pages membaca `window.ARTISAN_BACKEND` dari `storefront/config.js` dan mengambil katalog dari `GET /catalog` milik backend Vercel.

### 1. Buat Database PostgreSQL di Neon (Gratis)
1. Buka [neon.tech](https://neon.tech) dan daftar akun gratis.
2. Buat project baru bernama `artisan-kopi`.
3. Di **Dashboard Neon**, salin string koneksi database (**Connection String**), contohnya:
   ```text
   postgresql://artisan_owner:***@ep-cool-frost-123456.ap-southeast-1.aws.neon.tech/artisan?sslmode=require
   ```

> Tanpa `DB_URL`, backend Vercel jatuh ke SQLite di `/tmp` milik instance function.
> Data (pesanan, stok, akun admin) hilang setiap instance dingin — cocok hanya untuk demo.

### 2. Environment Variables di Vercel

Project Vercel: `artisankopi` (team `dandie-lucky-s-projects`). Buka **Settings → Environment Variables** dan tambahkan:

| Key | Value Contoh | Keterangan |
|---|---|---|
| `APP_NAME` | `Artisan Kopi` | Nama Toko |
| `APP_ENV` | `production` | Mode Produksi |
| `APP_DEBUG` | `false` | Matikan debug untuk keamanan |
| `APP_KEY` | `base64:...` (32 byte) | Kunci enkripsi; bila kosong, entry point membuat kunci acak per instance |
| `APP_URL` | `https://artisankopi.vercel.app` | URL publik backend |
| `DB_CONNECTION` | `pgsql` | Driver database |
| `DB_URL` | *String koneksi Neon* | URL PostgreSQL Neon |
| `SESSION_DRIVER` | `database` | Sesi disimpan di PostgreSQL |
| `QUEUE_CONNECTION` | `database` | Antrean disimpan di PostgreSQL |
| `CACHE_STORE` | `database` | Cache di PostgreSQL |
| `ADMIN_INITIAL_PASSWORD` | *password kuat pilihan Anda* | Jika kosong, seeder memakai `password` (demo) |
| `MIDTRANS_SERVER_KEY` | `SB-Mid-server-xxxx` | Server Key Midtrans Sandbox |
| `MIDTRANS_CLIENT_KEY` | `SB-Mid-client-xxxx` | Client Key Midtrans Sandbox |
| `MIDTRANS_IS_PRODUCTION` | `false` | Mode Sandbox Midtrans |

### 3. Cara kerja build Vercel
- Runtime `vercel-php@0.9.0` (PHP 8.5) menjalankan `composer install` otomatis lalu mem-bundle `vendor/` ke function.
- `api/index.php` adalah satu-satunya entry point: membuat instance Laravel sekali, memastikan skema database ada (migrate + seed otomatis bila kosong), lalu menangani request.
- `bootstrap/cache` dan `storage/` dialihkan ke `/tmp` karena `/var/task` read-only di serverless.
- Aset statis (`/css`, `/images`, `/build`, `/favicon.ico`, `/robots.txt`) dilayani langsung lewat `routes` di `vercel.json`.

### 4. Storefront GitHub Pages
```bash
sh scripts/build-pages.sh dist-pages   # hasil build: dist-pages/
```
Isi `storefront/config.js` dengan `window.ARTISAN_BACKEND = "https://artisankopi.vercel.app"`, lalu publikasikan `dist-pages/` ke branch `gh-pages` (Pages sudah dikonfigurasi ke branch itu, root folder).

> Konfigurasi Render lama dipindahkan ke `deploy-archive/render.yaml` dan **tidak** dipakai oleh deployment aktif (service Render tidak pernah dibuat — `onrender.com` mengembalikan 404).

---

## 🔒 Konfigurasi Webhook Midtrans Sandbox
Pada Dashboard Midtrans Sandbox ([dashboard.sandbox.midtrans.com](https://dashboard.sandbox.midtrans.com)):
1. Masuk ke **Settings** > **Configuration**.
2. Masukkan URL Webhook ke:
   ```text
   https://artisankopi.vercel.app/midtrans/notification
   ```
3. Klik **Save Changes**.

---

## 📄 Lisensi
Hak Cipta &copy; 2026 Artisan Kopi. Dilisensikan di bawah [MIT License](LICENSE).
