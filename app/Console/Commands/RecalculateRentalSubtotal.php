<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Rental;

class RecalculateRentalSubtotal extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rental:recalculate-subtotal';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate subtotal untuk semua rental yang belum punya subtotal';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Memulai recalculate subtotal rental...');
        
        // Ambil semua rental yang subtotal-nya null atau 0
        $rentals = Rental::whereNull('subtotal')
            ->orWhere('subtotal', 0)
            ->get();
        
        if ($rentals->isEmpty()) {
            $this->info('✅ Semua rental sudah memiliki subtotal yang valid.');
            return 0;
        }
        
        $this->info("📊 Ditemukan {$rentals->count()} rental yang perlu di-recalculate.");
        
        $bar = $this->output->createProgressBar($rentals->count());
        $bar->start();
        
        $success = 0;
        $failed = 0;
        
        foreach ($rentals as $rental) {
            try {
                // Calculate subtotal (biaya murni sebelum PPN/PPH)
                $rental->subtotal = $rental->calculateSubtotal();
                $rental->save();
                
                $success++;
            } catch (\Exception $e) {
                $this->error("\n❌ Gagal update rental ID {$rental->id}: {$e->getMessage()}");
                $failed++;
            }
            
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine(2);
        
        $this->info("✅ Selesai!");
        $this->info("   - Berhasil: {$success}");
        if ($failed > 0) {
            $this->error("   - Gagal: {$failed}");
        }
        
        return 0;
    }
}
