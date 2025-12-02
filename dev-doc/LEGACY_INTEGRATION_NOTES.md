# 📝 LEGACY DATABASE INTEGRATION - NOTES

> **Tanggal:** 2025-12-01  
> **Status:** Implementasi Awal - Unit Kerja  
> **Pendekatan:** Direct Read dari Database Legacy (Tanpa Migrasi Data)

---

## 🎯 KONSEP

Alih-alih melakukan migrasi data dari database lama ke database baru, kita mengubah aplikasi untuk **membaca langsung dari database legacy**. Ini lebih cepat dan tidak ada risiko data loss.

### Keuntungan:

✅ Tidak perlu migrasi data  
✅ Data tetap di database asli (aman)  
✅ Implementasi lebih cepat  
✅ Bisa rollback dengan mudah

### Kekurangan:

⚠️ Tergantung pada struktur database lama  
⚠️ Tidak bisa ubah struktur tabel legacy  
⚠️ Perlu accessor untuk mapping field

---

## 🔧 IMPLEMENTASI: UNIT KERJA

### 1. Konfigurasi Database Legacy

**File: `.env`**

```env
# Database Legacy (Aplikasi Lama)
LEGACY_DB_CONNECTION=pgsql
LEGACY_DB_HOST=127.0.0.1
LEGACY_DB_PORT=5432
LEGACY_DB_DATABASE=simmutunewver
LEGACY_DB_USERNAME=postgres
LEGACY_DB_PASSWORD=secret
```

**File: `config/database.php`**

```php
'legacy' => [
    'driver' => env('LEGACY_DB_CONNECTION', 'pgsql'),
    'host' => env('LEGACY_DB_HOST', '127.0.0.1'),
    'port' => env('LEGACY_DB_PORT', '5432'),
    'database' => env('LEGACY_DB_DATABASE', 'simmutunewver'),
    'username' => env('LEGACY_DB_USERNAME', 'postgres'),
    'password' => env('LEGACY_DB_PASSWORD', ''),
    // ... config lainnya
],
```

### 2. Modifikasi Model

**File: `app/Models/UnitKerja.php`**

#### Perubahan Utama:

```php
class UnitKerja extends Model
{
    // 1. Gunakan koneksi legacy
    protected $connection = 'legacy';

    // 2. Gunakan tabel dari database lama dengan schema
    protected $table = 'gate.ms_unit';

    // 3. Primary key dari tabel lama
    protected $primaryKey = 'idunit';

    // 4. Tidak ada timestamps di tabel lama
    public $timestamps = false;
}
```

#### Mapping Field Legacy → Baru:

| Field Legacy   | Field Baru     | Accessor                    |
| -------------- | -------------- | --------------------------- |
| `idunit`       | `id`           | `getIdAttribute()`          |
| `kodeunit`     | `kode_unit`    | `getKodeUnitAttribute()`    |
| `namaunit`     | `nama_unit`    | `getNamaUnitAttribute()`    |
| `namasingkat`  | `nama_singkat` | `getNamaSingkatAttribute()` |
| `idunitparent` | `parent_id`    | `getParentIdAttribute()`    |
| `isakad`       | `is_active`    | `getIsActiveAttribute()`    |
| `level`        | `jenis_unit`   | `getJenisUnitAttribute()`   |

#### Accessor untuk Compatibility:

```php
// ID mapping
public function getIdAttribute()
{
    return $this->attributes['idunit'] ?? null;
}

// Kode unit
public function getKodeUnitAttribute()
{
    return $this->attributes['kodeunit'] ?? null;
}

// Status active (isakad: -1 = active, 0 = inactive)
public function getIsActiveAttribute()
{
    $isakad = $this->attributes['isakad'] ?? 0;
    return $isakad == -1;
}

// Jenis unit (derived dari level dan nama)
public function getJenisUnitAttribute()
{
    $level = $this->attributes['level'] ?? null;

    if ($level == 0) return 'universitas';

    $nama = strtolower($this->attributes['namaunit'] ?? '');

    if (str_contains($nama, 'fakultas')) return 'fakultas';
    if (str_contains($nama, 'prodi')) return 'program_studi';

    return 'unit_pendukung';
}

// Field yang tidak ada di legacy (return null)
public function getEmailAttribute() { return null; }
public function getTeleponAttribute() { return null; }
public function getAlamatAttribute() { return null; }
public function getWebsiteAttribute() { return null; }
public function getDeskripsiAttribute() { return null; }
public function getCreatedAtAttribute() { return null; }
public function getUpdatedAtAttribute() { return null; }
```

