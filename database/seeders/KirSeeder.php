<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kir;
use Carbon\Carbon;

class KirSeeder extends Seeder
{
    public function run(): void
    {
        $namaRekening = ['PT Maju Jaya', 'PT Sejahtera', 'CV Berkah', 'Yayasan Amanah', 'PT Global'];
        $namaBank = ['BCA', 'Mandiri', 'BRI', 'BNI', 'CIMB Niaga'];
        $statusUji = ['uji berkala', 'uji pertama']; // ✅ Only 2 valid enum values
        $persetujuanStatus = ['Disetujui', 'Pending', 'Ditolak', null];

        for ($i = 1; $i <= 50; $i++) {
            $masaBerlaku = Carbon::now()->addDays(rand(-60, 730));
            $sudahBayar = ($i % 3 === 0); // 33% sudah bayar
            $isApproved = ($i % 2 === 0); // 50% disetujui
            
            // Tanggal buat: 2-4 minggu sebelum masa berlaku
            $tanggalBuat = (clone $masaBerlaku)->subDays(rand(14, 28));
            
            // Status aktif: berdasarkan masa berlaku
            if ($masaBerlaku->isFuture()) {
                $statusAktif = 'aktif';
            } elseif ($masaBerlaku->isPast()) {
                $statusAktif = 'expired';
            } else {
                $statusAktif = 'nonaktif';
            }

            // Tanggal bayar: random antara tanggal_buat dan sekarang untuk yang sudah bayar
            if ($sudahBayar) {
                $tanggalBayar = $tanggalBuat->copy()->addDays(rand(1, 7));
                $tanggalApproval = $tanggalBayar->copy()->addHours(rand(1, 3));
                $status = 'Disetujui';
            } else {
                $tanggalBayar = null;
                $tanggalApproval = null;
                $status = 'Pending';
            }

            Kir::create([
                'purchase_order_id' => null, // Will be linked after PO seeder runs
                'kendaraan_id'      => (($i - 1) % 50) + 1,
                'no_ktp'            => '317' . str_pad($i, 13, '0', STR_PAD_LEFT),
                'nama_ktp'          => 'Pemilik Kendaraan ' . $i,
                'lokasi_uji'        => 'UPTD PKB Dinas Perhubungan',
                'penguji'           => $sudahBayar ? 'Penguji ' . (($i % 5) + 1) : null,
                'status_uji'        => $statusUji[$i % count($statusUji)],
                'no_uji'            => 'KIR-' . date('Y') . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'masa_berlaku'      => $masaBerlaku,
                'biaya'             => rand(1, 10) * 50000,
                'image'             => null,
                'tanggal_bayar'     => $tanggalBayar,
                'tanggal_buat'      => $tanggalBuat,
                'pembayaran_id'     => null, // Will be linked after Pembayaran seeder runs
                'persetujuan'       => $isApproved && $sudahBayar ? 'Disetujui' : ($sudahBayar ? null : 'Pending'),
                'status'            => $status,
                'status_aktif'      => $statusAktif,
                'tanggal_approval'  => $isApproved && $sudahBayar ? $tanggalApproval : null,
                'nama_bank'         => $sudahBayar ? $namaBank[($i - 1) % count($namaBank)] : null,
                'no_rekening'       => $sudahBayar ? '9999999' . str_pad($i, 3, '0', STR_PAD_LEFT) : null,
                'nama_rekening'     => $namaRekening[($i - 1) % count($namaRekening)],
                'created_at'        => $tanggalBuat,
                'updated_at'        => $tanggalBayar ?? $tanggalBuat,
            ]);
        }
    }
}
