<?php $__env->startSection('title', 'Detail Invoice - ' . $invoice->invoice_no); ?>

<?php $__env->startSection('content'); ?>
<div class="p-5">

    <?php if(session('success')): ?>
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-700">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    
    <div class="bg-white rounded-xl shadow mb-5">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b p-5">
            <div>
                <h2 class="text-2xl font-bold text-gray-800"><?php echo e($invoice->invoice_no); ?></h2>
                <p class="text-sm text-gray-500 mt-0.5"><?php echo e($invoice->customer_name); ?> &mdash; <?php echo e(optional($invoice->invoice_date)->format('d M Y')); ?></p>
            </div>
            <div class="flex gap-2 flex-wrap">
                <a href="<?php echo e(route('invoices.index')); ?>" 
                   class="inline-flex items-center gap-2 bg-gray-500 hover:bg-gray-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
                <a href="<?php echo e(route('invoices.print', $invoice->id)); ?>" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-red-500 text-red-500 rounded-lg bg-transparent hover:bg-red-500 hover:text-white transition-colors">
                    <i class="fa fa-file-pdf text-xs"></i> Preview PDF
                </a>
                <form action="<?php echo e(route('invoices.email', $invoice->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                        <i class="fa fa-envelope"></i> Kirim Email
                    </button>
                </form>
            </div>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-0 divide-x divide-y md:divide-y-0">
            <div class="px-5 py-4">
                <p class="text-xs text-gray-400 mb-1">PPN / PPh</p>
                <p class="text-sm font-semibold text-gray-800"><?php echo e($invoice->ppn ?? 0); ?>% / <?php echo e($invoice->pph ?? 0); ?>%</p>
            </div>
            <div class="px-5 py-4">
                <p class="text-xs text-gray-400 mb-1">Status Invoice</p>
                <?php
                    $warna = match($invoice->status) {
                        'lunas'   => 'green', 'partial' => 'yellow',
                        'overdue' => 'red',   default   => 'gray',
                    };
                ?>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-<?php echo e($warna); ?>-100 text-<?php echo e($warna); ?>-700">
                    <i class="fa fa-circle text-[6px]"></i>
                    <?php echo e(strtoupper($invoice->status)); ?>

                </span>
            </div>
            <div class="px-5 py-4">
                <p class="text-xs text-gray-400 mb-1">Status Pembayaran</p>
                <?php $wp = $invoice->payment_status === 'paid' ? 'green' : 'orange'; ?>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-<?php echo e($wp); ?>-100 text-<?php echo e($wp); ?>-700">
                    <i class="fa fa-<?php echo e($invoice->payment_status === 'paid' ? 'check-circle' : 'clock'); ?> text-xs"></i>
                    <?php echo e(strtoupper($invoice->payment_status)); ?>

                </span>
            </div>
        </div>
    </div>

    
    <?php if($invoice->nama_bank_ppn || $invoice->no_rekening_ppn || $invoice->nama_pemilik_ppn): ?>
    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 rounded-xl shadow mb-5">
        <div class="px-5 py-4 border-b border-green-200 bg-green-100/50">
            <div class="flex items-center gap-2">
                <i class="fa fa-university text-green-600 text-lg"></i>
                <div>
                    <h3 class="text-base font-bold text-gray-800">Informasi Rekening PPN</h3>
                    <p class="text-xs text-gray-600 mt-0.5">Data rekening untuk pembayaran PPN invoice</p>
                </div>
            </div>
        </div>
        <div class="px-5 py-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-xs text-gray-500 mb-1 font-medium">Nama Bank</p>
                    <p class="text-sm font-semibold text-gray-800">
                        <?php echo e($invoice->nama_bank_ppn ?: '-'); ?>

                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1 font-medium">Nomor Rekening</p>
                    <p class="text-sm font-semibold text-gray-800">
                        <?php echo e($invoice->no_rekening_ppn ?: '-'); ?>

                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1 font-medium">Nama Pemilik</p>
                    <p class="text-sm font-semibold text-gray-800">
                        <?php echo e($invoice->nama_pemilik_ppn ?: '-'); ?>

                    </p>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="bg-white rounded-xl shadow">
        <div class="flex items-center justify-between px-5 py-4 border-b">
            <div>
                <h3 class="text-base font-bold text-gray-800">Periode & Remaks</h3>
                <p class="text-xs text-gray-400 mt-0.5">Kelola rincian periode dan item tagihan invoice</p>
            </div>
            <!-- <div class="flex gap-2">
                
                <button id="btnAutoGeneratePeriode"
                    class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                    <i class="fa fa-magic"></i> Auto-Generate Periode
                </button>
                <button id="btnTambahPeriode"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                    <i class="fa fa-plus"></i> Tambah Periode
                </button>
            </div> -->
        </div>

        
        <div id="periodeList" class="divide-y">
            
        </div>

        
        <div class="border-t px-5 py-4">
            <div class="flex justify-end">
                <table class="text-sm">
                    <tr>
                        <td class="text-gray-500 pr-8 py-1">Total</td>
                        <td class="text-right font-semibold text-gray-800 min-w-[130px]" id="summaryTotal">Rp 0</td>
                    </tr>
                    <tr>
                        <td class="text-gray-500 pr-8 py-1">PPN <?php echo e($invoice->ppn ?? 0); ?>%</td>
                        <td class="text-right text-gray-800" id="summaryPpn">-</td>
                    </tr>
                    <tr>
                        <td class="text-gray-500 pr-8 py-1">Sub Total</td>
                        <td class="text-right text-gray-800" id="summarySubTotal">Rp 0</td>
                    </tr>
                    <tr>
                        <td class="text-gray-500 pr-8 py-1">PPh <?php echo e($invoice->pph ?? 0); ?>%</td>
                        <td class="text-right text-gray-800" id="summaryPph">-</td>
                    </tr>
                    <tr class="border-t">
                        <td class="text-gray-800 font-bold pr-8 py-2">Total Invoice</td>
                        <td class="text-right font-bold text-blue-700 text-base" id="summaryGrand">Rp 0</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

