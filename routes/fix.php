<?php

use Illuminate\Support\Facades\Route;

/**
 * ROUTE FIX: Update no_rental untuk invoice yang NULL
 * 
 * Akses via browser: http://localhost/admin/fix-invoice-no-rental
 * atau: https://apy.creativegamastudio.com/admin/fix-invoice-no-rental
 */
Route::get('/admin/fix-invoice-no-rental', function() {
    $invoicesFixed = 0;
    $invoicesFailed = 0;
    $log = [];
    
    $invoices = \App\Models\Invoice::whereNull('no_rental')
        ->orWhere('no_rental', '')
        ->with(['kontrak.penawaran', 'penawaran', 'penawarans'])
        ->get();
    
    $log[] = "<h2>Fix Invoice no_rental</h2>";
    $log[] = "<p>Ditemukan <strong>{$invoices->count()}</strong> invoices tanpa no_rental</p>";
    $log[] = "<hr>";
    
    foreach ($invoices as $invoice) {
        $noRental = null;
        
        // Priority 1: Dari kontrak → penawaran → rental
        if ($invoice->kontrak_id) {
            $kontrak = $invoice->kontrak;
            if ($kontrak && $kontrak->penawaran_id) {
                $rental = \App\Models\Rental::whereHas('penawaranItem', function($q) use ($kontrak) {
                    $q->where('penawaran_id', $kontrak->penawaran_id);
                })->first();
                
                $noRental = $rental->no_rental ?? null;
            }
        }
        
        // Priority 2: Dari penawaran langsung
        if (!$noRental && $invoice->penawaran_id) {
            $rental = \App\Models\Rental::whereHas('penawaranItem', function($q) use ($invoice) {
                $q->where('penawaran_id', $invoice->penawaran_id);
            })->first();
            
            $noRental = $rental->no_rental ?? null;
        }
        
        // Priority 3: Dari penawarans (many-to-many)
        if (!$noRental && $invoice->penawarans->isNotEmpty()) {
            $penawaranIds = $invoice->penawarans->pluck('id')->toArray();
            $rental = \App\Models\Rental::whereHas('penawaranItem', function($q) use ($penawaranIds) {
                $q->whereIn('penawaran_id', $penawaranIds);
            })->first();
            
            $noRental = $rental->no_rental ?? null;
        }
        
        if ($noRental) {
            $invoice->update(['no_rental' => $noRental]);
            $log[] = "<p style='color: green;'>✓ Invoice #{$invoice->id} ({$invoice->invoice_no}): <strong>{$noRental}</strong></p>";
            $invoicesFixed++;
        } else {
            $log[] = "<p style='color: red;'>✗ Invoice #{$invoice->id} ({$invoice->invoice_no}): Tidak ditemukan rental terkait</p>";
            $invoicesFailed++;
        }
    }
    
    $log[] = "<hr>";
    $log[] = "<h3>=== HASIL ===</h3>";
    $log[] = "<p><strong style='color: green;'>Berhasil diperbaiki:</strong> {$invoicesFixed}</p>";
    $log[] = "<p><strong style='color: orange;'>Gagal:</strong> {$invoicesFailed}</p>";
    $log[] = "<p><strong>Total:</strong> " . ($invoicesFixed + $invoicesFailed) . "</p>";
    $log[] = "<hr>";
    $log[] = "<p><a href='/admin/invoices'>← Kembali ke Halaman Invoice</a></p>";
    
    return response(implode("\n", $log));
})->name('fix.invoice-no-rental');
