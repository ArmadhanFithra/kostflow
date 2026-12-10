# Workflow Pengembangan KostFlow

Sistem Informasi Manajemen Kost berbasis web. Dokumen ini jadi panduan urutan kerja tim dari desain sampai rilis.

Sumber acuan (sudah ada di folder ini):
- `USE CASE SPECIFICATION-KostFlow.pdf`, `SKENARIO USE CASE.pdf`, `Use Case Diagram.pdf`
- `ClassDiagram_KostFlow.pdf`, `Sequence Diagram.pdf`
- `kostflow_db.sql` (skema MariaDB)
- Desain Figma (link di `Desain Antarmuka (Figma).txt`)

Aturan utama: **kode mengikuti dokumen**. Kalau saat coding ternyata dokumen perlu berubah, ubah dokumennya dulu (atau catat di bagian "Catatan Perubahan"), baru ubah kode.

---

## 1. Stack yang dipakai

| Lapisan | Pilihan | Alasan singkat |
|---|---|---|
| Backend | **Laravel 12 (PHP 8.2)** | DB sudah MariaDB via XAMPP/phpMyAdmin, PHP 8.2 sudah terpasang. Laravel 11 tidak dipakai karena semua versinya diblokir Composer (security advisory) |
| Tampilan | **Blade + Tailwind CSS** (opsional Alpine.js untuk interaksi kecil) | Satu project, tanpa API terpisah, cepat untuk tugas kuliah |
| Database | **MariaDB 10.4** (XAMPP) | Pakai `kostflow_db.sql` sebagai acuan migration |
| Auth | Laravel Breeze (Blade) disesuaikan: login pakai `username`, bukan email | Login, session, hashing password sudah jadi |
| Versi kode | **Git + GitHub** | Kerja tim, review, riwayat |

Fitur bawaan Laravel yang langsung menjawab aturan di use case:
- Blokir setelah gagal login lebih dari 5x (UC-01) → kolom `akun`: `jumlah_gagal_login`, `blokir_sampai`, `status_blokir`, `durasi_blokir_menit` (default 15). Pakai kolom DB, bukan `RateLimiter`, supaya sesuai Class Diagram (`Akun.simpanBlokirSementara`)
- Validasi upload JPG/PNG/PDF maks 5MB (UC-02) → `'file' => 'mimes:jpg,png,pdf|max:5120'`
- Status otomatis `tertunggak` setelah jatuh tempo (UC-02) → Task Scheduler (`php artisan schedule:run`)
- Hak akses pemilik vs penghuni → Middleware `role:pemilik` / `role:penghuni`

---

## 2. Peta Use Case → Modul

| Kode | Use case | Aktor | Tabel utama | Prioritas |
|---|---|---|---|---|
| UC-01 | Login | Semua | `akun` | P0 |
| UC-05 | Kelola profil & ubah password | Semua | `akun` | P1 |
| UC-07 | Kelola data kamar | Pemilik | `kamar` | P0 |
| UC-09 | Kelola data penghuni | Pemilik | `penghuni`, `akun` | P0 |
| UC-04 | Kelola tagihan bulanan | Pemilik | `tagihan` | P0 |
| UC-02 | Kelola pembayaran & tenggat | Pemilik | `pembayaran`, `tagihan` | P0 |
| UC-13 | Lihat tagihan & riwayat pembayaran | Penghuni | `tagihan`, `pembayaran` | P0 |
| UC-12 | Unggah bukti pembayaran | Penghuni | `pembayaran` | P0 |
| UC-03 | Kelola pengumuman | Pemilik | `pengumuman` | P1 |
| UC-14 | Lihat pengumuman | Penghuni | `pengumuman` | P1 |
| UC-15 | Kirim keluhan | Penghuni | `keluhan` | P1 |
| UC-06 | Kelola keluhan | Pemilik | `keluhan` | P1 |
| UC-10 | Pindah kamar | Pemilik | `penghuni`, `kamar`, `tagihan` | P2 |
| UC-08 | Proses penghuni keluar | Pemilik | `penghuni`, `kamar`, `tagihan` | P2 |
| UC-11 | Lihat laporan & rekapitulasi | Pemilik | view `v_laporan_bulanan` | P2 |

P0 = wajib jalan dulu (alur uang), P1 = fitur pendukung, P2 = fitur lanjutan.
Kode mengikuti `USE CASE SPECIFICATION-KostFlow.pdf`. Penomoran di `Sequence Diagram.pdf` berbeda (lihat Catatan Temuan no. 6).

---

