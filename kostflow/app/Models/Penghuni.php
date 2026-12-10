<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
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
