<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';
    protected $primaryKey = 'id_pengumuman';

    protected $fillable = ['judul', 'isi_pengumuman', 'tanggal_publikasi', 'status_aktif'];

    protected function casts(): array
    {
        return [
            'tanggal_publikasi' => 'datetime',
            'status_aktif' => 'boolean',
        ];
    }
}
