# Fix Bug: Butir Tidak Tersimpan di Periode Akreditasi

## Introduction

Terdapat bug pada fitur penambahan butir akreditasi di periode tertentu. Ketika user menambahkan butir baru melalui form dan memilih periode akreditasi tertentu, butir tersebut tidak tersimpan dengan `periode_akreditasi_id` yang benar. Butir malah tersimpan sebagai template (dengan `periode_akreditasi_id` = null).

**Root Cause:** Field `periode_akreditasi_id` tidak ada dalam validation rules di `StoreButirAkreditasiRequest`, sehingga field ini tidak di-pass ke service layer dan tidak tersimpan ke database.

## Glossary

- **Butir Akreditasi**: Item/kriteria penilaian dalam instrumen akreditasi
- **Periode Akreditasi**: Siklus waktu pelaksanaan akreditasi dengan deadline tertentu
- **Template Butir**: Butir master yang tidak terkait dengan periode tertentu (periode_akreditasi_id = null)
- **Periode-Specific Butir**: Butir yang terkait dengan periode akreditasi tertentu (periode_akreditasi_id != null)
- **Validation Request**: Class Laravel yang menangani validasi input dari user

## Requirements

### Requirement 1: Fix Validation Rules

**User Story:** Sebagai developer, saya ingin memperbaiki validation rules untuk butir akreditasi, sehingga field periode_akreditasi_id dapat diterima dan divalidasi dengan benar.

#### Acceptance Criteria

1. WHEN user mengirim request create butir dengan periode_akreditasi_id THEN sistem SHALL memvalidasi bahwa periode_akreditasi_id adalah integer yang valid
2. WHEN periode_akreditasi_id diberikan THEN sistem SHALL memvalidasi bahwa periode tersebut exists di tabel periode_akreditasis
3. WHEN periode_akreditasi_id tidak diberikan (null) THEN sistem SHALL menerima request sebagai pembuatan template butir
4. WHEN periode_akreditasi_id diberikan THEN sistem SHALL memvalidasi bahwa periode tersebut belum dihapus (not soft deleted)
5. WHEN validation berhasil THEN sistem SHALL meneruskan periode_akreditasi_id ke service layer

### Requirement 2: Update Request Validation Class

**User Story:** Sebagai sistem, saya ingin menambahkan validation rule untuk periode_akreditasi_id di StoreButirAkreditasiRequest, sehingga field ini dapat divalidasi dan disimpan dengan benar.

#### Acceptance Criteria

1. WHEN StoreButirAkreditasiRequest diproses THEN sistem SHALL menambahkan rule 'periode_akreditasi_id' => 'nullable|exists:periode_akreditasis,id'
2. WHEN validation gagal untuk periode_akreditasi_id THEN sistem SHALL mengembalikan error message yang jelas
3. WHEN periode_akreditasi_id tidak valid THEN sistem SHALL menampilkan pesan "Periode akreditasi tidak ditemukan"
4. WHEN validation berhasil THEN sistem SHALL memasukkan periode_akreditasi_id ke dalam validated data

### Requirement 3: Update Request Validation Class for Update

**User Story:** Sebagai sistem, saya ingin menambahkan validation rule untuk periode_akreditasi_id di UpdateButirAkreditasiRequest, sehingga field ini dapat diupdate dengan benar.

#### Acceptance Criteria

1. WHEN UpdateButirAkreditasiRequest diproses THEN sistem SHALL menambahkan rule 'periode_akreditasi_id' => 'nullable|exists:periode_akreditasis,id'
2. WHEN user mengubah periode_akreditasi_id THEN sistem SHALL memvalidasi periode baru
3. WHEN validation berhasil THEN sistem SHALL mengupdate periode_akreditasi_id di database
4. WHEN periode_akreditasi_id diubah menjadi null THEN sistem SHALL mengubah butir menjadi template

### Requirement 4: Verify Service Layer Handling

**User Story:** Sebagai developer, saya ingin memverifikasi bahwa service layer dapat menerima dan memproses periode_akreditasi_id dengan benar, sehingga data tersimpan sesuai ekspektasi.

#### Acceptance Criteria

1. WHEN service menerima data dengan periode_akreditasi_id THEN sistem SHALL menyimpan periode_akreditasi_id ke database
2. WHEN service menerima data tanpa periode_akreditasi_id THEN sistem SHALL menyimpan butir sebagai template (periode_akreditasi_id = null)
3. WHEN butir disimpan dengan periode_akreditasi_id THEN sistem SHALL dapat di-query dengan filter periode_akreditasi_id
4. WHEN butir disimpan sebagai template THEN sistem SHALL dapat di-query dengan filter template_only

### Requirement 5: Add Template ID Field Support

