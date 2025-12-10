# CRUD Laporan Audit Internal - Documentation

## Overview

Modul untuk mengelola Laporan Audit Internal dengan 5 tab input yang saling terkait. Semua data diambil dari database legacy schema mutu.

## Database Structure

### Tabel Utama

**Table**: `mutu.au_laporanaudit`
**Primary Key**: `kodelap` (varchar, format: YYYYS-KODEUNIT)
**Description**: Tabel induk laporan audit

**Columns**:

- `kodelap` - Kode laporan (PK, format: periodeaudit-kodeunit)
- `periodeaudit` - Periode audit (FK ke au_periodeaudit)
- `kodeunit` - Kode unit kerja (FK ke ms_unit)
- `tgllap` - Tanggal laporan
- `status` - Status laporan
- `t_ipaddress`, `t_updatetime`, `t_username` - Audit trail

### Tabel Relasi (5 Tabs)

#### 1. Tab: Daftar Hadir Audit

**Table**: `mutu.au_pelaksanaan`
**Primary Key**: `kodepelaksanaan`
**Foreign Key**: `kodelap`

**Columns**:

- `kodepelaksanaan` - Primary key
- `kodelap` - FK ke au_laporanaudit
- `urutan` - Nomor urut
- `uraian` - Nama peserta
- `kodeunit` - Unit kerja (FK ke ms_unit)
- `t_ipaddress`, `t_updatetime`, `t_username`

**File Legacy**: `data_aupelaksanaan.php`

#### 2. Tab: Perencanaan Audit

**Table**: `mutu.au_jadwalaudit`
**Primary Key**: `nojadwal` atau `kodejadwal`
**Foreign Key**: `kodelap`

**Columns**:

- `nojadwal` / `kodejadwal` - Primary key
- `kodelap` - FK ke au_laporanaudit
- `tanggal` - Tanggal jadwal
- `waktu` - Waktu pelaksanaan
- `kegiatan` - Kegiatan audit
- `auditor` - Auditor yang bertugas
- `auditee` - Auditee
- `t_ipaddress`, `t_updatetime`, `t_username`

**File Legacy**: `data_aujadwalaudit.php`, `list_aujadwalaudit.php`

#### 3. Tab: Checklist Audit

**Table**: `mutu.au_checklist`
**Primary Key**: `nochecklist`
**Foreign Key**: `kodelap`

**Columns**:

- `nochecklist` - Primary key
- `kodelap` - FK ke au_laporanaudit
- `klausul` - Klausul ISO
- `pertanyaan` - Pertanyaan checklist
- `jawaban` - Jawaban (C/NC/OFI)
- `keterangan` - Keterangan
- `t_ipaddress`, `t_updatetime`, `t_username`

**File Legacy**: `data_auchecklist.php`, `list_auchecklist.php`

#### 4. Tab: Temuan Positif

**Table**: `mutu.au_saranaudit`
**Primary Key**: `kodesaranaudit`
**Foreign Key**: `kodelap`

**Columns**:

- `kodesaranaudit` - Primary key
- `kodelap` - FK ke au_laporanaudit
- `saran` - Saran/temuan positif
- `keterangan` - Keterangan
- `t_ipaddress`, `t_updatetime`, `t_username`

**File Legacy**: `data_ausaranaudit.php`, `list_ausaranaudit.php`

#### 5. Tab: Temuan Audit

**Table**: `mutu.au_temuanaudit`
**Primary Key**: `notemuan`
**Foreign Key**: `kodelap`

**Columns**:

- `notemuan` - Primary key
- `kodelap` - FK ke au_laporanaudit
- `jenistemuan` - Jenis temuan (NC Major/Minor/OFI)
- `klausul` - Klausul yang dilanggar
- `t_ipaddress`, `t_updatetime`, `t_username`

**Tabel Terkait Temuan**:

