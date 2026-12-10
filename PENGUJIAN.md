# Pengujian Black-Box KostFlow

Acuan: `USE CASE SPECIFICATION-KostFlow.pdf` (UC-01 s.d. UC-15). Setiap Basic Flow (BF), Alternative Flow (AF), Exception Flow (EF), Rule, dan Constraint diuji dengan dua cara:

- **Otomatis**: feature test Laravel. Jalankan `php artisan test` di folder `kostflow` (database uji SQLite in-memory, tidak menyentuh `kostflow_db`). Kolom "Test" menyebut nama method-nya.
- **Manual**: ikuti langkah di browser memakai data contoh dari seeder. Isi kolom "Hasil" saat demo atau uji bersama.

Akun data contoh (`php artisan migrate:fresh --seed`):

| Peran | Username | Password |
|---|---|---|
| Pemilik Kos | `pemilik_kost` | `AdminKost#2026` |
| Penghuni (Kamar 01) | `budi_01` | `BudiKost#2026` |
| Penghuni (Kamar 06) | `andi_06` | `AndiKost#2026` |

Hasil otomatis terakhir: **45 test lulus (251 assertion)**, 10 Desember 2026.

---

## UC-01 Login Pengguna

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF | Penghuni login | Tab Penghuni Kos, isi `budi_01` / password benar, Login | Masuk ke halaman Tagihan & Riwayat penghuni | `penghuni_login_diarahkan_ke_dashboard_penghuni` | Lulus |
| AF-01 | Pemilik login | Tab Pemilik Kos, isi `pemilik_kost` / password benar | Masuk ke Dashboard pemilik | `pemilik_login_diarahkan_ke_dashboard_pemilik` | Lulus |
| AF-01 | Tab tidak sesuai peran | Tab Penghuni Kos, isi akun pemilik | Pesan "Akun ini terdaftar sebagai Pemilik Kos…", tidak dihitung gagal | `af01_tab_role_salah_ditolak_tanpa_dihitung_gagal` | Lulus |
| EF-01 | Kolom kosong / salah | Kosongkan atau isi password salah | Pesan "Username atau password salah." / wajib diisi | `ef01_kredensial_kosong_atau_salah_ditolak` | Lulus |
| Rule | Gagal > 5x | Salah password 6x berturut-turut | Akun dikunci 15 menit, pesan jam buka | `gagal_lebih_dari_5_kali_akun_diblokir_sementara` | Lulus |
| Rule | Blokir berakhir | Coba lagi setelah 15 menit | Bisa login lagi | `gagal_lebih_dari_5_kali_akun_diblokir_sementara` | Lulus |
| Rule | Reset hitungan | Login sukses setelah beberapa kali salah | Hitungan gagal kembali 0 | `login_berhasil_mereset_hitungan_gagal` | Lulus |
| Constraint | Case-sensitive | Ketik password dengan huruf besar | Ditolak | `constraint_password_case_sensitive` | Lulus |
| Keamanan | Hak akses peran | Penghuni membuka `/pemilik/dashboard` | 403 | `role_middleware_menolak_role_lain` | Lulus |

## UC-02 Kelola Pembayaran & Tenggat

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF-2 | Status keterlambatan | Buka menu Pembayaran saat ada tagihan lewat jatuh tempo | Status jadi Tertunggak | `uc02_buka_menu_pembayaran_memperbarui_status_keterlambatan` | Lulus |
| BF-3a | Setujui transfer | Klik Verifikasi → Setujui Pembayaran | Tagihan Lunas, sisa Rp 0 | `alur_transfer_ditolak_lalu_unggah_ulang_disetujui_dan_kwitansi` | Lulus |
| BF-3b | Catat tunai | + Catat Pembayaran Tunai → pilih tagihan → Lunas Penuh | Tagihan Lunas | `cicilan_lalu_tunai_melunasi` | Lulus |
| AF-01 | Cicilan | Pilih Cicilan Bertahap, nominal < sisa | Status Cicilan, sisa berkurang | `cicilan_lalu_tunai_melunasi` | Lulus |
| AF-01 | Cicilan ≥ sisa | Nominal cicilan ≥ sisa | Ditolak, diminta pilih Lunas Penuh | `cicilan_lalu_tunai_melunasi` | Lulus |
| EF-01 | Tolak bukti | Verifikasi → Tolak tanpa alasan, lalu dengan alasan | Tanpa alasan ditolak; dengan alasan status Ditolak | `alur_transfer_ditolak_lalu_unggah_ulang_disetujui_dan_kwitansi` | Lulus |
| Rule | Scheduler harian | `php artisan tagihan:tandai-tertunggak` | Tagihan lewat jatuh tempo jadi Tertunggak | `scheduler_menandai_tagihan_lewat_jatuh_tempo` | Lulus |

