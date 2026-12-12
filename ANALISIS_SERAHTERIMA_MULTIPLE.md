# Analisis: Serah Terima Multiple Input

## Konsep
User bisa input multiple serah terima dalam 1 form untuk mempercepat proses input.

## Requirements
1. **Dalam 1 form bisa input banyak rental sekaligus**
2. **Validasi: tidak boleh duplikat no_rental dalam 1 form**
3. **Validasi: tidak boleh duplikat kendaraan dalam 1 form**
4. **Di tabel tetap ditampilkan terpisah per baris**

## Design

### Frontend (Form)
```
┌─────────────────────────────────────┐
│  Rental #1                          │
│  - Pilih Rental (Dropdown)          │
│  - Data Keluar (semua field)        │
│  [Tombol Hapus]                     │
└─────────────────────────────────────┘

┌─────────────────────────────────────┐
│  Rental #2                          │
│  - Pilih Rental (Dropdown)          │
│  - Data Keluar (semua field)        │
│  [Tombol Hapus]                     │
└─────────────────────────────────────┘

[➕ Tambah Rental Lain]
[Simpan Semua] [Batal]
```

### Backend (Controller)
```php
public function storeMultipleBooking(Request $request)
{
    // Validasi array input
    $request->validate([
        'rentals' => 'required|array|min:1',
        'rentals.*.id_rental' => 'required|exists:rentals,id|distinct',
        // ... other fields
    ]);
    
    // Loop dan save
    foreach ($request->rentals as $rental) {
        SerahterimaBook::create($rental);
    }
}
```

### JavaScript
- Dynamic add/remove rows
- Validasi duplikasi rental sebelum submit
- Auto-disable option yang sudah dipilih di dropdown lain

## Implementation Steps
1. ✅ Buat route baru untuk store multiple
2. ✅ Update controller dengan method `storeMultipleBooking` & `storeMultipleKontrak`
3. ✅ Update view dengan form multiple
4. ✅ Tambah JavaScript untuk dynamic rows + validasi
5. ✅ Testing

## Notes
- Edit tetap single (1 record per form)
- Delete tetap single
- Multiple hanya untuk input baru (create)
