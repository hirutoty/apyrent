# STRUKTUR MODAL EDIT INVOICE DENGAN 2 TAB

## Konsep
Modal Edit Invoice diubah menjadi 2 tab seperti Modal Tambah:
- **Tab 1**: Informasi Dasar & Dokumen (dengan field dasar readonly)
- **Tab 2**: Preview & Periode/Remaks (editable, load data dari DB)

## Struktur HTML Utama

```html
<!-- MODAL EDIT -->
<div id="modalEdit" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-7xl max-h-[95vh] flex flex-col">
        
        <!-- HEADER -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 flex-shrink-0">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Edit Invoice</h2>
                <p class="text-xs text-gray-500 mt-0.5">Perbarui data invoice dan periode</p>
            </div>
            <button type="button" id="closeEditModal" class="...">×</button>
        </div>

        <!-- TAB NAVIGATION -->
        <div class="flex border-b border-gray-200 px-6 flex-shrink-0">
            <button type="button" id="editTab1Btn" class="tab-edit-btn active">
                <i class="fa fa-info-circle"></i> Informasi Dasar
            </button>
            <button type="button" id="editTab2Btn" class="tab-edit-btn">
                <i class="fa fa-list-alt"></i> Preview & Periode
            </button>
        </div>

        <!-- FORM CONTAINER (scrollable) -->
        <form id="formEdit" method="POST" enctype="multipart/form-data" class="flex-1 overflow-y-auto">
            @csrf
            @method('PUT')
            
            <!-- TAB 1 CONTENT -->
            <div id="editTab1Content" class="tab-edit-content active">
                <!-- Informasi Dasar (READONLY) -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                    <h4 class="text-xs font-bold text-gray-500 uppercase mb-3">
                        <i class="fa fa-lock text-gray-400 mr-1"></i> Informasi Dasar (Read-Only)
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label>No Invoice</label>
                            <input id="edit_invoice_no" type="text" readonly class="...bg-gray-100">
                        </div>
                        <div>
                            <label>Tanggal Invoice</label>
                            <input id="edit_invoice_date" type="date" name="invoice_date" readonly class="...bg-gray-100">
                        </div>
                        <div>
                            <label>Customer</label>
                            <input id="edit_customer_name" type="text" name="customer_name" readonly class="...bg-gray-100">
                        </div>
                        <!-- dst... semua field dasar readonly -->
                    </div>
                </div>

                <!-- Relasi Dokumen (Editable) -->
                <div class="mt-6">
                    <!-- Penawaran, Kontrak, Kendaraan rows -->
                </div>

                <!-- Informasi Invoice (Editable) -->
                <div class="mt-6">
                    <!-- PPN, PPH, Total, Rekening PPN -->
                </div>

                <!-- Status (Editable) -->
                <div class="mt-6">
                    <!-- Status invoice, Payment status -->
                </div>

                <!-- Penandatangan (Editable) -->
                <div class="mt-6">
                    <!-- Staff & Direktur TTD -->
                </div>
            </div>

            <!-- TAB 2 CONTENT -->
            <div id="editTab2Content" class="tab-edit-content hidden">
                <!-- Preview Invoice -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 id="edit_preview_invoice_no" class="text-2xl font-bold">-</h3>
                            <p id="edit_preview_customer" class="text-sm text-gray-600">-</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500">Grand Total</p>
                            <p id="edit_preview_grand_total" class="text-2xl font-bold text-blue-600">Rp 0</p>
                        </div>
                    </div>
                </div>

                <!-- Periode Management -->
                <div class="mt-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-gray-700">Periode & Remaks</h4>
                        <button type="button" id="editAddPeriodeBtn" class="btn-primary-sm">
                            <i class="fa fa-plus"></i> Tambah Periode
                        </button>
                    </div>
                    
                    <!-- List Periode (Load from DB) -->
                    <div id="editPeriodeList" class="space-y-4">
                        <!-- Rendered by JS: renderEditPeriodeList() -->
                    </div>
                </div>
            </div>

            <!-- FOOTER BUTTONS -->
            <div class="border-t border-gray-100 px-6 py-4 flex justify-end gap-2 flex-shrink-0">
                <button type="button" id="closeEditModal2" class="btn-cancel">Batal</button>
                <button type="submit" class="btn-primary">
                    <i class="fa fa-save"></i> Update Invoice
                </button>
            </div>
        </form>
    </div>
</div>
```

## JavaScript Functions Yang Dibutuhkan

### 1. Tab Switching untuk Edit Modal
```javascript
// Global state untuk edit modal
window._editPeriodeState = {
    list: [],
    nextTempId: -1
};
window._editInvoiceId = null;

// Tab switching
document.getElementById('editTab1Btn').onclick = () => switchEditTab(1);
document.getElementById('editTab2Btn').onclick = () => switchEditTab(2);

function switchEditTab(tabNumber) {
    // Hide all tabs
    document.querySelectorAll('.tab-edit-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.tab-edit-btn').forEach(el => el.classList.remove('active'));
    
    // Show selected tab
    document.getElementById(`editTab${tabNumber}Content`).classList.remove('hidden');
    document.getElementById(`editTab${tabNumber}Btn`).classList.add('active');
    
    // If switching to tab 2, populate preview
    if (tabNumber === 2) {
        populateEditPreview();
    }
}
```

