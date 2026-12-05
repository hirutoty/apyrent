<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Rental;
use Illuminate\Support\Facades\DB;

class RecalculateRentalTotalBiayaWithTax extends Command
{
    protected $signature = 'rental:recalculate-total-with-tax';
    protected $description = 'Recalculate rental total_biaya to include PPN and PPH';

    public function handle()
    {
        $this->info('Starting recalculation of rental total_biaya to include PPN and PPH...');
        
        $rentals = Rental::all();
        $updated = 0;
        $skipped = 0;
        
        foreach ($rentals as $rental) {
            try {
                // Hitung biaya sopir
                $biayaSopir = 0;
                if ($rental->status_kunci === 'dengan_sopir') {
                    if ($rental->status_pembookingan === 'include') {
                        $biayaSopir = $rental->total_biaya_sopir ?? 0;
                    } elseif ($rental->status_pembookingan === 'exclude') {
                        $biayaSopir = $rental->zona_harga ?? 0;
                    }
                }
                
                // Hitung subtotal (biaya_dasar + sopir + biaya_tambahan)
                $subtotal = ($rental->biaya_dasar ?? 0) + $biayaSopir + ($rental->biaya_tambahan_total ?? 0);
                
                // Hitung PPN dan PPH
                $ppnPct = floatval($rental->ppn ?? 0);
                $pphPct = floatval($rental->pph ?? 0);
                
                $ppnNominal = round($subtotal * $ppnPct / 100);
                $afterPpn = $subtotal + $ppnNominal;
                $pphNominal = round($afterPpn * $pphPct / 100);
                
                $totalBiayaNew = $subtotal + $ppnNominal - $pphNominal;
                
                // Cek apakah perlu update
                if ($rental->total_biaya != $totalBiayaNew) {
                    $oldValue = $rental->total_biaya;
                    $rental->total_biaya = $totalBiayaNew;
                    $rental->save();
                    
                    $updated++;
                    $this->line("✅ Rental #{$rental->id}: Updated from Rp " . number_format($oldValue, 0, ',', '.') . " to Rp " . number_format($totalBiayaNew, 0, ',', '.'));
                } else {
                    $skipped++;
                }
                
            } catch (\Exception $e) {
                $this->error("❌ Error updating Rental #{$rental->id}: " . $e->getMessage());
            }
        }
        
        $this->info("\n=== Summary ===");
        $this->info("Total rentals processed: " . $rentals->count());
        $this->info("Updated: $updated");
        $this->info("Skipped (already correct): $skipped");
        $this->info("\n✅ Done!");
        
        return 0;
    }
}
