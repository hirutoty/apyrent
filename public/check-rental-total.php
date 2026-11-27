<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Ambil rental terbaru (RNT-20261126-002)
$rentals = \App\Models\Rental::where('no_rental', 'RNT-20261126-002')->get();

echo "=== ANALISIS RENTAL RNT-20261126-002 ===\n\n";

foreach ($rentals as $rental) {
    echo "Rental ID: {$rental->id}\n";
    echo "Kendaraan: {$rental->kendaraan->merk} ({$rental->kendaraan->nopol})\n";
    echo "\n--- DATA DI DATABASE ---\n";
    echo "biaya_dasar: Rp " . number_format($rental->biaya_dasar, 0, ',', '.') . "\n";
    echo "total_biaya_sopir: Rp " . number_format($rental->total_biaya_sopir ?? 0, 0, ',', '.') . "\n";
    echo "zona_harga: Rp " . number_format($rental->zona_harga ?? 0, 0, ',', '.') . "\n";
    echo "status_pembookingan: {$rental->status_pembookingan}\n";
    echo "ppn: {$rental->ppn}%\n";
    echo "pph: {$rental->pph}%\n";
    echo "total_biaya (DB): Rp " . number_format($rental->total_biaya, 0, ',', '.') . "\n";
    
    echo "\n--- RECALCULATE MANUAL ---\n";
    
    // Hitung biaya sopir
    $biayaSopir = 0;
    if ($rental->status_kunci === 'dengan_sopir') {
        if ($rental->status_pembookingan === 'include') {
            $biayaSopir = $rental->total_biaya_sopir ?? 0;
        } elseif ($rental->status_pembookingan === 'exclude') {
            $biayaSopir = $rental->zona_harga ?? 0;
        }
    }
    echo "biaya_sopir (calculated): Rp " . number_format($biayaSopir, 0, ',', '.') . "\n";
    
    // Hitung subtotal
    $subtotal = $rental->biaya_dasar + $biayaSopir;
    echo "subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "\n";
    
    // Hitung PPN
    $ppnNominal = round($subtotal * floatval($rental->ppn) / 100);
    echo "PPN ({$rental->ppn}%): Rp " . number_format($ppnNominal, 0, ',', '.') . "\n";
    
    // Hitung PPH
    $afterPpn = $subtotal + $ppnNominal;
    $pphNominal = round($afterPpn * floatval($rental->pph) / 100);
    echo "PPH ({$rental->pph}%): Rp " . number_format($pphNominal, 0, ',', '.') . "\n";
    
    // Total akhir
    $totalBiayaFinal = $subtotal + $ppnNominal - $pphNominal;
    echo "total_biaya (SEHARUSNYA): Rp " . number_format($totalBiayaFinal, 0, ',', '.') . "\n";
    
    // Bandingkan
    $selisih = $totalBiayaFinal - $rental->total_biaya;
    echo "\n⚠️ SELISIH: Rp " . number_format($selisih, 0, ',', '.') . "\n";
    
    if ($selisih > 0) {
        echo "❌ total_biaya di DB KURANG Rp " . number_format($selisih, 0, ',', '.') . "\n";
    } elseif ($selisih < 0) {
        echo "❌ total_biaya di DB LEBIH Rp " . number_format(abs($selisih), 0, ',', '.') . "\n";
    } else {
        echo "✅ total_biaya di DB sudah BENAR!\n";
    }
    
    echo "\n--- PEMBAYARAN ---\n";
    echo "nominal_dp: Rp " . number_format($rental->nominal_dp ?? 0, 0, ',', '.') . "\n";
    echo "nominal_pelunasan: Rp " . number_format($rental->nominal_pelunasan ?? 0, 0, ',', '.') . "\n";
    
    $sisaTagihan = $totalBiayaFinal - ($rental->nominal_dp ?? 0) - ($rental->nominal_pelunasan ?? 0);
    echo "sisa_tagihan (REAL): Rp " . number_format($sisaTagihan, 0, ',', '.') . "\n";
    
    echo "\n" . str_repeat("=", 50) . "\n\n";
}

// Total sisa tagihan booking
$totalSisaReal = 0;
foreach ($rentals as $rental) {
    $biayaSopir = 0;
    if ($rental->status_kunci === 'dengan_sopir') {
        if ($rental->status_pembookingan === 'include') {
            $biayaSopir = $rental->total_biaya_sopir ?? 0;
        } elseif ($rental->status_pembookingan === 'exclude') {
            $biayaSopir = $rental->zona_harga ?? 0;
        }
    }
    
    $subtotal = $rental->biaya_dasar + $biayaSopir;
    $ppnNominal = round($subtotal * floatval($rental->ppn) / 100);
    $afterPpn = $subtotal + $ppnNominal;
    $pphNominal = round($afterPpn * floatval($rental->pph) / 100);
    $totalBiayaFinal = $subtotal + $ppnNominal - $pphNominal;
    
    $sisaTagihan = $totalBiayaFinal - ($rental->nominal_dp ?? 0) - ($rental->nominal_pelunasan ?? 0);
    $totalSisaReal += $sisaTagihan;
}

echo "=== TOTAL BOOKING ===\n";
echo "Total Sisa Tagihan SEHARUSNYA: Rp " . number_format($totalSisaReal, 0, ',', '.') . "\n";
echo "Pelunasan yang SEHARUSNYA dikirim: Rp " . number_format($totalSisaReal, 0, ',', '.') . "\n";
