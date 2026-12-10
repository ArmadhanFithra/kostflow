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
        $this->info(Tagihan::tandaiTertunggak().' tagihan jadi tertunggak.');

        return self::SUCCESS;
    }
}
