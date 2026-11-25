# IMPLEMENTASI: Hide Section Pembayaran & Dokumen untuk Rental dari Penawaran

**Tanggal:** 20 November 2026  
**Status:** ✅ Completed

---

## 📋 REQUIREMENT

Ketika rental berasal dari penawaran (memiliki `rental_id` di `inv_penawaran_items`):
1. ✅ Section "Pembayaran & Dokumen" harus **dihide** (tidak muncul sama sekali)
2. ✅ Tampilkan **badge** "Dari Penawaran" di header
3. ✅ Tampilkan **info card** dengan:
   - Link ke halaman penawaran
   - Nomor penawaran
   - Tanggal penawaran
   - Nama customer
   - Status penawaran

---

## 🔧 IMPLEMENTASI

### 1. **Model: Rental.php**

Tambah relationship dan helper methods:

```php
/**
 * Relasi ke InvPenawaranItem (untuk cek apakah rental ini dari penawaran)
 */
public function penawaranItem()
{
    return $this->hasOne(InvPenawaranItem::class, 'rental_id');
}

/**
 * Helper method: Cek apakah rental ini berasal dari penawaran
 */
public function hasPenawaran()
{
    return $this->penawaranItem()->exists();
}

/**
 * Helper method: Ambil data penawaran terkait
 */
public function getPenawaran()
{
    return $this->penawaranItem ? $this->penawaranItem->penawaran : null;
}
```

**File:** `app/Models/Rental.php`

---

### 2. **Controller: RentalController@show**

Update method `show()` untuk eager load penawaran dan pass data ke view:

```php
public function show($id)
{
    $rental = Rental::with([
        'kendaraan', 
        'member', 
        'biayaTambahans', 
        'user', 
        'penawaranItem.penawaran'  // ✅ Eager load penawaran
    ])->findOrFail($id);

    // Load booking data untuk hierarchical payment logic
    $booking = null;
    if ($rental->no_rental) {
        $booking = \App\Models\Booking::where('no_rental', $rental->no_rental)->first();
    }

    // ✅ Check apakah rental ini dari penawaran
    $penawaran = $rental->getPenawaran();
    $hasPenawaran = !is_null($penawaran);

    return view('admin.rental.show', compact('rental', 'booking', 'penawaran', 'hasPenawaran'));
}
```

**File:** `app/Http/Controllers/Admin/RentalController.php`

---

### 3. **View: show.blade.php**

#### A. Badge di Header (Line ~233)

```blade
{{-- BADGE: Rental dari Penawaran --}}
@if($hasPenawaran && $penawaran)
    <span class="px-3 py-1 rounded-full text-xs font-bold shadow-sm bg-purple-100 text-purple-700 border border-purple-200">
        <i class="fa fa-file-contract"></i> Dari Penawaran
    </span>
@endif
```

#### B. Info Card (Setelah header, sebelum stats - Line ~244)

```blade
{{-- INFO CARD: Rental dari Penawaran --}}
@if($hasPenawaran && $penawaran)
    <div class="bg-gradient-to-r from-purple-50 to-indigo-50 border-2 border-purple-200 rounded-2xl p-5 shadow-sm">
        <div class="flex items-start gap-4">
            <div class="flex-shrink-0 w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fa fa-file-contract text-purple-600 text-xl"></i>
            </div>
            <div class="flex-1">
                <h3 class="text-sm font-bold text-purple-900 mb-1">
                    <i class="fa fa-info-circle"></i> Rental ini dibuat dari Penawaran
                </h3>
                <p class="text-xs text-purple-700 mb-3">
                    Data pembayaran dan dokumen dikelola melalui modul Penawaran. 
                    Klik link di bawah untuk melihat detail penawaran.
                </p>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('penawaran.index') }}#penawaran-{{ $penawaran->id }}" 
                       class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-semibold rounded-xl transition-all shadow-sm hover:shadow-md">
                        <i class="fa fa-external-link-alt"></i>
                        Lihat Penawaran {{ $penawaran->no_penawaran }}
                    </a>
                    <div class="flex items-center gap-2 text-xs text-purple-700">
                        <i class="fa fa-calendar-alt"></i>
                        <span>Tanggal: {{ \Carbon\Carbon::parse($penawaran->tanggal_penawaran)->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-purple-700">
                        <i class="fa fa-user"></i>
                        <span>Customer: {{ $penawaran->customer_name ?? $penawaran->kepada }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs font-semibold">
                        <span class="px-2 py-1 rounded-lg
                            @if($penawaran->status == 'approved') bg-green-100 text-green-700
                            @elseif($penawaran->status == 'pending') bg-yellow-100 text-yellow-700
                            @elseif($penawaran->status == 'rejected') bg-red-100 text-red-700
                            @else bg-gray-100 text-gray-700
                            @endif">
                            <i class="fa fa-tag"></i> {{ strtoupper($penawaran->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
```

#### C. Hide Section Pembayaran & Dokumen (Line ~1819)

Wrap section dengan kondisi:

```blade
{{-- PEMBAYARAN & DOKUMEN (HIDDEN jika rental dari penawaran) --}}
@if(!$hasPenawaran)
<div class="section-card">
    <div class="section-header">
        ...
    </div>
    ...
</div>
@endif {{-- END: Hide Pembayaran & Dokumen jika rental dari penawaran --}}
```

**File:** `resources/views/admin/rental/show.blade.php`

---

## 🎨 VISUAL DESIGN

### Info Card Preview:

```
╔══════════════════════════════════════════════════════════════╗
║  📄  Rental ini dibuat dari Penawaran                        ║
║                                                              ║
║  Data pembayaran dan dokumen dikelola melalui modul         ║
║  Penawaran. Klik link di bawah untuk melihat detail.       ║
║                                                              ║
║  [🔗 Lihat Penawaran PNW-202611-0001]                       ║
║  📅 Tanggal: 15 Nov 2026                                    ║
║  👤 Customer: PT Sukses Makmur                              ║
║  🏷️ APPROVED                                                ║
╚══════════════════════════════════════════════════════════════╝
```

**Warna:**
- Background: `bg-gradient-to-r from-purple-50 to-indigo-50`
- Border: `border-2 border-purple-200`
- Button: `bg-purple-600 hover:bg-purple-700`
- Text: `text-purple-700`

---

## 🔄 FLOW LOGIC

```
┌─────────────────────────────────────────────────────┐
│          USER BUKA DETAIL RENTAL                    │
└─────────────────────────────────────────────────────┘
                    ↓
        ┌───────────────────────┐
        │ RentalController@show │
        └───────────────────────┘
                    ↓
    Load Rental dengan eager load:
    - penawaranItem
    - penawaranItem.penawaran
                    ↓
    ┌──────────────────────────────┐
    │ $penawaran = $rental         │
    │   ->getPenawaran()           │
    │                              │
    │ $hasPenawaran = !is_null(    │
    │   $penawaran)                │
    └──────────────────────────────┘
                    ↓
        ┌───────────────────┐
        │  Pass to View:    │
        │  - $rental        │
        │  - $booking       │
        │  - $penawaran     │
        │  - $hasPenawaran  │
        └───────────────────┘
                    ↓
┌─────────────────────────────────────────────────────┐
│                   VIEW RENDERING                    │
└─────────────────────────────────────────────────────┘
                    ↓
        ┌─────────────────────┐
        │ @if($hasPenawaran)  │ ──► YES ─┐
        └─────────────────────┘          │
                    │ NO                 │
                    ↓                    ↓
    ┌─────────────────────────┐  ┌──────────────────┐
    │ Show:                   │  │ Show:            │
    │ - Badge "Dari Penawaran"│  │ - Badge          │
    │ - Info Card with Link   │  │ - Info Card      │
    │                         │  │                  │
    │ Hide:                   │  │ Show:            │
    │ - Section Pembayaran    │  │ - Section        │
    │   & Dokumen            │  │   Pembayaran     │
    └─────────────────────────┘  └──────────────────┘
```

---

## 📊 DATABASE RELATIONSHIP

```sql
-- Check if rental has penawaran

SELECT 
    r.id as rental_id,
    r.no_rental,
    ipi.penawaran_id,
    ip.no_penawaran,
    ip.customer_name,
    ip.status as penawaran_status
FROM rentals r
LEFT JOIN inv_penawaran_items ipi ON ipi.rental_id = r.id
LEFT JOIN inv_penawarans ip ON ip.id = ipi.penawaran_id
WHERE r.id = ?;

-- If penawaran_id IS NOT NULL → hasPenawaran = true
```

**Tables:**
- `rentals` (rental data)
- `inv_penawaran_items` (pivot: penawaran ↔ rental)
- `inv_penawarans` (penawaran master)

**Relationship:**
```
Rental (1) ←→ (0..1) InvPenawaranItem ←→ (1) InvPenawaran
```

---

## ✅ TESTING CHECKLIST

### Test Case 1: Rental BUKAN dari Penawaran
**Input:**
- Rental dibuat manual (tidak ada penawaran_id)

**Expected:**
- ❌ Badge "Dari Penawaran" tidak muncul
- ❌ Info Card tidak muncul
- ✅ Section "Pembayaran & Dokumen" muncul normal

### Test Case 2: Rental DARI Penawaran (Approved)
**Input:**
- Rental dibuat dari penawaran approved
- `inv_penawaran_items.rental_id = [rental_id]`

**Expected:**
- ✅ Badge "Dari Penawaran" muncul di header
- ✅ Info Card muncul dengan:
  - Link ke penawaran
  - No penawaran (PNW-202611-0001)
  - Tanggal penawaran
  - Nama customer
  - Status badge (green = approved)
- ❌ Section "Pembayaran & Dokumen" DI-HIDE

### Test Case 3: Link ke Penawaran
**Action:**
- Klik button "Lihat Penawaran PNW-xxx"

**Expected:**
- ✅ Redirect ke halaman penawaran index
- ✅ Scroll ke penawaran dengan ID tertentu (anchor: `#penawaran-{id}`)

