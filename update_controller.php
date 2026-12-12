<?php

$file = 'app/Http/Controllers/Admin/SerahterimaController.php';
$content = file_get_contents($file);

// Replace validation rules - add new fields
$content = str_replace(
    "'nama_penyerah_keluar' => 'nullable|string|max:255',\n            'no_telp'",
    "'nama_penyerah_keluar' => 'nullable|string|max:255',\n            'nama_penerima_masuk' => 'nullable|string|max:255',\n            'nama_penyerah_masuk' => 'nullable|string|max:255',\n            'no_telp'",
    $content
);

// Replace $request->only() - add new fields  
$content = str_replace(
    "'nama_penyerah_keluar',\n            'no_telp',",
    "'nama_penyerah_keluar',\n            'nama_penerima_masuk',\n            'nama_penyerah_masuk',\n            'no_telp',",
    $content
);

// Replace data array in storeMultipleBooking
$content = str_replace(
    "'nama_penyerah_keluar' => \$rentalData['nama_penyerah_keluar'] ?? null,\n                'no_telp'",
    "'nama_penyerah_keluar' => \$rentalData['nama_penyerah_keluar'] ?? null,\n                'nama_penerima_masuk' => \$rentalData['nama_penerima_masuk'] ?? null,\n                'nama_penyerah_masuk' => \$rentalData['nama_penyerah_masuk'] ?? null,\n                'no_telp'",
    $content
);

file_put_contents($file, $content);
echo "Controller updated successfully!\n";
