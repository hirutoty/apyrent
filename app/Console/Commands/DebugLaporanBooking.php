<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Rental;
use App\Models\LaporanBooking;

class DebugLaporanBooking extends Command
{
    protected $signature = 'debug:laporan {rentalId}';
    protected $description = 'Debug laporan booking for specific rental';

    public function handle()
    {
        $rentalId = $this->argument('rentalId');
        
        $rental = Rental::with('kendaraan')->find($rentalId);
        if (!$rental) {
            $this->error("Rental ID {$rentalId} not found!");
            return;
        }
        
        $this->info("=== RENTAL INFO ===");
        $this->info("ID: {$rental->id}");
        $this->info("No Rental: {$rental->no_rental}");
        $this->info("Kendaraan: " . ($rental->kendaraan ? $rental->kendaraan->merk . ' ' . $rental->kendaraan->nopol : 'NULL'));
        $this->info("Kendaraan ID: {$rental->kendaraan_id}");
        
        $this->info("\n=== RENTALS IN GROUP (same no_rental) ===");
        $rentalsInGroup = Rental::with('kendaraan')->where('no_rental', $rental->no_rental)->get();
        foreach ($rentalsInGroup as $r) {
            $this->info("Rental ID {$r->id}: Kendaraan ID {$r->kendaraan_id} = " . ($r->kendaraan ? $r->kendaraan->merk . ' ' . $r->kendaraan->nopol : 'NULL'));
        }
        
        $this->info("\n=== LAPORAN BOOKING FOR rental_id={$rentalId} ===");
        $laporans = LaporanBooking::with('kendaraan')->where('rental_id', $rentalId)->get();
        $this->info("Total: {$laporans->count()}");
        
        foreach ($laporans as $lap) {
            $this->info("Laporan ID {$lap->id}: rental_id={$lap->rental_id}, kendaraan_id={$lap->kendaraan_id}, kendaraan=" . ($lap->kendaraan ? $lap->kendaraan->merk . ' ' . $lap->kendaraan->nopol : 'NULL'));
        }
    }
}
