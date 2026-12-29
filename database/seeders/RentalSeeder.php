<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rental;
use App\Models\Kendaraan;
use App\Models\Pelanggan;
use Carbon\Carbon;

class RentalSeeder extends Seeder
{
    public function run(): void
    {
        $year      = 2026;
        $startDate = Carbon::create($year, 1, 1);
        $endDate   = Carbon::create($year, 12, 30);

        $kendaraanIds  = Kendaraan::pluck('id')->toArray();
        $pelangganIds  = Pelanggan::pluck('id')->toArray();
        $userId        = \App\Models\User::first()?->id ?? 1;

        if (empty($kendaraanIds) || empty($pelangganIds)) {
            $this->command->error('Kendaraan atau Pelanggan belum ada. Jalankan seeder kendaraan/pelanggan dulu.');
            return;
        }

        $statusPool = ['Pending', 'booking', 'aktif', 'selesai', 'batal'];
        $statusWeight = [
            'Pending'  => 10,
            'booking'  => 15,
            'aktif'    => 10,
            'selesai'  => 55,
            'batal'    => 10,
        ];

        $statusPembayaranMap = [
            'Pending'  => 'belum_bayar',
            'booking'  => 'dp',
            'aktif'    => 'dp',
            'selesai'  => 'lunas',
            'batal'    => 'belum_bayar',
        ];

        $tujuanList = [
            'Perjalanan Dinas', 'Wisata Keluarga', 'Pernikahan', 'Acara Perusahaan',
            'Antar Jemput Bandara', 'Tour Kota', 'Kunjungan Bisnis', 'Mudik Lebaran',
        ];

        $driverList = [
            'Budi Santoso', 'Agus Wijaya', 'Eko Prasetyo', 'Hendra Kurniawan',
            'Rudi Hermawan', null, null, null,
        ];

        $metodePembayaran = ['tunai', 'transfer'];
        $tipeRental = ['harian', 'bulanan', 'tahunan'];
        $namaBank = ['BCA', 'Mandiri', 'BRI', 'BNI', 'CIMB Niaga'];

        $count   = 0;
        $current = $startDate->copy();
        $rentalCounter = 1;

        while ($current->lte($endDate)) {
            // 3–7 rental per minggu
            if ($current->dayOfWeek === Carbon::MONDAY) {
                $jumlah = rand(3, 7);

                for ($i = 0; $i < $jumlah; $i++) {
                    $hariOffset   = rand(0, 6);
                    $tglMulai     = $current->copy()->addDays($hariOffset);
                    if ($tglMulai->gt($endDate)) break;

                    // Random tipe rental
                    $tipeRentalValue = $tipeRental[array_rand($tipeRental)];
                    
                    // Set durasi berdasarkan tipe
                    if ($tipeRentalValue === 'harian') {
                        $durasiHari = rand(1, 7);
                        $durasiBulan = 0;
                        $durasiTahun = 0;
                        $tglSelesai = $tglMulai->copy()->addDays($durasiHari);
                    } elseif ($tipeRentalValue === 'bulanan') {
                        $durasiHari = 0;
                        $durasiBulan = rand(1, 6);
                        $durasiTahun = 0;
                        $tglSelesai = $tglMulai->copy()->addMonths($durasiBulan);
                    } else { // tahunan
                        $durasiHari = 0;
                        $durasiBulan = 0;
                        $durasiTahun = rand(1, 2);
                        $tglSelesai = $tglMulai->copy()->addYears($durasiTahun);
                    }

                    // Biaya per kendaraan berdasarkan tipe
                    if ($tipeRentalValue === 'harian') {
                        $biayaPerkendaraan = rand(200000, 800000);
                        $biayaDasar = $biayaPerkendaraan * $durasiHari;
                    } elseif ($tipeRentalValue === 'bulanan') {
                        $biayaPerkendaraan = rand(5000000, 15000000);
                        $biayaDasar = $biayaPerkendaraan * $durasiBulan;
                    } else { // tahunan
                        $biayaPerkendaraan = rand(50000000, 120000000);
                        $biayaDasar = $biayaPerkendaraan * $durasiTahun;
                    }

                    $biayaTambahan = rand(0, 1) ? rand(50000, 300000) : 0;
                    $subtotal = $biayaDasar + $biayaTambahan;

                    // PPN dan PPH (dalam persentase)
                    $ppnPersen = rand(0, 1) ? 11 : 0; // 11% atau 0%
                    $pphPersen = rand(0, 1) ? 2 : 0;  // 2% atau 0%

                    // Hitung total dengan PPN dan PPH
                    $ppnNominal = round($subtotal * $ppnPersen / 100);
                    $afterPpn = $subtotal + $ppnNominal;
                    $pphNominal = round($afterPpn * $pphPersen / 100);
                    $totalBiaya = $afterPpn - $pphNominal;

                    $status = $this->weightedRandom($statusWeight);
                    $statusPembayaran = $statusPembayaranMap[$status];

                    $driver = $driverList[array_rand($driverList)];
                    $biayaDriver = $driver ? rand(100000, 300000) * max($durasiHari, 1) : 0;
                    $totalBiaya += $biayaDriver;

                    $nominalDp = in_array($status, ['booking', 'aktif']) ? intval($totalBiaya * 0.3) : 0;
                    $nominalPelunasan = ($status === 'selesai') ? ($totalBiaya - $nominalDp) : 0;

                    // No rental: format RNT-YYYY-XXXX
                    $noRental = 'RNT-' . $year . '-' . str_pad($rentalCounter, 4, '0', STR_PAD_LEFT);

                    Rental::create([
                        'no_rental'            => $noRental,
                        'user_id'              => $userId,
                        'kendaraan_id'         => $kendaraanIds[array_rand($kendaraanIds)],
                        'pelanggan_id'         => $pelangganIds[array_rand($pelangganIds)], // ✅ Fixed: pelanggan_id
                        'tanggal_mulai'        => $tglMulai->toDateString(),
                        'tanggal_selesai'      => $tglSelesai->toDateString(),
                        'tujuan'               => $tujuanList[array_rand($tujuanList)],
                        'tujuan_perjalanan'    => null,
                        'alamat_pengantaran'   => null,
                        'alamat_penjemputan'   => null,
                        'durasi_hari'          => $durasiHari,
                        'durasi_jam'           => 0,
                        'durasi_bulan'         => $durasiBulan,
                        'durasi_tahun'         => $durasiTahun,
                        'tipe_rental'          => $tipeRentalValue,
                        'biaya_perkendaraan'   => $biayaPerkendaraan,
                        'biaya_dasar'          => $biayaDasar,
                        'biaya_tambahan_total' => $biayaTambahan,
                        'subtotal'             => $subtotal,
                        'total_biaya'          => $totalBiaya,
                        'ppn'                  => $ppnPersen,
                        'pph'                  => $pphPersen,
                        'nama_bank_ppn'        => $ppnPersen > 0 ? $namaBank[array_rand($namaBank)] : null,
                        'no_rekening_ppn'      => $ppnPersen > 0 ? '7777777' . str_pad($count, 3, '0', STR_PAD_LEFT) : null,
                        'nama_pemilik_ppn'     => $ppnPersen > 0 ? 'PT Rental Mobil Sejahtera' : null,
                        'metode_pembayaran'    => $metodePembayaran[array_rand($metodePembayaran)],
                        'jenis_pembayaran'     => in_array($status, ['booking', 'aktif']) ? 'dp' : 'lunas',
                        'nominal_dp'           => $nominalDp,
                        'nominal_pelunasan'    => $nominalPelunasan,
                        'nama_driver'          => $driver,
                        'kontak_driver'        => $driver ? '08' . rand(100000000, 999999999) : null,
                        'biaya_driver'         => $biayaDriver,
                        'bukti_lunas'          => null,
                        'bukti_dp'             => null,
                        'bukti_pelunasan'      => null,
                        'kelayakan'            => 'layak',
                        'invoice'              => null,
                        'status_pembayaran'    => $statusPembayaran,
                        'status'               => $status,
                        'status_kunci'         => 'lepas_kunci', // ✅ Valid enum: lepas_kunci | dengan_sopir
                        'sopir_id'             => null,
                        'status_sopir'         => 'belum', // ✅ Valid enum: lunas | belum
                        'status_pembookingan'  => null, // ✅ Nullable field
                        'biaya_sopir_aktif'    => 0,
                        'zona'                 => null,
                        'harga_zona'           => 0,
                        'biaya_bensin'         => 0,
                        'biaya_toll'           => 0,
                        'biaya_parkir'         => 0,
                        'uang_makan'           => 0,
                        'total_biaya_sopir'    => 0,
                        'tarif_sopir'          => 0,
                        'lampiran_sopir'       => null,
                        'tf_sopir'             => 0,
                        'bukti_tf_sopir'       => null,
                        'harga_akomodasi'      => 0,
                    ]);

                    $count++;
                    $rentalCounter++;
                }
            }

            $current->addDay();
        }

        $this->command->info("Seeder selesai: {$count} rental dibuat dari 1 Jan – 30 Des {$year}.");
    }

    private function weightedRandom(array $weights): string
    {
        $total      = array_sum($weights);
        $rand       = rand(1, $total);
        $cumulative = 0;

        foreach ($weights as $item => $weight) {
            $cumulative += $weight;
            if ($rand <= $cumulative) return $item;
        }

        return array_key_first($weights);
    }
}
