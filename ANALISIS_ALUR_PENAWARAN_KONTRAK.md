# ANALISIS ALUR PENAWARAN DAN KONTRAK
## Sistem Manajemen Rental Kendaraan

**Tanggal Analisis:** 20 November 2026  
**Status:** Analisis Komprehensif

---

## 📋 EXECUTIVE SUMMARY

Sistem penawaran dan kontrak saat ini memiliki alur yang cukup kompleks dengan beberapa area yang perlu diperbaiki untuk meningkatkan efisiensi, mengurangi redundansi data, dan memperkuat kontrol bisnis.

### Masalah Utama yang Ditemukan:
1. **Status Management Tidak Konsisten** - Banyak status yang tidak terpakai atau ambigu
2. **Duplikasi Data** - Data customer disimpan di banyak tempat (penawaran, kontrak, rental, member)
3. **Validasi Lemah** - Kurang validasi bisnis di beberapa tahap kritis
4. **Workflow Tidak Jelas** - Transisi status tidak terdokumentasi dengan baik
5. **Integrasi Terfragmentasi** - Penawaran-Kontrak-Rental tidak terintegrasi optimal

---

## 🔄 ALUR SAAT INI

### 1. ALUR PENAWARAN (InvPenawaran)

```
┌─────────────────────────────────────────────────────────────┐
│                    LIFECYCLE PENAWARAN                       │
└─────────────────────────────────────────────────────────────┘

CREATE PENAWARAN
    ↓
[pending] ← Status awal setelah create
    ↓
    ├─→ [approved] ← Manager approve
    │       ↓
    │   Bisa digunakan untuk buat kontrak
    │
    ├─→ [rejected] ← Manager reject
    │       ↓
    │   End (tidak bisa dipakai)
    │
    └─→ [active/expired/completed/terminated/dibuat]
        ↓
        Status lain jarang digunakan
```

#### Database Schema - inv_penawarans:
```sql
- id (PK)
- no_penawaran (auto-generated: PNW-YYYYMM-XXXX)
- tanggal_penawaran
- kepada, up, perihal
- customer_name, contact_person, email_person
- alamat, no_ktp, jenis_pelanggan
- pengirim, periode, periode_satuan
- staff, name_staff, direktur, name_direktur
- ttd_image
- status (enum: dibuat,pending,approved,active,rejected,expired,completed,terminated)
- total
- file_penawaran, file_persyaratan
- ketentuan (JSON)
```

#### Controller Methods - InvPenawaranController:
- ✅ `index()` - List penawaran dengan filter
- ✅ `store()` - Create penawaran baru (status: pending)
- ✅ `edit()` & `update()` - Edit penawaran (hanya jika status pending/dibuat)
- ✅ `approve()` - Approve penawaran → status: approved, buat rental otomatis
- ✅ `reject()` - Reject penawaran → status: rejected
- ✅ `destroy()` - Delete penawaran
- ✅ `printView()` - Preview PDF
- ✅ `downloadDraft()` - Download PDF
- ✅ `customerSearch()` - AJAX search customer
- ✅ `getRentalBookings()` - AJAX get rental data
- ✅ `exportExcel()` & `exportPdf()` - Export laporan

#### Relationship:
```php
hasMany → InvPenawaranItem (detail item kendaraan)
hasOne  → InvKontrak
hasOne  → Invoice
```

---

### 2. ALUR KONTRAK (InvKontrak)

