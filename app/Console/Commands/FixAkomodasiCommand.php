<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixAkomodasiCommand extends Command
{
    protected $signature = 'fix:akomodasi';
    protected $description = 'Fix harga_akomodasi and recalculate total_biaya_sopir';

    public function handle()
    {
        $updated = DB::table('rentals')
            ->whereIn('id', [9, 10])
            ->update([
                'harga_akomodasi' => 100000,
                'total_biaya_sopir' => 700000
            ]);

        $this->info("✅ Updated {$updated} rentals: harga_akomodasi=100000, total_biaya_sopir=700000");
        
        return 0;
    }
}