### 2. Load Invoice Data untuk Edit
```javascript
async function openEditInvoice(invoiceId) {
    try {
        // Fetch invoice data
        const response = await fetch(`/admin/invoices/${invoiceId}/edit`, {
            headers: { 'Accept': 'application/json' }
        });
        const data = await response.json();
        
        // Store invoice ID
        window._editInvoiceId = invoiceId;
        
        // Populate Tab 1 fields (readonly + editable)
        document.getElementById('edit_invoice_no').value = data.invoice.invoice_no;
        document.getElementById('edit_invoice_date').value = data.invoice.invoice_date;
        document.getElementById('edit_customer_name').value = data.invoice.customer_name;
        // ... dst semua field
        
        // Populate relasi (penawaran, kontrak, kendaraan)
        populateEditRelations(data);
        
        // Load periodes & remaks untuk Tab 2
        await loadEditPeriodes(invoiceId);
        
        // Set form action
        document.getElementById('formEdit').action = `/admin/invoices/${invoiceId}`;
        
        // Show modal
        openModal(document.getElementById('modalEdit'));
        switchEditTab(1);
        
    } catch (error) {
        console.error('Error loading invoice:', error);
        alert('Gagal memuat data invoice');
    }
}
```

### 3. Load Periodes untuk Tab 2
```javascript
async function loadEditPeriodes(invoiceId) {
    try {
        const periodes = await fetch(`/admin/invoices/${invoiceId}/periodes`)
            .then(r => r.json());
        
        // Convert to edit state format
        window._editPeriodeState.list = periodes.map(p => ({
            id: p.id,              // Real ID from DB
            start: p.start_date,
            end: p.end_date,
            name: p.periode_name,
            remaks: p.remaks.map(r => ({
                id: r.id,          // Real remak ID
                name: r.item_name,
                desc: r.description,
                qty: r.qty,
                price: r.price,
                subtotal: r.subtotal
            }))
        }));
        
        // Render list
        renderEditPeriodeList();
        
    } catch (error) {
        console.error('Error loading periodes:', error);
    }
}
```

### 4. Render Periode List (Tab 2)
```javascript
function renderEditPeriodeList() {
    const container = document.getElementById('editPeriodeList');
    
    if (window._editPeriodeState.list.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-gray-400">
                <i class="fa fa-calendar-times text-3xl mb-2"></i>
                <p>Belum ada periode</p>
            </div>`;
        return;
    }
    
    container.innerHTML = window._editPeriodeState.list
        .map((p, idx) => renderEditPeriodeCard(p, idx))
        .join('');
}

function renderEditPeriodeCard(periode, index) {
    const remaksHtml = periode.remaks
        .map(r => `
            <tr>
                <td>${r.name}</td>
                <td>${r.qty}</td>
                <td class="text-right">${formatRupiah(r.price)}</td>
                <td class="text-right font-semibold">${formatRupiah(r.subtotal)}</td>
                <td class="text-center">
                    <button type="button" onclick="editEditRemak(${index}, ${r.id})" class="text-yellow-500 hover:text-yellow-700">
                        <i class="fa fa-edit"></i>
                    </button>
                    <button type="button" onclick="deleteEditRemak(${index}, ${r.id})" class="text-red-500 hover:text-red-700 ml-2">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    
    return `
        <div class="border border-gray-200 rounded-xl overflow-hidden">
            <div class="bg-blue-50 px-4 py-3 flex justify-between items-center">
                <div>
                    <span class="font-semibold">${periode.name || 'Periode ' + (index + 1)}</span>
                    <span class="text-xs text-gray-500 ml-2">${periode.start} s/d ${periode.end}</span>
                </div>
                <div class="flex gap-2">
                    <button type="button" onclick="addEditRemak(${index})" class="btn-sm btn-primary">
                        <i class="fa fa-plus"></i> Tambah Remak
                    </button>
                    <button type="button" onclick="editEditPeriode(${index})" class="btn-sm btn-warning">
                        <i class="fa fa-edit"></i>
                    </button>
                    <button type="button" onclick="deleteEditPeriode(${index})" class="btn-sm btn-danger">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-3 py-2">Remark</th>
                        <th class="text-center px-3 py-2 w-16">Qty</th>
                        <th class="text-right px-3 py-2 w-28">Harga</th>
                        <th class="text-right px-3 py-2 w-28">Subtotal</th>
                        <th class="text-center px-3 py-2 w-20">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    ${remaksHtml || '<tr><td colspan="5" class="text-center py-4 text-gray-400">Belum ada remaks</td></tr>'}
                </tbody>
            </table>
        </div>`;
}
```

### 5. CRUD Operations untuk Periode & Remaks

```javascript
// Add new periode (temp or save to DB)
async function addEditPeriode() {
    // Show modal untuk input tanggal
    // Setelah OK, POST ke /admin/invoices/{id}/periodes
    // Lalu reload loadEditPeriodes()
}

// Edit periode
async function editEditPeriode(index) {
    const periode = window._editPeriodeState.list[index];
    // Show modal edit, lalu PUT ke /admin/invoices/{id}/periodes/{periodeId}
}

// Delete periode
async function deleteEditPeriode(index) {
    if (!confirm('Hapus periode ini?')) return;
    
    const periode = window._editPeriodeState.list[index];
    if (periode.id > 0) {
        // Real ID dari DB → DELETE ke API
        await fetch(`/admin/invoices/${window._editInvoiceId}/periodes/${periode.id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken }
        });
    }
    
    // Remove from state
    window._editPeriodeState.list.splice(index, 1);
    renderEditPeriodeList();
}

