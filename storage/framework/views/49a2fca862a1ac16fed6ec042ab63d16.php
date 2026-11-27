<!doctype html>
<!-- INVOICE RENTAL V2 - WITH DRIVER COSTS BREAKDOWN -->
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Invoice - INV-RENTAL-<?php echo e(str_pad($rental->id, 4, '0', STR_PAD_LEFT)); ?></title>
  <style>
    body {
      font-family: "Times New Roman", Times, serif;
      font-size: 10.5pt;
      color: #000;
      margin: 0;
      padding: 0;
    }
    
    @page { 
      margin: 18mm 30mm 12mm 30mm; 
    }
    
    .paper {
      /* Padding dihapus karena sudah ada di @page margin */
    }
    /* INFO TABLE */
    .info-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    .info-table td { padding: 1px 0; font-size: 9.5pt; vertical-align: top; }
    .info-table td.lbl { width: 140px; font-weight: bold; }
    .info-table td.sep { width: 10px; }

    /* MAIN INVOICE TABLE */
    .inv-table { 
      width: 100%; 
      border-collapse: collapse; 
      margin-top: 14px; 
      margin-bottom: 30px; 
      font-size: 9pt;
      border: 1px solid #000;
    }
    .inv-table th {
      border: 1px solid #000;
      padding: 12px 6px;
      text-align: center;
      
      font-weight: bold;
    }
    .inv-table td {
      border: 1px solid #000 !important;
      padding: 5px 6px;
      vertical-align: middle;
    }
    .inv-table td.c { text-align: center; }
    .inv-table td.r { text-align: right; }
    .inv-table td.l { text-align: left; }
    .inv-table tfoot td { 
      border: 1px solid #000 !important;
    }
    .inv-table tbody tr td {
      border: 1px solid #000 !important;
    }
    /* Min-height baris data supaya lebih panjang ke bawah */
    .inv-table tbody tr { min-height: 80px; }
    .inv-table tbody tr td { height: 80px; vertical-align: top; padding-top: 8px; }

    /* BANK INFO */
    .bank-info { margin-top: 20px; font-size: 9pt; line-height: 1.6; }

    /* PAYMENT NOTE */
    .pay-note { margin-top: 8px; margin-bottom: 12px; font-size: 8pt; line-height: 1.5; }

    /* SIGNATURE TABLE */
    .sign-wrapper { page-break-inside: avoid; margin-top: 12px; }
    .sign-table { width: 100%; border-collapse: collapse; }
    .sign-table td { width: 50%; text-align: center; vertical-align: top; padding: 0 10px; border: none; }
    .sign-table td.left { text-align: left; }
    .sign-spacer { height: 90px; text-align: center; }
    .sign-spacer.left { text-align: left; }
    .sign-spacer img { max-height: 66px; max-width: 150px; }
    .sign-line { border-top: 1px solid #000; padding-top: 3px; font-weight: bold; font-size: 9.5pt; margin-top: 4px; }
    .sign-pos { font-size: 9pt; margin-top: 2px; }

    /* FOOTER (group terpisah dari signature) */
    .footer-wrapper { page-break-inside: avoid; margin-top: 30px; }
    .footer-co { text-align: center; font-weight: bold; font-size: 9.5pt; color: #000080; }
    .footnote { margin-top: 4px; text-align: center; font-size: 7.5pt; line-height: 1.6; color: #000080; }

    @page { 
      margin: 18mm 30mm 12mm 30mm; 
    }
  </style>
</head>
<body>
<div class="paper">

  
  <?php
    $kendaraanMerk = $rental->kendaraan ? $rental->kendaraan->merk : '-';
    $kendaraanNopol = $rental->kendaraan ? $rental->kendaraan->nopol : '';
  ?>
  
  
  <div style="text-align:center; margin-bottom:20px; margin-top:0;">
    <div style="font-size:19.5pt; font-weight:bold; letter-spacing:10px; margin-top:8px; text-decoration:underline;">INVOICE</div>
    <div style="font-size:10pt; margin-top:4px; letter-spacing:2px;">No. <?php echo e(str_pad($rental->id, 4, '0', STR_PAD_LEFT)); ?>/Inv/APY/IX/<?php echo e(date('Y')); ?></div>
  </div>

  
  <table style="width:100%; border:none; margin-bottom:15px; font-size:9pt; line-height:1.7;" cellpadding="0" cellspacing="0">
    <tr>
      <td style="width:140px; border:none;">No. Order</td>
      <td style="width:10px; border:none;">:</td>
      <td style="border:none;">INV-RENTAL-<?php echo e(str_pad($rental->id, 4, '0', STR_PAD_LEFT)); ?></td>
    </tr>
    <tr>
      <td style="border:none;">Nama Customer</td>
      <td style="border:none;">:</td>
      <td style="border:none;"><strong style="font-size:13pt; text-transform:uppercase;"><?php echo e($rental->member->nama_pelanggan ?? '-'); ?></strong></td>
    </tr>
    <tr>
      <td style="border:none;">Alamat</td>
      <td style="border:none;">:</td>
      <td style="border:none;"><?php echo e($rental->member->alamat ?? '-'); ?></td>
    </tr>
    <tr>
      <td style="border:none;">Contact Person</td>
      <td style="border:none;">:</td>
      <td style="border:none;"><?php echo e($rental->member->kontak_pelanggan ?? '-'); ?></td>
    </tr>
    <tr>
      <td style="border:none;">Telephone</td>
      <td style="border:none;">:</td>
      <td style="border:none;"><?php echo e($rental->member->kontak_pelanggan ?? '-'); ?></td>
    </tr>
    <tr>
      <td style="border:none;">Kendaraan</td>
      <td style="border:none;">:</td>
      <td style="border:none;"><?php echo e($kendaraanMerk); ?> <?php echo e($kendaraanNopol); ?></td>
    </tr>
  </table>

  
  <?php
    $subTotal = 0;

    $durasi = null;
    $satuanLabel = '';
    $satuanSingkat = ''; // Untuk QTY column
    if ($rental->durasi_tahun)       { 
        $durasi = $rental->durasi_tahun;  
        $satuanLabel = 'Tahun'; 
        $satuanSingkat = 'Thn';
    }
    elseif ($rental->durasi_bulan)   { 
        $durasi = $rental->durasi_bulan;  
        $satuanLabel = 'Bulan'; 
        $satuanSingkat = 'Bln';
    }
    elseif ($rental->durasi_hari)    { 
        $durasi = $rental->durasi_hari;   
        $satuanLabel = 'Hari'; 
        $satuanSingkat = 'Hr';
    }

    $periodeMulai = $rental->tanggal_mulai
        ? \Carbon\Carbon::parse($rental->tanggal_mulai)->translatedFormat('d F Y')
        : '-';
    $periodeAkhir = $rental->tanggal_selesai
        ? \Carbon\Carbon::parse($rental->tanggal_selesai)->translatedFormat('d F Y')
        : '-';

    $satuanHeader = $durasi ? ('Car Rent / ' . $satuanLabel) : 'Car Rent/Day';

    // Baris item
    $items = [];

    // 1. Sewa kendaraan + biaya sopir (SEMUA DALAM 1 BARIS)
    // Ambil harga sesuai satuan durasi
    $hargaPerSatuan = 0; // Harga PER satuan (hari/bulan/tahun)
    if ($rental->durasi_bulan) {
        $hargaPerSatuan = (float) ($rental->kendaraan->harga_sewa_per_jam ?? 0); // Jam = Bulan (per kesepakatan)
    } elseif ($rental->durasi_hari) {
        $hargaPerSatuan = (float) ($rental->kendaraan->harga_sewa_per_hari ?? 0);
    } elseif ($rental->durasi_tahun) {
        $hargaBulan = (float) ($rental->kendaraan->harga_sewa_per_jam ?? 0);
        $hargaPerSatuan = $hargaBulan * 12; // Tahun = Bulan × 12
    }
    
    $biayaDasar   = (float) ($rental->biaya_dasar ?? 0);
    
    // Build remaks text dengan biaya sopir di bawahnya
    $remarksText = "Sewa Mobil {$kendaraanMerk}\nNopol {$kendaraanNopol}";
    
    // Build subtotal text dengan breakdown per biaya - MULAI DENGAN SEWA MOBIL
    $subtotalText = "Rp " . number_format($biayaDasar, 0, ',', '.');
    
    // Tambahkan biaya sopir ke remarks DAN subtotal (dalam baris yang sama)
    $hasDriver = $rental->nama_driver || $rental->sopir_id || ($rental->biaya_driver ?? 0) > 0;
    
    if ($hasDriver) {
        // Zona (selalu tampil)
        if (($rental->harga_zona ?? 0) > 0) {
            $zonaName = $rental->zona ?? 'Zona';
            $remarksText .= "\n" . $zonaName;
            $subtotalText .= "\nRp " . number_format($rental->harga_zona, 0, ',', '.');
        }
        
        // Komponen lain (selalu tampil di invoice untuk transparansi)
        if (($rental->harga_akomodasi ?? 0) > 0) {
            $remarksText .= "\nAkomodasi";
            $subtotalText .= "\nRp " . number_format($rental->harga_akomodasi, 0, ',', '.');
        }
        if (($rental->uang_makan ?? 0) > 0) {
            $remarksText .= "\nUang Makan";
            $subtotalText .= "\nRp " . number_format($rental->uang_makan, 0, ',', '.');
        }
        if (($rental->biaya_bensin ?? 0) > 0) {
            $remarksText .= "\nBBM";
            $subtotalText .= "\nRp " . number_format($rental->biaya_bensin, 0, ',', '.');
        }
        if (($rental->biaya_toll ?? 0) > 0) {
            $remarksText .= "\nTol";
            $subtotalText .= "\nRp " . number_format($rental->biaya_toll, 0, ',', '.');
        }
        if (($rental->biaya_parkir ?? 0) > 0) {
            $remarksText .= "\nParkir";
            $subtotalText .= "\nRp " . number_format($rental->biaya_parkir, 0, ',', '.');
        }
    }
    
    // Hitung total biaya sopir berdasarkan status pembookingan
    $totalBiayaSopir = 0;
    if ($hasDriver) {
        if ($rental->status_pembookingan === 'include') {
            // INCLUDE: Semua biaya sopir masuk ke total
            $totalBiayaSopir = ($rental->harga_zona ?? 0) + 
                              ($rental->harga_akomodasi ?? 0) + 
                              ($rental->uang_makan ?? 0) + 
                              ($rental->biaya_bensin ?? 0) + 
                              ($rental->biaya_toll ?? 0) + 
                              ($rental->biaya_parkir ?? 0);
        } else {
            // EXCLUDE: Hanya zona masuk ke total (akomodasi/bensin/tol/parkir tidak masuk)
            $totalBiayaSopir = ($rental->harga_zona ?? 0);
        }
    }
    
    $subTotal = $biayaDasar + $totalBiayaSopir;
    
    $items[] = [
        'remaks'   => $remarksText,
        'qty'      => $durasi . ' ' . $satuanSingkat, // Format: "4 Hr", "2 Bln", "1 Thn"
        'price'    => $hargaPerSatuan,
        'subtotal' => $subTotal, // Total sewa + biaya sopir
        'subtotal_text' => $subtotalText, // Text dengan breakdown per biaya
    ];

    // 3. Biaya tambahan (jika ada)
    $biayaTambahan = (float) ($rental->biaya_tambahan_total ?? 0);
    if ($biayaTambahan > 0) {
        $subTotal += $biayaTambahan;
        $items[] = [
            'remaks'   => 'Biaya Tambahan',
            'qty'      => 1,
            'price'    => $biayaTambahan,
            'subtotal' => $biayaTambahan,
        ];
    }

    $ppnPct   = floatval($rental->ppn ?? 0);
    $pphPct   = floatval($rental->pph ?? 0);
    
    // Hitung PPN (ditambahkan ke subtotal)
    $ppnNom   = round($subTotal * $ppnPct / 100);
    $afterPpn = $subTotal + $ppnNom;
    
    // Hitung PPH (dikurangkan dari total setelah PPN)
    $pphNom   = round($afterPpn * $pphPct / 100);
    $afterPph = $afterPpn - $pphNom;
    
    // Cek apakah ada DP yang sudah dibayar
    $nominalDp = (float) ($rental->nominal_dp ?? 0);
    $grand    = $afterPph - $nominalDp; // Total invoice setelah pajak dan dikurangi DP

    $ppnLabel = $ppnPct > 0
        ? 'PPN ' . rtrim(rtrim(number_format($ppnPct, 2, ',', ''), '0'), ',') . '%'
        : 'PPN';
    
    $pphLabel = $pphPct > 0
        ? 'Pot PPh ' . rtrim(rtrim(number_format($pphPct, 2, ',', ''), '0'), ',') . '%'
        : 'Pot PPh';
  ?>

  <table class="inv-table" border="1" cellpadding="5" cellspacing="0">
    <thead>
      <tr>
        <th style="width:18%;">Periode</th>
        <th style="width:37%;">Remaks</th>
        <th style="width:7%;">QTY</th>
        <th style="width:19%;"><?php echo e($satuanHeader); ?></th>
        <th style="width:19%;">Sub Total</th>
      </tr>
    </thead>
    <tbody>
      <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
          <?php if($i === 0): ?>
            <td class="c" rowspan="<?php echo e(count($items)); ?>" style="font-size:8pt; border:1px solid #000; line-height:1.6;">
              <?php echo e($periodeMulai); ?><br>
              <?php if($periodeAkhir !== $periodeMulai): ?>
                s/d<br><?php echo e($periodeAkhir); ?>

              <?php endif; ?>
            </td>
          <?php endif; ?>
          <td class="c" style="border:1px solid #000;"><?php echo nl2br(e($item['remaks'])); ?></td>
          <td class="c" style="border:1px solid #000;"><?php echo e($item['qty']); ?></td>
          <td class="r" style="border:1px solid #000;">
            <?php if($item['price'] !== null): ?>
              Rp &nbsp;<?php echo e(number_format($item['price'], 0, ',', '.')); ?>

            <?php else: ?>
              -
            <?php endif; ?>
          </td>
          <td class="r" style="border:1px solid #000;"><?php echo nl2br(e($item['subtotal_text'] ?? 'Rp ' . number_format($item['subtotal'], 0, ',', '.'))); ?></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>

    
    <tfoot>
      
      <tr>
        <td rowspan="7" style="border-top:1px solid #000; border-left:1px solid #000; border-bottom:1px solid #000; border-right:none;"></td>
        <td colspan="2" class="l" style="border:1px solid #000;">Total</td>
        <td class="r" style="border-top:1px solid #000; border-bottom:1px solid #000; border-left:none; border-right:none;"></td>
        <td class="r" style="border:1px solid #000;"><?php echo e(number_format($subTotal, 0, ',', '.')); ?></td>
      </tr>
      
      <tr>
        <td colspan="2" class="l" style="border:1px solid #000;">DP</td>
        <td class="r" style="border-top:1px solid #000; border-bottom:1px solid #000; border-left:none; border-right:none;"></td>
        <td class="r" style="border:1px solid #000;"><?php echo e($nominalDp > 0 ? number_format($nominalDp, 0, ',', '.') : '-'); ?></td>
      </tr>
      
      <tr>
        <td colspan="3" class="l" style="border:1px solid #000;"><?php echo e($ppnLabel); ?></td>
        <td class="r" style="border:1px solid #000;"><?php echo e($ppnNom > 0 ? number_format($ppnNom, 0, ',', '.') : '-'); ?></td>
      </tr>
      
      <tr>
        <td colspan="3" class="l" style="border:1px solid #000;">Sub Total</td>
        <td class="r" style="border:1px solid #000;"><?php echo e(number_format($afterPpn, 0, ',', '.')); ?></td>
      </tr>
      
      <tr>
        <td colspan="3" class="l" style="border:1px solid #000;"><?php echo e($pphLabel); ?></td>
        <td class="r" style="border:1px solid #000;"><?php echo e($pphNom > 0 ? number_format($pphNom, 0, ',', '.') : '-'); ?></td>
      </tr>
      
      <tr>
        <td colspan="3" class="c" style="border:1px solid #000; font-weight:bold;">Total Invoice</td>
        <td class="r" style="border:1px solid #000; font-weight:bold;"><?php echo e(number_format($grand, 0, ',', '.')); ?></td>
      </tr>
      
      <tr>
        <td colspan="4" class="c" style="font-style:italic; border:1px solid #000; font-weight:bold;">
          # <?php echo e(terbilang($grand)); ?> Rupiah #
        </td>
      </tr>
    </tfoot>
  </table>

  
  <div class="bank-info">
    Please make payment by wire transfer to:<br>
    <strong><?php echo e($setting?->atas_nama_rekening); ?></strong><br>
    <?php echo e($setting?->nama_bank); ?>, <?php echo e($setting?->nama_cabang_bank ?? ''); ?><br>
    IDR Acc. No.: <?php echo e($setting?->nomor_rekening); ?>

  </div>

  <div class="pay-note">
    Bukti Transfer mohon di fax ke nomor (021) 837-92927 / email ke apy@cbn.net.id<br>
    Apabila bukti pembayaran belum kami terima maka kami belum dapat memproses
    <br>
    pembayaran Invoice tersebut
  </div>

  
  <div class="sign-wrapper">
    <table class="sign-table">
      <tr>
        <td class="left">
          <div style="font-size:9.5pt;">Jakarta, <?php echo e(\Carbon\Carbon::now()->translatedFormat('d F Y')); ?></div>
          <div style="font-size:9.5pt; margin-bottom:6px;"><?php echo e($setting?->nama_perusahaan ?? ''); ?></div>
          <div style="font-style:italic; font-size:9.5pt;">Prepared By,</div>
          <div class="sign-spacer left">
            
          </div>
          <div class="" style="text-align:left; text-decoration:underline;">Donna S</div>
          <div class="sign-pos" style="text-align:left;">Finance Staff</div>
        </td>
        <td style="text-align:right;">
          <div style="font-size:9.5pt;">&nbsp;</div>
          <div style="font-size:9.5pt; margin-bottom:6px;">&nbsp;</div>
          <div style="font-style:italic; font-size:9.5pt;">Approved By,</div>
          <div class="sign-spacer" style="text-align:right;"></div>
          <div class="" style="text-align:right; text-decoration:underline;">Renatha Anastasya</div>
          <div class="sign-pos" style="text-align:right;">General Manager</div>
        </td>
      </tr>
    </table>
  </div>

  
  

</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/rental/invoice-pdf-v2.blade.php ENDPATH**/ ?>