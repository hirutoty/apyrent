# Test Checklist: PO & Pembayaran Split System

## Overview
Checklist untuk testing end-to-end sistem PO/Pembayaran yang baru (1 PO = 1 item).

**Test Environment:**
- Database: Fresh migration atau staging data
- User Roles: Admin, Superadmin, Keuangan
- Browser: Chrome/Firefox (latest)

---

## Test Scenarios

### Scenario 1: GPS Multi-Item Submission & Approval

#### 1.1 Create Multi-Item GPS
**Steps:**
1. Login sebagai Admin
2. Navigate ke **GPS Kendaraan**
3. Klik "Tambah GPS"
4. Pilih kendaraan
5. Tambah 3 GPS items dengan data berbeda:
   - Item 1: Type "Tracker A", Biaya 500000
   - Item 2: Type "Tracker B", Biaya 750000
   - Item 3: Type "Tracker C", Biaya 1000000
6. Upload lampiran untuk setiap item
7. Submit form

**Expected Results:**
- ✅ 3 PO created dengan `batch_id` sama (format: `BATCH-{timestamp}`)
- ✅ PO numbers: `PO-2026-XXX-A`, `PO-2026-XXX-B`, `PO-2026-XXX-C`
- ✅ 3 GPS records created dengan status `Menunggu Approve PO`
- ✅ Setiap GPS record punya `purchase_order_id` yang valid
- ✅ Flash message success muncul
- ✅ Redirect ke GPS index

**Verify in Database:**
```sql
-- Check POs created
SELECT po_id, batch_id, status, linked_record_id, linked_record_type, total_harga
FROM purchase_orders 
WHERE batch_id = 'BATCH-{timestamp}'
ORDER BY po_id;

-- Check GPS records
SELECT id, type, persetujuan, purchase_order_id, status_sewa
FROM gps_kendaraan 
WHERE purchase_order_id IN (SELECT id FROM purchase_orders WHERE batch_id = 'BATCH-{timestamp}');
```

---

#### 1.2 Approve PO #1
**Steps:**
1. Login sebagai Superadmin
2. Navigate ke **Purchase Order**
3. Filter tab: "Pending"
4. Klik PO pertama dari batch
5. Review data
6. Klik "Approve"
7. Isi catatan (optional)
8. Submit approval

**Expected Results:**
- ✅ PO status → `Disetujui`
- ✅ GPS record #1 status → `Menunggu Approve Pembayaran`
- ✅ Pembayaran created untuk PO #1
- ✅ Pembayaran `no_pr` format: `PR-GPS-XXX`
- ✅ Pembayaran status: `Diajukan`
- ✅ GPS record #1 punya `pembayaran_id` yang valid
- ✅ Flash message success

**Verify in Database:**
```sql
-- Check PO approved
SELECT po_id, status, disetujui_oleh, tanggal_persetujuan, pembayaran_id
FROM purchase_orders 
WHERE po_id = 'PO-2026-XXX-A';

-- Check GPS status
SELECT id, type, persetujuan, pembayaran_id
FROM gps_kendaraan 
WHERE purchase_order_id = {po_id};

-- Check Pembayaran created
SELECT no_pr, status, nominal, source_type, linked_record_id, linked_record_type
FROM pembayarans
WHERE id = {pembayaran_id};
```

---

#### 1.3 Approve Pembayaran #1
**Steps:**
1. Login sebagai Keuangan
2. Navigate ke **Pembayaran**
3. Filter tab: "Diajukan"
4. Klik Pembayaran #1
5. Review data
6. Klik "Approve"
7. Isi catatan (optional)
8. Submit approval

**Expected Results:**
- ✅ Pembayaran status → `Disetujui`
- ✅ GPS record #1 status → `Disetujui`
- ✅ GPS record #1 activated: `status_sewa` → `aktif`
- ✅ Flash message success

**Verify in Database:**
```sql
-- Check Pembayaran approved
SELECT no_pr, status, disetujui_oleh, tanggal_persetujuan
FROM pembayarans
WHERE id = {pembayaran_id};

-- Check GPS activated
SELECT id, type, persetujuan, status_sewa, tanggal_mulai
FROM gps_kendaraan 
WHERE id = {gps_id};
```

---

#### 1.4 Reject PO #2
**Steps:**
1. Login sebagai Superadmin
2. Navigate ke **Purchase Order**
3. Filter tab: "Pending"
4. Klik PO kedua dari batch
5. Klik "Reject"
6. Isi alasan penolakan: "Harga terlalu mahal"
7. Submit rejection

