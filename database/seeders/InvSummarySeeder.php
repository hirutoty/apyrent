<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InvSummarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // Sample 1: Perusahaan - Partial Payment
        DB::table('inv_summaries')->insert([
            'penawaran_id' => null, // Set null jika belum ada data penawaran
            'kontrak_id' => null,   // Set null jika belum ada data kontrak
            'invoice_id' => null,   // Set null jika belum ada data invoice
            'type' => 'perusahaan',
            'total_amount' => 15000000.00,
            'paid_amount' => 7500000.00,
            'remaining_amount' => 7500000.00,
            'payment_status' => 'partial',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Sample 2: Perorangan - Lunas
        DB::table('inv_summaries')->insert([
            'penawaran_id' => null, // Set null jika belum ada data penawaran
            'kontrak_id' => null,   // Set null jika belum ada data kontrak
            'invoice_id' => null,   // Set null jika belum ada data invoice
            'type' => 'perorangan',
            'total_amount' => 8500000.00,
            'paid_amount' => 8500000.00,
            'remaining_amount' => 0.00,
            'payment_status' => 'lunas',
            'created_at' => $now->subDays(5),
            'updated_at' => $now->subDays(2),
        ]);

        $this->command->info('✓ 2 sample inv_summaries records created successfully!');
    }
}
