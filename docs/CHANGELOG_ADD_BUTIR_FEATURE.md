# Changelog: Fitur Menambahkan Butir ke Periode Akreditasi

**Tanggal:** 16 Desember 2025  
**Versi:** 1.0.0  
**Status:** ✅ Completed

---

## 📋 Summary

Menambahkan fitur untuk menambahkan butir akreditasi secara individual atau multiple ke periode akreditasi tertentu. Fitur ini melengkapi fitur copy butir yang sudah ada sebelumnya.

---

## ✨ Fitur Baru

### 1. Add Single Butir to Periode

- **Endpoint:** `POST /api/periode-akreditasi/{id}/add-butir`
- **Fungsi:** Menambahkan satu butir akreditasi ke periode
- **Validasi:** Kode, nama, parent_id, instrumen, dll
- **Auto-generate:** Urutan butir otomatis jika tidak diisi

### 2. Add Multiple Butir to Periode

- **Endpoint:** `POST /api/periode-akreditasi/{id}/add-multiple-butir`
- **Fungsi:** Menambahkan beberapa butir sekaligus ke periode
- **Batch processing:** Efisien untuk menambahkan banyak butir

---

## 🔧 Technical Changes

### Service Layer

**File:** `app/Services/ButirAkreditasiService.php`

**Methods Added:**

1. `addButirToPeriode(int $periodeId, array $data): ButirAkreditasi`

   - Menambahkan butir ke periode dengan validasi lengkap
   - Auto-generate urutan
   - Validasi parent harus di periode yang sama
   - Menggunakan instrumen dari periode jika tidak diisi

2. `addMultipleButirToPeriode(int $periodeId, array $butirsData): array`
   - Batch processing untuk multiple butir
   - Transaction handling untuk data consistency
   - Return created count dan collection butir

**Features:**

- ✅ Transaction handling (DB::beginTransaction/commit/rollback)
- ✅ Comprehensive logging
- ✅ Parent validation (same periode, same instrumen)
- ✅ Auto-generate urutan based on existing butir
- ✅ Default values (is_mandatory = true)
- ✅ Instrumen inheritance from periode

### Controller Layer

**File:** `app/Http/Controllers/Api/PeriodeAkreditasiController.php`

**Methods Added:**

1. `addButir(Request $request, string $id): JsonResponse`

   - Handle single butir addition
   - Request validation
   - Error handling dengan response yang jelas

2. `addMultipleButir(Request $request, string $id): JsonResponse`
   - Handle multiple butir addition
   - Array validation untuk butirs
   - Batch processing response

**Validation Rules:**

```php
'kode' => 'required|string|max:50'
'nama' => 'required|string|max:255'
'deskripsi' => 'nullable|string'
'instrumen' => 'nullable|string|max:50'
'kategori' => 'nullable|string|max:100'
'bobot' => 'nullable|numeric|min:0|max:100'
'parent_id' => 'nullable|integer|exists:butir_akreditasis,id'
'urutan' => 'nullable|integer|min:1'
'is_mandatory' => 'nullable|boolean'
'metadata' => 'nullable|array'
```

### Routes

**File:** `routes/api.php`

**Routes Added:**

```php
Route::post('periode-akreditasi/{id}/add-butir', [PeriodeAkreditasiController::class, 'addButir']);
Route::post('periode-akreditasi/{id}/add-multiple-butir', [PeriodeAkreditasiController::class, 'addMultipleButir']);
```

---

## 📚 Documentation

### Files Created:

1. **`docs/API_PERIODE_AKREDITASI_ADD_BUTIR.md`**

   - Dokumentasi lengkap API
   - Request/response examples
   - Error handling guide
   - Testing guide

2. **`docs/examples/add-butir-to-periode-example.http`**

   - HTTP request examples
   - Test cases (success & error)
   - Ready to use dengan REST Client

3. **`docs/CHANGELOG_ADD_BUTIR_FEATURE.md`** (this file)
   - Summary perubahan
   - Technical details

### Updated Files:

1. **`API_README.md`**
   - Added reference to new feature
   - Link to detailed documentation

---

## 🎯 Use Cases

### Use Case 1: Menambahkan Butir Custom

Ketika template tidak memiliki butir yang dibutuhkan, user dapat menambahkan butir custom ke periode.

**Example:**

```json
POST /api/periode-akreditasi/5/add-butir
{
    "kode": "CUSTOM-1",
    "nama": "Butir Custom untuk Kebutuhan Khusus",
    "kategori": "Custom",
    "bobot": 5.0
}
```

### Use Case 2: Menambahkan Sub-Butir

Menambahkan sub-butir di bawah butir parent yang sudah ada.

**Example:**

```json
POST /api/periode-akreditasi/5/add-butir
{
    "kode": "1.1.1",
    "nama": "Sub Butir Visi",
    "parent_id": 100,
    "kategori": "Tata Pamong",
    "bobot": 2.0
}
```

