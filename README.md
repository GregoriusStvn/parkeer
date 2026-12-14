# PARKEER — Sistem Manajemen Parkir Cash-Only

PARKEER adalah aplikasi manajemen operasional parkir berbasis web untuk pencatatan kendaraan masuk/keluar, perhitungan tarif otomatis, pencetakan karcis dan struk thermal 80mm, pemantauan kapasitas zona, serta laporan keuangan tunai.

## Arsitektur & Teknologi

- **Backend**: Laravel 12 (PHP 8.3), PostgreSQL
- **Frontend**: Blade, Tailwind CSS v4, Alpine.js, Chart.js (bundled via Vite)
- **Web Server / Container**: Apache (`php:8.3-apache`), multi-stage Docker build
- **Deployment**: Railway (`Dockerfile` + `railway.toml`)

## Peran Pengguna & Fitur Utama

| Peran | Akses Utama |
| :--- | :--- |
| **Admin** | Dashboard okupansi & tren 7 hari, manajemen pengguna (`/admin/user`), pengaturan lokasi/tarif/kapasitas zona (`/admin/pengaturan`), monitoring log aktivitas (`/admin/monitoring`), dan laporan keuangan (`/laporan`). |
| **Petugas** | Pos operasional (`/petugas/dashboard`), pencatatan masuk & cetak karcis barcode 80mm (`/petugas/masuk`), kasir keluar tunai dengan kalkulator kembalian & denda karcis hilang (`/petugas/keluar`), serta cetak struk lunas. |
| **Owner** | Laporan pendapatan, rincian per jenis kendaraan, filter periode/tarif/petugas, cetak laporan, dan ekspor CSV (`/laporan`, `/laporan/export`). |

## Akun Demo Bawaan

Seeder bawaan bersifat idempoten dan menyediakan akun awal berikut (password: `12345`):

| Role | Username | Nama |
| :--- | :--- | :--- |
| Admin | `admin_steven` | Gregorius Steven |
| Petugas | `petugas_agung` | Agung Setyo |
| Owner | `owner_andi` | Andi Wijaya |

## Menjalankan Secara Lokal

1. Salin file environment dan sesuaikan koneksi PostgreSQL:
   ```bash
   cp .env.example .env
   ```
2. Pasang dependensi PHP dan Node.js:
   ```bash
   composer install
   npm install
   ```
3. Buat application key, build aset frontend, lalu jalankan migrasi & seeder:
   ```bash
   php artisan key:generate
   npm run build
   php artisan migrate --seed
   ```
4. Jalankan server pengembangan:
   ```bash
   php artisan serve
   ```

## Deployment Docker & Railway

Konfigurasi kontainer berada di `Dockerfile`, `.dockerignore`, `docker/apache-vhost.conf`, `docker/entrypoint.sh`, dan `railway.toml`.

### Variabel Environment Produksi

```env
APP_NAME=PARKEER
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...
APP_URL=https://<domain-anda>
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id

DB_CONNECTION=pgsql
DB_URL=${{Postgres.DATABASE_URL}}

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
LOG_CHANNEL=stderr
```

### Alur Startup Kontainer

Saat kontainer dijalankan, `docker/entrypoint.sh` akan:
1. Menyesuaikan `Listen` dan `VirtualHost` Apache ke `$PORT` (default `8080`).
2. Memastikan izin direktori `storage/` dan `bootstrap/cache/`.
3. Menjalankan `php artisan migrate --force` dengan mekanisme retry menunggu PostgreSQL siap.
4. Menjalankan `php artisan db:seed --force` (aman dijalankan ulang).
5. Mengoptimalkan `config:cache`, `route:cache`, dan `view:cache` sebelum memulai `apache2-foreground`.

Healthcheck tersedia pada endpoint `/up`.