## UC-03 Kelola Pengumuman

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF-a | Tambah | Isi judul + isi, centang aktif, Simpan | Muncul di daftar dan di halaman penghuni | `uc03_uc14_pengumuman` | Lulus |
| BF-b | Ubah | Ubah → edit → Simpan | Data berubah | `uc03_uc14_pengumuman` | Lulus |
| BF-c | Hapus | Hapus → konfirmasi | Hilang dari daftar | `uc03_uc14_pengumuman` | Lulus |
| EF-01 | Judul kosong | Simpan tanpa judul | "Judul pengumuman wajib diisi." | `uc03_uc14_pengumuman` | Lulus |
| Constraint | > 1000 karakter | Isi lebih dari 1000 karakter | Ditolak (form juga membatasi 1000) | `uc03_uc14_pengumuman` | Lulus |

## UC-04 Kelola Tagihan Bulanan

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF-3a | Tagihan massal | Pilih periode → Buat Tagihan Periode Ini | Satu tagihan per penghuni aktif, jatuh tempo tgl 10 | `buat_tagihan_massal_sekali_per_periode_dan_lewati_kamar_nonaktif` | Lulus |
| BF-3a | Klik dua kali | Ulangi untuk periode yang sama | Tidak ada tagihan ganda | (sama) | Lulus |
| BF-3b | Ubah nominal | Detail → ubah Sewa Kamar → Simpan | Total & sisa dihitung ulang | `af01_biaya_utilitas_menghitung_ulang_total_dan_sisa` | Lulus |
| AF-01 | Biaya utilitas | Isi Biaya Utilitas → Simpan | Total = sewa + utilitas | (sama) | Lulus |
| EF-01 | Kamar nonaktif | Kamar penghuni dinonaktifkan, buat tagihan | Penghuni itu dilewati, disebut di pesan | `buat_tagihan_massal_…` | Lulus |
| Constraint | Nominal tidak positif | Isi nominal -5 | Ditolak | `af01_biaya_utilitas_…` | Lulus |

## UC-05 Kelola Profil & Ubah Password

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF | Ubah password | Isi password lama, baru, ulangi → Perbarui | "Password berhasil diubah." | `password_bisa_diubah` | Lulus |
| AF-01 | Hanya nomor WA | Ubah nomor WhatsApp → Simpan Nomor | Tersimpan, ikut berubah di data penghuni | `ubah_nomor_whatsapp_tersinkron_ke_data_penghuni` | Lulus |
| EF-01 | Password lama salah | Isi password lama salah | Pesan error + hitungan percobaan | `ef01_password_lama_salah_lebih_dari_3_kali_proses_dihentikan` | Lulus |
| Rule | Salah > 3x | Salah 4x | Proses dihentikan, pengguna dikeluarkan | (sama) | Lulus |
| Constraint | Password lemah | Password baru `abc` atau `abcdef` | Ditolak: min 6, huruf + angka | `password_baru_wajib_6_karakter_huruf_dan_angka` | Lulus |

## UC-06 Kelola Keluhan

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF | Ubah status | Tanggapi → status Sedang Diproses → Simpan | Status berubah, terlihat oleh penghuni | `uc06_tanggapi_keluhan_status_hanya_maju` | Lulus |
| AF-01 | Catatan respon | Isi Catatan Respon → Simpan | Tampil sebagai "Tanggapan Pemilik" di penghuni | (sama) | Lulus |
| Aturan | Status mundur | Selesai → Menunggu | Ditolak | (sama) | Lulus |
| EF-01 | Database gagal | Disimulasikan di test (query dibuat gagal). Tidak bisa dicoba dengan mematikan MySQL, karena session juga disimpan di database | Pesan "Gagal menyimpan… coba lagi", status tidak berubah | `uc06_tanggapi_keluhan_status_hanya_maju` | Lulus |