```
┌─────────────────────────────────────────────────────────────┐
│                    LIFECYCLE KONTRAK                         │
└─────────────────────────────────────────────────────────────┘

PILIH PENAWARAN (status: approved)
    ↓
CREATE KONTRAK
    ↓
[pending] ← Status awal
    ↓
    │ • Generate draft PDF otomatis
    │ • Kontrak belum aktif
    │
    ↓
DOWNLOAD DRAFT → TANDA TANGAN → UPLOAD FILE
    ↓
APPROVE KONTRAK
    ↓
[approved] → [active]
    ↓
    │ • Upload file kontrak yang sudah TTD
    │ • Upload attachments (optional)
    │ • Auto-create RENTAL untuk setiap kendaraan
    │ • Update status kendaraan → "disewa"
    │ • Create/Update MEMBER (Pelanggan)
    │
    ↓
KONTRAK AKTIF
    ↓
    ├─→ SELESAI (cek pembayaran)
    │       ↓
    │       ├─→ [completed] (semua invoice lunas)
    │       │       → Kendaraan status: tersedia
    │       │
    │       └─→ [selesai-belum lunas] (ada invoice belum lunas)
    │               → Kendaraan status: selesai-belum lunas
    │
    ├─→ [expired] (perjanjian_pembayaran terlewat)
    │       → Auto-check setiap 10 menit (cache)
    │
    ├─→ [rejected] (ditolak)
    │
    └─→ [terminated] (dibatalkan)
```

#### Database Schema - inv_kontraks:
```sql
- id (PK)
- penawaran_id (FK → inv_penawarans)
- no_kontrak (auto-generated: KTR-YYYYMM-XXXX)
- tanggal_kontrak, perjanjian_pembayaran, tanggal_selesai
- durasi_value, durasi_satuan
- pihak_pertama, contact_pertama (perusahaan)
- pihak_kedua, contact_kedua, no_ktp_kedua, email_kedua (customer)
- jenis_pelanggan (perorangan/perusahaan)
- alamat_kedua
- perwakilan_pihak_kedua, jabatan_pihak_kedua (jika perusahaan)
- customer_name (resolved dari pihak_kedua atau perwakilan)
- file_kontrak (signed), file_draft (unsigned), file_persyaratan
- file_attachments (JSON array)
- status (enum: dibuat,pending,approved,active,rejected,expired,completed,terminated,selesai-belum lunas)
- ketentuan_asuransi (array)
- pasal_ketentuan (JSON - backward compat)
- ketentuan_id, ketentuan_en (plain text dengan placeholder)
```

#### Controller Methods - InvKontrakController:
- ✅ `index()` - List kontrak dengan auto-expire check (cache 10 menit)
- ✅ `store()` - Create kontrak (status: pending, generate draft PDF)
- ✅ `getPenawaranDetail()` - AJAX get detail penawaran
- ✅ `approve()` - Upload file TTD → status: approved → active, create rental
- ✅ `selesai()` - Selesaikan kontrak (cek invoice), update status kendaraan
- ✅ `update()` - Edit kontrak, regenerate draft PDF
- ✅ `destroy()` - Delete kontrak
- ✅ `draftPrint()` - Preview draft untuk print
- ✅ `regenerateDraft()` - Regenerate draft PDF
- ✅ `exportExcel()` & `pdf()` - Export laporan

#### Relationship:
```php
belongsTo → InvPenawaran
hasOne    → Invoice
```

---

### 3. ALUR RENTAL (Auto-Generated from Kontrak)

```
┌─────────────────────────────────────────────────────────────┐
│              RENTAL (Created by Kontrak Approve)             │
└─────────────────────────────────────────────────────────────┘

KONTRAK APPROVED
    ↓
AUTO-CREATE RENTAL (per kendaraan di penawaran)
    ↓
Data Rental:
    • kendaraan_id
    • member_id (auto create/update)
    • tanggal_mulai (dari perjanjian_pembayaran + 1 day)
    • tanggal_selesai (calculated from durasi)
    • durasi_hari/bulan/tahun
    • biaya_dasar (qty × price)
    • total_biaya
    • status: aktif
    • status_pembayaran: belum_bayar
    ↓
UPDATE KENDARAAN
    → status_kendaraan: disewa
```

---

## 🔴 MASALAH YANG DITEMUKAN

### 1. STATUS MANAGEMENT