#### Relationships:

```php
// Parent relationship
public function parent()
{
    return $this->belongsTo(UnitKerja::class, 'idunitparent', 'idunit');
}

// Children relationship
public function children()
{
    return $this->hasMany(UnitKerja::class, 'idunitparent', 'idunit');
}

// Program Studi relationship
public function programStudis()
{
    return $this->hasMany(ProgramStudi::class, 'unit_kerja_id', 'idunit');
}
```

#### Scopes:

```php
// Active units (isakad = -1)
public function scopeActive($query)
{
    return $query->where('isakad', -1);
}

// Root units (tanpa parent)
public function scopeRoots($query)
{
    return $query->whereNull('idunitparent')
        ->orWhere('idunitparent', 0);
}

// By jenis
public function scopeByJenis($query, $jenis)
{
    if ($jenis === 'universitas') {
        return $query->where('level', 0);
    } elseif ($jenis === 'fakultas') {
        return $query->where('level', 1)
            ->where('namaunit', 'like', '%fakultas%');
    }
    return $query;
}
```

### 3. Controller & Service

**Tidak perlu diubah!** Controller dan Service tetap sama karena mereka menggunakan Model yang sudah kita modifikasi.

### 4. API Resource

**Tidak perlu diubah!** Resource tetap sama karena accessor di Model sudah menyediakan field yang diharapkan.

---

## ✅ TESTING

### Test Koneksi:

```bash
php artisan migrate:test-connection
```

### Test Query:

```bash
php artisan tinker
>>> App\Models\UnitKerja::count()
>>> App\Models\UnitKerja::first()
>>> App\Models\UnitKerja::active()->get()
```

### Test API Endpoint:

```bash
# Start server
php artisan serve

# Test endpoint
curl http://127.0.0.1:8000/api/unit-kerja
```

---

## 📋 CHECKLIST IMPLEMENTASI

### Unit Kerja ✅

- [x] Konfigurasi database legacy
- [x] Modifikasi Model UnitKerja
- [x] Tambah accessor untuk field mapping
- [x] Test koneksi database
- [x] Test API endpoint

### Program Studi ⏳

- [ ] Analisis tabel legacy
- [ ] Modifikasi Model ProgramStudi
- [ ] Tambah accessor
- [ ] Test API endpoint

### Jabatan ⏳

- [ ] Analisis tabel legacy
- [ ] Modifikasi Model Jabatan
- [ ] Tambah accessor
- [ ] Test API endpoint

### Tahun Akademik ⏳

- [ ] Analisis tabel legacy
- [ ] Modifikasi Model TahunAkademik
- [ ] Tambah accessor
- [ ] Test API endpoint

---

## 🔍 ANALISIS TABEL LEGACY

### Command untuk Analisis:

```bash
php artisan migrate:analyze {table_name} --schema=gate
```

### Contoh:

```bash
# Analisis tabel ms_unit
php artisan migrate:analyze ms_unit --schema=gate

# Output:
# - Struktur kolom
# - Jumlah records
# - Sample data
# - NULL value check
```

---

## 📝 CATATAN PENTING

### 1. Read-Only Mode

Saat ini model hanya untuk **READ** data. Untuk CREATE/UPDATE/DELETE, perlu pertimbangan khusus:

- Apakah boleh ubah data di database legacy?
- Atau perlu sync ke database baru juga?

### 2. Field yang Tidak Ada

Field yang tidak ada di tabel legacy akan return `null`. Frontend harus handle ini dengan baik.

### 3. Relationship dengan Tabel Baru

Jika ada relationship dengan tabel di database baru (bukan legacy), perlu handling khusus.

### 4. Performance

Query ke database legacy mungkin lebih lambat tergantung:

- Network latency (jika beda server)
- Index di tabel legacy
- Volume data

### 5. Backup

Selalu backup database legacy sebelum ada perubahan!

---

## 🚀 NEXT STEPS

