# Tahun Akademik Legacy Integration

## Overview

Tahun Akademik sekarang menggunakan data dari tabel legacy `mutu.qu_periodeakad` di SQL Server.

## Legacy Table Structure

### Table: `mutu.qu_periodeakad`

| Column       | Type         | Description                |
| ------------ | ------------ | -------------------------- |
| idperiode    | varchar(5)   | Primary key, format: YYYYS |
| namaperiode  | varchar(100) | Nama periode lengkap       |
| t_username   | varchar(30)  | User yang update           |
| t_ipaddress  | varchar(30)  | IP address                 |
| t_updatetime | varchar(30)  | Waktu update               |

### Format idperiode

- Format: `YYYYS` (5 karakter)
- YYYY = Tahun (4 digit)
- S = Semester code:
  - `1` = Gasal
  - `2` = Genap
  - `3` = Pendek

### Contoh Data

| idperiode | namaperiode                |
| --------- | -------------------------- |
| 20241     | Periode Gasal 2024 - 2025  |
| 20242     | Periode Genap 2024 - 2025  |
| 20243     | Periode Pendek 2024 - 2025 |

## Field Mapping

| Frontend Field  | Legacy Field | Notes                               |
| --------------- | ------------ | ----------------------------------- |
| id              | idperiode    | Primary key                         |
| kode_tahun      | idperiode    | Same as id                          |
| nama_tahun      | namaperiode  | Full period name                    |
| semester        | -            | Derived from last char of idperiode |
| semester_code   | -            | Last char of idperiode (1/2/3)      |
| tahun           | -            | First 4 chars of idperiode          |
| tanggal_mulai   | -            | Not available in legacy             |
| tanggal_selesai | -            | Not available in legacy             |
| is_active       | -            | Always true (not in legacy)         |

## Model Configuration

```php
class TahunAkademik extends Model
{
    protected $connection = 'legacy';
    protected $table = 'mutu.qu_periodeakad';
    protected $primaryKey = 'idperiode';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}
```

## Accessors

Model menyediakan accessor untuk kompatibilitas dengan frontend:

- `getIdAttribute()` - Returns idperiode
- `getKodeTahunAttribute()` - Returns idperiode
- `getNamaTahunAttribute()` - Returns namaperiode
- `getSemesterAttribute()` - Derives semester name from idperiode
- `getSemesterCodeAttribute()` - Returns last char of idperiode
- `getTahunAttribute()` - Returns first 4 chars of idperiode
- `getIsActiveAttribute()` - Always returns true

## API Endpoints

All existing endpoints remain the same:

- `GET /api/tahun-akademik` - List with pagination
- `GET /api/tahun-akademik/{id}` - Get single
- `POST /api/tahun-akademik` - Create new
- `PUT /api/tahun-akademik/{id}` - Update
- `DELETE /api/tahun-akademik/{id}` - Delete
- `GET /api/tahun-akademik/active` - Get all (legacy has no is_active)
- `GET /api/tahun-akademik/current` - Get current period (approximate)
- `GET /api/tahun-akademik/statistics` - Get statistics

## Limitations

1. **No Date Fields**: Legacy table doesn't have tanggal_mulai/tanggal_selesai
2. **No is_active**: All records are considered active
3. **Current Period**: Determined approximately based on current date and month
4. **Primary Key**: Cannot be changed after creation (idperiode)

## Files Modified

1. `app/Models/TahunAkademik.php` - Updated for legacy connection
2. `app/Repositories/TahunAkademikRepository.php` - Updated queries
3. `app/Services/TahunAkademikService.php` - Simplified for legacy
4. `app/Http/Resources/MasterData/TahunAkademikResource.php` - Updated mapping
5. `app/Http/Requests/MasterData/StoreTahunAkademikRequest.php` - Simplified validation
6. `app/Http/Requests/MasterData/UpdateTahunAkademikRequest.php` - Simplified validation
7. `resources/js/views/master-data/TahunAkademikList.vue` - Updated UI
8. `resources/js/views/master-data/TahunAkademikForm.vue` - Simplified form
