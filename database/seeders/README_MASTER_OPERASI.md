# 📦 Master Data + Operasi Demo Seeder

## 🎯 Tujuan
Seeder ini dibuat untuk memberikan **gambaran lengkap** sistem dengan data sample yang realistis, mencakup:
- **Master Data** (referensi/lookup tables)
- **Data Operasi** (transaksi harian rental kendaraan)

## 📋 Isi Data

### 1️⃣ MASTER DATA

#### **Jenis Kendaraan** (6 items)
- Sedan
- SUV
- MPV
- Pick Up
- Truck
- Bus

#### **Jenis Asuransi** (3 items)
- All Risk
- TLO (Total Loss Only)
- Kombinasi

#### **Asuransi Provider** (3 items)
- ACA Asuransi
- Asuransi Sinar Mas
- Allianz Indonesia

#### **GPS Provider** (3 items)
- GPS Track Indonesia
- Fleet Management System
- TrackSolid Indonesia

#### **Supplier** (3 items)
- CV. Sukses Motor Parts
- PT. Jaya Spareparts
- Toko Maju Jaya

---

### 2️⃣ DATA OPERASI

#### **Kendaraan** (5 unit)
| No | Nopol | Merk | Jenis | Status | Harga/Hari | Harga/Bulan |
|---|---|---|---|---|---|---|
| 1 | B 1234 ABC | Toyota Avanza | MPV | Tersedia | Rp 350.000 | Rp 8.500.000 |
| 2 | B 5678 XYZ | Honda CR-V | SUV | Tersedia | Rp 550.000 | Rp 14.000.000 |
| 3 | B 9999 DEF | Toyota Hiace | Bus | **Disewa** | Rp 650.000 | Rp 16.000.000 |
| 4 | B 7777 GHI | Mitsubishi L300 | Pick Up | **Service** | Rp 400.000 | Rp 10.000.000 |
| 5 | B 3333 JKL | Isuzu Elf | Truck | Tersedia | Rp 750.000 | Rp 18.000.000 |

#### **Pelanggan** (3 customers)
- PT. Maju Bersama (Korporat)
- Budi Santoso (Perorangan)
- CV. Sejahtera Abadi (Korporat)

#### **Sopir** (3 drivers)
- Agus Wijaya (SIM B1)
- Dedi Kurniawan (SIM B2)
- Eko Prasetyo (SIM B1, B2)

#### **Pajak Kendaraan** (3 records)
- Avanza: Jatuh tempo 6 bulan lagi
- CR-V: Jatuh tempo 9 bulan lagi
- Hiace: Jatuh tempo 2 bulan lagi ⚠️ (segera perpanjang)

#### **Asuransi Kendaraan** (3 records)
- Avanza + ACA (All Risk)
- CR-V + Sinar Mas (All Risk)
- Hiace + Allianz (TLO)

#### **GPS Kendaraan** (3 records)
- Avanza + GPS Track
- CR-V + Fleet Management
- Hiace + TrackSolid

#### **KIR** (3 records)
- Hiace (Bus) - Status: Lulus
- L300 (Pick Up) - Status: Lulus
- Elf (Truck) - Status: Lulus

#### **Rental Aktif** (1 booking)
- **Customer:** PT. Maju Bersama
- **Kendaraan:** Toyota Hiace (B 9999 DEF)
- **Sopir:** Agus Wijaya
- **Durasi:** 1 bulan (30 hari)
- **Tanggal:** 5 hari yang lalu s/d 25 hari ke depan
- **Biaya:**
  - Sewa kendaraan: Rp 16.000.000
  - Biaya sopir: Rp 3.000.000
  - PPN 11%: Rp 2.090.000
  - PPH 2%: Rp -418.000
  - **Total:** Rp 20.450.000
- **DP:** Rp 10.000.000
- **Status:** Booking (belum lunas)

#### **Service History** (1 record)
- Mitsubishi L300 (B 7777 GHI)
- KM: 45.000
- Service rutin: Ganti oli, filter, tune up
- Biaya: Rp 2.500.000
- Status: Selesai

---