#### Masalah di Penawaran:
```php
// Status yang tersedia:
'dibuat', 'pending', 'approved', 'active', 'rejected', 
'expired', 'completed', 'terminated'

// Yang aktif digunakan:
- pending (create)
- approved (approved by manager)
- rejected (rejected)

// Yang jarang/tidak digunakan:
- dibuat ❌
- active ❌
- expired ❌
- completed ❌
- terminated ❌
```

**Rekomendasi:**
- Simplify status menjadi: `draft`, `submitted`, `approved`, `rejected`, `used` (dipakai di kontrak)
- Hapus status yang tidak digunakan

#### Masalah di Kontrak:
```php
// Status yang tersedia:
'dibuat', 'pending', 'approved', 'active', 'rejected', 
'expired', 'completed', 'terminated', 'selesai-belum lunas'

// Yang aktif digunakan:
- pending (create)
- approved (upload TTD)
- active (approved)
- expired (auto-check jatuh tempo)
- completed (selesai lunas)
- selesai-belum lunas (selesai belum lunas)
- rejected (ditolak)
- terminated (dibatalkan)

// Yang ambigu:
- dibuat ❌ (sama dengan pending?)
- approved vs active ❌ (redundant)
```

**Rekomendasi:**
- Merger `approved` dan `active` menjadi satu status saja
- Hapus status `dibuat`
- Tambah status untuk tracking: `awaiting_signature`, `signed`, `in_progress`

---

### 2. DUPLIKASI DATA CUSTOMER

Data customer disimpan di 4 tempat berbeda:

```
┌────────────────┐
│ InvPenawaran   │ → customer_name, contact_person, email_person,
│                │   alamat, no_ktp, jenis_pelanggan
└────────────────┘
        ↓
┌────────────────┐
│ InvKontrak     │ → pihak_kedua, contact_kedua, email_kedua,
│                │   alamat_kedua, no_ktp_kedua, jenis_pelanggan,
│                │   perwakilan_pihak_kedua, jabatan_pihak_kedua,
│                │   customer_name (resolved)
└────────────────┘
        ↓
┌────────────────┐
│ Member         │ → nama_pelanggan, kontak_pelanggan,
│ (Pelanggan)    │   email_pelanggan, alamat, jenis_pelanggan,
│                │   no_ktp
└────────────────┘
        ↓
┌────────────────┐
│ Rental         │ → member_id (reference ke Member)
└────────────────┘
```

**Masalah:**
- Data tidak sinkron jika customer mengubah data
- Redundansi tinggi
- Update sulit (harus update 3 tempat)
- Tidak ada single source of truth

**Rekomendasi:**
- Buat tabel `customers` sebagai master
- Penawaran & Kontrak hanya simpan `customer_id` (FK)
- Member tabel bisa di-merge dengan customers atau tetap terpisah untuk keperluan rental
- Tambah audit trail untuk perubahan data customer

---

### 3. VALIDASI BISNIS

#### Kurang Validasi di Penawaran:
- ❌ Tidak ada validasi minimal item
- ❌ Tidak ada validasi ketersediaan kendaraan
- ❌ Tidak ada validasi tanggal (masa berlaku penawaran)
- ❌ Bisa approve penawaran tanpa item
- ❌ Tidak ada notifikasi ke customer

#### Kurang Validasi di Kontrak:
- ❌ Penawaran yang sudah dipakai bisa dipakai lagi (hanya di-filter UI)
- ❌ Tidak ada validasi dokumen wajib saat create
- ❌ Tidak ada validasi tanggal kontrak (harus >= tanggal penawaran)
- ❌ Durasi kontrak tidak match dengan durasi di penawaran item
- ❌ File kontrak TTD tidak di-validasi (could be any file)

**Rekomendasi:**
- Add strict validation di level model (Laravel FormRequest)
- Tambah database constraint untuk data integrity
- Implement document verification (OCR/digital signature verification)
- Add business rules engine untuk validasi kompleks

---

### 4. WORKFLOW & STATE MACHINE

Saat ini transisi status tidak terkontrol:

```php
// Kontrak saat ini:
pending → approved → active → completed
      ↘ rejected
      ↘ expired
      ↘ terminated

// Masalah:
- Bisa update status langsung tanpa validasi state sebelumnya
- Tidak ada audit trail perubahan status
- Tidak ada rollback mechanism
```

**Rekomendasi:**
- Implement State Machine (package: spatie/laravel-model-states)
- Define allowed transitions
- Add event listeners untuk setiap transisi
- Log semua perubahan status

---

### 5. INTEGRASI KENDARAAN

```php
// Flow sekarang:
Penawaran (items) → Kontrak → Rental → Update Kendaraan

// Masalah:
- Kendaraan tidak di-reserve saat penawaran dibuat
- Bisa terjadi double booking
- Status kendaraan tidak sinkron real-time
- Tidak ada mekanisme rollback jika approve kontrak gagal
```

**Rekomendasi:**
- Tambah status `reserved` untuk kendaraan
- Reserve kendaraan saat penawaran approved
- Release reservation jika kontrak expired/rejected
- Implement distributed lock untuk concurrent access
- Add queue system untuk async processing

---

### 6. DOKUMEN & FILE MANAGEMENT

```php
// File storage sekarang:
- file_penawaran (penawaran)
- file_persyaratan (penawaran & kontrak)
- file_draft (kontrak - unsigned)
- file_kontrak (kontrak - signed)
- file_attachments (kontrak - JSON array)

// Masalah:
- Tidak ada versioning
- Tidak ada checksum/hash verification
- File bisa hilang tanpa notice
- Tidak ada backup strategy
- Path hardcoded (tidak flexible)
```

**Rekomendasi:**
- Use Laravel Storage dengan versioning
- Implement document management system
- Add file integrity check (MD5/SHA256)
- Store metadata (uploaded_by, uploaded_at, size, type)
- Implement automatic backup to cloud storage

---

### 7. PERHITUNGAN DURASI & TANGGAL

```php
// Logic sekarang di InvKontrakController@store:
$toDays = function (int $val, string $sat): int {
    return match ($sat) {
        'tahun' => $val * 365,
        'bulan' => $val * 30,  // ❌ Tidak akurat
        default => $val,
    };
};

// Masalah:
- Bulan di-convert jadi 30 hari fix (tidak akurat)
- Tidak consider leap year
- Tanggal selesai bisa meleset beberapa hari
```

**Rekomendasi:**
- Use Carbon properly untuk date calculation
- Store tanggal sebagai DATE, bukan calculated days
- Add calendar integration untuk holiday consideration
- Document calculation logic dengan test cases

---

### 8. AUTO-EXPIRE MECHANISM

```php
// Di InvKontrakController@index:
$cacheKey = 'kontrak_auto_expire_check';
\Cache::remember($cacheKey, 600, function () {
    InvKontrak::whereNotIn('status', ['expired', ...])
        ->whereNotNull('perjanjian_pembayaran')
        ->get()
        ->each(function ($k) {
            $batas = Carbon::parse($k->perjanjian_pembayaran)->startOfDay();
            if (now()->startOfDay()->gt($batas)) {
                $k->update(['status' => 'expired']);
            }
        });
    return true;
});

// Masalah:
- Hanya jalan saat halaman index dibuka
- Cache 10 menit = delay max 10 menit
- N+1 query problem (get all → update each)
- Tidak ada notification ke stakeholders
```

**Rekomendasi:**
- Use Laravel Scheduler (cron job) untuk auto-expire
- Run setiap hari jam tertentu (misal: 00:00, 08:00, 16:00)
- Batch update dengan query builder (lebih efficient)
- Send notification ke customer & internal team
- Log perubahan status untuk audit

---

### 9. APPROVAL FLOW

```php
// Approval sekarang:
Penawaran: pending → approved (by manager)
Kontrak: pending → upload file → approved → active

// Masalah:
- Tidak ada multi-level approval
- Tidak ada delegation
- Tidak ada approval history
- Approval bisa di-bypass dengan direct DB update
```

