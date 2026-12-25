# 🎯 Cara Pakai Demo Seeder - Master Data + Operasi

## 🚀 Quick Start (Langsung Jalan!)

### **Opsi 1: Jalankan Langsung (Rekomendasi)**
```bash
php artisan db:seed --class=MasterOperasiDemoSeeder
```

✅ **Keuntungan:**
- Cepat
- Tidak menghapus data existing
- Fokus ke Master Data + Operasi saja

### **Opsi 2: Fresh Database (Jika mau mulai dari 0)**
```bash
php artisan migrate:fresh
php artisan db:seed --class=MasterOperasiDemoSeeder
```

⚠️ **Peringatan:** Ini akan **menghapus semua data** di database!

---

## 📋 Apa yang Akan Di-seed?

### **Master Data (5 kategori)**
✅ 6 Jenis Kendaraan (Sedan, SUV, MPV, Pick Up, Truck, Bus)
✅ 3 Jenis Asuransi (All Risk, TLO, Kombinasi)
✅ 3 Provider Asuransi (ACA, Sinar Mas, Allianz)
✅ 3 Provider GPS (GPS Track, FMS, TrackSolid)
✅ 3 Supplier (Spareparts & Service)

### **Data Operasi (10 kategori)**
✅ 5 Kendaraan (dengan status berbeda)
✅ 3 Pelanggan (korporat & perorangan)
✅ 3 Sopir (dengan SIM berbeda)
✅ 3 Pajak Kendaraan (dengan jatuh tempo berbeda)
✅ 3 Asuransi Kendaraan (All Risk & TLO)
✅ 3 GPS Tracker (aktif)
✅ 3 KIR (untuk bus, pick up, truck)
✅ 1 Rental Aktif (booking dengan sopir)
✅ 1 Booking Detail
✅ 1 Service History

---

## 👀 Halaman yang Bisa Dilihat

Setelah seeding, login dengan:
- **Username:** `testuser`
- **Password:** `admin123`

Lalu buka halaman:

### **📦 Master Data**
- `/admin/jenis` → Lihat 6 jenis kendaraan
- `/admin/jenis-asuransi` → Lihat 3 jenis asuransi
- `/admin/asuransi` → Lihat 3 provider asuransi
- `/admin/gps` → Lihat 3 provider GPS
- `/admin/supplier` → Lihat 3 supplier

### **🚗 Operasi**
- `/admin/kendaraan` → Lihat 5 kendaraan
  - 3 Tersedia
  - 1 Disewa (Hiace)
  - 1 Service (L300)
- `/admin/pelanggan` → Lihat 3 customer
- `/admin/sopir` → Lihat 3 sopir
- `/admin/pajak` → Lihat 3 pajak (1 mau jatuh tempo)
- `/admin/asuransi-kendaraan` → Lihat 3 asuransi
- `/admin/gps-kendaraan` → Lihat 3 GPS
- `/admin/kir` → Lihat 3 KIR
- `/admin/rental` → Lihat 1 booking aktif (Hiace)
- `/admin/service-history` → Lihat 1 service (L300)

---

## 🎨 Skenario Demo

### **Skenario 1: Lihat Kendaraan yang Disewa**
1. Buka `/admin/kendaraan`
2. Cari **Toyota Hiace (B 9999 DEF)**
3. Status: **Disewa** (warna kuning/merah)
4. Klik detail → Lihat history rental

### **Skenario 2: Cek Rental Aktif**
1. Buka `/admin/rental`
2. Lihat booking **PT. Maju Bersama**
3. Kendaraan: **Toyota Hiace**
4. Sopir: **Agus Wijaya**
5. Total: **Rp 20.450.000**
6. Status: **DP** (belum lunas)

### **Skenario 3: Perpanjang Pajak**
1. Buka `/admin/pajak`
2. Cari pajak **Toyota Hiace**
3. Jatuh tempo: **2 bulan lagi** ⚠️
4. Klik tombol **Perpanjang**
5. Isi form perpanjangan

