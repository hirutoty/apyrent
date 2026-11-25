<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DebugSummaryCommand extends Command
{
    protected $signature = 'debug:summary {kontrak_id}';
    protected $description = 'Debug summary data untuk kontrak tertentu';

    public function handle()
    {
        $kontrakId = $this->argument('kontrak_id');
        
        $this->info("🔍 Debug Summary untuk Kontrak ID: {$kontrakId}");
        $this->line("─────────────────────────────────────────");
        
        $summaries = DB::table('inv_summaries')
            ->where('kontrak_id', $kontrakId)
            ->get(['id', 'invoice_id', 'total_amount', 'payment_status']);
        
        if ($summaries->isEmpty()) {
            $this->error("❌ Tidak ada data summary untuk kontrak_id {$kontrakId}");
            return 1;
        }
        
        $total = $summaries->sum('total_amount');
        
        $this->table(
            ['ID', 'Invoice ID', 'Total Amount', 'Payment Status'],
            $summaries->map(fn($s) => [
                $s->id,
                $s->invoice_id,
                number_format($s->total_amount, 0, ',', '.'),
                $s->payment_status
            ])
        );
        
        $this->line("─────────────────────────────────────────");
        $this->info("📊 TOTAL SUM: Rp " . number_format($total, 0, ',', '.'));
        
        // Cek invoice asli
        $this->line("\n🔍 Data Invoice Asli:");
        $invoices = DB::table('inv_invoices')
            ->whereIn('id', $summaries->pluck('invoice_id'))
            ->get(['id', 'no_invoice', 'total']);
        
        $this->table(
            ['ID', 'No Invoice', 'Total'],
            $invoices->map(fn($i) => [
                $i->id,
                $i->no_invoice,
                number_format($i->total, 0, ',', '.')
            ])
        );
        
        $invoiceTotal = $invoices->sum('total');
        $this->info("📊 TOTAL INVOICE: Rp " . number_format($invoiceTotal, 0, ',', '.'));
        
        if ($total != $invoiceTotal) {
            $this->error("❌ MISMATCH! Summary total ({$total}) ≠ Invoice total ({$invoiceTotal})");
            $this->warn("💡 Jalankan: /admin/fix-summary-total/[customer] untuk fix");
        } else {
            $this->info("✅ Data konsisten!");
        }
        
        return 0;
    }
}