**User Story:** Sebagai sistem, saya ingin mendukung field template_id pada saat create dan update butir, sehingga dapat melacak butir yang di-copy dari template.

#### Acceptance Criteria

1. WHEN StoreButirAkreditasiRequest diproses THEN sistem SHALL menambahkan rule 'template_id' => 'nullable|exists:butir_akreditasis,id'
2. WHEN UpdateButirAkreditasiRequest diproses THEN sistem SHALL menambahkan rule 'template_id' => 'nullable|exists:butir_akreditasis,id'
3. WHEN butir di-copy dari template THEN sistem SHALL menyimpan template_id untuk referensi
4. WHEN template_id diberikan THEN sistem SHALL memvalidasi bahwa template butir exists

### Requirement 6: Add Metadata Field Support

**User Story:** Sebagai sistem, saya ingin mendukung field metadata pada saat create dan update butir, sehingga dapat menyimpan konfigurasi tambahan seperti form_config.

#### Acceptance Criteria

1. WHEN StoreButirAkreditasiRequest diproses THEN sistem SHALL menambahkan rule 'metadata' => 'nullable|array'
2. WHEN UpdateButirAkreditasiRequest diproses THEN sistem SHALL menambahkan rule 'metadata' => 'nullable|array'
3. WHEN metadata diberikan THEN sistem SHALL menyimpan metadata sebagai JSON di database
4. WHEN metadata berisi form_config THEN sistem SHALL dapat digunakan untuk dynamic form validation

## Expected Behavior After Fix

### Scenario 1: Create Butir untuk Periode Tertentu

```
Input:
{
  "kode": "1.1",
  "nama": "Visi Misi",
  "instrumen": "IAPT 4.0",
  "kategori": "Tata Pamong",
  "periode_akreditasi_id": 5
}

Expected Output:
- Butir tersimpan dengan periode_akreditasi_id = 5
- Butir dapat di-query dengan filter periode_akreditasi_id=5
- Butir tidak muncul di list template
```

### Scenario 2: Create Template Butir

```
Input:
{
  "kode": "1.1",
  "nama": "Visi Misi",
  "instrumen": "IAPT 4.0",
  "kategori": "Tata Pamong"
}

Expected Output:
- Butir tersimpan dengan periode_akreditasi_id = null
- Butir muncul di list template
- Butir dapat di-copy ke periode lain
```

### Scenario 3: Update Butir dari Template ke Periode

```
Input:
{
  "periode_akreditasi_id": 5
}

Expected Output:
- Butir yang tadinya template (periode_akreditasi_id = null)
  sekarang terkait dengan periode 5
- Butir tidak lagi muncul di list template
```

## Testing Checklist

- [x] Test create butir dengan periode_akreditasi_id valid

- [ ] Test create butir tanpa periode_akreditasi_id (template)
- [ ] Test create butir dengan periode_akreditasi_id invalid (tidak exists)
- [ ] Test update butir untuk mengubah periode_akreditasi_id
- [ ] Test update butir untuk mengubah dari periode ke template (set null)
- [ ] Test query butir dengan filter periode_akreditasi_id
- [ ] Test query butir dengan filter template_only
- [ ] Test copy butir dari template ke periode (template_id tersimpan)

## Files to Modify

1. `app/Http/Requests/Akreditasi/StoreButirAkreditasiRequest.php`

   - Tambahkan validation rule untuk periode_akreditasi_id
   - Tambahkan validation rule untuk template_id
   - Tambahkan validation rule untuk metadata
   - Tambahkan custom error messages

2. `app/Http/Requests/Akreditasi/UpdateButirAkreditasiRequest.php`

   - Tambahkan validation rule untuk periode_akreditasi_id
   - Tambahkan validation rule untuk template_id
   - Tambahkan validation rule untuk metadata
   - Tambahkan custom error messages

3. Verification (no changes needed, just verify):
   - `app/Services/ButirAkreditasiService.php` - Already handles periode_akreditasi_id correctly
   - `app/Repositories/ButirAkreditasiRepository.php` - Already handles periode_akreditasi_id correctly
   - `app/Models/ButirAkreditasi.php` - Already has periode_akreditasi_id in fillable

## Impact Analysis

**Low Risk Fix:**

- Hanya menambahkan validation rules, tidak mengubah logic bisnis
- Service dan repository sudah support periode_akreditasi_id
- Model sudah memiliki periode_akreditasi_id di fillable
- Tidak ada breaking changes untuk existing code

**Benefits:**

- Bug fix: Butir akan tersimpan di periode yang benar
- Better validation: Mencegah invalid periode_akreditasi_id
- Clearer error messages untuk user
- Support untuk template_id dan metadata yang sebelumnya tidak tervalidasi
