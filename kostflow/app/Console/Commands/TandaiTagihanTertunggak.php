<?php

namespace App\Console\Commands;

use App\Models\Tagihan;
use Illuminate\Console\Command;

// UC-02: dijalankan harian oleh scheduler (routes/console.php)
class TandaiTagihanTertunggak extends Command
{
    protected $signature = 'tagihan:tandai-tertunggak';

    protected $description = 'Ubah status tagihan yang lewat jatuh tempo dan belum lunas menjadi tertunggak';

    public function handle(): int
    {
        $tagihan = Tagihan::whereNotIn('status_tagihan', ['lunas', 'menunggu_verifikasi', 'tertunggak'])
            ->whereDate('tanggal_jatuh_tempo', '<', today())->get();

        $tagihan->each->hitungUlang();
        $this->info("{$tagihan->count()} tagihan diperiksa, {$tagihan->where('status_tagihan', 'tertunggak')->count()} jadi tertunggak.");

        return self::SUCCESS;
    }
}
