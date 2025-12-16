# Implementasi Fitur Akreditasi

Dokumen ini menjelaskan struktur database, relasi, dan alur kerja fitur akreditasi.

---

## 1. Struktur Database

### 1.1 Diagram Relasi

```
┌─────────────────────────┐
│  instrumen_akreditasis  │
├─────────────────────────┤
│ id (PK)                 │
│ kode                    │
│ nama                    │
│ deskripsi               │
│ jenis (institusi/prodi) │
│ lembaga                 │
│ tahun_berlaku           │
│ is_active               │
└──────────┬──────────────┘
           │
           │ 1:N
           ▼
┌─────────────────────────┐
│   butir_akreditasis     │
│      (TEMPLATE)         │
├─────────────────────────┤
│ id (PK)                 │
│ instrumen_id (FK)       │◄── Relasi ke instrumen
│ kode                    │
│ nama                    │
│ deskripsi               │
│ kategori                │
│ bobot                   │
│ parent_id (self-ref)    │
│ urutan                  │
│ is_mandatory            │
│ metadata (JSON)         │
└──────────┬──────────────┘
           │
           │ N:M (via periode_butirs)
           │
┌──────────┴──────────────┐
│                         │
▼                         ▼
┌─────────────────────────┐       ┌─────────────────────────┐
│  periode_akreditasis    │       │     periode_butirs      │
├─────────────────────────┤       │    (PIVOT TABLE)        │
│ id (PK)                 │       ├─────────────────────────┤
│ nama                    │       │ id (PK)                 │
│ instrumen_id (FK)       │       │ periode_akreditasi_id   │◄── FK
│ jenis_akreditasi        │       │ butir_akreditasi_id     │◄── FK
│ program_studi_id (FK)   │       │ urutan                  │
│ unit_kerja_id (FK)      │       │ is_active               │
│ tanggal_mulai           │       │ created_at              │
│ deadline_pengumpulan    │       │ updated_at              │
│ jadwal_visitasi         │       └─────────────────────────┘
│ tanggal_berakhir        │                   │
│ status                  │                   │
│ keterangan              │                   │
└─────────────────────────┘                   │
           │                                  │
           │                                  │
           ▼                                  ▼
┌─────────────────────────────────────────────────────────────┐
│                     pengisian_butirs                         │
├─────────────────────────────────────────────────────────────┤
│ id (PK)                                                      │
│ periode_akreditasi_id (FK)                                   │
│ butir_akreditasi_id (FK)                                     │
│ pic_user_id (FK)                                             │
│ konten (TEXT)                                                │
│ konten_plain (TEXT)                                          │
│ files (JSON)                                                 │
│ status (draft/submitted/review/revision/approved)            │
│ version                                                      │
│ notes                                                        │
│ reviewed_by (FK)                                             │
│ reviewed_at                                                  │
│ review_notes                                                 │
│ completion_percentage                                        │
│ is_complete                                                  │
└─────────────────────────────────────────────────────────────┘
```

---

## 2. Penjelasan Tabel

### 2.1 `instrumen_akreditasis` - Master Instrumen

Menyimpan jenis-jenis instrumen akreditasi yang tersedia.

| Kolom         | Tipe    | Keterangan                                        |
| ------------- | ------- | ------------------------------------------------- |
| id            | bigint  | Primary Key                                       |
| kode          | string  | Kode unik instrumen (BAN-PT-4.0, IAPS, LAM-PTKES) |
| nama          | string  | Nama lengkap instrumen                            |
| deskripsi     | text    | Deskripsi instrumen                               |
| jenis         | enum    | `institusi`, `program_studi`, `both`              |
| lembaga       | string  | Lembaga penyelenggara (BAN-PT, LAM, dll)          |
| tahun_berlaku | integer | Tahun mulai berlaku                               |
| is_active     | boolean | Status aktif                                      |

**Contoh Data:**

```
| id | kode        | nama                          | jenis         | lembaga |
|----|-------------|-------------------------------|---------------|---------|
| 1  | BAN-PT-4.0  | Instrumen APT BAN-PT 4.0      | institusi     | BAN-PT  |
| 2  | IAPS-4.0    | Instrumen APS BAN-PT 4.0      | program_studi | BAN-PT  |
| 3  | LAM-PTKES   | Instrumen LAM-PTKes           | program_studi | LAM     |
```

---

### 2.2 `butir_akreditasis` - Template Butir

Menyimpan template butir standar per instrumen. **TIDAK ADA DUPLIKASI** - satu butir hanya ada satu record.

| Kolom        | Tipe    | Keterangan                       |
| ------------ | ------- | -------------------------------- |
| id           | bigint  | Primary Key                      |
| instrumen_id | bigint  | FK ke instrumen_akreditasis      |
| kode         | string  | Kode butir (C.1.1, C.2.1.a)      |
| nama         | string  | Nama/judul butir                 |
| deskripsi    | text    | Deskripsi lengkap butir          |
| kategori     | string  | Kategori (Kondisi, Kinerja, dll) |
| bobot        | decimal | Bobot penilaian                  |
| parent_id    | bigint  | Self-reference untuk hierarki    |
| urutan       | integer | Urutan default dalam instrumen   |
| is_mandatory | boolean | Wajib diisi atau tidak           |
| metadata     | json    | Data tambahan fleksibel          |

**Contoh Data:**

```
| id | instrumen_id | kode  | nama                    | parent_id | urutan |
|----|--------------|-------|-------------------------|-----------|--------|
| 1  | 2            | C     | Kriteria                | NULL      | 1      |
| 2  | 2            | C.1   | Visi, Misi, Tujuan      | 1         | 1      |
| 3  | 2            | C.1.1 | Visi Keilmuan           | 2         | 1      |
| 4  | 2            | C.1.2 | Misi Program Studi      | 2         | 2      |
| 5  | 2            | C.2   | Tata Pamong             | 1         | 2      |
```

---

### 2.3 `periode_akreditasis` - Periode Akreditasi

Menyimpan siklus/periode akreditasi untuk institusi atau program studi.

| Kolom                | Tipe   | Keterangan                                                |
| -------------------- | ------ | --------------------------------------------------------- |
| id                   | bigint | Primary Key                                               |
| nama                 | string | Nama periode (Akreditasi Prodi TI 2025)                   |
| instrumen_id         | bigint | FK ke instrumen_akreditasis                               |
| jenis_akreditasi     | enum   | `institusi`, `program_studi`                              |
| program_studi_id     | bigint | FK ke program_studis (nullable)                           |
| unit_kerja_id        | bigint | FK ke unit_kerjas (nullable)                              |
| tanggal_mulai        | date   | Tanggal mulai persiapan                                   |
| deadline_pengumpulan | date   | Batas pengumpulan dokumen                                 |
| jadwal_visitasi      | date   | Jadwal visitasi asesor                                    |
| tanggal_berakhir     | date   | Tanggal berakhir periode                                  |
| status               | enum   | `persiapan`, `pengisian`, `review`, `visitasi`, `selesai` |
| keterangan           | text   | Catatan tambahan                                          |
| metadata             | json   | Data tambahan fleksibel                                   |

**Contoh Data:**

```
| id | nama                        | instrumen_id | program_studi_id | status    |
|----|-----------------------------|--------------|------------------|-----------|
| 1  | Akreditasi Prodi TI 2025    | 2            | 5                | pengisian |
| 2  | Akreditasi Prodi SI 2025    | 2            | 6                | persiapan |
| 3  | Akreditasi Institusi 2025   | 1            | NULL             | persiapan |
```

---

### 2.4 `periode_butirs` - Pivot Table (BARU)

Tabel penghubung antara periode akreditasi dan butir yang digunakan. Memungkinkan:

- Import sebagian butir (tidak harus semua)
- Custom urutan per periode
- Aktivasi/nonaktifkan butir tertentu

