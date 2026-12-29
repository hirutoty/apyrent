# Ringkasan Nilai ENUM Database (Updated 2026-12-29)

Dokumen ini merangkum nilai ENUM yang valid untuk setiap kolom berdasarkan migration terakhir.

## Service History

### `service_history.status`
**Migration terakhir:** `2026_09_16_185357_alter_service_history_add_aktif_remove_proses_status.php`

**Nilai valid:**
- `'aktif'` - Menggantikan 'proses', payment disetujui belum terpasang fisik
- `'terpasang'` - Part sudah dipasang secara fisik
- `'selesai'` - Service selesai
- `'limit'` - Melebihi limit
- `'tidak_aktif'` - Draft/tidak aktif

**Default:** `'tidak_aktif'`

**❌ TIDAK VALID:** `'proses'` (dihapus di migration 2026_09_16_185357)

---

## KIR (Kendaraan Izin Resmi)

### `kir.status_uji`
**Migration:** `2026_05_09_072916_create_kirs_table.php`

**Nilai valid:**
- `'uji berkala'`
- `'uji pertama'`

**❌ TIDAK VALID:** `'uji ulang'`

### `kir.status_aktif`
**Migration:** `2026_10_18_143505_add_status_aktif_and_tanggal_approval_to_kir_pajak_asuransi_tables.php`

**Nilai valid:**
- `'aktif'`
- `'expired'`

---

## Rentals

### `rentals.status_kunci`
**Migration:** Perlu dicek - kolom ini menggunakan enum

**Nilai valid:**
- `'lepas_kunci'`
- `'dengan_sopir'`

**❌ TIDAK VALID:** `'tersedia'`, `'tidak_tersedia'`

### `rentals.status_sopir`
**Migration:** Perlu dicek

**Nilai valid:**
- `'belum'` - Sopir belum dibayar
- `'lunas'` - Sopir sudah dibayar

**❌ TIDAK VALID:** `'tidak_pakai'`, `'pakai'`

---

## Asuransi Kendaraan

### `asuransi_kendaraan.status_aktif`
**Migration:** Kemungkinan sama dengan kir

**Nilai valid:**
- `'aktif'`
- `'expired'`

**Kolom yang digunakan:** `status_aktif` (BUKAN `status_kendaraan`)

---

## Pajak Kendaraan

### `pajak_kendaraan.status_aktif`
**Migration:** Kemungkinan sama dengan kir

**Nilai valid:**
- `'aktif'`
- `'expired'`

---

## Catatan Penting

1. **ServiceHistorySeeder** ✅ Fixed - Menggunakan `'aktif', 'terpasang', 'selesai', 'limit', 'tidak_aktif'`
2. **KirSeeder** ✅ Fixed - Menggunakan `'uji berkala', 'uji pertama'` untuk status_uji
3. **RentalSeeder** ✅ Fixed - Menggunakan `'lepas_kunci', 'dengan_sopir'` untuk status_kunci
4. **RentalSeeder** ✅ Fixed - Menggunakan `'belum', 'lunas'` untuk status_sopir  
5. **AsuransiKendaraanSeeder** ✅ Fixed - Menggunakan kolom `status_aktif` dengan nilai `'aktif', 'expired'`
6. **PajakKendaraanSeeder** ✅ Fixed - Menggunakan kolom `status_aktif` dengan nilai `'aktif', 'expired'`
7. **PurchaseOrderSeeder** ✅ Fixed - Kolom `total_barang` dihapus (migration 2026_12_17_234158)

## Kolom yang Dihapus

### `purchase_orders.total_barang`
**Migration:** `2026_12_17_234158_add_batch_tracking_to_purchase_orders.php`

**Status:** ❌ **DIHAPUS** - System berubah menjadi 1 PO = 1 item

**Impact:**
- PurchaseOrderSeeder tidak lagi mengisi kolom ini
- Controller masih ada legacy code untuk compatibility
- Test files mungkin masih reference untuk backward compatibility

## Cara Verifikasi Enum di Database

Gunakan query SQL:
```sql
SHOW COLUMNS FROM service_history WHERE Field = 'status';
SHOW COLUMNS FROM kir WHERE Field = 'status_uji';
SHOW COLUMNS FROM rentals WHERE Field = 'status_kunci';
```

Output akan menampilkan definisi enum yang ada di database actual.
