<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('akun', function (Blueprint $table) {
            $table->increments('id_akun');
            $table->string('username', 50)->unique();
            $table->string('password', 255);
            $table->enum('role', ['pemilik', 'penghuni'])->default('penghuni');
            $table->string('no_whatsapp', 20);
            $table->unsignedInteger('jumlah_gagal_login')->default(0);
            $table->unsignedInteger('durasi_blokir_menit')->default(15);
            $table->dateTime('blokir_sampai')->nullable();
            $table->unsignedInteger('gagal_ubah_sandi')->default(0);
            $table->enum('status_blokir', ['normal', 'terblokir'])->default('normal');
            $table->rememberToken(); // tambahan dari kostflow_db.sql, untuk fitur "Ingat saya"
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('akun');
    }
};
