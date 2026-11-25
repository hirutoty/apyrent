<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\Rental;

class FixInvoiceNoRental extends Command
{
    protected $signature = 'fix:invoice-no-rental';
    protected $description = 'Fix missing no_rental field in invoices by auto-populating from related rentals';

    public function handle()
    {
        $this->info('Memperbaiki field no_rental pada invoices...');
        
        $invoicesWithoutNoRental = Invoice::whereNull('no_rental')
            ->orWhere('no_rental', '')
            ->with(['kontrak.penawaran', 'penawaran', 'penawarans'])
            ->get();
        
        $this->info("Ditemukan {$invoicesWithoutNoRental->count()} invoices tanpa no_rental");
        
        $fixed = 0;
        $failed = 0;
        
        foreach ($invoicesWithoutNoRental as $invoice) {
            $noRental = null;
            
            // Priority 1: Dari kontrak → penawaran → rental
            if ($invoice->kontrak_id) {
                $kontrak = $invoice->kontrak;
                if ($kontrak && $kontrak->penawaran_id) {
                    $rental = Rental::whereHas('penawaranItem', function($q) use ($kontrak) {
                        $q->where('penawaran_id', $kontrak->penawaran_id);
                    })->first();
                    
                    $noRental = $rental->no_rental ?? null;
                }
            }
            
            // Priority 2: Dari penawaran langsung
            if (!$noRental && $invoice->penawaran_id) {
                $rental = Rental::whereHas('penawaranItem', function($q) use ($invoice) {
                    $q->where('penawaran_id', $invoice->penawaran_id);
                })->first();
                
                $noRental = $rental->no_rental ?? null;
            }
            
            // Priority 3: Dari penawarans (many-to-many)
            if (!$noRental && $invoice->penawarans->isNotEmpty()) {
                $penawaranIds = $invoice->penawarans->pluck('id')->toArray();
                $rental = Rental::whereHas('penawaranItem', function($q) use ($penawaranIds) {
                    $q->whereIn('penawaran_id', $penawaranIds);
                })->first();
                
                $noRental = $rental->no_rental ?? null;
            }
            
            if ($noRental) {
                $invoice->update(['no_rental' => $noRental]);
                $this->line("✓ Invoice #{$invoice->id} ({$invoice->invoice_no}): {$noRental}");
                $fixed++;
            } else {
                $this->error("✗ Invoice #{$invoice->id} ({$invoice->invoice_no}): Tidak ditemukan rental terkait");
                $failed++;
            }
        }
        
        $this->info("\n=== HASIL ===");
        $this->info("Berhasil diperbaiki: {$fixed}");
        $this->warn("Gagal: {$failed}");
        $this->info("Total: " . ($fixed + $failed));
        
        return 0;
    }
}
