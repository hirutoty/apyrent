<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$rentals = \App\Models\Rental::whereIn('id', [22, 23, 24])
    ->get(['id', 'no_rental', 'biaya_dasar', 'total_biaya_sopir', 'harga_zona', 'status_kunci', 'status_pembookingan', 'ppn', 'pph', 'total_biaya', 'nominal_dp', 'nominal_pelunasan']);

echo "=== DATA RENTAL #22, #23, #24 ===\n\n";

foreach ($rentals as $r) {
    echo "Rental #{$r->id} (RNT-20261126-008)\n";
    echo "  biaya_dasar: Rp " . number_format($r->biaya_dasar, 0, ',', '.') . "\n";
    echo "  total_biaya_sopir: Rp " . number_format($r->total_biaya_sopir ?? 0, 0, ',', '.') . "\n";
    echo "  harga_zona: Rp " . number_format($r->harga_zona ?? 0, 0, ',', '.') . "\n";
    echo "  status_kunci: {$r->status_kunci}\n";
    echo "  status_pembookingan: {$r->status_pembookingan}\n";
    echo "  PPN: {$r->ppn}% | PPH: {$r->pph}%\n";
    echo "  ** total_biaya: Rp " . number_format($r->total_biaya, 0, ',', '.') . " **\n";
    echo "  DP: Rp " . number_format($r->nominal_dp ?? 0, 0, ',', '.') . "\n";
    echo "  Pelunasan: Rp " . number_format($r->nominal_pelunasan ?? 0, 0, ',', '.') . "\n";
    
    // Hitung yang benar
    $sopir = 0;
    if ($r->status_kunci === 'dengan_sopir') {
        $sopir = ($r->status_pembookingan === 'include') 
            ? ($r->total_biaya_sopir ?? 0) 
            : ($r->harga_zona ?? 0);
    }
    
    $subtotal = $r->biaya_dasar + $sopir;
    $ppnNominal = round($subtotal * $r->ppn / 100);
    $afterPpn = $subtotal + $ppnNominal;
    $pphNominal = round($afterPpn * $r->pph / 100);
    $totalBenar = $subtotal + $ppnNominal - $pphNominal;
    
    echo "  === HARUSNYA ===\n";
    echo "  Subtotal (dasar + sopir): Rp " . number_format($subtotal, 0, ',', '.') . "\n";
    echo "  PPN nominal: + Rp " . number_format($ppnNominal, 0, ',', '.') . "\n";
    echo "  PPH nominal: - Rp " . number_format($pphNominal, 0, ',', '.') . "\n";
    echo "  ** Total yang benar: Rp " . number_format($totalBenar, 0, ',', '.') . " **\n";
    echo "  ** Selisih: Rp " . number_format($totalBenar - $r->total_biaya, 0, ',', '.') . " **\n";
    echo "\n";
}

$booking = \App\Models\Booking::where('no_rental', 'RNT-20261126-008')->first();
echo "=== DATA BOOKING ===\n";
echo "PPN: {$booking->ppn_persen}% | PPH: {$booking->pph_persen}%\n";
echo "DP: Rp " . number_format($booking->nominal_dp ?? 0, 0, ',', '.') . "\n";
echo "Pelunasan: Rp " . number_format($booking->nominal_pelunasan ?? 0, 0, ',', '.') . "\n";
echo "Status: {$booking->status_pembayaran}\n";