| Kolom                 | Tipe      | Keterangan                     |
| --------------------- | --------- | ------------------------------ |
| id                    | bigint    | Primary Key                    |
| periode_akreditasi_id | bigint    | FK ke periode_akreditasis      |
| butir_akreditasi_id   | bigint    | FK ke butir_akreditasis        |
| urutan                | integer   | Urutan butir dalam periode ini |
| is_active             | boolean   | Status aktif (default: true)   |
| created_at            | timestamp | Waktu import                   |
| updated_at            | timestamp | Waktu update                   |

**Unique Constraint:** `periode_akreditasi_id` + `butir_akreditasi_id`

**Contoh Data:**

```
| id | periode_akreditasi_id | butir_akreditasi_id | urutan | is_active |
|----|-----------------------|---------------------|--------|-----------|
| 1  | 1                     | 3                   | 1      | true      |
| 2  | 1                     | 4                   | 2      | true      |
| 3  | 1                     | 5                   | 3      | false     |
| 4  | 2                     | 3                   | 1      | true      |
| 5  | 2                     | 4                   | 2      | true      |
```

---

### 2.5 `pengisian_butirs` - Pengisian/Jawaban

Menyimpan isian/jawaban untuk setiap butir per periode.

| Kolom                 | Tipe      | Keterangan                                             |
| --------------------- | --------- | ------------------------------------------------------ |
| id                    | bigint    | Primary Key                                            |
| periode_akreditasi_id | bigint    | FK ke periode_akreditasis                              |
| butir_akreditasi_id   | bigint    | FK ke butir_akreditasis                                |
| pic_user_id           | bigint    | FK ke users (penanggung jawab)                         |
| konten                | text      | Isian dalam format HTML                                |
| konten_plain          | text      | Isian dalam plain text                                 |
| files                 | json      | Array file lampiran                                    |
| status                | enum      | `draft`, `submitted`, `review`, `revision`, `approved` |
| version               | integer   | Nomor versi                                            |
| notes                 | text      | Catatan pengisi                                        |
| reviewed_by           | bigint    | FK ke users (reviewer)                                 |
| reviewed_at           | timestamp | Waktu review                                           |
| review_notes          | text      | Catatan reviewer                                       |
| completion_percentage | decimal   | Persentase kelengkapan                                 |
| is_complete           | boolean   | Status selesai                                         |

---

## 3. Alur Kerja

### 3.1 Setup Instrumen & Template Butir (Admin)

```
1. Admin membuat Instrumen Akreditasi
   └── Contoh: "IAPS BAN-PT 4.0" untuk akreditasi prodi

2. Admin membuat Template Butir untuk instrumen tersebut
   └── C.1.1 - Visi Keilmuan
   └── C.1.2 - Misi Program Studi
   └── C.2.1 - Tata Pamong
   └── ... (semua butir standar)
```

### 3.2 Membuat Periode Akreditasi

```
1. Admin membuat Periode Akreditasi baru
   └── Nama: "Akreditasi Prodi Teknik Informatika 2025"
   └── Instrumen: IAPS BAN-PT 4.0
   └── Program Studi: Teknik Informatika
   └── Deadline: 30 Juni 2025

2. Admin Import Butir dari template
   └── Pilih butir yang akan digunakan (bisa sebagian)
   └── Sistem insert ke tabel periode_butirs
   └── Urutan bisa di-custom sesuai kebutuhan
```

### 3.3 Pengisian Butir

```
1. PIC (dosen/staff) login ke sistem
2. Pilih periode akreditasi yang ditugaskan
3. Lihat daftar butir yang harus diisi
4. Isi konten untuk setiap butir
5. Upload dokumen pendukung
6. Submit untuk review

Status Flow:
draft → submitted → review → revision (jika perlu) → approved
```

### 3.4 Review & Approval

```
1. Reviewer melihat butir yang sudah di-submit
2. Review konten dan dokumen
3. Approve atau minta revisi
4. Jika revisi, PIC memperbaiki dan submit ulang
```

---

## 4. Perubahan dari Struktur Lama

### 4.1 Tabel `butir_akreditasis`

| Perubahan                     | Sebelum   | Sesudah                         |
| ----------------------------- | --------- | ------------------------------- |
| Kolom `periode_akreditasi_id` | Ada       | **DIHAPUS**                     |
| Kolom `template_id`           | Ada       | **DIHAPUS**                     |
| Kolom `instrumen_id`          | Tidak ada | **DITAMBAH**                    |
| Kolom `instrumen` (string)    | Ada       | Dipertahankan (backward compat) |

### 4.2 Tabel Baru

- `periode_butirs` - Pivot table untuk relasi many-to-many

### 4.3 Dampak Perubahan

1. **Tidak ada duplikasi butir** - Template butir hanya 1 record per butir
2. **Fleksibilitas import** - Bisa pilih sebagian butir per periode
3. **Custom urutan** - Setiap periode bisa punya urutan butir berbeda
4. **Perubahan template otomatis berlaku** - Jika template diupdate, semua periode yang menggunakan butir tersebut akan terpengaruh

---

## 5. Checklist Implementasi

### 5.1 Database Migration

- [ ] Buat migration untuk tabel `periode_butirs`
- [ ] Buat migration untuk menambah `instrumen_id` ke `butir_akreditasis`
- [ ] Buat migration untuk menghapus `periode_akreditasi_id` & `template_id` dari `butir_akreditasis`

### 5.2 Model

- [ ] Buat Model `PeriodeButir`
- [ ] Update Model `ButirAkreditasi` - hapus relasi lama, tambah relasi baru
- [ ] Update Model `PeriodeAkreditasi` - tambah relasi belongsToMany
- [ ] Update Model `InstrumenAkreditasi` - tambah relasi hasMany ke butir

### 5.3 Service & Repository

- [ ] Update `PeriodeAkreditasiService` - logic import butir
- [ ] Update `ButirAkreditasiService` - sesuaikan dengan struktur baru
- [ ] Update `PengisianButirRepository` - query butir via pivot

### 5.4 API Controller

- [ ] Update endpoint import butir
- [ ] Update endpoint list butir per periode
- [ ] Tambah endpoint reorder butir
- [ ] Tambah endpoint toggle active butir

### 5.5 Frontend

- [ ] Update `ImportButirModal.vue` - pilih butir dari template
- [ ] Update `PeriodeAkreditasiDetail.vue` - tampilkan butir via pivot
- [ ] Tambah fitur drag-drop reorder butir
- [ ] Tambah toggle aktif/nonaktif butir

---

## 6. API Endpoints

### 6.1 Butir Template

```
GET    /api/butir-akreditasi                    # List semua template
GET    /api/butir-akreditasi?instrumen_id=1     # Filter by instrumen
POST   /api/butir-akreditasi                    # Buat template baru
PUT    /api/butir-akreditasi/{id}               # Update template
DELETE /api/butir-akreditasi/{id}               # Hapus template
```

### 6.2 Periode Akreditasi

```
GET    /api/periode-akreditasi                  # List semua periode
POST   /api/periode-akreditasi                  # Buat periode baru
GET    /api/periode-akreditasi/{id}             # Detail periode
PUT    /api/periode-akreditasi/{id}             # Update periode
DELETE /api/periode-akreditasi/{id}             # Hapus periode
```

### 6.3 Butir per Periode (via Pivot)

```
GET    /api/periode-akreditasi/{id}/butirs      # List butir dalam periode
POST   /api/periode-akreditasi/{id}/butirs      # Import butir ke periode
PUT    /api/periode-akreditasi/{id}/butirs/reorder  # Reorder butir
DELETE /api/periode-akreditasi/{id}/butirs/{butirId}  # Hapus butir dari periode
PATCH  /api/periode-akreditasi/{id}/butirs/{butirId}/toggle  # Toggle active
```

### 6.4 Pengisian Butir

```
GET    /api/periode-akreditasi/{id}/pengisian   # List pengisian
POST   /api/periode-akreditasi/{id}/pengisian   # Simpan pengisian
PUT    /api/pengisian-butir/{id}                # Update pengisian
POST   /api/pengisian-butir/{id}/submit         # Submit untuk review
POST   /api/pengisian-butir/{id}/approve        # Approve pengisian
POST   /api/pengisian-butir/{id}/revision       # Minta revisi
```

