<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Invoice - <?php echo e($invoice->invoice_no); ?></title>
  <style>
    body {
      font-family: "Times New Roman", Times, serif;
      font-size: 12pt;
      color: #000;
      margin: 0;
      padding: 0;
    }
    .paper {
      padding: 18mm 16mm 12mm 16mm;
    }
    /* INFO TABLE */
    .info-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    .info-table td { padding: 1px 0; font-size: 11pt; vertical-align: top; }
    .info-table td.lbl { width: 140px; font-weight: bold; }
    .info-table td.sep { width: 10px; }

    /* MAIN INVOICE TABLE */
    .inv-table { width: 100%; border-collapse: collapse; margin-top: 14px; margin-bottom: 30px; font-size: 10.5pt; }
    .inv-table th {
      border: 1px solid #000;
      padding: 5px 6px;
      text-align: center;
      background-color: #f0f0f0;
      font-weight: bold;
    }
    .inv-table td {
      border: 1px solid #000;
      padding: 5px 6px;
      vertical-align: middle;
    }
    .inv-table td.c { text-align: center; }
    .inv-table td.r { text-align: right; }
    .inv-table td.l { text-align: left; }
    .inv-table tfoot td { font-weight: bold; }
    /* Baris data: kolom Remaks, QTY, Car Rent/Month tanpa border bawah */
    .inv-table tbody tr td.no-border-bottom { border-bottom: none; }
    /* Hilangkan border horizontal antara baris periode dan kurangi spacing */
    .inv-table tbody tr.periode-row td { 
      border-top: none; 
      border-bottom: none;
      padding: 3px 6px;
      height: auto;
      vertical-align: middle;
    }
    /* Periode pertama tetap ada border atas dari header */
    .inv-table tbody tr.periode-row:first-child td { border-top: 1px solid #000; }
    /* Border kiri dan kanan tetap ada */
    .inv-table tbody tr.periode-row td:first-child { border-left: 1px solid #000; }
    .inv-table tbody tr.periode-row td:last-child { border-right: 1px solid #000; }
    /* Min-height baris data supaya lebih panjang ke bawah */
    .inv-table tbody tr { min-height: 80px; }
    .inv-table tbody tr td { height: 80px; vertical-align: top; padding-top: 8px; }

    /* BANK INFO */
    .bank-info { margin margin-top: 20px; font-size: 10.5pt; line-height: 1.6; }

    /* PAYMENT NOTE */
    .pay-note { margin-top: 8px; font-size: 9.5pt; line-height: 1.5; }

    /* SIGNATURE TABLE */
    .sign-table { width: 100%; border-collapse: collapse; margin-top: 22px; }
    .sign-table td { width: 50%; text-align: center; vertical-align: top; padding: 0 10px; border: none; }
    .sign-table td.left { text-align: left; }
    .sign-spacer { height: 70px; text-align: center; }
    .sign-spacer.left { text-align: left; }
    .sign-spacer img { max-height: 66px; max-width: 150px; }
    .sign-line { border-top: 1px solid #000; padding-top: 3px; font-weight: bold; font-size: 11pt; margin-top: 4px; }
    .sign-pos { font-size: 10.5pt; margin-top: 2px; }

    /* FOOTER */
    .footer-co { margin-top: 80px; text-align: center; font-weight: bold; font-size: 11pt; }
    .footnote { margin-top: 0px; text-align: center; font-size: 9pt; line-height: 1.6; }

    @page { margin: 0mm; }
  </style>
</head>
<body>
<div class="paper">

  
  <div style="position:relative; margin-bottom:8px;">
    <div style="text-align:center; padding-top:4px;">
      <div style="font-size:18pt; font-weight:bold; letter-spacing:3px; border-bottom:2.5px solid #000; display:inline-block; padding-bottom:3px;">INVOICE</div>
      <div style="font-size:11pt; margin-top:5px;">No. <?php echo e($invoice->invoice_no); ?></div>
    </div>
  </div>

  
  <?php
    $kendaraanList = $invoice->kendaraans->count()
        ? $invoice->kendaraans->map(fn($k) => $k->merk . ' ' . $k->nopol)->implode(', ')
        : ($invoice->kendaraan ? $invoice->kendaraan->merk . ' ' . $invoice->kendaraan->nopol : '-');
  ?>

  <table class="info-table">
    <tr><td class="lbl">Nama Customer</td><td class="sep">:</td><td><strong><?php echo e($invoice->customer_name); ?></strong></td></tr>
    <tr><td class="lbl">Alamat</td><td class="sep">:</td><td><?php echo e($invoice->customer_address ?? '-'); ?></td></tr>
    <tr><td class="lbl">Contact Person</td><td class="sep">:</td><td><?php echo e($invoice->contact_person ?? '-'); ?></td></tr>
    <tr><td class="lbl">Telephone</td><td class="sep">:</td><td><?php echo e($invoice->telephone ?? '-'); ?></td></tr>
  </table>

  
  <?php
    $subTotal = 0;
  ?>
  <table class="inv-table">
    <thead>
      <tr>
        <th style="width:18%;">Periode</th>
        <th style="width:37%;">Remaks</th>
        <th style="width:7%;">QTY</th>
        <th style="width:19%;">Car Rent/Month</th>
        <th style="width:19%;">Sub Total</th>
      </tr>
    </thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $invoice->periodes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $periodeIndex => $periode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $remakList = $periode->remaks;
        ?>

        <tr class="periode-row">
            
            <td class="c" style="font-size:9.5pt;">
                <?php echo e(\Carbon\Carbon::parse($periode->start_date)->translatedFormat('d F Y')); ?>

                <?php if($periode->end_date && $periode->end_date != $periode->start_date): ?>
                    s/d<br>
                    <?php echo e(\Carbon\Carbon::parse($periode->end_date)->translatedFormat('d F Y')); ?>

                <?php endif; ?>
            </td>

            
            <td class="l">
                <?php if($remakList->isEmpty()): ?>
                    <span style="color:#888;font-style:italic;">Belum ada remaks</span>
                <?php else: ?>
                    <?php $__currentLoopData = $remakList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo e($item->item_name ?? $item->remaks ?? '-'); ?>

                        <?php if(!$loop->last): ?><br><br><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </td>

            
            <td class="c">
                <?php if($remakList->isEmpty()): ?>
                    -
                <?php else: ?>
                    <?php $__currentLoopData = $remakList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo e($item->qty ?? 1); ?>

                        <?php if(!$loop->last): ?><br><br><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </td>

            
            <td class="r">
                <?php if($remakList->isEmpty()): ?>
                    -
                <?php else: ?>
                    <?php $__currentLoopData = $remakList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        Rp&nbsp;<?php echo e(number_format($item->price ?? 0, 0, ',', '.')); ?>

                        <?php if(!$loop->last): ?><br><br><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </td>

            
            <td class="r">
                <?php if($remakList->isEmpty()): ?>
                    -
                <?php else: ?>
                    <?php $__currentLoopData = $remakList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            // Gunakan subtotal jika ada, kalau tidak hitung dari qty × price
                            $itemTotal = $item->subtotal ?? (($item->qty ?? 1) * ($item->price ?? 0));
                            $subTotal += $itemTotal;
                        ?>
                        Rp&nbsp;<?php echo e(number_format($itemTotal, 0, ',', '.')); ?>

                        <?php if(!$loop->last): ?><br><br><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </td>
        </tr>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="5" class="c" style="padding:14px;color:#888;font-style:italic;">
                Belum ada data periode
            </td>
        </tr>
    <?php endif; ?>
    </tbody>

    <?php
      // Gunakan ppn_pct & pph_pct dari controller (sumber: $invoice->ppn / $invoice->pph)
      // agar konsisten dengan kalkulasi di halaman detail (show.blade.php)
      $ppnPct   = floatval($ppn_pct ?? 0);
      $pphPct   = floatval($pph_pct ?? 0);

      // Hitung nominal dari subTotal × persentase
      $ppnNom   = round($subTotal * $ppnPct / 100);
      $pphNom   = round($subTotal * $pphPct / 100);
      $afterPpn = $subTotal + $ppnNom;

      $fax   = $setting?->fax   ? 'Fax: ' . $setting->fax : '';
      $email = $setting?->email ? $setting->email : '';

      // Label dinamis, strip trailing zero (misal 11.00 → 11, 2.50 → 2,5)
      $ppnLabel = $ppnPct > 0 ? 'PPN ' . rtrim(rtrim(number_format($ppnPct, 2, ',', ''), '0'), ',') . '%' : 'PPN';
      $pphLabel = $pphPct > 0 ? 'Pot PPh ' . rtrim(rtrim(number_format($pphPct, 2, ',', ''), '0'), ',') . '%' : 'Pot PPh';
    ?>

    
    <tfoot>
      <tr>
        <td rowspan="4"></td>
        <td colspan="2" class="l">Total</td>
        <td class="r"><?php echo e(number_format($subTotal, 0, ',', '.')); ?></td>
        <td class="r"><?php echo e(number_format($subTotal, 0, ',', '.')); ?></td>
      </tr>
      <tr>
        <td colspan="2" class="l"><?php echo e($ppnLabel); ?></td>
        <td></td>
        <td class="r"><?php echo e($ppnNom > 0 ? number_format($ppnNom, 0, ',', '.') : '-'); ?></td>
      </tr>
      <tr>
        <td colspan="3" class="l">Sub Total</td>
        <td class="r"><?php echo e(number_format($afterPpn, 0, ',', '.')); ?></td>
      </tr>
      <tr>
        <td colspan="3" class="l"><?php echo e($pphLabel); ?></td>
        <td class="r"><?php echo e($pphNom > 0 ? number_format($pphNom, 0, ',', '.') : '-'); ?></td>
      </tr>
      <tr>
        <td colspan="4" class="c">Total Invoice</td>
        <td class="r"><?php echo e(number_format($grand_total, 0, ',', '.')); ?></td>
      </tr>
      <tr>
        <td colspan="5" class="c" style="background-color:#f0f0f0;">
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
    Bukti Transfer mohon di fax ke nomor <?php echo e($fax); ?> / email ke <?php echo e($email); ?><br>
    Apabila bukti pembayaran belum kami terima maka kami belum dapat memproses
    <br>
    pembayaran Invoice tersebut
  </div>

  
  <table class="sign-table">
    <tr>
      <td class="left">
        <div style="font-size:11pt;">Jakarta, <?php echo e(\Carbon\Carbon::parse($invoice->invoice_date)->translatedFormat('d F Y')); ?></div>
        <div style="font-size:11pt; margin-bottom:6px;"><?php echo e($setting?->nama_perusahaan ?? ''); ?></div>
        <div style="font-style:italic; font-size:11pt;">Prepared By,</div>
        <div class="sign-spacer left">
        </div>
        <div class="" style="text-align:left;"><?php echo e($invoice->name_staff); ?></div>
        <div class="sign-pos" style="text-align:left;"><?php echo e($invoice->staff); ?></div>
      </td>
      <td style="text-align:right;">
        <div style="font-size:11pt;">&nbsp;</div>
        <div style="font-size:11pt; margin-bottom:6px;">&nbsp;</div>
        <div style="font-style:italic; font-size:11pt;">Approved By,</div>
        <div class="sign-spacer" style="text-align:right;">
        </div>
        <div class="" style="text-align:right;"><?php echo e($invoice->name_direktur); ?></div>
        <div class="sign-pos" style="text-align:right;"><?php echo e($invoice->direktur); ?></div>
      </td>
    </tr>
  </table>

  
  <div class="footer-co"><?php echo e($setting?->nama_perusahaan ?? 'PT. ANUGERAH PANCA YOGA'); ?></div>
  <div class="footnote">
    <div>Head Office : Kompl. Transkop No.16, Jl. Prof. Supomo SH. Pancoran, Jakarta 12870 Ph. (+62-21) 835 4565</div>
    <div>Branch : Jl. Dr. Saharjo No.131, Jakarta 12860 Ph (+62-21) 8379 2927, 8378 17151 Fax (+62-21) 8379 2927</div>
    <div><?php echo e($setting?->website ?? 'www.apy-rentacar.com'); ?></div>
  </div>

</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/invoice/print.blade.php ENDPATH**/ ?>