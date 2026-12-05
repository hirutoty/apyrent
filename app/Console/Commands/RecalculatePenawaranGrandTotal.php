<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\InvPenawaran;
use App\Models\InvPenawaranItem;

class RecalculatePenawaranGrandTotal extends Command
{
    protected $signature = 'penawaran:recalculate-grand-total';
    protected $description = 'Recalculate grand_total for all inv_penawarans (qty × price × durasi)';

    public function handle()
    {
        $this->info('Starting recalculation of grand_total for inv_penawarans...');
        
        $penawarans = InvPenawaran::all();
        $updated = 0;
        
        foreach ($penawarans as $penawaran) {
            $grandTotal = 0;
            
            // Get all items for this penawaran
            $items = InvPenawaranItem::where('inv_penawaran_id', $penawaran->id)->get();
            
            foreach ($items as $item) {
                $qty = $item->qty ?? 1;
                $price = $item->price ?? 0;
                $durasi = $item->durasi ?? 1;
                
                $grandTotal += ($qty * $price * $durasi);
            }
            
            // Update grand_total
            $penawaran->grand_total = $grandTotal;
            $penawaran->save();
            
            $this->line("Updated Penawaran ID {$penawaran->id} ({$penawaran->no_penawaran}): Grand Total = Rp " . number_format($grandTotal, 0, ',', '.'));
            $updated++;
        }
        
        $this->info("\nTotal updated: {$updated} penawaran(s)");
        $this->info('Done!');
        
        return 0;
    }
}
