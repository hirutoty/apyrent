<!doctype html>
<!-- INVOICE BOOKING - MULTIPLE VEHICLES -->
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Invoice - {{ $booking->no_rental }}</title>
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
    .info-table { width: 100%; border-collapse: collapse; margin-top: 10px; margin-bottom: 5px; }
    .info-table td { padding: 1px 0; font-size: 9.5pt; vertical-align: top; }
    .info-table td.lbl { width: 140px; font-weight: bold; }
    .info-table td.sep { width: 10px; }

    /* MAIN INVOICE TABLE */
    .inv-table { 
      width: 100%; 
      border-collapse: collapse; 
      margin-top: 5px;  /* Dikurangi dari 14px menjadi 5px */
      margin-bottom: 5px;  /* Dikurangi dari 30px menjadi 5px */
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
      /* Border akan diatur per elemen inline */
      padding: 5px 6px;
      vertical-align: middle;
    }
    .inv-table td.c { text-align: center; }
    .inv-table td.r { text-align: right; }
    .inv-table td.l { text-align: left; }
    .inv-table tfoot td { 
      border: 1px solid #000 !important;
      padding: 2px 5px !important; /* Padding minimal untuk footer */
    }
    /* Min-height baris data supaya lebih panjang ke bawah */
    .inv-table tbody tr { min-height: 60px; }
    .inv-table tbody tr td { height: 60px; vertical-align: top; padding-top: 8px; }

    /* BANK INFO */
    .bank-info { margin-top: 1px; font-size: 9pt; line-height: 1.6; }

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

  {{-- ============ HEADER ============ --}}
  @php
    $firstRental = $rentals->first();
  @endphp
  
  {{-- INVOICE Header --}}
  <div style="text-align:center; margin-bottom:20px; margin-top:0;">
    <div style="font-size:19.5pt; font-weight:bold; letter-spacing:10px; margin-top:8px; text-decoration:underline;">INVOICE</div>
    <div style="font-size:10pt; margin-top:4px; letter-spacing:2px;">{{ $booking->no_rental }}</div>
  </div>

  {{-- ============ CUSTOMER INFO ============ --}}
  <table style="width:100%; border:none; margin-bottom:15px; font-size:9pt; line-height:1.7;" cellpadding="0" cellspacing="0">
    <tr>
      <td style="width:140px; border:none;">No. Order</td>
      <td style="width:10px; border:none;">:</td>
      <td style="border:none;">{{ $booking->no_rental }}</td>
    </tr>
    <tr>
      <td style="border:none;">Nama Customer</td>
      <td style="border:none;">:</td>
      <td style="border:none;"><strong style="font-size:13pt; text-transform:uppercase;">{{ $firstRental->member->nama_pelanggan ?? '-' }}</strong></td>
    </tr>
    <tr>
      <td style="border:none;">Alamat</td>
      <td style="border:none;">:</td>
      <td style="border:none;">{{ $firstRental->member->alamat ?? '-' }}</td>
    </tr>
    <tr>
      <td style="border:none;">Contact Person</td>
      <td style="border:none;">:</td>
      <td style="border:none;">{{ $firstRental->member->kontak_pelanggan ?? '-' }}</td>
    </tr>
    <tr>
      <td style="border:none;">Telephone</td>
      <td style="border:none;">:</td>
      <td style="border:none;">{{ $firstRental->member->kontak_pelanggan ?? '-' }}</td>
    </tr>
    <tr>
      <td style="border:none;">Kendaraan</td>
      <td style="border:none;">:</td>
      <td style="border:none;">{{ $rentals->count() }} Unit</td>
    </tr>
  </table>

  {{-- ============ INVOICE TABLE ============ --}}
  @php
    $grandSubTotal = 0;
    $totalBiayaSopirAll = 0;
    
    // Ambil setting dan PPN/PPH dari rental pertama (asumsi semua rental sama)
    $ppnPct = floatval($firstRental->ppn ?? 0);
    $pphPct = floatval($firstRental->pph ?? 0);
    
    // Build items array
    $items = [];
    
    foreach ($rentals as $rental) {
        $kendaraanMerk = $rental->kendaraan ? $rental->kendaraan->merk : '-';
        $kendaraanNopol = $rental->kendaraan ? $rental->kendaraan->nopol : '';
        
        // Durasi
        $durasi = null;
        $satuanSingkat = '';
        if ($rental->durasi_tahun) { 
            $durasi = $rental->durasi_tahun;  
            $satuanSingkat = 'Thn';
        }
        elseif ($rental->durasi_bulan) { 
            $durasi = $rental->durasi_bulan;  
            $satuanSingkat = 'Bln';
        }
        elseif ($rental->durasi_hari) { 
            $durasi = $rental->durasi_hari;   
            $satuanSingkat = 'Hr';
        }
        
        // Harga per satuan
        $hargaPerSatuan = 0;
        if ($rental->durasi_bulan) {
            $hargaPerSatuan = (float) ($rental->kendaraan->harga_sewa_per_bulan ?? 0);
        } elseif ($rental->durasi_hari) {
            $hargaPerSatuan = (float) ($rental->kendaraan->harga_sewa_per_hari ?? 0);
        } elseif ($rental->durasi_tahun) {
            $hargaBulan = (float) ($rental->kendaraan->harga_sewa_per_bulan ?? 0);
            $hargaPerSatuan = $hargaBulan * 12;
        }
        
        $biayaDasar = (float) ($rental->biaya_dasar ?? 0);
        
        // Build remarks dengan biaya sopir
        $remarksText = "Sewa Mobil {$kendaraanMerk}\nNopol {$kendaraanNopol}";
        $subtotalText = "Rp " . number_format($biayaDasar, 0, ',', '.');
        
        // Hitung biaya sopir berdasarkan status pembookingan
        $totalBiayaSopir = 0;
        $hasDriver = $rental->nama_driver || $rental->sopir_id || ($rental->biaya_driver ?? 0) > 0;
        
        if ($hasDriver) {
            // Zona (selalu tampil di invoice untuk transparansi)
            if (($rental->harga_zona ?? 0) > 0) {
                $zonaName = $rental->zona ?? 'Zona';
                $remarksText .= "\n" . $zonaName;
                $subtotalText .= "\nRp " . number_format($rental->harga_zona, 0, ',', '.');
                
                // Zona selalu masuk ke total (baik INCLUDE maupun EXCLUDE)
                $totalBiayaSopir += $rental->harga_zona;
            }
            
            // Komponen lain: Hanya masuk ke total jika INCLUDE
            $isInclude = ($rental->status_pembookingan === 'include');
            
            if (($rental->harga_akomodasi ?? 0) > 0) {
                $remarksText .= "\nAkomodasi";
                $subtotalText .= "\nRp " . number_format($rental->harga_akomodasi, 0, ',', '.');
                if ($isInclude) $totalBiayaSopir += $rental->harga_akomodasi;
            }
            if (($rental->uang_makan ?? 0) > 0) {
                $remarksText .= "\nUang Makan";
                $subtotalText .= "\nRp " . number_format($rental->uang_makan, 0, ',', '.');
                if ($isInclude) $totalBiayaSopir += $rental->uang_makan;
            }
            if (($rental->biaya_bensin ?? 0) > 0) {
                $remarksText .= "\nBBM";
                $subtotalText .= "\nRp " . number_format($rental->biaya_bensin, 0, ',', '.');
                if ($isInclude) $totalBiayaSopir += $rental->biaya_bensin;
            }
            if (($rental->biaya_toll ?? 0) > 0) {
                $remarksText .= "\nTol";
                $subtotalText .= "\nRp " . number_format($rental->biaya_toll, 0, ',', '.');
                if ($isInclude) $totalBiayaSopir += $rental->biaya_toll;
            }
            if (($rental->biaya_parkir ?? 0) > 0) {
                $remarksText .= "\nParkir";
                $subtotalText .= "\nRp " . number_format($rental->biaya_parkir, 0, ',', '.');
                if ($isInclude) $totalBiayaSopir += $rental->biaya_parkir;
            }
        }
        
        $subTotal = $biayaDasar + $totalBiayaSopir;
        $grandSubTotal += $subTotal;
        $totalBiayaSopirAll += $totalBiayaSopir;
        
        // Periode
        $periodeMulai = $rental->tanggal_mulai
            ? \Carbon\Carbon::parse($rental->tanggal_mulai)->translatedFormat('d F Y')
            : '-';
        $periodeAkhir = $rental->tanggal_selesai
            ? \Carbon\Carbon::parse($rental->tanggal_selesai)->translatedFormat('d F Y')
            : '-';
        
        $items[] = [
            'periode_mulai' => $periodeMulai,
            'periode_akhir' => $periodeAkhir,
            'remaks'        => $remarksText,
            'qty'           => $durasi . ' ' . $satuanSingkat,
            'price'         => $hargaPerSatuan,
            'subtotal'      => $subTotal,
            'subtotal_text' => $subtotalText,
        ];
    }
    
    // Hitung PPN (ditambahkan ke subtotal)
    $ppnNom   = round($grandSubTotal * $ppnPct / 100);
    $afterPpn = $grandSubTotal + $ppnNom;
    
    // Hitung PPH (dikurangkan dari total setelah PPN)
    $pphNom   = round($afterPpn * $pphPct / 100);
    $afterPph = $afterPpn - $pphNom;
    
    // DP dari booking
    $nominalDp = (float) ($booking->nominal_dp ?? 0);
    $grand = $afterPph - $nominalDp;
    
    $ppnLabel = $ppnPct > 0
        ? 'PPN ' . rtrim(rtrim(number_format($ppnPct, 2, ',', ''), '0'), ',') . '%'
        : 'PPN';
    
    $pphLabel = $pphPct > 0
        ? 'Pot PPh ' . rtrim(rtrim(number_format($pphPct, 2, ',', ''), '0'), ',') . '%'
        : 'Pot PPh';
  @endphp

  <table class="inv-table" border="0" cellpadding="5" cellspacing="0" style="border-collapse:collapse;">
    <thead>
      <tr>
        <th style="width:18%; border:1px solid #000;">Periode</th>
        <th style="width:37%; border:1px solid #000;">Remaks</th>
        <th style="width:7%; border:1px solid #000;">QTY</th>
        <th style="width:19%; border:1px solid #000;">Harga/Satuan</th>
        <th style="width:19%; border:1px solid #000;">Sub Total</th>
      </tr>
    </thead>
    <tbody>
      @foreach($items as $index => $item)
        @php
          $isLast = ($index === count($items) - 1);
          $borderBottom = $isLast ? 'border-bottom:1px solid #000;' : 'border-bottom:none;';
        @endphp
        <tr>
          <td class="c" style="font-size:8pt; border-left:1px solid #000; border-right:1px solid #000; border-top:none; {{ $borderBottom }} line-height:1.6; padding:5px;">
            {{ $item['periode_mulai'] }}<br>
            @if($item['periode_akhir'] !== $item['periode_mulai'])
              s/d<br>{{ $item['periode_akhir'] }}
            @endif
          </td>
          <td class="c" style="border-left:1px solid #000; border-right:1px solid #000; border-top:none; {{ $borderBottom }} padding:5px;">{!! nl2br(e($item['remaks'])) !!}</td>
          <td class="c" style="border-left:1px solid #000; border-right:1px solid #000; border-top:none; {{ $borderBottom }} padding:5px;">{{ $item['qty'] }}</td>
          <td class="r" style="border-left:1px solid #000; border-right:1px solid #000; border-top:none; {{ $borderBottom }} padding:5px;">
            @if($item['price'] !== null)
              Rp &nbsp;{{ number_format($item['price'], 0, ',', '.') }}
            @else
              -
            @endif
          </td>
          <td class="r" style="border-left:1px solid #000; border-right:1px solid #000; border-top:none; {{ $borderBottom }} padding:5px;">{!! nl2br(e($item['subtotal_text'])) !!}</td>
        </tr>
      @endforeach
    </tbody>

    {{-- ============ INVOICE TABLE FOOTER ============ --}}
    <tfoot>
      {{-- Baris Total --}}
      <tr>
        <td rowspan="6" style="border-top:1px solid #000; border-left:1px solid #000; border-bottom:1px solid #000; border-right:none; padding:0;"></td>
        <td colspan="2" class="l" style="border:1px solid #000; padding:2px 5px;">Total</td>
        <td class="r" style="border-top:1px solid #000; border-bottom:1px solid #000; border-left:none; border-right:none; padding:0;"></td>
        <td class="r" style="border:1px solid #000; padding:2px 5px;">{{ number_format($grandSubTotal, 0, ',', '.') }}</td>
      </tr>
      {{-- Baris DP --}}
      <tr>
        <td colspan="2" class="l" style="border:1px solid #000; padding:2px 5px;">DP</td>
        <td class="r" style="border-top:1px solid #000; border-bottom:1px solid #000; border-left:none; border-right:none; padding:0;"></td>
        <td class="r" style="border:1px solid #000; padding:2px 5px;">{{ $nominalDp > 0 ? number_format($nominalDp, 0, ',', '.') : '-' }}</td>
      </tr>
      {{-- Baris PPN --}}
      <tr>
        <td colspan="3" class="l" style="border:1px solid #000; padding:2px 5px;">{{ $ppnLabel }}</td>
        <td class="r" style="border:1px solid #000; padding:2px 5px;">{{ $ppnNom > 0 ? number_format($ppnNom, 0, ',', '.') : '-' }}</td>
      </tr>
      {{-- Baris Sub Total (setelah PPN) --}}
      <tr>
        <td colspan="3" class="l" style="border:1px solid #000; padding:2px 5px;">Sub Total</td>
        <td class="r" style="border:1px solid #000; padding:2px 5px;">{{ number_format($afterPpn, 0, ',', '.') }}</td>
      </tr>
      {{-- Baris Pot PPh --}}
      <tr>
        <td colspan="3" class="l" style="border:1px solid #000; padding:2px 5px;">{{ $pphLabel }}</td>
        <td class="r" style="border:1px solid #000; padding:2px 5px;">{{ $pphNom > 0 ? number_format($pphNom, 0, ',', '.') : '-' }}</td>
      </tr>
      {{-- Baris Total Invoice --}}
      <tr>
        <td colspan="4" class="c" style="border-top:1px solid #000; border-bottom:1px solid #000; border-left:none; border-right:1px solid #000; font-weight:bold; padding:3px 5px;">Total Invoice</td>
        <td class="r" style="border:1px solid #000; font-weight:bold; padding:3px 5px;">{{ number_format($grand, 0, ',', '.') }}</td>
      </tr>
      {{-- Baris Terbilang --}}
      <tr>
        <td colspan="5" class="c" style="font-style:italic; border:1px solid #000; font-weight:bold; padding:4px 5px;">
          # {{ terbilang($grand) }} Rupiah #
        </td>
      </tr>
    </tfoot>
  </table>

  {{-- ============ BANK & NOTE ============ --}}
  <div class="bank-info">
    Please make payment by wire transfer to:<br>
    <strong>{{ $setting?->atas_nama_rekening }}</strong><br>
    {{ $setting?->nama_bank }}, {{ $setting?->nama_cabang_bank ?? '' }}<br>
    IDR Acc. No.: {{ $setting?->nomor_rekening }}
  </div>

  <div class="pay-note">
    Bukti Transfer mohon di fax ke nomor (021) 837-92927 / email ke apy@cbn.net.id<br>
    Apabila bukti pembayaran belum kami terima maka kami belum dapat memproses
    <br>
    pembayaran Invoice tersebut
  </div>

  {{-- ============ SIGNATURE ============ --}}
  <div class="sign-wrapper">
    <table class="sign-table">
      <tr>
        <td class="left">
          <div style="font-size:9.5pt;">Jakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
          <div style="font-size:9.5pt; margin-bottom:6px;">{{ $setting?->nama_perusahaan ?? '' }}</div>
          <div style="font-style:italic; font-size:9.5pt;">Prepared By,</div>
          <div class="sign-spacer left"></div>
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

  {{-- Footer removed as per request --}}

</div>
</body>
</html>
