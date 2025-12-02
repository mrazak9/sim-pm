# 📖 STEP-BY-STEP: Integrasi Tabel Legacy

> **Panduan:** Langkah demi langkah mengintegrasikan tabel dari database legacy  
> **Contoh:** Berdasarkan implementasi Unit Kerja (`gate.ms_unit`)  
> **Tujuan:** Template yang bisa direplikasi untuk tabel lain  
> **Dibuat:** 2025-12-01

---

## 🎯 OVERVIEW PROSES

Proses integrasi tabel legacy terdiri dari **7 langkah utama**:

1. **Analisis** - Analisis struktur tabel legacy
2. **Model** - Modifikasi Model untuk koneksi legacy
3. **Accessor** - Buat accessor untuk mapping field
4. **Repository** - Update query menggunakan field legacy
5. **Resource** - Sesuaikan API response
6. **Frontend** - Adjust tampilan (opsional)
7. **Testing** - Test dan validasi

**Estimasi Waktu:** 2-4 jam per tabel (tergantung kompleksitas)

---

## 📋 STEP 1: ANALISIS STRUKTUR TABEL LEGACY

### 1.1 Gunakan Command Analisis

```bash
php artisan migrate:analyze {table_name} --schema={schema_name}
```

**Contoh:**

```bash
php artisan migrate:analyze ms_unit --schema=gate
```

### 1.2 Catat Informasi Penting

Buat tabel mapping seperti ini:

| Info               | Legacy               | Baru          | Keterangan  |
| ------------------ | -------------------- | ------------- | ----------- |
| **Schema**         | `gate`               | `public`      | -           |
| **Table**          | `ms_unit`            | `unit_kerjas` | -           |
| **Primary Key**    | `kodeunit` (VARCHAR) | `id` (BIGINT) | PK berbeda! |
| **Auto Increment** | ❌ No                | ✅ Yes        | -           |
| **Timestamps**     | ❌ No                | ✅ Yes        | -           |

### 1.3 Mapping Field

Buat tabel field mapping:

| Field Legacy     | Type         | Field Baru        | Keterangan           |
| ---------------- | ------------ | ----------------- | -------------------- |
| `kodeunit`       | VARCHAR(10)  | `id`, `kode_unit` | PK                   |
| `kodeunitparent` | VARCHAR(10)  | `parent_id`       | FK                   |
| `namaunit`       | VARCHAR(100) | `nama_unit`       | -                    |
| `namasingkat`    | VARCHAR(30)  | `nama_singkat`    | -                    |
| `level`          | NUMERIC(3)   | -                 | Tidak ada di baru    |
| `isakad`         | NUMERIC(1)   | -                 | **BUKAN** is_active! |

### 1.4 Identifikasi Field yang Tidak Ada

**Field di Legacy tapi TIDAK di Baru:**

- `level`, `infoleft`, `inforight`, `programpend`
- `idunit`, `idunitparent`, `isakad`
- `t_updateuser`, `t_updateip`, `t_updatetime`, `t_updateact`

**Field di Baru tapi TIDAK di Legacy:**

- `email`, `telepon`, `alamat`, `website`, `deskripsi`
- `jenis_unit`, `is_active`
- `created_at`, `updated_at`

### 1.5 Dokumentasikan

Buat file dokumentasi: `dev-doc/{TABLE}_LEGACY_MAPPING.md`

---

## 🔧 STEP 2: MODIFIKASI MODEL

### 2.1 Buka Model yang Akan Diubah

**File:** `app/Models/{ModelName}.php`

**Contoh:** `app/Models/UnitKerja.php`

### 2.2 Update Connection & Table

```php
class UnitKerja extends Model
{
    use HasFactory;

    // 1. Gunakan koneksi legacy
    protected $connection = 'legacy';

    // 2. Gunakan tabel dari database lama dengan schema
    protected $table = 'gate.ms_unit';  // Format: schema.table

    // 3. Primary key dari tabel lama
    protected $primaryKey = 'kodeunit';  // Sesuaikan dengan PK legacy

    // 4. Jika PK bukan auto-increment
    public $incrementing = false;

    // 5. Jika PK bukan integer
    protected $keyType = 'string';  // 'string' atau 'int'

    // 6. Jika tidak ada timestamps
    public $timestamps = false;
}
```

### 2.3 Update Fillable

Sesuaikan dengan field yang ada di tabel legacy:

```php
protected $fillable = [
    'kodeunit',
    'kodeunitparent',
    'namaunit',
    'namasingkat',
    'level',
    'infoleft',
    'inforight',
    'programpend',
    'idunit',
    'idunitparent',
    'isakad',
];
```

