<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PajakKendaraan;
use Carbon\Carbon;

class PajakKendaraanSeeder extends Seeder
{
    public function run(): void
    {
        $jenisPajak = ['Pajak Tahunan', 'Pajak 5 Tahunan', 'STNK', 'BPKB', 'BBN-KB'];
        $keterangan = [
            'Pajak hampir jatuh tempo',
            'Segera lakukan pembayaran',
            'Sudah melewati jatuh tempo',
            'Pembayaran berhasil',
            'Perlu segera diperpanjang',
            'Menunggu verifikasi',
            'Dalam proses pembayaran',
        ];

        $namaPemilik = ['PT Maju Jaya', 'PT Sejahtera', 'CV Berkah', 'Yayasan Amanah', 'PT Global'];
        $namaBank = ['BCA', 'Mandiri', 'BRI', 'BNI', 'CIMB Niaga'];
        $statusAktif = ['aktif', 'nonaktif', 'expired'];
        $persetujuanStatus = ['Disetujui', 'Pending', 'Ditolak', null];

        $year = 2026;

        for ($i = 1; $i <= 50; $i++) {
            $sudahBayar = ($i % 3 === 0);
            $isApproved = ($i % 2 === 0); // 50% disetujui
            
            // Jatuh tempo: random di 2026-2027
            $jatuhTempo = Carbon::create($year, rand(1, 12), rand(1, 28));
            
            // Tanggal buat: 1-2 minggu sebelum jatuh tempo
            $tanggalBuat = (clone $jatuhTempo)->subDays(rand(7, 14));
            
            // Tanggal bayar: tersebar merata di Jan-Des 2026 untuk yang sudah bayar
            if ($sudahBayar) {
                $month = (($i - 1) % 12) + 1;
                $day = rand(1, Carbon::create($year, $month, 1)->daysInMonth);
                $tanggalBayar = Carbon::create($year, $month, $day)
                    ->setTime(rand(8, 17), rand(0, 59), rand(0, 59));
                $tanggalApproval = $tanggalBayar->copy()->addHours(rand(1, 3));
            } else {
                $tanggalBayar = null;
                $tanggalApproval = null;
            }

            // Status aktif: aktif jika sudah bayar dan belum jatuh tempo
            if ($sudahBayar && $jatuhTempo->isFuture()) {
                $statusAktifValue = 'aktif';
            } elseif ($jatuhTempo->isPast()) {
                $statusAktifValue = 'expired';
            } else {
                $statusAktifValue = 'nonaktif';
            }

            PajakKendaraan::create([
                'purchase_order_id' => null, // Will be linked after PO seeder runs
                'kendaraan_id'      => (($i - 1) % 50) + 1,
                'jenis_pajak'       => $jenisPajak[($i - 1) % count($jenisPajak)],
                'nominal'           => rand(5, 60) * 100000,
                'jatuh_tempo'       => $jatuhTempo,
                'tanggal_bayar'     => $tanggalBayar,
                'tanggal_buat'      => $tanggalBuat,
                'status'            => $sudahBayar ? 'sudah_bayar' : 'belum_bayar',
                'status_aktif'      => $statusAktifValue,
                'keterangan'        => $keterangan[($i - 1) % count($keterangan)],
                'bukti'             => null,
                'nama_pemilik'      => $namaPemilik[($i - 1) % count($namaPemilik)],
                'nama_bank'         => $sudahBayar ? $namaBank[($i - 1) % count($namaBank)] : null,
                'no_rekening'       => $sudahBayar ? '1234567' . str_pad($i, 3, '0', STR_PAD_LEFT) : null,
                'pembayaran_id'     => null, // Will be linked after Pembayaran seeder runs
                'persetujuan'       => $isApproved && $sudahBayar ? 'Disetujui' : ($sudahBayar ? null : 'Pending'),
                'tanggal_approval'  => $isApproved && $sudahBayar ? $tanggalApproval : null,
                'created_at'        => $tanggalBuat,
                'updated_at'        => $tanggalBayar ?? $tanggalBuat,
            ]);
        }
    }
}
