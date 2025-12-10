# Badan Sertifikasi Audit ISO - Integration Documentation

## Overview

Modul CRUD untuk mengelola data Badan Sertifikasi Audit ISO yang terintegrasi dengan tabel legacy `mutu.ms_biroiso`.

## Database Schema

**Tabel**: `mutu.ms_biroiso` (Legacy PostgreSQL)

| Kolom        | Tipe         | Keterangan                           |
| ------------ | ------------ | ------------------------------------ |
| kodebiroiso  | varchar(10)  | Primary Key - Kode badan sertifikasi |
| namabiroiso  | varchar(100) | Nama badan sertifikasi               |
| alamat       | varchar(255) | Alamat lengkap                       |
| kota         | varchar(50)  | Kota                                 |
| negara       | varchar(50)  | Negara                               |
| telp         | varchar(20)  | Nomor telepon                        |
| email        | varchar(100) | Email                                |
| t_username   | varchar(50)  | User yang melakukan perubahan        |
| t_ipaddress  | varchar(50)  | IP address                           |
| t_updatetime | timestamp    | Waktu update terakhir                |

## File Structure

### Backend

- **Model**: `app/Models/BadanSertifikasiIso.php`
- **Controller**: `app/Http/Controllers/Api/BadanSertifikasiIsoController.php`
- **Routes**: Terdaftar di `routes/api.php`

### Frontend

- **View**: `resources/js/views/referensi/audit/BadanSertifikasiIsoList.vue`
- **Composable**: `resources/js/composables/useBadanSertifikasiIsoApi.js`
- **Router**: Terdaftar di `resources/js/router/index.js`
- **Menu**: Ditambahkan di `resources/js/components/layout/Sidebar.vue`

## API Endpoints

### Base URL: `/api/badan-sertifikasi-iso`

| Method | Endpoint                            | Deskripsi                       |
| ------ | ----------------------------------- | ------------------------------- |
| GET    | `/api/badan-sertifikasi-iso`        | List dengan pagination & search |
| GET    | `/api/badan-sertifikasi-iso/active` | List semua data aktif           |
| GET    | `/api/badan-sertifikasi-iso/{id}`   | Detail berdasarkan kode         |
| POST   | `/api/badan-sertifikasi-iso`        | Tambah data baru                |
| PUT    | `/api/badan-sertifikasi-iso/{id}`   | Update data                     |
| DELETE | `/api/badan-sertifikasi-iso/{id}`   | Hapus data                      |

## Features

### 1. List & Search

- Pagination (10, 15, 25, 50 per halaman)
- Search: kode, nama, kota, negara
- Sort by nama (ascending)

### 2. Form Input

- Kode Badan (required, max 10 karakter, unique)
- Nama Badan (required, max 100 karakter)
- Alamat (optional, max 255 karakter)
- Kota (optional, max 50 karakter)
- Negara (optional, max 50 karakter)
- Telepon (optional, max 20 karakter)
- Email (optional, valid email, max 100 karakter)

### 3. Validasi

- Kode tidak boleh duplikat
- Email harus format valid
- Kode tidak bisa diubah setelah dibuat

### 4. Audit Trail

- Otomatis mencatat username, IP address, dan timestamp

## Menu Location

**Sidebar** → **REFERENSI** → **Badan Sertifikasi Audit ISO**

## Route Frontend

`/referensi/audit/badan-sertifikasi-iso`

## Usage Example

### Contoh Data

```json
{
  "kodebiroiso": "TUV",
  "namabiroiso": "TÜV Rheinland",
  "alamat": "Jl. Sudirman No. 123",
  "kota": "Jakarta",
  "negara": "Indonesia",
  "telp": "021-12345678",
  "email": "info@tuv.com"
}
```

## Integration Notes

- Menggunakan koneksi database `legacy` (PostgreSQL)
- Primary key adalah `kodebiroiso` (string)
- Tidak menggunakan timestamps Laravel (timestamps = false)
- Case-insensitive search menggunakan ILIKE (PostgreSQL)

## Testing

1. Akses menu: Sidebar → REFERENSI → Badan Sertifikasi Audit ISO
2. Test CRUD operations:
   - Create: Tambah badan sertifikasi baru
   - Read: List dan detail
   - Update: Edit data existing
   - Delete: Hapus data
3. Test search functionality
4. Test pagination

## Related Modules

- Badan Sertifikasi Audit Internal (`mutu.ms_badansertifikasi`)
- Audit Plans
- Audit Schedules

## Status

✅ Completed - Ready for testing

## Sample Data Seeder

Untuk testing, jalankan seeder untuk menambahkan data sample:

```bash
php artisan db:seed --class=BadanSertifikasiIsoSeeder
```

Seeder akan menambahkan 5 badan sertifikasi ISO:

- TÜV Rheinland
- SGS Indonesia
- British Standards Institution
- Lloyd's Register Quality Assurance
- DNV GL Business Assurance

## Troubleshooting

### Response Blank / Empty

Jika API mengembalikan response kosong:

1. **Pastikan sudah login** - Endpoint memerlukan autentikasi (`auth:sanctum`)
2. **Cek data di database** - Jalankan seeder jika tabel masih kosong
3. **Cek log error** - Lihat `storage/logs/laravel.log`

### 401 Unauthenticated

- Login terlebih dahulu melalui aplikasi
- Token Sanctum akan otomatis di-handle oleh frontend

### Connection Error

- Pastikan koneksi database `legacy` sudah dikonfigurasi dengan benar di `.env`
- Test koneksi: `php artisan db:monitor`