**Expected Results:**
- ✅ PO status → `Ditolak`
- ✅ PO `can_edit` → `true`
- ✅ GPS record #2 status → `Ditolak`
- ✅ Tidak ada Pembayaran created
- ✅ Flash message success

**Verify in Database:**
```sql
-- Check PO rejected
SELECT po_id, status, can_edit, catatan_approval, pembayaran_id
FROM purchase_orders 
WHERE po_id = 'PO-2026-XXX-B';

-- Check GPS status
SELECT id, type, persetujuan, pembayaran_id
FROM gps_kendaraan 
WHERE purchase_order_id = {po_id};
```

---

#### 1.5 Resubmit PO #2
**Steps:**
1. Login sebagai Admin
2. Navigate ke **GPS Kendaraan** atau **Purchase Order**
3. Cari GPS/PO yang ditolak
4. Klik "Ajukan Ulang"
5. Update data:
   - Ubah biaya jadi 650000
   - Upload lampiran baru (optional)
6. Submit resubmit

**Expected Results:**
- ✅ PO status → `Pending`
- ✅ PO `can_edit` → `false`
- ✅ PO `total_harga` updated → 650000
- ✅ PO `tanggal_po` → today
- ✅ PO `terakhir_diajukan` → now
- ✅ GPS record #2 status → `Menunggu Approve PO`
- ✅ Flash message success

**Verify in Database:**
```sql
-- Check PO resubmitted
SELECT po_id, status, can_edit, total_harga, tanggal_po, terakhir_diajukan
FROM purchase_orders 
WHERE po_id = 'PO-2026-XXX-B';

-- Check GPS status
SELECT id, type, persetujuan, biaya_sewa
FROM gps_kendaraan 
WHERE purchase_order_id = {po_id};
```

---

### Scenario 2: Pajak Single-Item Submission

#### 2.1 Create Pajak
**Steps:**
1. Login sebagai Admin
2. Navigate ke **Pajak Kendaraan**
3. Klik "Tambah Pajak"
4. Pilih kendaraan
5. Isi data:
   - Jenis Pajak: "STNK Tahunan"
   - Nominal: 2500000
   - Jatuh Tempo: (pilih tanggal)
6. Upload bukti attachment
7. Submit form

**Expected Results:**
- ✅ 1 PO created dengan format: `PO-2026-XXX-A`
- ✅ PO punya `batch_id` (meskipun single item)
- ✅ 1 Pajak record created dengan status `Menunggu Approve PO`
- ✅ Pajak record punya `purchase_order_id` yang valid
- ✅ Flash message success
- ✅ Redirect ke Pajak index

**Verify in Database:**
```sql
-- Check PO created
SELECT po_id, batch_id, status, source_type, linked_record_id, linked_record_type
FROM purchase_orders 
WHERE source_type = 'pajak'
ORDER BY id DESC LIMIT 1;

-- Check Pajak record
SELECT id, jenis_pajak, persetujuan, purchase_order_id, nominal
FROM pajak_kendaraan 
WHERE purchase_order_id = {po_id};
```

---

### Scenario 3: Service Part Multi-Item

#### 3.1 Create Service History dengan Parts
**Steps:**
1. Login sebagai Admin
2. Navigate ke **Service History**
3. Klik "Tambah Service"
4. Pilih kendaraan
5. Isi data service
6. Tambah 2 parts:
   - Part 1: "Ban Depan", Biaya 800000, Vendor A
   - Part 2: "Oli Mesin", Biaya 500000, Vendor B
7. Upload lampiran per part
8. Submit form

**Expected Results:**
- ✅ 2 PO created dengan `batch_id` sama
- ✅ PO numbers: `PO-2026-XXX-A`, `PO-2026-XXX-B`
- ✅ 1 ServiceHistory created
- ✅ 2 ServicePart records created dengan status `Menunggu Approve PO`
- ✅ Setiap ServicePart punya `purchase_order_id` yang valid
- ✅ Setiap ServicePart linked ke ServiceHistory yang sama

**Verify in Database:**
```sql
-- Check POs created
SELECT po_id, batch_id, status, source_type, linked_record_id, linked_record_type
FROM purchase_orders 
WHERE source_type = 'service_part' AND batch_id = 'BATCH-{timestamp}'
ORDER BY po_id;

-- Check ServiceParts
SELECT id, nama_part, biaya, persetujuan, purchase_order_id, service_history_id
FROM service_parts 
WHERE purchase_order_id IN (SELECT id FROM purchase_orders WHERE batch_id = 'BATCH-{timestamp}');
```