## 3. Tahapan Kerja

### Fase 0 — Persiapan (1–2 hari)
- [x] Buat repo GitHub, undang semua anggota → https://github.com/ArmadhanFithra/kostflow (branch `main` dan `dev`)
- [x] `composer create-project laravel/laravel:^12.0 kostflow`
- [x] Pasang Breeze (Blade) + Tailwind: `composer require laravel/breeze --dev` lalu `php artisan breeze:install blade`
- [x] Atur `.env` ke database `kostflow_db` di XAMPP (`DB_CONNECTION=mariadb`)
- [x] Tulis `kostflow/README.md`: cara install & menjalankan project
- [ ] Sepakati branch & aturan commit (lihat bagian 4, ringkasannya juga di README)

### Fase 1 — Database (1–2 hari)
- [x] Ubah `kostflow_db.sql` jadi **migration** Laravel (satu file per tabel, urut sesuai foreign key: `akun` → `kamar` → `penghuni` → `tagihan` → `pembayaran` → `keluhan`, `pengumuman`)
- [x] Buat **Model** + relasi Eloquent sesuai Class Diagram (`Akun` jadi model login, `User` bawaan dihapus)
- [x] Buat **Seeder** dari data contoh di SQL, password di-hash (cast `hashed` di model `Akun`)
- [x] Buat migration untuk view `v_laporan_bulanan` (`DB::statement`)
- [x] Cek: `php artisan migrate:fresh --seed` berjalan tanpa error (diuji di database terpisah; kolom, tipe, default, FK, dan data sama dengan `kostflow_db.sql`)
- [x] Jalankan `php artisan migrate:fresh --seed` di `kostflow_db` (mengganti tabel hasil impor SQL)

### Fase 2 — Auth & Layout (2–3 hari)
- [x] UC-01: Login pakai `username` + `password` (min 6 karakter, case-sensitive). Kolom kosong / salah → pesan error (EF-01)
- [x] UC-01: Blokir akun sementara jika gagal lebih dari 5x berturut-turut (`jumlah_gagal_login`, `blokir_sampai`, `status_blokir`, `durasi_blokir_menit`); reset hitungan saat login berhasil
- [x] UC-01 AF-01: login pemilik — satu form dengan tab "Penghuni Kos / Pemilik Kos" (sesuai Figma)
- [x] Middleware role: arahkan pemilik ke `/pemilik/dashboard`, penghuni ke `/penghuni/dashboard`
- [x] Layout dasar sesuai Figma: pemilik pakai sidebar teal, penghuni pakai navbar atas; komponen `x-card`, `x-table`, `x-badge`, `x-alert`, `x-icon`, tombol primary/outline/danger, font Inter
- [x] UC-05: Ubah profil & password
  - Password lama wajib benar (EF-01); salah lebih dari 3x → proses ubah sandi dihentikan (kolom `gagal_ubah_sandi`)
  - Password baru min 6 karakter, kombinasi huruf dan angka
  - AF-01: hanya ubah nomor WhatsApp tanpa isi form sandi

### Fase 3 — Modul Inti P0 (1–2 minggu)
Kerjakan berurutan, karena saling bergantung:
1. [x] UC-07 Kelola data kamar (CRUD, status `kosong/terisi/nonaktif`)
   - Nomor kamar unik → tolak duplikat dengan peringatan (EF-01)
   - Tarif wajib angka positif
   - Hapus ditolak jika kamar masih ditempati penghuni `aktif`
2. [x] UC-09 Kelola data penghuni (CRUD + buat akun penghuni sekaligus, kamar jadi `terisi`)
   - Nama dan kamar wajib diisi (EF-01); nomor WhatsApp harus format nomor telepon valid
   - "Hapus" penghuni yang sudah punya tagihan → jadikan `nonaktif`, jangan hapus baris (lihat Catatan Temuan no. 8)
3. [x] UC-04 Kelola tagihan bulanan
   - Buat tagihan massal per periode dari `tarif_kamar`; satu tagihan per penghuni per periode (`uq_tagihan_penghuni_periode`)
   - Tolak kamar `nonaktif` (EF-01); nominal wajib angka positif
   - AF-01: tambah `biaya_utility`, hitung ulang `total_tagihan` dan `sisa_tagihan`
4. [x] UC-13 Penghuni: lihat tagihan & riwayat pembayaran
   - Hanya data milik penghuni yang login (cek kepemilikan di server)
   - Filter riwayat per periode/status; pesan "tidak ada tagihan aktif" jika semua lunas (EF-01)
   - AF-01: unduh kwitansi PDF untuk tagihan lunas