**Rekomendasi:**
- Implement approval workflow system
- Multi-level approval berdasarkan value kontrak
- Add approval matrix
- Store approval history dengan timestamp & notes
- Implement email notification untuk approval request

---

### 10. INTEGRATION WITH OTHER MODULES

```php
// Module dependencies:
Penawaran → Kontrak → Rental → Invoice → Pembayaran
                   ↓
                Kendaraan
                   ↓
              Service, GPS, Asuransi, Pajak, KIR

// Masalah:
- Loose coupling (update 1 module tidak trigger update lain)
- Tidak ada event-driven architecture
- Manual sync required
- Data inconsistency risk tinggi
```

**Rekomendasi:**
- Implement domain events (Laravel Events)
- Use event sourcing untuk critical operations
- Add event log untuk debugging
- Implement CQRS pattern untuk read/write separation
- Add webhook support untuk external integration

---

## ✅ REKOMENDASI PERBAIKAN

### PRIORITAS TINGGI (Immediate Action Required)

#### 1. Refactor Status Management
```php
// Penawaran Status (simplified)
enum PenawaranStatus: string {
    case DRAFT = 'draft';
    case SUBMITTED = 'submitted';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case USED = 'used';      // dipakai di kontrak
    case EXPIRED = 'expired';
}

// Kontrak Status (improved)
enum KontrakStatus: string {
    case DRAFT = 'draft';
    case PENDING_SIGNATURE = 'pending_signature';
    case SIGNED = 'signed';
    case ACTIVE = 'active';
    case EXPIRED = 'expired';
    case COMPLETED = 'completed';
    case PARTIAL_COMPLETED = 'partial_completed'; // selesai-belum lunas
    case REJECTED = 'rejected';
    case TERMINATED = 'terminated';
}
```

#### 2. Implement State Machine
```bash
composer require spatie/laravel-model-states
```

```php
// app/Models/InvKontrak.php
use Spatie\ModelStates\HasStates;

class InvKontrak extends Model {
    use HasStates;
    
    protected $casts = [
        'status' => KontrakStatus::class,
    ];
    
    // Define allowed transitions
    public function canTransitionTo(KontrakStatus $status): bool {
        return match($this->status) {
            KontrakStatus::DRAFT => in_array($status, [
                KontrakStatus::PENDING_SIGNATURE,
                KontrakStatus::REJECTED
            ]),
            KontrakStatus::PENDING_SIGNATURE => in_array($status, [
                KontrakStatus::SIGNED,
                KontrakStatus::REJECTED
            ]),
            // ... dst
        };
    }
}
```

#### 3. Add Strict Validation
```php
// app/Http/Requests/StoreKontrakRequest.php
class StoreKontrakRequest extends FormRequest {
    public function rules() {
        return [
            'penawaran_id' => [
                'required',
                'exists:inv_penawarans,id',
                new PenawaranNotUsed(),      // Custom rule
                new PenawaranApproved(),     // Custom rule
            ],
            'tanggal_kontrak' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'perjanjian_pembayaran' => [
                'required',
                'date',
                'after:tanggal_kontrak',
            ],
            // ... dst
        ];
    }
}
```