// Add remak
async function addEditRemak(periodeIndex) {
    // Show modal input remak
    // POST ke /admin/invoices/{id}/periodes/{periodeId}/remaks
    // Reload loadEditPeriodes()
}

// Edit remak
async function editEditRemak(periodeIndex, remakId) {
    // Show modal edit
    // PUT ke /admin/invoices/{id}/periodes/{periodeId}/remaks/{remakId}
}

// Delete remak
async function deleteEditRemak(periodeIndex, remakId) {
    if (!confirm('Hapus remak ini?')) return;
    
    const periode = window._editPeriodeState.list[periodeIndex];
    await fetch(`/admin/invoices/${window._editInvoiceId}/periodes/${periode.id}/remaks/${remakId}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken }
    });
    
    await loadEditPeriodes(window._editInvoiceId);
}
```

### 6. Submit Form Edit
```javascript
document.getElementById('formEdit').onsubmit = async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    try {
        const response = await fetch(this.action, {
            method: 'POST', // Laravel method spoofing via _method=PUT
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        if (response.ok) {
            alert('Invoice berhasil diupdate!');
            window.location.reload();
        } else {
            const error = await response.json();
            alert('Error: ' + (error.message || 'Gagal update'));
        }
    } catch (error) {
        console.error(error);
        alert('Terjadi kesalahan saat update invoice');
    }
};
```

## CSS Styling untuk Tab

```css
/* Tab buttons */
.tab-edit-btn {
    padding: 12px 24px;
    font-size: 13px;
    font-weight: 600;
    color: #6b7280;
    border-bottom: 3px solid transparent;
    transition: all 0.2s;
    cursor: pointer;
    background: none;
    border-left: none;
    border-right: none;
    border-top: none;
}

.tab-edit-btn:hover {
    color: #3b82f6;
    background: #eff6ff;
}

.tab-edit-btn.active {
    color: #2563eb;
    border-bottom-color: #2563eb;
    background: #eff6ff;
}

/* Tab content */
.tab-edit-content {
    padding: 24px;
}

.tab-edit-content.hidden {
    display: none;
}
```

## Notes Implementasi

1. **Field Readonly di Tab 1**: Semua field informasi dasar (no invoice, customer, tanggal, alamat, dll) dibuat `readonly` dan `bg-gray-100` untuk visual readonly

2. **Load Data dari DB**: Saat modal edit dibuka, fetch data invoice + periodes/remaks dari API endpoint `/admin/invoices/{id}/edit`

3. **CRUD Periode/Remaks**: Semua operasi CRUD langsung hit API, tidak disimpan di state temporary seperti form tambah

4. **Submit Form**: Hanya update data di Tab 1 (relasi, status, TTD). Periode/remaks sudah diupdate via API individual

5. **Preview Tab 2**: Menampilkan data real-time dari state yang sudah di-load

## Endpoint API Yang Dibutuhkan (Sudah Ada)

✅ `GET /admin/invoices/{id}/edit` - Load invoice data
✅ `PUT /admin/invoices/{id}` - Update invoice
✅ `GET /admin/invoices/{id}/periodes` - List periodes
✅ `POST /admin/invoices/{id}/periodes` - Create periode
✅ `PUT /admin/invoices/{id}/periodes/{periode}` - Update periode
✅ `DELETE /admin/invoices/{id}/periodes/{periode}` - Delete periode
✅ `POST /admin/invoices/{id}/periodes/{periode}/remaks` - Create remak
✅ `PUT /admin/invoices/{id}/periodes/{periode}/remaks/{remak}` - Update remak
✅ `DELETE /admin/invoices/{id}/periodes/{periode}/remaks/{remak}` - Delete remak

Semua endpoint sudah tersedia di `InvoicePeriodeController`!
