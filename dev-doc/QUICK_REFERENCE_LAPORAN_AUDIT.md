# 🚀 Quick Reference - Laporan Audit Internal

## 📍 Menu Location

**Sidebar** → AUDIT → Laporan Audit Internal

## 🔗 Routes

### Frontend

```
/audit/laporan-audit           - List
/audit/laporan-audit/create    - Create
/audit/laporan-audit/:kodelap  - Detail
/audit/laporan-audit/:kodelap/edit - Edit
```

### Backend API

```
GET    /api/au-laporan-audit
POST   /api/au-laporan-audit
GET    /api/au-laporan-audit/{kodelap}
PUT    /api/au-laporan-audit/{kodelap}
DELETE /api/au-laporan-audit/{kodelap}
```

## 📊 Database Tables

### Main Table

- `mutu.au_laporanaudit` - Tabel induk (PK: kodelap)

### Tab Tables

1. `mutu.au_pelaksanaan` - Daftar Hadir (PK: kodepelaksanaan)
2. `mutu.au_jadwalaudit` - Perencanaan (PK: nojadwal)
3. `mutu.au_checklist` - Checklist (PK: nochecklist)
4. `mutu.au_saranaudit` - Temuan Positif (PK: kodesaranaudit)
5. `mutu.au_temuanaudit` - Temuan Audit (PK: notemuan)

### Reference Tables

- `mutu.au_periodeaudit` - Periode audit
- `mutu.ms_unit` - Unit kerja

## 🎯 Key Features

### Auto-Generate Kode Laporan

Format: `{periodeaudit}-{kodeunit}`
Example: `20241-001`

### Auto-Create Record

Saat pilih periode & unit, sistem otomatis create record di `au_laporanaudit`

### Validasi Periode Aktif

Semua CRUD operation cek `au_periodeaudit.isaktif = 'Y'`

### Audit Trail

Auto-fill: `t_username`, `t_ipaddress`, `t_updatetime`

## 📝 Tab Details

### Tab 1: Daftar Hadir

**Fields**: urutan, uraian (nama), kodeunit
**Endpoint**: `/api/au-laporan-audit/{kodelap}/pelaksanaan`

### Tab 2: Perencanaan

**Fields**: tanggal*, waktu, kegiatan*, auditor, auditee
**Endpoint**: `/api/au-laporan-audit/{kodelap}/jadwal-audit`

### Tab 3: Checklist

**Fields**: klausul*, pertanyaan*, jawaban\* (C/NC/OFI), keterangan
**Endpoint**: `/api/au-laporan-audit/{kodelap}/checklist`

### Tab 4: Temuan Positif

**Fields**: saran\*, keterangan
**Endpoint**: `/api/au-laporan-audit/{kodelap}/saran-audit`

### Tab 5: Temuan Audit

**Fields**: jenistemuan* (NC Major/Minor/OFI), klausul*, uraian
**Endpoint**: `/api/au-laporan-audit/{kodelap}/temuan-audit`

\*Required fields

## 🔧 Common Operations

### Create Laporan

```javascript
// 1. Pilih periode & unit
// 2. Sistem auto-generate kodelap
// 3. POST /api/au-laporan-audit
{
  periodeaudit: "20241",
  kodeunit: "001",
  tgllap: "2024-12-03",
  status: "draft"
}
```

### Add Data to Tab

```javascript
// POST /api/au-laporan-audit/{kodelap}/pelaksanaan
{
  urutan: 1,
  uraian: "John Doe",
  kodeunit: "001"
}
```

### Update Data

```javascript
// PUT /api/au-pelaksanaan/{kodepelaksanaan}
{
  uraian: "Jane Doe",
  kodeunit: "002"
}
```

### Delete Data

```javascript
// DELETE /api/au-pelaksanaan/{kodepelaksanaan}
```

## 🐛 Common Issues

### "Periode audit tidak aktif"

**Solution**: Pastikan periode audit memiliki `isaktif = 'Y'` di tabel `au_periodeaudit`

### "Validation Error"

**Solution**: Cek required fields dan format data sesuai validation rules

### "404 Not Found"

**Solution**: Pastikan kodelap/ID exists di database

## 📚 File Locations

### Backend

```
app/Models/AuLaporanAudit.php
app/Repositories/AuLaporanAuditRepository.php
app/Services/AuLaporanAuditService.php
app/Http/Controllers/Api/AuLaporanAuditController.php
app/Http/Requests/StoreAuLaporanAuditRequest.php
app/Http/Resources/AuLaporanAuditResource.php
```

### Frontend

```
resources/js/views/audit/AuLaporanAuditList.vue
resources/js/views/audit/AuLaporanAuditForm.vue
resources/js/views/audit/AuLaporanAuditDetail.vue
resources/js/views/audit/tabs/AuPelaksanaanTab.vue
resources/js/views/audit/tabs/AuJadwalAuditTab.vue
resources/js/views/audit/tabs/AuChecklistTab.vue
resources/js/views/audit/tabs/AuSaranAuditTab.vue
resources/js/views/audit/tabs/AuTemuanAuditTab.vue
```

## 🎨 UI Components

### Badges

- **Status**: draft (gray), final (green)
- **Jawaban**: C (green), NC (red), OFI (yellow)
- **Jenis Temuan**: NC Major (red), NC Minor (yellow), OFI (blue)

### Icons

- 👁️ View
- ✏️ Edit
- 🗑️ Delete
- ➕ Add

## 💡 Tips

1. **Always check periode aktif** before CRUD operations
2. **Use cascade delete** for temuan audit (auto-delete related records)
3. **Eager load relationships** for better performance
4. **Validate on both frontend and backend** for security
5. **Use SweetAlert2** for user-friendly notifications

## 📞 Support

For detailed documentation, see:

- `CRUD_LAPORAN_AUDIT_INTERNAL.md`
- `LAPORAN_AUDIT_FINAL_SUMMARY.md`