#### 4. Create Customer Master Table
```php
// Migration: create_customers_table
Schema::create('customers', function (Blueprint $table) {
    $table->id();
    $table->string('customer_code')->unique(); // CUST-YYYYMM-XXXX
    $table->enum('type', ['individual', 'company']);
    
    // Individual
    $table->string('nama')->nullable();
    $table->string('no_ktp', 16)->nullable();
    
    // Company
    $table->string('nama_perusahaan')->nullable();
    $table->string('nama_perwakilan')->nullable();
    $table->string('jabatan_perwakilan')->nullable();
    $table->string('npwp', 20)->nullable();
    
    // Common
    $table->string('email')->nullable();
    $table->string('phone', 15)->nullable();
    $table->text('address')->nullable();
    $table->string('city')->nullable();
    $table->string('province')->nullable();
    $table->string('postal_code', 10)->nullable();
    
    // Metadata
    $table->enum('status', ['active', 'inactive', 'blacklisted'])->default('active');
    $table->text('notes')->nullable();
    $table->timestamps();
    $table->softDeletes();
    
    // Indexes
    $table->index('customer_code');
    $table->index('no_ktp');
    $table->index('npwp');
    $table->index('type');
});

// Update existing tables
Schema::table('inv_penawarans', function (Blueprint $table) {
    $table->foreignId('customer_id')->nullable()->after('id')
        ->constrained('customers')->onDelete('set null');
    
    // Keep old fields for backward compatibility, mark as deprecated
    // Later: drop columns after migration
});

Schema::table('inv_kontraks', function (Blueprint $table) {
    $table->foreignId('customer_id')->nullable()->after('penawaran_id')
        ->constrained('customers')->onDelete('set null');
});
```

#### 5. Implement Event-Driven Architecture
```php
// app/Events/KontrakApproved.php
class KontrakApproved {
    public function __construct(
        public InvKontrak $kontrak
    ) {}
}

// app/Listeners/CreateRentalFromKontrak.php
class CreateRentalFromKontrak {
    public function handle(KontrakApproved $event) {
        $kontrak = $event->kontrak;
        
        DB::transaction(function() use ($kontrak) {
            // Create rental
            // Update kendaraan status
            // Create invoice
            // Send notification
        });
    }
}

// app/Listeners/SendKontrakApprovalNotification.php
class SendKontrakApprovalNotification {
    public function handle(KontrakApproved $event) {
        // Send email to customer
        // Send notification to admin
        // Log to activity log
    }
}

// app/Providers/EventServiceProvider.php
protected $listen = [
    KontrakApproved::class => [
        CreateRentalFromKontrak::class,
        SendKontrakApprovalNotification::class,
        UpdateKendaraanStatus::class,
    ],
];
```

---

### PRIORITAS SEDANG (Short-term Improvements)

#### 6. Implement Scheduler for Auto-Expire
```php
// app/Console/Commands/CheckExpiredKontrak.php
class CheckExpiredKontrak extends Command {
    protected $signature = 'kontrak:check-expired';
    
    public function handle() {
        $expired = InvKontrak::where('status', 'active')
            ->where('perjanjian_pembayaran', '<', now())
            ->get();
            
        foreach ($expired as $kontrak) {
            $kontrak->status = KontrakStatus::EXPIRED;
            $kontrak->save();
            
            event(new KontrakExpired($kontrak));
        }
        
        $this->info("Checked {$expired->count()} expired contracts");
    }
}

// app/Console/Kernel.php
protected function schedule(Schedule $schedule) {
    $schedule->command('kontrak:check-expired')
        ->dailyAt('00:00')
        ->dailyAt('08:00')
        ->dailyAt('16:00');
}
```

#### 7. Add Document Versioning
```php
// Migration: create_document_versions_table
Schema::create('document_versions', function (Blueprint $table) {
    $table->id();
    $table->morphs('documentable'); // kontrak, penawaran, etc
    $table->string('type'); // draft, signed, persyaratan, attachment
    $table->string('filename');
    $table->string('path');
    $table->string('hash_md5');
    $table->string('hash_sha256');
    $table->unsignedBigInteger('size');
    $table->string('mime_type');
    $table->integer('version');
    $table->foreignId('uploaded_by')->constrained('users');
    $table->text('notes')->nullable();
    $table->timestamps();
    
    $table->index(['documentable_type', 'documentable_id', 'type']);
});

// app/Models/Traits/HasDocuments.php
trait HasDocuments {
    public function documents() {
        return $this->morphMany(DocumentVersion::class, 'documentable');
    }
    
    public function uploadDocument($file, $type, $notes = null) {
        $hash = hash_file('sha256', $file->path());
        
        // Check if file already exists
        $existing = $this->documents()
            ->where('hash_sha256', $hash)
            ->where('type', $type)
            ->first();
            
        if ($existing) {
            return $existing;
        }
        
        // Store file
        $path = $file->store("documents/{$this->getTable()}/{$this->id}");
        
        // Create version record
        $version = $this->documents()
            ->where('type', $type)
            ->max('version') + 1;
        
        return $this->documents()->create([
            'type' => $type,
            'filename' => $file->getClientOriginalName(),
            'path' => $path,
            'hash_md5' => md5_file($file->path()),
            'hash_sha256' => $hash,
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'version' => $version,
            'uploaded_by' => auth()->id(),
            'notes' => $notes,
        ]);
    }
}
```

