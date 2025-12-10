# CRUD Penugasan Audit ISO

## Overview

Implementasi lengkap CRUD untuk Penugasan Audit ISO dengan struktur yang mirip dengan Penugasan Audit Internal namun menggunakan tabel `au_penugasaniso` dan `au_periodeauditiso`.

## Database Structure

### Table: mutu.au_penugasaniso

- **Primary Key**: `periodeauditiso` (varchar 7)
- **Foreign Key**: `periodeauditiso` → `mutu.au_periodeauditiso.periodeauditiso`

### Columns:

- `periodeauditiso` - Periode audit ISO (PK)
- `nosk` - Nomor SK (varchar 30)
- `perihal` - Perihal penugasan (varchar 255)
- `tglsktgs` - Tanggal SK tugas (date)
- `pemberitugas` - ID pemberi tugas (int4, FK ke pegawai)
- `namapemberitugas` - Nama pemberi tugas (varchar 100)
- `temaaudit` - Tema audit (varchar 100)
- `lingkup` - Lingkup audit (varchar 100)
- `tglawalrapat` - Tanggal awal rapat (date)
- `tglakhirrapat` - Tanggal akhir rapat (date)
- `fileskiso` - File SK ISO (varchar 100)
- `t_ipaddress` - IP address audit trail (varchar 30)
- `t_updatetime` - Update time audit trail (varchar 30)
- `t_username` - Username audit trail (varchar 30)

## Backend Implementation

### Models

1. **AuPenugasanIso** (`app/Models/AuPenugasanIso.php`)

   - Table: `mutu.au_penugasaniso`
   - Primary Key: `periodeauditiso`
   - Relationships:
     - `periodeAuditIso()` - belongsTo AuPeriodeAuditIso
     - `pemberiTugas()` - belongsTo Pegawai

2. **AuPeriodeAuditIso** (`app/Models/AuPeriodeAuditIso.php`)
   - Table: `mutu.au_periodeauditiso`
   - Primary Key: `periodeauditiso`
   - Relationships:
     - `penugasanIso()` - hasMany AuPenugasanIso

### Repository Layer

**AuPenugasanIsoRepository** (`app/Repositories/AuPenugasanIsoRepository.php`)

- `getAll($filters)` - Get all with filters (periodeauditiso, search)
- `findById($id)` - Get by ID with relationships
- `create($data)` - Create new record
- `update($id, $data)` - Update existing record
- `delete($id)` - Delete record
- `exists($periodeauditiso)` - Check if exists

### Service Layer

**AuPenugasanIsoService** (`app/Services/AuPenugasanIsoService.php`)

- Business logic layer
- Handles audit trail fields (t_username, t_ipaddress, t_updatetime)
- Methods:
  - `getAllPenugasan($filters)`
  - `getPenugasanById($id)`
  - `createPenugasan($data)`
  - `updatePenugasan($id, $data)`
  - `deletePenugasan($id)`

### Controller

**AuPenugasanIsoController** (`app/Http/Controllers/Api/AuPenugasanIsoController.php`)

- RESTful API endpoints
- Methods:
  - `index()` - GET /api/au-penugasan-iso
  - `show($id)` - GET /api/au-penugasan-iso/{id}
  - `store()` - POST /api/au-penugasan-iso
  - `update($id)` - PUT /api/au-penugasan-iso/{id}
  - `destroy($id)` - DELETE /api/au-penugasan-iso/{id}

### Request Validation

1. **StoreAuPenugasanIsoRequest** (`app/Http/Requests/StoreAuPenugasanIsoRequest.php`)

   - Validation for create operation
   - Required: periodeauditiso, pemberitugas
   - Date validation: tglakhirrapat must be after_or_equal tglawalrapat

2. **UpdateAuPenugasanIsoRequest** (`app/Http/Requests/UpdateAuPenugasanIsoRequest.php`)
   - Validation for update operation
   - Required: pemberitugas
   - Date validation: tglakhirrapat must be after_or_equal tglawalrapat

### Resource

**AuPenugasanIsoResource** (`app/Http/Resources/AuPenugasanIsoResource.php`)

- API response formatting
- Includes relationships: periode_audit_iso, pemberi_tugas
- Date formatting for tglsktgs, tglawalrapat, tglakhirrapat

### Routes

```php
// routes/api.php
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('au-penugasan-iso', App\Http\Controllers\Api\AuPenugasanIsoController::class);
});
```

## Frontend Implementation

### Vue Components

1. **AuPenugasanIsoList.vue** (`resources/js/views/audit/AuPenugasanIsoList.vue`)

   - List view with table
   - Features:
     - Filter by periode audit ISO
     - Search by nosk, perihal, tema
     - Actions: View, Edit, Delete
     - Delete confirmation modal

2. **AuPenugasanIsoForm.vue** (`resources/js/views/audit/AuPenugasanIsoForm.vue`)

   - Form for create and edit
   - Features:
     - Periode audit ISO dropdown (disabled on edit)
     - Pemberi tugas dropdown with auto-fill nama
     - Date validation (tglakhirrapat >= tglawalrapat)
     - All fields from database

3. **AuPenugasanIsoDetail.vue** (`resources/js/views/audit/AuPenugasanIsoDetail.vue`)
   - Detail view (read-only)
   - Features:
     - Display all fields
     - Show relationships (periode, pemberi tugas)
     - Audit trail information
     - Edit and Delete buttons
     - Delete confirmation modal

### Router Configuration