### Use Case 3: Batch Import Butir

Import beberapa butir sekaligus dari sumber eksternal.

**Example:**

```json
POST /api/periode-akreditasi/5/add-multiple-butir
{
    "butirs": [
        {"kode": "1", "nama": "Butir 1", ...},
        {"kode": "2", "nama": "Butir 2", ...},
        {"kode": "3", "nama": "Butir 3", ...}
    ]
}
```

---

## 🔍 Validation & Business Rules

### 1. Periode Validation

- ✅ Periode harus exist (404 jika tidak ditemukan)
- ✅ Butir akan di-assign ke periode yang ditentukan

### 2. Parent Validation

- ✅ Parent harus exist
- ✅ Parent harus di periode yang sama
- ✅ Parent harus memiliki instrumen yang sama
- ✅ Prevent circular reference (inherited dari existing logic)

### 3. Instrumen Handling

- ✅ Jika tidak diisi, gunakan instrumen dari periode
- ✅ Jika diisi, harus match dengan parent (jika ada parent)

### 4. Urutan Auto-Generate

- ✅ Jika tidak diisi, ambil max urutan + 1
- ✅ Scope: per periode dan per parent_id
- ✅ Memudahkan user tidak perlu manual input urutan

### 5. Default Values

- ✅ `is_mandatory`: default `true`
- ✅ `periode_akreditasi_id`: auto-set dari parameter
- ✅ `instrumen`: inherit dari periode jika kosong

---

## 🧪 Testing

### Manual Testing

1. ✅ Test add single butir (success case)
2. ✅ Test add single butir dengan parent_id
3. ✅ Test add multiple butir
4. ✅ Test validation errors (kode required, nama required)
5. ✅ Test parent validation (parent tidak di periode yang sama)
6. ✅ Test periode tidak ditemukan (404)
7. ✅ Test auto-generate urutan
8. ✅ Test instrumen inheritance

### Test Files

- `docs/examples/add-butir-to-periode-example.http` - HTTP test cases

### Recommended Testing Tools

- REST Client (VS Code extension)
- Postman
- cURL

---

## 📊 Comparison with Existing Features

| Feature         | Add Butir     | Copy from Template          | Copy from Periode          |
| --------------- | ------------- | --------------------------- | -------------------------- |
| **Endpoint**    | `/add-butir`  | `/copy-butir-from-template` | `/copy-butir-from-periode` |
| **Jumlah**      | 1 atau custom | Semua template              | Semua butir periode        |
| **Sumber**      | Manual input  | Template butir              | Periode lain               |
| **Validasi**    | Per butir     | Cek periode kosong          | Cek periode kosong         |
| **Flexibility** | ⭐⭐⭐⭐⭐    | ⭐⭐⭐                      | ⭐⭐⭐                     |
| **Speed**       | Medium        | Fast (bulk)                 | Fast (bulk)                |
| **Use Case**    | Custom butir  | Setup awal                  | Duplikasi                  |

---

## 🚀 Future Enhancements

### Potential Improvements:

1. **Bulk Import from Excel/CSV**

   - Import butir dari file Excel
   - Mapping columns to butir fields

2. **Butir Template Library**

   - Library butir yang sering digunakan
   - Quick add dari library

3. **Butir Reordering**

   - Drag & drop untuk ubah urutan
   - Batch update urutan

4. **Butir Duplication**

   - Duplicate butir dalam periode yang sama
   - Copy butir ke periode lain (individual)

5. **Butir Import from Another Periode (Selective)**
   - Pilih butir tertentu dari periode lain
   - Tidak harus semua butir

---

## 📝 Notes

- Fitur ini **complement** existing copy features, tidak replace
- Cocok untuk **custom butir** yang tidak ada di template
- Mendukung **hierarki parent-child** dengan validasi ketat
- **Transaction-safe** dengan rollback on error
- **Comprehensive logging** untuk debugging dan audit trail

---

## ✅ Checklist

- [x] Service layer implementation
- [x] Controller implementation
- [x] Route registration
- [x] Request validation
- [x] Error handling
- [x] Transaction handling
- [x] Logging
- [x] Documentation (API docs)
- [x] Documentation (examples)
- [x] Documentation (changelog)
- [x] Update main README
- [ ] Unit tests (future)
- [ ] Integration tests (future)
- [ ] Frontend implementation (future)

---

## 👥 Contributors

- Developer: Kiro AI Assistant
- Date: 16 Desember 2025

---

## 📞 Support

Jika ada pertanyaan atau issue terkait fitur ini:

1. Lihat dokumentasi lengkap di `docs/API_PERIODE_AKREDITASI_ADD_BUTIR.md`
2. Cek examples di `docs/examples/add-butir-to-periode-example.http`
3. Review error messages di response API
