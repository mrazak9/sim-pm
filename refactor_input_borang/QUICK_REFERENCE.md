# QUICK REFERENCE - REFACTOR BORANG

**Panduan cepat untuk eksekusi refactor borang akreditasi**

---

## 📚 DOKUMENTASI

| File                                  | Deskripsi                | Durasi    |
| ------------------------------------- | ------------------------ | --------- |
| **REFACTOR_BORANG_PLAN.md**           | Master plan lengkap      | -         |
| **PHASE_1_SETUP_STRUKTUR.md**         | Setup & struktur         | 2-3 hari  |
| **PHASE_2_ACCORDION_NAVIGATION.md**   | Accordion & navigasi     | 3-4 hari  |
| **PHASE_3_FORM_INPUT.md**             | Form input dinamis       | 4-5 hari  |
| **PHASE_4_HEADER_INFO.md**            | Header & info borang     | 2-3 hari  |
| **PHASE_5_7_INTEGRATION_ADVANCED.md** | Integration & deployment | 7-10 hari |
| **EXECUTION_SUMMARY.md**              | Ringkasan eksekusi       | -         |
| **QUICK_REFERENCE.md**                | File ini                 | -         |

---

## 🎯 TUJUAN REFACTOR

**Dari:** 50+ tabel terpisah, metadata hardcoded, query berulang  
**Ke:** 1 tabel data, metadata di database, query optimal

**Benefit:**

- Maintenance lebih mudah
- Scalability lebih tinggi
- Fleksibilitas lebih besar
- Performa lebih baik

---

## 📊 TIMELINE

```
Phase 1: Setup & Struktur           (2-3 hari)
Phase 2: Accordion & Navigation     (3-4 hari)
Phase 3: Form Input                 (4-5 hari)
Phase 4: Header & Info              (2-3 hari)
Phase 5: Integration & Testing      (3-4 hari)
Phase 6: Advanced Features          (2-3 hari) - Optional
Phase 7: Documentation & Deployment (2-3 hari)
─────────────────────────────────────────────
Total: 19-25 hari kerja
```

---

## 🚀 MULAI SEKARANG

### Step 1: Baca Master Plan

```
Buka: REFACTOR_BORANG_PLAN.md
Pahami: Scope, benefit, timeline, risiko
Waktu: 30 menit
```

### Step 2: Mulai Phase 1

```
Buka: PHASE_1_SETUP_STRUKTUR.md
Ikuti: Task 1.1 → 1.2 → 1.3 → 1.4 → 1.5 → 1.6
Waktu: 2-3 hari
```

### Step 3: Lanjut Phase 2-7

```
Ikuti pola yang sama untuk setiap phase
Selesaikan semua acceptance criteria
```

---

## 📁 KOMPONEN YANG PERLU DIBUAT

### Backend

- [ ] `app/Services/BorangStructureService.php`
- [ ] Update `app/Http/Controllers/Api/BorangController.php`

### Frontend Components

- [ ] `BorangOldForm.vue` (Main)
- [ ] `BorangHeader.vue`
- [ ] `BorangAccordion.vue`
- [ ] `BorangFormDetail.vue`
- [ ] `BorangNavigation.vue`
- [ ] `BorangStatusBadge.vue`
- [ ] `ConfirmDialog.vue`
- [ ] `CopyBorangDialog.vue`

### Composables

- [ ] `useBorangForm.js`
- [ ] `useBorangStructure.js`

### Documentation

- [ ] `docs/COMPONENTS.md`
- [ ] `docs/USER_GUIDE.md`
- [ ] `docs/DEVELOPER_GUIDE.md`

---

## 🔑 KEY ENDPOINTS

### Existing (Sudah Ada)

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

### New (Perlu Dibuat - Phase 1)

```
GET    /api/borang/{kodebanpt}/structure
GET    /api/borang/{kodebanpt}/butir-by-role (optional)
```

---

## 🧩 COMPONENT HIERARCHY

```
BorangOldForm (Main)
├── BorangHeader
│   ├── Info Periode, Edisi, Unit
│   ├── Tombol Copy
│   └── Tombol Delete All
├── CopyBorangDialog
├── ConfirmDialog
├── BorangAccordion
│   ├── Level 1 (Parent)
│   ├── Level 2 (Child)
│   ├── Level 3 (Detail)
│   ├── Level 4 (Sub-detail)
│   └── BorangStatusBadge
├── BorangFormDetail
│   ├── Text Input (TB)
│   ├── Radio Button (RB)
│   ├── Input Table (IT)
│   └── No Answer (NA)
└── BorangNavigation
    ├── Tombol Prev
    ├── Tombol Next
    └── Tombol Back
```

