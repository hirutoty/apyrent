<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== LAPORAN BOOKINGS ===\n\n";
$laporans = \App\Models\LaporanBooking::with(['rental', 'kendaraan'])
    ->latest()
    ->take(3)
    ->get();

foreach ($laporans as $l) {
    echo "ID: " . $l->id . "\n";
    echo "Rental: " . ($l->rental ? $l->rental->no_rental : 'N/A') . "\n";
    echo "Kendaraan: " . ($l->kendaraan ? $l->kendaraan->merk . ' - ' . $l->kendaraan->nopol : 'N/A') . "\n";
    echo "Tanggal: " . $l->tanggal->format('Y-m-d') . "\n";
    echo "Judul: " . substr($l->jumlah_laporan, 0, 50) . "...\n";
    echo "Saldo: Rp " . number_format($l->saldo, 0, ',', '.') . "\n";
    echo "Pengeluaran: Rp " . number_format($l->pengeluaran, 0, ',', '.') . "\n";
    echo "Lampiran: " . (is_array($l->lampiran) ? count($l->lampiran) . ' files' : '0 files') . "\n";
    echo "---\n";
}

echo "\n=== SERAH TERIMA BOOKING ===\n\n";
$serahBook = \App\Models\SerahTerimaBook::with(['rental.kendaraan'])
    ->latest()
    ->take(3)
    ->get();

foreach ($serahBook as $s) {
    echo "ID: " . $s->id . "\n";
    echo "Rental: " . ($s->rental ? $s->rental->no_rental : 'N/A') . "\n";
    echo "Kendaraan: " . ($s->rental && $s->rental->kendaraan ? $s->rental->kendaraan->merk . ' - ' . $s->rental->kendaraan->nopol : 'N/A') . "\n";
    echo "Tanggal: " . $s->tanggal->format('Y-m-d') . "\n";
    echo "File Masuk: " . ($s->file_masuk ? basename($s->file_masuk) : 'N/A') . "\n";
    echo "File Keluar: " . ($s->file_keluar ? basename($s->file_keluar) : 'N/A') . "\n";
    echo "---\n";
}

echo "\n=== SERAH TERIMA KONTRAK ===\n\n";
$serahKontrak = \App\Models\SerahTerimaKontrak::with(['rental.kendaraan', 'kontrak'])
    ->latest()
    ->take(3)
    ->get();

foreach ($serahKontrak as $k) {
    echo "ID: " . $k->id . "\n";
    echo "Kontrak: " . ($k->kontrak ? $k->kontrak->no_kontrak : 'N/A') . "\n";
    echo "Rental: " . ($k->rental ? $k->rental->no_rental : 'N/A') . "\n";
    echo "Kendaraan: " . ($k->rental && $k->rental->kendaraan ? $k->rental->kendaraan->merk . ' - ' . $k->rental->kendaraan->nopol : 'N/A') . "\n";
    echo "Tanggal: " . $k->tanggal->format('Y-m-d') . "\n";
    echo "File Masuk: " . ($k->file_masuk ? basename($k->file_masuk) : 'N/A') . "\n";
    echo "File Keluar: " . ($k->file_keluar ? basename($k->file_keluar) : 'N/A') . "\n";
    echo "---\n";
}

echo "\n=== TOTAL COUNTS ===\n";
echo "Laporan Bookings: " . \App\Models\LaporanBooking::count() . "\n";
echo "Serah Terima Booking: " . \App\Models\SerahTerimaBook::count() . "\n";
echo "Serah Terima Kontrak: " . \App\Models\SerahTerimaKontrak::count() . "\n";