### Test Case 4: Multiple Rentals dari Satu Penawaran
**Input:**
- 1 Penawaran dengan 3 kendaraan
- 3 Rental dibuat (masing-masing 1 kendaraan)

**Expected:**
- ✅ Semua 3 rental show badge "Dari Penawaran"
- ✅ Semua 3 rental hide section pembayaran
- ✅ Link ke penawaran yang sama untuk ketiga rental

---

## 🚨 EDGE CASES

### Edge Case 1: Penawaran Dihapus
**Scenario:**
- Rental sudah dibuat dari penawaran
- Penawaran kemudian dihapus

**Current Behavior:**
- `inv_penawaran_items.penawaran_id` menjadi NULL (foreign key: `onDelete('set null')`)
- `$penawaran` akan NULL
- `$hasPenawaran` akan FALSE
- Section pembayaran akan muncul normal ✅

**Recommendation:**
- Tambah soft delete di `InvPenawaran` untuk prevent data loss
- Atau tambah warning jika penawaran sudah dihapus

### Edge Case 2: Rental Status Batal, Penawaran Masih Aktif
**Scenario:**
- Rental di-reject/batal
- Penawaran masih approved

**Current Behavior:**
- Badge dan info card tetap muncul ✅
- Section pembayaran tetap hidden ✅
- User bisa lihat history dari penawaran mana rental ini berasal

### Edge Case 3: Eager Loading Gagal
**Scenario:**
- Database error saat load `penawaranItem.penawaran`

**Current Behavior:**
- `$penawaran` akan NULL
- `$hasPenawaran` akan FALSE
- Section pembayaran akan muncul normal (fallback safe) ✅

---

## 📝 CODE COMMENTS

Semua code sudah diberi comment yang jelas:

```blade
{{-- BADGE: Rental dari Penawaran --}}
{{-- INFO CARD: Rental dari Penawaran --}}
{{-- PEMBAYARAN & DOKUMEN (HIDDEN jika rental dari penawaran) --}}
{{-- END: Hide Pembayaran & Dokumen jika rental dari penawaran --}}
```

```php
// ✅ Eager load penawaran
// ✅ Check apakah rental ini dari penawaran

/**
 * Relasi ke InvPenawaranItem (untuk cek apakah rental ini dari penawaran)
 */
/**
 * Helper method: Cek apakah rental ini berasal dari penawaran
 */
/**
 * Helper method: Ambil data penawaran terkait
 */
```

---

## 🔗 RELATED FILES

**Modified Files:**
1. `app/Models/Rental.php` - Add relationships
2. `app/Http/Controllers/Admin/RentalController.php` - Update show method
3. `resources/views/admin/rental/show.blade.php` - Add UI elements & hide logic

**Dependencies:**
- `app/Models/InvPenawaran.php` - Penawaran model
- `app/Models/InvPenawaranItem.php` - Pivot model

**Routes:**
- `route('penawaran.index')` - Link target

---

## 🎯 BENEFITS

### 1. **User Experience**
- ✅ Clear indicator rental berasal dari mana
- ✅ Easy navigation ke penawaran terkait
- ✅ Prevent confusion (data pembayaran di 2 tempat)

### 2. **Data Integrity**
- ✅ Single source of truth untuk pembayaran (dari penawaran)
- ✅ Prevent duplicate/conflict data
- ✅ Easier maintenance

### 3. **Business Logic**
- ✅ Enforce workflow: Penawaran → Rental
- ✅ Track rental origin
- ✅ Better audit trail

---

## 🚀 FUTURE ENHANCEMENTS

### Enhancement 1: Sync Status
```php
// Auto-update rental status based on penawaran status
// Jika penawaran rejected → rental jadi batal
// Jika penawaran expired → rental jadi expired
```

### Enhancement 2: Payment Integration
```php
// Display pembayaran summary dari penawaran di rental detail
// Readonly, tapi user bisa lihat info pembayaran
```

### Enhancement 3: Badge Variants
```blade
{{-- Different badge color based on penawaran status --}}
@if($penawaran->status == 'approved')
    <span class="bg-green-100 text-green-700">✓ Dari Penawaran Approved</span>
@elseif($penawaran->status == 'pending')
    <span class="bg-yellow-100 text-yellow-700">⏳ Dari Penawaran Pending</span>
@endif
```

### Enhancement 4: Bulk Operations
```php
// Action: "Lihat Semua Rental dari Penawaran ini"
// Filter rental by penawaran_id
```

---

## 📚 DOCUMENTATION LINKS

**Related Docs:**
- [ANALISIS_ALUR_PENAWARAN_KONTRAK.md](./ANALISIS_ALUR_PENAWARAN_KONTRAK.md)
- Laravel Eloquent Relationships: https://laravel.com/docs/eloquent-relationships
- Blade Templates: https://laravel.com/docs/blade

**Support:**
- Jika ada bug, check logs: `storage/logs/laravel.log`
- Debug query: Enable `DB::enableQueryLog()` di controller

---

**Implementasi oleh:** AI Assistant (Kiro)  
**Reviewed by:** -  
**Status:** ✅ Production Ready  
**Version:** 1.0