- `mutu.au_uraian` - Uraian temuan
- `mutu.au_akarpenyebab` - Akar penyebab
- `mutu.au_tindakantemuan` - Tindakan untuk temuan
- `mutu.au_tindakanpenyebab` - Tindakan untuk penyebab
- `mutu.au_saranperbaikan` - Saran perbaikan
- `mutu.au_analispenyebab` - Analisis penyebab
- `mutu.au_akibat` - Akibat dari temuan
- `mutu.au_tindakankoreksi` - Tindakan koreksi

**File Legacy**: `data_autemuanaudit.php`, `list_autemuanaudit.php`

### Tabel Referensi

**Table**: `mutu.au_periodeaudit`

- Periode audit dengan status aktif (isaktif = 'Y')

**Table**: `mutu.au_auditortugas`

- Auditor yang bertugas (ketua tim dan anggota)

**Table**: `mutu.ms_unit`

- Master unit kerja

**View**: `mutu.v_pegawaimutu`

- View pegawai untuk dropdown

## Alur Kerja

### 1. Generate Kode Laporan

```
Format: YYYYS-KODEUNIT
Contoh: 20241-001 (Periode 2024 Semester 1, Unit 001)
```

### 2. Auto-Create Record

- Jika `kodelap` belum ada di `au_laporanaudit`, sistem akan membuat record baru secara otomatis saat menyimpan data pertama kali di salah satu tab

### 3. Validasi Periode Aktif

- Sebelum melakukan operasi CRUD, sistem akan memvalidasi bahwa periode audit dalam status aktif (`isaktif = 'Y'`)
- Jika periode tidak aktif, operasi akan ditolak

### 4. Foreign Key Relationship

- Setiap tab menggunakan `kodelap` sebagai foreign key untuk menghubungkan data
- Data di semua tab terkait dengan satu laporan audit

## Backend Implementation

### Models

1. **AuLaporanAudit** - Model induk laporan
2. **AuPelaksanaan** - Tab 1: Daftar hadir
3. **AuJadwalAudit** - Tab 2: Perencanaan
4. **AuChecklist** - Tab 3: Checklist
5. **AuSaranAudit** - Tab 4: Temuan positif
6. **AuTemuanAudit** - Tab 5: Temuan audit
7. **AuUraian**, **AuAkarPenyebab**, dll - Tabel detail temuan

### Repository Layer

- `AuLaporanAuditRepository` - CRUD laporan induk
- `AuPelaksanaanRepository` - CRUD daftar hadir
- `AuJadwalAuditRepository` - CRUD perencanaan
- `AuChecklistRepository` - CRUD checklist
- `AuSaranAuditRepository` - CRUD temuan positif
- `AuTemuanAuditRepository` - CRUD temuan audit

### Service Layer

- `AuLaporanAuditService` - Business logic laporan
- Handles:
  - Auto-generate kodelap
  - Auto-create record di au_laporanaudit
  - Validasi periode aktif
  - Audit trail fields

### Controller

**AuLaporanAuditController** - Main controller

- `index()` - List laporan dengan filter
- `show($kodelap)` - Detail laporan dengan semua tab
- `store()` - Create laporan baru
- `update($kodelap)` - Update laporan
- `destroy($kodelap)` - Delete laporan dan semua data terkait

**Tab Controllers**:

- `AuPelaksanaanController`
- `AuJadwalAuditController`
- `AuChecklistController`
- `AuSaranAuditController`
- `AuTemuanAuditController`

### Request Validation

- `StoreAuLaporanAuditRequest`
- `UpdateAuLaporanAuditRequest`
- `StoreAuPelaksanaanRequest`
- `StoreAuJadwalAuditRequest`
- `StoreAuChecklistRequest`
- `StoreAuSaranAuditRequest`
- `StoreAuTemuanAuditRequest`

### Resources

