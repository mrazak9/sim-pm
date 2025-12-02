# 📋 PROGRAM STUDI - LEGACY DATABASE MAPPING

> **Database Legacy:** `simmutunewver`  
> **Schema:** `aipt`  
> **Table:** `ak_prodi`  
> **Target Model:** `ProgramStudi`  
> **Status:** ✅ COMPLETED
> **Created:** 2025-12-01

---

## 🗄️ STRUKTUR TABEL LEGACY

```sql
-- Tabel: aipt.ak_prodi
-- Primary Key: epskodeprodi (VARCHAR, unique)
-- Records: 35
-- Schema: aipt
-- Connection: legacy (SQL Server)
```

### Key Fields:

| Field Legacy         | Type          | Nullable | Keterangan                                 |
| -------------------- | ------------- | -------- | ------------------------------------------ |
| `epskodeprodi`       | VARCHAR(10)   | YES      | **Unique identifier** (gunakan sebagai PK) |
| `nama_program_studi` | VARCHAR       | YES      | Nama program studi                         |
| `kode_jenjang_studi` | VARCHAR(7)    | YES      | Jenjang (S1, S2, S3, D3, D4, Profesi)      |
| `kodeunit`           | VARCHAR(10)   | YES      | FK ke gate.ms_unit                         |
| `gelar`              | VARCHAR(100)  | YES      | Gelar lulusan                              |
| `deskgelar`          | VARCHAR(1000) | YES      | Deskripsi gelar                            |
| `statusbuka`         | VARCHAR(1)    | YES      | Status buka (Y/N)                          |
| `statusakreditasi`   | VARCHAR(4000) | YES      | Status akreditasi                          |
| `kode_akreditasi`    | VARCHAR(1)    | YES      | Kode akreditasi (1-5)                      |

---

## 🔄 FIELD MAPPING

### Fields yang Ada di Legacy → Baru:

| Field Legacy         | Field Baru             | Accessor                                      | Keterangan      |
| -------------------- | ---------------------- | --------------------------------------------- | --------------- |
| `epskodeprodi`       | `id`, `kode_prodi`     | `getIdAttribute()`, `getKodeProdiAttribute()` | PK              |
| `nama_program_studi` | `nama_prodi`           | `getNamaProdiAttribute()`                     | Nama            |
| `kode_jenjang_studi` | `jenjang`              | `getJenjangAttribute()`                       | Jenjang         |
| `kodeunit`           | `unit_kerja_id`        | `getUnitKerjaIdAttribute()`                   | FK              |
| `gelar`              | `gelar`                | -                                             | Gelar           |
| `deskgelar`          | `deskripsi_gelar`      | `getDeskripsiGelarAttribute()`                | Deskripsi       |
| `statusbuka`         | `is_active`            | `getIsActiveAttribute()`                      | Y=true, N=false |
| `statusakreditasi`   | `akreditasi`           | `getAkreditasiAttribute()`                    | Status          |
| `kode_akreditasi`    | `peringkat_akreditasi` | `getPeringkatAkreditasiAttribute()`           | 1-5             |

### Fields yang TIDAK Ada di Legacy (Return NULL/Default):

| Field Baru   | Value  | Keterangan           |
| ------------ | ------ | -------------------- |
| `created_at` | `null` | Tidak ada timestamps |
| `updated_at` | `null` | Tidak ada timestamps |
| `website`    | `null` | Tidak ada di legacy  |
| `telepon`    | `null` | Tidak ada di legacy  |
| `email`      | `null` | Tidak ada di legacy  |

### Fields Tambahan dari Legacy:

| Field Legacy       | Tampilkan di API | Keterangan              |
| ------------------ | ---------------- | ----------------------- |
| `tgl_berdiri`      | ✅ Yes           | Tanggal berdiri         |
| `sks_lulus`        | ✅ Yes           | SKS kelulusan           |
| `no_sk_ban`        | ✅ Yes           | No SK BAN-PT            |
| `tgl_sk_ban`       | ✅ Yes           | Tanggal SK BAN-PT       |
| `tgl_akhir_sk_ban` | ✅ Yes           | Tanggal akhir SK        |
| `visi`             | ✅ Yes           | Visi prodi              |
| `misi`             | ✅ Yes           | Misi prodi              |
| `tujuan`           | ✅ Yes           | Tujuan prodi            |
| `deskgelaren`      | ✅ Yes           | Deskripsi gelar English |
| `min_sks_sidang`   | ✅ Yes           | Min SKS untuk sidang    |

---

## ⚠️ PENTING: FIELD NOTES

### 1. Primary Key

- **Gunakan `epskodeprodi`** sebagai PK (bukan auto-increment)
- Unique dan tidak null
- String type

### 2. Status Active

