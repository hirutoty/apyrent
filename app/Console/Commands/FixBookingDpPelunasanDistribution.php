<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use App\Models\Rental;

class FixBookingDpPelunasanDistribution extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:booking-dp-pelunasan
                            {--dry-run : Jalankan tanpa menyimpan perubahan (preview saja)}
                            {--force : Skip konfirmasi}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Distribusikan DP dan Pelunasan dari Booking ke Rentals untuk data lama';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        $isForce = $this->option('force');

        $this->info('=================================================');
        $this->info('Fix Booking DP & Pelunasan Distribution');
        $this->info('=================================================');
        $this->newLine();

        // Ambil semua booking yang punya DP atau Pelunasan > 0
        $bookingsWithDp = Booking::where('nominal_dp', '>', 0)->get();
        $bookingsWithPelunasan = Booking::where('nominal_pelunasan', '>', 0)->get();

        $totalBookingsWithDp = $bookingsWithDp->count();
        $totalBookingsWithPelunasan = $bookingsWithPelunasan->count();

        if ($totalBookingsWithDp == 0 && $totalBookingsWithPelunasan == 0) {
            $this->info('✅ Tidak ada booking dengan DP atau Pelunasan yang perlu didistribusikan.');
            return 0;
        }

        $this->info("📊 Data yang ditemukan:");
        $this->table(
            ['Type', 'Count'],
            [
                ['Booking dengan DP > 0', $totalBookingsWithDp],
                ['Booking dengan Pelunasan > 0', $totalBookingsWithPelunasan],
            ]
        );
        $this->newLine();

        if ($isDryRun) {
            $this->warn('⚠️  DRY RUN MODE - Tidak ada data yang akan diubah');
        }

        if (!$isForce && !$isDryRun) {
            if (!$this->confirm('Lanjutkan proses distribusi?', true)) {
                $this->info('Dibatalkan.');
                return 0;
            }
        }

        $this->newLine();
        $dpProcessed = 0;
        $dpSkipped = 0;
        $pelunasanProcessed = 0;
        $pelunasanSkipped = 0;

        // ========================================
        // PROSES DP
        // ========================================
        if ($totalBookingsWithDp > 0) {
            $this->info('🔄 Memproses DP...');
            $progressBar = $this->output->createProgressBar($totalBookingsWithDp);
            $progressBar->start();

            foreach ($bookingsWithDp as $booking) {
                $rentals = Rental::where('no_rental', $booking->no_rental)->get();
                
                if ($rentals->isEmpty()) {
                    $dpSkipped++;
                    $progressBar->advance();
                    continue;
                }

                $dpBooking = $booking->nominal_dp;
                $jumlahRentals = $rentals->count();
                $dpPerRental = round($dpBooking / $jumlahRentals);

                // Preview
                if ($isDryRun) {
                    $this->newLine();
                    $this->line("  📌 Booking: {$booking->no_rental}");
                    $this->line("     DP Total: Rp " . number_format($dpBooking, 0, ',', '.'));
                    $this->line("     Rentals: {$jumlahRentals} kendaraan");
                    $this->line("     DP per rental: Rp " . number_format($dpPerRental, 0, ',', '.'));
                } else {
                    // Distribusikan ke rentals
                    foreach ($rentals as $rental) {
                        $rental->nominal_dp = $dpPerRental;
                        $rental->save();
                    }

                    // Reset booking DP ke 0
                    $booking->nominal_dp = 0;
                    $booking->save();
                }

                $dpProcessed++;
                $progressBar->advance();
            }

            $progressBar->finish();
            $this->newLine(2);
        }

        // ========================================
        // PROSES PELUNASAN
        // ========================================
        if ($totalBookingsWithPelunasan > 0) {
            $this->info('🔄 Memproses Pelunasan...');
            $progressBar = $this->output->createProgressBar($totalBookingsWithPelunasan);
            $progressBar->start();

            foreach ($bookingsWithPelunasan as $booking) {
                $rentals = Rental::where('no_rental', $booking->no_rental)->get();
                
                if ($rentals->isEmpty()) {
                    $pelunasanSkipped++;
                    $progressBar->advance();
                    continue;
                }

                $pelunasanBooking = $booking->nominal_pelunasan;
                $jumlahRentals = $rentals->count();
                
                // ✅ LOGIKA BARU: Hitung sisa tagihan per rental (dengan PPN dan PPH)
                $rentalSisaTagihan = [];
                $totalSisaTagihan = 0;
                
                foreach ($rentals as $rental) {
                    // Hitung total_biaya dengan PPN dan PPH (sama seperti di view dan Booking model)
                    $biayaSopir = 0;
                    if ($rental->status_kunci === 'dengan_sopir') {
                        if ($rental->status_pembookingan === 'include') {
                            $biayaSopir = $rental->total_biaya_sopir ?? 0;
                        } elseif ($rental->status_pembookingan === 'exclude') {
                            $biayaSopir = $rental->zona_harga ?? 0;
                        }
                    }
                    
                    $subtotal = ($rental->biaya_dasar ?? 0) + $biayaSopir;
                    $ppnPct = floatval($rental->ppn ?? 0);
                    $pphPct = floatval($rental->pph ?? 0);
                    
                    $ppnNominal = round($subtotal * $ppnPct / 100);
                    $afterPpn = $subtotal + $ppnNominal;
                    $pphNominal = round($afterPpn * $pphPct / 100);
                    
                    $totalBiayaFinal = $subtotal + $ppnNominal - $pphNominal;
                    
                    $sisaRental = max(0, $totalBiayaFinal - ($rental->nominal_dp ?? 0) - ($rental->nominal_pelunasan ?? 0));
                    $rentalSisaTagihan[$rental->id] = $sisaRental;
                    $totalSisaTagihan += $sisaRental;
                }

                // Preview
                if ($isDryRun) {
                    $this->newLine();
                    $this->line("  📌 Booking: {$booking->no_rental}");
                    $this->line("     Pelunasan Total: Rp " . number_format($pelunasanBooking, 0, ',', '.'));
                    $this->line("     Rentals: {$jumlahRentals} kendaraan");
                    $this->line("     Total Sisa Tagihan: Rp " . number_format($totalSisaTagihan, 0, ',', '.'));
                    
                    if ($totalSisaTagihan > 0) {
                        foreach ($rentals as $rental) {
                            $sisaRental = $rentalSisaTagihan[$rental->id];
                            if ($sisaRental > 0) {
                                $proporsi = $sisaRental / $totalSisaTagihan;
                                $pelunasanUntukRental = round($pelunasanBooking * $proporsi);
                                $pelunasanUntukRental = min($pelunasanUntukRental, $sisaRental);
                                $this->line("       - Rental {$rental->id}: Sisa Rp " . number_format($sisaRental, 0, ',', '.') . " → Dapat Rp " . number_format($pelunasanUntukRental, 0, ',', '.'));
                            }
                        }
                    }
                } else {
                    if ($totalSisaTagihan > 0) {
                        // Distribusikan berdasarkan sisa tagihan
                        foreach ($rentals as $rental) {
                            $sisaRental = $rentalSisaTagihan[$rental->id];
                            
                            if ($sisaRental > 0) {
                                $proporsi = $sisaRental / $totalSisaTagihan;
                                $pelunasanUntukRental = round($pelunasanBooking * $proporsi);
                                $pelunasanUntukRental = min($pelunasanUntukRental, $sisaRental);
                                
                                $rental->nominal_pelunasan = ($rental->nominal_pelunasan ?? 0) + $pelunasanUntukRental;
                                $rental->save();
                            }
                        }
                    }

                    // Reset booking Pelunasan ke 0
                    $booking->nominal_pelunasan = 0;
                    $booking->save();
                }

                $pelunasanProcessed++;
                $progressBar->advance();
            }

            $progressBar->finish();
            $this->newLine(2);
        }

        // ========================================
        // SUMMARY
        // ========================================
        $this->info('=================================================');
        $this->info('✅ Proses Selesai!');
        $this->info('=================================================');
        $this->newLine();

        $this->table(
            ['Item', 'Processed', 'Skipped'],
            [
                ['DP Distribution', $dpProcessed, $dpSkipped],
                ['Pelunasan Distribution', $pelunasanProcessed, $pelunasanSkipped],
            ]
        );

        if ($isDryRun) {
            $this->newLine();
            $this->warn('⚠️  Ini adalah DRY RUN. Tidak ada data yang diubah.');
            $this->info('💡 Jalankan tanpa --dry-run untuk apply perubahan:');
            $this->line('   php artisan fix:booking-dp-pelunasan');
        } else {
            $this->newLine();
            $this->info('✅ Data berhasil diupdate!');
            $this->info('📝 DP dan Pelunasan telah didistribusikan ke rentals.');
            $this->info('📝 Booking DP/Pelunasan telah direset ke 0.');
        }

        return 0;
    }
}
