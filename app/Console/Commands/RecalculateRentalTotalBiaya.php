<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Rental;
use Illuminate\Support\Facades\DB;

class RecalculateRentalTotalBiaya extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rental:recalculate-total-biaya {--dry-run : Jalankan tanpa update database}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate total_biaya untuk semua rental berdasarkan biaya_dasar + biaya_driver + PPN - PPH';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        
        $this->info('================================================');
        $this->info('  RECALCULATE RENTAL BIAYA_DASAR & TOTAL_BIAYA');
        $this->info('================================================');
        
        if ($isDryRun) {
            $this->warn('MODE: DRY RUN (tidak akan update database)');
        } else {
            $this->warn('MODE: LIVE UPDATE (akan update database)');
        }
        
        $this->newLine();
        
        // Ambil semua rental
        $rentals = Rental::with(['booking', 'sopir'])->get();
        
        $this->info("Total rental ditemukan: " . $rentals->count());
        $this->newLine();
        
        $updated = 0;
        $skipped = 0;
        $errors = 0;
        
        $bar = $this->output->createProgressBar($rentals->count());
        $bar->start();
        
        foreach ($rentals as $rental) {
            try {
                // ✅ STEP 1: Recalculate biaya_dasar dari biaya_perkendaraan × durasi
                $biayaPerkendaraan = $rental->biaya_perkendaraan ?? 0;
                
                // Hitung durasi
                $durasi = 0;
                if ($rental->durasi_hari) {
                    $durasi = $rental->durasi_hari;
                } elseif ($rental->durasi_bulan) {
                    $durasi = $rental->durasi_bulan;
                } elseif ($rental->durasi_tahun) {
                    $durasi = $rental->durasi_tahun;
                }
                
                $biayaDasarBaru = $biayaPerkendaraan * $durasi;
                $biayaDasarLama = $rental->biaya_dasar;
                
                // ✅ STEP 2: Hitung biaya driver yang masuk ke total
                $biayaDriver = $this->calculateDriverCost($rental);
                
                // ✅ STEP 3: Hitung subtotal sebelum pajak (gunakan biaya_dasar BARU)
                $subtotal = $biayaDasarBaru + $biayaDriver;
                
                // ✅ STEP 4: Hitung PPN (ditambahkan)
                $ppnPct = floatval($rental->ppn ?? 0);
                $ppnNominal = round($subtotal * $ppnPct / 100);
                
                // ✅ STEP 5: Hitung PPH (dikurangi dari subtotal + PPN)
                $pphPct = floatval($rental->pph ?? 0);
                $afterPpn = $subtotal + $ppnNominal;
                $pphNominal = round($afterPpn * $pphPct / 100);
                
                // ✅ STEP 6: Total akhir
                $totalBiayaBaru = $afterPpn - $pphNominal;
                $totalBiayaLama = $rental->total_biaya;
                
                // Cek apakah ada perbedaan (biaya_dasar ATAU total_biaya)
                $needsUpdate = ($biayaDasarBaru != $biayaDasarLama) || ($totalBiayaBaru != $totalBiayaLama);
                
                if ($needsUpdate) {
                    if (!$isDryRun) {
                        // Update ke database (biaya_dasar DAN total_biaya)
                        DB::table('rentals')
                            ->where('id', $rental->id)
                            ->update([
                                'biaya_dasar' => $biayaDasarBaru,
                                'total_biaya' => $totalBiayaBaru
                            ]);
                    }
                    
                    $updated++;
                    
                    // Log perubahan untuk review
                    $this->newLine();
                    $this->line("┌─ Rental ID: {$rental->id} ({$rental->no_rental})");
                    $this->line("│  Biaya Per Kendaraan: Rp " . number_format($biayaPerkendaraan, 0, ',', '.'));
                    $this->line("│  Durasi: {$durasi} periode");
                    
                    if ($biayaDasarBaru != $biayaDasarLama) {
                        $this->comment("│  → Biaya Dasar LAMA: Rp " . number_format($biayaDasarLama, 0, ',', '.'));
                        $this->info("│  → Biaya Dasar BARU: Rp " . number_format($biayaDasarBaru, 0, ',', '.'));
                    } else {
                        $this->line("│  Biaya Dasar: Rp " . number_format($biayaDasarBaru, 0, ',', '.'));
                    }
                    
                    $this->line("│  Biaya Driver: Rp " . number_format($biayaDriver, 0, ',', '.'));
                    $this->line("│  PPN ({$ppnPct}%): Rp " . number_format($ppnNominal, 0, ',', '.'));
                    $this->line("│  PPH ({$pphPct}%): Rp " . number_format($pphNominal, 0, ',', '.'));
                    
                    if ($totalBiayaBaru != $totalBiayaLama) {
                        $this->comment("│  → Total LAMA: Rp " . number_format($totalBiayaLama, 0, ',', '.'));
                        $this->info("│  → Total BARU: Rp " . number_format($totalBiayaBaru, 0, ',', '.'));
                        $this->line("│  → Selisih: Rp " . number_format($totalBiayaBaru - $totalBiayaLama, 0, ',', '.'));
                    } else {
                        $this->line("│  Total Biaya: Rp " . number_format($totalBiayaBaru, 0, ',', '.'));
                    }
                    
                    $this->info("└─ " . ($isDryRun ? "AKAN DIUPDATE" : "✓ UPDATED"));
                    $this->newLine();
                } else {
                    $skipped++;
                }
                
            } catch (\Exception $e) {
                $errors++;
                $this->newLine();
                $this->error("✗ Error pada Rental ID {$rental->id}: " . $e->getMessage());
                $this->newLine();
            }
            
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine(2);
        
        // Summary
        $this->info('================================================');
        $this->info('  SUMMARY');
        $this->info('================================================');
        $this->line("Total Rental: " . $rentals->count());
        $this->info("✓ Updated: {$updated}");
        $this->comment("→ Skipped (sudah benar): {$skipped}");
        
        if ($errors > 0) {
            $this->error("✗ Errors: {$errors}");
        }
        
        $this->newLine();
        
        if ($isDryRun) {
            $this->warn('Ini adalah DRY RUN. Tidak ada data yang diubah.');
            $this->info('Jalankan tanpa --dry-run untuk apply perubahan:');
            $this->comment('php artisan rental:recalculate-total-biaya');
        } else {
            $this->info('✓ Recalculation selesai!');
        }
        
        return 0;
    }
    
    /**
     * Calculate biaya driver yang masuk ke total rental
     * 
     * @param Rental $rental
     * @return int
     */
    private function calculateDriverCost($rental)
    {
        // Jika tidak ada sopir, return 0
        if ($rental->status_kunci !== 'dengan_sopir') {
            return 0;
        }
        
        // Check status_pembookingan untuk menentukan komponen biaya driver
        $statusPembookingan = $rental->status_pembookingan ?? 'include';
        
        if ($statusPembookingan === 'include') {
            // INCLUDE: Semua biaya masuk (7 komponen)
            return ($rental->tarif_sopir ?? 0) + 
                   ($rental->harga_zona ?? 0) + 
                   ($rental->akomodasi ?? 0) + 
                   ($rental->biaya_bensin ?? 0) + 
                   ($rental->biaya_toll ?? 0) + 
                   ($rental->biaya_parkir ?? 0) + 
                   ($rental->uang_makan ?? 0);
        } else {
            // EXCLUDE (atau null/default): Hanya zona masuk
            return ($rental->harga_zona ?? 0);
        }
    }
}