- `AuLaporanAuditResource` - Format response dengan semua relasi
- `AuPelaksanaanResource`
- `AuJadwalAuditResource`
- `AuChecklistResource`
- `AuSaranAuditResource`
- `AuTemuanAuditResource`

## Frontend Implementation

### Vue Components

#### Main Components

1. **AuLaporanAuditList.vue** - List laporan dengan filter

   - Filter: Periode audit, Unit kerja, Status
   - Search: Kode laporan
   - Actions: View, Edit, Delete

2. **AuLaporanAuditForm.vue** - Form dengan 5 tabs

   - Tab 1: Daftar Hadir Audit
   - Tab 2: Perencanaan Audit
   - Tab 3: Checklist Audit
   - Tab 4: Temuan Positif
   - Tab 5: Temuan Audit

3. **AuLaporanAuditDetail.vue** - Detail view (read-only)
   - Display semua data dari 5 tab
   - Export to PDF
   - Print functionality

#### Tab Components

1. **AuPelaksanaanTab.vue**

   - Form input: Nomor, Nama, Unit
   - Table list peserta
   - Add/Edit/Delete inline

2. **AuJadwalAuditTab.vue**

   - Form input: Tanggal, Waktu, Kegiatan, Auditor, Auditee
   - Table list jadwal
   - Add/Edit/Delete inline

3. **AuChecklistTab.vue**

   - Form input: Klausul, Pertanyaan, Jawaban, Keterangan
   - Table list checklist
   - Add/Edit/Delete inline

4. **AuSaranAuditTab.vue**

   - Form input: Saran, Keterangan
   - Table list saran
   - Add/Edit/Delete inline

5. **AuTemuanAuditTab.vue**
   - Form input: Jenis temuan, Klausul
   - Sub-forms untuk detail temuan
   - Table list temuan
   - Add/Edit/Delete inline

### Router Configuration

```javascript
{
  path: '/audit/laporan-audit',
  name: 'au-laporan-audit-list',
  component: () => import('@/views/audit/AuLaporanAuditList.vue'),
},
{
  path: '/audit/laporan-audit/create',
  name: 'au-laporan-audit-create',
  component: () => import('@/views/audit/AuLaporanAuditForm.vue'),
},
{
  path: '/audit/laporan-audit/:kodelap',
  name: 'au-laporan-audit-detail',
  component: () => import('@/views/audit/AuLaporanAuditDetail.vue'),
},
{
  path: '/audit/laporan-audit/:kodelap/edit',
  name: 'au-laporan-audit-edit',
  component: () => import('@/views/audit/AuLaporanAuditForm.vue'),
}
```

## API Endpoints

### Laporan Audit (Main)

```
GET    /api/au-laporan-audit              - List dengan filter
GET    /api/au-laporan-audit/{kodelap}    - Detail dengan semua tab
POST   /api/au-laporan-audit              - Create baru
PUT    /api/au-laporan-audit/{kodelap}    - Update
DELETE /api/au-laporan-audit/{kodelap}    - Delete
```

### Tab 1: Daftar Hadir

```
GET    /api/au-laporan-audit/{kodelap}/pelaksanaan
POST   /api/au-laporan-audit/{kodelap}/pelaksanaan
PUT    /api/au-pelaksanaan/{kodepelaksanaan}
DELETE /api/au-pelaksanaan/{kodepelaksanaan}
```

### Tab 2: Perencanaan

```
GET    /api/au-laporan-audit/{kodelap}/jadwal-audit
POST   /api/au-laporan-audit/{kodelap}/jadwal-audit
PUT    /api/au-jadwal-audit/{nojadwal}
DELETE /api/au-jadwal-audit/{nojadwal}
```

### Tab 3: Checklist

```
GET    /api/au-laporan-audit/{kodelap}/checklist
POST   /api/au-laporan-audit/{kodelap}/checklist
PUT    /api/au-checklist/{nochecklist}
DELETE /api/au-checklist/{nochecklist}
```

### Tab 4: Temuan Positif

