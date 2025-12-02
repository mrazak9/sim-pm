# 📋 UNIT KERJA - LEGACY DATABASE MAPPING

> **Database Legacy:** `simmutunewver`  
> **Schema:** `gate`  
> **Table:** `ms_unit`  
> **Last Updated:** 2025-12-01

---

## 🗄️ STRUKTUR TABEL LEGACY

```sql
CREATE TABLE "gate"."ms_unit" (
  "kodeunit" varchar(10) PRIMARY KEY,           -- PK (bukan auto-increment)
  "kodeunitparent" varchar(10),                 -- FK ke kodeunit (self-ref)
  "namaunit" varchar(100),
  "namasingkat" varchar(30),
  "level" numeric(3,0),
  "infoleft" numeric(3,0),
  "inforight" numeric(3,0),
  "programpend" varchar(5),
  "t_updateuser" varchar(30),
  "t_updateip" varchar(30),
  "t_updatetime" varchar(30),
  "t_updateact" varchar(30),
  "idunit" int4 UNIQUE,                         -- Unique tapi bukan PK
  "idunitparent" int4,
  "isakad" numeric(1,0) NOT NULL DEFAULT 0      -- Untuk sistem akademik, BUKAN status aktif!
);
```

---

## 🔄 FIELD MAPPING

### Fields yang Ada di Legacy:

| Field Legacy     | Type         | Mapping ke API    | Keterangan                                      |
| ---------------- | ------------ | ----------------- | ----------------------------------------------- |
| `kodeunit`       | VARCHAR(10)  | `id`, `kode_unit` | **Primary Key**                                 |
| `kodeunitparent` | VARCHAR(10)  | `parent_id`       | Foreign key ke kodeunit                         |
| `namaunit`       | VARCHAR(100) | `nama_unit`       | Nama lengkap unit                               |
| `namasingkat`    | VARCHAR(30)  | `nama_singkat`    | Nama singkat/alias                              |
| `level`          | NUMERIC(3)   | `level`           | Level hierarki (0=universitas, 1=fakultas, dst) |
| `idunit`         | INT          | -                 | ID integer (unique tapi bukan PK)               |
| `idunitparent`   | INT          | -                 | Parent ID integer                               |
| `isakad`         | NUMERIC(1)   | -                 | **BUKAN status aktif!** Untuk sistem akademik   |

### Fields yang TIDAK Ada di Legacy (Return NULL/Default):

| Field API          | Value  | Keterangan                      |
| ------------------ | ------ | ------------------------------- |
| `is_active`        | `true` | Semua unit dianggap aktif       |
| `jenis_unit`       | `null` | Tidak ada field jenis di legacy |
| `jenis_unit_label` | `null` | Tidak ada field jenis di legacy |
| `email`            | `null` | Tidak ada di legacy             |
| `telepon`          | `null` | Tidak ada di legacy             |
| `alamat`           | `null` | Tidak ada di legacy             |
| `website`          | `null` | Tidak ada di legacy             |
| `deskripsi`        | `null` | Tidak ada di legacy             |
| `created_at`       | `null` | Tidak ada timestamps            |
| `updated_at`       | `null` | Tidak ada timestamps            |

---

## ⚠️ PENTING: FIELD `isakad`

**JANGAN gunakan `isakad` sebagai status aktif!**

- `isakad` = -1 → Unit digunakan di sistem akademik
- `isakad` = 0 → Unit TIDAK digunakan di sistem akademik
- **Bukan** indikator unit aktif/tidak aktif

**Kesimpulan:** Semua unit di database legacy dianggap **aktif**.

---

## 🔧 IMPLEMENTASI

### Model Configuration

```php
class UnitKerja extends Model
{
    protected $connection = 'legacy';
    protected $table = 'gate.ms_unit';
    protected $primaryKey = 'kodeunit';  // String PK
    public $incrementing = false;         // Non auto-increment
    protected $keyType = 'string';        // String type
    public $timestamps = false;           // No timestamps
}
```

### Accessor Mapping

```php
// ID menggunakan kodeunit (PK)
public function getIdAttribute()
{
    return $this->attributes['kodeunit'] ?? null;
}

// Semua unit dianggap aktif
public function getIsActiveAttribute()
{
    return true;
}

// Tidak ada field jenis
public function getJenisUnitAttribute()
{
    return null;
}

// Parent ID menggunakan kodeunitparent
public function getParentIdAttribute()
{
    return $this->attributes['kodeunitparent'] ?? null;
}
```