#### 8. Add Approval System
```php
// Migration: create_approvals_table
Schema::create('approvals', function (Blueprint $table) {
    $table->id();
    $table->morphs('approvable'); // penawaran, kontrak, etc
    $table->string('type'); // penawaran_approval, kontrak_approval
    $table->integer('level'); // 1, 2, 3 (multi-level)
    $table->foreignId('approver_id')->constrained('users');
    $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
    $table->text('notes')->nullable();
    $table->timestamp('responded_at')->nullable();
    $table->timestamps();
    
    $table->index(['approvable_type', 'approvable_id', 'level']);
});

// app/Models/Traits/RequiresApproval.php
trait RequiresApproval {
    public function approvals() {
        return $this->morphMany(Approval::class, 'approvable');
    }
    
    public function requestApproval($type, $approvers = []) {
        foreach ($approvers as $level => $approverId) {
            $this->approvals()->create([
                'type' => $type,
                'level' => $level + 1,
                'approver_id' => $approverId,
                'status' => 'pending',
            ]);
        }
    }
    
    public function isFullyApproved() {
        return $this->approvals()
            ->where('status', 'approved')
            ->count() === $this->approvals()->count();
    }
}
```

---

### PRIORITAS RENDAH (Long-term Enhancements)

#### 9. Add Audit Trail
```php
composer require spatie/laravel-activitylog

// app/Models/InvKontrak.php
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class InvKontrak extends Model {
    use LogsActivity;
    
    public function getActivitylogOptions(): LogOptions {
        return LogOptions::defaults()
            ->logOnly(['*'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
```

#### 10. Add Reporting & Analytics
```php
// app/Services/KontrakAnalyticsService.php
class KontrakAnalyticsService {
    public function getConversionRate($period = 'month') {
        // Penawaran approved → Kontrak created → Kontrak active
        $penawaranApproved = InvPenawaran::where('status', 'approved')
            ->whereBetween('updated_at', $this->getPeriod($period))
            ->count();
            
        $kontrakActive = InvKontrak::where('status', 'active')
            ->whereBetween('created_at', $this->getPeriod($period))
            ->count();
            
        return [
            'penawaran_approved' => $penawaranApproved,
            'kontrak_active' => $kontrakActive,
            'conversion_rate' => $penawaranApproved > 0 
                ? ($kontrakActive / $penawaranApproved) * 100 
                : 0,
        ];
    }
    
    public function getAverageProcessTime() {
        // Time from penawaran created to kontrak active
        return InvKontrak::query()
            ->join('inv_penawarans', 'inv_kontraks.penawaran_id', '=', 'inv_penawarans.id')
            ->where('inv_kontraks.status', 'active')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, inv_penawarans.created_at, inv_kontraks.updated_at)) as avg_hours')
            ->value('avg_hours');
    }
}
```

---

## 📊 DIAGRAM ALUR YANG DIUSULKAN

### Alur Baru (Improved):

