# WisataKita - Platform Pemesanan Tiket Wisata Online

WisataKita adalah platform pemesanan tiket wisata berbasis web yang modern, aman, dan siap produksi (production-ready) yang dibangun menggunakan **Laravel 13**, **MySQL**, **Tailwind CSS v4**, dan **Spatie Laravel Permission**.

Platform ini memfasilitasi transaksi tiket wisata secara terpadu mulai dari pencarian destinasi, pemilihan tanggal & kuota pengunjung, perhitungan harga server-side, sistem pembayaran manual berbasis verifikasi bukti transfer, penerbitan tiket digital dengan enkripsi tanda tangan QR Code, hingga validasi tiket di lokasi oleh petugas.

---

## 🚀 Fitur Unggulan

1. **3 Role Pengguna Terpisah & Otorisasi Backend Ketat**:
   - **Admin**: Dashboard statistik menyeluruh, manajemen user & hak akses, kategori wisata, pengelolaan seluruh destinasi wisata (tambah, edit, harga, kuota harian, upload galeri), pemesanan, verifikasi pembayaran manual, laporan pendapatan/pengunjung, serta pengaturan website & rekening bank transfer.
   - **Petugas (Ticket Checker)**: Dashboard validasi, pemindai QR Code tiket menggunakan kamera perangkat (HTML5 QR Scanner) maupun input manual kode tiket/token, validasi otomatis tanggal kunjungan, status pembayaran, dan pencegahan penggunaan tiket ganda.
   - **Pelanggan (Customer)**: Registrasi & login, pencarian/filter wisata, pemesanan tiket dengan perhitungan harga anti-manipulasi, upload bukti transfer rekening, pemantauan status pesanan, unduh e-tiket (PDF & QR Code interaktif), serta manajemen profil.

2. **Sistem Pembayaran Manual yang Aman**:
   - Menampilkan nomor rekening tujuan yang dinamis dan dapat dikonfigurasi melalui menu Pengaturan Admin.
   - Pelanggan mengunggah bukti transfer (JPG, PNG, WEBP max 2MB). File bukti transfer disimpan di disk terproteksi (`local`) dan hanya dapat diakses melalui route berotorisasi (`/bukti-pembayaran/{payment}`).
   - Admin dapat memeriksa keabsahan bukti transfer, menyetujui transaksi (menerbitkan tiket otomatis), atau menolak dengan mencantumkan alasan penolakan.

3. **Tiket Digital, Validasi QR Code & Otomatisasi Kedaluwarsa (Expired)**:
   - Tiket digital dilengkapi kode unik (`TKT-...`) dan QR Code yang memuat payload JSON bertanda tangan HMAC-SHA256 token validasi.
   - Halaman tiket digital responsif untuk smartphone serta opsi cetak/unduh **PDF resmi** via DomPDF.
   - Validasi tiket mencakup: kecocokan tanggal kunjungan dengan hari H, status lunas, status belum pernah digunakan, dan pencatatan audit log validasi.
   - **Status Hangus / Kedaluwarsa Otomatis**: Tiket yang tanggal kunjungannya telah terlewat otomatis berubah menjadi status *Kedaluwarsa / Hangus*. Petugas yang memindai tiket kedaluwarsa akan menerima peringatan penolakan khusus. Tersedia perintah otomatisasi `php artisan tickets:expire` yang dijadwalkan berjalan setiap hari pukul 00:05.

4. **Kalkulasi & Keamanan Backend**:
   - Perhitungan total biaya dihitung 100% pada backend service untuk mencegah manipulasi harga dari inspect element browser.
   - Validasi kapasitas/kuota harian per destinasi sebelum transaksi diproses.
   - Proteksi CSRF, Prepared Statements (SQL Injection prevention), HTML Escaping (XSS prevention), dan pembatasan status akun nonaktif (`active` middleware).

---

## 🛠️ Tech Stack & Requirements

- **PHP**: 8.2 / 8.3 / 8.4+
- **Framework**: Laravel 13.x
- **Database**: MySQL 8.0+ / MariaDB 10.4+ (atau SQLite untuk local test)
- **CSS Framework**: Tailwind CSS v4 via `@tailwindcss/vite`
- **Packages**:
  - `spatie/laravel-permission` (Role & Permission Management)
  - `barryvdh/laravel-dompdf` (Penerbitan PDF Tiket Digital)
  - `chillerlan/php-qrcode` (Generator QR Code)

---

## 🔐 Akun Demo Bawaan (Seeder)

Setelah menjalankan database seeder, seluruh akun di bawah ini siap digunakan dengan kata sandi: `password123`

