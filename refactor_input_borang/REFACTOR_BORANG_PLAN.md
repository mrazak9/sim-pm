# RENCANA REFACTOR HALAMAN PENGISIAN BORANG AKREDITASI

**Status:** Planning Phase  
**Tanggal:** December 2025  
**Versi:** 1.0

---

## 📋 DAFTAR ISI

1. [Executive Summary](#executive-summary)
2. [Analisis Sistem Lama vs Baru](#analisis-sistem-lama-vs-baru)
3. [Komponen yang Sudah Ada](#komponen-yang-sudah-ada)
4. [Komponen yang Perlu Dibuat](#komponen-yang-perlu-dibuat)
5. [Perencanaan Implementasi](#perencanaan-implementasi)
6. [Timeline & Milestone](#timeline--milestone)
7. [Risiko & Mitigasi](#risiko--mitigasi)
8. [Catatan Teknis](#catatan-teknis)

---

## Executive Summary

### Tujuan Refactor

Mengubah halaman pengisian borang akreditasi dari sistem lama (PHP legacy dengan 50+ tabel) menjadi sistem baru (Laravel + Vue) yang lebih dinamis, maintainable, dan scalable.

### Scope

- Halaman list pengisian borang (sudah ada, perlu minor update)
- Halaman form pengisian borang (belum ada, perlu dibuat)
- Accordion menu struktur butir (belum ada, perlu dibuat)
- Form input dinamis (belum ada, perlu dibuat)
- Fitur copy/delete borang (API sudah ada, perlu UI)

### Benefit

| Aspek              | Sebelum         | Sesudah                 |
| ------------------ | --------------- | ----------------------- |
| Jumlah Tabel       | 50+ tabel       | 1 tabel (`borang_data`) |
| Maintenance        | Sulit           | Mudah                   |
| Scalability        | Rendah          | Tinggi                  |
| Waktu Tambah Edisi | Buat class baru | Insert database         |
| Fleksibilitas      | Rendah          | Tinggi                  |

---

## Analisis Sistem Lama vs Baru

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

## Komponen yang Sudah Ada

### Backend

#### 1. Model

- ✅ `BorangMapping` - Metadata butir (label, tipe jawaban, query)
- ✅ `BorangData` - Data hasil input (c1-c20)
- ✅ `BpButirbanpt` - Struktur butir (level, parent, nourut)
- ✅ `PeriodeBANPT` - Info periode
- ✅ `BpBanpt` - Info edisi

#### 2. Controller

- ✅ `BorangController` - 15+ endpoint untuk CRUD borang

#### 3. Routes

- ✅ `/api/borang/*` - Semua endpoint API

#### 4. Database

- ✅ `borang_mapping` - Metadata butir
- ✅ `borang_data` - Data hasil input
- ✅ `bp_butirbanpt` - Struktur butir
- ✅ `bp_periodebanpt` - Info periode
- ✅ `bp_banpt` - Info edisi

### Frontend

#### 1. Vue Component

- ✅ `BorangOldList.vue` - List pengisian per unit

#### 2. Routes

- ✅ Route ke list pengisian

---

## Komponen yang Perlu Dibuat

### Backend

#### 1. Endpoint API Baru

- `GET /api/borang/{kodebanpt}/structure` - Get struktur butir (accordion)
- `GET /api/borang/{kodebanpt}/butir-by-role` - Get butir filtered by role (optional)

#### 2. Helper/Service

- `BorangStructureService` - Service untuk build struktur butir hierarki
- `BorangRoleFilterService` - Service untuk filter butir per role (optional)

### Frontend

#### 1. Vue Component Utama

- `BorangOldForm.vue` - Main form component (accordion + detail form)

#### 2. Vue Component Sub

- `BorangHeader.vue` - Header info borang
- `BorangAccordion.vue` - Accordion menu struktur butir
- `BorangFormDetail.vue` - Form input dinamis
- `BorangNavigation.vue` - Navigation buttons (prev/next/back)
- `BorangStatusBadge.vue` - Status badge (empty/partial/filled)

#### 3. Composables

- `useBorangForm.js` - Logic untuk form (fetch, save, delete)
- `useBorangStructure.js` - Logic untuk struktur butir

#### 4. Routes

- Route ke form pengisian borang

---

## Perencanaan Implementasi

### Phase 1: Setup & Struktur (2-3 hari)

**Tujuan:** Setup foundation untuk form component

**Tasks:**

1. ✅ Analisis sistem lama (sudah selesai)
2. ⏳ Buat endpoint API untuk struktur butir
3. ⏳ Buat service untuk build struktur hierarki
4. ⏳ Buat Vue component BorangOldForm.vue (skeleton)
5. ⏳ Setup routing ke form
6. ⏳ Test API endpoint

**Deliverable:**

- Endpoint API `/api/borang/{kodebanpt}/structure` working
- Vue component BorangOldForm.vue dengan layout dasar
- Route ke form working

**Acceptance Criteria:**

- API return struktur butir dengan format yang benar
- Component bisa di-render tanpa error
- Route bisa diakses dari list

---

### Phase 2: Accordion & Navigation (3-4 hari)

**Tujuan:** Implement accordion menu dan navigasi butir

**Tasks:**

1. ⏳ Buat component BorangAccordion.vue
2. ⏳ Implement expand/collapse logic
3. ⏳ Implement highlight selected butir
4. ⏳ Buat component BorangStatusBadge.vue
5. ⏳ Implement status badge (empty/partial/filled)
6. ⏳ Buat component BorangNavigation.vue
7. ⏳ Implement prev/next navigation
8. ⏳ Implement keyboard shortcut (arrow keys)
9. ⏳ Test accordion & navigation

**Deliverable:**

- Accordion menu bisa expand/collapse
- Status badge menampilkan status pengisian
- Navigation buttons working
- Keyboard shortcut working

**Acceptance Criteria:**

- User bisa expand/collapse accordion
- User bisa navigate dengan prev/next button
- User bisa navigate dengan arrow keys
- Status badge menampilkan status yang benar

---

### Phase 3: Form Input (4-5 hari)

**Tujuan:** Implement form input dinamis

**Tasks:**

1. ⏳ Buat component BorangFormDetail.vue
2. ⏳ Implement form rendering per tipejwbn:
   - TB (Text Box / Text Area)
   - RB (Radio Button)
   - IT (Input Table)
   - NA (No Answer)
3. ⏳ Implement data pulling dari source_query
4. ⏳ Implement form validation
5. ⏳ Implement save logic
6. ⏳ Implement delete logic
7. ⏳ Implement loading indicator
8. ⏳ Implement error handling
9. ⏳ Test form input

**Deliverable:**

- Form input bisa render sesuai tipejwbn
- Form bisa save data
- Form bisa delete data
- Error handling working

**Acceptance Criteria:**

- Form render dengan benar untuk setiap tipejwbn
- Data bisa disimpan ke database
- Data bisa dihapus dari database
- Error message ditampilkan dengan benar

---

### Phase 4: Header & Info Borang (2-3 hari)

**Tujuan:** Implement header info borang

**Tasks:**

1. ⏳ Buat component BorangHeader.vue
2. ⏳ Implement tampilkan info periode, edisi, unit
3. ⏳ Implement tombol copy borang
4. ⏳ Implement tombol delete all
5. ⏳ Implement konfirmasi dialog
6. ⏳ Test header & buttons

**Deliverable:**

- Header menampilkan info borang
- Tombol copy/delete working
- Konfirmasi dialog working

**Acceptance Criteria:**

- Header menampilkan info yang benar
- User bisa copy borang dari periode sebelumnya
- User bisa delete semua data borang
- Konfirmasi dialog muncul sebelum delete

---

### Phase 5: Integration & Testing (3-4 hari)

**Tujuan:** Integrate semua component dan testing

**Tasks:**

1. ⏳ Integrate semua component ke BorangOldForm.vue
2. ⏳ Test flow pengisian borang end-to-end
3. ⏳ Test error handling
4. ⏳ Test performance (caching, lazy loading)
5. ⏳ Test browser compatibility
6. ⏳ Test mobile responsiveness
7. ⏳ Fix bugs & optimize

**Deliverable:**

- Semua component terintegrasi
- End-to-end testing passed
- Performance optimized
- Mobile responsive

**Acceptance Criteria:**

- User bisa mengisi borang dari awal sampai akhir
- Semua fitur working dengan benar
- Tidak ada error di console
- Performance acceptable
- Mobile responsive

---

### Phase 6: Advanced Features (2-3 hari)

**Tujuan:** Implement advanced features

**Tasks:**

1. ⏳ Implement role-based filter butir (optional)
2. ⏳ Implement validation & lock borang (optional)
3. ⏳ Implement audit trail (optional)
4. ⏳ Implement export data (optional)
5. ⏳ Implement import data (optional)

**Deliverable:**

- Advanced features implemented
- Documentation updated

**Acceptance Criteria:**

- Advanced features working
- Documentation complete

---

### Phase 7: Documentation & Deployment (2-3 hari)

**Tujuan:** Documentation dan deployment

**Tasks:**

1. ⏳ Update API documentation
2. ⏳ Update component documentation
3. ⏳ Create user guide
4. ⏳ Create developer guide
5. ⏳ Deploy ke staging
6. ⏳ Deploy ke production

**Deliverable:**

- Documentation complete
- Deployed to production

**Acceptance Criteria:**

- Documentation complete
- Deployed successfully
- No issues in production

---

## Timeline & Milestone

### Estimasi Waktu

| Phase     | Durasi         | Start | End |
| --------- | -------------- | ----- | --- |
| Phase 1   | 2-3 hari       | -     | -   |
| Phase 2   | 3-4 hari       | -     | -   |
| Phase 3   | 4-5 hari       | -     | -   |
| Phase 4   | 2-3 hari       | -     | -   |
| Phase 5   | 3-4 hari       | -     | -   |
| Phase 6   | 2-3 hari       | -     | -   |
| Phase 7   | 2-3 hari       | -     | -   |
| **Total** | **19-25 hari** | -     | -   |

### Milestone

1. **Milestone 1 (Phase 1):** API & Component Setup
2. **Milestone 2 (Phase 2):** Accordion & Navigation
3. **Milestone 3 (Phase 3):** Form Input
4. **Milestone 4 (Phase 4):** Header & Info
5. **Milestone 5 (Phase 5):** Integration & Testing
6. **Milestone 6 (Phase 6):** Advanced Features
7. **Milestone 7 (Phase 7):** Documentation & Deployment

---

## Risiko & Mitigasi

### Risiko Teknis

| Risiko                   | Probabilitas | Impact | Mitigasi                           |
| ------------------------ | ------------ | ------ | ---------------------------------- |
| API response lambat      | Medium       | High   | Implement caching, optimize query  |
| Form validation kompleks | Medium       | Medium | Use form library (Vee-Validate)    |
| Data inconsistency       | Low          | High   | Implement transaction, validation  |
| Browser compatibility    | Low          | Medium | Test di berbagai browser           |
| Mobile responsiveness    | Medium       | Medium | Use responsive design, test mobile |

### Risiko Bisnis

| Risiko                      | Probabilitas | Impact | Mitigasi                               |
| --------------------------- | ------------ | ------ | -------------------------------------- |
| User tidak terbiasa UI baru | High         | Medium | Provide training, user guide           |
| Data migration error        | Low          | High   | Backup data, test migration            |
| Performance issue           | Medium       | High   | Load testing, optimization             |
| Backward compatibility      | Medium       | High   | Support sistem lama, gradual migration |

### Mitigasi Strategi

1. **Testing:** Unit test, integration test, end-to-end test
2. **Documentation:** API doc, component doc, user guide
3. **Monitoring:** Error tracking, performance monitoring
4. **Rollback Plan:** Backup data, version control
5. **User Training:** Documentation, tutorial, support

---

## Catatan Teknis

### Database Schema

#### Tabel yang Digunakan

**1. borang_mapping** (Metadata butir)

```sql
- id (PK)
- kodebanpt (FK)
- nobutir (FK)
- tipejwbn (TB/RB/IT/NA)
- c1_label - c20_label (Column labels)
- source_query (Query untuk tarik data)
- source_table (Tabel sumber data)
- is_complex (Boolean)
- description (Text)
- is_active (Boolean)
- db_connection (String)
- created_at, updated_at
```

**2. borang_data** (Data hasil input)

```sql
- id (PK)
- periodebanpt (FK)
- kodeunit (FK)
- kodebanpt (FK)
- nobutir (FK)
- c1 - c20 (Data columns)
- t_pulltime (Datetime)
- pulled_from (String)
- notes (Text)
- created_by, updated_by
- created_at, updated_at
```

**3. bp_butirbanpt** (Struktur butir)

```sql
- nobutir (PK)
- kodebanpt (PK)
- parentnobutir (FK)
- level (1-4)
- butirbanpt (String)
- uraian (Text)
- sumberdata (String)
- tipejwbn (String)
- ismenu (Boolean)
- islampiran (Boolean)
- keterangan (Text)
- satuan (String)
- nourut (Integer)
```

### API Endpoints

#### Existing Endpoints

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

#### New Endpoints (Phase 1)

```
GET    /api/borang/{kodebanpt}/structure
GET    /api/borang/{kodebanpt}/butir-by-role (optional)
```

### Vue Component Structure

```
BorangOldForm.vue (Main)
├── BorangHeader.vue
│   ├── Info Periode, Edisi, Unit
│   ├── Tombol Copy
│   └── Tombol Delete All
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

### Composables

**useBorangForm.js**

```javascript
-fetchForm(periodebanpt, kodebanpt, kodeunit, nobutir) -
  saveForm(data) -
  deleteForm(nobutir) -
  copyFromPreviousPeriode(fromPeriode, toPeriode) -
  deleteAll();
```

**useBorangStructure.js**

```javascript
-fetchStructure(kodebanpt) -
  buildHierarchy(data) -
  getStatusMap(periodebanpt, kodeunit, kodebanpt);
```

### Performance Optimization

1. **Caching:**

   - Cache struktur butir (jarang berubah)
   - Cache mapping metadata
   - Cache status pengisian

2. **Lazy Loading:**

   - Load form detail saat butir diklik
   - Load data pulled saat dibutuhkan

3. **Query Optimization:**

   - Use JOIN untuk struktur butir
   - Use index pada foreign key
   - Limit query result

4. **Frontend Optimization:**
   - Code splitting per component
   - Lazy load component
   - Minify & compress assets

### Security Considerations

1. **Authentication & Authorization:**

   - Validate user role sebelum show butir
   - Validate hak akses (insert/update/delete)
   - Validate user ownership

2. **Data Validation:**

   - Validate input data
   - Sanitize user input
   - Validate file upload

3. **Audit Trail:**

   - Log semua aksi ke borang_sync_log
   - Track user, timestamp, action
   - Track data changes

4. **Error Handling:**
   - Catch exception
   - Log error
   - Return user-friendly message

---

## Referensi

- [Analisis Sistem Lama](analis_pengisianborang.md)
- [BorangController](app/Http/Controllers/Api/BorangController.php)
- [BorangOldList.vue](resources/js/views/akreditasi_old/BorangOldList.vue)
- [BorangMapping Model](app/Models/BorangMapping.php)
- [BorangData Model](app/Models/BorangData.php)

---

**Dokumen ini akan di-update seiring dengan progress implementasi.**

**Last Updated:** December 2025  
**Status:** Planning Phase
