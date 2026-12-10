<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tagihan extends Model
{
    protected $table = 'tagihan';
    protected $primaryKey = 'id_tagihan';

    protected $fillable = [
        'kode_tagihan', 'id_penghuni', 'id_kamar', 'periode', 'nominal_tagihan', 'biaya_utility',
        'total_tagihan', 'sisa_tagihan', 'tanggal_jatuh_tempo', 'status_tagihan',
    ];

    protected function casts(): array
    {
        return [
            'nominal_tagihan' => 'decimal:2',
            'biaya_utility' => 'decimal:2',
            'total_tagihan' => 'decimal:2',
            'sisa_tagihan' => 'decimal:2',
            'tanggal_jatuh_tempo' => 'date',
        ];
    }

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class, 'id_penghuni', 'id_penghuni');
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_tagihan', 'id_tagihan');
    }

    // UC-02 Rule: tagihan lewat jatuh tempo yang belum lunas jadi tertunggak. Mengembalikan jumlah yang berubah.
    public static function tandaiTertunggak(): int
    {
        $tagihan = static::whereNotIn('status_tagihan', ['lunas', 'menunggu_verifikasi', 'tertunggak'])
            ->whereDate('tanggal_jatuh_tempo', '<', today())->get();
        $tagihan->each->hitungUlang();

        return $tagihan->where('status_tagihan', 'tertunggak')->count();
    }

    public function scopeBelumLunas($query)
    {
        return $query->where('status_tagihan', '!=', 'lunas');
    }

    /**
     * Satu-satunya tempat menghitung total, sisa, dan status tagihan (Catatan Temuan no. 4:
     * tagihan.sisa_tagihan = sumber kebenaran; pembayaran.sisa_tagihan hanya catatan saat transaksi).
     */
    public function hitungUlang(): void
    {
        $this->total_tagihan = $this->nominal_tagihan + $this->biaya_utility;
        $pembayaran = $this->pembayaran()->latest('id_pembayaran')->get();
        $terbayar = $pembayaran->where('status_verifikasi', 'disetujui')->sum('nominal');
        $this->sisa_tagihan = max(0, $this->total_tagihan - $terbayar);

        $this->status_tagihan = match (true) {
            $this->sisa_tagihan <= 0 => 'lunas',
            $pembayaran->contains('status_verifikasi', 'menunggu_verifikasi') => 'menunggu_verifikasi',
            $this->tanggal_jatuh_tempo?->isBefore(today()) ?? false => 'tertunggak',
            $terbayar > 0 => 'cicilan',
            $pembayaran->first()?->status_verifikasi === 'ditolak' => 'ditolak',
            default => 'belum_bayar',
        };

        $this->save();
    }
}