</div>


<div id="modalPeriode" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4">
        <div class="flex items-center justify-between px-6 py-4 border-b">
            <h3 id="modalPeriodeTitle" class="text-base font-bold text-gray-800">Tambah Periode</h3>
            <button type="button" id="closeModalPeriode" class="text-gray-400 hover:text-red-500">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <input type="hidden" id="editPeriodeId" value="">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Awal <span class="text-red-500">*</span></label>
                <input type="date" id="periodeAwal"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Akhir</label>
                <input type="date" id="periodeAkhir"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
            </div>
        </div>
        <div class="border-t px-6 py-4 flex justify-end gap-2">
            <button type="button" id="closeModalPeriode2"
                class="px-4 py-2 text-sm text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">Batal</button>
            <button type="button" id="savePeriode"
                class="px-5 py-2 text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-xl">Simpan</button>
        </div>
    </div>
</div>


<div id="modalRemak" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4">
        <div class="flex items-center justify-between px-6 py-4 border-b">
            <h3 id="modalRemakTitle" class="text-base font-bold text-gray-800">Tambah Remaks</h3>
            <button type="button" id="closeModalRemak" class="text-gray-400 hover:text-red-500">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <input type="hidden" id="editRemakId" value="">
            <input type="hidden" id="currentPeriodeId" value="">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keterangan (Remaks) <span class="text-red-500">*</span></label>
                <textarea id="remakText" rows="3"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"
                    placeholder="Contoh: Sewa Mobil Innova Reborn Nopol B 2471 SYM"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">QTY <span class="text-red-500">*</span></label>
                    <input type="number" id="remakQty" value="1" min="1"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Harga (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" id="remakPrice" value="0" min="0"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
            </div>
        </div>
        <div class="border-t px-6 py-4 flex justify-end gap-2">
            <button type="button" id="closeModalRemak2"
                class="px-4 py-2 text-sm text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">Batal</button>
            <button type="button" id="saveRemak"
                class="px-5 py-2 text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-xl">Simpan</button>
        </div>
    </div>
</div>


<div class="bg-white rounded-xl shadow mt-5 mx-5">
    <div class="flex items-center justify-between px-5 py-4 border-b">
        <div>
            <h3 class="text-base font-bold text-gray-800">Riwayat Pembayaran</h3>
            <p class="text-xs text-gray-400 mt-0.5">Cicilan pembayaran untuk invoice ini</p>
        </div>
        <?php if(!$isLunas): ?>
            <a href="<?php echo e(route('pembayaran.index', ['invoice_no' => $invoice->invoice_no])); ?>"
                class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                <i class="fa fa-plus"></i> Tambah Pembayaran
            </a>
        <?php else: ?>
            <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 text-sm font-semibold px-4 py-2 rounded-lg">
                <i class="fa fa-check-circle"></i> Sudah Lunas
            </span>
        <?php endif; ?>
    </div>

    
    <div class="grid grid-cols-3 divide-x border-b">
        <div class="px-5 py-4">
            <p class="text-xs text-gray-400 mb-0.5">Total Invoice</p>
            <p class="text-sm font-bold text-gray-800">Rp <?php echo e(number_format($invoiceTotal, 0, ',', '.')); ?></p>
        </div>
        <div class="px-5 py-4">
            <p class="text-xs text-gray-400 mb-0.5">Total Terbayar</p>
            <div class="flex flex-col gap-0.5">
                <p class="text-sm font-bold text-green-600">Rp <?php echo e(number_format($totalPaid, 0, ',', '.')); ?></p>
                <p class="text-xs text-gray-500">
                    (PPN <?php echo e(number_format($invoice->ppn ?? 0, 2)); ?>%, PPh <?php echo e(number_format($invoice->pph ?? 0, 2)); ?>%)
                </p>
            </div>
        </div>
        <div class="px-5 py-4">
            <p class="text-xs text-gray-400 mb-0.5">Sisa Tagihan</p>
            <p class="text-sm font-bold <?php echo e($remaining > 0 ? 'text-red-600' : 'text-green-600'); ?>">
                Rp <?php echo e(number_format($remaining, 0, ',', '.')); ?>

            </p>
        </div>
    </div>

    
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">No</th>
                    <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Transaction ID</th>
                    <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Tanggal</th>
                    <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Metode</th>
                    <th class="text-right text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Jumlah</th>
                    <th class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Bukti</th>
                    <th class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $sc = match($pay->status) {
                            'Verified' => 'bg-green-100 text-green-700',
                            'Pending'  => 'bg-yellow-100 text-yellow-700',
                            'Rejected' => 'bg-red-100 text-red-700',
                            default    => 'bg-gray-100 text-gray-600',
                        };
                    ?>
                    <tr class="border-t border-gray-50 odd:bg-white even:bg-gray-50 hover:bg-blue-50/40 transition-colors">
                        <td class="px-4 py-3 text-xs text-gray-400"><?php echo e($i + 1); ?></td>
                        <td class="px-4 py-3">
                            <span class="font-mono text-xs text-blue-700 bg-blue-50 px-2 py-0.5 rounded"><?php echo e($pay->transaction_id); ?></span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            <?php echo e(\Carbon\Carbon::parse($pay->payment_date)->format('d M Y')); ?>

                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700"><?php echo e($pay->method); ?></td>
                        <td class="px-4 py-3 text-right font-bold text-green-700">
                            Rp <?php echo e(number_format($pay->amount, 0, ',', '.')); ?>

                        </td>
                        <td class="px-4 py-3 text-center">
                            <?php if($pay->file_pembayaran): ?>
                                <a href="<?php echo e(asset($pay->file_pembayaran)); ?>" target="_blank"
                                    class="inline-flex items-center gap-1.5 text-xs px-2.5 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 transition-colors max-w-xs">
                                    <i class="fa fa-file text-xs flex-shrink-0"></i>
                                    <span class="truncate"><?php echo e($pay->file_pembayaran_name ?? basename($pay->file_pembayaran)); ?></span>
                                </a>
                            <?php else: ?>
                                <span class="text-gray-400 text-xs">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold <?php echo e($sc); ?>">
                                <?php echo e($pay->status); ?>

                            </span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-10 text-gray-400 text-sm">
                            <i class="fa fa-inbox text-3xl mb-2 block text-gray-300"></i>
                            Belum ada pembayaran. Klik "Tambah Pembayaran" untuk memulai.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<div id="modalBayar" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl max-h-[95vh] overflow-y-auto">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Tambah Pembayaran</h3>
                <p class="text-xs text-gray-400 mt-0.5">Cicilan untuk <?php echo e($invoice->invoice_no); ?></p>
            </div>
            <button onclick="closeModalBayar()" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50 text-lg leading-none">&times;</button>
        </div>
        <form action="<?php echo e(route('invoices.payments.store', $invoice->id)); ?>" method="POST" enctype="multipart/form-data"
              class="px-6 py-5 space-y-4">
            <?php echo csrf_field(); ?>
            <div class="bg-blue-50 rounded-xl px-4 py-3 flex justify-between items-center">
                <span class="text-xs text-blue-600 font-semibold">Sisa Tagihan</span>
                <span class="text-sm font-bold text-blue-700">Rp <?php echo e(number_format($remaining, 0, ',', '.')); ?></span>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                    Jumlah Pembayaran (Rp) <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">Rp</span>
                    <input type="number" name="amount" required min="1"
                        placeholder="0" value="<?php echo e($invoiceTotal); ?>"
                        class="w-full border border-gray-200 rounded-lg pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <p class="mt-1 text-xs text-gray-400">Total invoice dihitung dari semua periode</p>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                        Tanggal <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="payment_date" required
                        value="<?php echo e(old('payment_date', date('Y-m-d'))); ?>"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                        Metode <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="method" required placeholder="Transfer, Tunai, QRIS"
                        value="<?php echo e(old('method')); ?>"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                    Bukti Pembayaran <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="file" name="file_pembayaran" accept=".pdf,.jpg,.jpeg,.png"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-gray-100">
                <button type="button" onclick="closeModalBayar()"
                    class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 py-2 rounded-xl transition-colors">
                    <i class="fa fa-save text-xs"></i> Simpan Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
// ── Task 5: Modal Pembayaran ──────────────────────────────────
function openModalBayar() {
    const m = document.getElementById('modalBayar');
    if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
}
function closeModalBayar() {
    const m = document.getElementById('modalBayar');
    if (m) { m.classList.add('hidden'); m.classList.remove('flex'); }
}
document.addEventListener('DOMContentLoaded', function () {
    const m = document.getElementById('modalBayar');
    if (m) m.addEventListener('click', function(e) { if (e.target === m) closeModalBayar(); });
    // Auto-buka jika ada error dari form pembayaran
    <?php if($errors->any() && old('amount')): ?>
    openModalBayar();
    <?php endif; ?>
});
// ─────────────────────────────────────────────────────────────

const INVOICE_ID    = <?php echo e($invoice->id); ?>;
const PPN_PCT       = <?php echo e(floatval($invoice->ppn ?? 0)); ?>;
const PPH_PCT       = <?php echo e(floatval($invoice->pph ?? 0)); ?>;
const BASE_URL      = '/admin/invoices/' + INVOICE_ID + '/periodes';
const CSRF          = '<?php echo e(csrf_token()); ?>';
const VERIFIED_COUNT = <?php echo e($verifiedCount); ?>;

// ============================================================
//  HELPERS
// ============================================================
function rp(n) {
    return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
}

function formatDate(dateStr) {
    if (!dateStr) return '';
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
}

function openModal(el)  { el.classList.remove('hidden'); el.classList.add('flex'); }
function closeModal(el) { el.classList.add('hidden');    el.classList.remove('flex'); }

async function apiFetch(url, method = 'GET', body = null) {
    const opts = {
        method,
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
    };
    if (body) opts.body = JSON.stringify(body);
    const res = await fetch(url, opts);
    const json = await res.json();
    if (!res.ok) throw new Error(json.message ?? 'Terjadi kesalahan.');
    return json;
}

// ============================================================
//  RENDER
// ============================================================
function calcSubtotal(remaks) {
    return remaks.reduce((s, r) => s + (r.qty ?? 1) * (r.price ?? 0), 0);
}

function renderSummary(allPeriodes) {
    const total       = allPeriodes.reduce((s, p) => s + calcSubtotal(p.remaks ?? []), 0);
    const ppnNom      = Math.round(total * PPN_PCT / 100);
    const subAfterPpn = total + ppnNom;
    const pphNom      = Math.round(total * PPH_PCT / 100);
    // PPh hanya pajangan, tidak mengurangi grand total
    const grand       = subAfterPpn;

    document.getElementById('summaryTotal').textContent    = total.toLocaleString('id-ID');
    document.getElementById('summaryPpn').textContent      = ppnNom > 0 ? ppnNom.toLocaleString('id-ID') : '-';
    document.getElementById('summarySubTotal').textContent = subAfterPpn.toLocaleString('id-ID');
    document.getElementById('summaryPph').textContent      = pphNom > 0 ? pphNom.toLocaleString('id-ID') : '-';
    document.getElementById('summaryGrand').textContent    = rp(grand);
}

function renderRemakRow(r, periodeId) {
    const subtotal = (r.qty ?? 1) * (r.price ?? 0);
    const itemName = r.item_name || r.remaks || '-';  // ✅ Support both old and new field
    return `
        <tr class="border-b border-gray-100 hover:bg-gray-50" id="remak-row-${r.id}">
            <td class="px-4 py-2 text-sm text-gray-700">${itemName}</td>
            <td class="px-4 py-2 text-sm text-center text-gray-700">${r.qty ?? 1}</td>
            <td class="px-4 py-2 text-sm text-right text-gray-700">${(r.price ?? 0).toLocaleString('id-ID')}</td>
            <td class="px-4 py-2 text-sm text-right text-gray-700">${subtotal.toLocaleString('id-ID')}</td>
            <td class="px-4 py-2 text-center">
                <div class="flex justify-center gap-1" style="display: none;">
                    
                    <button class="editRemakBtn text-yellow-500 hover:text-yellow-600 px-2 py-1 text-xs rounded hover:bg-yellow-50"
                        data-id="${r.id}" data-periode-id="${periodeId}"
                        data-remaks="${(itemName).replace(/"/g, '&quot;')}"
                        data-qty="${r.qty ?? 1}" data-price="${r.price ?? 0}">
                        <i class="fa fa-edit"></i>
                    </button>
                    <button class="deleteRemakBtn text-red-500 hover:text-red-600 px-2 py-1 text-xs rounded hover:bg-red-50"
                        data-id="${r.id}" data-periode-id="${periodeId}">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>`;
}

function renderPeriode(p, index) {
    const remaks   = p.remaks ?? [];
    const subtotal = calcSubtotal(remaks);
    const awal     = formatDate(p.start_date || p.periode_awal);      // ✅ Support both
    const akhir    = (p.end_date || p.periode_akhir) && (p.end_date || p.periode_akhir) !== (p.start_date || p.periode_awal)
        ? formatDate(p.end_date || p.periode_akhir) : '';             // ✅ Support both
    const dateLabel = awal + (akhir ? ' – ' + akhir : '');

    // ✨ Generate periode name dari bulan tanggal awal (FORMAT BARU) ✨
    const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const startDate = new Date(p.start_date || p.periode_awal);       // ✅ Support both
    const monthName = monthNames[startDate.getMonth()];
    const periodeName = `Periode ${monthName}`;

    const isPaid   = index < VERIFIED_COUNT;          // sudah dibayar
    const isActive = index === VERIFIED_COUNT;         // periode aktif sekarang
    const isFuture = index > VERIFIED_COUNT;           // belum saatnya

    // ✨ RENDER DENGAN FORMAT BARU (sama seperti Tab 1 & Tab 2) ✨
    const remakRows = remaks.map(r => renderRemakRow(r, p.id)).join('') || 
        '<tr><td colspan="5" class="text-center py-3 text-gray-400 text-xs italic">Belum ada remark</td></tr>';

    // Status badge - semua dihapus untuk tampilan lebih clean
    let statusBadge = '';
    let headerBg = 'bg-blue-50';
    let borderColor = 'border-gray-200';
    
    if (isPaid) {
        headerBg = 'bg-green-50';
    } else if (isActive) {
        borderColor = 'border-blue-300';
    } else if (isFuture) {
        headerBg = 'bg-gray-50';
    }

    // Action buttons (hidden - read only mode)
    const actionButtons = '';  // ✅ HIDDEN: Tambah Remaks, Edit, Hapus buttons
    /*
    const actionButtons = isActive ? `
        <div class="flex gap-1 flex-shrink-0 ml-3">
            <button class="addRemakBtn text-blue-600 hover:bg-blue-100 px-2 py-1 text-xs rounded font-semibold border border-blue-200"
                data-periode-id="${p.id}">
                <i class="fa fa-plus mr-1"></i>Tambah Remaks
            </button>
            <button class="editPeriodeBtn text-yellow-500 hover:bg-yellow-50 px-2 py-1 text-xs rounded border border-yellow-200"
                data-id="${p.id}" data-awal="${p.start_date || p.periode_awal || ''}" data-akhir="${p.end_date || p.periode_akhir || ''}">
                <i class="fa fa-edit"></i>
            </button>
            <button class="deletePeriodeBtn text-red-500 hover:bg-red-50 px-2 py-1 text-xs rounded border border-red-200"
                data-id="${p.id}">
                <i class="fa fa-trash"></i>
            </button>
        </div>
    ` : '';
    */

    return `
    <div class="border ${borderColor} rounded-xl overflow-hidden mb-3" id="periode-${p.id}">
        <div class="${headerBg} px-4 py-3 flex items-center justify-between border-b ${borderColor}">
            <div class="flex items-center gap-2">
                <i class="fa fa-calendar-alt text-blue-600 text-sm"></i>
                <span class="text-sm font-semibold text-gray-800">${periodeName}</span>
                <span class="text-xs text-gray-500">(${dateLabel})</span>
                ${statusBadge}
            </div>
            ${actionButtons}
        </div>
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-3 py-2 text-left text-[10px] font-semibold uppercase text-gray-500">Remark</th>
                    <th class="px-3 py-2 text-center text-[10px] font-semibold uppercase text-gray-500 w-16">Qty</th>
                    <th class="px-3 py-2 text-right text-[10px] font-semibold uppercase text-gray-500 w-28">Harga</th>
                    <th class="px-3 py-2 text-right text-[10px] font-semibold uppercase text-gray-500 w-28">Subtotal</th>
                    
                    <th class="px-3 py-2 text-center text-[10px] font-semibold uppercase text-gray-500 w-16" style="display: none;">Aksi</th>
                </tr>
            </thead>
            <tbody>${remakRows}</tbody>
        </table>
        <div class="bg-gray-50 px-4 py-2 flex justify-end border-t border-gray-100">
            <span class="text-xs font-bold text-blue-700">Subtotal Periode: ${rp(subtotal)}</span>
        </div>
    </div>`;
}

// ============================================================
//  LOAD DATA
// ============================================================
let allPeriodes = [];

async function loadPeriodes() {
    try {
        allPeriodes = await apiFetch(BASE_URL);
        const list = document.getElementById('periodeList');

        if (allPeriodes.length === 0) {
            list.innerHTML = `
                <div class="px-5 py-10 text-center text-gray-400">
                    <i class="fa fa-calendar-alt text-3xl mb-2 block"></i>
                    Belum ada periode. Klik "Tambah Periode" untuk memulai.
                </div>`;
        } else {
            list.innerHTML = allPeriodes.map((p, index) => renderPeriode(p, index)).join('');
            bindRemakButtons();
        }
        renderSummary(allPeriodes);
    } catch (e) {
        console.error(e);
    }
}

function bindRemakButtons() {
    // Edit remak
    document.querySelectorAll('.editRemakBtn').forEach(btn => {
        btn.addEventListener('click', function () {
            const d = this.dataset;
            document.getElementById('editRemakId').value    = d.id;
            document.getElementById('currentPeriodeId').value = d.periodeId;
            document.getElementById('remakText').value      = d.remaks;
            document.getElementById('remakQty').value       = d.qty;
            document.getElementById('remakPrice').value     = d.price;
            document.getElementById('modalRemakTitle').textContent = 'Edit Remaks';
            openModal(document.getElementById('modalRemak'));
        });
    });

    // Delete remak
    document.querySelectorAll('.deleteRemakBtn').forEach(btn => {
        btn.addEventListener('click', async function () {
            if (!confirm('Hapus remaks ini?')) return;
            const remakId  = this.dataset.id;
            const periodeId = this.dataset.periodeId;
            try {
                await apiFetch(`${BASE_URL}/${periodeId}/remaks/${remakId}`, 'DELETE');
                await loadPeriodes();
            } catch (e) { alert(e.message); }
        });
    });

    // Add remak
    document.querySelectorAll('.addRemakBtn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editRemakId').value    = '';
            document.getElementById('currentPeriodeId').value = this.dataset.periodeId;
            document.getElementById('remakText').value      = '';
            document.getElementById('remakQty').value       = 1;
            document.getElementById('remakPrice').value     = 0;
            document.getElementById('modalRemakTitle').textContent = 'Tambah Remaks';
            openModal(document.getElementById('modalRemak'));
        });
    });

    // Edit periode
    document.querySelectorAll('.editPeriodeBtn').forEach(btn => {
        btn.addEventListener('click', function () {
            const d = this.dataset;
            document.getElementById('editPeriodeId').value = d.id;
            document.getElementById('periodeAwal').value   = d.awal;
            document.getElementById('periodeAkhir').value  = d.akhir;
            document.getElementById('modalPeriodeTitle').textContent = 'Edit Periode';
            openModal(document.getElementById('modalPeriode'));
        });
    });

    // Delete periode
    document.querySelectorAll('.deletePeriodeBtn').forEach(btn => {
        btn.addEventListener('click', async function () {
            if (!confirm('Hapus periode beserta semua remaks-nya?')) return;
            try {
                await apiFetch(`${BASE_URL}/${this.dataset.id}`, 'DELETE');
                await loadPeriodes();
            } catch (e) { alert(e.message); }
        });
    });
}