5. [x] UC-12 Penghuni: unggah bukti transfer
   - JPG/PNG/PDF maks 5MB, ditolak dengan peringatan jika tidak sesuai (EF-01)
   - AF-01: catatan transfer (bank pengirim) → `catatan_transfer`
   - Unggah ulang jika ditolak (tampilkan `alasan_penolakan`)
   - Status jadi `menunggu_verifikasi` + notifikasi ke pemilik (lihat Catatan Temuan no. 7)
6. [x] UC-02 Pemilik: verifikasi transfer (setuju/tolak + alasan), catat tunai, catat cicilan (update `sisa_tagihan`)
7. [x] UC-02 Scheduler harian: tagihan lewat jatuh tempo → `tertunggak`
- Catatan implementasi Fase 3:
  - Status tagihan dihitung di satu tempat: `Tagihan::hitungUlang()` (total, sisa, status)
  - Bukti transfer disimpan privat (`storage/app/private/bukti`), dibuka lewat `/bukti/{id}` dengan cek hak akses
  - Kwitansi PDF pakai `barryvdh/laravel-dompdf`
  - Rekening tujuan & tanggal jatuh tempo di `config/kostflow.php` (bisa diubah lewat `.env`)
  - Scheduler: `php artisan tagihan:tandai-tertunggak` tiap 00:05. Di server perlu cron `* * * * * php artisan schedule:run`
  - Nominal tagihan = tarif kamar per penghuni (kamar berdua belum dibagi; tanyakan ke Analis Sistem)
  - Verifikasi & catat tunai dibuat sebagai halaman, bukan modal seperti Figma

### Fase 4 — Modul P1 (± 1 minggu)
- [x] UC-03 Pengumuman: CRUD pemilik, judul wajib (EF-01), isi maks 1000 karakter
- [x] UC-14 Lihat pengumuman: daftar pengumuman aktif + detail; pesan "belum ada pengumuman" jika kosong (EF-01)
- [x] UC-15 Kirim keluhan: deskripsi wajib (EF-01), foto opsional (AF-01), penghuni bisa pantau status aduannya
- [x] UC-06 Kelola keluhan: ubah status `menunggu → sedang_diproses → selesai` + catatan respon (AF-01); gagal simpan → pesan coba lagi (EF-01)
- Catatan implementasi Fase 4:
  - Pengumuman nonaktif tidak tampil ke penghuni; label "BARU" untuk pengumuman ≤ 7 hari
  - Status keluhan hanya bisa maju (menunggu → sedang diproses → selesai)
  - Foto keluhan disimpan privat seperti bukti transfer, dibuka lewat `/foto-keluhan/{id}`
  - Notifikasi keluhan baru: badge di sidebar Keluhan + kartu di dashboard pemilik

### Fase 5 — Modul P2 (± 1 minggu)
- [x] UC-10 Pindah kamar (kamar lama `kosong`, kamar baru `terisi`, dalam satu transaksi DB)
  - Kamar tujuan sudah terisi → tolak dengan peringatan (EF-01)
  - AF-01: tarif ikut kamar baru, berlaku untuk tagihan bulan berikutnya
- [x] UC-08 Proses penghuni keluar
  - Tolak jika masih ada tagihan belum lunas (`sisa_tagihan > 0`) (EF-01)
  - Isi `tanggal_keluar`, `status_penghuni = nonaktif`, kamar `kosong`, akses login dicabut (lihat Catatan Temuan no. 10)
  - AF-01: catat pengembalian deposit di `deposit_dikembalikan`
- [x] UC-11 Laporan bulanan dari `v_laporan_bulanan`
  - Tabel + filter periode; pesan "data laporan kosong" jika periode tidak ada transaksi (EF-01)
  - Cetak PDF (Basic Flow) dan ekspor Excel `.xlsx` (AF-01), keduanya wajib
- Catatan implementasi Fase 5:
  - Penghuni keluar: `id_kamar` tetap disimpan sebagai riwayat kamar terakhir; akses dicabut via `status_blokir` (Catatan no. 10)
  - Checkbox "sesuaikan tarif" di Figma tidak dibuat: tarif selalu ikut kamar baru mulai tagihan berikutnya (sesuai AF-01)
  - Kartu "Kompensasi Keterlambatan" di Figma diganti "Sisa Tagihan Belum Terbayar" (tidak ada kolom denda, Catatan no. 11)
  - Tingkat hunian di laporan = kondisi kamar saat ini, bukan histori per periode
  - Ekspor Excel pakai `openspout/openspout` 4.x, butuh `extension=zip` aktif di `php.ini` (sudah diaktifkan di XAMPP; di Ubuntu pasang `php-zip`)