```javascript
// resources/js/router/index.js
{
  path: '/audit/penugasan-iso',
  name: 'au-penugasan-iso-list',
  component: () => import('@/views/audit/AuPenugasanIsoList.vue'),
  meta: { requiresAuth: true },
},
{
  path: '/audit/penugasan-iso/create',
  name: 'au-penugasan-iso-create',
  component: () => import('@/views/audit/AuPenugasanIsoForm.vue'),
  meta: { requiresAuth: true },
},
{
  path: '/audit/penugasan-iso/:id',
  name: 'au-penugasan-iso-detail',
  component: () => import('@/views/audit/AuPenugasanIsoDetail.vue'),
  meta: { requiresAuth: true },
},
{
  path: '/audit/penugasan-iso/:id/edit',
  name: 'au-penugasan-iso-edit',
  component: () => import('@/views/audit/AuPenugasanIsoForm.vue'),
  meta: { requiresAuth: true },
}
```

### Sidebar Menu

Added menu items in `resources/js/components/layout/Sidebar.vue`:

- Penugasan Audit Internal (existing)
- Penugasan Audit ISO (new)

## API Endpoints

### List Penugasan ISO

```
GET /api/au-penugasan-iso
Query Parameters:
  - periodeauditiso: Filter by periode
  - search: Search in nosk, perihal, temaaudit
Response: Array of penugasan with relationships
```

### Get Single Penugasan ISO

```
GET /api/au-penugasan-iso/{periodeauditiso}
Response: Single penugasan with relationships
```

### Create Penugasan ISO

```
POST /api/au-penugasan-iso
Body: {
  periodeauditiso: required|string|max:7
  nosk: nullable|string|max:30
  perihal: nullable|string|max:255
  tglsktgs: nullable|date
  pemberitugas: required|integer
  namapemberitugas: nullable|string|max:100
  temaaudit: nullable|string|max:100
  lingkup: nullable|string|max:100
  tglawalrapat: nullable|date
  tglakhirrapat: nullable|date|after_or_equal:tglawalrapat
  fileskiso: nullable|string|max:100
}
```

### Update Penugasan ISO

```
PUT /api/au-penugasan-iso/{periodeauditiso}
Body: Same as create (except periodeauditiso is not required)
```

### Delete Penugasan ISO

```
DELETE /api/au-penugasan-iso/{periodeauditiso}
```

## Key Differences from Penugasan Audit Internal

1. **Table Names**:

   - ISO: `au_penugasaniso`, `au_periodeauditiso`
   - Internal: `au_penugasan`, `au_periodeaudit`

2. **Primary Key**:

   - ISO: `periodeauditiso` (varchar 7)
   - Internal: `periodeaudit` (varchar 7)

3. **Additional Fields in ISO**:

   - `fileskiso` - File SK ISO specific field
   - `namapemberitugas` - Stored in database (not just from relationship)

4. **Field Names**:
   - ISO uses `tglsktgs` for SK date
   - ISO uses `tglawalrapat` and `tglakhirrapat` for meeting dates

## Files Created

### Backend

- `app/Models/AuPenugasanIso.php`
- `app/Models/AuPeriodeAuditIso.php`
- `app/Repositories/AuPenugasanIsoRepository.php`
- `app/Services/AuPenugasanIsoService.php`
- `app/Http/Controllers/Api/AuPenugasanIsoController.php`
- `app/Http/Requests/StoreAuPenugasanIsoRequest.php`
- `app/Http/Requests/UpdateAuPenugasanIsoRequest.php`
- `app/Http/Resources/AuPenugasanIsoResource.php`

### Frontend

- `resources/js/views/audit/AuPenugasanIsoList.vue`
- `resources/js/views/audit/AuPenugasanIsoForm.vue`
- `resources/js/views/audit/AuPenugasanIsoDetail.vue`

### Documentation

- `dev-doc/CRUD_PENUGASAN_ISO.md`

### Modified Files

- `routes/api.php` - Added API routes
- `resources/js/router/index.js` - Added frontend routes
- `resources/js/components/layout/Sidebar.vue` - Added menu items

## Testing

### Manual Testing Steps

1. Navigate to `/audit/penugasan-iso`
2. Click "Tambah Penugasan ISO"
3. Fill form with valid data
4. Submit and verify creation
5. View detail page
6. Edit record
7. Delete record with confirmation

### API Testing with cURL

```bash
# List
curl -X GET http://localhost/api/au-penugasan-iso \
  -H "Authorization: Bearer {token}"

# Create
curl -X POST http://localhost/api/au-penugasan-iso \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "periodeauditiso": "2024-01",
    "nosk": "SK/001/2024",
    "perihal": "Audit ISO 9001",
    "pemberitugas": 1,
    "temaaudit": "Quality Management"
  }'

# Update
curl -X PUT http://localhost/api/au-penugasan-iso/2024-01 \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "nosk": "SK/001/2024-REV",
    "pemberitugas": 1
  }'

# Delete
curl -X DELETE http://localhost/api/au-penugasan-iso/2024-01 \
  -H "Authorization: Bearer {token}"
```

## Notes

- Audit trail fields (t_username, t_ipaddress, t_updatetime) are automatically populated by the service layer
- Primary key `periodeauditiso` cannot be changed after creation
- Date validation ensures tglakhirrapat is not before tglawalrapat
- All relationships are eager loaded for better performance
- Search functionality uses case-insensitive ILIKE for PostgreSQL