1. **Test Unit Kerja API** di frontend
2. **Implementasi model lain** (Prodi, Jabatan, dll)
3. **Handle CRUD operations** (jika diperlukan)
4. **Optimize queries** (add indexes jika perlu)
5. **Monitor performance**

---

## 📞 TROUBLESHOOTING

### Error: "Database connection [legacy] not configured"

**Solution:**

```bash
php artisan config:clear
php artisan cache:clear
```

### Error: "Table not found"

**Solution:** Pastikan schema name benar di `$table` property:

```php
protected $table = 'gate.ms_unit'; // Dengan schema
```

### Error: "Column not found"

**Solution:** Cek accessor, pastikan menggunakan `$this->attributes['field']` bukan `$this->field`

### Data tidak muncul di API

**Solution:**

1. Cek accessor di Model
2. Cek Resource mapping
3. Test langsung dengan tinker

---

**Status:** ✅ Unit Kerja berhasil diintegrasikan dengan database legacy!  
**Next:** Implementasi model lain (Program Studi, Jabatan, Tahun Akademik)

---

## 🎨 FRONTEND ADJUSTMENTS

### Unit Kerja List View

**File: `resources/js/views/master-data/UnitKerjaList.vue`**

#### Perubahan yang Dilakukan:

1. **Header Section**

   - ✅ Tambah badge "Data dari Database Legacy (Read-Only)"
   - ✅ Disable tombol "Tambah Unit Kerja" (commented out)

2. **Table Columns**

   - ✅ Hapus kolom "Email" (tidak ada di legacy)
   - ✅ Tambah kolom "Level" (dari field legacy)
   - ✅ Disable kolom "Aksi" (Edit/Delete - commented out)

3. **Data Display**

   - ✅ Fallback untuk field: `item.kode_unit || item.kode`
   - ✅ Fallback untuk nama: `item.nama_unit || item.nama`
   - ✅ Parent name: `item.parent?.nama_unit || item.parent?.namaunit`
   - ✅ Tampilkan level dari database legacy

4. **Colspan Adjustments**
   - ✅ Update colspan dari 7 ke 6 (karena hapus 1 kolom)

#### Field Mapping di Frontend:

| Display      | Primary Source     | Fallback          | Legacy Field  |
| ------------ | ------------------ | ----------------- | ------------- |
| Kode         | `kode_unit`        | `kode`            | `kodeunit`    |
| Nama         | `nama_unit`        | `nama`            | `namaunit`    |
| Nama Singkat | `nama_singkat`     | -                 | `namasingkat` |
| Jenis        | `jenis_unit`       | `jenis`           | (derived)     |
| Parent       | `parent.nama_unit` | `parent.namaunit` | -             |
| Level        | `level`            | -                 | `level`       |
| Status       | `is_active`        | -                 | `isakad`      |

### Read-Only Mode

Karena data dibaca langsung dari database legacy, fitur Create/Update/Delete **dinonaktifkan** untuk sementara:

- ❌ Tombol "Tambah Unit Kerja" - Disabled
- ❌ Tombol "Edit" - Disabled
- ❌ Tombol "Hapus" - Disabled

**Alasan:** Database legacy adalah source of truth untuk aplikasi lama yang masih berjalan. Perubahan data harus dilakukan di aplikasi lama untuk menghindari konflik.

### Future Enhancement

Jika ingin enable CRUD operations:

1. **Option 1: Dual Write**

   - Write ke database legacy DAN database baru
   - Sync data real-time
   - Kompleks, butuh transaction management

2. **Option 2: Write to New DB Only**

   - Migrasi data dulu ke database baru
   - Aplikasi lama stop atau read-only
   - Lebih sederhana

3. **Option 3: API Gateway**
   - Buat API gateway yang handle write ke legacy
   - Aplikasi baru hanya read
   - Aplikasi lama handle write

---

## ✅ TESTING CHECKLIST

### Backend Testing

- [x] Koneksi database legacy berhasil
- [x] Model UnitKerja bisa query data
- [x] Accessor mapping field berfungsi
- [x] Repository query menggunakan field legacy
- [x] API endpoint return data dengan benar

### Frontend Testing

