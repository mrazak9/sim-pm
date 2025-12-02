# Usulan Dokumen Integration

## Overview

Fitur Usulan Dokumen Internal dan Eksternal menggunakan data dari tabel legacy di SQL Server.

## Legacy Tables

### 1. `mutu.iso_usulan` (Main Table)

| Column         | Type          | Description                  |
| -------------- | ------------- | ---------------------------- |
| idusulan       | integer       | Primary key (auto-increment) |
| nodoc          | varchar(50)   | Nomor dokumen                |
| kodeunit       | varchar(10)   | Unit pengusul                |
| namapemohon    | varchar(80)   | Nama pemohon                 |
| tglusulan      | date          | Tanggal usulan               |
| kodejnsdoc     | varchar(5)    | FK ke iso_jenisdoc           |
| namadoc        | varchar(100)  | Nama dokumen                 |
| norevisi       | integer       | Nomor revisi                 |
| jnsperubahan   | varchar(2)    | B=Baru, R=Revisi, H=Hapus    |
| kodeunittujuan | varchar(10)   | Unit tujuan                  |
| uraian         | varchar(1000) | Uraian perubahan             |
| issetujumr     | char(1)       | 1=Approved, 2=Rejected       |
| tglsetujumr    | date          | Tanggal approval MR          |
| namamr         | varchar(100)  | Nama MR                      |
| catatanmr      | varchar(1000) | Catatan MR                   |
| ishapus        | integer       | 0=Active, 1=Deleted          |

### 2. `mutu.iso_jenisdoc` (Document Types)

| Column      | Type         | Description             |
| ----------- | ------------ | ----------------------- |
| kodejnsdoc  | varchar(5)   | Primary key             |
| jnsdoc      | varchar(100) | Nama jenis dokumen      |
| tipedoc     | char(1)      | I=Internal, E=Eksternal |
| isaktif     | char(1)      | Y=Active                |
| formatnodoc | varchar(50)  | Format nomor dokumen    |

### 3. `mutu.iso_dokumenusulan` (Uploaded Files)

| Column          | Type         | Description      |
| --------------- | ------------ | ---------------- |
| nodokumen       | integer      | Sequence number  |
| idusulan        | integer      | FK ke iso_usulan |
| filedokumenusul | varchar(100) | File path        |

## Jenis Dokumen

### Internal (tipedoc = 'I')

- KM - Kebijakan Mutu
- STD - Standar Mutu
- MNL - Manual Mutu
- FRM - Formulir Mutu
- SOP - Prosedur Kerja
- SK - Surat Keputusan Rektor

### Eksternal (tipedoc = 'E')

- PER - PERMEN
- BAN - BAN-PT

## API Endpoints

### Usulan Dokumen

- `GET /api/usulan-dokumen` - List with filters (tipe, kodejnsdoc, status, search)
- `GET /api/usulan-dokumen/{id}` - Get single
- `POST /api/usulan-dokumen` - Create new
- `PUT /api/usulan-dokumen/{id}` - Update
- `DELETE /api/usulan-dokumen/{id}` - Soft delete (ishapus=1)
- `GET /api/usulan-dokumen/jenis-dokumen` - Get jenis dokumen dropdown
- `GET /api/usulan-dokumen/statistics` - Get statistics
- `POST /api/usulan-dokumen/{id}/approve` - Approve by MR
- `POST /api/usulan-dokumen/{id}/reject` - Reject by MR

### Query Parameters

- `tipe` - I (Internal) or E (Eksternal)
- `kodejnsdoc` - Filter by jenis dokumen
- `status` - pending, approved, rejected
- `jnsperubahan` - B, R, H
- `kodeunit` - Filter by unit
- `search` - Search nodoc, namadoc, namapemohon

## Frontend Routes

### Internal Documents

- `/dokumen/usulan-internal` - List
- `/dokumen/usulan-internal/create` - Create form (surat pengajuan style)
- `/dokumen/usulan-internal/:id/edit` - Edit form

### External Documents

- `/dokumen/usulan-eksternal` - List
- `/dokumen/usulan-eksternal/create` - Create form
- `/dokumen/usulan-eksternal/:id/edit` - Edit form

## Form Internal (Surat Pengajuan Style)

Form dokumen internal dibuat menyerupai surat pengajuan resmi dengan:

1. Kop surat universitas
2. Judul "PERMINTAAN PERUBAHAN DOKUMEN"
3. Section PENGAJUAN (Unit, Tanggal, Pemohon, Jenis Perubahan, Jenis Dokumen)
4. Section DOKUMEN (Unit Tujuan, No. Dokumen, Nama Dokumen, No. Revisi, Uraian, Upload)
5. Section TANDA TANGAN (Diajukan Oleh, Diperiksa Oleh dengan status approval)

## Files Created

### Backend

- `app/Models/JenisDokumen.php`
- `app/Models/UsulanDokumen.php`
- `app/Models/DokumenUsulan.php`
- `app/Http/Controllers/Api/UsulanDokumenController.php`

### Frontend

- `resources/js/composables/useUsulanDokumenApi.js`
- `resources/js/views/dokumen/UsulanDokumenInternalList.vue`
- `resources/js/views/dokumen/UsulanDokumenInternalForm.vue`
- `resources/js/views/dokumen/UsulanDokumenEksternalList.vue`
- `resources/js/views/dokumen/UsulanDokumenEksternalForm.vue`

### Routes

- Added to `routes/api.php`
- Added to `resources/js/router/index.js`

## Status Flow

1. **Pending** - Usulan baru dibuat
2. **Approved** - Disetujui oleh MR (issetujumr = '1')
3. **Rejected** - Ditolak oleh MR (issetujumr = '2')

## Notes

- Soft delete menggunakan field `ishapus` (0=active, 1=deleted)
- File upload disimpan di `storage/app/public/usulan-dokumen/{idusulan}/`
- Audit trail menggunakan t_username, t_ipaddress, t_updatetime