### Fase 6 — Pengujian & Rilis (± 1 minggu)
- [x] Uji tiap use case berdasarkan **Basic / Alternative / Exception Flow** di dokumen spesifikasi (black-box test) → [`PENGUJIAN.md`](PENGUJIAN.md)
- [x] Feature test Laravel untuk alur kritis: login + blokir, tagihan massal, verifikasi pembayaran, cicilan (45 test, semua UC)
- [x] Cek tampilan sesuai Figma di desktop dan HP (375 px: semua halaman tidak melebar)
- [ ] Deploy (opsional): hosting PHP murah/gratis, atau demo lokal via XAMPP — panduan Ubuntu ada di README `kostflow`
- [ ] Siapkan laporan & demo — skenario demo 10 menit ada di README `kostflow`; laporan disusun tim

---

## 4. Alur Kerja Tim (Git)

Branch:
- `main` → hanya kode yang sudah jalan dan siap demo
- `dev` → gabungan fitur yang sedang dikerjakan
- `feature/<nama-modul>` → satu branch per modul, misal `feature/tagihan`

Langkah per fitur:
1. Ambil satu item dari Fase di atas, tulis namamu di GitHub Issue / papan tugas
2. `git checkout dev && git pull` lalu `git checkout -b feature/<modul>`
3. Kerjakan: migration/model (jika perlu) → route → controller → view → validasi
4. Uji manual sesuai flow use case-nya
5. Commit kecil-kecil, format: `feat(tagihan): buat tagihan massal per periode`
6. Push, buka Pull Request ke `dev`, minta 1 anggota review
7. Setelah merge, hapus branch fitur
8. Di akhir tiap fase: merge `dev` ke `main`

Pembagian peran (sesuai dokumen):
- **Ketua** — atur prioritas, review PR, cek kesesuaian dengan spesifikasi
- **Analis Sistem** — jaga dokumen use case/diagram tetap sinkron, susun skenario uji
- **UI/UX & Database** — migration, seeder, komponen Blade dari Figma
- **Programmer** — controller, logika bisnis, scheduler, integrasi

---

## 5. Definisi "Selesai" per Fitur

Sebuah fitur dianggap selesai jika:
- [ ] Semua Basic, Alternative, dan Exception Flow di use case-nya jalan
- [ ] Rule & Constraint di use case-nya divalidasi di server (bukan hanya di form)
- [ ] Hanya role yang berhak bisa mengakses (dicek lewat middleware)
- [ ] Tampilan sesuai Figma
- [ ] Sudah di-review dan di-merge ke `dev`

---

## 6. Struktur Folder Laravel (acuan)

```
app/
  Http/Controllers/
    Pemilik/   KamarController, PenghuniController, TagihanController,
               PembayaranController, PengumumanController, KeluhanController, LaporanController
    Penghuni/  DashboardController, TagihanController, PembayaranController,
               KeluhanController, PengumumanController
  Http/Middleware/RoleMiddleware.php
  Models/      Akun, Kamar, Penghuni, Tagihan, Pembayaran, Keluhan, Pengumuman
  Console/     (command tandai tagihan tertunggak)
database/
  migrations/  seeders/
resources/views/
  layouts/  pemilik/  penghuni/  auth/
routes/web.php   (group prefix /pemilik dan /penghuni + middleware role)
storage/app/public/bukti_pembayaran, foto_keluhan
```

---

## 7. Catatan Temuan dari `kostflow_db.sql`

Perlu diputuskan tim sebelum Fase 1:
1. **Password di data contoh tersimpan sebagai teks biasa.** Di aplikasi wajib di-hash (bcrypt). Kolom `varchar(255)` sudah cukup.
2. ~~Tabel `akun` memakai `id_akun`, bukan `id`.~~ Selesai: semua model memakai `$primaryKey` sesuai tabel.
3. ~~Kolom `remember_token` belum ada di `akun`.~~ Selesai: ditambahkan lewat migration (satu-satunya selisih skema dengan `kostflow_db.sql`).
4. `sisa_tagihan` ada di `tagihan` **dan** `pembayaran`. Tentukan mana yang jadi sumber kebenaran supaya tidak selisih.
5. `no_whatsapp` ada di `akun` **dan** `penghuni`. Pilih satu tempat atau pastikan selalu disinkronkan.