### **Skenario 4: Tambah Booking Baru**
1. Buka `/admin/rental`
2. Klik **Tambah Rental**
3. Pilih kendaraan: **Toyota Avanza** (tersedia)
4. Pilih customer: **Budi Santoso**
5. Pilih sopir: **Dedi Kurniawan**
6. Isi detail booking

### **Skenario 5: Service Kendaraan**
1. Buka `/admin/service-history`
2. Lihat service **Mitsubishi L300**
3. KM: **45.000**
4. Biaya: **Rp 2.500.000**
5. Status: **Selesai**

---

## 📊 Data Highlight

### **Kendaraan Paling Mahal**
🏆 **Isuzu Elf (Truck)** - Rp 18.000.000/bulan

### **Kendaraan Sedang Disewa**
🚐 **Toyota Hiace** - Disewa oleh PT. Maju Bersama
- Sopir: Agus Wijaya
- Durasi: 1 bulan
- Total: Rp 20.450.000

### **Kendaraan Sedang Service**
🔧 **Mitsubishi L300** - Service rutin 45.000 km

### **Alert: Segera Perpanjang**
⚠️ **Pajak Toyota Hiace** - Jatuh tempo 2 bulan lagi

---

## 🔄 Reset & Seed Ulang

Jika mau reset data demo:

```bash
# 1. Truncate table terkait (tidak hapus schema)
php artisan tinker

# Di tinker, jalankan:
DB::table('bookings')->truncate();
DB::table('rentals')->truncate();
DB::table('service_histories')->truncate();
DB::table('kirs')->truncate();
DB::table('gps_kendaraans')->truncate();
DB::table('asuransi_kendaraans')->truncate();
DB::table('pajak_kendaraans')->truncate();
DB::table('sopirs')->truncate();
DB::table('pelanggans')->truncate();
DB::table('kendaraans')->truncate();
DB::table('suppliers')->truncate();
DB::table('gps')->truncate();
DB::table('asuransis')->truncate();
DB::table('jenis_asuransis')->truncate();
DB::table('jenis')->truncate();
exit

# 2. Seed ulang
php artisan db:seed --class=MasterOperasiDemoSeeder
```

---

## ✅ Checklist Sukses

Setelah seeding, cek apakah:

- [ ] Ada 6 jenis kendaraan di `/admin/jenis`
- [ ] Ada 5 kendaraan di `/admin/kendaraan`
- [ ] Ada 3 provider asuransi di `/admin/asuransi`
- [ ] Ada 3 provider GPS di `/admin/gps`
- [ ] Ada 3 supplier di `/admin/supplier`
- [ ] Ada 3 pelanggan di `/admin/pelanggan`
- [ ] Ada 3 sopir di `/admin/sopir`
- [ ] Ada 1 rental aktif di `/admin/rental`
- [ ] Toyota Hiace status **"Disewa"**
- [ ] Mitsubishi L300 status **"Service"**

Jika semua ✅, berarti seeding **BERHASIL**! 🎉

---

## 🆘 Troubleshooting

### Error: "Duplicate entry for key 'PRIMARY'"
**Solusi:**
```bash
php artisan migrate:fresh
php artisan db:seed --class=MasterOperasiDemoSeeder
```

### Error: "Foreign key constraint fails"
**Penyebab:** Urutan insert salah atau tabel tidak ada

**Solusi:**
```bash
# 1. Pastikan migration sudah jalan
php artisan migrate

# 2. Seed ulang
php artisan db:seed --class=MasterOperasiDemoSeeder
```

### Data Tidak Muncul
**Cek:**
1. Apakah seeder jalan tanpa error?
2. Login sebagai `superadmin`?
3. Database connection benar?

---

## 💡 Tips

1. **Jangan** run seeder ini di production
2. **Gunakan** untuk development/testing saja
3. **Backup** database sebelum migrate:fresh
4. **Custom** data sesuai kebutuhan di file seeder

---

## 📚 Dokumentasi Lengkap

Lihat file: `database/seeders/README_MASTER_OPERASI.md`

---

**Happy Testing!** 🚀