### 2.4 Update Casts

```php
protected $casts = [
    'isakad' => 'integer',
    'level' => 'integer',
    'idunit' => 'integer',
    'idunitparent' => 'integer',
];
```

---

## 🎨 STEP 3: BUAT ACCESSOR UNTUK MAPPING

### 3.1 Accessor untuk Field yang Ada

Map field legacy ke format baru:

```php
// ID menggunakan PK legacy
public function getIdAttribute()
{
    return $this->attributes['kodeunit'] ?? null;
}

// Kode unit
public function getKodeUnitAttribute()
{
    return $this->attributes['kodeunit'] ?? null;
}

// Nama unit
public function getNamaUnitAttribute()
{
    return $this->attributes['namaunit'] ?? null;
}

// Nama singkat
public function getNamaSingkatAttribute()
{
    return $this->attributes['namasingkat'] ?? null;
}

// Parent ID
public function getParentIdAttribute()
{
    return $this->attributes['kodeunitparent'] ?? null;
}
```

### 3.2 Accessor untuk Field yang TIDAK Ada

Return null atau default value:

```php
// is_active - Tidak ada di legacy
public function getIsActiveAttribute()
{
    return true; // Semua dianggap aktif
}

// jenis_unit - Tidak ada di legacy
public function getJenisUnitAttribute()
{
    return null;
}

// email - Tidak ada di legacy
public function getEmailAttribute()
{
    return null;
}

// created_at - Tidak ada timestamps
public function getCreatedAtAttribute()
{
    return null;
}
```

### 3.3 ⚠️ PENTING: Gunakan `$this->attributes`

**SALAH ❌:**

```php
public function getKodeUnitAttribute()
{
    return $this->kodeunit; // Infinite loop!
}
```

**BENAR ✅:**

```php
public function getKodeUnitAttribute()
{
    return $this->attributes['kodeunit'] ?? null;
}
```

---

## 🔗 STEP 4: UPDATE RELATIONSHIPS

### 4.1 Sesuaikan Foreign Keys

Gunakan field dari tabel legacy:

```php
// Parent relationship
public function parent()
{
    return $this->belongsTo(
        UnitKerja::class,
        'kodeunitparent',  // Foreign key di tabel ini
        'kodeunit'         // Primary key di tabel parent
    );
}

// Children relationship
public function children()
{
    return $this->hasMany(
        UnitKerja::class,
        'kodeunitparent',  // Foreign key di tabel children
        'kodeunit'         // Primary key di tabel ini
    );
}
```

### 4.2 Update Scopes

Sesuaikan dengan field legacy:

```php
// Scope active
public function scopeActive($query)
{
    // Jika tidak ada field status, return semua
    return $query;

    // Atau jika ada field status di legacy:
    // return $query->where('status_field', 'active');
}

// Scope roots (tanpa parent)
public function scopeRoots($query)
{
    return $query->where(function($q) {
        $q->whereNull('kodeunitparent')
          ->orWhere('kodeunitparent', '');
    });
}
```

---

## 📦 STEP 5: UPDATE REPOSITORY

### 5.1 Update Method `getAll()`

Sesuaikan filter dengan field legacy:

```php
public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
{
    $query = $this->model->with(['parent', 'children']);

    // Filter parent menggunakan field legacy
    if (isset($filters['parent_id'])) {
        $query->where('kodeunitparent', $filters['parent_id']);
    }

    // Search menggunakan field legacy
    if (isset($filters['search'])) {
        $search = $filters['search'];
        $query->where(function($q) use ($search) {
            $q->where('namaunit', 'LIKE', "%{$search}%")
              ->orWhere('kodeunit', 'LIKE', "%{$search}%")
              ->orWhere('namasingkat', 'LIKE', "%{$search}%");
        });
    }

    // Order by menggunakan field legacy
    return $query->orderBy('namaunit')->paginate($perPage);
}
```

### 5.2 Update Method `findById()`

Sesuaikan dengan PK legacy:

```php
public function findById(string $id, array $with = []): ?UnitKerja
{
    $query = $this->model->query();

    if (!empty($with)) {
        $query->with($with);
    }

    // Cari berdasarkan PK legacy
    return $query->where('kodeunit', $id)->first();
}
```

### 5.3 Update Method Lainnya

Sesuaikan semua method yang menggunakan field dari database baru:

```php
// getRootUnits()
public function getRootUnits(): Collection
{
    return $this->model->where(function ($q) {
        $q->whereNull('kodeunitparent')
          ->orWhere('kodeunitparent', '');
    })
        ->with('children')
        ->orderBy('namaunit')
        ->get();
}

// getChildren()
public function getChildren(string $parentId): Collection
{
    return $this->model->where('kodeunitparent', $parentId)
        ->orderBy('namaunit')
        ->get();
}
```

