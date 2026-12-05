<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\InvSummary;

class RecalculateInvoicePeriodeCount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoice:recalculate-periode-count';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate periode_count in inv_summary based on actual invoice_periodes count';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Recalculating periode_count for all invoices...');
        
        $invoices = Invoice::with('periodes')->get();
        $updated = 0;
        $skipped = 0;

        foreach ($invoices as $invoice) {
            // Hitung periode dari relasi
            $periodeCount = $invoice->periodes->count();
            if ($periodeCount <= 0) $periodeCount = 1; // Default fallback

            // Update inv_summary
            $summary = InvSummary::where('invoice_id', $invoice->id)->first();
            
            if ($summary) {
                $oldCount = $summary->periode_count ?? 0;
                
                if ($oldCount != $periodeCount) {
                    $summary->update(['periode_count' => $periodeCount]);
                    $this->line("✅ Invoice #{$invoice->id} ({$invoice->invoice_no}): {$oldCount} → {$periodeCount} periode");
                    $updated++;
                } else {
                    $skipped++;
                }
            }
        }

        $this->info("\n✨ Done!");
        $this->info("📊 Updated: {$updated} invoices");
        $this->info("⏭️  Skipped: {$skipped} invoices (already correct)");

        return Command::SUCCESS;
    }
}
