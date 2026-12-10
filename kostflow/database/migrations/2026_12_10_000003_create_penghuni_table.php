<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penghuni', function (Blueprint $table) {
            $table->increments('id_penghuni');
            $table->unsignedInteger('id_akun')->nullable()->unique();
            $table->unsignedInteger('id_kamar')->nullable();
            $table->string('nama_penghuni', 100);
            $table->string('no_whatsapp', 20);
            $table->enum('status_penghuni', ['aktif', 'nonaktif'])->default('aktif');
            $table->date('tanggal_masuk')->nullable();
            $table->date('tanggal_keluar')->nullable();
            $table->decimal('deposit_dikembalikan', 12, 2)->nullable()->default(0);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_akun', 'fk_penghuni_akun')->references('id_akun')->on('akun')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('id_kamar', 'fk_penghuni_kamar')->references('id_kamar')->on('kamar')
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penghuni');
    }
};
