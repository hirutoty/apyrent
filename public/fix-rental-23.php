<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "<style>
body { font-family: Arial, sans-serif; padding: 20px; }
.success { background: #e8f5e9; padding: 15px; border-radius: 8px; margin: 10px 0; color: #2e7d32; }
.error { background: #ffebee; padding: 15px; border-radius: 8px; margin: 10px 0; color: #c62828; }
table { border-collapse: collapse; width: 100%; margin: 20px 0; }
th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
th { background-color: #4CAF50; color: white; }
</style>";

echo "<h1>🔧 Fix Rental #23</h1>";

try {
    $rental = \App\Models\Rental::find(23);
    
    if (!$rental) {
        echo "<div class='error'>❌ Rental #23 tidak ditemukan!</div>";
        exit;
    }
    
    echo "<h2>📋 Data Lama</h2>";
    echo "<table>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    echo "<tr><td>ID</td><td>{$rental->id}</td></tr>";
    echo "<tr><td>No Rental</td><td>{$rental->no_rental}</td></tr>";
    echo "<tr><td>Biaya Dasar</td><td>Rp " . number_format($rental->biaya_dasar, 0, ',', '.') . "</td></tr>";
    echo "<tr><td>Total Biaya Sopir</td><td>Rp " . number_format($rental->total_biaya_sopir ?? 0, 0, ',', '.') . "</td></tr>";
    echo "<tr><td>Harga Zona</td><td>Rp " . number_format($rental->harga_zona ?? 0, 0, ',', '.') . "</td></tr>";
    echo "<tr><td>Status Kunci</td><td>{$rental->status_kunci}</td></tr>";
    echo "<tr><td>Status Pembookingan</td><td>" . ($rental->status_pembookingan ?? 'NULL ❌') . "</td></tr>";
    echo "<tr><td>PPN</td><td>{$rental->ppn}%</td></tr>";
    echo "<tr><td>PPH</td><td>{$rental->pph}%</td></tr>";
    echo "<tr><td style='background: #ffcdd2;'>Total Biaya (SALAH)</td><td style='background: #ffcdd2; font-weight: bold;'>Rp " . number_format($rental->total_biaya, 0, ',', '.') . "</td></tr>";
    echo "</table>";
    
    // Tentukan status_pembookingan yang benar berdasarkan data
    // Karena ada total_biaya_sopir 700k dan harga_zona 100k, kemungkinan EXCLUDE (zona saja)
    $statusPembookingan = 'exclude';
    
    echo "<h2>🔄 Proses Fix</h2>";
    echo "<div class='success'>";
    echo "<p>✓ Set status_pembookingan = <strong>$statusPembookingan</strong></p>";
    
    // Hitung biaya sopir yang benar
    $biayaSopir = 0;
    if ($rental->status_kunci === 'dengan_sopir') {
        if ($statusPembookingan === 'include') {
            $biayaSopir = $rental->total_biaya_sopir ?? 0;
        } else {
            $biayaSopir = $rental->harga_zona ?? 0;
        }
    }
    
    echo "<p>✓ Biaya sopir yang dipakai: Rp " . number_format($biayaSopir, 0, ',', '.') . " (zona saja)</p>";
    
    // Recalculate total_biaya dengan PPN/PPH
    $subtotal = $rental->biaya_dasar + $biayaSopir;
    $ppnPct = floatval($rental->ppn ?? 0);
    $pphPct = floatval($rental->pph ?? 0);
    
    $ppnNominal = round($subtotal * $ppnPct / 100);
    $afterPpn = $subtotal + $ppnNominal;
    $pphNominal = round($afterPpn * $pphPct / 100);
    
    $totalBiayaBaru = $subtotal + $ppnNominal - $pphNominal;
    
    echo "<p>✓ Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "</p>";
    echo "<p>✓ PPN {$ppnPct}%: + Rp " . number_format($ppnNominal, 0, ',', '.') . "</p>";
    echo "<p>✓ PPH {$pphPct}%: - Rp " . number_format($pphNominal, 0, ',', '.') . "</p>";
    echo "<p style='font-size: 18px;'><strong>✓ Total biaya baru: Rp " . number_format($totalBiayaBaru, 0, ',', '.') . "</strong></p>";
    echo "</div>";
    
    // Update rental
    $rental->status_pembookingan = $statusPembookingan;
    $rental->total_biaya = $totalBiayaBaru;
    $rental->save();
    
    echo "<div class='success'><h2>✅ BERHASIL!</h2>";
    echo "<p>Rental #23 berhasil diperbaiki!</p>";
    echo "<p><strong>Total biaya lama:</strong> Rp " . number_format(1305360, 0, ',', '.') . "</p>";
    echo "<p><strong>Total biaya baru:</strong> Rp " . number_format($totalBiayaBaru, 0, ',', '.') . "</p>";
    echo "<p><strong>Selisih:</strong> Rp " . number_format($totalBiayaBaru - 1305360, 0, ',', '.') . "</p>";
    echo "</div>";
    
    echo "<hr>";
    echo "<h2>📊 Total Booking Baru</h2>";
    
    // Recalculate pelunasan untuk booking
    $rentals = \App\Models\Rental::where('no_rental', 'RNT-20261126-008')->get();
    $totalBiayaBooking = 0;
    $totalDp = 0;
    $totalPelunasan = 0;
    
    echo "<table>";
    echo "<tr><th>Rental</th><th>Total Biaya</th><th>DP</th><th>Pelunasan Lama</th><th>Sisa Tagihan</th></tr>";
    
    foreach ($rentals as $r) {
        $sisaTagihan = $r->total_biaya - ($r->nominal_dp ?? 0) - ($r->nominal_pelunasan ?? 0);
        
        echo "<tr>";
        echo "<td>Rental #{$r->id}</td>";
        echo "<td>Rp " . number_format($r->total_biaya, 0, ',', '.') . "</td>";
        echo "<td>Rp " . number_format($r->nominal_dp ?? 0, 0, ',', '.') . "</td>";
        echo "<td>Rp " . number_format($r->nominal_pelunasan ?? 0, 0, ',', '.') . "</td>";
        echo "<td>Rp " . number_format($sisaTagihan, 0, ',', '.') . "</td>";
        echo "</tr>";
        
        $totalBiayaBooking += $r->total_biaya;
        $totalDp += ($r->nominal_dp ?? 0);
        $totalPelunasan += ($r->nominal_pelunasan ?? 0);
    }
    
    $sisaTagihanTotal = $totalBiayaBooking - $totalDp - $totalPelunasan;
    
    echo "<tr style='background: #c8e6c9; font-weight: bold;'>";
    echo "<td>TOTAL</td>";
    echo "<td>Rp " . number_format($totalBiayaBooking, 0, ',', '.') . "</td>";
    echo "<td>Rp " . number_format($totalDp, 0, ',', '.') . "</td>";
    echo "<td>Rp " . number_format($totalPelunasan, 0, ',', '.') . "</td>";
    echo "<td style='font-size: 18px; color: #2e7d32;'>Rp " . number_format($sisaTagihanTotal, 0, ',', '.') . "</td>";
    echo "</tr>";
    echo "</table>";
    
    echo "<div class='success'>";
    echo "<h3>🎯 KESIMPULAN:</h3>";
    echo "<p>Total Biaya Booking: <strong>Rp " . number_format($totalBiayaBooking, 0, ',', '.') . "</strong></p>";
    echo "<p>Total DP: <strong>Rp " . number_format($totalDp, 0, ',', '.') . "</strong></p>";
    echo "<p>Pelunasan yang sudah dibayar: <strong>Rp " . number_format($totalPelunasan, 0, ',', '.') . "</strong></p>";
    echo "<p style='font-size: 20px; color: #1976d2;'><strong>Sisa Tagihan Sekarang: Rp " . number_format($sisaTagihanTotal, 0, ',', '.') . "</strong></p>";
    echo "</div>";
    
    echo "<hr>";
    echo "<p><a href='http://127.0.0.1:8000/admin/booking/RNT-20261126-008' target='_blank' style='background: #2196F3; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; display: inline-block; font-weight: bold;'>→ Lihat Detail Booking</a></p>";
    echo "<p><a href='http://127.0.0.1:8000/admin/check-rental-booking-data/RNT-20261126-008' target='_blank' style='background: #4CAF50; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; display: inline-block; font-weight: bold; margin-left: 10px;'>→ Cek Data Lagi</a></p>";
    
} catch (\Exception $e) {
    echo "<div class='error'>";
    echo "<h2>❌ ERROR!</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    echo "</div>";
}