---

## 7. Contoh Query

### 7.1 Get Butir untuk Periode Tertentu

```php
// Menggunakan relasi belongsToMany
$periode = PeriodeAkreditasi::find($id);
$butirs = $periode->butirs()
    ->wherePivot('is_active', true)
    ->orderByPivot('urutan')
    ->get();
```

### 7.2 Import Butir ke Periode

```php
// Import butir dengan urutan
$butirIds = [3, 4, 5, 6]; // ID butir yang dipilih
$periode = PeriodeAkreditasi::find($periodeId);

foreach ($butirIds as $index => $butirId) {
    $periode->butirs()->attach($butirId, [
        'urutan' => $index + 1,
        'is_active' => true,
    ]);
}
```

### 7.3 Reorder Butir

```php
// Update urutan butir
$newOrder = [
    ['butir_id' => 5, 'urutan' => 1],
    ['butir_id' => 3, 'urutan' => 2],
    ['butir_id' => 4, 'urutan' => 3],
];

foreach ($newOrder as $item) {
    $periode->butirs()->updateExistingPivot($item['butir_id'], [
        'urutan' => $item['urutan']
    ]);
}
```

### 7.4 Get Pengisian dengan Butir Info

```php
$pengisian = PengisianButir::with(['butirAkreditasi', 'picUser'])
    ->where('periode_akreditasi_id', $periodeId)
    ->whereHas('butirAkreditasi', function ($q) use ($periodeId) {
        $q->whereHas('periodes', function ($q2) use ($periodeId) {
            $q2->where('periode_akreditasi_id', $periodeId)
               ->where('is_active', true);
        });
    })
    ->get();
```

---

## 8. Catatan Penting

1. **Backward Compatibility**: Kolom `instrumen` (string) di `butir_akreditasis` dipertahankan untuk sementara, tapi gunakan `instrumen_id` untuk relasi baru.

2. **Cascade Delete**: Pertimbangkan behavior saat:

   - Instrumen dihapus → butir template ikut terhapus?
   - Periode dihapus → pivot & pengisian ikut terhapus?
   - Butir template dihapus → pivot & pengisian bagaimana?

3. **Validasi**: Pastikan butir yang di-import sesuai dengan instrumen yang dipilih di periode.

4. **Performance**: Gunakan eager loading untuk menghindari N+1 query saat menampilkan daftar butir dengan pengisian.

---

## 9. Fitur Tarik Data dari SIAKAD

### 9.1 Overview

Fitur ini memungkinkan pengisian butir akreditasi dengan data yang ditarik langsung dari database SIAKAD. Data yang ditarik akan di-copy ke lokal sehingga bisa diedit sesuai kebutuhan.

**Karakteristik:**

- Data di-copy ke lokal (editable)
- Sync manual via tombol "Sync Data" per butir
- Hanya butir tertentu yang mengaktifkan fitur ini
- User tetap bisa tambah data manual

### 9.2 Arsitektur

```
┌─────────────────────────────────────────────────────────────────────┐
│                         SISTEM AKREDITASI                            │
├─────────────────────────────────────────────────────────────────────┤
│                                                                      │
│  ┌──────────────┐    ┌──────────────────┐    ┌──────────────────┐  │
│  │ Template     │    │ Data Source      │    │ Data Provider    │  │
│  │ Butir        │───▶│ Config           │───▶│ Service          │  │
│  │ (metadata)   │    │ (per butir)      │    │                  │  │
│  └──────────────┘    └──────────────────┘    └────────┬─────────┘  │
│                                                        │            │
│                                                        ▼            │
│  ┌──────────────────────────────────────────────────────────────┐  │
│  │                    DATABASE CONNECTIONS                       │  │
│  ├──────────┬──────────┬──────────┬──────────┬─────────────────┤  │
│  │  siakad  │  legacy  │   gate   │ akademik │      sdm        │  │
│  └──────────┴──────────┴──────────┴──────────┴─────────────────┘  │
│                                                        │            │
│                                                        ▼            │
│  ┌──────────────────────────────────────────────────────────────┐  │
│  │                      butir_data (lokal)                       │  │
│  │                   Data hasil sync (editable)                  │  │
│  └──────────────────────────────────────────────────────────────┘  │
│                                                                      │
└─────────────────────────────────────────────────────────────────────┘
```

### 9.3 Konfigurasi Data Source

Konfigurasi disimpan di `metadata.data_source` pada template butir:

```json
{
  "form_config": { ... },
  "data_source": {
    "enabled": true,
    "type": "dosen_aktif",
    "connection": "siakad",
    "description": "Data Dosen Aktif dari SIAKAD",
    "filters": {
      "by_prodi": true,
      "status": "aktif"
    },
    "field_mapping": {
      "nip": "c1",
      "nama": "c2",
      "pendidikan": "c3",
      "jabatan_fungsional": "c4",
      "bidang_keahlian": "c5"
    },
    "sync_options": {
      "mode": "merge",
      "identifier": "nip",
      "allow_manual_add": true,
      "allow_edit": true,
      "allow_delete": true
    }
  }
}
```

### 9.4 Tipe Data Source yang Tersedia

| Type               | Deskripsi                       | Connection   | Tabel/View                            |
| ------------------ | ------------------------------- | ------------ | ------------------------------------- |
| `dosen_aktif`      | Dosen aktif (D, AD)             | siakad       | sdm.ms_pegawai                        |
| `dosen_per_prodi`  | Dosen per program studi         | siakad       | sdm.ms_pegawai + sdm.ms_unit          |
| `dosen_pendidikan` | Dosen dengan jenjang pendidikan | siakad       | sdm.ms_pegawai + lv_jenjangpendidikan |
| `dosen_jabfung`    | Dosen dengan jabatan fungsional | siakad       | sdm.ms_pegawai + ms_fungsional        |
| `mahasiswa_aktif`  | Mahasiswa aktif                 | siakad       | akademik.ms_mahasiswa                 |
| `mahasiswa_baru`   | Mahasiswa baru per periode      | mutu         | db_mabaprodi                          |
| `mahasiswa_lulus`  | Lulusan per periode             | mutu         | db_lulusanprodi                       |
| `penelitian`       | Data penelitian dosen           | siakad       | penelitian.\*                         |
| `publikasi`        | Data publikasi dosen            | siakad       | publikasi.\*                          |
| `pengabdian`       | Data pengabdian masyarakat      | siakad       | pengabdian.\*                         |
| `kerjasama`        | Data kerjasama                  | siakad       | kerjasama.\*                          |
| `custom`           | Query custom                    | configurable | custom query                          |

### 9.5 Database Schema Tambahan

#### Tabel `data_source_configs` (Opsional - untuk konfigurasi global)

