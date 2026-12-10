# KostFlow

Sistem Informasi Manajemen Kost berbasis web. Urutan kerja tim ada di [`../WORKFLOW.md`](../WORKFLOW.md).

Stack: Laravel 12 (PHP 8.2), Blade + Tailwind CSS + Alpine.js (Laravel Breeze), MariaDB (XAMPP).

## Kebutuhan

- PHP 8.2+ dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip`
  (di XAMPP, aktifkan `extension=zip` di `C:\xampp\php\php.ini` dengan menghapus tanda `;` di depannya; dipakai ekspor Excel)
- Composer 2
- Node.js 20+ dan npm
- XAMPP (MariaDB) berjalan di port 3306

## Instalasi (pertama kali)

1. Clone repo, lalu masuk ke folder `kostflow`:
   ```
   cd kostflow
   ```
2. Pasang dependensi:
   ```
   composer install
   npm install
   ```
3. Salin file environment dan buat app key:
   ```
   copy .env.example .env
   php artisan key:generate
   ```
4. Nyalakan **MySQL** di XAMPP Control Panel, lalu buat database kosong `kostflow_db` (lewat phpMyAdmin, collation `utf8mb4_unicode_ci`).
   Jika user/password MySQL kamu bukan `root` tanpa password, ubah `DB_USERNAME` / `DB_PASSWORD` di `.env`.
5. Buat tabel dan data contoh:
   ```
   php artisan migrate --seed
   ```

File unggahan (bukti transfer, foto keluhan) disimpan privat di `storage/app/private`, tidak perlu `storage:link`.

## Akun data contoh

| Peran | Username | Password |
|---|---|---|
| Pemilik Kos (tab "Pemilik Kos") | `pemilik_kost` | `AdminKost#2026` |
| Penghuni Kamar 01 | `budi_01` | `BudiKost#2026` |
| Penghuni Kamar 06 | `andi_06` | `AndiKost#2026` |

Untuk mengembalikan data ke kondisi awal sebelum demo (**menghapus semua data di `kostflow_db`**):

```
php artisan migrate:fresh --seed
```

## Menjalankan

Buka dua terminal di folder `kostflow`:

```
php artisan serve
```

```
npm run dev
```

Lalu buka http://localhost:8000.

Scheduler (tandai tagihan `tertunggak`) saat development:

```
php artisan schedule:work
```

## Aturan Git

- `main`: hanya kode yang sudah jalan dan siap demo
- `dev`: gabungan fitur yang sedang dikerjakan
- `feature/<nama-modul>`: satu branch per modul, misal `feature/tagihan`
- Format commit: `feat(tagihan): buat tagihan massal per periode` (awalan lain: `fix`, `docs`, `refactor`, `test`, `chore`)
- Pull Request ke `dev`, minimal 1 anggota review sebelum merge

Detail langkah per fitur ada di bagian 4 `WORKFLOW.md`.

## Pengujian

```
php artisan test
```

Test memakai SQLite in-memory, jadi `kostflow_db` tidak tersentuh. Daftar uji black-box per use case ada di [`../PENGUJIAN.md`](../PENGUJIAN.md).

## Skenario demo (± 10 menit)

1. **Login penghuni salah tab**: tab Pemilik Kos + `budi_01` → muncul peringatan tab (UC-01 AF-01).
2. **Pemilik**: login → Dashboard (ringkasan + peringatan) → Data Kamar: tambah kamar, coba nomor duplikat (UC-07).
3. **Data Penghuni**: tambah penghuni baru + akun ke kamar kosong (UC-09) → kamar otomatis Terisi.
4. **Tagihan Bulanan**: pilih bulan ini → Buat Tagihan → buka Detail, tambah biaya utilitas (UC-04).
5. **Penghuni** (login akun baru): Tagihan & Riwayat → unggah bukti transfer + catatan (UC-12, UC-13).
6. **Pemilik**: badge Pembayaran → Verifikasi → tolak dengan alasan → penghuni unggah ulang → setujui (UC-02).
7. **Penghuni**: Unduh Kwitansi (PDF) (UC-13 AF-01). Kirim keluhan dengan foto (UC-15).
8. **Pemilik**: Keluhan → tanggapi (UC-06). Pengumuman → buat, lihat dari akun penghuni (UC-03, UC-14).
9. **Pemilik**: catat cicilan untuk Andi → Pindah Kamar → coba Proses Keluar (ditolak karena tunggakan) (UC-02 AF-01, UC-10, UC-08).
10. **Laporan**: pilih periode → Cetak PDF dan Ekspor Excel (UC-11).

## Deploy ke server (Ubuntu Server 24.04 LTS)

Ringkas, untuk VPS dengan Nginx + PHP-FPM + MariaDB:

```
sudo apt install nginx mariadb-server php8.3-fpm php8.3-mysql php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip php8.3-gd unzip composer nodejs npm
git clone <url-repo> /var/www/kostflow-repo && cd /var/www/kostflow-repo/kostflow
composer install --no-dev --optimize-autoloader
npm ci && npm run build
cp .env.example .env && php artisan key:generate   # isi APP_ENV=production, APP_DEBUG=false, APP_URL, DB_*
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

- Root Nginx diarahkan ke folder `kostflow/public`.
- Cron untuk scheduler (tagihan tertunggak): `* * * * * cd /var/www/kostflow-repo/kostflow && php artisan schedule:run >> /dev/null 2>&1`
- Pasang HTTPS (misalnya Certbot), karena ada login dan unggah bukti transfer.
- Jangan jalankan `--seed` di server produksi: akun contoh punya password yang tertulis di README ini.
