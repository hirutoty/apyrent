<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Perjanjian Sewa Menyewa - <?php echo e($kontrak->no_kontrak); ?></title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; word-wrap: break-word; overflow-wrap: break-word; }
@page { margin: 5mm 25mm 5mm 25mm; size: A4; }
body { font-family: "Times New Roman", Times, serif; font-size: 11pt; color: #000; background: #fff; line-height: 1.55; }
.doc-title { text-align: center; margin-bottom: 10px; }
.doc-title .t1 { font-size: 13pt; font-weight: bold; text-transform: uppercase; display: block; }
.doc-title .t2 { font-size: 12pt; font-weight: bold; text-transform: uppercase; display: block; margin-top: 2px; }
.doc-title .t3 { font-size: 11pt; font-weight: normal; display: block; margin-top: 3px; }
/* A4=210mm, margin 25mm×2=50mm → konten=160mm */
.tc { width: 100%; border-collapse: collapse; table-layout: fixed; margin-bottom: 0; }
.tc td { width: 50%; vertical-align: top; text-align: justify; padding: 0 15px 0 0; font-size: 11pt; line-height: 1.55; word-wrap: break-word; overflow-wrap: break-word; }
.tc td.r { padding: 0 0 0 15px; }
/* Two-col via float untuk konten pasal agar DomPDF bisa break bebas */
.row2 { width: 100%; overflow: hidden; margin-bottom: 0; }
.col-id { float: left; width: 47%; padding-right: 3%; text-align: justify; font-size: 11pt; line-height: 1.55; }
.col-en { float: right; width: 47%; padding-left: 3%; text-align: justify; font-size: 11pt; line-height: 1.55; }
.clearfix { clear: both; }
p { text-align: justify; margin-bottom: 4px; font-size: 11pt; line-height: 1.55; }
.sub { margin: 1px 0 2px 14px; font-size: 10.5pt; line-height: 1.5; }
.gap4  { height: 4px; }
.gap8  { height: 8px; }
.gap12 { height: 12px; }
.gap18 { height: 18px; }
.sline { border-top: 1px solid #000; width: 200px; margin-top: 45px; margin-bottom: 4px; }
.pgn { position: fixed; bottom: 4mm; left: 0; right: 0; text-align: center; font-size: 10pt; }
.pgn:after { content: counter(page); }
</style>
</head>
<body>
<?php
use Carbon\Carbon;
use App\Helpers\KontrakHelper;
Carbon::setLocale('id');

$tgl    = Carbon::parse($kontrak->tanggal_kontrak);
// Format terbilang untuk pembukaan kontrak
$tglTerbilangId = KontrakHelper::formatTanggalTerbilang($tgl, 'id');
$tglTerbilangEn = KontrakHelper::formatTanggalTerbilang($tgl, 'en');
Carbon::setLocale('id');

$dV = $kontrak->durasi_value  ?? '';
$dS = $kontrak->durasi_satuan ? ucfirst($kontrak->durasi_satuan) : '';

$mulaiId   = $kontrak->tanggal_kontrak ? Carbon::parse($kontrak->tanggal_kontrak)->isoFormat('D MMMM YYYY') : '..........';
$selesaiId = $kontrak->tanggal_selesai ? Carbon::parse($kontrak->tanggal_selesai)->isoFormat('D MMMM YYYY') : '..........';
$mulaiEn   = $kontrak->tanggal_kontrak ? Carbon::parse($kontrak->tanggal_kontrak)->locale('en')->isoFormat('D MMMM YYYY') : '..........';
$selesaiEn = $kontrak->tanggal_selesai ? Carbon::parse($kontrak->tanggal_selesai)->locale('en')->isoFormat('D MMMM YYYY') : '..........';
Carbon::setLocale('id');

$namaPerush   = $setting->nama_perusahaan    ?? 'PT. Anugerah Panca Yoga';
$alamatPerush = $setting->alamat             ?? 'Jl. Catur No. 16, Menteng Dalam, Tebet, Jakarta Selatan 12870';
$telpPerush   = $setting->telepon            ?? '021 - 83792927';
$faxPerush    = $setting->fax                ?? '021 - 8354565';
$namaBank     = $setting->nama_bank          ?? 'BCA';
$noRek        = $setting->nomor_rekening     ?? '272-1420-878';
$atasNama     = strtoupper($kontrak->pihak_pertama ?? $namaPerush);

$ttdId = $tgl->isoFormat('D MMMM YYYY');
$ttdEn = $tgl->locale('en')->isoFormat('D MMMM YYYY');
Carbon::setLocale('id');

$pihak1Jabatan = 'General Manager';
$pihak1KTP     = $kontrak->contact_pertama ?? '…………………………………';

$namaP2   = $kontrak->pihak_kedua
            ?: ($kontrak->penawaran->customer_name ?? null)
            ?: ($kontrak->penawaran->kepada ?? '…………………………………');
$alamatP2 = ($kontrak->alamat_kedua ?: null) ?? ($kontrak->penawaran->alamat ?? null);
$noktp2   = ($kontrak->no_ktp_kedua ?: null) ?? ($kontrak->penawaran->no_ktp ?? null);

if (!$alamatP2 || !$noktp2) {
    $pelP2 = \App\Models\Pelanggan::where('nama_pelanggan', $kontrak->pihak_kedua ?? '')->first();
    if (!$pelP2 && !empty($kontrak->penawaran->customer_name))
        $pelP2 = \App\Models\Pelanggan::where('nama_pelanggan', $kontrak->penawaran->customer_name)->first();
    if (!$pelP2 && !empty($kontrak->penawaran->kepada))
        $pelP2 = \App\Models\Pelanggan::where('nama_pelanggan', $kontrak->penawaran->kepada)->first();
    $alamatP2 = $alamatP2 ?? $pelP2?->alamat ?? '…………………………………………………………………………';
    $noktp2   = $noktp2   ?? $pelP2?->no_ktp ?? '……………………………………';
}

$ppn = $setting->ppn_default ?? 11;
$pph = $setting->pph_default ?? 2;
$durasiStr = ($dV && $dS) ? "$dV $dS" : '…………';

$ph = [
    '{DURASI}'             => $durasiStr,
    '{TANGGAL_MULAI}'      => $mulaiId,
    '{TANGGAL_SELESAI}'    => $selesaiId,
    '{TANGGAL_MULAI_EN}'   => $mulaiEn,
    '{TANGGAL_SELESAI_EN}' => $selesaiEn,
    '{PPN}'                => $ppn,
    '{PPH}'                => $pph,
    '{NAMA_BANK}'          => $namaBank,
    '{NO_REKENING}'        => $noRek,
    '{ATAS_NAMA}'          => $atasNama,
    '{NAMA_PERUSAHAAN}'    => $namaPerush,
    '{ALAMAT_PERUSAHAAN}'  => $alamatPerush,
    '{TELEPON_PERUSAHAAN}' => $telpPerush,
    '{FAX_PERUSAHAAN}'     => $faxPerush,
    '{NAMA_PIHAK_KEDUA}'   => $namaP2,
    '{ALAMAT_PIHAK_KEDUA}' => $alamatP2,
    '{KONTAK_PIHAK_KEDUA}' => $kontrak->contact_kedua ?? '…..........................',
];
$rp = function(string $t) use ($ph) {
    return str_replace(array_keys($ph), array_values($ph), $t);
};

// ── Parse plain text → array pasal terstruktur ──
// nomor pasal (int) => ['judul'=>str, 'items'=>[...]]
$parsePasal = function(string $raw) use ($rp) {
    $pasals = [];
    $curNum = null;
    $cur    = null;
    foreach (explode("\n", $raw) as $line) {
        $tr = trim($line);
        // "PASAL N" atau "ARTICLE N"
        if (preg_match('/^(?:PASAL|ARTICLE)\s+(\d+)$/i', $tr, $m)) {
            if ($cur !== null) $pasals[$curNum] = $cur;
            $curNum = (int)$m[1];
            $cur    = ['judul' => $tr, 'items' => []];
            continue;
        }
        if ($cur === null) { $curNum = 0; $cur = ['judul' => '', 'items' => []]; }
        // Sub-judul: semua caps, sebelum ada item
        if (strtoupper($tr) === $tr && strlen($tr) > 2
            && empty($cur['items'])
            && !preg_match('/^\d+\./', $tr)
            && !preg_match('/^[a-z]\./', $tr)
            && !preg_match('/^-/', $tr)) {
            $cur['judul'] .= "\n" . $tr;
            continue;
        }
        // Baris kosong → simpan sebagai blank
        if ($tr === '') {
            $cur['items'][] = ['type' => 'blank'];
            continue;
        }
        // Poin bernomor
        if (preg_match('/^(\d+|[a-z])\.\s+(.+)/u', $tr, $m)) {
            $cur['items'][] = ['type' => 'poin', 'num' => $m[1], 'text' => $rp($m[2])];
            continue;
        }
        // Sub-poin
        if (preg_match('/^-\s+(.+)/u', $tr, $m)) {
            $cur['items'][] = ['type' => 'sub', 'text' => $rp($m[1])];
            continue;
        }
        // ── Special case: "Dan tidak termasuk" atau "And exclude" / "And does not include" ──
        // Treat as separate text item, not as continuation
        if (preg_match('/^Dan tidak termasuk\s*:?$/i', $tr) || 
            preg_match('/^And exclude\s*:?$/i', $tr) ||
            preg_match('/^And does not include\s*:?$/i', $tr)) {
            $cur['items'][] = ['type' => 'teks', 'text' => $rp($tr)];
            continue;
        }
        // Baris lanjutan — cari poin terakhir (lewati sub di antaranya, stop di blank)
        $lastPoinIdx = null;
        for ($li = count($cur['items']) - 1; $li >= 0; $li--) {
            if ($cur['items'][$li]['type'] === 'poin') { $lastPoinIdx = $li; break; }
            if ($cur['items'][$li]['type'] === 'blank') break;
        }
        if ($lastPoinIdx !== null) {
            $cur['items'][$lastPoinIdx]['text'] .= "\n" . $rp($tr);
            continue;
        }
        // Teks biasa
        $cur['items'][] = ['type' => 'teks', 'text' => $rp($tr)];
    }
    if ($cur !== null) $pasals[$curNum] = $cur;
    return $pasals;
};

// ── Label Pasal 9 yang diikuti nama (tidak bold) ──
$pasal9Labels = ['PIHAK PERTAMA', 'PIHAK KEDUA', 'THE FIRST PARTY', 'THE SECOND PARTY'];

// ── Render satu item → HTML ──
$renderItem = function(array $item, bool $prevIsLabel = false) use ($pasal9Labels) {
    if ($item['type'] === 'blank') {
        return '<p style="margin:4px 0;"> </p>';
    }
    $raw = $item['text'] ?? '';
    // Hilangkan baris yang dimulai dengan "Hp."
    if (preg_match('/^Hp\./i', trim($raw))) {
        return '';
    }
    if ($item['type'] === 'poin') {
        $n     = htmlspecialchars($item['num'] ?? '');
        $lines = explode("\n", $raw);
        $first = htmlspecialchars(array_shift($lines));
        $rest  = '';
        foreach ($lines as $ln) {
            $ln = trim($ln);
            if ($ln === '') continue;
            $rest .= '<br>' . htmlspecialchars($ln);
        }
        // Gunakan div+span (bukan nested table) agar DomPDF tidak error hitung tinggi
        return '<div style="margin:0 0 3px 0;overflow:hidden;">'
             . '<span style="float:left;width:18px;vertical-align:top;">' . $n . '.</span>'
             . '<span style="display:block;margin-left:18px;text-align:justify;">' . $first . $rest . '</span>'
             . '</div>';
    }
    if ($item['type'] === 'sub') {
        // ── Special case: "Dan tidak termasuk" atau "And exclude" / "And does not include" ──
        $trimmed = trim($raw);
        if (preg_match('/^Dan tidak termasuk\s*:?$/i', $trimmed) || 
            preg_match('/^And exclude\s*:?$/i', $trimmed) ||
            preg_match('/^And does not include\s*:?$/i', $trimmed)) {
            return '<p style="margin:10px 0 4px 14px;font-weight:normal;">' . htmlspecialchars($raw) . '</p>';
        }
        // Regular sub-item — float dash agar tidak ikut justify
        return '<div style="margin:2px 0 2px 14px;overflow:hidden;font-size:10.5pt;line-height:1.5;">'
             . '<span style="float:left;width:12px;">-</span>'
             . '<span style="display:block;margin-left:12px;text-align:left;">' . htmlspecialchars($raw) . '</span>'
             . '</div>';
    }
    // ── Handle type 'teks' ──
    // Special case: "Dan tidak termasuk" atau "And exclude" / "And does not include"
    $trimmed = trim($raw);
    if (preg_match('/^Dan tidak termasuk\s*:?$/i', $trimmed) || 
        preg_match('/^And exclude\s*:?$/i', $trimmed) ||
        preg_match('/^And does not include\s*:?$/i', $trimmed)) {
        return '<p style="margin:10px 0 4px 0;font-weight:normal;">' . htmlspecialchars($raw) . '</p>';
    }
    // teks all-caps → bold (kecuali baris tepat setelah label Pasal 9)
    if (strtoupper($raw) === $raw && strlen(trim($raw)) > 3) {
        if ($prevIsLabel) {
            return '<p>' . htmlspecialchars($raw) . '</p>';
        }
        return '<p style="font-weight:bold;">' . htmlspecialchars($raw) . '</p>';
    }
    // format "Label : Nilai" → bold bagian nilai
    if (preg_match('/^(.+?)\s*:\s*(.+)$/', $trimmed, $m)) {
        return '<p>' . htmlspecialchars($m[1]) . ' : <strong>' . htmlspecialchars($m[2]) . '</strong></p>';
    }
    return '<p>' . htmlspecialchars($raw) . '</p>';
};

// ── Render format lama (pasal JSON) ──
$renderPoin = function(array $poinArr, string $lang, string $tipe, callable $rp) {
    $out = '';
    if ($tipe === 'paragraf') {
        foreach ($poinArr as $p) {
            $lines = explode("\n", $rp($p[$lang] ?? ''));
            foreach ($lines as $idx => $line) {
                $tr = trim($line);
                if ($tr === '') { $out .= '<div class="gap4"></div>'; continue; }
                if ($idx > 0 && preg_match('/^-\s+(.+)/u', $tr, $m))
                    $out .= '<p class="sub">- ' . htmlspecialchars($m[1]) . '</p>';
                elseif ($idx > 0 && preg_match('/^[A-Za-z]\.\s/', $tr))
                    $out .= '<p class="sub">' . htmlspecialchars($tr) . '</p>';
                else
                    $out .= '<p>' . htmlspecialchars($tr) . '</p>';
            }
            $out .= '<div class="gap4"></div>';
        }
    } else {
        foreach ($poinArr as $pi => $p) {
            $lines    = explode("\n", $rp($p[$lang] ?? ''));
            $mt       = array_shift($lines);
            $subLines = array_filter($lines, function($l) { return trim($l) !== ''; });
            $out .= '<div style="margin:0 0 3px 0;overflow:hidden;">'
                  . '<span style="float:left;width:20px;">' . ($pi+1) . '.</span>'
                  . '<span style="display:block;margin-left:20px;text-align:justify;">' . htmlspecialchars($mt);
            foreach ($subLines as $sl) {
                $out .= '<br><span style="padding-left:10px;font-size:10.5pt;">'
                      . htmlspecialchars(ltrim($sl)) . '</span>';
            }
            $out .= '</span></div>';
        }
    }
    return $out;
};

$useNewFormat = !empty($kontrak->ketentuan_id) || !empty($kontrak->ketentuan_en);

if ($useNewFormat) {
    $rawId      = $rp($kontrak->ketentuan_id ?? KontrakHelper::defaultPlainText('id'));
    $rawEn      = $rp($kontrak->ketentuan_en ?? KontrakHelper::defaultPlainText('en'));
    $pasalsId   = $parsePasal($rawId);
    $pasalsEn   = $parsePasal($rawEn);
    $nomorPasal = array_unique(array_merge(array_keys($pasalsId), array_keys($pasalsEn)));
    sort($nomorPasal);
    $pasalKetentuan = [];
} else {
    $pasalKetentuan = $kontrak->pasal_ketentuan ?: KontrakHelper::defaultPasalKetentuan();
    $pasalsId = $pasalsEn = [];
    $nomorPasal = [];
}
?>

<div class="doc-title">
    <span class="t1">PERJANJIAN SEWA MENYEWA KENDARAAN</span>
    <span class="t2">CAR RENTAL AGREEMENT</span>
    <span class="t3">NO : <?php echo e($kontrak->no_kontrak); ?></span>
</div>

<table class="tc"><tr>
    <td><p>Pada hari ini, <?php echo e($tglTerbilangId); ?>, kami yang bertanda tangan dibawah ini, masing-masing:</p></td>
    <td class="r"><p>On this day, <?php echo e($tglTerbilangEn); ?>, we the undersigned, respectively:</p></td>
</tr></table>
<div class="gap8"></div>

<table class="tc"><tr>
    <td><p><strong>1. <?php echo e($namaPerush); ?>,</strong> suatu perseroan terbatas yang memiliki kantor terdaftar di <?php echo e($alamatPerush); ?>, dalam hal ini diwakili oleh <?php echo e($kontrak->pihak_pertama); ?>, jabatan <?php echo e($pihak1Jabatan); ?>, pemegang KTP No. <?php echo e($pihak1KTP); ?>, selanjutnya disebut "Pihak Pertama"; dan</p></td>
    <td class="r"><p><strong>1. <?php echo e($namaPerush); ?>,</strong> a limited liability company, having its registered office at <?php echo e($alamatPerush); ?>, in this matter represented by <?php echo e($kontrak->pihak_pertama); ?>, acting as <?php echo e($pihak1Jabatan); ?>, a holder of identity card no. <?php echo e($pihak1KTP); ?>, hereinafter referred to as the "First Party"; and</p></td>
</tr></table>
<div class="gap8"></div>

<table class="tc"><tr>
    <?php
    $isPihak2Perusahaan = strtolower($kontrak->jenis_pelanggan ?? 'perorangan') === 'perusahaan';
    $perwakilan2 = $kontrak->perwakilan_pihak_kedua ?? null;
    $jabatan2    = $kontrak->jabatan_pihak_kedua ?? null;
    ?>

    <?php if($isPihak2Perusahaan && $perwakilan2 && $jabatan2): ?>
        
        <td><p><strong>2. <?php echo e($namaP2); ?>,</strong> suatu perseroan terbatas yang memiliki kantor terdaftar di <?php echo e($alamatP2); ?>, dalam hal ini diwakili oleh <strong><?php echo e($perwakilan2); ?></strong> dalam jabatannya selaku <?php echo e($jabatan2); ?>, pemegang KTP No. <?php echo e($noktp2); ?>, selanjutnya disebut sebagai "Pihak Kedua".</p></td>
        <td class="r"><p><strong>2. <?php echo e($namaP2); ?>,</strong> a limited liability company having its registered office at <?php echo e($alamatP2); ?>, in this matter represented by <strong><?php echo e($perwakilan2); ?></strong>, a holder of passport no. or Kitas no. <?php echo e($noktp2); ?>, acting as <?php echo e($jabatan2); ?>, hereinafter referred to as the "Second Party".</p></td>
    <?php elseif($isPihak2Perusahaan): ?>
        
        <td><p><strong>2. <?php echo e($namaP2); ?>,</strong> suatu perseroan terbatas yang memiliki kantor terdaftar di <?php echo e($alamatP2); ?>, pemegang KTP No. <?php echo e($noktp2); ?>, selanjutnya disebut sebagai "Pihak Kedua".</p></td>
        <td class="r"><p><strong>2. <?php echo e($namaP2); ?>,</strong> a limited liability company, having its registered office at <?php echo e($alamatP2); ?>, holder of identity card no. <?php echo e($noktp2); ?>, hereinafter referred to as the "Second Party".</p></td>
    <?php else: ?>
        
        <td><p><strong>2. <?php echo e($namaP2); ?>,</strong> yang beralamat di <?php echo e($alamatP2); ?>, pemegang KTP No. <?php echo e($noktp2); ?>, selanjutnya disebut sebagai "Pihak Kedua".</p></td>
        <td class="r"><p><strong>2. <?php echo e($namaP2); ?>,</strong> domiciled at <?php echo e($alamatP2); ?>, holder of identity card no. <?php echo e($noktp2); ?>, hereinafter referred to as the "Second Party".</p></td>
    <?php endif; ?>
</tr></table>
<div class="gap8"></div>

<table class="tc"><tr>
    <td><p>Para Pihak sepakat untuk mengadakan Perjanjian Sewa Menyewa Kendaraan ('Perjanjian') dengan kondisi sebagai berikut:</p></td>
    <td class="r"><p>The Parties hereby agree to enter into the Car Rental Agreement ('Agreement') under the following terms and condition:</p></td>
</tr></table>
<div class="gap12"></div>

<?php
// ── Bangun seluruh HTML ketentuan di PHP (hindari @for/@else konflik Blade) ──
$htmlKetentuan = '';

if ($useNewFormat) {
    foreach ($nomorPasal as $idx => $num) {
        $pId = isset($pasalsId[$num]) ? $pasalsId[$num] : ['judul' => '', 'items' => []];
        $pEn = isset($pasalsEn[$num]) ? $pasalsEn[$num] : ['judul' => '', 'items' => []];

        $judulIdParts = array_filter(array_map('trim', explode("\n", $pId['judul'])));
        $judulEnParts = array_filter(array_map('trim', explode("\n", $pEn['judul'])));

        if ($idx > 0) $htmlKetentuan .= '<div class="gap18"></div>';

        // Judul pasal
        $htmlKetentuan .= '<div class="row2">'
            . '<div class="col-id" style="text-align:center;font-weight:bold;padding-bottom:2px;">'
            . implode('<br>', array_map('htmlspecialchars', $judulIdParts))
            . '</div>'
            . '<div class="col-en" style="text-align:center;font-weight:bold;padding-bottom:2px;">'
            . implode('<br>', array_map('htmlspecialchars', $judulEnParts))
            . '</div>'
            . '<div class="clearfix"></div></div>';

        // Render seluruh isi ID dan EN dalam div float — bebas break halaman
        $htmlColId = '';
        $prevIsLabel = false;
        foreach ($pId['items'] as $iId) {
            $htmlColId .= $renderItem($iId, $prevIsLabel);
            $prevIsLabel = ($iId['type'] === 'teks' && in_array(trim($iId['text'] ?? ''), $pasal9Labels));
        }
        $htmlColEn = '';
        $prevIsLabel = false;
        foreach ($pEn['items'] as $iEn) {
            $htmlColEn .= $renderItem($iEn, $prevIsLabel);
            $prevIsLabel = ($iEn['type'] === 'teks' && in_array(trim($iEn['text'] ?? ''), $pasal9Labels));
        }

        $htmlKetentuan .= '<div class="row2">'
            . '<div class="col-id">' . $htmlColId . '</div>'
            . '<div class="col-en">' . $htmlColEn . '</div>'
            . '<div class="clearfix"></div></div>';
    }
} else {
    foreach ($pasalKetentuan as $pi => $pasal) {
        $jId   = strtoupper(str_replace("\n", '<br>', $pasal['judul_id'] ?? ''));
        $jEn   = strtoupper(str_replace("\n", '<br>', $pasal['judul_en'] ?? ''));
        $poinId = $renderPoin($pasal['poin'] ?? [], 'id', $pasal['tipe'] ?? 'list', $rp);
        $poinEn = $renderPoin($pasal['poin'] ?? [], 'en', $pasal['tipe'] ?? 'list', $rp);

        if ($pi > 0) $htmlKetentuan .= '<div class="gap18"></div>';

        $htmlKetentuan .= '<div class="row2">'
            . '<div class="col-id" style="text-align:center;font-weight:bold;padding-bottom:2px;">' . $jId . '</div>'
            . '<div class="col-en" style="text-align:center;font-weight:bold;padding-bottom:2px;">' . $jEn . '</div>'
            . '<div class="clearfix"></div></div>';

        $htmlKetentuan .= '<div class="row2">'
            . '<div class="col-id">' . $poinId . '</div>'
            . '<div class="col-en">' . $poinEn . '</div>'
            . '<div class="clearfix"></div></div>';
    }
}
?>

<?php echo $htmlKetentuan; ?>


<div class="gap18"></div>

<div style="page-break-inside: avoid; break-inside: avoid;">

    <table class="tc"><tr>
        <td><p>Jakarta, <?php echo e($ttdId); ?></p></td>
        <td class="r"><p>Jakarta, <?php echo e($ttdEn); ?></p></td>
    </tr></table>
    <div class="gap8"></div>
    <table class="tc"><tr>
        <td><p>PIHAK PERTAMA/THE FIRST PARTY</p></td>
        <td class="r"><p>PIHAK KEDUA/THE SECOND PARTY</p></td>
    </tr></table>
    <table class="tc"><tr>
        <td><div class="sline"></div><p><?php echo e($kontrak->pihak_pertama); ?></p></td>
        <td class="r"><div class="sline"></div><p><?php echo e($namaP2); ?></p></td>
    </tr></table>

</div>

<div class="pgn"></div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/kontrak/draft_pdf.blade.php ENDPATH**/ ?>