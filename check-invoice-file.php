<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$rental = \App\Models\Rental::find(6);

if ($rental) {
    echo "Rental ID: " . $rental->id . "\n";
    echo "rental->invoice field: " . ($rental->invoice ?? 'NULL') . "\n";
    
    if ($rental->invoice) {
        $fullPath = public_path($rental->invoice);
        echo "File path: " . $fullPath . "\n";
        echo "File exists: " . (file_exists($fullPath) ? 'YES' : 'NO') . "\n";
    }
    
    echo "\nMember Name: " . ($rental->member->nama_pelanggan ?? 'NULL') . "\n";
    
    // Cek Invoice model
    if ($rental->member) {
        $invoice = \App\Models\Invoice::where('customer_name', $rental->member->nama_pelanggan)->latest()->first();
        if ($invoice) {
            echo "Found Invoice model ID: " . $invoice->id . "\n";
        } else {
            echo "No Invoice model found\n";
        }
    }
} else {
    echo "Rental ID 6 tidak ditemukan\n";
}