Perlu diputuskan tim (selisih antar-dokumen):

6. **Nomor UC di `Sequence Diagram.pdf` tidak sama dengan spesifikasi.** Contoh: di sequence UC-08 = tambah/check-out penghuni + pindah kamar, UC-09 = lihat tagihan, UC-10 = unggah bukti, UC-12 = laporan keuangan, UC-13 dan UC-14 sama-sama pengumuman. Belum ada sequence terpisah untuk Kelola Data Penghuni dan Pindah Kamar. Analis Sistem perlu menyamakan penomoran.
7. ~~**Notifikasi**~~ Sementara: badge jumlah "menunggu verifikasi" di sidebar Pembayaran + kartu peringatan di dashboard pemilik (tanpa tabel baru). Sama untuk keluhan baru (status `menunggu`).
8. ~~**FK `tagihan → penghuni` tanpa `ON DELETE`.**~~ Selesai: hapus penghuni yang punya tagihan = jadikan `nonaktif` + cabut akses login.
9. ~~**Login pemilik.**~~ Selesai: mengikuti Figma, satu form login dengan tab Penghuni/Pemilik. Class Diagram (`prosesLoginAdmin`, `roleLogin`) tetap cocok: `roleLogin` = tab yang dipilih.
10. **Akun penghuni keluar.** Tabel `akun` tidak punya kolom status aktif. Pilih: pakai `status_blokir = terblokir`, atau tambah kolom `status_akun`. Berlaku juga untuk aturan UC-09 (cabut akses) dan UC-12 (penangguhan akun).
11. **Aturan yang belum didukung DB:** UC-06 eskalasi keluhan darurat 1x24 jam (tidak ada kolom prioritas/darurat), UC-04 sanksi penonaktifan akses fasilitas online, UC-11 log manipulasi laporan, UC-08 "log keluar" deposit (hanya ada kolom `deposit_dikembalikan`). Putuskan: tambah kolom/tabel, atau tandai di dokumen sebagai di luar cakupan.
12. **Bug view `v_laporan_bulanan` di `kostflow_db.sql`.** `LEFT JOIN` langsung ke `pembayaran` membuat tagihan yang punya lebih dari satu pembayaran (cicilan, atau transfer ditolak lalu diunggah ulang) terhitung ganda di jumlah/total/sisa. Sudah diperbaiki di migration `2026_12_10_000009` (pemasukan dijumlah per tagihan lewat subquery). Mohon Analis/DB Designer memperbarui `kostflow_db.sql`.

---

## Catatan Perubahan
| Tanggal | Perubahan | Oleh |
|---|---|---|
| 2026-12-10 | Workflow awal dibuat | — |
| 2026-12-10 | Kode UC-05–UC-15 dilengkapi; aturan, alternative dan exception flow dari spesifikasi dimasukkan ke Fase 2–5; laporan PDF/Excel jadi wajib; tambah Catatan Temuan no. 6–11 | — |
| 2026-12-10 | Stack diganti ke Laravel 12 (Laravel 11 diblokir Composer karena security advisory). Fase 0: project `kostflow/` dibuat | — |
| 2026-12-10 | Fase 1: migration 7 tabel + view, model + relasi, seeder data contoh. Tambah kolom `akun.remember_token`. Tabel `users`/`password_reset_tokens` bawaan Laravel dihapus | — |
| 2026-12-10 | Fase 2: login `username` + blokir >5x gagal, middleware `role`, layout sidebar, profil & ubah password (UC-05). Fitur Breeze di luar use case dihapus (register, lupa password, verifikasi email, hapus akun) | — |
| 2026-12-10 | Tampilan Fase 2 disamakan dengan Figma (warna teal, Inter, sidebar pemilik, navbar penghuni, login split + tab role). Catatan Temuan no. 9 selesai | — |
| 2026-12-10 | Fase 3 selesai: UC-07, UC-09, UC-04, UC-13, UC-12, UC-02 + scheduler tertunggak. Catatan Temuan no. 7 (sementara) dan no. 8 selesai | — |
| 2026-12-10 | Fase 4 selesai: UC-03, UC-14, UC-15, UC-06 | — |
| 2026-12-10 | Fase 5 selesai: UC-10, UC-08, UC-11 (PDF + Excel). Catatan Temuan no. 12: perbaikan view laporan | — |
| 2026-12-10 | Fase 6: dokumen uji black-box (`PENGUJIAN.md`), UC-02 status tertunggak diperbarui saat menu dibuka, perbaikan tampilan HP, README demo & deploy | — |