- **`statusbuka`**: Y = active, N = inactive
- Bukan boolean, tapi string

### 3. Foreign Key

- **`kodeunit`**: FK ke `gate.ms_unit.kodeunit`
- ⚠️ **WARNING**: Tidak semua kodeunit di Program Studi ada di Unit Kerja
- Relationship bersifat optional

### 4. Jenjang

- **`kode_jenjang_studi`**: S1, S2, S3, D3, D4, Profesi
- Sudah sesuai dengan enum di database baru

### 5. Akreditasi

- **`kode_akreditasi`**: 1-5 (1=Unggul, 2=Baik Sekali, 3=Baik, 4=C, 5=Tidak Terakreditasi)
- **`statusakreditasi`**: Text status (Unggul, Baik, dll)

---

## 🔧 IMPLEMENTASI

### Model Configuration:

```php
class ProgramStudi extends Model
{
    protected $connection = 'legacy';
    protected $table = 'aipt.ak_prodi';
    protected $primaryKey = 'epskodeprodi';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}
```

### Key Accessors:

```php
// ID menggunakan epskodeprodi
public function getIdAttribute()
{
    return $this->attributes['epskodeprodi'] ?? null;
}

// Status active dari statusbuka
public function getIsActiveAttribute()
{
    return ($this->attributes['statusbuka'] ?? 'N') === 'Y';
}

// Unit kerja ID dari kodeunit
public function getUnitKerjaIdAttribute()
{
    return $this->attributes['kodeunit'] ?? null;
}
```

### Relationships:

```php
// Relationship dengan Unit Kerja
public function unitKerja()
{
    return $this->belongsTo(
        UnitKerja::class,
        'kodeunit',     // FK di tabel ini
        'kodeunit'      // PK di tabel unit_kerja (legacy)
    );
}
```

---

## 📊 STATISTICS

### Data Summary:

- **Total Records**: 35
- **Active**: 35
- **Inactive**: 0

### By Jenjang:

- S1: 21 program studi
- S2: 7 program studi
- D3: 2 program studi
- Profesi: 3 program studi
- D4: 1 program studi
- S3: 1 program studi

### By Akreditasi:

- Kode 1 (Unggul): 5
- Kode 2 (Baik Sekali): 7
- Kode 3 (Baik): 4
- Kode 4 (C): 12
- Kode 5 (Tidak Terakreditasi): 7

---

## 📊 SAMPLE DATA

### Legacy Record:

```json
{
  "epskodeprodi": "13363",
  "nama_program_studi": "Manajemen Inf. Kesehatan (S1 Terapan)",
  "kode_jenjang_studi": "D4",
  "kodeunit": "2210340",
  "gelar": "S.Tr.RMIK",
  "deskgelar": "Sarjana Terapan",
  "statusbuka": "Y",
  "statusakreditasi": "Unggul",
  "kode_akreditasi": "1",
  "sks_lulus": 144,
  "tgl_berdiri": null,
  "visi": null,
  "misi": null
}
```

### Expected API Response:

```json
{
  "id": "13363",
  "kode_prodi": "13363",
  "nama_prodi": "Manajemen Inf. Kesehatan (S1 Terapan)",
  "jenjang": "D4",
  "jenjang_label": "Diploma IV",
  "unit_kerja_id": "2210340",
  "gelar": "S.Tr.RMIK",
  "deskripsi_gelar": "Sarjana Terapan",
  "is_active": true,
  "akreditasi": "Unggul",
  "peringkat_akreditasi": "1",
  "sks_lulus": 144,
  "tgl_berdiri": null,
  "visi": null,
  "misi": null,
  "created_at": null,
  "updated_at": null
}
```

---

## ✅ IMPLEMENTATION CHECKLIST

- [x] Model: connection, table, primaryKey
- [x] Accessor: field mapping
- [x] Relationships: unitKerja
- [x] Repository: query dengan field legacy
- [x] Resource: sesuaikan response
- [x] Testing: Model, Repository, Resource
- [ ] Frontend: adjust jika perlu
- [ ] API Testing: endpoint testing

---

## 🧪 TESTING RESULTS

### Model Test:

```bash
✅ Connection: legacy
✅ Table: aipt.ak_prodi
✅ Primary Key: epskodeprodi
✅ Count: 35 records
✅ Accessors working correctly
```

### Repository Test:

```bash
✅ getAll() - pagination working
✅ getByJenjang('S1') - 21 records
✅ getStatistics() - correct stats
✅ Filters working with legacy fields
```

### Resource Test:

```bash
✅ Field mapping correct
✅ Accessors working
✅ Jenjang label correct
✅ JSON response format correct
```

---

**Status:** ✅ COMPLETED  
**Next:** Frontend Testing & API Endpoint Testing  
**Dependencies:** Unit Kerja (sudah selesai)
