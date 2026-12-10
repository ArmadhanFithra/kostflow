<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keluhan extends Model
{
    const CREATED_AT = 'tanggal_dibuat';

    protected $table = 'keluhan';
    protected $primaryKey = 'id_keluhan';

    protected $fillable = [
        'id_penghuni', 'id_kamar', 'deskripsi', 'file_foto', 'status_keluhan', 'catatan_respon',
    ];

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class, 'id_penghuni', 'id_penghuni');
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }
}
