<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table) {
            $table->increments('id_kamar');
            $table->string('nomor_kamar', 20)->unique();
            $table->string('tipe_kamar', 50)->default('Sendiri');
            $table->decimal('tarif_kamar', 12, 2);
            $table->unsignedTinyInteger('kapasitas')->default(1);
            $table->enum('status_kamar', ['kosong', 'terisi', 'nonaktif'])->default('kosong');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