---

### Scenario 4: Status Filter & Display

#### 4.1 Test Status Filter - GPS
**Steps:**
1. Navigate ke **GPS Kendaraan**
2. Test filter dropdown "Semua Persetujuan"
3. Pilih "Menunggu Approve PO"
4. Verify results only show GPS with that status
5. Pilih "Menunggu Approve Pembayaran"
6. Verify results
7. Pilih "Disetujui"
8. Verify results

**Expected Results:**
- ✅ Filter bekerja dengan benar
- ✅ Pagination preserved setelah filter
- ✅ Status badge display consistent
- ✅ Count accurate di setiap filter

---

#### 4.2 Test Status Badge Display
**Steps:**
1. Navigate ke different views:
   - GPS Kendaraan index
   - Pajak Kendaraan index
   - KIR index
   - Service History (part level)
2. Verify status badge untuk setiap status:
   - `Menunggu Approve PO` → Purple badge
   - `Menunggu Approve Pembayaran` → Indigo badge
   - `Diajukan ke Pembayaran` → Blue badge
   - `Disetujui` → Green badge
   - `Ditolak` → Red badge
   - `Ditolak Pembayaran` → Orange badge

**Expected Results:**
- ✅ All badges display dengan warna yang benar
- ✅ Icon consistent di setiap badge
- ✅ Font size sesuai (default, sm, lg)
- ✅ No layout breaking

---

### Scenario 5: PO Index Display

#### 5.1 Verify Batch Grouping
**Steps:**
1. Login sebagai Superadmin
2. Navigate ke **Purchase Order**
3. Cari POs dengan batch_id sama (dari Scenario 1)
4. Verify display:
   - Kolom "Batch" shows badge dengan batch_id
   - Kolom "PO Number" shows po_id + tanggal
   - Kolom "Linked Record" shows tipe + ID + status badge

**Expected Results:**
- ✅ Batch badge displayed (indigo color)
- ✅ Semua PO dengan batch_id sama menampilkan badge yang sama
- ✅ Linked record badge shows correct type (GPS, Pajak, etc)
- ✅ Linked record status badge up-to-date

---

### Scenario 6: Edge Cases

#### 6.1 Concurrent Approval
**Steps:**
1. Create multi-item GPS (3 items)
2. Open 2 browser tabs sebagai Superadmin
3. Tab 1: Approve PO-A
4. Tab 2: Approve PO-B (almost simultaneously)
5. Verify no race condition

**Expected Results:**
- ✅ Both approvals succeed
- ✅ 2 Pembayaran created
- ✅ No duplicate records
- ✅ No database constraint violations

---

#### 6.2 Pembayaran Rejection
**Steps:**
1. Create GPS → Approve PO → Pembayaran created
2. Login sebagai Keuangan
3. Reject Pembayaran dengan catatan
4. Verify status update cascade

**Expected Results:**
- ✅ Pembayaran status → `Ditolak`
- ✅ GPS record status → `Ditolak Pembayaran`
- ✅ User bisa ajukan ulang dari Pembayaran

---

#### 6.3 Delete Linked Record Before Approval
**Steps:**
1. Create GPS (status: Menunggu Approve PO)
2. Attempt to delete GPS record
3. System should prevent or handle gracefully

**Expected Results:**
- ✅ Error message: "Tidak bisa hapus record yang sedang menunggu approval"
- OR
- ✅ Soft delete GPS + cascade update PO status ke "Cancelled"

---

## Performance Testing

### Load Test: Bulk Creation
**Steps:**
1. Create form dengan 20 GPS items
2. Submit
3. Measure time

**Expected Results:**
- ✅ Request completes < 10 seconds
- ✅ All 20 POs created successfully
- ✅ All 20 GPS records created
- ✅ No memory errors
- ✅ Database transactions complete

---

## Regression Testing

### Legacy PO Compatibility
**Steps:**
1. Find old PO (created before split system) in database
2. Attempt to approve using old `approve()` method
3. Verify no errors

**Expected Results:**
- ✅ Old PO still processable
- ✅ No breaking changes
- ✅ Deprecation warnings visible in logs (optional)

---

## Security Testing

### Authorization
**Steps:**
1. Login sebagai regular Admin (bukan Superadmin)
2. Attempt to access PO approval endpoint directly
3. Attempt to approve PO via POST request

**Expected Results:**
- ✅ 403 Forbidden error
- ✅ Redirect to unauthorized page
- ✅ No PO status changed

---

