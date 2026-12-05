<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "<h2>🔍 CHECK BOOKING CREATED AT 16:49:55</h2>";

// Get booking terbaru
$booking = DB::table('bookings')
    ->where('created_at', '>=', '2026-11-26 16:49:00')
    ->orderBy('id', 'desc')
    ->first();

if (!$booking) {
    echo "<p style='color:red'>❌ Tidak ada booking yang dibuat setelah 16:49:00</p>";
    exit;
}

echo "<h3>📋 BOOKING: {$booking->no_rental}</h3>";
echo "Total Biaya: Rp " . number_format($booking->total_biaya, 0, ',', '.') . "<br>";
echo "PPN: {$booking->ppn_persen}% | PPH: {$booking->pph_persen}%<br>";
echo "Created: {$booking->created_at}<br><br>";

// Get rentals dari booking ini
$rentals = DB::table('rentals')
    ->where('no_rental', $booking->no_rental)
    ->orderBy('id')
    ->get();

echo "<h3>🚗 RENTALS ({$rentals->count()} kendaraan)</h3>";

$totalSisaTagihan = 0;
$rentalDetails = [];

foreach ($rentals as $i => $r) {
    $biayaDasar = (float)$r->biaya_dasar;
    $biayaSopir = (float)$r->total_biaya_sopir;
    $hargaZona = (float)$r->harga_zona;
    $totalBiaya = (float)$r->total_biaya;
    $dp = (float)($r->nominal_dp ?? 0);
    $pelunasan = (float)($r->nominal_pelunasan ?? 0);
    
    $sisaTagihan = $totalBiaya - $dp - $pelunasan;
    $totalSisaTagihan += $sisaTagihan;
    
    $ppn = (float)$booking->ppn_persen;
    $pph = (float)$booking->pph_persen;
    
    echo "<div style='border:1px solid #ddd; padding:10px; margin:10px 0; background:#f9f9f9'>";
    echo "<strong>Rental #{$r->id} ({$r->status_kunci})</strong><br>";
    echo "Status Pembookingan: <strong style='color:" . ($r->status_pembookingan === 'include' ? 'green' : 'orange') . "'>{$r->status_pembookingan}</strong><br>";
    echo "Biaya Dasar: Rp " . number_format($biayaDasar, 0, ',', '.') . "<br>";
    echo "Biaya Sopir: Rp " . number_format($biayaSopir, 0, ',', '.') . "<br>";
    echo "Harga Zona: Rp " . number_format($hargaZona, 0, ',', '.') . "<br>";
    echo "<strong>Total Biaya (DB): Rp " . number_format($totalBiaya, 0, ',', '.') . "</strong><br>";
    
    // Hitung yang benar berdasarkan status_pembookingan
    if ($r->status_pembookingan === 'include') {
        // Include: semua biaya sopir masuk ke total
        $subtotal = $biayaDasar + $biayaSopir;
    } else {
        // Exclude: hanya zona yang masuk
        $subtotal = $biayaDasar + $hargaZona;
    }
    
    $ppnNominal = $subtotal * ($ppn / 100);
    $pphNominal = $subtotal * ($pph / 100);
    $totalBenar = $subtotal + $ppnNominal - $pphNominal;
    
    echo "<hr style='margin:5px 0'>";
    echo "📊 <strong>PERHITUNGAN YANG BENAR:</strong><br>";
    echo "Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "<br>";
    echo "PPN {$ppn}%: + Rp " . number_format($ppnNominal, 0, ',', '.') . "<br>";
    echo "PPH {$pph}%: - Rp " . number_format($pphNominal, 0, ',', '.') . "<br>";
    echo "<strong style='color:blue'>Total yang Benar: Rp " . number_format($totalBenar, 0, ',', '.') . "</strong><br>";
    
    $selisih = $totalBiaya - $totalBenar;
    $isCorrect = abs($selisih) < 1;
    
    echo "<hr style='margin:5px 0'>";
    if ($isCorrect) {
        echo "✅ <strong style='color:green'>BENAR! Selisih: Rp " . number_format($selisih, 2, ',', '.') . "</strong><br>";
    } else {
        echo "❌ <strong style='color:red'>SALAH! Selisih: Rp " . number_format($selisih, 2, ',', '.') . "</strong><br>";
    }
    
    echo "<hr style='margin:5px 0'>";
    echo "DP: Rp " . number_format($dp, 0, ',', '.') . "<br>";
    echo "Pelunasan: Rp " . number_format($pelunasan, 0, ',', '.') . "<br>";
    echo "Sisa Tagihan: Rp " . number_format($sisaTagihan, 0, ',', '.') . "<br>";
    echo "</div>";
    
    $rentalDetails[] = [
        'id' => $r->id,
        'status_pembookingan' => $r->status_pembookingan,
        'total_biaya' => $totalBiaya,
        'total_benar' => $totalBenar,
        'selisih' => $selisih,
        'is_correct' => $isCorrect
    ];
}

echo "<hr style='border:2px solid #333; margin:20px 0'>";
echo "<h3>📊 SUMMARY</h3>";
echo "Total Sisa Tagihan (sum dari rentals): <strong>Rp " . number_format($totalSisaTagihan, 0, ',', '.') . "</strong><br>";

// Get total pelunasan dari rentals (bukan dari booking)
$totalPelunasanRentals = 0;
foreach ($rentals as $r) {
    $totalPelunasanRentals += (float)$r->nominal_pelunasan;
}
echo "Total Pelunasan (sum dari rentals): <strong>Rp " . number_format($totalPelunasanRentals, 0, ',', '.') . "</strong><br>";

$allCorrect = true;
foreach ($rentalDetails as $detail) {
    if (!$detail['is_correct']) {
        $allCorrect = false;
        break;
    }
}

echo "<hr style='border:2px solid #333; margin:20px 0'>";
if ($allCorrect) {
    echo "<h2 style='color:green'>🎉 SEMUA PERHITUNGAN total_biaya BENAR!</h2>";
} else {
    echo "<h2 style='color:red'>⚠️ MASIH ADA total_biaya YANG SALAH</h2>";
}
