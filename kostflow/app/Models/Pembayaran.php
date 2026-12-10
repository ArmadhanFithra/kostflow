<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_tagihan', 'metode_pembayaran', 'nominal', 'nominal_cicilan', 'sisa_tagihan', 'file_bukti',
        'catatan_transfer', 'status_verifikasi', 'alasan_penolakan', 'tanggal_bayar',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'nominal_cicilan' => 'decimal:2',
            'sisa_tagihan' => 'decimal:2',
            'tanggal_bayar' => 'datetime',
        ];
    }

    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class, 'id_tagihan', 'id_tagihan');
    }
}
