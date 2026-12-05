# Fix: Alert "Pilih periode terlebih dahulu" (False Positive)

## 🐛 Bug Report
**Symptom:**  
Alert **"Pilih periode terlebih dahulu"** selalu muncul meski data berhasil masuk dan benar.

**Root Cause:**  
Ada **2 event listener DUPLIKAT** untuk button `saveTambahRemak`:
1. **Line 3349** - Event listener LAMA (Tab 2 lokal) - masih aktif ❌
2. **Line 3595** - Event listener BARU (global state) - sistem aktif ✅

Event listener lama tereksekusi **DULUAN**, makanya alert selalu muncul sebelum data disimpan oleh listener baru.

---

## ✅ Fix yang Dilakukan

### **Comment/Disable Event Listener Lama (Line 3349-3365)**

**Before:**
```javascript
// ====== SIMPAN REMAK (mode lokal) ======
document.getElementById('saveTambahRemak')?.addEventListener('click', function() {
    const text  = document.getElementById('tambahRemakText').value.trim();
    const qty   = parseInt(document.getElementById('tambahRemakQty').value) || 1;
    const price = parseFloat(document.getElementById('tambahRemakPrice').value) || 0;
    if (!text) { alert('Keterangan wajib diisi.'); return; }

    const pi = window._aktivLokalPeriodeIdx;
    if (pi === undefined || pi === null || !window._lokalPeriodes?.[pi]) {
        alert('Pilih periode terlebih dahulu.'); return; // ❌ ALERT INI!
    }
    window._lokalPeriodes[pi].remaks.push({ text, qty, price });

    closeModal(document.getElementById('modalTambahRemak'));
    renderPeriodeListLokal();
});
```

**After:**
```javascript
// ====== SIMPAN REMAK (mode lokal) - DEPRECATED ======
// ⚠️ TAB 2 SUDAH DIGANTI DENGAN SISTEM BARU (periode & remark global state)
// Event listener ini di-disable untuk menghindari conflict dengan sistem baru

/* COMMENTED OUT - DEPRECATED
document.getElementById('saveTambahRemak')?.addEventListener('click', function() {
    // ... old code ...
});
*/
```

**Result:**
- Event listener lama **tidak tereksekusi** lagi
- Hanya event listener BARU (line 3595) yang jalan
- Alert **"Pilih periode terlebih dahulu"** tidak muncul lagi ✅

---

## 🧪 Testing Results

### Before Fix:
```
User Click [Simpan Remark]
        ↓
Event Listener LAMA (line 3349) execute first
        ↓
   Validate _aktivLokalPeriodeIdx?
   └─ undefined → ❌ Alert "Pilih periode terlebih dahulu"
        ↓
Event Listener BARU (line 3595) execute
        ↓
   Data tersimpan ✅ (tapi user sudah lihat alert salah)
```

### After Fix:
```
User Click [Simpan Remark]
        ↓
Event Listener BARU (line 3595) execute (hanya ini)
        ↓
   Validate _activeRemakPeriodeIdx?
   └─ Valid → Save data ✅
        ↓
✅ No alert, data langsung masuk
```

---

## 📊 Why Multiple Event Listeners?

**Sejarah Kode:**
1. **Tab 2 Lokal** (sistem lama) - Pakai `window._lokalPeriodes` array
2. **Tab 2 Global** (sistem baru) - Pakai `window._periodeState.list` array
3. Event listener lama **tidak dihapus** saat refactor → **CONFLICT**

**Solution:**
- Comment/disable listener lama
- Keep listener baru (line 3595) sebagai satu-satunya handler

---

## ✅ Benefits
1. **No False Positive Alert** - Alert tidak muncul lagi
2. **No Conflict** - Hanya 1 event listener aktif
3. **Clean Code** - Old code di-comment dengan penjelasan, bukan dihapus
4. **Easy Rollback** - Jika ada masalah, tinggal uncomment

---

**Status:** ✅ FIXED  
**Files Modified:** `resources/views/admin/invoice/index.blade.php`  
**Lines Changed:** Line 3349-3365 (commented out duplicate event listener)