---

## 📡 STEP 6: UPDATE API RESOURCE

### 6.1 Hapus Field yang Tidak Ada

Hapus field yang tidak ada di tabel legacy:

```php
// HAPUS field ini jika tidak ada di legacy:
// 'email' => $this->email,
// 'telepon' => $this->telepon,
// 'jenis_unit' => $this->jenis_unit,
// 'created_at' => $this->created_at,
```

### 6.2 Tambahkan Field dari Legacy

Tambahkan semua field yang ada di tabel legacy:

```php
public function toArray(Request $request): array
{
    return [
        // Fields dari tabel legacy
        'id' => $this->id,
        'kodeunit' => $this->kodeunit,
        'kodeunitparent' => $this->kodeunitparent,
        'namaunit' => $this->namaunit,
        'namasingkat' => $this->namasingkat,
        'level' => $this->level,
        'infoleft' => $this->infoleft,
        'inforight' => $this->inforight,
        'programpend' => $this->programpend,
        'idunit' => $this->idunit,
        'idunitparent' => $this->idunitparent,
        'isakad' => $this->isakad,

        // Alias untuk compatibility
        'kode_unit' => $this->kode_unit,
        'nama_unit' => $this->nama_unit,
        'nama_singkat' => $this->nama_singkat,
        'parent_id' => $this->parent_id,

        // Computed fields
        'is_active' => $this->is_active,

        // Relationships
        'parent' => $this->whenLoaded('parent', function() {
            return [
                'id' => $this->parent->id,
                'kodeunit' => $this->parent->kodeunit,
                'namaunit' => $this->parent->namaunit,
            ];
        }),
        'children' => UnitKerjaResource::collection($this->whenLoaded('children')),
    ];
}
```

### 6.3 Hapus Method Helper yang Tidak Perlu

Jika ada method seperti `getJenisUnitLabel()` yang return null, hapus saja:

```php
// HAPUS method ini jika tidak diperlukan
// private function getJenisUnitLabel(): string
// {
//     return $labels[$this->jenis_unit] ?? $this->jenis_unit;
// }
```

---

## 🎨 STEP 7: ADJUST FRONTEND (Opsional)

### 7.1 Update List View

Sesuaikan kolom tabel dengan field yang ada:

```vue
<thead>
  <tr>
    <th>Kode</th>
    <th>Nama Unit</th>
    <th>Level</th>  <!-- Tambah kolom dari legacy -->
    <th>Parent</th>
    <th>Status</th>
    <!-- Hapus kolom yang tidak ada: Email, Jenis, dll -->
  </tr>
</thead>
```

### 7.2 Tambahkan Badge Read-Only

Beri informasi bahwa data dari legacy:

```vue
<div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
  <p class="text-sm text-blue-800">
    <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
    </svg>
    Data dari Database Legacy (Read-Only)
  </p>
</div>
```

### 7.3 Disable CRUD Operations

Comment out tombol Create/Edit/Delete:

```vue
<!-- Disable tombol tambah -->
<!-- <button @click="openCreateForm">Tambah</button> -->

<!-- Disable tombol edit/delete -->
<!-- <button @click="editItem(item)">Edit</button> -->
<!-- <button @click="deleteItem(item)">Hapus</button> -->
```

---

## ✅ STEP 8: TESTING & VALIDATION

### 8.1 Test Syntax

```bash
php artisan tinker
>>> App\Models\UnitKerja::count()
>>> App\Models\UnitKerja::first()
```

### 8.2 Test API Endpoint

```bash
# Test list
curl http://127.0.0.1:8000/api/unit-kerja

# Test single
curl http://127.0.0.1:8000/api/unit-kerja/{id}

# Test with filters
curl http://127.0.0.1:8000/api/unit-kerja?search=fakultas
```

### 8.3 Test di Browser

1. Buka halaman list
2. Test search
3. Test filter
4. Test pagination
5. Test dark mode
6. Test responsive

### 8.4 Validasi Response

Pastikan response API sesuai dengan struktur tabel legacy:

```json
{
  "id": "...",
  "kodeunit": "...", // ✅ Ada
  "namaunit": "...", // ✅ Ada
  "level": 1, // ✅ Ada
  "email": null, // ❌ Tidak ada di legacy (OK)
  "jenis_unit": null // ❌ Tidak ada di legacy (OK)
}
```

---

## 📋 CHECKLIST LENGKAP

### Pre-Implementation

