<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Perbaikan view dari kostflow_db.sql: LEFT JOIN langsung ke pembayaran membuat tagihan dengan
// lebih dari satu pembayaran (cicilan / transfer ditolak lalu ulang) terhitung ganda.
// Pemasukan sekarang dijumlah dulu per tagihan lewat subquery.
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_laporan_bulanan');
        DB::statement(<<<'SQL'
            CREATE VIEW v_laporan_bulanan AS
            SELECT
                t.periode,
                COUNT(t.id_tagihan) AS jumlah_tagihan,
                SUM(t.total_tagihan) AS total_nilai_tagihan,
                SUM(t.sisa_tagihan) AS total_sisa_tagihan,
                COALESCE(SUM(p.terbayar), 0) AS total_pemasukan_terverifikasi
            FROM tagihan t
            LEFT JOIN (
                SELECT id_tagihan, SUM(nominal) AS terbayar
                FROM pembayaran
                WHERE status_verifikasi = 'disetujui'
                GROUP BY id_tagihan
            ) p ON p.id_tagihan = t.id_tagihan
            GROUP BY t.periode
            SQL);
    }

    public function down(): void
    {
        (require __DIR__.'/2026_12_10_000008_create_v_laporan_bulanan_view.php')->up();
    }
};
