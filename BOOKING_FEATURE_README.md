# 📋 BOOKING FEATURE - DATABASE STRUCTURE

## ✅ Status: Database Created (Waiting for Implementation)

### 📊 Struktur Tabel `bookings`

Tabel ini menyimpan data lengkap dari section **"Ringkasan Biaya"** dan **"Pembayaran & Dokumen"** yang ada di rental detail page.

#### **Primary Fields:**
- `id` - Primary Key
- `rental_id` - Foreign Key ke tabel `rentals` (cascade on delete)
- `no_rental` - Nomor rental (indexed)

#### **Ringkasan Biaya:**
```
├─ biaya_kendaraan (bigint) - Biaya sewa kendaraan dasar
├─ biaya_driver (bigint) - Total biaya driver/sopir
├─ biaya_tambahan (bigint) - Biaya tambahan lainnya
├─ ppn_persen (decimal 5,2) - PPN dalam persen (%)
├─ pph_persen (decimal 5,2) - PPH dalam persen (%)
├─ ppn_nominal (bigint) - Nominal PPN yang ditambahkan
├─ pph_nominal (bigint) - Nominal PPH yang dikurangkan
├─ subtotal (bigint) - Subtotal sebelum pajak
├─ total_biaya (bigint) - Total akhir setelah PPN dan PPH
├─ nominal_dp (bigint, nullable) - Nominal Down Payment
├─ nominal_pelunasan (bigint, nullable) - Nominal Pelunasan
└─ sisa_tagihan (bigint) - Sisa yang belum dibayar
```

#### **Pembayaran & Dokumen:**
```
├─ metode_pembayaran (enum: tunai, transfer)
├─ jenis_pembayaran (enum: lunas, dp)
├─ bukti_lunas (string, nullable) - File path bukti pembayaran lunas
├─ bukti_dp (string, nullable) - File path bukti DP
├─ bukti_pelunasan (string, nullable) - File path bukti pelunasan
├─ invoice (string, nullable) - File path invoice
├─ kelayakan (string, nullable) - File path surat kelayakan
├─ status_pembayaran (enum: belum_bayar, dp, lunas)
└─ status_dokumen (enum: belum_lengkap, lengkap)
```

#### **Metadata:**
```
├─ user_id (foreign key, nullable) - User yang membuat/update
├─ catatan (text, nullable) - Catatan tambahan
├─ created_at
└─ updated_at
```

### 🔗 Relationships

**Booking Model:**
- `belongsTo` Rental (rental_id)
- `belongsTo` User (user_id)

**Rental Model:**
- `hasOne` Booking (rental_id)

### 🎯 Helper Methods di Model `Booking`

```php
// Hitung sisa tagihan otomatis
$booking->hitungSisaTagihan();

// Check kelengkapan dokumen
$booking->checkKelengkapanDokumen();

// Format currency
$booking->formatted_total_biaya; // "Rp 1.000.000"
$booking->formatted_sisa_tagihan; // "Rp 500.000"
```

### 📁 Files Created:

1. ✅ `database/migrations/2026_11_18_000002_create_bookings_table.php`
2. ✅ `app/Models/Booking.php`
3. ✅ `app/Models/Rental.php` (updated with booking relationship)

### ⏳ Next Steps (Pending Your Command):

1. **Controller**: `BookingController` for CRUD operations
2. **Routes**: Define routes for booking management
3. **Views**: 
   - Index page (list bookings)
   - Show page (detail booking)
   - Edit form (update pembayaran & dokumen)
4. **Auto-Create Logic**: Trigger create booking saat rental dibuat
5. **Sync Logic**: Update booking saat rental data berubah
6. **UI Integration**: Link dari rental detail ke booking detail

### 🚀 To Run Migration:

```bash
php artisan migrate
```

### 📝 Notes:

- Cascade delete: Saat rental dihapus, booking ikut terhapus
- All monetary fields use `bigInteger` untuk consistency dengan tabel rentals
- Enum fields untuk data integrity
- Comprehensive indexes untuk query performance
- Helper methods untuk business logic

---
**Status**: ✅ Database ready, awaiting implementation instructions
**Created**: 2026-11-18
