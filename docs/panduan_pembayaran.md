# BAB: PEMBAYARAN

![Halaman Pembayaran](images/pembayaran-01-halaman.png)

Menu **Pembayaran** digunakan untuk memantau dan mengelola semua permintaan pembayaran (PR/Purchase Request) yang masuk dari berbagai modul sistem, seperti perpanjangan dokumen kendaraan, service, dan pengeluaran operasional lainnya.

---

## A. LIHAT DASHBOARD PEMBAYARAN

Cara melihat ringkasan dan daftar pembayaran:

1. Klik menu **"Pembayaran"** di sidebar

2. Sistem akan menampilkan dashboard dengan **Stat Cards** berisi:

   - **Total PR** - Jumlah total permintaan pembayaran dan nominal keseluruhan
   - **Diajukan** - Jumlah item yang sedang menunggu approval dari superadmin
   - **Pending** - Jumlah item yang masih dalam proses penyusunan/draft
   - **Disetujui** - Jumlah item yang sudah disetujui untuk dibayar
   - **Ditolak** - Jumlah item yang ditolak dan perlu direvisi

3. Di bawah stat cards, terdapat **tabel daftar pembayaran** yang menampilkan:
   - No. PR (nomor permintaan pembayaran)
   - Tanggal pengajuan
   - Departemen pengaju
   - Pemohon (nama yang mengajukan)
   - Jenis pengeluaran (dari modul mana)
   - Nominal
   - Status
   - Aksi

4. Gunakan **Tab Filter** untuk melihat pembayaran berdasarkan status:
   - **Untuk Superadmin:**
     - Diajukan (default) - PR yang perlu di-review
     - Disetujui - PR yang sudah approved
     - Ditolak - PR yang ditolak
     - Pending - PR draft yang belum diajukan
     - Semua - Tampilkan semua status
   
   - **Untuk User Biasa:**
     - Semua (default)
     - Pending
     - Diajukan
     - Disetujui
     - Ditolak

---

## B. FILTER DAN CARI PEMBAYARAN

Cara mempersempit pencarian pembayaran dengan filter:

1. Gunakan **Filter Jenis Pengeluaran** untuk melihat pembayaran dari sumber tertentu:
   - Service Part
   - Service Incident
   - Service Asuransi (klaim)
   - Perpanjangan Pajak
   - Perpanjangan Asuransi
   - Perpanjangan GPS
   - Perpanjangan KIR
   - Perpanjangan STNK
   - Dan lainnya

2. Gunakan **Filter Bulan** untuk melihat pembayaran dalam periode tertentu
   - Pilih bulan dan tahun dari dropdown
   - Data akan ter-filter otomatis

3. **Superadmin** dapat menggunakan **Filter Departemen** untuk melihat pembayaran dari departemen tertentu

4. Gunakan **Sort** untuk mengurutkan data:
   - **Terbaru** - Pembayaran terbaru muncul di atas
   - **Terlama** - Pembayaran terlama muncul di atas

5. Hasil filter akan langsung ditampilkan di tabel

**Catatan:** Kombinasi filter dapat digunakan bersamaan untuk pencarian yang lebih spesifik.

---

## C. LIHAT DETAIL PEMBAYARAN

Cara melihat informasi lengkap pembayaran:

1. Cari pembayaran yang ingin dilihat di tabel

2. Klik tombol **"Detail"** atau icon mata pada kolom Aksi

3. Sistem akan menampilkan modal atau halaman detail berisi:

   **Informasi Umum:**
   - No. PR
   - Tanggal pengajuan
   - Departemen
   - Pemohon
   - Status pembayaran

   **Sumber Pembayaran:**
   - Jenis pengeluaran (dari modul mana)
   - Referensi (ID kendaraan, nomor service, dll)
   - Keterangan tambahan

   **Detail Items:**
   - Daftar barang/jasa yang di-request
   - Nominal per item
   - Status approval per item (untuk pembayaran dengan approval bertahap)
   - Total nominal

   **Riwayat Approval:**
   - Siapa yang approve/reject
   - Kapan di-approve/reject
   - Catatan/alasan approval/rejection

   **Dokumen Pendukung:**
   - Lampiran yang di-upload (jika ada)
   - Bukti pembayaran (untuk yang sudah disetujui)

4. Klik **"Tutup"** untuk kembali ke halaman daftar

---

## D. PROSES APPROVAL PEMBAYARAN (Superadmin)

Cara menyetujui atau menolak permintaan pembayaran:

![Modal Approval](images/pembayaran-02-approval.png)

### D.1 Approve/Reject Pembayaran Keseluruhan

Untuk pembayaran dengan 1 item atau approval sekaligus:

1. Buka halaman **tab "Diajukan"** untuk melihat PR yang perlu di-review

2. Klik tombol **"Detail"** atau **"Approve"** pada pembayaran yang akan diproses

3. Review informasi pembayaran:
   - Cek nominal dan kewajaran permintaan
   - Cek departemen dan pemohon
   - Cek dokumen pendukung (jika ada)

4. Pilih keputusan:
   - **Klik "Setujui"** jika pembayaran layak disetujui
   - **Klik "Tolak"** jika ada masalah atau perlu revisi

5. **Jika menyetujui:**
   - Upload bukti approval (opsional)
   - Tambahkan catatan (opsional)
   - Klik "Simpan"

