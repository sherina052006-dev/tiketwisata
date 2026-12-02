<?php

namespace App\Console\Commands;

use App\Services\TicketService;
use Illuminate\Console\Command;

class ExpireOverdueTicketsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tickets:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menandai tiket dan pemesanan aktif yang telah melewati tanggal kunjungan menjadi kedaluwarsa / hangus.';

    /**
     * Execute the console command.
     */
    public function handle(TicketService $ticketService): int
    {
        $this->info('Memeriksa tiket yang melewati tanggal kunjungan...');

        $expiredCount = $ticketService->expireOverdueTickets();

        if ($expiredCount > 0) {
            $this->info("Berhasil mengubah {$expiredCount} tiket menjadi kedaluwarsa / hangus.");
        } else {
            $this->line('Tidak ada tiket aktif yang kedaluwarsa hari ini.');
        }

        return self::SUCCESS;
    }
}
