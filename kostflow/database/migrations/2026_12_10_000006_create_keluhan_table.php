<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keluhan', function (Blueprint $table) {
            $table->increments('id_keluhan');
            $table->unsignedInteger('id_penghuni');
            $table->unsignedInteger('id_kamar');
            $table->text('deskripsi');
            $table->string('file_foto', 255)->nullable();
            $table->enum('status_keluhan', ['menunggu', 'sedang_diproses', 'selesai'])->default('menunggu');
            $table->text('catatan_respon')->nullable();
            $table->dateTime('tanggal_dibuat')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_kamar', 'fk_keluhan_kamar')->references('id_kamar')->on('kamar')
                ->cascadeOnUpdate();
            $table->foreign('id_penghuni', 'fk_keluhan_penghuni')->references('id_penghuni')->on('penghuni')
                ->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keluhan');
    }
};