```
GET    /api/au-laporan-audit/{kodelap}/saran-audit
POST   /api/au-laporan-audit/{kodelap}/saran-audit
PUT    /api/au-saran-audit/{kodesaranaudit}
DELETE /api/au-saran-audit/{kodesaranaudit}
```

### Tab 5: Temuan Audit

```
GET    /api/au-laporan-audit/{kodelap}/temuan-audit
POST   /api/au-laporan-audit/{kodelap}/temuan-audit
PUT    /api/au-temuan-audit/{notemuan}
DELETE /api/au-temuan-audit/{notemuan}
```

## Key Features

### 1. Auto-Generate Kode Laporan

- Format: `{periodeaudit}-{kodeunit}`
- Contoh: `20241-001`

### 2. Auto-Create Record

- Saat menyimpan data pertama kali di salah satu tab
- Sistem otomatis membuat record di `au_laporanaudit` jika belum ada

### 3. Validasi Periode Aktif

- Sebelum CRUD, cek `au_periodeaudit.isaktif = 'Y'`
- Jika tidak aktif, tampilkan error

### 4. Cascade Delete

- Saat delete laporan, semua data di 5 tab ikut terhapus

### 5. Audit Trail

- Semua operasi tercatat: username, IP, timestamp

## Form Behavior

### Tab 1: Daftar Hadir

- Input: Nomor urut (auto), Nama (text), Unit (dropdown)
- Validation: Nama required, Unit required
- Display: Table dengan kolom No, Nama, Unit, Actions

### Tab 2: Perencanaan

- Input: Tanggal, Waktu, Kegiatan, Auditor, Auditee
- Validation: Tanggal required, Kegiatan required
- Display: Table dengan kolom Tanggal, Waktu, Kegiatan, Auditor, Auditee, Actions

### Tab 3: Checklist

- Input: Klausul, Pertanyaan, Jawaban (radio: C/NC/OFI), Keterangan
- Validation: Klausul required, Pertanyaan required, Jawaban required
- Display: Table dengan kolom Klausul, Pertanyaan, Jawaban, Keterangan, Actions

### Tab 4: Temuan Positif

- Input: Saran (textarea), Keterangan (textarea)
- Validation: Saran required
- Display: Table dengan kolom No, Saran, Keterangan, Actions

### Tab 5: Temuan Audit

- Input: Jenis temuan (dropdown), Klausul, + sub-forms
- Sub-forms: Uraian, Akar Penyebab, Tindakan, Saran, Analisis, Akibat, Koreksi
- Validation: Jenis temuan required, Klausul required
- Display: Table dengan kolom No, Jenis, Klausul, Actions

## Files to Create

### Backend

- Models: 12 files
- Repositories: 6 files
- Services: 6 files
- Controllers: 6 files
- Requests: 12 files
- Resources: 6 files

### Frontend

- Main components: 3 files
- Tab components: 5 files
- Router: Update existing
- Sidebar: Update existing

### Total: ~50 files

## Implementation Priority

1. **Phase 1**: Models + Migrations
2. **Phase 2**: Repositories + Services
3. **Phase 3**: Controllers + Requests + Resources
4. **Phase 4**: Routes + API Testing
5. **Phase 5**: Frontend List + Form skeleton
6. **Phase 6**: Tab 1 (Daftar Hadir) - Simplest
7. **Phase 7**: Tab 2 (Perencanaan)
8. **Phase 8**: Tab 3 (Checklist)
9. **Phase 9**: Tab 4 (Temuan Positif)
10. **Phase 10**: Tab 5 (Temuan Audit) - Most complex

## Notes

- Implementasi ini cukup kompleks dengan 5 tab dan multiple tabel
- Gunakan Vue tabs component untuk UI
- Setiap tab bisa di-save independent
- Data validation di backend dan frontend
- Periode aktif harus dicek sebelum operasi CRUD
