# 📚 DOKUMENTASI LENGKAP - REFACTOR BORANG AKREDITASI

**Status:** ✅ Dokumentasi Selesai - Siap Eksekusi  
**Tanggal:** 29 December 2025  
**Total Durasi Implementasi:** 19-25 hari kerja

---

## 🎯 RINGKASAN EKSEKUTIF

Dokumentasi lengkap untuk refactor halaman pe
ngisianborang.php` menjadi sistem baru (Laravel + Vue) yang lebih dinamis, maintainable, dan scalable.

---

## 📋 DAFTAR ISI

1. [Ringkasan Eksekutif](#ringkasan-eksekutif)
2. [Analisis Sistem Lama vs Baru](#analisis-sistem-lama-vs-baru)
3. [Komponen yang Sudah Ada](#komponen-yang-sudah-ada)
4. [Komponen yang Perlu Dibuat](#komponen-yang-perlu-dibuat)
5. [Perencanaan Implementasi](#perencanaan-implementasi)
6. [Timeline & Milestone](#timeline--milestone)
7. [Database Schema](#database-schema)
8. [API Endpoints](#api-endpoints)
9. [Vue Component Structure](#vue-component-structure)
10. [Composables & Services](#composables--services)
11. [Testing Strategy](#testing-strategy)
12. [Performance Optimization](#performance-optimization)
13. [Security Considerations](#security-considerations)
14. [Deployment Plan](#deployment-plan)
15. [Troubleshooting Guide](#troubleshooting-guide)
16. [FAQ](#faq)

---

## 🎯 RINGKASAN EKSEKUTIF

### Tujuan Refactor

Mengubah halaman pengisian borang akreditasi dari sistem lama (PHP legacy dengan 50+ tabel) menjadi sistem baru (Laravel + Vue) yang lebih dinamis, maintainable, dan scalable.

### Scope

- ✅ Halaman list pengisian borang (sudah ada, perlu minor update)
- ⏳ Halaman form pengisian borang (belum ada, perlu dibuat)
- ⏳ Accordion menu struktur butir (belum ada, perlu dibuat)
- ⏳ Form input dinamis (belum ada, perlu dibuat)
- ⏳ Fitur copy/delete borang (API sudah ada, perlu UI)

### Benefit

| Aspek              | Sebelum         | Sesudah                 |
| ------------------ | --------------- | ----------------------- |
| Jumlah Tabel       | 50+ tabel       | 1 tabel (`borang_data`) |
| Maintenance        | Sulit           | Mudah                   |
| Scalability        | Rendah          | Tinggi                  |
| Waktu Tambah Edisi | Buat class baru | Insert database         |
| Fleksibilitas      | Rendah          | Tinggi                  |
| Performa Query     | 4 query         | 1 query                 |

### Timeline

- **Total Durasi:** 19-25 hari kerja
- **7 Phase:** Setup → Accordion → Form → Header → Integration → Advanced → Deployment
- **Milestone:** Setiap phase adalah milestone

---

## 📊 ANALISIS SISTEM LAMA VS BARU

### Sistem Lama (PHP Legacy)

**Struktur Database:**

- 50+ tabel terpisah: `pk_lam_1_detail`, `pk_lam_2_detail`, `pk_lam_3a_detail`, dll
- Setiap edisi borang punya tabel sendiri
- Metadata butir hardcoded di class PHP

**Alur Pengisian:**

```
1. User buka halaman data_pengisianborang.php
2. Query 4 kali untuk ambil struktur butir (level 1-4)
3. Filter butir berdasarkan role (hardcoded)
4. Render accordion menu di server-side
5. User klik butir → Load form via AJAX
6. Form input → Save ke tabel pk_lam_*_detail
```

**Kekurangan:**

- Banyak tabel (maintenance nightmare)
- Metadata hardcoded (tidak fleksibel)
- Query berulang (performa)
- Sulit tambah edisi baru
- Sulit tambah role baru

### Sistem Baru (Laravel + Vue)

**Struktur Database:**

- 2 tabel utama: `borang_mapping` + `borang_data`
- Metadata butir di database (dinamis)
- Struktur butir di `bp_butirbanpt` (sudah ada)

**Alur Pengisian:**

```
1. User buka halaman form (Vue component)
2. API fetch struktur butir (1 query dengan JOIN)
3. API fetch status pengisian (untuk badge)
4. Render accordion menu di client-side (Vue)
5. User klik butir → API fetch form detail
6. Form input → API save ke borang_data
```

**Keuntungan:**

- Sedikit tabel (mudah maintain)
- Metadata di database (fleksibel)
- Query optimal (1 query untuk struktur)
- Mudah tambah edisi (insert database)
- Mudah tambah role (insert database)

---

## ✅ KOMPONEN YANG SUDAH ADA

### Backend

#### Model

- ✅ `BorangMapping` - Metadata butir
- ✅ `BorangData` - Data hasil input
- ✅ `BpButirbanpt` - Struktur butir
- ✅ `PeriodeBANPT` - Info periode
- ✅ `BpBanpt` - Info edisi

#### Controller

- ✅ `BorangController` - 15+ endpoint

#### Routes

- ✅ `/api/borang/*` - Semua endpoint

#### Database

- ✅ `borang_mapping` - Metadata
- ✅ `borang_data` - Data input
- ✅ `bp_butirbanpt` - Struktur
- ✅ `bp_periodebanpt` - Periode
- ✅ `bp_banpt` - Edisi

### Frontend

#### Vue Component

- ✅ `BorangOldList.vue` - List pengisian

#### Routes

- ✅ Route ke list

---

## ⏳ KOMPONEN YANG PERLU DIBUAT

### Backend

#### Service

- `BorangStructureService` - Build struktur hierarki

#### Endpoint API

- `GET /api/borang/{kodebanpt}/structure` - Get struktur butir
- `GET /api/borang/{kodebanpt}/butir-by-role` - Get butir filtered by role (optional)

### Frontend

#### Vue Components

- `BorangOldForm.vue` - Main form
- `BorangHeader.vue` - Header info
- `BorangAccordion.vue` - Accordion menu
- `BorangFormDetail.vue` - Form input
- `BorangNavigation.vue` - Navigation
- `BorangStatusBadge.vue` - Status badge
- `ConfirmDialog.vue` - Confirm dialog
- `CopyBorangDialog.vue` - Copy dialog

#### Composables

- `useBorangForm.js` - Form logic
- `useBorangStructure.js` - Structure logic

---

## 📅 PERENCANAAN IMPLEMENTASI

### Phase 1: Setup & Struktur (2-3 hari)

**Tujuan:** Setup foundation untuk form component

**Tasks:**

1. Analisis struktur butir di database
2. Buat BorangStructureService
3. Buat endpoint API `/api/borang/{kodebanpt}/structure`
4. Buat Vue component BorangOldForm.vue
5. Setup routing ke form
6. Testing Phase 1

**Deliverable:**

- Endpoint API working
- Vue component dengan layout dasar
- Route working

### Phase 2: Accordion & Navigation (3-4 hari)

**Tujuan:** Implement accordion menu dan navigasi butir

**Tasks:**

1. Buat BorangAccordion.vue
2. Buat BorangStatusBadge.vue
3. Buat BorangNavigation.vue
4. Implement expand/collapse logic
5. Implement navigation logic
6. Fetch status pengisian
7. Integrate components
8. Testing Phase 2

**Deliverable:**

- Accordion expand/collapse working
- Status badge working
- Navigation working
- Keyboard shortcut working

### Phase 3: Form Input (4-5 hari)

**Tujuan:** Implement form input dinamis

**Tasks:**

1. Analisis tipe jawaban (TB/RB/IT/NA)
2. Buat BorangFormDetail.vue
3. Implement form rendering per tipejwbn
4. Implement data pulling
5. Implement form validation
6. Implement save logic
7. Implement delete logic
8. Implement error handling
9. Testing Phase 3

**Deliverable:**

- Form render sesuai tipejwbn
- Form save/delete working
- Error handling working
- Validation working

### Phase 4: Header & Info Borang (2-3 hari)

**Tujuan:** Implement header info borang

**Tasks:**

1. Buat BorangHeader.vue
2. Fetch info borang
3. Implement copy borang
4. Implement delete all
5. Implement konfirmasi dialog
6. Implement loading state
7. Integrate header component
8. Testing Phase 4

**Deliverable:**

- Header menampilkan info
- Copy/delete working
- Dialog working

### Phase 5: Integration & Testing (3-4 hari)

**Tujuan:** Integrate semua component dan testing

**Tasks:**

1. Integrate semua component
2. End-to-end testing
3. Performance testing
4. Browser compatibility testing
5. Mobile responsiveness testing
6. Accessibility testing
7. Bug fixing & optimization

**Deliverable:**

- Semua component terintegrasi
- End-to-end test passed
- Performance optimized
- Mobile responsive

### Phase 6: Advanced Features (2-3 hari) - Optional

**Tujuan:** Implement advanced features

**Tasks:**

1. Role-based filter butir
2. Validation & lock borang
3. Audit trail
4. Export data

**Deliverable:**

- Advanced features working

### Phase 7: Documentation & Deployment (2-3 hari)

**Tujuan:** Documentation dan deployment

**Tasks:**

1. Update API documentation
2. Update component documentation
3. Create user guide
4. Create developer guide
5. Deploy ke staging
6. Deploy ke production

**Deliverable:**

- Documentation complete
- Deployed to production

---

## 📊 DATABASE SCHEMA

### Tabel borang_mapping

```sql
CREATE TABLE mutu.borang_mapping (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kodebanpt VARCHAR(7) NOT NULL,
    nobutir VARCHAR(10) NOT NULL,
    tipejwbn VARCHAR(2) NOT NULL, -- TB/RB/IT/NA
    c1_label VARCHAR(255),
    c2_label VARCHAR(255),
    ... (c3_label - c20_label)
    source_query LONGTEXT,
    source_table VARCHAR(100),
    is_complex BOOLEAN DEFAULT FALSE,
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    db_connection VARCHAR(50),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    UNIQUE KEY unique_mapping (kodebanpt, nobutir),
    FOREIGN KEY (kodebanpt) REFERENCES bp_banpt(kodebanpt)
);
```

### Tabel borang_data

```sql
CREATE TABLE mutu.borang_data (
    id INT PRIMARY KEY AUTO_INCREMENT,
    periodebanpt VARCHAR(10) NOT NULL,
    kodeunit VARCHAR(10) NOT NULL,
    kodebanpt VARCHAR(7) NOT NULL,
    nobutir VARCHAR(10) NOT NULL,
    c1 LONGTEXT,
    c2 LONGTEXT,
    ... (c3 - c20)
    t_pulltime TIMESTAMP NULL,
    pulled_from VARCHAR(100),
    notes TEXT,
    created_by VARCHAR(100),
    updated_by VARCHAR(100),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    UNIQUE KEY unique_data (periodebanpt, kodeunit, kodebanpt, nobutir),
    FOREIGN KEY (periodebanpt) REFERENCES bp_periodebanpt(periodebanpt),
    FOREIGN KEY (kodebanpt) REFERENCES bp_banpt(kodebanpt)
);
```

### Tabel bp_butirbanpt (Existing)

```sql
-- Struktur butir dengan parent-child relationship
SELECT
    nobutir,
    kodebanpt,
    parentnobutir,
    level,
    butirbanpt,
    uraian,
    sumberdata,
    tipejwbn,
    ismenu,
    islampiran,
    keterangan,
    satuan,
    nourut
FROM mutu.bp_butirbanpt
WHERE kodebanpt = '3A'
ORDER BY nourut, nobutir;
```

---

## 🔌 API ENDPOINTS

### Existing Endpoints

```
GET    /api/borang/periode/list
GET    /api/borang/periode/{periodebanpt}/editions
GET    /api/borang/list-pengisian
GET    /api/borang/{periodebanpt}/{kodebanpt}/{kodeunit}/{nobutir}
POST   /api/borang/store
DELETE /api/borang/{periodebanpt}/{kodebanpt}/{kodeunit}/{nobutir}
GET    /api/borang/status/{periodebanpt}/{kodeunit}/{kodebanpt}
GET    /api/borang/next-butir/{kodebanpt}/{nobutir}
GET    /api/borang/prev-butir/{kodebanpt}/{nobutir}
POST   /api/borang/copy-from-previous-periode
POST   /api/borang/delete-all
```

### New Endpoints (Phase 1)

```
GET    /api/borang/{kodebanpt}/structure
Response:
{
    "success": true,
    "data": {
        "kodebanpt": "3A",
        "structure": [
            {
                "nobutir": "1",
                "level": 1,
                "butirbanpt": "Visi, Misi, Tujuan, dan Sasaran",
                "children": [...]
            }
        ]
    }
}

GET    /api/borang/{kodebanpt}/butir-by-role (optional)
Response:
{
    "success": true,
    "data": {
        "role": "WR1",
        "butir": ["5.a.1", "5.c.1", "5.c.2", "5"]
    }
}
```

---

## 🧩 VUE COMPONENT STRUCTURE

```
BorangOldForm.vue (Main)
├── BorangHeader.vue
│   ├── Info Periode, Edisi, Unit
│   ├── Tombol Copy
│   └── Tombol Delete All
├── CopyBorangDialog.vue
├── ConfirmDialog.vue
├── BorangAccordion.vue
│   ├── Level 1 (Parent)
│   ├── Level 2 (Child)
│   ├── Level 3 (Detail)
│   ├── Level 4 (Sub-detail)
│   └── BorangStatusBadge.vue
├── BorangFormDetail.vue
│   ├── Text Input (TB)
│   ├── Radio Button (RB)
│   ├── Input Table (IT)
│   └── No Answer (NA)
└── BorangNavigation.vue
    ├── Tombol Prev
    ├── Tombol Next
    └── Tombol Back
```

---

## 🔧 COMPOSABLES & SERVICES

### useBorangForm.js

```javascript
export function useBorangForm() {
  const fetchForm = async (periodebanpt, kodebanpt, kodeunit, nobutir) => {};
  const saveForm = async (data) => {};
  const deleteForm = async (nobutir) => {};
  const copyFromPreviousPeriode = async (fromPeriode, toPeriode) => {};
  const deleteAll = async () => {};

  return {
    fetchForm,
    saveForm,
    deleteForm,
    copyFromPreviousPeriode,
    deleteAll,
  };
}
```

### useBorangStructure.js

```javascript
export function useBorangStructure() {
  const fetchStructure = async (kodebanpt) => {};
  const buildHierarchy = (data) => {};
  const getStatusMap = async (periodebanpt, kodeunit, kodebanpt) => {};

  return {
    fetchStructure,
    buildHierarchy,
    getStatusMap,
  };
}
```

### BorangStructureService.php

```php
class BorangStructureService {
    public function buildHierarchy($flatData): array {}
    public function getByLevel($data, $level): array {}
    public function getChildren($data, $parentNobutir): array {}
    public function filterByRole($data, $role): array {}
}
```

---

## 🧪 TESTING STRATEGY

### Unit Testing

- Test service methods
- Test component logic
- Test composable functions
- Test API responses

### Integration Testing

- Test component integration
- Test API integration
- Test data flow
- Test error handling

### End-to-End Testing

- Test complete flow
- Test user interactions
- Test navigation
- Test data persistence

### Performance Testing

- Measure load time
- Measure render time
- Measure API response time
- Measure memory usage

### Browser Compatibility

- Chrome
- Firefox
- Safari
- Edge
- Mobile browsers

### Accessibility Testing

- Keyboard navigation
- Screen reader
- Color contrast
- Form labels
- Error messages

---

## ⚡ PERFORMANCE OPTIMIZATION

### Caching

- Cache struktur butir (jarang berubah)
- Cache mapping metadata
- Cache status pengisian
- Use HTTP caching headers

### Lazy Loading

- Load form detail saat butir diklik
- Load data pulled saat dibutuhkan
- Code splitting per component
- Lazy load component

### Query Optimization

- Use JOIN untuk struktur butir
- Use index pada foreign key
- Limit query result
- Pagination untuk data besar

### Frontend Optimization

- Minify & compress assets
- Code splitting
- Tree shaking
- Image optimization

---

## 🔒 SECURITY CONSIDERATIONS

### Authentication & Authorization

- Validate user role sebelum show butir
- Validate hak akses (insert/update/delete)
- Validate user ownership
- Use middleware untuk protection

### Data Validation

- Validate input data
- Sanitize user input
- Validate file upload
- Use form validation library

### Audit Trail

- Log semua aksi ke borang_sync_log
- Track user, timestamp, action
- Track data changes
- Implement audit log display

### Error Handling

- Catch exception
- Log error
- Return user-friendly message
- Don't expose sensitive info

---

## 🚀 DEPLOYMENT PLAN

### Pre-Deployment

- [ ] All tests passed
- [ ] Code review approved
- [ ] Documentation complete
- [ ] Performance acceptable
- [ ] Security audit passed

### Staging Deployment

- [ ] Create staging branch
- [ ] Run all tests
- [ ] Build assets
- [ ] Deploy to staging
- [ ] Smoke testing
- [ ] Performance testing
- [ ] User acceptance testing

### Production Deployment

- [ ] Create release branch
- [ ] Tag version
- [ ] Build assets
- [ ] Backup database
- [ ] Deploy to production
- [ ] Smoke testing
- [ ] Monitor errors
- [ ] Monitor performance

### Post-Deployment

- [ ] Setup monitoring
- [ ] Monitor errors
- [ ] Monitor performance
- [ ] Support users
- [ ] Collect feedback
- [ ] Plan improvements

---

## 🐛 TROUBLESHOOTING GUIDE

### API Error

```
1. Check endpoint URL
2. Check request parameters
3. Check response format
4. Check error message
5. Check server logs
6. Check database connection
```

### Component Error

```
1. Check console error
2. Check props
3. Check events
4. Check data binding
5. Check computed properties
6. Check lifecycle hooks
```

### Performance Issue

```
1. Check network tab
2. Check performance tab
3. Check memory usage
4. Check rendering time
5. Optimize query/component
6. Enable caching
```

### Mobile Issue

```
1. Check responsive design
2. Check touch events
3. Check viewport
4. Check CSS media queries
5. Test on real device
6. Check browser compatibility
```

---

## ❓ FAQ

### Q: Berapa lama implementasi?

A: 19-25 hari kerja (7 phase)

### Q: Apakah perlu migrate data?

A: Tidak, sistem baru support tabel lama untuk backward compatibility

### Q: Apakah perlu training user?

A: Ya, perlu user guide dan training session

### Q: Bagaimana jika ada bug di production?

A: Rollback ke versi sebelumnya, fix bug, test, deploy lagi

### Q: Apakah perlu downtime?

A: Tidak, bisa gradual migration

### Q: Bagaimana dengan data lama?

A: Data lama tetap ada, bisa di-copy ke sistem baru

### Q: Apakah perlu update API documentation?

A: Ya, update documentation setiap phase

### Q: Bagaimana monitoring performance?

A: Setup monitoring tools, track metrics, optimize

---

## 📞 SUPPORT & RESOURCES

### Documentation

- [REFACTOR_BORANG_PLAN.md](REFACTOR_BORANG_PLAN.md) - Master plan
- [PHASE_1_SETUP_STRUKTUR.md](PHASE_1_SETUP_STRUKTUR.md) - Phase 1
- [PHASE_2_ACCORDION_NAVIGATION.md](PHASE_2_ACCORDION_NAVIGATION.md) - Phase 2
- [PHASE_3_FORM_INPUT.md](PHASE_3_FORM_INPUT.md) - Phase 3
- [PHASE_4_HEADER_INFO.md](PHASE_4_HEADER_INFO.md) - Phase 4
- [PHASE_5_7_INTEGRATION_ADVANCED.md](PHASE_5_7_INTEGRATION_ADVANCED.md) - Phase 5-7

### Code References

- [BorangController](app/Http/Controllers/Api/BorangController.php)
- [BorangMapping Model](app/Models/BorangMapping.php)
- [BorangData Model](app/Models/BorangData.php)
- [BorangOldList.vue](resources/js/views/akreditasi_old/BorangOldList.vue)

### External Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Vue 3 Documentation](https://vuejs.org)
- [PHPUnit](https://phpunit.de)
- [Vitest](https://vitest.dev)

---

## ✅ FINAL CHECKLIST

Sebelum mulai eksekusi:

- [ ] Baca REFACTOR_BORANG_PLAN.md
- [ ] Pahami scope & benefit
- [ ] Pahami timeline & milestone
- [ ] Pahami risiko & mitigasi
- [ ] Setup development environment
- [ ] Clone repository
- [ ] Install dependencies
- [ ] Setup database
- [ ] Run existing tests
- [ ] Understand existing code
- [ ] Ready to start Phase 1

---

## 🎉 KESIMPULAN

Dokumentasi lengkap telah disiapkan untuk refactor halaman pengisian borang akreditasi. Sistem baru akan lebih dinamis, maintainable, dan scalable dibanding sistem lama.

**Ikuti phase demi phase, selesaikan semua acceptance criteria, dan jangan lupa testing!**

---

**Last Updated:** December 29, 2025  
**Status:** ✅ Dokumentasi Lengkap - Siap Eksekusi  
**Version:** 1.0