// ============================================================
//  MODAL PERIODE  +  MODAL REMAK  +  INIT  (dibungkus DOMContentLoaded)
// ============================================================
document.addEventListener('DOMContentLoaded', function () {

// ============================================================
//  AUTO-GENERATE PERIODE
// ============================================================
const btnAutoGenerate = document.getElementById('btnAutoGeneratePeriode');
if (btnAutoGenerate) btnAutoGenerate.onclick = async () => {
    if (!confirm('Auto-generate periode dari data rental?\n\nIni akan MENGHAPUS semua periode yang sudah ada dan membuat periode baru berdasarkan durasi rental (1 bulan per periode, full month).')) {
        return;
    }
    
    try {
        const res = await apiFetch(BASE_URL + '/generate', 'POST');
        alert(res.message || 'Periode berhasil di-generate!');
        await loadPeriodes();
    } catch (e) {
        alert('Gagal generate periode: ' + e.message);
    }
};

const modalPeriode = document.getElementById('modalPeriode');
const btnTambahPeriode = document.getElementById('btnTambahPeriode');
if (btnTambahPeriode) btnTambahPeriode.onclick = () => {
    document.getElementById('editPeriodeId').value = '';
    document.getElementById('periodeAwal').value   = '';
    document.getElementById('periodeAkhir').value  = '';
    document.getElementById('modalPeriodeTitle').textContent = 'Tambah Periode';
    openModal(modalPeriode);
};
document.getElementById('closeModalPeriode')?.addEventListener('click',  () => closeModal(modalPeriode));
document.getElementById('closeModalPeriode2')?.addEventListener('click', () => closeModal(modalPeriode));

document.getElementById('savePeriode')?.addEventListener('click', async () => {
    const id    = document.getElementById('editPeriodeId').value;
    const awal  = document.getElementById('periodeAwal').value;
    const akhir = document.getElementById('periodeAkhir').value;

    if (!awal) { alert('Tanggal awal wajib diisi.'); return; }

    const body = { periode_awal: awal, periode_akhir: akhir || null };

    try {
        if (id) {
            await apiFetch(`${BASE_URL}/${id}`, 'PUT', body);
        } else {
            await apiFetch(BASE_URL, 'POST', body);
        }
        closeModal(modalPeriode);
        await loadPeriodes();
    } catch (e) { alert(e.message); }
});

// ============================================================
//  MODAL REMAK
// ============================================================
const modalRemak = document.getElementById('modalRemak');
document.getElementById('closeModalRemak')?.addEventListener('click',  () => closeModal(modalRemak));
document.getElementById('closeModalRemak2')?.addEventListener('click', () => closeModal(modalRemak));

document.getElementById('saveRemak')?.addEventListener('click', async () => {
    const remakId   = document.getElementById('editRemakId').value;
    const periodeId = document.getElementById('currentPeriodeId').value;
    const remaks    = document.getElementById('remakText').value.trim();
    const qty       = parseInt(document.getElementById('remakQty').value, 10);
    const price     = parseFloat(document.getElementById('remakPrice').value);

    if (!remaks)       { alert('Keterangan remaks wajib diisi.'); return; }
    if (isNaN(qty) || qty < 1)   { alert('QTY harus minimal 1.'); return; }
    if (isNaN(price) || price < 0) { alert('Harga tidak valid.'); return; }

    const body = { remaks, qty, price };

    try {
        if (remakId) {
            await apiFetch(`${BASE_URL}/${periodeId}/remaks/${remakId}`, 'PUT', body);
        } else {
            await apiFetch(`${BASE_URL}/${periodeId}/remaks`, 'POST', body);
        }
        closeModal(modalRemak);
        await loadPeriodes();
    } catch (e) { alert(e.message); }
});

// ============================================================
//  INIT
// ============================================================
loadPeriodes();

}); // end DOMContentLoaded
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/invoice/show.blade.php ENDPATH**/ ?>