<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Penawaran <?php echo e($penawaran->no_penawaran); ?></title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }

/* Reserve space at bottom for the fixed footer */
@page {
    margin: 12mm 25mm 18mm 25mm;
    size: A4 portrait;
}

/* ── TASK 1: CSS Global & Body — 10pt konsisten, hapus semua override individual ── */
body {
    font-family: "Times New Roman", Times, serif;
    font-size: 10pt;
    color: #000;
    background: #fff;
    line-height: 1.4;
}

.page {
    padding: 12mm 0 4mm 0;
}

/* ── TASK 2: Header Logo — max-height 22mm, margin-bottom 10mm ── */
.header-table { width:100%; border-collapse:collapse; margin-bottom:5mm; }
.header-table td { vertical-align:middle; border:none; }
.logo-cell { width:52mm; }
.logo-cell img { max-height:22mm; max-width:52mm; }

/* ── TASK 3: Meta Surat — margin-bottom 5mm, lebar meta-lbl 16mm ── */
.meta { margin-bottom:5mm; }
.meta-date { margin-bottom:5mm; }
.meta-row { display:table; width:100%; margin-bottom:0.5mm; }
.meta-lbl { display:table-cell; width:16mm; }
.meta-sep { display:table-cell; width:4mm; }
.meta-val { display:table-cell; }

/* ── TASK 5: Tabel Kendaraan — hapus background header, padding lebih lapang ── */
.car-table { width:100%; border-collapse:collapse; margin:5mm 0; }
.car-table th {
    border:1px solid #000;
    padding:5px 6px;
    text-align:center;
    background:#fff;
    font-weight:bold;
}
.car-table td {
    border:1px solid #000;
    padding:5px 6px;
    vertical-align:middle;
}
.car-table td.c { text-align:center; }
.car-table td.r { text-align:right; }

/* ── TASK 4 & 6: Ketentuan — justify paragraf, sub-item indent 8mm ── */
.ketentuan { margin-bottom:2mm; line-height:1.3; }
.ketentuan p { margin-bottom:1mm; text-align:justify; }
.ketentuan p:first-child { text-align:left; }   /* "Dengan hormat," tetap kiri */
.ketentuan ul { margin:0.5mm 0 1mm 4mm; padding:0; list-style:none; }
.ketentuan ul li { margin-bottom:0.5mm; padding-left:10px; text-indent:-10px; }
.ketentuan ul li::before { content:"• "; }

/* ── TASK 8: Info Kontak — justify, font inherit 10pt ── */
.info-kontak { text-align:justify; margin:5mm 0; line-height:1.3; }

