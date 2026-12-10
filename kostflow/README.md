# KostFlow

Sistem Informasi Manajemen Kost berbasis web. Urutan kerja tim ada di [`../WORKFLOW.md`](../WORKFLOW.md).

Stack: Laravel 12 (PHP 8.2), Blade + Tailwind CSS + Alpine.js (Laravel Breeze), MariaDB (XAMPP).

## Kebutuhan

- PHP 8.2+ dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl` (PHP bawaan XAMPP sudah cukup)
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
6. Hubungkan folder upload (bukti pembayaran, foto keluhan) ke `public`:
   ```
   php artisan storage:link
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
