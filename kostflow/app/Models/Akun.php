<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Akun extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'akun';
    protected $primaryKey = 'id_akun';

    protected $fillable = [
        'username', 'password', 'role', 'no_whatsapp',
        'jumlah_gagal_login', 'durasi_blokir_menit', 'blokir_sampai',
        'gagal_ubah_sandi', 'status_blokir',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'blokir_sampai' => 'datetime',
        ];
    }

    public function penghuni(): HasOne
    {
        return $this->hasOne(Penghuni::class, 'id_akun', 'id_akun');
    }

    public const MAKS_GAGAL_LOGIN = 5;      // UC-01: gagal lebih dari 5x berturut-turut → blokir sementara
    public const MAKS_SALAH_SANDI_LAMA = 3; // UC-05: salah password lama lebih dari 3x → proses ubah sandi dihentikan

    public function isPemilik(): bool
    {
        return $this->role === 'pemilik';
    }

    // Blokir tanpa blokir_sampai = dicabut permanen oleh pemilik (lihat WORKFLOW.md Catatan Temuan no. 10).
    public function sedangDiblokir(): bool
    {
        return $this->status_blokir === 'terblokir'
            && ($this->blokir_sampai === null || $this->blokir_sampai->isFuture());
    }

    public function catatGagalLogin(): void
    {
        $this->jumlah_gagal_login++;

        if ($this->jumlah_gagal_login > self::MAKS_GAGAL_LOGIN) {
            $this->status_blokir = 'terblokir';
            $this->blokir_sampai = now()->addMinutes($this->durasi_blokir_menit);
        }

        $this->save();
    }

    public function resetStatusLogin(): void
    {
        $this->forceFill([
            'jumlah_gagal_login' => 0,
            'gagal_ubah_sandi' => 0,
            'status_blokir' => 'normal',
            'blokir_sampai' => null,
        ])->save();
    }
}
