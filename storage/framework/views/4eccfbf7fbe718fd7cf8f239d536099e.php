<!doctype html>
<!-- ============================================ -->
<!-- UPDATED v3.0 - INVOICE RENTAL WITH DRIVER COSTS -->
<!-- Last Modified: 2026-11-16 -->
<!-- ============================================ -->
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Invoice - INV-RENTAL-<?php echo e(str_pad($rental->id, 4, '0', STR_PAD_LEFT)); ?></title>
  <style>
    body {
      font-family: "Times New Roman", Times, serif;
      font-size: 12pt;
      color: #000;
      margin: 0;
      padding: 0;
    }
    
    @page { 
      margin: 18mm 16mm 12mm 16mm; 
    }
    
    .paper {
      /* Padding dihapus karena sudah ada di @page margin */
    }
    /* INFO TABLE */
    .info-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    .info-table td { padding: 1px 0; font-size: 11pt; vertical-align: top; }
    .info-table td.lbl { width: 140px; font-weight: bold; }
    .info-table td.sep { width: 10px; }

    /* MAIN INVOICE TABLE */
    .inv-table { 
      width: 100%; 
      border-collapse: collapse; 
      margin-top: 14px; 
      margin-bottom: 30px; 
      font-size: 10.5pt;
      border: 1px solid #000;
    }
    .inv-table th {
      border: 1px solid #000;
      padding: 5px 6px;
      text-align: center;
      background-color: #f0f0f0;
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
    .bank-info { margin-top: 20px; font-size: 10.5pt; line-height: 1.6; }

    /* PAYMENT NOTE */
    .pay-note { margin-top: 8px; margin-bottom: 12px; font-size: 9.5pt; line-height: 1.5; }

    /* SIGNATURE TABLE */
    .sign-wrapper { page-break-inside: avoid; margin-top: 12px; }
    .sign-table { width: 100%; border-collapse: collapse; }
    .sign-table td { width: 50%; text-align: center; vertical-align: top; padding: 0 10px; border: none; }
    .sign-table td.left { text-align: left; }
    .sign-spacer { height: 50px; text-align: center; }
    .sign-spacer.left { text-align: left; }
    .sign-spacer img { max-height: 66px; max-width: 150px; }
    .sign-line { border-top: 1px solid #000; padding-top: 3px; font-weight: bold; font-size: 11pt; margin-top: 4px; }
    .sign-pos { font-size: 10.5pt; margin-top: 2px; }

    /* FOOTER (group terpisah dari signature) */
    .footer-wrapper { page-break-inside: avoid; margin-top: 30px; }
    .footer-co { text-align: center; font-weight: bold; font-size: 11pt; }
    .footnote { margin-top: 4px; text-align: center; font-size: 9pt; line-height: 1.6; }

    @page { 
      margin: 18mm 16mm 12mm 16mm; 
    }
  </style>
</head>
<body>
<div class="paper">

  
  <div style="position:relative; margin-bottom:8px; min-height:90px;">
    <?php if(!empty($logoSrc)): ?>
      <img src="<?php echo e($logoSrc); ?>" style="position:absolute; top:0; left:0; height:110px; max-width:260px; z-index:0; opacity:1;" alt="Logo">
    <?php endif; ?>
    <div style="position:relative; z-index:1; text-align:center; padding-top:4px;">
      <div style="font-size:18pt; font-weight:bold; letter-spacing:3px; border-bottom:2.5px solid #000; display:inline-block; padding-bottom:3px;">INVOICE</div>
      <div style="font-size:11pt; margin-top:5px;">No. INV-RENTAL-<?php echo e(str_pad($rental->id, 4, '0', STR_PAD_LEFT)); ?></div>
    </div>
  </div>

  
  <?php
    $kendaraanMerk = $rental->kendaraan ? $rental->kendaraan->merk : '-';
    $kendaraanNopol = $rental->kendaraan ? $rental->kendaraan->nopol : '';
  ?>

  <table class="info-table">
    <tr><td class="lbl">No. Order</td><td class="sep">:</td><td>INV-RENTAL-<?php echo e(str_pad($rental->id, 4, '0', STR_PAD_LEFT)); ?></td></tr>
    <tr><td class="lbl">Nama Customer</td><td class="sep">:</td><td><strong><?php echo e($rental->member->nama_pelanggan ?? '-'); ?></strong></td></tr>
    <tr><td class="lbl">Alamat</td><td class="sep">:</td><td><?php echo e($rental->member->alamat ?? '-'); ?></td></tr>
    <tr><td class="lbl">Contact Person</td><td class="sep">:</td><td><?php echo e($rental->member->kontak_pelanggan ?? '-'); ?></td></tr>
    <tr><td class="lbl">Telephone</td><td class="sep">:</td><td><?php echo e($rental->member->kontak_pelanggan ?? '-'); ?></td></tr>
    <tr><td class="lbl">Kendaraan</td><td class="sep">:</td><td><?php echo e($kendaraanMerk); ?> <?php echo e($kendaraanNopol); ?></td></tr>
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

    // 1. Sewa kendaraan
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
    $subTotal    += $biayaDasar;
    $items[] = [
        'remaks'   => "Sewa Mobil {$kendaraanMerk}\nNopol {$kendaraanNopol}",
        'qty'      => $durasi . ' ' . $satuanSingkat, // Format: "4 Hr", "2 Bln", "1 Thn"
        'price'    => $hargaPerSatuan,
        'subtotal' => $biayaDasar,
    ];

    // 2. Driver (jika ada) - Setiap biaya jadi baris tersendiri, Car Rent kosong
    if ($rental->nama_driver || ($rental->biaya_driver ?? 0) > 0) {
        // Zona
        if (($rental->harga_zona ?? 0) > 0) {
            $subTotal += $rental->harga_zona;
            $items[] = [
                'remaks'   => 'Zona',
                'qty'      => 1,
                'price'    => null, // Kosongkan Car Rent untuk biaya sopir
                'subtotal' => $rental->harga_zona,
            ];
        }
        
        // Akomodasi
        if (($rental->harga_akomodasi ?? 0) > 0) {
            $subTotal += $rental->harga_akomodasi;
            $items[] = [
                'remaks'   => 'Akomodasi',
                'qty'      => 1,
                'price'    => null, // Kosongkan Car Rent
                'subtotal' => $rental->harga_akomodasi,
            ];
        }
        
        // Uang Makan
        if (($rental->uang_makan ?? 0) > 0) {
            $subTotal += $rental->uang_makan;
            $items[] = [
                'remaks'   => 'Uang Makan',
                'qty'      => 1,
                'price'    => null, // Kosongkan Car Rent
                'subtotal' => $rental->uang_makan,
            ];
        }
        
        // Bensin
        if (($rental->biaya_bensin ?? 0) > 0) {
            $subTotal += $rental->biaya_bensin;
            $items[] = [
                'remaks'   => 'Bensin',
                'qty'      => 1,
                'price'    => null, // Kosongkan Car Rent
                'subtotal' => $rental->biaya_bensin,
            ];
        }
        
        // Tol
        if (($rental->biaya_toll ?? 0) > 0) {
            $subTotal += $rental->biaya_toll;
            $items[] = [
                'remaks'   => 'Tol',
                'qty'      => 1,
                'price'    => null, // Kosongkan Car Rent
                'subtotal' => $rental->biaya_toll,
            ];
        }
        
        // Parkir
        if (($rental->biaya_parkir ?? 0) > 0) {
            $subTotal += $rental->biaya_parkir;
            $items[] = [
                'remaks'   => 'Parkir',
                'qty'      => 1,
                'price'    => null, // Kosongkan Car Rent
                'subtotal' => $rental->biaya_parkir,
            ];
        }
    }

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

    $ppnPct   = floatval($setting?->ppn_default ?? 0);
    $ppnNom   = round($subTotal * $ppnPct / 100);
    $afterPpn = $subTotal + $ppnNom;
    
    // Cek apakah ada DP yang sudah dibayar
    $nominalDp = (float) ($rental->nominal_dp ?? 0);
    $grand    = $afterPpn - $nominalDp; // Total invoice dikurangi DP

    $ppnLabel = $ppnPct > 0
        ? 'PPN ' . rtrim(rtrim(number_format($ppnPct, 2, ',', ''), '0'), ',') . '%'
        : 'PPN';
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
            <td class="c" rowspan="<?php echo e(count($items)); ?>" style="font-size:9.5pt; border:1px solid #000; line-height:1.6;">
              <?php echo e($periodeMulai); ?><br>
              <?php if($periodeAkhir !== $periodeMulai): ?>
                s/d<br><?php echo e($periodeAkhir); ?>

              <?php endif; ?>
            </td>
          <?php endif; ?>
          <td class="l" style="border:1px solid #000;"><?php echo nl2br(e($item['remaks'])); ?></td>
          <td class="c" style="border:1px solid #000;"><?php echo e($item['qty']); ?></td>
          <td class="r" style="border:1px solid #000;">
            <?php if($item['price'] !== null): ?>
              Rp &nbsp;<?php echo e(number_format($item['price'], 0, ',', '.')); ?>

            <?php else: ?>
              -
            <?php endif; ?>
          </td>
          <td class="r" style="border:1px solid #000;">Rp &nbsp;<?php echo e(number_format($item['subtotal'], 0, ',', '.')); ?></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>

    
    <tfoot>
      
      <tr>
        <td rowspan="<?php echo e($nominalDp > 0 ? 5 : 4); ?>" style="border-top:1px solid #000; border-left:1px solid #000; border-bottom:1px solid #000; border-right:none;"></td>
        <td colspan="2" class="l" style="border:1px solid #000;">Total</td>
        <td class="r" style="border:1px solid #000;"><?php echo e(number_format($subTotal, 0, ',', '.')); ?></td>
        <td class="r" style="border:1px solid #000;"><?php echo e(number_format($subTotal, 0, ',', '.')); ?></td>
      </tr>
      
      <tr>
        <td colspan="2" class="l" style="border:1px solid #000;"><?php echo e($ppnLabel); ?></td>
        <td class="r" style="border:1px solid #000;"></td>
        <td class="r" style="border:1px solid #000;"><?php echo e($ppnNom > 0 ? number_format($ppnNom, 0, ',', '.') : '-'); ?></td>
      </tr>
      
      <?php if($nominalDp > 0): ?>
      <tr>
        <td colspan="2" class="l" style="border:1px solid #000;">DP</td>
        <td class="r" style="border:1px solid #000;"></td>
        <td class="r" style="border:1px solid #000;"><?php echo e(number_format($nominalDp, 0, ',', '.')); ?></td>
      </tr>
      <?php endif; ?>
      
      <tr>
        <td colspan="2" class="l" style="border:1px solid #000;">Sub Total</td>
        <td class="r" style="border:1px solid #000;"></td>
        <td class="r" style="border:1px solid #000;"><?php echo e(number_format($grand, 0, ',', '.')); ?></td>
      </tr>
      
      <tr>
        <td colspan="2" class="l" style="border:1px solid #000;">Pot PPh</td>
        <td class="r" style="border:1px solid #000;"></td>
        <td class="r" style="border:1px solid #000;">-</td>
      </tr>
      
      <tr>
        <td colspan="4" class="c" style="border-top:1px solid #000; border-bottom:1px solid #000; border-left:none; border-right:1px solid #000; font-weight:bold;">Total Invoice</td>
        <td class="r" style="border:1px solid #000; font-weight:bold;"><?php echo e(number_format($grand, 0, ',', '.')); ?></td>
      </tr>
      
      <tr>
        <td colspan="5" class="c" style="font-style:italic; border:1px solid #000; font-weight:bold;">
          # <?php echo e($terbilang); ?> #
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
          <div style="font-size:11pt;">Jakarta, <?php echo e(\Carbon\Carbon::now()->translatedFormat('d F Y')); ?></div>
          <div style="font-size:11pt; margin-bottom:6px;"><?php echo e($setting?->nama_perusahaan ?? ''); ?></div>
          <div style="font-style:italic; font-size:11pt;">Prepared By,</div>
          <div class="sign-spacer left">
            <img style="position: absolute; opacity: 40%;" src="<?php echo e($logoSrc); ?>" alt="Logo">
          </div>
          <div class="" style="text-align:left;">Administrasi</div>
          <div class="sign-pos" style="text-align:left;"><?php echo e($setting?->nama_perusahaan ?? ''); ?></div>
        </td>
        <td style="text-align:right;">
          <div style="font-size:11pt;">&nbsp;</div>
          <div style="font-size:11pt; margin-bottom:6px;">&nbsp;</div>
          <div style="font-style:italic; font-size:11pt;">Approved By,</div>
          <div class="sign-spacer" style="text-align:right;"></div>
          <div class="" style="text-align:right;"><?php echo e($rental->member->nama_pelanggan ?? ''); ?></div>
          <div class="sign-pos" style="text-align:right;">Customer</div>
        </td>
      </tr>
    </table>
  </div>

  
  <div class="footer-wrapper">
    <div class="footer-co"><?php echo e($setting?->nama_perusahaan ?? 'PT. ANUGERAH PANCA YOGA'); ?></div>
    <div class="footnote">
      <div>Head Office : Kompl. Transkop No.16, Jl. Prof. Supomo SH. Pancoran, Jakarta 12870 Ph. (+62-21) 835 4565</div>
      <div>Branch : Jl. Dr. Saharjo No.131, Jakarta 12860 Ph (+62-21) 8379 2927, 8378 17151 Fax (+62-21) 8379 2927</div>
      <div><?php echo e($setting?->website ?? 'www.apy-rentacar.com'); ?></div>
    </div>
  </div>

</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/rental/invoice-pdf.blade.php ENDPATH**/ ?>