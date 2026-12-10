<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Kamar;
use App\Models\Keluhan;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\Pengumuman;
use App\Models\Tagihan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// Data contoh disalin dari kostflow_db.sql. Password di-hash otomatis lewat cast 'hashed' di model Akun.
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        foreach ([
            ['id_akun' => 1, 'username' => 'pemilik_kost', 'password' => 'AdminKost#2026', 'role' => 'pemilik', 'no_whatsapp' => '0811-0000-0000'],
            ['id_akun' => 2, 'username' => 'budi_01', 'password' => 'BudiKost#2026', 'role' => 'penghuni', 'no_whatsapp' => '0812-3456-7890'],
            ['id_akun' => 3, 'username' => 'andi_06', 'password' => 'AndiKost#2026', 'role' => 'penghuni', 'no_whatsapp' => '0813-9876-5432'],
        ] as $row) {
            (new Akun)->forceFill($row)->save();
        }

        foreach ([
            [1, '01', 'Sendiri', 550000, 1, 'terisi'],
            [2, '03', 'Sendiri', 550000, 1, 'kosong'],
            [3, '04', 'Sendiri', 550000, 1, 'kosong'],
            [4, '05', 'Sendiri', 550000, 1, 'nonaktif'],
            [5, '06', 'Berdua', 650000, 2, 'terisi'],
        ] as [$id, $nomor, $tipe, $tarif, $kapasitas, $status]) {
            (new Kamar)->forceFill([
                'id_kamar' => $id, 'nomor_kamar' => $nomor, 'tipe_kamar' => $tipe,
                'tarif_kamar' => $tarif, 'kapasitas' => $kapasitas, 'status_kamar' => $status,
            ])->save();
        }

        (new Penghuni)->forceFill([
            'id_penghuni' => 1, 'id_akun' => 2, 'id_kamar' => 1, 'nama_penghuni' => 'Budi Santoso',
            'no_whatsapp' => '0812-3456-7890', 'status_penghuni' => 'aktif', 'tanggal_masuk' => '2026-08-01',
        ])->save();
        (new Penghuni)->forceFill([
            'id_penghuni' => 2, 'id_akun' => 3, 'id_kamar' => 5, 'nama_penghuni' => 'Andi Pratama',
            'no_whatsapp' => '0813-9876-5432', 'status_penghuni' => 'aktif', 'tanggal_masuk' => '2026-09-01',
        ])->save();

        (new Tagihan)->forceFill([
            'id_tagihan' => 1, 'kode_tagihan' => 'INV-KF-2026-01', 'id_penghuni' => 1, 'id_kamar' => 1,
            'periode' => '2026-10', 'nominal_tagihan' => 550000, 'biaya_utility' => 0, 'total_tagihan' => 550000,
            'sisa_tagihan' => 550000, 'tanggal_jatuh_tempo' => '2026-10-10', 'status_tagihan' => 'belum_bayar',
        ])->save();
        (new Tagihan)->forceFill([
            'id_tagihan' => 2, 'kode_tagihan' => 'INV-KF-2026-06', 'id_penghuni' => 2, 'id_kamar' => 5,
            'periode' => '2026-10', 'nominal_tagihan' => 650000, 'biaya_utility' => 50000, 'total_tagihan' => 700000,
            'sisa_tagihan' => 350000, 'tanggal_jatuh_tempo' => '2026-10-10', 'status_tagihan' => 'cicilan',
        ])->save();

        (new Pembayaran)->forceFill([
            'id_pembayaran' => 1, 'id_tagihan' => 2, 'metode_pembayaran' => 'cicilan', 'nominal' => 350000,
            'nominal_cicilan' => 350000, 'sisa_tagihan' => 350000, 'catatan_transfer' => 'Cicilan pertama Oktober 2026',
            'status_verifikasi' => 'disetujui', 'tanggal_bayar' => '2026-12-06 21:12:46',
        ])->save();

        (new Keluhan)->forceFill([
            'id_keluhan' => 1, 'id_penghuni' => 1, 'id_kamar' => 1,
            'deskripsi' => 'Keran air di kamar mandi Kamar 01 mengalami kebocoran terus-menerus sejak pagi hari.',
            'status_keluhan' => 'menunggu',
        ])->save();

        (new Pengumuman)->forceFill([
            'id_pengumuman' => 1, 'judul' => 'Jadwal Kerja Bakti & Pembersihan Toren Air',
            'isi_pengumuman' => 'Kegiatan kerja bakti dan pembersihan toren air bersama akan dilaksanakan akhir pekan ini. Mohon kerja sama seluruh penghuni kos.',
            'tanggal_publikasi' => '2026-12-06 21:12:46', 'status_aktif' => true,
        ])->save();
    }
}
