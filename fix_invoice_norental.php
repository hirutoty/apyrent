<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Invoice;
use App\Models\Rental;

echo "Memperbaiki field no_rental pada invoices...\n\n";

$invoicesWithoutNoRental = Invoice::whereNull('no_rental')
    ->orWhere('no_rental', '')
    ->with(['kontrak.penawaran', 'penawaran', 'penawarans'])
    ->get();

echo "Ditemukan {$invoicesWithoutNoRental->count()} invoices tanpa no_rental\n\n";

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
        echo "✓ Invoice #{$invoice->id} ({$invoice->invoice_no}): {$noRental}\n";
        $fixed++;
    } else {
        echo "✗ Invoice #{$invoice->id} ({$invoice->invoice_no}): Tidak ditemukan rental terkait\n";
        $failed++;
    }
}

echo "\n=== HASIL ===\n";
echo "Berhasil diperbaiki: {$fixed}\n";
echo "Gagal: {$failed}\n";
echo "Total: " . ($fixed + $failed) . "\n";
