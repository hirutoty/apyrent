<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AsuransiKendaraan;
use Carbon\Carbon;

class AsuransiKendaraanSeeder extends Seeder
{
    public function run(): void
    {
        $durasiOptions = [3, 6, 12, 24];
        $namaRekening = ['PT Maju Jaya', 'PT Sejahtera', 'CV Berkah', 'Yayasan Amanah', 'PT Global'];
        $namaBank = ['BCA', 'Mandiri', 'BRI', 'BNI', 'CIMB Niaga'];
        $persetujuanStatus = ['Disetujui', 'Pending', 'Ditolak', null];

        for ($i = 1; $i <= 50; $i++) {
            $durasi      = $durasiOptions[($i - 1) % count($durasiOptions)];
            $tglMulai    = Carbon::now()->subMonths(rand(0, 20));
            $tglBerakhir = (clone $tglMulai)->addMonths($durasi);
            $sudahBayar  = ($i % 3 === 0); // 33% sudah bayar
            $isApproved  = ($i % 2 === 0); // 50% disetujui
            
            // Tanggal buat: 1-2 minggu sebelum tgl_mulai
            $tanggalBuat = (clone $tglMulai)->subDays(rand(7, 14));
            
            // Status aktif: berdasarkan apakah sudah bayar dan belum expired
            if ($sudahBayar && $tglBerakhir->isFuture()) {
                $statusKendaraan = 'aktif';
            } else {
                $statusKendaraan = 'expired';
            }

            // Tanggal bayar: random antara tgl_mulai dan sekarang untuk yang sudah bayar
            if ($sudahBayar) {
                $tanggalBayar = $tglMulai->copy()->addDays(rand(1, 10));
                $tanggalApproval = $tanggalBayar->copy()->addHours(rand(1, 3));
            } else {
                $tanggalBayar = null;
                $tanggalApproval = null;
            }

            AsuransiKendaraan::create([
                'purchase_order_id' => null, // Will be linked after PO seeder runs
                'kendaraan_id'      => (($i - 1) % 50) + 1,
                'asuransi_id'       => (($i - 1) % 3) + 1,
                'jenis_asuransi_id' => (($i - 1) % 3) + 1,
                'status_aktif'      => $statusKendaraan, // Model uses status_aktif
                'tgl_mulai'         => $tglMulai,
                'tgl_berakhir'      => $tglBerakhir,
                'durasi_bulan'      => $durasi,
                'biaya'             => rand(5, 50) * 500000,
                'bukti_bayar'       => null,
                'tanggal_bayar'     => $tanggalBayar,
                'tanggal_buat'      => $tanggalBuat,
                'pembayaran_id'     => null, // Will be linked after Pembayaran seeder runs
                'persetujuan'       => $isApproved && $sudahBayar ? 'Disetujui' : ($sudahBayar ? null : 'Pending'),
                'tanggal_approval'  => $isApproved && $sudahBayar ? $tanggalApproval : null,
                'nama_rekening'     => $namaRekening[($i - 1) % count($namaRekening)],
                'nama_bank'         => $sudahBayar ? $namaBank[($i - 1) % count($namaBank)] : null,
                'no_rekening'       => $sudahBayar ? '8888888' . str_pad($i, 3, '0', STR_PAD_LEFT) : null,
                'created_at'        => $tanggalBuat,
                'updated_at'        => $tanggalBayar ?? $tanggalBuat,
            ]);
        }
    }
}
