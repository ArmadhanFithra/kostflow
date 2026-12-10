<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // DROP + CREATE (bukan CREATE OR REPLACE) supaya jalan juga di SQLite yang dipakai test
        DB::statement('DROP VIEW IF EXISTS v_laporan_bulanan');
        DB::statement(<<<'SQL'
            CREATE VIEW v_laporan_bulanan AS
            SELECT
                t.periode,
                COUNT(t.id_tagihan) AS jumlah_tagihan,
                SUM(t.total_tagihan) AS total_nilai_tagihan,
                SUM(t.sisa_tagihan) AS total_sisa_tagihan,
                COALESCE(SUM(CASE WHEN p.status_verifikasi = 'disetujui' THEN p.nominal ELSE 0 END), 0)
                    AS total_pemasukan_terverifikasi
            FROM tagihan t
            LEFT JOIN pembayaran p ON p.id_tagihan = t.id_tagihan
            GROUP BY t.periode
            SQL);
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_laporan_bulanan');
    }
};