- [ ] List view menampilkan data dari legacy
- [ ] Filter dan search berfungsi
- [ ] Pagination berfungsi
- [ ] Dark mode berfungsi
- [ ] Responsive design OK
- [ ] Badge "Read-Only" terlihat jelas

### Integration Testing

- [ ] Frontend bisa fetch data dari API
- [ ] Data mapping field benar
- [ ] Parent relationship ditampilkan
- [ ] Status active/inactive benar
- [ ] Jenis unit terdeteksi dengan benar

---

## 📊 CURRENT STATUS

### ✅ Completed

1. Database legacy connection setup
2. Model UnitKerja dengan accessor
3. Repository dengan query legacy fields
4. API endpoint berfungsi
5. Frontend adjusted untuk read-only mode

### ⏳ In Progress

- Testing di browser/frontend

### ❌ Not Started

- Program Studi integration
- Jabatan integration
- Tahun Akademik integration
- CRUD operations (if needed)

---

**Last Updated:** 2025-12-01  
**Status:** Unit Kerja - Frontend Adjusted ✅  
**Next:** Test di browser dan lanjut ke model lain

---

## 📚 DOKUMENTASI LENGKAP

### File-File Dokumentasi:

1. **`STEP_BY_STEP_LEGACY_INTEGRATION.md`** ⭐

   - Panduan lengkap step-by-step
   - Template untuk tabel lain
   - Checklist lengkap
   - Common pitfalls & solutions
   - **GUNAKAN INI** untuk implementasi tabel baru!

2. **`UNIT_KERJA_LEGACY_MAPPING.md`**

   - Mapping detail Unit Kerja
   - Contoh implementasi
   - API response structure
   - Field usage guide

3. **`MIGRATION_STRATEGY.md`**

   - Overview strategi
   - Konsep dual connection
   - Status implementasi

4. **`LEGACY_INTEGRATION_NOTES.md`** (file ini)
   - Catatan implementasi
   - Lessons learned
   - Quick reference

---

## 🎯 QUICK START - Implementasi Tabel Baru

### Langkah Cepat (3-4 jam):

```bash
# 1. Analisis tabel
php artisan migrate:analyze {table_name} --schema={schema}

# 2. Buka dokumentasi template
# Baca: dev-doc/STEP_BY_STEP_LEGACY_INTEGRATION.md

# 3. Ikuti 8 langkah:
# - Step 1: Analisis
# - Step 2: Model
# - Step 3: Accessor
# - Step 4: Relationships
# - Step 5: Repository
# - Step 6: Resource
# - Step 7: Frontend (opsional)
# - Step 8: Testing

# 4. Test
php artisan tinker
>>> App\Models\{Model}::count()

# 5. Build frontend
npm run build

# 6. Test di browser
# http://127.0.0.1:8000/api/{endpoint}
```

### Checklist Minimal:

- [ ] Model: connection, table, primaryKey, timestamps
- [ ] Accessor: field mapping (gunakan `$this->attributes`)
- [ ] Repository: update query dengan field legacy
- [ ] Resource: hapus field tidak ada, tambah field legacy
- [ ] Test: API response sesuai struktur legacy

---

## ⚠️ PENTING - JANGAN LUPA!

### 1. Gunakan `$this->attributes` di Accessor

**SALAH ❌:**

```php
public function getNamaAttribute()
{
    return $this->nama; // Infinite loop!
}
```

**BENAR ✅:**

```php
public function getNamaAttribute()
{
    return $this->attributes['nama'] ?? null;
}
```

### 2. Primary Key Bisa Berbeda

Cek apakah PK di legacy:

- Auto-increment atau tidak?
- Integer atau string?
- Field apa yang jadi PK?

```php
protected $primaryKey = 'kodeunit'; // Bukan 'id'!
public $incrementing = false;        // Bukan auto-increment
protected $keyType = 'string';       // Bukan integer
```

### 3. Jangan Asumsikan Field Ada

Field yang sering tidak ada di legacy:

- `is_active` - Tidak semua tabel punya status
- `jenis` / `type` - Tidak semua tabel punya kategori
- `created_at`, `updated_at` - Tidak semua tabel punya timestamps
- `email`, `telepon`, `alamat` - Tidak semua tabel punya kontak

**Return null untuk field yang tidak ada!**

