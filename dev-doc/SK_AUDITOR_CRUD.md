# CRUD SK Auditor Internal & ISO

## Overview

Fitur CRUD untuk mengelola data SK (Surat Keputusan) Pengangkatan Auditor Internal dan Auditor ISO.

## Database Tables

- `mutu.au_pengangkatan` - SK Auditor Internal
- `mutu.au_pengangkataniso` - SK Auditor ISO

## Files Created

### Backend (Laravel)

#### Models

- `app/Models/SkAuditorInternal.php`
- `app/Models/SkAuditorIso.php`

#### Controllers

- `app/Http/Controllers/Api/SkAuditorInternalController.php`
- `app/Http/Controllers/Api/SkAuditorIsoController.php`

#### Routes

Routes ditambahkan di `routes/api.php`:

- SK Auditor Internal: `/api/sk-auditor-internal`
- SK Auditor ISO: `/api/sk-auditor-iso`

### Frontend (Vue.js)

#### Composables

- `resources/js/composables/useSkAuditorInternalApi.js`
- `resources/js/composables/useSkAuditorIsoApi.js`

#### Views

- `resources/js/views/referensi/audit/SkAuditorInternalList.vue`
- `resources/js/views/referensi/audit/SkAuditorIsoList.vue`

#### Router

Routes ditambahkan di `resources/js/router/index.js`:

- SK Auditor Internal: `/referensi/audit/sk-auditor-internal`
- SK Auditor ISO: `/referensi/audit/sk-auditor-iso`

#### Sidebar Menu

Menu ditambahkan di `resources/js/components/layout/Sidebar.vue` pada section Referensi Audit

## API Endpoints

### SK Auditor Internal

- `GET /api/sk-auditor-internal` - List dengan pagination, search, dan filter status
- `GET /api/sk-auditor-internal/{id}` - Detail
- `POST /api/sk-auditor-internal` - Create
- `PUT /api/sk-auditor-internal/{id}` - Update
- `DELETE /api/sk-auditor-internal/{id}` - Delete
- `GET /api/sk-auditor-internal/active` - List data aktif
- `POST /api/sk-auditor-internal/{id}/toggle-status` - Toggle status aktif/non-aktif

### SK Auditor ISO

- `GET /api/sk-auditor-iso` - List dengan pagination, search, dan filter status
- `GET /api/sk-auditor-iso/{id}` - Detail
- `POST /api/sk-auditor-iso` - Create
- `PUT /api/sk-auditor-iso/{id}` - Update
- `DELETE /api/sk-auditor-iso/{id}` - Delete
- `GET /api/sk-auditor-iso/active` - List data aktif
- `POST /api/sk-auditor-iso/{id}/toggle-status` - Toggle status aktif/non-aktif

## Features

### SK Auditor Internal

- CRUD lengkap (Create, Read, Update, Delete)
- Pagination
- Search (kode, keterangan, no SK)
- Filter status (Aktif/Non-Aktif)
- Toggle status dengan satu klik
- Form validation
- Responsive design dengan dark mode support

### SK Auditor ISO

- CRUD lengkap (Create, Read, Update, Delete)
- Pagination
- Search (kode, keterangan, no SK)
- Filter status (Aktif/Non-Aktif)
- Toggle status dengan satu klik
- Form validation
- Responsive design dengan dark mode support

## Field Structure

### SK Auditor Internal (au_pengangkatan)

- `pengangkatan` (PK) - Kode SK (max 5 karakter)
- `keterangan` - Keterangan SK
- `nosk` - Nomor SK
- `tglsk` - Tanggal SK
- `isaktif` - Status (Y/T)
- `t_username` - User yang update
- `t_ipaddress` - IP Address
- `t_updatetime` - Waktu update

### SK Auditor ISO (au_pengangkataniso)

- `pengangkataniso` (PK) - Kode SK (max 5 karakter)
- `keterangan` - Keterangan SK
- `nosk` - Nomor SK
- `tglsk` - Tanggal SK
- `isaktif` - Status (Y/T)
- `t_username` - User yang update
- `t_ipaddress` - IP Address
- `t_updatetime` - Waktu update

## Usage

### Akses Menu

1. Login ke aplikasi
2. Buka sidebar menu
3. Navigasi ke: Referensi Audit > SK Auditor Internal atau SK Auditor ISO

### Tambah Data

1. Klik tombol "Tambah"
2. Isi form:
   - Kode (required, max 5 karakter, unique)
   - Keterangan (required)
   - No SK (optional)
   - Tanggal SK (required)
   - Status (required: Aktif/Non-Aktif)
3. Klik "Simpan"

### Edit Data

1. Klik icon edit (pensil) pada baris data
2. Ubah data yang diperlukan (kode tidak bisa diubah)
3. Klik "Simpan"

### Hapus Data

1. Klik icon hapus (trash) pada baris data
2. Konfirmasi penghapusan
3. Data akan dihapus

### Toggle Status

1. Klik badge status (Aktif/Non-Aktif) pada baris data
2. Status akan berubah otomatis

### Search & Filter

- Gunakan search box untuk mencari berdasarkan kode, keterangan, atau no SK
- Gunakan dropdown status untuk filter Aktif/Non-Aktif
- Gunakan dropdown per page untuk mengatur jumlah data per halaman

## Notes

- Primary key menggunakan string (kode), bukan auto-increment
- Kode tidak bisa diubah setelah data dibuat
- Semua perubahan data akan mencatat username, IP address, dan waktu update
- Database menggunakan koneksi 'legacy' (PostgreSQL)
- Search menggunakan ILIKE untuk case-insensitive search