## UC-07 Kelola Data Kamar

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF-a | Tambah | + Tambah Kamar → isi → Simpan | Kamar baru status Kosong | `tambah_kamar` | Lulus |
| BF-b/c | Ubah / hapus | Ubah data kamar kosong, lalu Hapus | Tersimpan / terhapus | `ubah_dan_hapus_kamar_kosong` | Lulus |
| AF-01 | Kosong → Terisi | Tambah penghuni ke kamar kosong | Kamar otomatis Terisi | `tambah_penghuni_membuat_akun_dan_kamar_terisi` | Lulus |
| EF-01 | Nomor duplikat | Tambah nomor kamar yang sudah ada | "Nomor kamar … sudah terdaftar" | `ef01_nomor_duplikat_dan_tarif_tidak_positif_ditolak` | Lulus |
| Rule | Hapus kamar berpenghuni | Hapus kamar yang ada penghuni aktif | Ditolak | `kamar_berpenghuni_aktif_tidak_bisa_dihapus_atau_dinonaktifkan` | Lulus |
| Constraint | Tarif ≤ 0 | Isi tarif 0 | Ditolak | `ef01_nomor_duplikat_…` | Lulus |

## UC-08 Proses Penghuni Keluar

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF | Keluar (lunas) | Data Penghuni → Keluar → Konfirmasi Keluar | Penghuni nonaktif, kamar Kosong, login dicabut | `uc08_keluar_ditolak_jika_ada_tunggakan_lalu_berhasil_setelah_lunas` | Lulus |
| AF-01 | Deposit | Isi Pengembalian Deposit | Tersimpan di `deposit_dikembalikan` | (sama) | Lulus |
| EF-01 | Masih ada tunggakan | Keluar saat ada tagihan belum lunas | Ditolak, daftar tunggakan ditampilkan | (sama) | Lulus |

## UC-09 Kelola Data Penghuni

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF-a | Tambah + akun | + Tambah Penghuni → isi data, kamar, username, password | Penghuni & akun terbentuk, bisa login | `tambah_penghuni_membuat_akun_dan_kamar_terisi` | Lulus |
| BF-b | Ubah | Ubah WA / reset password | Tersimpan, WA sinkron ke akun | `ubah_whatsapp_tersinkron_ke_akun_dan_reset_password` | Lulus |
| BF-c | Hapus (belum bertagihan) | Hapus | Penghuni & akun terhapus, kamar Kosong | `hapus_penghuni_tanpa_tagihan_menghapus_akun` | Lulus |
| BF-c | Hapus (sudah bertagihan) | Hapus | Dinonaktifkan, riwayat tetap ada | `hapus_penghuni_bertagihan_jadi_nonaktif_dan_akses_dicabut` | Lulus |
| EF-01 | Data wajib kosong | Kosongkan nama / kamar | Ditolak | `ef01_data_wajib_dan_whatsapp_valid` | Lulus |
| Constraint | WA tidak valid | Isi `12345` | Ditolak | (sama) | Lulus |
| Tambahan | Kamar penuh | Pilih kamar yang sudah penuh | Ditolak | `kamar_penuh_ditolak` | Lulus |

## UC-10 Pindah Kamar

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF | Pindah | Data Penghuni → Pindah → pilih kamar → Konfirmasi | Kamar lama Kosong, kamar baru Terisi | `uc10_pindah_kamar_dalam_satu_transaksi_dan_tarif_ikut_kamar_baru` | Lulus |
| AF-01 | Tarif baru | Buat tagihan bulan berikutnya | Nominal = tarif kamar baru | (sama) | Lulus |
| EF-01 | Kamar tujuan terisi | Pilih kamar yang sudah berpenghuni | Ditolak | `uc10_ef01_kamar_tujuan_terisi_ditolak` | Lulus |