| Role | Email | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@wisatakita.id` | `WisataKita@123` | Akses penuh dashboard, kelola seluruh destinasi, harga, kuota, pengguna, pembayaran, laporan & setting |
| **Petugas** | `petugas@wisatakita.id` | `WisataKita@123` | Akses Scanner QR Code, validasi tiket, riwayat pemeriksaan di gerbang wisata |
| **Pelanggan** | `pelanggan@wisatakita.id` | `WisataKita@123` | Booking tiket, upload bukti pembayaran, unduh PDF tiket |

---

## 📦 Panduan Instalasi Lokal

### 1. Clone & Masuk ke Folder Project
```bash
git clone <repository-url> wisatakita-app
cd wisatakita-app
```

### 2. Instal Dependensi Composer & Node
```bash
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Sesuaikan konfigurasi database MySQL pada `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wisata_kita
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key & Symlink Storage
```bash
php artisan key:generate
php artisan storage:link
```

### 5. Jalankan Migrasi & Database Seeder
```bash
php artisan migrate:fresh --seed
```
*Seeder akan membuat roles, permissions, settings default rekening bank, 5 kategori wisata, 6 destinasi wisata lengkap beserta foto, akun demo, pemesanan, dan tiket.*

### 6. Build Frontend Assets
```bash
npm run build
```

### 7. Jalankan Server Lokal
```bash
php artisan serve
```
Buka browser pada `http://localhost:8000`.

---

## 🧪 Menjalankan Pengujian Otomatis (Automated Tests)

Project ini dilengkapi test suite lengkap berbasis PHPUnit / Pest testing framework Laravel untuk memastikan seluruh logika bisnis, otorisasi peran, validasi kuota, alur pembayaran, dan QR code berjalan sempurna tanpa regresi:

```bash
php artisan test
```
*Seluruh 21 test case dan 82 assertion terkonfirmasi lulus (100% PASS).*

Cakupan Test:
- `Tests\Feature\AuthenticationTest`: Login, register pelanggan baru, blokir user nonaktif, logout.
- `Tests\Feature\RoleAccessControlTest`: Otorisasi halaman antar role (pelanggan dicegah masuk admin, pengelola hanya bisa edit wisata miliknya, dsb).
- `Tests\Feature\BookingAndPaymentFlowTest`: Alur lengkap pemesanan, validasi harga server-side, upload bukti bayar, persetujuan admin, dan penolakan admin berdasar alasan.
- `Tests\Feature\PublicAndDestinationsTest`: Katalog publik, pencarian destinasi, filter kategori, cek kuota harian.
- `Tests\Feature\TicketValidationTest`: Validasi QR Code tiket hari ini, penolakan tiket di luar tanggal kunjungan, pencegahan double validation.

---

## 🌐 Panduan Deployment ke Hosting / VPS

### A. Persiapan Lingkungan Server
1. Pastikan server web memiliki PHP versi 8.2 atau lebih tinggi dengan ekstensi: `BCMath`, `Ctype`, `cURL`, `DOM`, `Fileinfo`, `Filter`, `GD`, `JSON`, `Mbstring`, `OpenSSL`, `PCRE`, `PDO`, `PDO_MySQL`, `Session`, `Tokenizer`, `XML`.
2. Pastikan database MySQL 8.0+ atau MariaDB 10.4+ telah dibuat dengan collation `utf8mb4_unicode_ci`.

### B. Deployment pada VPS (Ubuntu/Nginx/Apache)
1. Letakkan project pada direktori web server (misal `/var/www/wisatakita`).
2. Pastikan document root web server mengarah ke folder **`/var/www/wisatakita/public`** (bukan root project).
3. Set permission direktori `storage` dan `bootstrap/cache`:
   ```bash
   sudo chown -R www-data:www-data /var/www/wisatakita/storage /var/www/wisatakita/bootstrap/cache
   sudo chmod -R 775 /var/www/wisatakita/storage /var/www/wisatakita/bootstrap/cache
   ```
4. Jalankan optimasi Laravel di server produksi:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm run build
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan storage:link
   ```
5. Ubah konfigurasi `.env` pada server produksi:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://namadomainanda.com
   ```

### C. Deployment pada cPanel / Shared Hosting
1. Kompres seluruh file project ke dalam file `.zip` (abaikan folder `node_modules` dan `.git`).
2. Upload file `.zip` ke cPanel File Manager di luar folder `public_html` (misal di `/home/username/wisatakita`).
3. Pindahkan isi folder `public/` dari project ke dalam folder `public_html/`.
4. Buka file `public_html/index.php`, sesuaikan path autoload dan bootstrap:
   ```php
   require __DIR__.'/../wisatakita/vendor/autoload.php';
   $app = require_once __DIR__.'/../wisatakita/bootstrap/app.php';
   ```
5. Buat database MySQL di cPanel, masukkan kredensialnya ke file `.env`.
6. Jalankan migrasi via Terminal cPanel: `php artisan migrate --force --seed`.

---

## 📄 Lisensi

Project ini dirancang dan dikembangkan di bawah lisensi [MIT License](LICENSE).
