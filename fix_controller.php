<?php

$file = 'app/Http/Controllers/Admin/SerahterimaController.php';
$content = file_get_contents($file);

// Fix: Add nama_penerima_masuk and nama_penyerah_masuk to $request->only() calls
$content = str_replace(
    "            'nama_penyerah_keluar',\n            'no_telp',",
    "            'nama_penyerah_keluar',\n            'nama_penerima_masuk',\n            'nama_penyerah_masuk',\n            'no_telp',",
    $content
);

// Fix: Add to data array in storeMultipleBooking and storeMultipleKontrak
$content = str_replace(
    "                'nama_penyerah_keluar' => \$rentalData['nama_penyerah_keluar'] ?? null,\n                'no_telp'",
    "                'nama_penyerah_keluar' => \$rentalData['nama_penyerah_keluar'] ?? null,\n                'nama_penerima_masuk' => \$rentalData['nama_penerima_masuk'] ?? null,\n                'nama_penyerah_masuk' => \$rentalData['nama_penyerah_masuk'] ?? null,\n                'no_telp'",
    $content
);

file_put_contents($file, $content);
echo "✅ Controller updated successfully!\n";
echo "Added nama_penerima_masuk and nama_penyerah_masuk fields to all methods.\n";
