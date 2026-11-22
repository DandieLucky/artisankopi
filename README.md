# ☕ Artisan Kopi - Modern Coffee Shop QR Ordering & Payment System

Aplikasi pemesanan makanan dan minuman coffee shop modern berbasis **Laravel 13**, **PHP 8.3+**, **Tailwind CSS 4**, dan **Midtrans Payment Gateway**. Dilengkapi dengan pemesanan berbasis scan QR barcode meja makan dinamis, panel operasional kasir/barista, dan arsitektur siap deployment ke cloud gratis (Render Free + Neon Free PostgreSQL).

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

## ☁️ Panduan Deployment Gratis (Neon PostgreSQL + Render)

### 1. Buat Database PostgreSQL di Neon (Gratis)
1. Buka [neon.tech](https://neon.tech) dan daftar akun gratis.
2. Buat project baru bernama `artisan-kopi`.
3. Di **Dashboard Neon**, salin string koneksi database (**Connection String**), contohnya:
   ```text
   postgresql://artisan_owner:npg_xxxx@ep-cool-frost-123456.ap-southeast-1.aws.neon.tech/artisan?sslmode=require
   ```

### 2. Hubungkan ke Render Web Service (Gratis)
1. Masuk ke akun [render.com](https://render.com).
2. Klik **New +** > **Web Service** > pilih repository GitHub proyek ini.
3. Konfigurasi service:
   - **Environment**: `Docker` (Dockerfile sudah disediakan di root repository).
   - **Region**: `Singapore` (terdekat dengan Indonesia).
   - **Plan**: `Free`.
   - **Health Check Path**: `/health`.
4. Tambahkan **Environment Variables** berikut di menu **Environment**:
   | Key | Value Contoh | Keterangan |
   |---|---|---|
   | `APP_NAME` | `Artisan Kopi` | Nama Toko |
   | `APP_ENV` | `production` | Mode Produksi |
   | `APP_DEBUG` | `false` | Matikan debug untuk keamanan |
   | `APP_KEY` | *(Klik tombol 'Generate' di Render)* | Kunci enkripsi 32-karakter |
   | `APP_URL` | `https://artisan-kopi.onrender.com` | URL domain publik Render Anda |
   | `DB_CONNECTION` | `pgsql` | Driver database |
   | `DB_URL` | *String koneksi Neon yang Anda salin* | URL PostgreSQL Neon |
   | `SESSION_DRIVER` | `database` | Sesi disimpan di PostgreSQL |
   | `QUEUE_CONNECTION` | `database` | Antrean disimpan di PostgreSQL |
   | `CACHE_STORE` | `database` | Cache di PostgreSQL |
   | `MIDTRANS_SERVER_KEY` | `SB-Mid-server-xxxx` | Server Key Midtrans Sandbox Anda |
   | `MIDTRANS_CLIENT_KEY` | `SB-Mid-client-xxxx` | Client Key Midtrans Sandbox Anda |
   | `MIDTRANS_IS_PRODUCTION` | `false` | Mode Sandbox Midtrans |

5. Klik **Create Web Service**.
6. Container Docker akan otomatis:
   - Mengompilasi aset frontend menggunakan Vite.
   - Menjalankan dependensi Composer produksi.
   - Menjalankan migrasi database PostgreSQL dan seeder meja awal secara otomatis.
   - Menyalakan server web Apache pada port yang diberikan Render.

---

## 🔒 Konfigurasi Webhook Midtrans Sandbox
Pada Dashboard Midtrans Sandbox ([dashboard.sandbox.midtrans.com](https://dashboard.sandbox.midtrans.com)):
1. Masuk ke **Settings** > **Configuration**.
2. Masukkan URL Webhook ke:
   ```text
   https://<domain-render-anda>.onrender.com/midtrans/notification
   ```
3. Klik **Save Changes**.

---

## 📄 Lisensi
Hak Cipta &copy; 2026 Artisan Kopi. Dilisensikan di bawah [MIT License](LICENSE).