### 4. Update Semua Query di Repository

Jangan lupa update:

- Filter conditions
- Search queries
- Order by clauses
- Relationship queries
- Scope methods

---

## 📊 STATUS IMPLEMENTASI

### ✅ Selesai:

| Tabel     | Schema | Model       | Status      | Tanggal    |
| --------- | ------ | ----------- | ----------- | ---------- |
| `ms_unit` | `gate` | `UnitKerja` | ✅ Complete | 2025-12-01 |

### ⏳ Dalam Antrian:

| Tabel               | Schema | Model           | Prioritas |
| ------------------- | ------ | --------------- | --------- |
| `ms_prodi`          | `gate` | `ProgramStudi`  | High      |
| `ms_jabatan`        | `gate` | `Jabatan`       | High      |
| `ms_tahun_akademik` | `gate` | `TahunAkademik` | High      |
| `ms_dosen`          | `gate` | `Dosen`         | Medium    |
| `ms_mahasiswa`      | `gate` | `Mahasiswa`     | Medium    |

---

## 🎓 LESSONS LEARNED

### Dari Implementasi Unit Kerja:

1. **Analisis Dulu, Code Kemudian**

   - Jangan langsung coding
   - Pahami struktur tabel legacy dulu
   - Buat mapping table

2. **Primary Key Bisa Berbeda**

   - Legacy pakai `kodeunit` (string)
   - Baru pakai `id` (integer auto-increment)
   - Harus set `$primaryKey`, `$incrementing`, `$keyType`

3. **Field Bisa Punya Arti Berbeda**

   - `isakad` bukan `is_active`!
   - `isakad` = flag untuk sistem akademik
   - Jangan asumsikan arti field

4. **Accessor Harus Pakai `$this->attributes`**

   - Jangan pakai `$this->field_name`
   - Akan infinite loop
   - Selalu `$this->attributes['field_name']`

5. **Resource Harus Sesuai Legacy**

   - Jangan return field yang tidak ada
   - Tambahkan semua field dari legacy
   - Buat alias untuk compatibility

6. **Frontend Perlu Adjustment**
   - Tambah badge "Read-Only"
   - Disable CRUD operations
   - Sesuaikan kolom dengan field legacy

---

## 💡 TIPS & TRICKS

### 1. Copy-Paste dari Template

Gunakan `STEP_BY_STEP_LEGACY_INTEGRATION.md` sebagai template:

- Copy code snippets
- Sesuaikan nama field
- Sesuaikan nama model

### 2. Test Incremental

Jangan tunggu semua selesai:

- Test setelah update Model
- Test setelah update Repository
- Test setelah update Resource

### 3. Gunakan Tinker

```bash
php artisan tinker

# Test model
>>> App\Models\UnitKerja::count()
>>> App\Models\UnitKerja::first()
>>> App\Models\UnitKerja::with('parent')->first()

# Test accessor
>>> $unit = App\Models\UnitKerja::first()
>>> $unit->kode_unit
>>> $unit->nama_unit
>>> $unit->is_active
```

### 4. Dokumentasi Sambil Jalan

Buat file `{TABLE}_LEGACY_MAPPING.md` sambil implementasi:

- Catat field mapping
- Catat issues yang ditemukan
- Catat solutions

---

## 🔗 REFERENSI

### Dokumentasi:

- `STEP_BY_STEP_LEGACY_INTEGRATION.md` - **Panduan utama**
- `UNIT_KERJA_LEGACY_MAPPING.md` - Contoh implementasi
- `MIGRATION_STRATEGY.md` - Overview strategi

### Code Reference:

- `app/Models/UnitKerja.php` - Contoh Model
- `app/Repositories/UnitKerjaRepository.php` - Contoh Repository
- `app/Http/Resources/MasterData/UnitKerjaResource.php` - Contoh Resource

### Commands:

- `php artisan migrate:analyze {table} --schema={schema}` - Analisis tabel
- `php artisan migrate:test-connection` - Test koneksi
- `php artisan tinker` - Test model

---

**Last Updated:** 2025-12-01  
**Status:** ✅ Documentation Complete  
**Ready for:** Implementasi tabel lain  
**Template:** `STEP_BY_STEP_LEGACY_INTEGRATION.md`
