<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Invoice - {{ $invoice->invoice_no }}</title>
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

  {{-- ============ HEADER ============ --}}
  <div style="position:relative; margin-bottom:8px; min-height:90px;">
    @if(!empty($logoSrc))
      <img src="{{ $logoSrc }}" style="position:absolute; top:0; left:0; height:110px; max-width:300px; z-index:0; opacity:1;" alt="Logo">
    @endif
    <div style="position:relative; z-index:1; text-align:center; padding-top:4px;">
      <div style="font-size:18pt; font-weight:bold; letter-spacing:3px; border-bottom:2.5px solid #000; display:inline-block; padding-bottom:3px;">INVOICE</div>
      <div style="font-size:11pt; margin-top:5px;">No. {{ $invoice->invoice_no }}</div>
    </div>
  </div>

  {{-- ============ CUSTOMER INFO ============ --}}
  @php
    $kendaraanList = $invoice->kendaraans->count()
        ? $invoice->kendaraans->map(fn($k) => $k->merk . ' ' . $k->nopol)->implode(', ')
        : ($invoice->kendaraan ? $invoice->kendaraan->merk . ' ' . $invoice->kendaraan->nopol : '-');
  @endphp

  <table class="info-table">
    <tr><td class="lbl">Nama Customer</td><td class="sep">:</td><td><strong>{{ $invoice->customer_name }}</strong></td></tr>
    <tr><td class="lbl">Alamat</td><td class="sep">:</td><td>{{ $invoice->customer_address ?? '-' }}</td></tr>
    <tr><td class="lbl">Contact Person</td><td class="sep">:</td><td>{{ $invoice->contact_person ?? '-' }}</td></tr>
    <tr><td class="lbl">Telephone</td><td class="sep">:</td><td>{{ $invoice->telephone ?? '-' }}</td></tr>
  </table>

  {{-- ============ INVOICE TABLE ============ --}}
  @php
    $subTotal = 0;
  @endphp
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
    @forelse($invoice->periodes as $periode)

        @php
            $remakList = $periode->remaks;
        @endphp

        <tr>
            {{-- PERIODE --}}
            <td class="c" style="font-size:9.5pt;">
                {{ \Carbon\Carbon::parse($periode->periode_awal)->translatedFormat('d F Y') }}

                @if($periode->periode_akhir && $periode->periode_akhir != $periode->periode_awal)
                    s/d<br>
                    {{ \Carbon\Carbon::parse($periode->periode_akhir)->translatedFormat('d F Y') }}
                @endif
            </td>

            {{-- REMAKS --}}
            <td class="l">
                {{-- DEBUG: ALWAYS SHOW - Moved outside conditional --}}
                <span style="color:#ff0000;font-size:10pt;font-weight:bold;">
                    [DEBUG: Rental {{ isset($rental) ? 'FOUND ID='.$rental->id : 'NOT FOUND' }}]
                </span>
                @if(isset($rental) && $rental)
                    <br><span style="color:#ff0000;font-size:9pt;">
                        Driver={{ $rental->nama_driver ?? 'NULL' }}, BiayaDriver={{ $rental->biaya_driver ?? 0 }}
                    </span>
                    <br><span style="color:#ff0000;font-size:9pt;">
                        Zona={{ $rental->harga_zona ?? 0 }}, Bensin={{ $rental->biaya_bensin ?? 0 }}, Tol={{ $rental->biaya_toll ?? 0 }}
                    </span>
                @endif
                <br><br>
                
                @if($remakList->isEmpty())
                    <span style="color:#888;font-style:italic;">
                        Belum ada remaks
                    </span>
                @else
                    @foreach($remakList as $item)
                        @php
                            // Parse remaks untuk format 2 baris: Sewa Mobil [Merk]\nNopol [Nopol]
                            $remarksText = $item->remaks;
                            if (preg_match('/^(.+?)\s+([A-Z\s]+\d+\s+[A-Z]+)$/i', $remarksText, $matches)) {
                                // Format: "Merk Nopol" → "Sewa Mobil Merk\nNopol Nopol"
                                $merk = trim($matches[1]);
                                $nopol = trim($matches[2]);
                                $remarksText = "Sewa Mobil {$merk}\nNopol {$nopol}";
                            }
                        @endphp
                        {!! nl2br(e($remarksText)) !!}
                        @if(!$loop->last)
                            <br>
                        @endif
                    @endforeach
                    
                    {{-- Tambahkan biaya sopir jika ada rental data --}}
                    @if(isset($rental) && $rental && ($rental->nama_driver || ($rental->biaya_driver ?? 0) > 0))
                        @if(($rental->harga_zona ?? 0) > 0)
                            <br>Biaya Zona
                        @endif
                        @if(($rental->harga_akomodasi ?? 0) > 0)
                            <br>Biaya Akomodasi
                        @endif
                        @if(($rental->uang_makan ?? 0) > 0)
                            <br>Biaya Uang Makan
                        @endif
                        @if(($rental->biaya_bensin ?? 0) > 0)
                            <br>Biaya Bensin
                        @endif
                        @if(($rental->biaya_toll ?? 0) > 0)
                            <br>Biaya Tol
                        @endif
                        @if(($rental->biaya_parkir ?? 0) > 0)
                            <br>Biaya Parkir
                        @endif
                    @endif
                @endif
            </td>

            {{-- QTY --}}
            <td class="c">
                @if($remakList->isEmpty())
                    -
                @else
                    @foreach($remakList as $item)
                        {{ $item->qty ?? 1 }}
                        @if(!$loop->last)<br>@endif
                    @endforeach
                    
                    {{-- QTY untuk biaya sopir --}}
                    @if(isset($rental) && $rental && ($rental->nama_driver || ($rental->biaya_driver ?? 0) > 0))
                        @if(($rental->harga_zona ?? 0) > 0)
                            <br>1
                        @endif
                        @if(($rental->harga_akomodasi ?? 0) > 0)
                            <br>1
                        @endif
                        @if(($rental->uang_makan ?? 0) > 0)
                            <br>1
                        @endif
                        @if(($rental->biaya_bensin ?? 0) > 0)
                            <br>1
                        @endif
                        @if(($rental->biaya_toll ?? 0) > 0)
                            <br>1
                        @endif
                        @if(($rental->biaya_parkir ?? 0) > 0)
                            <br>1
                        @endif
                    @endif
                @endif
            </td>

            {{-- PRICE (per bulan / satuan) --}}
            <td class="r">
                @if($remakList->isEmpty())
                    -
                @else
                    @foreach($remakList as $item)
                        Rp&nbsp;{{ number_format($item->price ?? 0, 0, ',', '.') }}
                        @if(!$loop->last)<br>@endif
                    @endforeach
                    
                    {{-- Price untuk biaya sopir (tampilkan harga aktual) --}}
                    @if(isset($rental) && $rental && ($rental->nama_driver || ($rental->biaya_driver ?? 0) > 0))
                        @if(($rental->harga_zona ?? 0) > 0)
                            <br>Rp&nbsp;{{ number_format($rental->harga_zona, 0, ',', '.') }}
                        @endif
                        @if(($rental->harga_akomodasi ?? 0) > 0)
                            <br>Rp&nbsp;{{ number_format($rental->harga_akomodasi, 0, ',', '.') }}
                        @endif
                        @if(($rental->uang_makan ?? 0) > 0)
                            <br>Rp&nbsp;{{ number_format($rental->uang_makan, 0, ',', '.') }}
                        @endif
                        @if(($rental->biaya_bensin ?? 0) > 0)
                            <br>Rp&nbsp;{{ number_format($rental->biaya_bensin, 0, ',', '.') }}
                        @endif
                        @if(($rental->biaya_toll ?? 0) > 0)
                            <br>Rp&nbsp;{{ number_format($rental->biaya_toll, 0, ',', '.') }}
                        @endif
                        @if(($rental->biaya_parkir ?? 0) > 0)
                            <br>Rp&nbsp;{{ number_format($rental->biaya_parkir, 0, ',', '.') }}
                        @endif
                    @endif
                @endif
            </td>

            {{-- SUB TOTAL (qty × price) --}}
            <td class="r">
                @if($remakList->isEmpty())
                    -
                @else
                    @foreach($remakList as $item)
                        @php
                            $itemTotal = ($item->qty ?? 1) * ($item->price ?? 0);
                            $subTotal += $itemTotal;
                        @endphp
                        Rp&nbsp;{{ number_format($itemTotal, 0, ',', '.') }}
                        @if(!$loop->last)<br>@endif
                    @endforeach
                    
                    {{-- Sub Total untuk biaya sopir --}}
                    @if(isset($rental) && $rental && ($rental->nama_driver || ($rental->biaya_driver ?? 0) > 0))
                        @if(($rental->harga_zona ?? 0) > 0)
                            @php $subTotal += $rental->harga_zona; @endphp
                            <br>Rp&nbsp;{{ number_format($rental->harga_zona, 0, ',', '.') }}
                        @endif
                        @if(($rental->harga_akomodasi ?? 0) > 0)
                            @php $subTotal += $rental->harga_akomodasi; @endphp
                            <br>Rp&nbsp;{{ number_format($rental->harga_akomodasi, 0, ',', '.') }}
                        @endif
                        @if(($rental->uang_makan ?? 0) > 0)
                            @php $subTotal += $rental->uang_makan; @endphp
                            <br>Rp&nbsp;{{ number_format($rental->uang_makan, 0, ',', '.') }}
                        @endif
                        @if(($rental->biaya_bensin ?? 0) > 0)
                            @php $subTotal += $rental->biaya_bensin; @endphp
                            <br>Rp&nbsp;{{ number_format($rental->biaya_bensin, 0, ',', '.') }}
                        @endif
                        @if(($rental->biaya_toll ?? 0) > 0)
                            @php $subTotal += $rental->biaya_toll; @endphp
                            <br>Rp&nbsp;{{ number_format($rental->biaya_toll, 0, ',', '.') }}
                        @endif
                        @if(($rental->biaya_parkir ?? 0) > 0)
                            @php $subTotal += $rental->biaya_parkir; @endphp
                            <br>Rp&nbsp;{{ number_format($rental->biaya_parkir, 0, ',', '.') }}
                        @endif
                    @endif
                @endif
            </td>
        </tr>

    @empty
        <tr>
            <td colspan="5" class="c" style="padding:14px;color:#888;font-style:italic;">
                Belum ada data periode
            </td>
        </tr>
    @endforelse
    </tbody>

    @php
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
    @endphp

    {{-- ============ INVOICE TABLE FOOTER ============ --}}
    <tfoot>
      <tr>
        <td rowspan="4"></td>
        <td colspan="2" class="l">Total</td>
        <td class="r">{{ number_format($subTotal, 0, ',', '.') }}</td>
        <td class="r">{{ number_format($subTotal, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <td colspan="2" class="l">{{ $ppnLabel }}</td>
        <td></td>
        <td class="r">{{ $ppnNom > 0 ? number_format($ppnNom, 0, ',', '.') : '-' }}</td>
      </tr>
      <tr>
        <td colspan="3" class="l">Sub Total</td>
        <td class="r">{{ number_format($afterPpn, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <td colspan="3" class="l">{{ $pphLabel }}</td>
        <td class="r">{{ $pphNom > 0 ? number_format($pphNom, 0, ',', '.') : '-' }}</td>
      </tr>
      <tr>
        <td colspan="4" class="c">Total Invoice</td>
        <td class="r">{{ number_format($grand_total, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <td colspan="5" class="c" style="background-color:#f0f0f0;">
          # {{ $terbilang }} #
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
    Bukti Transfer mohon di fax ke nomor {{ $fax }} / email ke {{ $email }}<br>
    Apabila bukti pembayaran belum kami terima maka kami belum dapat memproses
    <br>
    pembayaran Invoice tersebut
  </div>

  {{-- ============ SIGNATURE ============ --}}
  <table class="sign-table">
    <tr>
      <td class="left">
        <div style="font-size:11pt;">Jakarta, {{ \Carbon\Carbon::parse($invoice->invoice_date)->translatedFormat('d F Y') }}</div>
        <div style="font-size:11pt; margin-bottom:6px;">{{ $setting?->nama_perusahaan ?? '' }}</div>
        <div style="font-style:italic; font-size:11pt;">Prepared By,</div>
        <div class="sign-spacer left">
        <img style="position: absolute; opacity: 40%;" src="{{ $logoSrc }}" alt="TTD Direktur">
          @if(!empty($ttdStaffSrc))
            <img src="{{ $ttdStaffSrc }}" alt="TTD Staff">
          @endif
        </div>
        <div class="" style="text-align:left;">{{ $invoice->name_staff }}</div>
        <div class="sign-pos" style="text-align:left;">{{ $invoice->staff }}</div>
      </td>
      <td style="text-align:right;">
        <div style="font-size:11pt;">&nbsp;</div>
        <div style="font-size:11pt; margin-bottom:6px;">&nbsp;</div>
        <div style="font-style:italic; font-size:11pt;">Approved By,</div>
        <div class="sign-spacer" style="text-align:right;">
          @if(!empty($ttdDirekturSrc))
            <img src="{{ $ttdDirekturSrc }}" alt="TTD Direktur">
          @endif
        </div>
        <div class="" style="text-align:right;">{{ $invoice->name_direktur }}</div>
        <div class="sign-pos" style="text-align:right;">{{ $invoice->direktur }}</div>
      </td>
    </tr>
  </table>

  {{-- ============ FOOTER ============ --}}
  <div class="footer-co">{{ $setting?->nama_perusahaan ?? 'PT. ANUGERAH PANCA YOGA' }}</div>
  <div class="footnote">
    <div>Head Office : Kompl. Transkop No.16, Jl. Prof. Supomo SH. Pancoran, Jakarta 12870 Ph. (+62-21) 835 4565</div>
    <div>Branch : Jl. Dr. Saharjo No.131, Jakarta 12860 Ph (+62-21) 8379 2927, 8378 17151 Fax (+62-21) 8379 2927</div>
    <div>{{ $setting?->website ?? 'www.apy-rentacar.com' }}</div>
  </div>

</div>
</body>
</html>
