<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$rental = \App\Models\Rental::find(6);

if ($rental) {
    echo "ID: " . $rental->id . PHP_EOL;
    echo "nama_driver: " . ($rental->nama_driver ?? 'NULL') . PHP_EOL;
    echo "biaya_driver: " . ($rental->biaya_driver ?? 'NULL') . PHP_EOL;
    echo "harga_zona: " . ($rental->harga_zona ?? 'NULL') . PHP_EOL;
    echo "harga_akomodasi: " . ($rental->harga_akomodasi ?? 'NULL') . PHP_EOL;
    echo "uang_makan: " . ($rental->uang_makan ?? 'NULL') . PHP_EOL;
    echo "biaya_bensin: " . ($rental->biaya_bensin ?? 'NULL') . PHP_EOL;
    echo "biaya_toll: " . ($rental->biaya_toll ?? 'NULL') . PHP_EOL;
    echo "biaya_parkir: " . ($rental->biaya_parkir ?? 'NULL') . PHP_EOL;
} else {
    echo "Rental ID 6 tidak ditemukan" . PHP_EOL;
}