```sql
CREATE TABLE data_source_configs (
    id BIGSERIAL PRIMARY KEY,
    type VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    connection VARCHAR(50) NOT NULL,
    base_query TEXT NOT NULL,
    available_filters JSONB,
    field_definitions JSONB,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### Tabel `data_sync_logs` (Untuk tracking sync)

```sql
CREATE TABLE data_sync_logs (
    id BIGSERIAL PRIMARY KEY,
    pengisian_butir_id BIGINT NOT NULL,
    data_source_type VARCHAR(50) NOT NULL,
    sync_at TIMESTAMP NOT NULL,
    synced_by BIGINT NOT NULL,
    records_fetched INT DEFAULT 0,
    records_inserted INT DEFAULT 0,
    records_updated INT DEFAULT 0,
    records_unchanged INT DEFAULT 0,
    status VARCHAR(20) DEFAULT 'success',
    error_message TEXT,
    metadata JSONB,

    FOREIGN KEY (pengisian_butir_id) REFERENCES pengisian_butirs(id),
    FOREIGN KEY (synced_by) REFERENCES users(id)
);
```

### 9.6 Service Implementation

#### `ButirDataProviderService.php`

```php
<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ButirDataProviderService
{
    /**
     * Get data from external source
     */
    public function getData(string $type, array $filters = []): Collection
    {
        return match($type) {
            'dosen_aktif' => $this->getDosenAktif($filters),
            'dosen_per_prodi' => $this->getDosenPerProdi($filters),
            'dosen_pendidikan' => $this->getDosenPendidikan($filters),
            'dosen_jabfung' => $this->getDosenJabfung($filters),
            'mahasiswa_aktif' => $this->getMahasiswaAktif($filters),
            'mahasiswa_baru' => $this->getMahasiswaBaru($filters),
            'mahasiswa_lulus' => $this->getMahasiswaLulus($filters),
            'penelitian' => $this->getPenelitian($filters),
            'publikasi' => $this->getPublikasi($filters),
            'pengabdian' => $this->getPengabdian($filters),
            'kerjasama' => $this->getKerjasama($filters),
            default => collect()
        };
    }

    /**
     * Get available data source types
     */
    public function getAvailableTypes(): array
    {
        return [
            'dosen_aktif' => 'Dosen Aktif',
            'dosen_per_prodi' => 'Dosen per Program Studi',
            'dosen_pendidikan' => 'Dosen dengan Jenjang Pendidikan',
            'dosen_jabfung' => 'Dosen dengan Jabatan Fungsional',
            'mahasiswa_aktif' => 'Mahasiswa Aktif',
            'mahasiswa_baru' => 'Mahasiswa Baru',
            'mahasiswa_lulus' => 'Lulusan',
            'penelitian' => 'Penelitian',
            'publikasi' => 'Publikasi',
            'pengabdian' => 'Pengabdian Masyarakat',
            'kerjasama' => 'Kerjasama',
        ];
    }

    protected function getDosenAktif(array $filters): Collection
    {
        $query = DB::connection('siakad')
            ->table('sdm.ms_pegawai as p')
            ->leftJoin('sdm.lv_jenjangpendidikan as jp', 'p.idpendidikan', '=', 'jp.idpendidikan')
            ->leftJoin('sdm.ms_fungsional as f', 'p.idjfungsional', '=', 'f.idjfungsional')
            ->leftJoin('sdm.ms_unit as u', 'p.idunit', '=', 'u.idunit')
            ->whereIn('p.idtipepeg', ['D', 'AD'])
            ->where('p.idstatusaktif', 'AA')
            ->select([
                'p.nip',
                'p.namalengkap as nama',
                'p.nidn',
                'jp.namapendidikan as pendidikan',
                'f.jabatanfungsional as jabatan_fungsional',
                'u.namaunit as unit_kerja',
                'p.bidangkeahlian as bidang_keahlian',
                'p.email'
            ]);

        // Apply filters
        if (!empty($filters['prodi_kode'])) {
            $query->where('u.kodeunit', $filters['prodi_kode']);
        }

        return $query->get();
    }

    // ... implementasi method lainnya
}
```

#### `ButirDataSyncService.php`

```php
<?php

namespace App\Services;

use App\Models\ButirData;
use App\Models\PengisianButir;
use App\Models\DataSyncLog;
use Illuminate\Support\Facades\DB;

class ButirDataSyncService
{
    protected ButirDataProviderService $provider;

    public function __construct(ButirDataProviderService $provider)
    {
        $this->provider = $provider;
    }

    /**
     * Sync data from external source to butir_data
     */
    public function sync(int $pengisianButirId, int $userId): array
    {
        $pengisian = PengisianButir::with('butirAkreditasi')->findOrFail($pengisianButirId);
        $butir = $pengisian->butirAkreditasi;

        // Get data source config from butir metadata
        $dataSource = $butir->metadata['data_source'] ?? null;

        if (!$dataSource || !($dataSource['enabled'] ?? false)) {
            throw new \Exception('Data source tidak diaktifkan untuk butir ini');
        }

        $type = $dataSource['type'];
        $fieldMapping = $dataSource['field_mapping'] ?? [];
        $syncOptions = $dataSource['sync_options'] ?? [];
        $identifier = $syncOptions['identifier'] ?? 'id';

        // Build filters (include prodi from periode if needed)
        $filters = $this->buildFilters($pengisian, $dataSource);

        // Fetch data from external source
        $externalData = $this->provider->getData($type, $filters);

        // Sync to local
        $result = $this->syncToLocal(
            $pengisianButirId,
            $externalData,
            $fieldMapping,
            $identifier,
            $syncOptions['mode'] ?? 'merge'
        );

        // Log sync
        DataSyncLog::create([
            'pengisian_butir_id' => $pengisianButirId,
            'data_source_type' => $type,
            'sync_at' => now(),
            'synced_by' => $userId,
            'records_fetched' => $externalData->count(),
            'records_inserted' => $result['inserted'],
            'records_updated' => $result['updated'],
            'records_unchanged' => $result['unchanged'],
            'status' => 'success',
        ]);

        return $result;
    }

    protected function buildFilters(PengisianButir $pengisian, array $dataSource): array
    {
        $filters = $dataSource['filters'] ?? [];
        $result = [];

        // Auto-inject prodi filter if needed
        if ($filters['by_prodi'] ?? false) {
            $periode = $pengisian->periodeAkreditasi;
            if ($periode->program_studi_id) {
                $prodi = $periode->programStudi;
                $result['prodi_kode'] = $prodi->kode_siakad ?? $prodi->kode;
            }
        }

        return array_merge($result, $filters);
    }