---

## 📋 ACCEPTANCE CRITERIA PER PHASE

### Phase 1

- ✅ API endpoint `/api/borang/{kodebanpt}/structure` working
- ✅ Vue component BorangOldForm.vue dengan layout dasar
- ✅ Route ke form working
- ✅ API return struktur dengan format benar
- ✅ Component render tanpa error

### Phase 2

- ✅ Accordion expand/collapse working
- ✅ Status badge menampilkan status pengisian
- ✅ Navigation buttons working
- ✅ Keyboard shortcut working (arrow keys)
- ✅ Selected butir highlighted

### Phase 3

- ✅ Form render sesuai tipejwbn
- ✅ Form bisa save data
- ✅ Form bisa delete data
- ✅ Error handling working
- ✅ Data validation working

### Phase 4

- ✅ Header menampilkan info borang
- ✅ Tombol copy/delete working
- ✅ Konfirmasi dialog working
- ✅ Loading state visible
- ✅ Success/error message shown

### Phase 5

- ✅ Semua component terintegrasi
- ✅ End-to-end testing passed
- ✅ Performance optimized
- ✅ Mobile responsive
- ✅ No console error

### Phase 6 (Optional)

- ✅ Advanced features working
- ✅ All tests passed

### Phase 7

- ✅ Documentation complete
- ✅ Deployed to production
- ✅ No issues in production

---

## 🧪 TESTING CHECKLIST

### Per Component

- [ ] Unit test
- [ ] Component render test
- [ ] Props test
- [ ] Events test
- [ ] Error handling test

### Per Feature

- [ ] Integration test
- [ ] End-to-end test
- [ ] Performance test
- [ ] Browser compatibility test
- [ ] Mobile responsiveness test

### Before Deployment

- [ ] All tests passed
- [ ] No console error
- [ ] No memory leak
- [ ] Performance acceptable
- [ ] Accessibility compliant

---

## 🐛 TROUBLESHOOTING

### API Error

```
1. Check endpoint URL
2. Check request parameters
3. Check response format
4. Check error message
5. Check server logs
```

### Component Error

```
1. Check console error
2. Check props
3. Check events
4. Check data binding
5. Check computed properties
```

### Performance Issue

```
1. Check network tab
2. Check performance tab
3. Check memory usage
4. Check rendering time
5. Optimize query/component
```

### Mobile Issue

```
1. Check responsive design
2. Check touch events
3. Check viewport
4. Check CSS media queries
5. Test on real device
```

---

## 💡 BEST PRACTICES

### Code

- Follow existing code style
- Add comments & documentation
- Add error handling
- Add validation
- Add loading state

### Testing

- Test happy path
- Test error path
- Test edge case
- Test performance
- Test accessibility

### Documentation

- Update API docs
- Update component docs
- Add examples
- Add screenshots
- Keep docs in sync

### Performance

- Cache data
- Lazy load components
- Optimize queries
- Minify assets
- Monitor performance

---

## 📞 SUPPORT

### Resources

- [Laravel Docs](https://laravel.com/docs)
- [Vue 3 Docs](https://vuejs.org)
- [Existing Code](app/Http/Controllers/Api/BorangController.php)
- [Existing Components](resources/js/views/akreditasi_old/BorangOldList.vue)

### Ask for Help

- Report issue dengan detail
- Provide error message
- Provide reproduction steps
- Provide context

---

## ✅ FINAL CHECKLIST

Sebelum mulai:

- [ ] Baca REFACTOR_BORANG_PLAN.md
- [ ] Pahami scope & benefit
- [ ] Pahami timeline & milestone
- [ ] Setup development environment
- [ ] Clone repository
- [ ] Install dependencies
- [ ] Setup database
- [ ] Run existing tests
- [ ] Understand existing code
- [ ] Ready to start Phase 1

---

## 🎉 SELAMAT MEMULAI!

**Dokumentasi lengkap siap untuk eksekusi.**

**Ikuti phase demi phase, selesaikan semua acceptance criteria, dan jangan lupa testing!**

---

**Last Updated:** December 2025  
**Status:** Ready for Execution
