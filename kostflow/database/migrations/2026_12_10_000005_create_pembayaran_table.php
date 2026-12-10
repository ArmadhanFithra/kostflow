<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->unsignedInteger('id_tagihan');
            $table->enum('metode_pembayaran', ['transfer', 'tunai', 'cicilan']);
            $table->decimal('nominal', 12, 2);
            $table->decimal('nominal_cicilan', 12, 2)->nullable()->default(0);
            $table->decimal('sisa_tagihan', 12, 2)->default(0);
            $table->string('file_bukti', 255)->nullable()->comment('Path/nama file JPG, PNG, atau PDF maks 5MB');
            $table->text('catatan_transfer')->nullable();
            $table->enum('status_verifikasi', ['menunggu_verifikasi', 'disetujui', 'ditolak'])
                ->default('menunggu_verifikasi');
            $table->text('alasan_penolakan')->nullable();
            $table->dateTime('tanggal_bayar')->useCurrent();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_tagihan', 'fk_pembayaran_tagihan')->references('id_tagihan')->on('tagihan')
                ->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
