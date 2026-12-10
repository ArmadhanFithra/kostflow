<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->increments('id_tagihan');
            $table->string('kode_tagihan', 30)->unique();
            $table->unsignedInteger('id_penghuni');
            $table->unsignedInteger('id_kamar');
            $table->char('periode', 7)->comment('Format YYYY-MM, contoh: 2026-10');
            $table->decimal('nominal_tagihan', 12, 2);
            $table->decimal('biaya_utility', 12, 2)->default(0);
            $table->decimal('total_tagihan', 12, 2);
            $table->decimal('sisa_tagihan', 12, 2);
            $table->date('tanggal_jatuh_tempo')->nullable();
            $table->enum('status_tagihan', ['belum_bayar', 'menunggu_verifikasi', 'cicilan', 'ditolak', 'tertunggak', 'lunas'])
                ->default('belum_bayar');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['id_penghuni', 'periode'], 'uq_tagihan_penghuni_periode');
            $table->foreign('id_kamar', 'fk_tagihan_kamar')->references('id_kamar')->on('kamar')
                ->cascadeOnUpdate();
            $table->foreign('id_penghuni', 'fk_tagihan_penghuni')->references('id_penghuni')->on('penghuni')
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