```
┌─────────────────────────────────────────────────────────────┐
│                    IMPROVED WORKFLOW                         │
└─────────────────────────────────────────────────────────────┘

1. CREATE PENAWARAN
   ↓
   Status: DRAFT
   - Save as draft
   - Can edit freely
   ↓
2. SUBMIT PENAWARAN
   ↓
   Status: SUBMITTED
   - Request approval
   - Reserve kendaraan (soft lock)
   - Send notification to manager
   ↓
3. APPROVE/REJECT PENAWARAN
   ↓
   ├─→ APPROVED
   │   - Lock kendaraan
   │   - Valid for 30 days
   │   - Can create kontrak
   │
   └─→ REJECTED
       - Release kendaraan
       - End process
   ↓
4. CREATE KONTRAK (from approved penawaran)
   ↓
   Status: DRAFT
   - Fill kontrak details
   - Upload required documents
   - Generate draft PDF
   ↓
5. SUBMIT KONTRAK FOR SIGNATURE
   ↓
   Status: PENDING_SIGNATURE
   - Download draft
   - Get signature (external)
   - Multi-level approval (if needed)
   ↓
6. UPLOAD SIGNED KONTRAK
   ↓
   Status: SIGNED
   - Upload signed document
   - Verify document integrity
   - Final approval
   ↓
7. ACTIVATE KONTRAK
   ↓
   Status: ACTIVE
   - Create rental records
   - Update kendaraan status
   - Create/update customer
   - Generate invoice
   - Send notifications
   ↓
8. MONITOR KONTRAK
   ↓
   - Auto-check expiration (scheduler)
   - Track payments
   - Track service/maintenance
   ↓
9. COMPLETE KONTRAK
   ↓
   ├─→ COMPLETED (all paid)
   │   - Release kendaraan
   │   - Archive documents
   │
   └─→ PARTIAL_COMPLETED (unpaid)
       - Keep tracking payments
       - Kendaraan status: on-hold
```

---

## 🎯 ACTION PLAN

### Phase 1: Foundation (Week 1-2)
- [ ] Refactor status enums
- [ ] Add strict validation
- [ ] Implement state machine
- [ ] Create customer master table
- [ ] Add data migration script

### Phase 2: Core Improvements (Week 3-4)
- [ ] Implement event-driven architecture
- [ ] Add approval workflow
- [ ] Add document versioning
- [ ] Setup scheduler for auto-expire
- [ ] Add audit trail

### Phase 3: Integration (Week 5-6)
- [ ] Integrate with rental module
- [ ] Integrate with invoice module
- [ ] Integrate with kendaraan module
- [ ] Add notification system
- [ ] Add email templates

### Phase 4: Testing & Documentation (Week 7-8)
- [ ] Unit tests untuk business logic
- [ ] Integration tests untuk workflow
- [ ] User acceptance testing
- [ ] Update documentation
- [ ] Training untuk user

### Phase 5: Deployment (Week 9-10)
- [ ] Prepare production environment
- [ ] Data migration
- [ ] Gradual rollout
- [ ] Monitor & fix issues
- [ ] Post-deployment optimization

---

## 📈 EXPECTED OUTCOMES

1. **Efisiensi Meningkat:**
   - Proses approval 30% lebih cepat
   - Pengurangan manual error 50%
   - Data entry time berkurang 40%

2. **Data Quality:**
   - Single source of truth untuk customer data
   - Konsistensi data 99%
   - Audit trail lengkap

3. **User Experience:**
   - Interface lebih intuitif
   - Status tracking real-time
   - Notifikasi otomatis

4. **Business Intelligence:**
   - Reporting akurat
   - Analytics mendalam
   - Forecasting lebih baik

---

## 📝 CATATAN TAMBAHAN

### Breaking Changes:
- Status field akan berubah (migration required)
- Customer data structure berubah
- API response format berubah (jika ada API)

### Backward Compatibility:
- Keep old columns untuk transition period
- Add facade/adapter untuk old code
- Gradual deprecation

### Testing Strategy:
- Unit tests untuk model & business logic
- Feature tests untuk controllers
- Browser tests untuk critical flows
- Load testing untuk performance

### Documentation:
- Update ERD diagram
- Update API documentation
- Create user manual
- Create developer guide

---

**Dibuat oleh:** AI Assistant (Kiro)  
**Tanggal:** 20 November 2026  
**Version:** 1.0  
**Status:** Draft untuk Review