6. **Jika menolak:**
   - **Wajib** isi alasan penolakan
   - Jelaskan apa yang perlu diperbaiki
   - Klik "Simpan"

7. Status pembayaran akan berubah:
   - Disetujui → Masuk ke tab "Disetujui", siap dibayar
   - Ditolak → Masuk ke tab "Ditolak", pemohon bisa ajukan ulang

### D.2 Approve/Reject Per-Item

Untuk pembayaran dari **Service** atau **Perpanjangan** yang memiliki multiple items:

1. Buka pembayaran yang akan diproses

2. Sistem akan menampilkan **tabel items** dengan kolom aksi per-item

3. Review setiap item:
   - Nama barang/jasa
   - Nominal
   - Keterangan/spesifikasi

4. Tentukan keputusan **per-item**:
   - **Centang "Approve"** untuk item yang disetujui
   - **Centang "Reject"** untuk item yang ditolak
   - Tambahkan **catatan** jika perlu (terutama untuk item yang ditolak)

5. Klik **"Simpan Keputusan"**

6. Sistem akan memproses approval partial:
   - Item yang di-approve → Masuk ke daftar yang bisa dibayar
   - Item yang di-reject → Pemohon bisa revisi dan ajukan ulang
   - Status PR akan menunjukkan "Partial Approved" jika sebagian item disetujui

**Keuntungan Approval Per-Item:**
- Tidak perlu menolak seluruh pembayaran jika hanya 1-2 item bermasalah
- Pembayaran urgent bisa segera diproses
- Item yang ditolak bisa direvisi tanpa menunda item lain

---

## E. RESUBMIT PEMBAYARAN YANG DITOLAK

Cara mengajukan ulang pembayaran yang ditolak:

1. Buka **tab "Ditolak"** untuk melihat pembayaran yang ditolak

2. Klik tombol **"Lihat Detail"** untuk membaca alasan penolakan

3. Baca dengan teliti **catatan dari approver** untuk mengetahui apa yang perlu diperbaiki

4. Klik tombol **"Ajukan Ulang"** pada pembayaran yang akan diresubmit

5. Sistem akan membuka form edit atau mengarahkan ke modul sumber:
   - **Service/Perpanjangan:** Kembali ke halaman modul asal untuk revisi data
   - **Pembayaran manual:** Form edit langsung di menu Pembayaran

6. Lakukan perbaikan sesuai feedback:
   - Perbaiki nominal jika terlalu tinggi
   - Lengkapi dokumen yang kurang
   - Perbaiki keterangan yang tidak jelas
   - Revisi item yang bermasalah

7. Klik **"Ajukan Kembali"** atau **"Simpan"**

8. Status pembayaran akan berubah:
   - Kembali ke status **"Diajukan"**
   - Masuk antrian review superadmin
   - Badge "Resubmit" akan muncul untuk menandai bahwa ini pengajuan ulang

**Tips Resubmit:**
- Baca alasan penolakan dengan seksama
- Komunikasi dengan approver jika ada yang tidak jelas
- Upload dokumen pendukung yang diminta
- Pastikan semua perbaikan sudah dilakukan sebelum resubmit

---

## F. SUMBER DATA PEMBAYARAN

Pembayaran di sistem berasal dari berbagai modul:

### F.1 Service Kendaraan
- **Service Part** - Pembelian spare part untuk service rutin
- **Service Incident** - Perbaikan kerusakan mendadak
- **Service Asuransi** - Klaim ke asuransi untuk kerusakan

Pembayaran dibuat otomatis saat **Purchase Order (PO) disetujui** dari modul Service.

### F.2 Perpanjangan Dokumen
- **Perpanjangan Pajak** - Bayar pajak tahunan kendaraan
- **Perpanjangan Asuransi** - Perpanjang polis asuransi
- **Perpanjangan GPS** - Biaya sewa GPS tracking
- **Perpanjangan KIR** - Uji KIR tahunan
- **Perpanjangan STNK** - Perpanjang STNK 5 tahunan

Pembayaran dibuat otomatis saat perpanjangan diajukan dari modul masing-masing.

### F.3 Pengeluaran Lainnya
- Invoice rental dari customer
- Pengeluaran operasional lain yang disetujui

**Catatan:** Semua pembayaran yang masuk ke menu ini sudah melewati approval di modul asalnya. Menu Pembayaran adalah **approval tahap akhir** sebelum dana dicairkan.

---

## TIPS PENGGUNAAN

**Untuk User/Pemohon:**
- **Monitor status** pembayaran yang diajukan secara berkala
- **Lengkapi dokumen** pendukung agar proses approval lancar
- **Baca alasan penolakan** dengan teliti sebelum resubmit
- **Ajukan urgent request** dengan catatan yang jelas

**Untuk Superadmin/Approver:**
- **Review secara berkala** agar tidak ada pembayaran yang tertunda
- **Berikan catatan jelas** saat menolak agar mudah diperbaiki
- **Gunakan approval per-item** untuk mempercepat pembayaran urgent
- **Cek kewajaran nominal** sesuai budget departemen
- **Prioritaskan pembayaran** yang mempengaruhi operasional (pajak jatuh tempo, service urgent)

**Untuk Monitoring:**
- **Gunakan filter bulan** untuk laporan bulanan
- **Filter departemen** untuk tracking budget per divisi
- **Export data** (jika tersedia) untuk analisis di Excel
- **Perhatikan stat cards** untuk overview cepat kondisi pembayaran