## UC-11 Lihat Laporan & Rekapitulasi

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF | Lihat laporan | Laporan → pilih periode → Terapkan | Ringkasan & rincian transaksi tampil | `uc11_laporan_tidak_menghitung_ganda_tagihan_cicilan` | Lulus |
| BF-4 | Cetak PDF | Cetak Laporan (PDF) | File PDF terunduh | (sama) | Lulus |
| AF-01 | Ekspor Excel | Ekspor Excel (.xlsx) | File .xlsx terunduh | `uc11_af01_ekspor_excel` | Lulus |
| EF-01 | Periode kosong | Pilih periode tanpa tagihan | "Data laporan kosong…" | `uc11_laporan_…` | Lulus |

## UC-12 Unggah Bukti Pembayaran

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF | Unggah bukti | Pilih file JPG/PNG/PDF → Unggah Bukti | Status Menunggu Verifikasi, pemilik dapat badge notifikasi | `alur_transfer_ditolak_…` | Lulus |
| AF-01 | Catatan transfer | Isi catatan bank pengirim | Tampil di halaman verifikasi pemilik | (sama) | Lulus |
| EF-01 | File salah | Unggah `.exe` atau > 5 MB | Ditolak dengan pesan format/ukuran | `uc12_ef01_file_salah_format_atau_lebih_5mb_ditolak` | Lulus |
| Tambahan | Unggah ulang | Setelah ditolak, unggah lagi | Alasan penolakan tampil, bisa unggah ulang | `alur_transfer_ditolak_…` | Lulus |

## UC-13 Lihat Tagihan & Riwayat Pembayaran

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF | Lihat tagihan | Buka Tagihan & Riwayat | Tagihan aktif, rekening tujuan, riwayat | `uc13_penghuni_hanya_melihat_tagihan_sendiri` | Lulus |
| AF-01 | Kwitansi PDF | Unduh Kwitansi pada tagihan Lunas | File PDF terunduh | `alur_transfer_…_dan_kwitansi` | Lulus |
| EF-01 | Semua lunas | Buka saat tidak ada tagihan aktif | "Tidak ada tagihan aktif…" | `uc13_…` | Lulus |
| Rule | Data penghuni lain | Akses tagihan penghuni lain lewat URL | 403 | `uc13_…` | Lulus |

## UC-14 Lihat Pengumuman

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF | Lihat daftar | Buka Pengumuman | Pengumuman aktif terbaru di atas, label BARU ≤ 7 hari | `uc03_uc14_pengumuman` | Lulus |
| EF-01 | Belum ada | Buka saat belum ada pengumuman aktif | "Belum ada pengumuman." | (sama) | Lulus |

## UC-15 Kirim Keluhan

| Kode | Skenario | Langkah | Hasil yang diharapkan | Test | Hasil |
|---|---|---|---|---|---|
| BF | Kirim | Isi deskripsi → Kirim Keluhan | Masuk daftar aduan (Menunggu), pemilik dapat badge | `uc15_kirim_keluhan_dengan_foto_opsional` | Lulus |
| AF-01 | Lampiran foto | Pilih foto JPG/PNG | Foto tersimpan, bisa dilihat pemilik | (sama) | Lulus |
| EF-01 | Deskripsi kosong | Kirim tanpa deskripsi | Ditolak dengan peringatan | (sama) | Lulus |
| Keamanan | Foto penghuni lain | Buka `/foto-keluhan/{id}` milik orang lain | 403 | `uc06_…` | Lulus |

---

## Uji tampilan (desktop & HP)

Dicek di browser pada 1440×900 dan 375×812 (HP). Semua halaman pemilik dan penghuni tidak melebar ke samping. Tabel lebar bisa digeser di dalam kartunya. Di HP, sidebar pemilik dibuka lewat tombol menu, dan menu penghuni ada di tombol nama di kanan atas.

## Aturan di spesifikasi yang tidak diuji (di luar cakupan, lihat WORKFLOW.md Catatan Temuan no. 11)

- UC-04: sanksi penonaktifan akses fasilitas online
- UC-06: eskalasi keluhan darurat 1×24 jam
- UC-09 / UC-12: pencabutan akses karena pelanggaran (bisa dilakukan manual lewat hapus/keluar penghuni)
- UC-11: log manipulasi laporan
