# CRUD Penugasan Audit - Documentation

## Overview

Modul untuk mengelola Penugasan Audit (au_penugasan) dengan fitur lengkap Create, Read, Update, Delete.

## Database Table

**Table**: `mutu.au_penugasan`
**Primary Key**: `periodeaudit` (varchar 7)
**Foreign Key**: `periodeaudit` → `mutu.au_periodeaudit`

## Features

### Backend (Laravel)

✅ Model: `AuPenugasan`
✅ Repository: `AuPenugasanRepository`
✅ Service: `AuPenugasanService`
✅ Controller: `AuPenugasanController`
✅ Request Validation: `StoreAuPenugasanRequest`, `UpdateAuPenugasanRequest`
✅ Resource: `AuPenugasanResource`
✅ File Upload: Support PDF, DOC, DOCX (max 5MB)

### Frontend (Vue)

✅ List Component: `AuPenugasanList.vue`
✅ Form Component: `AuPenugasanForm.vue`
✅ Detail Component: `AuPenugasanDetail.vue`
✅ Router: `/audit/penugasan`
✅ Sidebar Menu: Under "AUDIT" section

## API Endpoints

### List Penugasan

```
GET /api/au-penugasan
Query Params:
  - page: int (pagination)
  - per_page: int (default: 10)
  - search: string (search in nosk, perihal, temaaudit, namapemberitugas)
  - periodeaudit: string (filter by periode)
```

### Get Detail

```
GET /api/au-penugasan/{periodeaudit}
```

### Create Penugasan

```
POST /api/au-penugasan
Content-Type: multipart/form-data

Body:
  - periodeaudit: string (required, max 7)
  - nosk: string (max 30)
  - perihal: string (max 255)
  - tglsktgs: date
  - pemberitugas: integer (required)
  - namapemberitugas: string (max 100)
  - temaaudit: string (max 100)
  - lingkup: string (max 100)
  - tglawalrapat: date
  - tglakhirrapat: date
  - jadwalaudit: string (max 500)
  - filesk: file (pdf, doc, docx - max 5MB)
```

### Update Penugasan

```
PUT /api/au-penugasan/{periodeaudit}
Content-Type: multipart/form-data

Body: Same as Create (periodeaudit cannot be changed)
```

### Delete Penugasan

```
DELETE /api/au-penugasan/{periodeaudit}
```

## Fields Description

| Field            | Type         | Required | Description           |
| ---------------- | ------------ | -------- | --------------------- |
| periodeaudit     | varchar(7)   | Yes      | Periode audit (PK)    |
| nosk             | varchar(30)  | No       | Nomor Surat Keputusan |
| perihal          | varchar(255) | No       | Perihal SK            |
| tglsktgs         | date         | No       | Tanggal SK Tugas      |
| pemberitugas     | integer      | Yes      | ID Pemberi Tugas      |
| namapemberitugas | varchar(100) | No       | Nama Pemberi Tugas    |
| temaaudit        | varchar(100) | No       | Tema Audit            |
| lingkup          | varchar(100) | No       | Lingkup Audit         |
| tglawalrapat     | date         | No       | Tanggal Awal Rapat    |
| tglakhirrapat    | date         | No       | Tanggal Akhir Rapat   |
| jadwalaudit      | varchar(500) | No       | Jadwal Audit          |
| filesk           | varchar(100) | No       | Path File SK          |

## Usage

### Access Menu

1. Login to application
2. Navigate to sidebar
3. Click "AUDIT" menu group
4. Click "Penugasan Audit"

### Create New Penugasan

1. Click "Tambah" button
2. Fill required fields:
   - Periode Audit (dropdown)
   - Pemberi Tugas (ID)
3. Fill optional fields
4. Upload File SK (optional)
5. Click "Simpan"

### View Detail

1. Click eye icon (👁️) on list
2. View all information in modal
3. Download file SK if available
4. Click "Tutup" to close

### Edit Penugasan

1. Click edit icon (✏️) on list
2. Modify fields (periode cannot be changed)
3. Upload new file to replace old one
4. Click "Simpan"

### Delete Penugasan

1. Click delete icon (🗑️) on list
2. Confirm deletion
3. Data and file will be deleted

## File Upload

### Supported Formats

- PDF (.pdf)
- Microsoft Word (.doc, .docx)

### Max Size

- 5MB per file

### Storage Location

- Physical: `storage/app/public/audit/penugasan/`
- Public URL: `/storage/audit/penugasan/`

## Validation Rules

### Create

- periodeaudit: required, max 7 chars, unique
- pemberitugas: required, integer
- tglakhirrapat: must be >= tglawalrapat
- filesk: pdf/doc/docx, max 5MB

### Update

- Same as create
- periodeaudit: unique except current record

## Auto-Tracking Fields

System automatically fills:

- `t_username`: Current logged-in user
- `t_updatetime`: Current timestamp
- `t_ipaddress`: User's IP address

## Frontend Features

### List Page

- ✅ Search functionality (debounced)
- ✅ Filter by periode audit
- ✅ Pagination
- ✅ Responsive table
- ✅ Action buttons (view, edit, delete)

### Form Modal

- ✅ Create & Edit mode
- ✅ Client-side validation
- ✅ Server-side validation
- ✅ File upload with preview
- ✅ Dropdown periode from API
- ✅ Date pickers
- ✅ Responsive layout

### Detail Modal

- ✅ Organized sections with colors
- ✅ All field information
- ✅ File download link
- ✅ Duration calculation
- ✅ Tracking information
- ✅ Read-only mode

## Troubleshooting

### File Upload Failed

- Check file size (max 5MB)
- Check file format (pdf, doc, docx only)
- Check storage permissions
- Ensure storage link exists: `php artisan storage:link`

### Periode Not Found

- Ensure periode audit exists in `au_periodeaudit` table
- Check foreign key constraint

### Cannot Delete

- Check if periode is referenced in other tables
- Check foreign key constraints

### Validation Error

- Check required fields
- Ensure date format is correct (YYYY-MM-DD)
- Ensure tglakhirrapat >= tglawalrapat

## Testing Checklist

- [ ] Create new penugasan
- [ ] Upload file SK
- [ ] View detail
- [ ] Edit penugasan
- [ ] Replace file SK
- [ ] Delete penugasan
- [ ] Search functionality
- [ ] Filter by periode
- [ ] Pagination
- [ ] Responsive on mobile
- [ ] Dark mode

## Future Enhancements

1. Export to PDF/Excel
2. Print functionality
3. Bulk upload
4. Email notification
5. Approval workflow
6. History tracking
7. Advanced filters
8. Calendar view for jadwal
