# 📋 Invoice Seeders Documentation

## 🎯 Overview

Seeder lengkap untuk sistem Invoice yang mencakup alur:
**Penawaran → Kontrak → Invoice → Periode → Remaks → Summary**

---

## 📦 Seeders yang Dibuat

### 1. **InvoiceCompleteSeeder.php**
Membuat 2 set lengkap transaksi invoice dengan semua relasinya.

**Set 1: PT Maju Jaya (Perusahaan)**
- 🏢 Customer: PT Maju Jaya
- 🚗 Kendaraan: 2 mobil (Toyota Avanza + Innova)
- 📅 Periode: 2 periode (@1 bulan)
- 💰 Total: Rp 15.000.000
- 📊 Status: Partial Payment

**Set 2: Anton Wijaya (Perorangan)**
- 👤 Customer: Anton Wijaya (perorangan)
- 🚗 Kendaraan: 1 mobil (Toyota Rush)
- 📅 Periode: 1 periode (1 bulan)
- 💰 Total: Rp 8.500.000
- ✅ Status: Lunas

### 2. **InvSummarySeeder.php**
Membuat rekapitulasi summary untuk kedua invoice di atas.

---

## 🗂️ Struktur Data yang Dibuat

```
inv_penawarans (2 records)
├── id: 1 → PNW/2024/001 (PT Maju Jaya)
└── id: 2 → PNW/2024/002 (Anton Wijaya)

inv_kontraks (2 records)
├── id: 1 → KTR/2024/001 (terhubung ke penawaran #1)
└── id: 2 → KTR/2024/002 (terhubung ke penawaran #2)

invoices (2 records)
├── id: 1 → INV/2024/001 (Perusahaan, Partial)
└── id: 2 → INV/2024/002 (Perorangan, Lunas)

invoice_periodes (3 records)
├── id: 1 → Invoice #1, Periode 1
├── id: 2 → Invoice #1, Periode 2
└── id: 3 → Invoice #2, Periode 1

invoice_remaks (5 records)
├── Periode 1, Invoice #1 → Toyota Avanza (Rp 7.500.000)
├── Periode 1, Invoice #1 → Toyota Innova (Rp 7.500.000)
├── Periode 2, Invoice #1 → Toyota Avanza (Rp 7.500.000)
├── Periode 2, Invoice #1 → Toyota Innova (Rp 7.500.000)
└── Periode 1, Invoice #2 → Toyota Rush (Rp 8.500.000)

inv_summaries (2 records)
├── id: 1 → Summary Invoice #1 (Total: 15jt, Paid: 7.5jt)
└── id: 2 → Summary Invoice #2 (Total: 8.5jt, Paid: 8.5jt)
```

---

## ⚙️ Cara Menjalankan

### **Opsi 1: Run seeder spesifik**
```bash
# Run hanya InvoiceCompleteSeeder
php artisan db:seed --class=InvoiceCompleteSeeder

# Run hanya InvSummarySeeder
php artisan db:seed --class=InvSummarySeeder
```

### **Opsi 2: Run semua seeder**
```bash
php artisan db:seed
```

### **Opsi 3: Fresh migrate + seed (⚠️ HAPUS SEMUA DATA!)**
```bash
php artisan migrate:fresh --seed
```

---

## ⚠️ Dependencies

**InvoiceCompleteSeeder membutuhkan:**
- ✅ Tabel `kendaraan` sudah ada data (minimal 2 kendaraan)
- Jika belum ada, run `KendaraanSeeder` dulu

**InvSummarySeeder membutuhkan:**
- ✅ `InvoiceCompleteSeeder` sudah dijalankan terlebih dahulu
- Karena menggunakan `penawaran_id`, `kontrak_id`, dan `invoice_id` yang dibuat oleh InvoiceCompleteSeeder

---

## 🔧 Kustomisasi

### **Mengubah jumlah kendaraan per invoice:**

Edit di `InvoiceCompleteSeeder.php`, bagian `invoice_remaks`:

```php
// Tambah kendaraan ke-3
DB::table('invoice_remaks')->insert([
    'invoice_id' => $invoice1,
    'periode_id' => $periode1_1,
    'remaks' => 'Toyota Fortuner AC 1044 EH',
    'qty' => 1,
    'price' => 10000000.00,
    // ...
]);
```

### **Mengubah periode:**

Edit di `InvoiceCompleteSeeder.php`, bagian `invoice_periodes`:

```php
// Tambah periode ke-3
$periode1_3 = DB::table('invoice_periodes')->insertGetId([
    'invoice_id' => $invoice1,
    'periode_awal' => $now->copy()->subDays(20)->addMonths(2),
    'periode_akhir' => $now->copy()->subDays(20)->addMonths(3),
    // ...
]);
```

---

## 📊 Data Summary

| Item | Set 1 (Perusahaan) | Set 2 (Perorangan) |
|------|--------------------|--------------------|
| **Penawaran** | PNW/2024/001 | PNW/2024/002 |
| **Kontrak** | KTR/2024/001 | KTR/2024/002 |
| **Invoice** | INV/2024/001 | INV/2024/002 |
| **Kendaraan** | 2 mobil | 1 mobil |
| **Periode** | 2 periode | 1 periode |
| **Total Items** | 4 remaks | 1 remaks |
| **Total Nilai** | Rp 15.000.000 | Rp 8.500.000 |
| **Status** | Partial | Lunas |

---

## 🎯 Use Case

Seeder ini cocok untuk:
- ✅ **Development** - Testing fitur invoice dinamis dengan multiple kendaraan
- ✅ **Demo** - Menampilkan sistem invoice dengan data realistis
- ✅ **Testing** - Testing kalkulasi subtotal, PPN, dan total invoice
- ✅ **Training** - Pelatihan user dengan data sample

---

## 🐛 Troubleshooting

**Error: Foreign key constraint fails (kendaraan_id)**
- **Solusi**: Run `KendaraanSeeder` terlebih dahulu
  ```bash
  php artisan db:seed --class=KendaraanSeeder
  ```

**Error: Duplicate entry 'PNW/2024/001'**
- **Solusi**: Data sudah ada, truncate dulu
  ```bash
  php artisan db:seed --class=InvoiceCompleteSeeder --force
  ```

---

## 📝 Notes

- Seeder menggunakan `Carbon` untuk tanggal dinamis (relatif ke hari ini)
- Foreign key `kendaraan_id` menggunakan ID 1 dan 2 (pastikan ada di tabel kendaraan)
- Status invoice: `partial` (belum lunas) dan `lunas` (sudah lunas)
- PPN default 11%, PPH default 2% (perusahaan) / 0% (perorangan)

---

**Created by:** Kiro AI Assistant  
**Last Updated:** November 2026