## 🚀 Cara Pakai

### 1. Jalankan Seeder
```bash
php artisan db:seed --class=MasterOperasiDemoSeeder
```

### 2. Atau Tambahkan ke DatabaseSeeder.php
```php
public function run(): void
{
    $this->call([
        MasterOperasiDemoSeeder::class,
    ]);
}
```

Lalu jalankan:
```bash
php artisan db:seed
```

### 3. Reset Database + Seed
Jika ingin fresh install:
```bash
php artisan migrate:fresh --seed
```

---

## 📊 Halaman yang Bisa Dicek

Setelah seeding berhasil, Anda bisa login dan cek halaman:

### **Master Data:**
- `/admin/jenis` → Jenis Kendaraan
- `/admin/jenis-asuransi` → Jenis Asuransi
- `/admin/asuransi` → Asuransi Provider
- `/admin/gps` → GPS Provider
- `/admin/supplier` → Supplier

### **Operasi:**
- `/admin/kendaraan` → 5 unit kendaraan
- `/admin/pelanggan` → 3 customer
- `/admin/sopir` → 3 sopir
- `/admin/pajak` → 3 pajak kendaraan
- `/admin/asuransi-kendaraan` → 3 asuransi
- `/admin/gps-kendaraan` → 3 GPS tracker
- `/admin/kir` → 3 KIR
- `/admin/rental` → 1 booking aktif (Hiace)
- `/admin/service-history` → 1 service history (L300)

---

## 🎨 Fitur Demo

### **Dashboard akan menampilkan:**
- 5 kendaraan (3 tersedia, 1 disewa, 1 service)
- 1 rental aktif
- 3 pajak kendaraan (1 mendekati jatuh tempo)
- 3 asuransi aktif
- 3 GPS aktif
- 3 KIR (semua lulus)

### **Skenario yang bisa dicoba:**
1. ✅ Lihat detail kendaraan B 9999 DEF (Hiace) → Status "Disewa"
2. ✅ Lihat detail rental aktif → PT. Maju Bersama
3. ✅ Cek pajak Hiace → Akan jatuh tempo 2 bulan lagi
4. ✅ Perpanjang pajak/asuransi/GPS
5. ✅ Tambah service untuk kendaraan lain
6. ✅ Buat booking baru dengan Avanza atau CR-V

---

## ⚠️ Catatan Penting

1. **User Default:**
   - Username: `testuser`
   - Password: `admin123`
   - Role: `superadmin`

2. **Data Sample:**
   - Semua data adalah contoh/dummy
   - Nomor telepon, email, alamat adalah fiktif
   - No. polisi mengikuti format Jakarta (B)

3. **Dependency:**
   - Seeder ini **tidak** memerlukan seeder lain
   - Bisa dijalankan pada database kosong
   - Jika ada konflik ID, hapus dulu data lama

---

## 🔧 Troubleshooting

### Error: Duplicate Entry
```bash
# Reset database dulu
php artisan migrate:fresh
# Lalu seed ulang
php artisan db:seed --class=MasterOperasiDemoSeeder
```

### Error: Foreign Key Constraint
Pastikan urutan insert sudah benar:
1. Master data (jenis, asuransi, gps, supplier)
2. Kendaraan
3. Pelanggan & Sopir
4. Transaksi (pajak, asuransi kendaraan, gps kendaraan, kir)
5. Rental & booking

---

## 📝 Modifikasi

Jika ingin menambah/ubah data, edit file:
```
database/seeders/MasterOperasiDemoSeeder.php
```

Lalu jalankan ulang seeder.

---

## ✨ Next Step

Setelah data ter-seed, Anda bisa:
1. ✅ Explore menu **Master Data** untuk melihat referensi
2. ✅ Explore menu **Operasi** untuk melihat transaksi
3. ✅ Coba fitur **Perpanjang** untuk pajak/asuransi/GPS
4. ✅ Buat **Booking Baru** untuk customer lain
5. ✅ Tambah **Service** untuk kendaraan
6. ✅ Lihat **Dashboard** untuk overview sistem

---

Happy Testing! 🚀