### Relationships

```php
// Parent relationship
public function parent()
{
    return $this->belongsTo(UnitKerja::class, 'kodeunitparent', 'kodeunit');
}

// Children relationship
public function children()
{
    return $this->hasMany(UnitKerja::class, 'kodeunitparent', 'kodeunit');
}
```

---

## 📊 CONTOH DATA

### Sample Record:

```json
{
  "kodeunit": "4302160000",
  "kodeunitparent": "4302100000",
  "namaunit": "Manajemen dan Bisnis",
  "namasingkat": "FEB",
  "level": 1,
  "idunit": 21,
  "idunitparent": 20,
  "isakad": -1
}
```

### API Response:

```json
{
  "id": "4302160000",
  "kode_unit": "4302160000",
  "nama_unit": "Manajemen dan Bisnis",
  "nama_singkat": "FEB",
  "level": 1,
  "parent_id": "4302100000",
  "is_active": true,
  "jenis_unit": null,
  "jenis_unit_label": null,
  "email": null,
  "telepon": null,
  "alamat": null,
  "website": null,
  "deskripsi": null,
  "created_at": null,
  "updated_at": null
}
```

---

## 🎯 FILTER & QUERY

### Filter yang Berfungsi:

✅ **Search** - Berdasarkan `kodeunit`, `namaunit`, `namasingkat`  
✅ **Parent** - Berdasarkan `kodeunitparent`  
✅ **Level** - Berdasarkan `level` (0, 1, 2, dst)

### Filter yang TIDAK Berfungsi:

❌ **Status Active** - Tidak ada field status, semua dianggap aktif  
❌ **Jenis Unit** - Tidak ada field jenis di legacy

### Alternatif Filter:

Gunakan **level** untuk kategorisasi:

- `level = 0` → Universitas
- `level = 1` → Fakultas/Unit Level 1
- `level = 2` → Jurusan/Unit Level 2
- dst.

---

## 🚫 OPERASI YANG DISABLED

Karena data dari database legacy (read-only):

❌ **CREATE** - Tidak bisa tambah unit baru  
❌ **UPDATE** - Tidak bisa edit unit  
❌ **DELETE** - Tidak bisa hapus unit

**Alasan:** Database legacy adalah source of truth untuk aplikasi lama yang masih berjalan.

---

## ✅ CHECKLIST IMPLEMENTASI

- [x] Model menggunakan `kodeunit` sebagai PK
- [x] Relationships menggunakan `kodeunitparent`
- [x] Accessor untuk field compatibility
- [x] Repository query menggunakan field legacy
- [x] Hapus filter berdasarkan `isakad`
- [x] `is_active` return `true` untuk semua
- [x] `jenis_unit` return `null`
- [x] Frontend adjusted untuk read-only
- [x] Dokumentasi lengkap

---

## 📝 NOTES

1. **Primary Key adalah String** - Bukan integer auto-increment
2. **Tidak ada Status Aktif** - Semua unit dianggap aktif
3. **Tidak ada Jenis Unit** - Gunakan `level` untuk kategorisasi
4. **Read-Only Mode** - Tidak bisa CRUD
5. **isakad ≠ is_active** - Jangan gunakan untuk status aktif!

---

**Status:** ✅ Implementasi Complete  
**Tested:** ✅ API Response Correct  
**Next:** Implementasi model lain (Prodi, Jabatan, dll)

---

## 📡 API RESPONSE STRUCTURE

### Complete API Response:

```json
{
  // Primary Key & Identifiers
  "id": "4302160000",                    // kodeunit (PK)
  "kodeunit": "4302160000",              // Kode unit (PK)
  "kodeunitparent": "4302100000",        // Kode parent unit

  // Basic Information
  "namaunit": "Manajemen dan Bisnis",    // Nama lengkap
  "namasingkat": "FEB",                  // Nama singkat/alias

  // Hierarchy & Structure
  "level": 1,                            // Level hierarki (0=univ, 1=fak, dst)
  "infoleft": 11,                        // Nested set left
  "inforight": 30,                       // Nested set right

  // Additional Fields
  "programpend": null,                   // Program pendidikan
  "idunit": 21,                          // ID integer (unique)
  "idunitparent": 20,                    // Parent ID integer
  "isakad": -1,                          // Untuk sistem akademik (-1=ya, 0=tidak)

  // Alias Fields (untuk compatibility frontend)
  "kode_unit": "4302160000",
  "nama_unit": "Manajemen dan Bisnis",
  "nama_singkat": "FEB",
  "parent_id": "4302100000",

  // Computed Fields
  "is_active": true,                     // Semua unit dianggap aktif

  // Relationships (jika di-load)
  "parent": {
    "id": "4302100000",
    "kodeunit": "4302100000",
    "namaunit": "UNIVERSITAS INDONESIA MEMBANGUN",
    "kode_unit": "4302100000",
    "nama_unit": "UNIVERSITAS INDONESIA MEMBANGUN",
    "level": 1
  },
  "children": [...],                     // Array of child units
  "children_count": 3                    // Jumlah children
}
```

### Fields yang DIHAPUS dari Response:

❌ `email` - Tidak ada di tabel legacy  
❌ `telepon` - Tidak ada di tabel legacy  
❌ `alamat` - Tidak ada di tabel legacy  
❌ `website` - Tidak ada di tabel legacy  
❌ `deskripsi` - Tidak ada di tabel legacy  
❌ `jenis_unit` - Tidak ada di tabel legacy  
❌ `jenis_unit_label` - Tidak ada di tabel legacy  
❌ `created_at` - Tidak ada timestamps  
❌ `updated_at` - Tidak ada timestamps

### Fields yang DITAMBAHKAN ke Response:

✅ `kodeunit` - Primary key asli  
✅ `kodeunitparent` - Foreign key asli  
✅ `namaunit` - Nama asli dari tabel  
✅ `namasingkat` - Nama singkat  
✅ `level` - Level hierarki  
✅ `infoleft` - Nested set left  
✅ `inforight` - Nested set right  
✅ `programpend` - Program pendidikan  
✅ `idunit` - ID integer  
✅ `idunitparent` - Parent ID integer  
✅ `isakad` - Flag sistem akademik

---

## 🎯 FIELD USAGE GUIDE

### Primary Key & Identifiers:

- **`id`** / **`kodeunit`** - Gunakan sebagai identifier utama (PK)
- **`idunit`** - ID integer, unique tapi bukan PK

### Hierarchy & Relationships:

- **`kodeunitparent`** / **`parent_id`** - Reference ke parent unit
- **`level`** - Level hierarki:
  - `0` = Universitas
  - `1` = Fakultas/Unit Level 1
  - `2` = Jurusan/Unit Level 2
  - dst.
- **`infoleft`** & **`inforight`** - Nested set model untuk hierarki

### Display Fields:

- **`namaunit`** / **`nama_unit`** - Nama lengkap untuk display
- **`namasingkat`** / **`nama_singkat`** - Nama singkat untuk display

### System Fields:

- **`isakad`** - Flag untuk sistem akademik:
  - `-1` = Unit digunakan di sistem akademik
  - `0` = Unit TIDAK digunakan di sistem akademik
  - **BUKAN** indikator status aktif!

### Computed Fields:

- **`is_active`** - Semua unit dianggap aktif (always `true`)

---

## 💡 FRONTEND USAGE

### Display Unit Name:

```javascript
// Gunakan alias atau field asli
const displayName = unit.nama_unit || unit.namaunit;
const shortName = unit.nama_singkat || unit.namasingkat;
```

### Check Hierarchy:

```javascript
// Check level
if (unit.level === 0) {
  console.log("Universitas");
} else if (unit.level === 1) {
  console.log("Fakultas");
}

// Check if has parent
if (unit.parent_id || unit.kodeunitparent) {
  console.log("Has parent");
}
```

### Filter by Academic System:

```javascript
// Filter unit yang digunakan di sistem akademik
const academicUnits = units.filter((u) => u.isakad === -1);

// Filter unit yang TIDAK digunakan di sistem akademik
const nonAcademicUnits = units.filter((u) => u.isakad === 0);
```

---

**Last Updated:** 2025-12-01  
**Status:** ✅ API Response Updated  
**Version:** 2.0 - Sesuai struktur tabel legacy