### SQL Injection
**Steps:**
1. Try SQL injection in filter fields:
   - Search: `' OR 1=1--`
   - Persetujuan filter: `Disetujui' OR '1'='1`
2. Submit

**Expected Results:**
- ✅ No SQL errors
- ✅ Results empty or filtered correctly
- ✅ No data leak

---

## Browser Compatibility

### Desktop Browsers
- [ ] Chrome (latest)
- [ ] Firefox (latest)
- [ ] Edge (latest)
- [ ] Safari (latest) - if Mac available

### Mobile Responsive
- [ ] iPhone Safari
- [ ] Android Chrome
- [ ] Tablet view

**Expected Results:**
- ✅ All forms functional
- ✅ Tables scroll horizontally on mobile
- ✅ Status badges readable
- ✅ No layout breaking

---

## Rollback Test

### Migration Rollback
**Steps:**
```bash
# Backup database first
php artisan migrate:rollback --step=4

# Verify tables rolled back
# Re-run migrations
php artisan migrate
```

**Expected Results:**
- ✅ Rollback completes without errors
- ✅ Tables return to previous state
- ✅ Re-migrate works
- ✅ No data corruption

---

## Test Summary Template

```
Test Date: __________
Tester: __________
Environment: [ ] Local [ ] Staging [ ] Production

Scenario 1: GPS Multi-Item
  1.1 Create Multi-Item: [ ] Pass [ ] Fail
  1.2 Approve PO: [ ] Pass [ ] Fail
  1.3 Approve Pembayaran: [ ] Pass [ ] Fail
  1.4 Reject PO: [ ] Pass [ ] Fail
  1.5 Resubmit PO: [ ] Pass [ ] Fail

Scenario 2: Pajak Single-Item
  2.1 Create Pajak: [ ] Pass [ ] Fail

Scenario 3: Service Part Multi-Item
  3.1 Create Service: [ ] Pass [ ] Fail

Scenario 4: Status Filter & Display
  4.1 Test Filter: [ ] Pass [ ] Fail
  4.2 Test Badge: [ ] Pass [ ] Fail

Scenario 5: PO Index Display
  5.1 Verify Batch: [ ] Pass [ ] Fail

Scenario 6: Edge Cases
  6.1 Concurrent: [ ] Pass [ ] Fail
  6.2 Rejection: [ ] Pass [ ] Fail
  6.3 Delete: [ ] Pass [ ] Fail

Overall Status: [ ] All Pass [ ] Issues Found
Issues: _______________________________________________
```

---

## Known Issues / Limitations

1. ~~**ServiceIncidentController** masih menggunakan manual PO creation (belum pakai interceptor split)~~ 
2. **Partial approval legacy code** masih ada untuk backward compatibility
3. **Data lama** (PO multi-item) tetap compatible tapi approval flow berbeda

### Bug Fixes Applied
- ✅ **[2026-12-20 00:17]** Fixed missing `purchase_order_id` column in `service_parts` table
  - Migration `2026_12_20_001707_add_purchase_order_id_to_service_parts_table.php` created
  - Column was missed in original `fix_purchase_order_foreign_keys` migration
  - Issue: SQL error when creating service parts → Fixed

- ✅ **[2026-12-20 00:18]** Fixed missing `replace_part_id` column error
  - Removed `replace_part_id` from ServicePart model `$fillable`
  - Column doesn't exist in database (only `replaced_by_part_id` exists)
  - `replace_part_id` was used in form data but not persisted → Cleaned up model
  - Issue: SQL error "Unknown column 'replace_part_id'" → Fixed

- ✅ **[2026-12-20 00:22]** Fixed `service_history_id` NOT NULL constraint error
  - Migration `2026_12_20_002256_make_service_history_id_nullable_in_service_parts.php` created
  - Made `service_history_id` nullable in `service_parts` table
  - Reason: With split system, ServicePart created before ServiceHistory (linked to PO first)
  - Issue: SQL error "Field 'service_history_id' doesn't have a default value" → Fixed

---

## Next Steps After Testing

1. ✅ All tests pass → Deploy to staging
2. ⚠️ Minor issues → Fix and re-test
3. ❌ Critical issues → Review implementation, rollback if necessary

**Deployment Checklist:**
- [ ] Database backup
- [ ] Run migrations on staging
- [ ] Test all scenarios on staging
- [ ] User acceptance testing (UAT)
- [ ] Deploy to production
- [ ] Monitor logs for 24 hours
- [ ] User training on new flow

---

**Last Updated:** December 2026