    protected function syncToLocal(
        int $pengisianButirId,
        $externalData,
        array $fieldMapping,
        string $identifier,
        string $mode
    ): array {
        $inserted = 0;
        $updated = 0;
        $unchanged = 0;

        $identifierColumn = $fieldMapping[$identifier] ?? 'c1';

        DB::beginTransaction();
        try {
            foreach ($externalData as $row) {
                $data = $this->mapFields($row, $fieldMapping);
                $identifierValue = $row->$identifier ?? null;

                // Check if exists
                $existing = ButirData::where('pengisian_butir_id', $pengisianButirId)
                    ->where($identifierColumn, $identifierValue)
                    ->first();

                if ($existing) {
                    if ($mode === 'replace' || $mode === 'merge') {
                        $existing->update($data);
                        $updated++;
                    } else {
                        $unchanged++;
                    }
                } else {
                    $data['pengisian_butir_id'] = $pengisianButirId;
                    $data['row_number'] = ButirData::where('pengisian_butir_id', $pengisianButirId)
                        ->max('row_number') + 1;
                    ButirData::create($data);
                    $inserted++;
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return compact('inserted', 'updated', 'unchanged');
    }

    protected function mapFields($row, array $fieldMapping): array
    {
        $data = [];
        foreach ($fieldMapping as $sourceField => $targetColumn) {
            $data[$targetColumn] = $row->$sourceField ?? null;
        }
        return $data;
    }
}
```

### 9.7 API Endpoints

```
# Sync data dari SIAKAD
POST   /api/pengisian-butir/{id}/sync-data

# Get available data sources
GET    /api/data-sources

# Get sync history
GET    /api/pengisian-butir/{id}/sync-logs

# Preview data sebelum sync
GET    /api/pengisian-butir/{id}/preview-sync
```

### 9.8 Frontend Implementation

#### Tombol Sync di Form Pengisian

```vue
<!-- Di komponen PengisianButirForm.vue -->
<template>
  <div v-if="hasDataSource" class="mb-4 p-4 bg-blue-50 rounded-lg">
    <div class="flex items-center justify-between">
      <div>
        <h4 class="font-medium text-blue-800">
          {{ dataSource.description }}
        </h4>
        <p class="text-sm text-blue-600">
          Terakhir sync: {{ lastSyncAt || "Belum pernah" }}
        </p>
      </div>
      <button
        @click="syncData"
        :disabled="syncing"
        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
      >
        <span v-if="syncing">Syncing...</span>
        <span v-else>🔄 Sync Data dari SIAKAD</span>
      </button>
    </div>

    <!-- Sync Result -->
    <div v-if="syncResult" class="mt-3 text-sm">
      <span class="text-green-600">✓ {{ syncResult.inserted }} baru</span>
      <span class="text-blue-600 ml-3"
        >↻ {{ syncResult.updated }} diupdate</span
      >
      <span class="text-gray-600 ml-3"
        >= {{ syncResult.unchanged }} tidak berubah</span
      >
    </div>
  </div>
</template>

<script setup>
const syncData = async () => {
  syncing.value = true;
  try {
    const response = await axios.post(
      `/api/pengisian-butir/${pengisianId}/sync-data`
    );
    syncResult.value = response.data.data;
    // Refresh table data
    await fetchButirData();
  } catch (error) {
    alert("Gagal sync: " + error.response?.data?.message);
  } finally {
    syncing.value = false;
  }
};
</script>
```

### 9.9 Alur Kerja Sync Data

```
┌─────────────────────────────────────────────────────────────────┐
│                    ALUR SYNC DATA                                │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  1. User buka form pengisian butir                              │
│     │                                                            │
│     ▼                                                            │
│  2. Sistem cek apakah butir punya data_source config            │
│     │                                                            │
│     ├── TIDAK → Tampilkan form biasa (manual input)             │
│     │                                                            │
│     └── YA → Tampilkan tombol "Sync Data dari SIAKAD"           │
│              │                                                   │
│              ▼                                                   │
│  3. User klik tombol Sync                                       │
│     │                                                            │
│     ▼                                                            │
│  4. Sistem ambil filter dari periode (prodi_id, dll)            │
│     │                                                            │
│     ▼                                                            │
│  5. Query ke database SIAKAD sesuai data_source.type            │
│     │                                                            │
│     ▼                                                            │
│  6. Map field external → column c1-c30 sesuai field_mapping     │
│     │                                                            │
│     ▼                                                            │
│  7. Sync ke butir_data (merge/replace berdasarkan identifier)   │
│     │                                                            │
│     ▼                                                            │
│  8. Log sync ke data_sync_logs                                  │
│     │                                                            │
│     ▼                                                            │
│  9. Tampilkan hasil sync (inserted/updated/unchanged)           │
│     │                                                            │
│     ▼                                                            │
│  10. User bisa edit data hasil sync atau tambah manual          │
│                                                                  │
└─────────────────────────────────────────────────────────────────┘
```

### 9.10 Contoh Konfigurasi per Butir

#### Butir: Data Dosen Tetap (Tabel 3.a.1)

```json
{
  "form_config": {
    "type": "table",
    "label": "Data Dosen Tetap Program Studi",
    "columns": [
      { "name": "nip", "label": "NIP/NIDN", "type": "text", "width": "12%" },
      { "name": "nama", "label": "Nama Dosen", "type": "text", "width": "20%" },
      {
        "name": "pendidikan",
        "label": "Pendidikan",
        "type": "select",
        "width": "10%"
      },
      {
        "name": "jabatan_fungsional",
        "label": "Jabatan Fungsional",
        "type": "text",
        "width": "15%"
      },
      {
        "name": "bidang_keahlian",
        "label": "Bidang Keahlian",
        "type": "text",
        "width": "20%"
      },
      {
        "name": "sertifikasi",
        "label": "Sertifikasi",
        "type": "text",
        "width": "15%"
      }
    ]
  },
  "data_source": {
    "enabled": true,
    "type": "dosen_per_prodi",
    "connection": "siakad",
    "description": "Data Dosen Tetap dari SIAKAD",
    "filters": {
      "by_prodi": true,
      "status": "aktif",
      "tipe_pegawai": ["D", "AD"]
    },
    "field_mapping": {
      "nip": "c1",
      "nama": "c2",
      "pendidikan": "c3",
      "jabatan_fungsional": "c4",
      "bidang_keahlian": "c5",
      "sertifikasi": "c6"
    },
    "sync_options": {
      "mode": "merge",
      "identifier": "nip",
      "allow_manual_add": true,
      "allow_edit": true
    }
  }
}
```

#### Butir: Data Mahasiswa (Tabel 2.a)

```json
{
  "form_config": {
    "type": "table",
    "label": "Data Mahasiswa Program Studi",
    "columns": [
      {
        "name": "tahun",
        "label": "Tahun Akademik",
        "type": "text",
        "width": "15%"
      },
      {
        "name": "daya_tampung",
        "label": "Daya Tampung",
        "type": "number",
        "width": "15%"
      },
      {
        "name": "pendaftar",
        "label": "Jumlah Pendaftar",
        "type": "number",
        "width": "15%"
      },
      {
        "name": "lulus_seleksi",
        "label": "Lulus Seleksi",
        "type": "number",
        "width": "15%"
      },
      {
        "name": "maba_reguler",
        "label": "Maba Reguler",
        "type": "number",
        "width": "15%"
      },
      {
        "name": "maba_transfer",
        "label": "Maba Transfer",
        "type": "number",
        "width": "15%"
      }
    ]
  },
  "data_source": {
    "enabled": true,
    "type": "mahasiswa_baru",
    "connection": "mutu",
    "description": "Data Mahasiswa Baru dari SIAKAD",
    "filters": {
      "by_prodi": true,
      "tahun_range": 5
    },
    "field_mapping": {
      "tahun": "c1",
      "daya_tampung": "c2",
      "pendaftar": "c3",
      "lulus_seleksi": "c4",
      "maba_reguler": "c5",
      "maba_transfer": "c6"
    },
    "sync_options": {
      "mode": "replace",
      "identifier": "tahun",
      "allow_manual_add": true,
      "allow_edit": true
    }
  }
}
```

### 9.11 Checklist Implementasi Fitur Tarik Data

#### Database

- [ ] Buat migration untuk tabel `data_sync_logs`
- [ ] (Opsional) Buat migration untuk tabel `data_source_configs`

#### Backend

- [ ] Buat `ButirDataProviderService` dengan semua tipe data source
- [ ] Buat `ButirDataSyncService` untuk logic sync
- [ ] Buat `DataSyncController` untuk API endpoints
- [ ] Buat Model `DataSyncLog`
- [ ] Update `ButirAkreditasi` model untuk handle data_source config

#### Frontend

- [ ] Update `PengisianButirForm.vue` - tambah tombol Sync
- [ ] Buat komponen `SyncDataButton.vue`
- [ ] Buat komponen `SyncHistoryModal.vue`
- [ ] Update `ButirTemplateBuilder.vue` - tambah konfigurasi data source

#### Testing

- [ ] Test koneksi ke semua database (siakad, legacy, gate, dll)
- [ ] Test sync untuk setiap tipe data source
- [ ] Test merge vs replace mode
- [ ] Test filter by prodi

---

## 10. Ringkasan Fitur Akreditasi

### 10.1 Fitur yang Sudah Ada

| Fitur                   | Status | Lokasi                                |
| ----------------------- | ------ | ------------------------------------- |
| Instrumen Akreditasi    | ✅ Ada | `instrumen_akreditasis`               |
| Template Butir          | ✅ Ada | `butir_akreditasis`                   |
| Periode Akreditasi      | ✅ Ada | `periode_akreditasis`                 |
| Pengisian Butir         | ✅ Ada | `pengisian_butirs`                    |
| Column Mapping (c1-c30) | ✅ Ada | `butir_column_mappings`, `butir_data` |
| Template Builder UI     | ✅ Ada | `/mutu/akreditasi/butir-templates`    |

### 10.2 Fitur yang Perlu Diimplementasi

| Fitur                        | Prioritas | Deskripsi                              |
| ---------------------------- | --------- | -------------------------------------- |
| Pivot Table `periode_butirs` | 🔴 High   | Relasi butir-periode tanpa duplikasi   |
| Tarik Data dari SIAKAD       | 🔴 High   | Sync data dosen, mahasiswa, dll        |
| Reorder Butir per Periode    | 🟡 Medium | Drag-drop urutan butir                 |
| Toggle Aktif Butir           | 🟡 Medium | Nonaktifkan butir tertentu per periode |
| Sync History                 | 🟢 Low    | Log history sync data                  |

### 10.3 Urutan Implementasi yang Disarankan

```
Phase 1: Struktur Database
├── 1.1 Migration: periode_butirs
├── 1.2 Migration: data_sync_logs
├── 1.3 Update Model ButirAkreditasi
└── 1.4 Update Model PeriodeAkreditasi

Phase 2: Backend Services
├── 2.1 ButirDataProviderService
├── 2.2 ButirDataSyncService
├── 2.3 Update PeriodeAkreditasiService
└── 2.4 API Controllers

Phase 3: Frontend
├── 3.1 Update Import Butir Modal
├── 3.2 Tombol Sync Data
├── 3.3 Konfigurasi Data Source di Template Builder
└── 3.4 Sync History Modal

Phase 4: Testing & Refinement
├── 4.1 Test semua data source types
├── 4.2 Test sync dengan berbagai skenario
└── 4.3 Performance optimization
```

---

## 11. Referensi

### 11.1 Dokumentasi Terkait

- `docs/IMPLEMENTASI_COLUMN_MAPPING.md` - Detail sistem column mapping
- `docs/COLUMN_MAPPING_QUICKSTART.md` - Quick start guide
- `docs/UI_TEMPLATE_BUILDER.md` - Panduan template builder

### 11.2 Model yang Relevan

- `app/Models/InstrumenAkreditasi.php`
- `app/Models/ButirAkreditasi.php`
- `app/Models/PeriodeAkreditasi.php`
- `app/Models/PengisianButir.php`
- `app/Models/ButirData.php`
- `app/Models/ButirColumnMapping.php`
- `app/Models/Dosen.php` - Contoh akses ke SIAKAD
- `app/Models/Mahasiswa.php` - Contoh akses ke SIAKAD

### 11.3 Database Connections

| Connection | Database       | Kegunaan                |
| ---------- | -------------- | ----------------------- |
| `pgsql`    | sim_pm         | Database utama aplikasi |
| `siakad`   | siakad_fix2025 | Data akademik           |
| `legacy`   | simmutunewver  | Sistem lama             |
| `gate`     | -              | Data unit/organisasi    |
| `akademik` | -              | Data akademik detail    |
| `sdm`      | -              | Data SDM/kepegawaian    |
| `mutu`     | -              | Data mutu agregat       |

---

## 12. Detail Field Mapping: SIAKAD → Form Template

### 12.1 Konsep Mapping

Setiap butir memiliki **2 konfigurasi terpisah** yang saling terhubung:

```
┌─────────────────────────────────────────────────────────────────────────┐
│                        STRUKTUR MAPPING                                  │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  1. COLUMN MAPPING (form_config)          2. DATA SOURCE (data_source)  │
│     Definisi field form                      Mapping ke SIAKAD          │
│                                                                          │
│  ┌─────────────────────────┐              ┌─────────────────────────┐   │
│  │ butir_column_mappings   │              │ metadata.data_source    │   │
│  ├─────────────────────────┤              ├─────────────────────────┤   │
│  │ field_name: "nip"       │◄────────────▶│ field_mapping:          │   │
│  │ column_name: "c1"       │              │   "nip": "nip"          │   │
│  │ field_label: "NIP"      │              │                         │   │
│  ├─────────────────────────┤              │   (form.nip ← siakad.nip)│  │
│  │ field_name: "nama"      │◄────────────▶│   "nama": "namalengkap" │   │
│  │ column_name: "c2"       │              │                         │   │
│  │ field_label: "Nama"     │              │   (form.nama ← siakad.  │   │
│  └─────────────────────────┘              │    namalengkap)         │   │
│                                           └─────────────────────────┘   │
│                                                                          │
└─────────────────────────────────────────────────────────────────────────┘
```

### 12.2 Alur Transformasi Data

```
SIAKAD Database                    Field Mapping                 butir_data
┌──────────────────┐              ┌──────────────────┐          ┌──────────────┐
│ SELECT           │              │ Config:          │          │              │
│   nip,           │──────────────│ "nip" → "nip"    │─────────▶│ c1 = nip     │
│   namalengkap,   │──────────────│ "nama" →         │─────────▶│ c2 = nama    │
│   namapendidikan,│──────────────│   "namalengkap"  │─────────▶│ c3 = pendid. │
│   jabatanfungsional│────────────│ "pendidikan" →   │─────────▶│ c4 = jabfung │
│ FROM sdm.ms_pegawai│            │   "namapendidikan"│         │ c5 = (kosong)│
└──────────────────┘              │ "jabfung" →      │          └──────────────┘
                                  │   "jabatanfungsional"│              │
                                  │                  │                  │
                                  │ ❌ "sertifikasi" │          Field tidak ada
                                  │    tidak di-map  │          di SIAKAD, user
                                  └──────────────────┘          isi manual
```

### 12.3 Struktur Konfigurasi Lengkap

```json
{
  "form_config": {
    "type": "table",
    "label": "Data Dosen Tetap Program Studi",
    "columns": [
      {
        "name": "nip",
        "label": "NIP/NIDN",
        "type": "text",
        "width": "12%",
        "required": true
      },
      {
        "name": "nama",
        "label": "Nama Dosen",
        "type": "text",
        "width": "20%",
        "required": true
      },
      {
        "name": "pendidikan",
        "label": "Pendidikan",
        "type": "select",
        "width": "10%",
        "options": { "S1": "S1", "S2": "S2", "S3": "S3" }
      },
      {
        "name": "jabfung",
        "label": "Jabatan Fungsional",
        "type": "text",
        "width": "15%"
      },
      {
        "name": "sertifikasi",
        "label": "Sertifikasi Dosen",
        "type": "text",
        "width": "15%"
      }
    ]
  },
  "data_source": {
    "enabled": true,
    "type": "dosen_per_prodi",
    "connection": "siakad",
    "description": "Tarik data dosen dari SIAKAD",
    "field_mapping": {
      "nip": "nip",
      "nama": "namalengkap",
      "pendidikan": "namapendidikan",
      "jabfung": "jabatanfungsional"
    },
    "sync_options": {
      "mode": "merge",
      "identifier": "nip",
      "allow_manual_add": true,
      "allow_edit": true
    }
  }
}
```

### 12.4 Aturan Mapping

| Skenario                        | Behavior                    |
| ------------------------------- | --------------------------- |
| Field form ada di mapping       | ✅ Data di-sync dari SIAKAD |
| Field form TIDAK ada di mapping | ⚪ Kosong, user isi manual  |
| Field SIAKAD tidak ada di form  | ❌ Diabaikan                |
| Data SIAKAD null/kosong         | ⚪ Tetap kosong di form     |

### 12.5 UI Konfigurasi di Template Builder

Tambahkan section "Data Source" di Template Builder:

```
┌─────────────────────────────────────────────────────────────────────────┐
│  TEMPLATE BUILDER - Data Dosen Tetap                                    │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  [Tab: Form Config] [Tab: Data Source] [Tab: Validation]                │
│                                                                          │
│  ═══════════════════════════════════════════════════════════════════    │
│  DATA SOURCE CONFIGURATION                                               │
│  ═══════════════════════════════════════════════════════════════════    │
│                                                                          │
│  ☑ Aktifkan Tarik Data dari SIAKAD                                      │
│                                                                          │
│  Tipe Data Source: [▼ Dosen per Program Studi          ]                │
│                                                                          │
│  Deskripsi: [Tarik data dosen tetap dari SIAKAD        ]                │
│                                                                          │
│  ───────────────────────────────────────────────────────────────────    │
│  FIELD MAPPING                                                           │
│  ───────────────────────────────────────────────────────────────────    │
│                                                                          │
│  Field Form          Field SIAKAD              Status                   │
│  ┌─────────────────┬─────────────────────────┬──────────┐               │
│  │ nip             │ [▼ nip                ] │ ✅ Mapped │               │
│  │ nama            │ [▼ namalengkap        ] │ ✅ Mapped │               │
│  │ pendidikan      │ [▼ namapendidikan     ] │ ✅ Mapped │               │
│  │ jabfung         │ [▼ jabatanfungsional  ] │ ✅ Mapped │               │
│  │ sertifikasi     │ [▼ -- Tidak di-map -- ] │ ⚪ Manual │               │
│  └─────────────────┴─────────────────────────┴──────────┘               │
│                                                                          │
│  ───────────────────────────────────────────────────────────────────    │
│  SYNC OPTIONS                                                            │
│  ───────────────────────────────────────────────────────────────────    │
│                                                                          │
│  Mode Sync:    (●) Merge - Update existing, add new                     │
│                ( ) Replace - Hapus semua, isi ulang                     │
│                                                                          │
│  Identifier:   [▼ nip ] (untuk deteksi data yang sama)                  │
│                                                                          │
│  ☑ Izinkan tambah data manual                                           │
│  ☑ Izinkan edit data hasil sync                                         │
│                                                                          │
│                                          [Simpan Template]              │
└─────────────────────────────────────────────────────────────────────────┘
```

### 12.6 Daftar Field SIAKAD per Tipe Data Source

#### Tipe: `dosen_per_prodi` / `dosen_aktif`

| Field SIAKAD        | Tipe   | Deskripsi                     |
| ------------------- | ------ | ----------------------------- |
| `nip`               | string | NIP Pegawai                   |
| `nidn`              | string | NIDN Dosen                    |
| `namalengkap`       | string | Nama Lengkap dengan Gelar     |
| `namapendidikan`    | string | Jenjang Pendidikan (S1/S2/S3) |
| `jabatanfungsional` | string | Jabatan Fungsional            |
| `bidangkeahlian`    | string | Bidang Keahlian               |
| `email`             | string | Email                         |
| `namaunit`          | string | Nama Unit Kerja               |
| `kodeunit`          | string | Kode Unit                     |
| `statuspegawai`     | string | Status Kepegawaian            |
| `tanggallahir`      | date   | Tanggal Lahir                 |
| `jeniskelamin`      | string | Jenis Kelamin (L/P)           |

#### Tipe: `mahasiswa_aktif`

| Field SIAKAD    | Tipe    | Deskripsi          |
| --------------- | ------- | ------------------ |
| `nim`           | string  | NIM Mahasiswa      |
| `namamahasiswa` | string  | Nama Mahasiswa     |
| `kodeunit`      | string  | Kode Program Studi |
| `namaunit`      | string  | Nama Program Studi |
| `angkatan`      | string  | Tahun Angkatan     |
| `semester`      | integer | Semester Aktif     |
| `ipk`           | decimal | IPK                |
| `status`        | string  | Status Mahasiswa   |

#### Tipe: `mahasiswa_baru`

| Field SIAKAD    | Tipe    | Deskripsi             |
| --------------- | ------- | --------------------- |
| `periodemasuk`  | string  | Periode Masuk         |
| `kodeunit`      | string  | Kode Program Studi    |
| `namaunit`      | string  | Nama Program Studi    |
| `jumlah`        | integer | Jumlah Mahasiswa Baru |
| `daya_tampung`  | integer | Daya Tampung          |
| `pendaftar`     | integer | Jumlah Pendaftar      |
| `lulus_seleksi` | integer | Lulus Seleksi         |

#### Tipe: `mahasiswa_lulus`

| Field SIAKAD      | Tipe    | Deskripsi            |
| ----------------- | ------- | -------------------- |
| `periode`         | string  | Periode Kelulusan    |
| `kodeunit`        | string  | Kode Program Studi   |
| `namaunit`        | string  | Nama Program Studi   |
| `jumlah`          | integer | Jumlah Lulusan       |
| `ipk_rata`        | decimal | IPK Rata-rata        |
| `masa_studi_rata` | decimal | Masa Studi Rata-rata |

#### Tipe: `penelitian`

| Field SIAKAD    | Tipe    | Deskripsi           |
| --------------- | ------- | ------------------- |
| `id_penelitian` | integer | ID Penelitian       |
| `judul`         | string  | Judul Penelitian    |
| `tahun`         | integer | Tahun Penelitian    |
| `nip_ketua`     | string  | NIP Ketua Peneliti  |
| `nama_ketua`    | string  | Nama Ketua Peneliti |
| `sumber_dana`   | string  | Sumber Dana         |
| `jumlah_dana`   | decimal | Jumlah Dana         |
| `status`        | string  | Status Penelitian   |

#### Tipe: `publikasi`

| Field SIAKAD   | Tipe    | Deskripsi                      |
| -------------- | ------- | ------------------------------ |
| `id_publikasi` | integer | ID Publikasi                   |
| `judul`        | string  | Judul Publikasi                |
| `tahun`        | integer | Tahun Publikasi                |
| `nama_jurnal`  | string  | Nama Jurnal/Prosiding          |
| `jenis`        | string  | Jenis (Jurnal/Prosiding/Buku)  |
| `level`        | string  | Level (Nasional/Internasional) |
| `terindeks`    | string  | Terindeks (Scopus/WoS/SINTA)   |
| `penulis`      | string  | Daftar Penulis                 |

### 12.7 Implementasi Service dengan Mapping

```php
<?php

namespace App\Services;

use App\Models\ButirData;
use App\Models\ButirColumnMapping;
use App\Models\PengisianButir;
use Illuminate\Support\Facades\DB;

class ButirDataSyncService
{
    protected ButirDataProviderService $provider;

    public function __construct(ButirDataProviderService $provider)
    {
        $this->provider = $provider;
    }

    public function sync(int $pengisianButirId, int $userId): array
    {
        $pengisian = PengisianButir::with('butirAkreditasi.columnMappings')
            ->findOrFail($pengisianButirId);

        $butir = $pengisian->butirAkreditasi;
        $dataSource = $butir->metadata['data_source'] ?? null;

        if (!$dataSource || !($dataSource['enabled'] ?? false)) {
            throw new \Exception('Data source tidak diaktifkan untuk butir ini');
        }

        // 1. Get column mappings (field_name → column_name)
        $columnMappings = $butir->columnMappings->pluck('column_name', 'field_name')->toArray();
        // ['nip' => 'c1', 'nama' => 'c2', 'pendidikan' => 'c3', ...]

        // 2. Get field mapping from data source config (form_field → siakad_field)
        $fieldMapping = $dataSource['field_mapping'] ?? [];
        // ['nip' => 'nip', 'nama' => 'namalengkap', 'pendidikan' => 'namapendidikan', ...]

        // 3. Build filters
        $filters = $this->buildFilters($pengisian, $dataSource);

        // 4. Fetch data from SIAKAD
        $externalData = $this->provider->getData($dataSource['type'], $filters);

        // 5. Transform and sync
        $result = $this->transformAndSync(
            $pengisianButirId,
            $externalData,
            $columnMappings,
            $fieldMapping,
            $dataSource['sync_options'] ?? []
        );

        // 6. Log sync
        $this->logSync($pengisianButirId, $dataSource['type'], $userId, $result);

        return $result;
    }

    protected function transformAndSync(
        int $pengisianButirId,
        $externalData,
        array $columnMappings,
        array $fieldMapping,
        array $syncOptions
    ): array {
        $inserted = 0;
        $updated = 0;
        $unchanged = 0;

        $mode = $syncOptions['mode'] ?? 'merge';
        $identifier = $syncOptions['identifier'] ?? null;
        $identifierColumn = $identifier ? ($columnMappings[$identifier] ?? 'c1') : 'c1';

        DB::beginTransaction();
        try {
            // If replace mode, delete existing data first
            if ($mode === 'replace') {
                ButirData::where('pengisian_butir_id', $pengisianButirId)->delete();
            }

            $rowNumber = ButirData::where('pengisian_butir_id', $pengisianButirId)
                ->max('row_number') ?? 0;

            foreach ($externalData as $row) {
                // Transform: SIAKAD fields → form fields → column names
                $dataToSave = [];
                $identifierValue = null;

                foreach ($fieldMapping as $formField => $siakadField) {
                    // Get the column name for this form field
                    $columnName = $columnMappings[$formField] ?? null;

                    if ($columnName && isset($row->$siakadField)) {
                        $dataToSave[$columnName] = $row->$siakadField;

                        // Track identifier value
                        if ($formField === $identifier) {
                            $identifierValue = $row->$siakadField;
                        }
                    }
                }

                if (empty($dataToSave)) continue;

                // Check if exists (for merge mode)
                $existing = null;
                if ($mode === 'merge' && $identifierValue) {
                    $existing = ButirData::where('pengisian_butir_id', $pengisianButirId)
                        ->where($identifierColumn, $identifierValue)
                        ->first();
                }

                if ($existing) {
                    // Check if data changed
                    $hasChanges = false;
                    foreach ($dataToSave as $col => $val) {
                        if ($existing->$col !== $val) {
                            $hasChanges = true;
                            break;
                        }
                    }

                    if ($hasChanges) {
                        $existing->update($dataToSave);
                        $updated++;
                    } else {
                        $unchanged++;
                    }
                } else {
                    $rowNumber++;
                    ButirData::create([
                        'pengisian_butir_id' => $pengisianButirId,
                        'row_number' => $rowNumber,
                        ...$dataToSave
                    ]);
                    $inserted++;
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return [
            'inserted' => $inserted,
            'updated' => $updated,
            'unchanged' => $unchanged,
            'total_fetched' => count($externalData)
        ];
    }

    protected function buildFilters(PengisianButir $pengisian, array $dataSource): array
    {
        $configFilters = $dataSource['filters'] ?? [];
        $result = [];

        // Auto-inject prodi filter
        if ($configFilters['by_prodi'] ?? false) {
            $periode = $pengisian->periodeAkreditasi;
            if ($periode->program_studi_id) {
                $prodi = $periode->programStudi;
                $result['prodi_kode'] = $prodi->kode_siakad ?? $prodi->kode;
            }
        }

        return $result;
    }

    protected function logSync(int $pengisianButirId, string $type, int $userId, array $result): void
    {
        DB::table('data_sync_logs')->insert([
            'pengisian_butir_id' => $pengisianButirId,
            'data_source_type' => $type,
            'sync_at' => now(),
            'synced_by' => $userId,
            'records_fetched' => $result['total_fetched'],
            'records_inserted' => $result['inserted'],
            'records_updated' => $result['updated'],
            'records_unchanged' => $result['unchanged'],
            'status' => 'success',
            'created_at' => now(),
        ]);
    }
}
```

### 12.8 API untuk Field SIAKAD (Dropdown di Template Builder)

```php
// routes/api.php
Route::get('data-sources', [DataSourceController::class, 'index']);
Route::get('data-sources/{type}/fields', [DataSourceController::class, 'getFields']);

// DataSourceController.php
class DataSourceController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => [
                ['type' => 'dosen_aktif', 'name' => 'Dosen Aktif', 'description' => 'Data dosen aktif dari SIAKAD'],
                ['type' => 'dosen_per_prodi', 'name' => 'Dosen per Prodi', 'description' => 'Data dosen per program studi'],
                ['type' => 'mahasiswa_aktif', 'name' => 'Mahasiswa Aktif', 'description' => 'Data mahasiswa aktif'],
                ['type' => 'mahasiswa_baru', 'name' => 'Mahasiswa Baru', 'description' => 'Data mahasiswa baru per periode'],
                ['type' => 'mahasiswa_lulus', 'name' => 'Lulusan', 'description' => 'Data lulusan per periode'],
                ['type' => 'penelitian', 'name' => 'Penelitian', 'description' => 'Data penelitian dosen'],
                ['type' => 'publikasi', 'name' => 'Publikasi', 'description' => 'Data publikasi dosen'],
                ['type' => 'pengabdian', 'name' => 'Pengabdian', 'description' => 'Data pengabdian masyarakat'],
                ['type' => 'kerjasama', 'name' => 'Kerjasama', 'description' => 'Data kerjasama'],
            ]
        ]);
    }

    public function getFields(string $type)
    {
        $fields = match($type) {
            'dosen_aktif', 'dosen_per_prodi' => [
                ['name' => 'nip', 'label' => 'NIP', 'type' => 'string'],
                ['name' => 'nidn', 'label' => 'NIDN', 'type' => 'string'],
                ['name' => 'namalengkap', 'label' => 'Nama Lengkap', 'type' => 'string'],
                ['name' => 'namapendidikan', 'label' => 'Pendidikan', 'type' => 'string'],
                ['name' => 'jabatanfungsional', 'label' => 'Jabatan Fungsional', 'type' => 'string'],
                ['name' => 'bidangkeahlian', 'label' => 'Bidang Keahlian', 'type' => 'string'],
                ['name' => 'email', 'label' => 'Email', 'type' => 'string'],
                ['name' => 'namaunit', 'label' => 'Unit Kerja', 'type' => 'string'],
            ],
            'mahasiswa_aktif' => [
                ['name' => 'nim', 'label' => 'NIM', 'type' => 'string'],
                ['name' => 'namamahasiswa', 'label' => 'Nama Mahasiswa', 'type' => 'string'],
                ['name' => 'angkatan', 'label' => 'Angkatan', 'type' => 'string'],
                ['name' => 'semester', 'label' => 'Semester', 'type' => 'integer'],
                ['name' => 'ipk', 'label' => 'IPK', 'type' => 'decimal'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'string'],
            ],
            // ... tipe lainnya
            default => []
        };

        return response()->json([
            'success' => true,
            'data' => $fields
        ]);
    }
}
```

### 12.9 Checklist Implementasi Field Mapping

#### Backend

- [ ] Buat `DataSourceController` dengan endpoint list types dan fields
- [ ] Update `ButirDataSyncService` dengan logic mapping lengkap
- [ ] Buat migration `data_sync_logs`
- [ ] Tambah validasi field mapping di `ButirTemplateController`

#### Frontend (Template Builder)

- [ ] Tambah tab "Data Source" di Template Builder
- [ ] Dropdown pilih tipe data source
- [ ] Tabel mapping: Field Form ↔ Field SIAKAD
- [ ] Dropdown field SIAKAD (load dari API)
- [ ] Checkbox enable/disable data source
- [ ] Input sync options (mode, identifier)

#### Frontend (Form Pengisian)

- [ ] Tombol "Sync Data dari SIAKAD" (jika data_source enabled)
- [ ] Loading state saat sync
- [ ] Tampilkan hasil sync (inserted/updated/unchanged)
- [ ] Badge/indicator untuk data hasil sync vs manual

### 12.10 Contoh Response Sync

```json
// POST /api/pengisian-butir/123/sync-data

// Response Success
{
  "success": true,
  "message": "Data berhasil di-sync dari SIAKAD",
  "data": {
    "total_fetched": 25,
    "inserted": 20,
    "updated": 3,
    "unchanged": 2,
    "sync_at": "2025-12-16T10:30:00Z"
  }
}

// Response Error - Data source not enabled
{
  "success": false,
  "message": "Data source tidak diaktifkan untuk butir ini",
  "error": "DATA_SOURCE_DISABLED"
}

// Response Error - Connection failed
{
  "success": false,
  "message": "Gagal terhubung ke database SIAKAD",
  "error": "CONNECTION_FAILED"
}
```

---

## 13. Kesimpulan

Dokumen ini mencakup implementasi lengkap fitur akreditasi dengan:

1. **Struktur Database** - Tabel-tabel utama dan relasinya
2. **Pivot Table** - `periode_butirs` untuk relasi butir-periode tanpa duplikasi
3. **Column Mapping** - Sistem c1-c30 untuk form dinamis
4. **Tarik Data SIAKAD** - Sync data dari database eksternal
5. **Field Mapping** - Transformasi field SIAKAD → field form → column

Implementasi dilakukan bertahap sesuai prioritas dan dependency antar fitur.
