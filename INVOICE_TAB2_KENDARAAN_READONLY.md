# Invoice Tab 2: Daftar Kendaraan (READ-ONLY)

## Overview
Tab 2 di Form Tambah Invoice telah diubah dari "Periode & Remaks" menjadi **Daftar Kendaraan (READ-ONLY)** yang menampilkan kendaraan dari kontrak yang dipilih di Tab 1.

## Perubahan UI

### Tab 2 Sebelum
- **Judul**: "Periode & Remaks"
- **Fungsi**: User bisa tambah periode & remark
- **Tombol Action**: "Tambah Periode"

### Tab 2 Sesudah
- **Judul**: "Daftar Kendaraan"
- **Fungsi**: Display-only (READ-ONLY) daftar kendaraan dari kontrak
- **Tombol Action**: TIDAK ADA (purely display)

## UI Components (Tab 2)

### Header Section
```
┌─────────────────────────────────────────────┐
│ Daftar Kendaraan              Total: 3      │
│ Invoice: INV-2026-001                       │
│ Kontrak: KTR-2026-001                       │
└─────────────────────────────────────────────┘
```

### Table Kendaraan
| No | Nama Kendaraan | Nopol | Jenis | Harga Sewa |
|----|----------------|-------|-------|------------|
| 1  | Toyota Avanza  | B 1234 XYZ | MPV | Rp 500.000 |
| 2  | Toyota Innova  | B 5678 ABC | MPV | Rp 500.000 |

### Summary Section (Bottom Right)
```
┌──────────────────────────────────┐
│ Subtotal Harga Sewa: Rp 1.000.000│
│ Total Harga Sewa:    Rp 1.000.000│
└──────────────────────────────────┘
```

## Flow Diagram

```
Tab 1: User pilih kontrak
         ↓
   doLookupKontrak(no)
         ↓
   Fetch kontrak data (kendaraans[])
         ↓
   populateKendaraanListTab2(data)
         ↓
Tab 2: Display kendaraan list (READ-ONLY)
```

## Technical Implementation

### 1. HTML Structure (Tab 2)
**File**: `resources/views/admin/invoice/index.blade.php`

```html
{{-- TAB 2: DAFTAR KENDARAAN (READ-ONLY) --}}
<div id="tambah_tab2_content" class="hidden">
    <div class="px-6 py-5">
        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3>Daftar Kendaraan</h3>
                <p>Invoice: <span id="tambah_invoice_no_label_tab2">-</span></p>
                <p>Kontrak: <span id="tambah_kontrak_no_label_tab2">-</span></p>
            </div>
            <div class="text-right">
                <p>Total Kendaraan</p>
                <p id="tambah_total_kendaraan_label">0</p>
            </div>
        </div>
        
        <!-- Table -->
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kendaraan</th>
                    <th>Nopol</th>
                    <th>Jenis</th>
                    <th>Harga Sewa</th>
                </tr>
            </thead>
            <tbody id="tambah_kendaraan_list_tbody">
                <!-- Populated by JavaScript -->
            </tbody>
        </table>

        <!-- Summary -->
        <div class="mt-4">
            Subtotal: <span id="tambah_subtotal_sewa_label">Rp 0</span>
            Total: <span id="tambah_total_sewa_label">Rp 0</span>
        </div>
    </div>
</div>
```

### 2. JavaScript Function
**File**: `resources/views/admin/invoice/index.blade.php`

#### Main Function: `populateKendaraanListTab2(data)`
**Location**: After `resetTambahForm()` function