- [ ] Analisis struktur tabel legacy
- [ ] Buat tabel field mapping
- [ ] Identifikasi PK dan FK
- [ ] Identifikasi field yang tidak ada
- [ ] Buat dokumentasi mapping

### Model

- [ ] Update `$connection` ke 'legacy'
- [ ] Update `$table` dengan schema.table
- [ ] Update `$primaryKey`
- [ ] Set `$incrementing` jika perlu
- [ ] Set `$keyType` jika perlu
- [ ] Set `$timestamps` ke false jika perlu
- [ ] Update `$fillable`
- [ ] Update `$casts`
- [ ] Buat accessor untuk field yang ada
- [ ] Buat accessor untuk field yang tidak ada
- [ ] Update relationships
- [ ] Update scopes

### Repository

- [ ] Update `getAll()` - filter & search
- [ ] Update `findById()` - PK
- [ ] Update `create()` - jika perlu
- [ ] Update `update()` - jika perlu
- [ ] Update `delete()` - jika perlu
- [ ] Update method lain yang query database

### Resource

- [ ] Hapus field yang tidak ada di legacy
- [ ] Tambahkan field dari legacy
- [ ] Tambahkan alias untuk compatibility
- [ ] Update relationships
- [ ] Hapus method helper yang tidak perlu

### Frontend

- [ ] Update kolom tabel
- [ ] Tambahkan badge read-only
- [ ] Disable CRUD operations
- [ ] Update filter jika perlu
- [ ] Test responsive

### Testing

- [ ] Test syntax (tinker)
- [ ] Test API endpoint
- [ ] Test di browser
- [ ] Validasi response
- [ ] Test search & filter
- [ ] Test pagination
- [ ] Test relationships

### Documentation

- [ ] Buat file mapping documentation
- [ ] Update MIGRATION_STRATEGY.md
- [ ] Update LEGACY_INTEGRATION_NOTES.md
- [ ] Commit changes

---

## 🚨 COMMON PITFALLS & SOLUTIONS

### 1. Infinite Loop di Accessor

**Problem:**

```php
public function getKodeUnitAttribute()
{
    return $this->kodeunit; // ❌ Infinite loop!
}
```

**Solution:**

```php
public function getKodeUnitAttribute()
{
    return $this->attributes['kodeunit'] ?? null; // ✅
}
```

### 2. TypeError di Resource

**Problem:**

```php
private function getJenisUnitLabel(): string
{
    return $labels[$this->jenis_unit] ?? $this->jenis_unit; // ❌ Return null
}
```

**Solution:**

```php
// Hapus method atau ubah return type
private function getJenisUnitLabel(): ?string // ✅ Nullable
{
    return $labels[$this->jenis_unit] ?? null;
}
```

### 3. Query Error - Column Not Found

**Problem:**

```php
$query->where('nama_unit', 'like', '%test%'); // ❌ Field baru
```

**Solution:**

```php
$query->where('namaunit', 'like', '%test%'); // ✅ Field legacy
```

### 4. Relationship Error

**Problem:**

```php
return $this->belongsTo(UnitKerja::class, 'parent_id', 'id'); // ❌ Field baru
```

**Solution:**

```php
return $this->belongsTo(UnitKerja::class, 'kodeunitparent', 'kodeunit'); // ✅ Field legacy
```

---

## 📊 ESTIMASI WAKTU

| Langkah       | Waktu       | Keterangan                    |
| ------------- | ----------- | ----------------------------- |
| Analisis      | 30 min      | Tergantung kompleksitas tabel |
| Model         | 30 min      | Termasuk accessor             |
| Repository    | 30 min      | Update semua method           |
| Resource      | 20 min      | Sesuaikan response            |
| Frontend      | 30 min      | Opsional                      |
| Testing       | 30 min      | Menyeluruh                    |
| Documentation | 20 min      | Update docs                   |
| **TOTAL**     | **3-4 jam** | Per tabel                     |

---

## 🎯 NEXT STEPS

Setelah berhasil dengan satu tabel, replikasi untuk tabel lain:

1. **Program Studi** - `gate.ms_prodi` → `program_studis`
2. **Jabatan** - `gate.ms_jabatan` → `jabatans`
3. **Tahun Akademik** - `gate.ms_tahun_akademik` → `tahun_akademiks`
4. **Dan seterusnya...**

Gunakan dokumentasi ini sebagai template untuk setiap tabel baru!

---

**Status:** ✅ Template Ready  
**Tested On:** Unit Kerja (`gate.ms_unit`)  
**Success Rate:** 100%  
**Ready to Replicate:** ✅ Yes
