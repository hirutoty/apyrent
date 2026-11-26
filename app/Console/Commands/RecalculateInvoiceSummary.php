<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\InvSummary;

class RecalculateInvoiceSummary extends Command
{
    protected $signature = 'invoice:recalculate-summary';
    protected $description = 'Recalculate inv_summaries dari invoice dan payments terbaru';

    public function handle()
    {
        $this->info('Recalculating invoice summaries...');

        $invoices = Invoice::with(['periodes', 'payments'])->get();
        $bar = $this->output->createProgressBar($invoices->count());
        $bar->start();

        foreach ($invoices as $invoice) {
            // Hitung total dari invoice (dengan PPN)
            $totalAmount = (float) $invoice->total;

            // Hitung total yang sudah dibayar (status Verified)
            $paidAmount = $invoice->payments()
                ->where('status', 'Verified')
                ->sum('amount');

            // Hitung sisa
            $remainingAmount = max(0, $totalAmount - (float) $paidAmount);

            // Tentukan payment status
            if ($remainingAmount <= 0 && $totalAmount > 0) {
                $paymentStatus = 'paid';
            } elseif ($paidAmount > 0) {
                $paymentStatus = 'partial';
            } else {
                $paymentStatus = 'unpaid';
            }

            // Hitung jumlah periode
            $periodeCount = max(1, $invoice->periodes->count());

            // Update atau create summary
            InvSummary::updateOrCreate(
                ['invoice_id' => $invoice->id],
                [
                    'penawaran_id'     => $invoice->penawaran_id,
                    'kontrak_id'       => $invoice->kontrak_id,
                    'type'             => $invoice->type,
                    'total_amount'     => $totalAmount,
                    'paid_amount'      => $paidAmount,
                    'remaining_amount' => $remainingAmount,
                    'payment_status'   => $paymentStatus,
                    'periode_count'    => $periodeCount,
                ]
            );

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('✓ Done! ' . $invoices->count() . ' invoice summaries recalculated.');

        return 0;
    }
}