/* ── TASK 9: Signature ── */
.sign-table { width:100%; border-collapse:collapse; margin-top:0; }
.sign-table td { vertical-align:top; border:none; }
.sign-name { font-weight:bold; }
.sign-logo { max-height:11mm; max-width:28mm; opacity:0.45; margin:1.5mm 0; display:block; }
.sign-line { border-top:1px solid #000; width:60mm; margin-bottom:2mm; }

/* ── TASK 10: Footer — border-top, font-size, padding ── */
.page-footer {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    text-align: center;
    padding: 8px 18mm 12px;
    background: #fff;
    border-top: none;
}
.footer-company {
    font-family: Arial, Helvetica, sans-serif;
    font-weight: 800;
    font-size: 8pt;
    color: #0d2a6e;
    letter-spacing: 0.3px;
}
.footer-addr {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 7pt;
    color: #1a3a8f;
    margin-top: 1px;
}
.footer-web {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 9pt;
    color: #112E81;
    font-weight: bold;
    text-decoration: underline;
    margin-top: 1px;
}
</style>
</head>
<body>
<?php
    use Carbon\Carbon;
    Carbon::setLocale('id');

    $namaPerush = $setting->nama_perusahaan ?? 'PT. Anugerah Panca Yoga';
    $alamat     = $setting->alamat          ?? 'Jl. Dr. Saharjo No. 131 Jakarta 12860';
    $telepon    = $setting->telepon         ?? '021. 83792927, 021. 8354565';
    $telepon2   = $setting->no_telepon_2    ?? '';
    $fax        = $setting->fax             ?? '';
    $website    = $setting->website         ?? 'www.apy-rentacar.com';
    $tgl        = Carbon::parse($penawaran->tanggal_penawaran)->isoFormat('D MMMM YYYY');
?>


<div class="page-footer">
    <div class="footer-company"><?php echo e(strtoupper($namaPerush)); ?></div>
    <div class="footer-addr">
        Head Office : <?php echo e($alamat); ?>&nbsp;&nbsp;
        <?php echo e($telepon); ?><?php if($fax): ?>, <?php echo e($fax); ?><?php endif; ?>
    </div>
    <div class="footer-web"><?php echo e($website); ?></div>
</div>

<div class="page">


<table class="header-table">
    <tr>
        <td class="logo-cell">
            <?php if(!empty($logoSrc)): ?>
                <img src="<?php echo e($logoSrc); ?>" alt="Logo">
            <?php else: ?>
                <span style="font-size:13pt; font-weight:bold;"><?php echo e($namaPerush); ?></span>
            <?php endif; ?>
        </td>
        <td></td>
    </tr>
</table>


<div class="meta">
    <div class="meta-date">Jakarta, <?php echo e($tgl); ?></div>
    <div class="meta-row"><span class="meta-lbl">Kepada</span><span class="meta-sep">:</span><span class="meta-val"><?php echo e($penawaran->kepada); ?></span></div>
    <div class="meta-row"><span class="meta-lbl">No</span><span class="meta-sep">:</span><span class="meta-val"><?php echo e($penawaran->no_penawaran); ?></span></div>
    <div class="meta-row"><span class="meta-lbl">Perihal</span><span class="meta-sep">:</span><span class="meta-val"><?php echo e($penawaran->perihal ?? 'Penawaran Harga Sewa Kendaraan'); ?></span></div>
    <div class="meta-row"><span class="meta-lbl">U.P.</span><span class="meta-sep">:</span><span class="meta-val"><?php echo e($penawaran->up); ?></span></div>
</div>


<div class="ketentuan">
    <p style="text-align:left;">Dengan hormat,</p>
    <p>Berdasarkan kebutuhan perusahaan ibu/bapak akan kendaraan operasional, bersama ini kami hendak mengajukan penawaran dengan perincian sebagai berikut:</p>
</div>


<table class="car-table">
    <thead>
        <tr>
            <th width="5%">No.</th>
            <th width="35%" style="text-align:left;">Car Model</th>
            <th width="9%">Year</th>
            <th width="7%">Qty</th>
            <th width="28%">Rental Price/Unit (Rp)</th>
            <th width="16%">Remarks</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $penawaran->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td class="c"><?php echo e($i + 1); ?>.</td>
            <td><?php echo e($item->kendaraan->merk ?? '-'); ?></td>
            <td class="c"><?php echo e($item->tahun_unit ?? ($item->kendaraan->tahun_pembuatan ?? '-')); ?></td>
            <td class="c"><?php echo e($item->qty ?? 1); ?></td>
            <td class="r">Rp. <?php echo e(number_format($item->price ?? 0, 0, ',', '.')); ?>,-</td>
            <td class="c"><?php echo e($item->durasi ?? ''); ?> <?php echo e($item->satuan_durasi ?? ''); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="c" style="color:#888; font-style:italic;">Belum ada item</td></tr>
        <?php endif; ?>
    </tbody>
</table>


<?php
    $defaultKetentuan = [
        ['teks' => 'Harga sewa termasuk PPN 11%, diluar BBM, Tol dan Parkir', 'sub' => []],
        ['teks' => 'TOP (Term of payment) min. 2 minggu setelah pengiriman kendaraan dan invoice diterima', 'sub' => []],
        ['teks' => 'Pembatalan kontrak di kenakan penalty sebesar 25% dari sisa nilai kontrak sewa kendaraan', 'sub' => []],
        ['teks' => 'Klaim own risk untuk kerusakan kendaraan sebesar Rp. 350.000,- / kejadian', 'sub' => []],
        ['teks' => 'Klaim own risk untuk kehilangan kendaraan sebesar 10% dari nilai pertanggungan', 'sub' => []],
        ['teks' => 'Harga penawaran ini berlaku selama 2 (dua) minggu sejak tanggal penawaran', 'sub' => []],
        ['teks' => 'Pengiriman Kendaraan 4 (Empat) minggu setelah PO / SPK diterima', 'sub' => []],
        ['teks' => 'Harga sudah termasuk :', 'sub' => [
            'Perawatan kendaraan (Maintenance, Sparepart, & Penggantian ban bisa dilakukan di tahun ke-3)',
            'Asuransi All Risk (TJH max. 10 jt)',
            'Kendaraan pengganti sementara',
            'Perpanjangan STNK dan KIR',
        ]],
    ];

    $ketentuanList = (!empty($penawaran->ketentuan) && is_array($penawaran->ketentuan))
        ? $penawaran->ketentuan
        : $defaultKetentuan;
?>

<div class="ketentuan">
    <p style="text-align:left;">Ketentuan:</p>
    <ul>
        <?php $__currentLoopData = $ketentuanList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $teks = is_array($item) ? ($item['teks'] ?? '') : $item;
                $sub  = is_array($item) ? ($item['sub'] ?? []) : [];
            ?>
            <li>
                <?php echo e($teks); ?>

                <?php if(!empty($sub)): ?>
                    <div style="margin:1mm 0 1mm 8mm;">
                        <?php $__currentLoopData = $sub; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $subItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div style="margin-bottom:1mm;"><?php echo e($idx + 1); ?>. <?php echo e($subItem); ?></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>

    
    <p style="text-align:left; margin-top:1mm;">Persyaratan untuk Perusahaan :</p>
    <p style="text-align:left; margin-bottom:0.3mm;">PO (Purchase Order) / SPK</p>
    <p style="text-align:left; margin-bottom:0.3mm;">Fc NIB, NPWP, SIUP, TDP &amp; Akta</p>
    <p style="text-align:left; margin-bottom:0.3mm;">Fc, KTP dan SIM penandatangan kontrak</p>
</div>


<div class="info-kontak">
    Untuk keterangan lebih lanjut dapat menghubungi kantor kami di <?php echo e($telepon); ?><?php if(!empty($telepon2)): ?> atau <?php echo e($telepon2); ?><?php endif; ?> atau mengunjungi website kami <span style="color:#1C177E;font-weight:bold;text-decoration:underline;"><?php echo e($website); ?></span>
</div>


<div style="page-break-inside: avoid; break-inside: avoid;">

    
    <table class="sign-table">
        <tr>
            <td style="width:50%; vertical-align:top; padding-right:5mm;">
                <p>Hormat kami,</p>
                <p class="sign-name"><?php echo e($namaPerush); ?></p>
                <div style="height:18mm;"></div>
                <div class="sign-line"></div>
                <p><u><?php echo e($penawaran->name_staff ?? '…………………………'); ?></u></p>
                <p style="font-size:9.5pt;">(<?php echo e($penawaran->staff ?? 'Staff'); ?>)</p>
            </td>
            <td style="width:50%; vertical-align:top; padding-left:5mm; padding-right:8mm; text-align:right;">
                <p>Disetujui Oleh,</p>
                <p class="sign-name"><?php echo e($penawaran->kepada); ?></p>
                <div style="height:25mm;"></div>
                <div class="sign-line"></div>
                <p>(<?php echo e($penawaran->up ?? ''); ?>)</p>
            </td>
        </tr>
    </table>

</div>

</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/penawaran/penawaran_letter.blade.php ENDPATH**/ ?>