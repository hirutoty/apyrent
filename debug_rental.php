<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Cari rental untuk customer "Tri saji wahyu"
$rental = \App\Models\Rental::with('member', 'kendaraan')
    ->whereHas('member', function($q) {
        $q->where('nama_pelanggan', 'Tri saji wahyu');
    })
    ->orderBy('id', 'desc')
    ->first();

if ($rental) {
    echo "=== RENTAL DITEMUKAN ===\n";
    echo "Rental ID: " . $rental->id . "\n";
    echo "Customer: " . $rental->member->nama_pelanggan . "\n";
    echo "Kendaraan ID: " . $rental->kendaraan_id . "\n";
    echo "Kendaraan: " . ($rental->kendaraan ? $rental->kendaraan->merk . ' ' . $rental->kendaraan->nopol : 'NULL') . "\n";
    echo "Status: " . $rental->status . "\n";
    echo "\n=== DATA DRIVER ===\n";
    echo "Nama Driver: " . ($rental->nama_driver ?? 'NULL') . "\n";
    echo "Sopir ID: " . ($rental->sopir_id ?? 'NULL') . "\n";
    echo "Biaya Driver Total: " . ($rental->biaya_driver ?? 0) . "\n";
    echo "\n=== DETAIL BIAYA DRIVER ===\n";
    echo "Zona: Rp " . number_format($rental->harga_zona ?? 0, 0, ',', '.') . "\n";
    echo "Akomodasi: Rp " . number_format($rental->harga_akomodasi ?? 0, 0, ',', '.') . "\n";
    echo "Uang Makan: Rp " . number_format($rental->uang_makan ?? 0, 0, ',', '.') . "\n";
    echo "Bensin: Rp " . number_format($rental->biaya_bensin ?? 0, 0, ',', '.') . "\n";
    echo "Tol: Rp " . number_format($rental->biaya_toll ?? 0, 0, ',', '.') . "\n";
    echo "Parkir: Rp " . number_format($rental->biaya_parkir ?? 0, 0, ',', '.') . "\n";
    
    $totalBiayaSopir = ($rental->harga_zona ?? 0) + 
                       ($rental->harga_akomodasi ?? 0) + 
                       ($rental->uang_makan ?? 0) + 
                       ($rental->biaya_bensin ?? 0) + 
                       ($rental->biaya_toll ?? 0) + 
                       ($rental->biaya_parkir ?? 0);
    echo "\nTOTAL BIAYA SOPIR (dihitung): Rp " . number_format($totalBiayaSopir, 0, ',', '.') . "\n";
    
    // Cek kondisi yang dipakai di template
    echo "\n=== CEK KONDISI TEMPLATE ===\n";
    $hasDriver = $rental->nama_driver || ($rental->biaya_driver ?? 0) > 0;
    echo "Has Driver (nama_driver OR biaya_driver > 0): " . ($hasDriver ? 'YES' : 'NO') . "\n";
    
    if ($hasDriver) {
        echo "\n=== BIAYA YANG AKAN MUNCUL ===\n";
        if (($rental->harga_zona ?? 0) > 0) echo "✓ Biaya Zona\n";
        if (($rental->harga_akomodasi ?? 0) > 0) echo "✓ Biaya Akomodasi\n";
        if (($rental->uang_makan ?? 0) > 0) echo "✓ Biaya Uang Makan\n";
        if (($rental->biaya_bensin ?? 0) > 0) echo "✓ Biaya Bensin\n";
        if (($rental->biaya_toll ?? 0) > 0) echo "✓ Biaya Tol\n";
        if (($rental->biaya_parkir ?? 0) > 0) echo "✓ Biaya Parkir\n";
    }
    
} else {
    echo "=== RENTAL TIDAK DITEMUKAN ===\n";
    echo "Customer: Tri saji wahyu\n";
    
    // Cek apakah ada typo di nama
    echo "\n=== CEK NAMA CUSTOMER DI DATABASE ===\n";
    $members = \App\Models\Member::where('nama_pelanggan', 'like', '%Tri%')->orWhere('nama_pelanggan', 'like', '%saji%')->get();
    if ($members->count() > 0) {
        foreach ($members as $m) {
            echo "- " . $m->nama_pelanggan . " (ID: {$m->id})\n";
        }
    } else {
        echo "Tidak ada member dengan nama serupa\n";
    }
}
