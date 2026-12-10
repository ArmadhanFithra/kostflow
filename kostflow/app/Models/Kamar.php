<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'id_kamar';

    protected $fillable = ['nomor_kamar', 'tipe_kamar', 'tarif_kamar', 'kapasitas', 'status_kamar'];

    protected function casts(): array
    {
        return ['tarif_kamar' => 'decimal:2'];
    }

    public function penghuni(): HasMany
    {
        return $this->hasMany(Penghuni::class, 'id_kamar', 'id_kamar');
    }

    public function penghuniAktif(): HasMany
    {
        return $this->penghuni()->where('status_penghuni', 'aktif');
    }

    // Kamar yang masih bisa menerima penghuni: tidak nonaktif dan belum penuh.
    public static function tersedia(): Collection
    {
        return static::where('status_kamar', '!=', 'nonaktif')->withCount('penghuniAktif')->orderBy('nomor_kamar')->get()
            ->filter(fn (Kamar $k) => $k->penghuni_aktif_count < $k->kapasitas)->values();
    }

    public function masihMuat(): bool
    {
        return $this->status_kamar !== 'nonaktif' && $this->penghuniAktif()->count() < $this->kapasitas;
    }

    // Status kosong/terisi mengikuti jumlah penghuni aktif. Status nonaktif hanya diubah manual oleh pemilik.
    public function perbaruiStatus(): void
    {
        if ($this->status_kamar !== 'nonaktif') {
            $this->update(['status_kamar' => $this->penghuniAktif()->exists() ? 'terisi' : 'kosong']);
        }
    }

    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class, 'id_kamar', 'id_kamar');
    }

    public function keluhan(): HasMany
    {
        return $this->hasMany(Keluhan::class, 'id_kamar', 'id_kamar');
    }
}
