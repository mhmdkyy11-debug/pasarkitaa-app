<?php

namespace App\Console\Commands;

use App\Services\PesananService;
use Illuminate\Console\Command;

class BatalkanPesananKedaluwarsa extends Command
{
    protected $signature = 'pesanan:kedaluwarsa';

    protected $description = 'Batalkan pesanan yang melewati batas waktu pembayaran dan kembalikan stoknya';

    public function handle(PesananService $service): int
    {
        $this->info($service->kedaluwarsa() . ' pesanan dibatalkan.');

        return self::SUCCESS;
    }
}
