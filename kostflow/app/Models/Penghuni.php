<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penghuni extends Model
{
    protected $table = 'penghuni';
    protected $primaryKey = 'id_penghuni';

    protected $fillable = [
        'id_akun', 'id_kamar', 'nama_penghuni', 'no_whatsapp', 'status_penghuni',
        'tanggal_masuk', 'tanggal_keluar', 'deposit_dikembalikan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'tanggal_keluar' => 'date',
            'deposit_dikembalikan' => 'decimal:2',
        ];
    }

    public function scopeAktif($query)
    {
        return $query->where('status_penghuni', 'aktif');
    }

    /**
     * UC-08 / UC-09: penghuni keluar. Baris tidak dihapus (ada riwayat tagihan), status jadi nonaktif,
     * akses login dicabut (Catatan Temuan no. 10: pakai status_blokir tanpa batas waktu), kamar dihitung ulang.
     * id_kamar tetap disimpan sebagai riwayat kamar terakhir.
     */
    public function keluarkan(?string $tanggalKeluar = null, float $deposit = 0): void
    {
        DB::transaction(function () use ($tanggalKeluar, $deposit) {
            $this->update([
                'status_penghuni' => 'nonaktif',
                'tanggal_keluar' => $tanggalKeluar ?? today(),
                'deposit_dikembalikan' => $deposit,
            ]);
            $this->akun?->update(['status_blokir' => 'terblokir', 'blokir_sampai' => null]);
            $this->kamar?->perbaruiStatus();
        });
    }

    public function akun(): BelongsTo
    {
        return $this->belongsTo(Akun::class, 'id_akun', 'id_akun');
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class, 'id_penghuni', 'id_penghuni');
    }

    public function keluhan(): HasMany
    {
        return $this->hasMany(Keluhan::class, 'id_penghuni', 'id_penghuni');
    }
}
