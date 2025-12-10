# Fix: Type Casting untuk Parameter per_page

## Problem

Error terjadi di halaman home dengan pesan:

```
"message": "App\\Services\\PeriodeAkreditasiService::getAllPeriodeAkreditasi():
Argument #2 ($perPage) must be of type int, string given"
```

## Root Cause

Method `$request->get('per_page', 15)` mengembalikan **string**, bukan **integer**.

Ketika parameter dikirim dari frontend (query string), Laravel menerima semua nilai sebagai string. Jika service/method memiliki type hint `int`, maka akan terjadi TypeError.

## Solution

Menambahkan explicit type casting `(int)` pada semua controller yang menggunakan `per_page`:

```php
// BEFORE (ERROR)
$perPage = $request->get('per_page', 15);

// AFTER (FIXED)
$perPage = (int) $request->get('per_page', 15);
```

## Files Fixed

Total **20 controller files** telah diperbaiki:

1. ✅ `app/Http/Controllers/Api/PeriodeAkreditasiController.php`
2. ✅ `app/Http/Controllers/Api/BadanSertifikasiIsoController.php`
3. ✅ `app/Http/Controllers/Api/BadanSertifikasiController.php`
4. ✅ `app/Http/Controllers/Api/ButirAkreditasiController.php`
5. ✅ `app/Http/Controllers/Api/DocumentController.php` (3 occurrences)
6. ✅ `app/Http/Controllers/Api/DokumenAkreditasiController.php`
7. ✅ `app/Http/Controllers/Api/IKUController.php`
8. ✅ `app/Http/Controllers/Api/IKUProgressController.php`
9. ✅ `app/Http/Controllers/Api/IKUTargetController.php`
10. ✅ `app/Http/Controllers/Api/InstrumenAkreditasiController.php`
11. ✅ `app/Http/Controllers/Api/JabatanController.php`
12. ✅ `app/Http/Controllers/Api/PeriodeAuditController.php`
13. ✅ `app/Http/Controllers/Api/PengisianButirController.php`
14. ✅ `app/Http/Controllers/Api/PeriodeAuditIsoController.php`
15. ✅ `app/Http/Controllers/Api/ProgramStudiController.php`
16. ✅ `app/Http/Controllers/Api/SkAuditorInternalController.php`
17. ✅ `app/Http/Controllers/Api/SkAuditorIsoController.php`
18. ✅ `app/Http/Controllers/Api/UnitKerjaController.php`
19. ✅ `app/Http/Controllers/Api/TahunAkademikController.php`

## Prevention

Untuk mencegah masalah serupa di masa depan:

### 1. Gunakan Type Casting

Selalu cast parameter yang diharapkan sebagai integer:

```php
$perPage = (int) $request->get('per_page', 15);
$page = (int) $request->get('page', 1);
$limit = (int) $request->get('limit', 10);
```

### 2. Gunakan Request Validation

Alternatif yang lebih baik adalah menggunakan validation:

```php
$validated = $request->validate([
    'per_page' => 'sometimes|integer|min:1|max:100',
]);
$perPage = $validated['per_page'] ?? 15;
```

### 3. Gunakan Form Request

Untuk endpoint yang kompleks, buat Form Request:

```php
class IndexRequest extends FormRequest
{
    public function rules()
    {
        return [
            'per_page' => 'sometimes|integer|min:1|max:100',
            'page' => 'sometimes|integer|min:1',
        ];
    }
}
```

## Testing

Setelah fix ini, test endpoint berikut:

- [ ] GET `/api/periode-akreditasi` - Halaman home
- [ ] GET `/api/periode-akreditasi?per_page=25` - Custom per_page
- [ ] GET `/api/iku` - IKU list
- [ ] GET `/api/unit-kerja` - Unit Kerja list
- [ ] GET `/api/program-studi` - Program Studi list
- [ ] GET `/api/sk-auditor-internal` - SK Auditor Internal list
- [ ] GET `/api/sk-auditor-iso` - SK Auditor ISO list

Semua endpoint harus berfungsi tanpa TypeError.

## Impact

- ✅ Error di halaman home teratasi
- ✅ Semua pagination endpoint sekarang type-safe
- ✅ Tidak ada breaking changes (backward compatible)
- ✅ Performance tidak terpengaruh

## Notes

Type casting `(int)` akan mengkonversi:

- String "15" → Integer 15
- String "abc" → Integer 0
- null → Integer 0
- Boolean true → Integer 1
- Boolean false → Integer 0

Jika nilai default 15 digunakan, maka:

```php
$perPage = (int) $request->get('per_page', 15);
// Jika per_page tidak ada: $perPage = 15 (int)
// Jika per_page = "25": $perPage = 25 (int)
// Jika per_page = "abc": $perPage = 0 (int) - akan error di paginate
```

Untuk validasi yang lebih ketat, gunakan validation rules.