```javascript
function populateKendaraanListTab2(data) {
    const tbody = document.getElementById('tambah_kendaraan_list_tbody');
    const kendaraans = data.kendaraans || [];
    
    if (kendaraans.length === 0) {
        // Show empty state
        tbody.innerHTML = '<tr><td colspan="5">Tidak ada kendaraan</td></tr>';
        return;
    }
    
    // Build table rows
    let html = '';
    let subtotalSewa = 0;
    
    kendaraans.forEach((k, idx) => {
        const hargaSewa = parseFloat(k.harga_sewa) || 0;
        subtotalSewa += hargaSewa;
        
        html += `
            <tr>
                <td>${idx + 1}</td>
                <td>${k.nama_kendaraan || '-'}</td>
                <td>${k.nopol || '-'}</td>
                <td>${k.jenis_kendaraan || '-'}</td>
                <td>${fmtRp(hargaSewa)}</td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
    
    // Update summary
    document.getElementById('tambah_total_kendaraan_label').textContent = kendaraans.length;
    document.getElementById('tambah_subtotal_sewa_label').textContent = fmtRp(subtotalSewa);
    document.getElementById('tambah_total_sewa_label').textContent = fmtRp(subtotalSewa);
}
```

#### Integration Point: `doLookupKontrak()`
**Location**: Line ~2200

```javascript
function doLookupKontrak(no) {
    // ... existing code ...
    
    .then(data => {
        // ... populate Tab 1 fields ...
        
        // ✨ POPULATE TAB 2: DAFTAR KENDARAAN (READ-ONLY) ✨
        populateKendaraanListTab2(data);
    })
}
```

#### Reset Integration: `resetTambahForm()`
**Location**: Line ~1955

```javascript
function resetTambahForm() {
    // ... existing reset code ...
    
    // ✨ Reset Tab 2 kendaraan list ✨
    const kendaraanTbody = document.getElementById('tambah_kendaraan_list_tbody');
    if (kendaraanTbody) {
        kendaraanTbody.innerHTML = `
            <tr>
                <td colspan="5">Belum ada kendaraan. Pilih kontrak di Tab 1 terlebih dahulu.</td>
            </tr>
        `;
    }
    // Reset labels
    document.getElementById('tambah_total_kendaraan_label').textContent = '0';
    document.getElementById('tambah_subtotal_sewa_label').textContent = 'Rp 0';
    document.getElementById('tambah_total_sewa_label').textContent = 'Rp 0';
    document.getElementById('tambah_kontrak_no_label_tab2').textContent = '-';
}
```

## Data Structure

### Input: `data.kendaraans[]` (from lookup-kontrak API)
```javascript
{
    "kendaraans": [
        {
            "id": 1,
            "nama_kendaraan": "Toyota Avanza AA 1011 BE",
            "nopol": "B 1234 XYZ",
            "merk": "Toyota",
            "jenis_kendaraan": "MPV",
            "harga_sewa": 500000
        },
        // ...
    ]
}
```

### Display Fields
- **No**: Sequential number (1, 2, 3...)
- **Nama Kendaraan**: `nama_kendaraan` + `merk` (subtitle)
- **Nopol**: `nopol` (dengan styling badge)
- **Jenis**: `jenis_kendaraan`
- **Harga Sewa**: `harga_sewa` (formatted as Rupiah)

## Features

### ✅ Implemented
1. **Auto-populate** kendaraan saat kontrak dipilih di Tab 1
2. **Display-only table** dengan kolom: No, Nama Kendaraan, Nopol, Jenis, Harga Sewa
3. **Summary section** menampilkan:
   - Total Kendaraan (count)
   - Subtotal Harga Sewa (sum)
   - Total Harga Sewa (sama dengan subtotal)
4. **Empty state** ketika belum ada kontrak dipilih
5. **Reset functionality** saat form ditutup/reset
6. **Styling konsisten** dengan design system yang ada (Tailwind CSS)

### ❌ Removed
1. **Tombol "Tambah Periode"** - Tab 2 sekarang READ-ONLY
2. **Form input periode/remark** - Tidak ada form input di Tab 2
3. **Edit/delete actions** - Purely display, no actions

## User Experience

### Scenario 1: Tambah Invoice Baru
1. User klik "Tambah Invoice"
2. Tab 1: User pilih kontrak dari dropdown
3. System auto-populate data kontrak ke Tab 1
4. Tab 2: Otomatis ter-populate dengan daftar kendaraan dari kontrak
5. User bisa switch ke Tab 2 untuk **lihat** kendaraan
6. User kembali ke Tab 1, klik "Simpan Invoice"

### Scenario 2: Empty State
1. User klik "Tambah Invoice"
2. Tab 2: Menampilkan "Belum ada kendaraan. Pilih kontrak di Tab 1 terlebih dahulu."
3. User pilih kontrak di Tab 1
4. Tab 2: Otomatis update dengan kendaraan list

## Files Modified

### 1. `resources/views/admin/invoice/index.blade.php`
**Changes**:
- Line ~628-700: Replaced Tab 2 HTML structure (Periode & Remaks → Daftar Kendaraan)
- Line ~2000-2080: Added `populateKendaraanListTab2()` function
- Line ~2200: Added function call in `doLookupKontrak()`
- Line ~1980: Added reset logic in `resetTambahForm()`
- Line ~1706: Added invoice number sync to Tab 2 label
- Line ~2690: Added invoice number sync on tab switch

## Testing Checklist

### ✅ Tab 2 Display
- [ ] Judul "Daftar Kendaraan" tampil
- [ ] Label Invoice dan Kontrak tampil
- [ ] Total Kendaraan badge tampil di kanan atas
- [ ] Table header tampil dengan 5 kolom

### ✅ Kontrak Selection
- [ ] Pilih kontrak di Tab 1
- [ ] Switch ke Tab 2
- [ ] Kendaraan list tampil sesuai kontrak
- [ ] Total kendaraan update
- [ ] Subtotal dan Total harga sewa calculate correctly

### ✅ Empty State
- [ ] Sebelum pilih kontrak: Tab 2 show empty state
- [ ] Setelah pilih kontrak: Tab 2 show kendaraan list
- [ ] Setelah reset form: Tab 2 kembali ke empty state

### ✅ Data Accuracy
- [ ] Nama kendaraan tampil correct
- [ ] Nopol tampil correct
- [ ] Jenis kendaraan tampil correct
- [ ] Harga sewa tampil dalam format Rupiah
- [ ] Subtotal = SUM(harga_sewa)

### ✅ Styling
- [ ] Table responsive
- [ ] Hover effect pada row
- [ ] Badge styling pada nopol
- [ ] Summary box styling (blue background)
- [ ] Empty state icon dan text center

## Notes

### Design Decisions
1. **READ-ONLY**: User hanya lihat, tidak bisa edit/tambah/hapus kendaraan di Tab 2
2. **Data Source**: Kendaraan list diambil dari `data.kendaraans` response API lookup-kontrak
3. **Summary Calculation**: Subtotal = SUM(harga_sewa), tidak ada PPN/PPH di Tab 2
4. **Empty State**: Friendly message untuk guide user pilih kontrak dulu

### Future Enhancements (Optional)
- [ ] Add filter/search kendaraan
- [ ] Add sort by column (nama, nopol, harga)
- [ ] Add pagination if >20 kendaraan
- [ ] Add export to Excel button
- [ ] Add print kendaraan list button

## Related Documents
- `ANALISIS_ALUR_PENAWARAN_KONTRAK.md` - Flow penawaran → kontrak
- `ANALISIS_DATABASE_RENTAL.md` - Database structure
- Migration: `2026_11_29_000001_alter_invoice_periodes_remaks_for_new_ui.php`
- Models: `InvoicePeriode.php`, `InvoiceRemak.php`

## Completion Status
✅ **DONE** - Tab 2 Invoice Keuangan berhasil diubah menjadi display-only untuk daftar kendaraan
